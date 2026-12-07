<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use App\Services\GstInvoiceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class GstSettingsController extends Controller
{
    public function __construct(
        private readonly GstInvoiceService $gstInvoiceService
    ) {}

    /**
     * Get supplier GST / invoice settings.
     */
    public function show(): JsonResponse
    {
        $supplier = $this->gstInvoiceService->supplierSnapshot();

        return response()->json([
            'data' => [
                'supplier_name' => $supplier['name'],
                'supplier_gstin' => $supplier['gstin'],
                'supplier_address' => $supplier['address'],
                'supplier_email' => $supplier['email'],
                'show_signature' => $this->gstInvoiceService->showSignature(),
                'invoice_prefix' => (string) config('gst.invoice_prefix'),
                'rate' => (float) config('gst.rate'),
                'cgst_rate' => (float) config('gst.cgst_rate'),
                'sgst_rate' => (float) config('gst.sgst_rate'),
                'sac' => (string) config('gst.sac'),
                'place_of_supply_state' => (string) config('gst.place_of_supply_state'),
                'place_of_supply_code' => (string) config('gst.place_of_supply_code'),
                'financial_year' => $this->gstInvoiceService->financialYearLabel(),
                'next_seq' => $this->nextSeqPreview(),
            ],
        ], Response::HTTP_OK);
    }

    /**
     * Update supplier GST settings (GSTIN required to generate invoices).
     */
    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'supplier_name' => ['required', 'string', 'max:255'],
            'supplier_gstin' => ['nullable', 'string', 'max:15', 'regex:/^$|^[0-9A-Z]{15}$/'],
            'supplier_address' => ['required', 'string', 'max:2000'],
            'supplier_email' => ['nullable', 'email', 'max:255'],
            'show_signature' => ['sometimes', 'boolean'],
        ]);

        $gstin = strtoupper(trim((string) ($validated['supplier_gstin'] ?? '')));

        AppSetting::setValue(AppSetting::KEY_GST_SUPPLIER_NAME, $validated['supplier_name']);
        AppSetting::setValue(AppSetting::KEY_GST_SUPPLIER_GSTIN, $gstin);
        AppSetting::setValue(AppSetting::KEY_GST_SUPPLIER_ADDRESS, $validated['supplier_address']);
        AppSetting::setValue(AppSetting::KEY_GST_SUPPLIER_EMAIL, (string) ($validated['supplier_email'] ?? ''));

        if (array_key_exists('show_signature', $validated)) {
            AppSetting::setValue(
                AppSetting::KEY_GST_INVOICE_SHOW_SIGNATURE,
                $validated['show_signature'] ? '1' : '0'
            );
        }

        return response()->json([
            'message' => 'Invoice settings updated.',
            'data' => [
                'supplier_name' => $validated['supplier_name'],
                'supplier_gstin' => $gstin,
                'supplier_address' => $validated['supplier_address'],
                'supplier_email' => (string) ($validated['supplier_email'] ?? ''),
                'show_signature' => $this->gstInvoiceService->showSignature(),
            ],
        ], Response::HTTP_OK);
    }

    private function nextSeqPreview(): int
    {
        $fy = $this->gstInvoiceService->financialYearLabel();
        $raw = AppSetting::getValue(AppSetting::KEY_GST_INVOICE_NEXT_SEQ);
        if (! $raw) {
            return 1;
        }
        $parts = explode(':', $raw, 2);
        if (count($parts) === 2 && $parts[0] === $fy) {
            return max(1, (int) $parts[1]);
        }

        return 1;
    }
}
