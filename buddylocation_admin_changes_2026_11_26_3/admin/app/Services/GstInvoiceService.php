<?php

namespace App\Services;

use App\Models\AppSetting;
use App\Models\Invoice;
use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;
use Symfony\Component\HttpFoundation\StreamedResponse;

class GstInvoiceService
{
    /**
     * Preview breakup for a rent/deposit amount.
     * When $gstEnabled is false: CGST/SGST are 0 and total equals the amount.
     *
     * @return array{
     *     taxable_amount: float,
     *     cgst_rate: float,
     *     sgst_rate: float,
     *     cgst_amount: float,
     *     sgst_amount: float,
     *     igst_amount: float,
     *     total_amount: float,
     *     sac: string,
     *     place_of_supply_state: string,
     *     place_of_supply_code: string
     * }
     */
    public function preview(float|string $taxableAmount, bool $gstEnabled = true): array
    {
        $taxable = $this->roundMoney($taxableAmount);
        $cgstRate = $gstEnabled ? (float) config('gst.cgst_rate') : 0.0;
        $sgstRate = $gstEnabled ? (float) config('gst.sgst_rate') : 0.0;
        $cgstAmount = $this->roundMoney($taxable * ($cgstRate / 100));
        $sgstAmount = $this->roundMoney($taxable * ($sgstRate / 100));
        $total = $this->roundMoney($taxable + $cgstAmount + $sgstAmount);

        return [
            'taxable_amount' => $taxable,
            'cgst_rate' => $cgstRate,
            'sgst_rate' => $sgstRate,
            'cgst_amount' => $cgstAmount,
            'sgst_amount' => $sgstAmount,
            'igst_amount' => 0.0,
            'total_amount' => $total,
            'sac' => (string) config('gst.sac'),
            'place_of_supply_state' => (string) config('gst.place_of_supply_state'),
            'place_of_supply_code' => (string) config('gst.place_of_supply_code'),
        ];
    }

    /**
     * Generate and persist a Tax Invoice row (stable number + date) for a rent or deposit transaction.
     * Money/party fields are cached on the row but PDF download recomputes from live data.
     *
     * @throws ValidationException
     */
    public function generate(Transaction $transaction): Invoice
    {
        if (! in_array($transaction->type, [Transaction::TYPE_RENT, Transaction::TYPE_DEPOSIT], true)) {
            throw ValidationException::withMessages([
                'type' => ['Invoices can only be generated for rent or deposit transactions.'],
            ]);
        }

        if ($transaction->invoice()->exists()) {
            throw ValidationException::withMessages([
                'invoice' => ['An invoice already exists for this transaction.'],
            ]);
        }

        $supplier = $this->supplierSnapshot();
        if ($supplier['gstin'] === '') {
            throw ValidationException::withMessages([
                'gstin' => ['Supplier GSTIN is required. Set it under Invoice Settings before generating invoices.'],
            ]);
        }

        $transaction->loadMissing('user');
        $parties = $this->resolveParties($transaction);
        $breakdown = $this->preview((float) $transaction->amount, (bool) $transaction->gst_enabled);
        $unitRate = $this->roundMoney(((float) $breakdown['taxable_amount']) / max(1, $parties['desk_count']));
        $invoiceDate = $transaction->paid_at
            ? Carbon::parse($transaction->paid_at)->timezone('Asia/Kolkata')->toDateString()
            : Carbon::now('Asia/Kolkata')->toDateString();

        return DB::transaction(function () use (
            $transaction,
            $supplier,
            $breakdown,
            $invoiceDate,
            $parties,
            $unitRate
        ) {
            $locked = Transaction::query()->whereKey($transaction->id)->lockForUpdate()->firstOrFail();

            if ($locked->invoice()->exists()) {
                throw ValidationException::withMessages([
                    'invoice' => ['An invoice already exists for this transaction.'],
                ]);
            }

            $invoiceNumber = $this->allocateInvoiceNumber($invoiceDate);

            return Invoice::create([
                'transaction_id' => $locked->id,
                'invoice_number' => $invoiceNumber,
                'invoice_date' => $invoiceDate,
                'supplier_name' => $supplier['name'],
                'supplier_gstin' => $supplier['gstin'],
                'supplier_address' => $supplier['address'],
                'supplier_email' => $supplier['email'],
                'buyer_name' => $parties['buyer_name'],
                'buyer_gstin' => $parties['buyer_gstin'],
                'buyer_address' => $parties['buyer_address'],
                'buyer_email' => $parties['buyer_email'],
                'place_of_supply_state' => $breakdown['place_of_supply_state'],
                'place_of_supply_code' => $breakdown['place_of_supply_code'],
                'sac' => $breakdown['sac'],
                'desk_count' => $parties['desk_count'],
                'unit_rate' => $unitRate,
                'taxable_amount' => $breakdown['taxable_amount'],
                'cgst_rate' => $breakdown['cgst_rate'],
                'sgst_rate' => $breakdown['sgst_rate'],
                'cgst_amount' => $breakdown['cgst_amount'],
                'sgst_amount' => $breakdown['sgst_amount'],
                'igst_amount' => $breakdown['igst_amount'],
                'total_amount' => $breakdown['total_amount'],
                'generated_at' => now(),
            ])->fresh();
        });
    }

    /**
     * Build Blade view data from locked invoice identity + live transaction/settings.
     *
     * @return array{
     *     invoice: Invoice,
     *     transaction: Transaction,
     *     statusLabel: string,
     *     amountInWords: string,
     *     logoPath: ?string,
     *     signaturePath: ?string
     * }
     */
    public function buildPdfViewData(Invoice $invoice): array
    {
        $invoice->loadMissing(['transaction.user']);
        $transaction = $invoice->transaction;
        if (! $transaction) {
            throw ValidationException::withMessages([
                'transaction' => ['Invoice is missing its transaction.'],
            ]);
        }

        $parties = $this->resolveParties($transaction);
        $breakdown = $this->preview((float) $transaction->amount, (bool) $transaction->gst_enabled);
        $supplier = $this->supplierSnapshot();
        $unitRate = $this->roundMoney(((float) $breakdown['taxable_amount']) / max(1, $parties['desk_count']));

        $viewInvoice = $invoice->replicate();
        $viewInvoice->id = $invoice->id;
        $viewInvoice->invoice_number = $invoice->invoice_number;
        $viewInvoice->invoice_date = $transaction->paid_at
            ? Carbon::parse($transaction->paid_at)->timezone('Asia/Kolkata')->toDateString()
            : $invoice->invoice_date;
        $viewInvoice->transaction_id = $invoice->transaction_id;
        $viewInvoice->exists = true;

        $viewInvoice->fill([
            'supplier_name' => $supplier['name'],
            'supplier_gstin' => $supplier['gstin'],
            'supplier_address' => $supplier['address'],
            'supplier_email' => $supplier['email'],
            'buyer_name' => $parties['buyer_name'],
            'buyer_gstin' => $parties['buyer_gstin'],
            'buyer_address' => $parties['buyer_address'],
            'buyer_email' => $parties['buyer_email'],
            'place_of_supply_state' => $breakdown['place_of_supply_state'],
            'place_of_supply_code' => $breakdown['place_of_supply_code'],
            'sac' => $breakdown['sac'],
            'desk_count' => $parties['desk_count'],
            'unit_rate' => $unitRate,
            'taxable_amount' => $breakdown['taxable_amount'],
            'cgst_rate' => $breakdown['cgst_rate'],
            'sgst_rate' => $breakdown['sgst_rate'],
            'cgst_amount' => $breakdown['cgst_amount'],
            'sgst_amount' => $breakdown['sgst_amount'],
            'igst_amount' => $breakdown['igst_amount'],
            'total_amount' => $breakdown['total_amount'],
        ]);

        return [
            'invoice' => $viewInvoice,
            'transaction' => $transaction,
            'statusLabel' => $this->statusLabel($transaction->status),
            'gstEnabled' => (bool) $transaction->gst_enabled,
            'amountInWords' => $this->amountInWords((float) $breakdown['total_amount']),
            'logoPath' => $this->logoPath(),
            'signaturePath' => $this->signaturePath(),
            'showSignature' => $this->showSignature(),
        ];
    }

    /**
     * Title Case label for transaction status, matching the admin list pills.
     */
    public function statusLabel(?string $status): string
    {
        $key = strtolower(trim((string) $status));

        return match ($key) {
            Transaction::STATUS_PENDING => 'Pending',
            Transaction::STATUS_PAID => 'Paid',
            Transaction::STATUS_REFUNDED => 'Refunded',
            '' => '—',
            default => ucfirst($key),
        };
    }

    /**
     * Return the persisted invoice for a transaction, creating one if missing.
     *
     * @throws ValidationException
     */
    public function ensureInvoice(Transaction $transaction): Invoice
    {
        $transaction->loadMissing('invoice');
        if ($transaction->invoice) {
            return $transaction->invoice;
        }

        return $this->generate($transaction);
    }

    /**
     * Stream a Tax Invoice PDF built from live transaction/settings data.
     */
    public function streamPdf(Invoice $invoice): StreamedResponse
    {
        $binary = $this->pdfBinary($invoice);
        $filename = $this->downloadFilename($invoice);

        return response()->streamDownload(function () use ($binary) {
            echo $binary;
        }, $filename, [
            'Content-Type' => 'application/pdf',
        ]);
    }

    /**
     * Render PDF binary from live view data (no storage write).
     */
    public function pdfBinary(Invoice $invoice): string
    {
        $data = $this->buildPdfViewData($invoice);
        $html = view('invoices.tax-invoice', $data)->render();

        return Pdf::loadHTML($html)->setPaper('a4')->output();
    }

    /**
     * Friendly filename for PDF downloads.
     */
    public function downloadFilename(Invoice $invoice): string
    {
        $invoice->loadMissing('transaction');
        $label = $invoice->transaction?->type === Transaction::TYPE_DEPOSIT ? 'Deposit-Receipt' : 'Tax-Invoice';

        return 'Buddy-Location-Cowork-'.$label.'-'.str_replace('/', '-', $invoice->invoice_number).'.pdf';
    }

    /**
     * @return array{name: string, gstin: string, address: string, email: string}
     */
    public function supplierSnapshot(): array
    {
        $defaults = config('gst.supplier', []);

        return [
            'name' => (string) (AppSetting::getValue(AppSetting::KEY_GST_SUPPLIER_NAME, $defaults['name'] ?? 'Buddy Location') ?? ''),
            'gstin' => strtoupper(trim((string) (AppSetting::getValue(AppSetting::KEY_GST_SUPPLIER_GSTIN, $defaults['gstin'] ?? '') ?? ''))),
            'address' => (string) (AppSetting::getValue(AppSetting::KEY_GST_SUPPLIER_ADDRESS, $defaults['address'] ?? '') ?? ''),
            'email' => (string) (AppSetting::getValue(AppSetting::KEY_GST_SUPPLIER_EMAIL, $defaults['email'] ?? '') ?? ''),
        ];
    }

    /**
     * Indian FY label for a date, e.g. 26-27.
     */
    public function financialYearLabel(?string $date = null): string
    {
        $dt = $date ? Carbon::parse($date, 'Asia/Kolkata') : Carbon::now('Asia/Kolkata');
        $year = (int) $dt->format('y');
        $month = (int) $dt->format('n');

        if ($month >= 4) {
            return sprintf('%02d-%02d', $year, ($year + 1) % 100);
        }

        $prev = ($year - 1 + 100) % 100;

        return sprintf('%02d-%02d', $prev, $year);
    }

    public function amountInWords(float|string $amount): string
    {
        $amount = $this->roundMoney($amount);
        $rupees = (int) floor($amount);
        $paise = (int) round(($amount - $rupees) * 100);

        $words = $this->numberToWords($rupees).' Rupees';
        if ($paise > 0) {
            $words .= ' and '.$this->numberToWords($paise).' Paise';
        }

        return $words.' Only';
    }

    /**
     * Whether invoice PDFs should include the authorised signature image.
     * Defaults ON when the setting is unset.
     */
    public function showSignature(): bool
    {
        return AppSetting::getValue(AppSetting::KEY_GST_INVOICE_SHOW_SIGNATURE, '1') !== '0';
    }

    /**
     * Absolute filesystem path to the authorised signatory image, if present and enabled.
     */
    public function signaturePath(): ?string
    {
        if (! $this->showSignature()) {
            return null;
        }

        $path = public_path('assets/images/invoice/authorised-signatory.png');

        return is_file($path) ? $path : null;
    }

    /**
     * @return array{
     *     buyer_name: string,
     *     buyer_gstin: ?string,
     *     buyer_address: ?string,
     *     buyer_email: ?string,
     *     desk_count: int
     * }
     *
     * @throws ValidationException
     */
    private function resolveParties(Transaction $transaction): array
    {
        $transaction->loadMissing('user');
        $user = $transaction->user;
        $guestName = trim((string) ($transaction->guest_name ?? ''));
        $gstEnabled = (bool) $transaction->gst_enabled;

        if ($user) {
            return [
                'buyer_name' => $user->name,
                'buyer_gstin' => $gstEnabled ? ($user->gstin ?: null) : null,
                'buyer_address' => $user->billing_address ?: null,
                'buyer_email' => $user->email,
                'desk_count' => $user->invoiceDeskQuantity(),
            ];
        }

        if ($guestName !== '') {
            $guestDeskCount = $transaction->guest_desk_count;

            return [
                'buyer_name' => $guestName,
                'buyer_gstin' => $gstEnabled ? ($transaction->guest_gstin ?: null) : null,
                'buyer_address' => $transaction->guest_address ?: null,
                'buyer_email' => null,
                'desk_count' => $guestDeskCount !== null ? max(1, (int) $guestDeskCount) : 1,
            ];
        }

        throw ValidationException::withMessages([
            'user_id' => ['Transaction must have a member or guest name before generating an invoice.'],
        ]);
    }

    private function allocateInvoiceNumber(string $invoiceDate): string
    {
        $fy = $this->financialYearLabel($invoiceDate);
        $prefix = (string) config('gst.invoice_prefix', 'DC');

        $row = DB::table('app_settings')
            ->where('key', AppSetting::KEY_GST_INVOICE_NEXT_SEQ)
            ->lockForUpdate()
            ->first();

        $nextSeq = 1;
        if ($row) {
            $parts = explode(':', (string) $row->value, 2);
            if (count($parts) === 2 && $parts[0] === $fy) {
                $nextSeq = max(1, (int) $parts[1]);
            }
        }

        $invoiceNumber = sprintf('%s/%s/%04d', $prefix, $fy, $nextSeq);
        $newValue = $fy.':'.($nextSeq + 1);

        if ($row) {
            DB::table('app_settings')
                ->where('id', $row->id)
                ->update([
                    'value' => $newValue,
                    'updated_at' => now(),
                ]);
        } else {
            DB::table('app_settings')->insert([
                'key' => AppSetting::KEY_GST_INVOICE_NEXT_SEQ,
                'value' => $newValue,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        \Illuminate\Support\Facades\Cache::forget('app_setting:'.AppSetting::KEY_GST_INVOICE_NEXT_SEQ);

        return $invoiceNumber;
    }

    private function logoPath(): ?string
    {
        $candidates = [
            public_path('assets/images/logo/Navbar_logo.svg'),
            public_path('assets/images/logo/Footer_logo.svg'),
            public_path('assets/images/logo/email_logo.svg'),
        ];

        foreach ($candidates as $path) {
            if (is_file($path)) {
                return $path;
            }
        }

        return null;
    }

    private function roundMoney(float|string $amount): float
    {
        return round((float) $amount, 2);
    }

    private function numberToWords(int $number): string
    {
        if ($number === 0) {
            return 'Zero';
        }

        $ones = [
            '', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine',
            'Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen',
            'Seventeen', 'Eighteen', 'Nineteen',
        ];
        $tens = [
            '', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety',
        ];

        $convert = function (int $n) use (&$convert, $ones, $tens): string {
            if ($n < 20) {
                return $ones[$n];
            }
            if ($n < 100) {
                return trim($tens[(int) floor($n / 10)].' '.$ones[$n % 10]);
            }
            if ($n < 1000) {
                return trim($ones[(int) floor($n / 100)].' Hundred'.($n % 100 ? ' '.$convert($n % 100) : ''));
            }
            if ($n < 100000) {
                return trim($convert((int) floor($n / 1000)).' Thousand'.($n % 1000 ? ' '.$convert($n % 1000) : ''));
            }
            if ($n < 10000000) {
                return trim($convert((int) floor($n / 100000)).' Lakh'.($n % 100000 ? ' '.$convert($n % 100000) : ''));
            }

            return trim($convert((int) floor($n / 10000000)).' Crore'.($n % 10000000 ? ' '.$convert($n % 10000000) : ''));
        };

        return $convert($number);
    }
}
