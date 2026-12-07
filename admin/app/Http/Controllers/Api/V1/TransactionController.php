<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTransactionRequest;
use App\Http\Requests\UpdateTransactionRequest;
use App\Models\Transaction;
use App\Models\User;
use App\Services\GstInvoiceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TransactionController extends Controller
{
    public function __construct(
        private readonly GstInvoiceService $gstInvoiceService
    ) {}

    /**
     * Admin list of transactions with filters.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Transaction::query()->with([
            'user:id,name,email,account_type,gstin',
            'invoice',
        ]);

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->integer('user_id'));
        }

        if ($request->filled('type')) {
            $query->where('type', $request->string('type')->toString());
        }

        if ($request->filled('search')) {
            $term = '%'.$request->string('search')->toString().'%';
            $query->where(function ($q) use ($term) {
                $q->where('guest_name', 'like', $term)
                    ->orWhere('method', 'like', $term)
                    ->orWhereHas('user', function ($u) use ($term) {
                        $u->where('name', 'like', $term)->orWhere('email', 'like', $term);
                    })
                    ->orWhereHas('invoice', fn ($i) => $i->where('invoice_number', 'like', $term));
            });
        }

        // Status tab counts: every active filter *except* status, so the tabs add up to "All".
        $statusRows = (clone $query)
            ->reorder()
            ->select('status', DB::raw('COUNT(*) as aggregate'))
            ->groupBy('status')
            ->pluck('aggregate', 'status');
        $statusCounts = [
            'pending' => (int) ($statusRows[Transaction::STATUS_PENDING] ?? 0),
            'paid' => (int) ($statusRows[Transaction::STATUS_PAID] ?? 0),
            'refunded' => (int) ($statusRows[Transaction::STATUS_REFUNDED] ?? 0),
            'all' => (int) $statusRows->sum(),
        ];

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        $perPage = (int) $request->query('per_page', 25);
        $transactions = $query->orderByDesc('id')->paginate($perPage);

        return response()->json(
            array_merge($transactions->toArray(), ['status_counts' => $statusCounts]),
            Response::HTTP_OK
        );
    }

    /**
     * Create a transaction.
     */
    public function store(StoreTransactionRequest $request): JsonResponse
    {
        $validated = $request->validated();
        unset($validated['documents'], $validated['remove_document_ids']);

        $status = $validated['status'] ?? Transaction::STATUS_PENDING;
        $type = $validated['type'];

        $periodStart = $type === Transaction::TYPE_DEPOSIT ? null : ($validated['period_start'] ?? null);
        $periodEnd = $type === Transaction::TYPE_DEPOSIT ? null : ($validated['period_end'] ?? null);
        $gstEnabled = (bool) ($validated['gst_enabled'] ?? false);

        $userId = $validated['user_id'] ?? null;
        $guestName = $validated['guest_name'] ?? null;
        $guestGstin = $userId !== null
            ? null
            : ($validated['guest_gstin'] ?? null);
        $guestAddress = $userId !== null
            ? null
            : ($validated['guest_address'] ?? null);
        $guestDeskCount = $userId !== null
            ? null
            : ($validated['guest_desk_count'] ?? null);

        $documents = [];
        if ($userId === null && $request->hasFile('documents')) {
            foreach ((array) $request->file('documents') as $file) {
                $this->processUploadedFile($file, $documents);
            }
        }

        $transaction = Transaction::create([
            'user_id' => $userId,
            'guest_name' => $guestName,
            'guest_gstin' => $guestGstin,
            'guest_address' => $guestAddress,
            'guest_desk_count' => $guestDeskCount,
            'booking_id' => null,
            'type' => $type,
            'gst_enabled' => $gstEnabled,
            'amount' => $validated['amount'],
            'status' => $status,
            'method' => $validated['method'] ?? null,
            'paid_at' => $validated['paid_at'] ?? null,
            'period_start' => $periodStart,
            'period_end' => $periodEnd,
            'notes' => $validated['notes'] ?? null,
            'documents' => User::normalizeDocumentsArray($documents),
        ]);

        $transaction->load([
            'user:id,name,email,account_type,gstin',
            'invoice',
        ]);

        return response()->json([
            'message' => 'Transaction created successfully.',
            'data' => $transaction,
        ], Response::HTTP_CREATED);
    }

    /**
     * Show a transaction.
     */
    public function show(Transaction $transaction): JsonResponse
    {
        $transaction->load([
            'user:id,name,email,account_type,gstin',
            'invoice',
        ]);

        return response()->json([
            'data' => $transaction,
        ], Response::HTTP_OK);
    }

    /**
     * Update a transaction.
     */
    public function update(UpdateTransactionRequest $request, Transaction $transaction): JsonResponse
    {
        $validated = $request->validated();
        unset($validated['documents'], $validated['remove_document_ids']);

        $type = $validated['type'] ?? $transaction->type;
        if ($type === Transaction::TYPE_DEPOSIT) {
            $validated['period_start'] = null;
            $validated['period_end'] = null;
        }
        if (array_key_exists('gst_enabled', $validated)) {
            $validated['gst_enabled'] = (bool) $validated['gst_enabled'];
        } elseif (array_key_exists('type', $validated)) {
            // Switching type without an explicit flag defaults GST off.
            $validated['gst_enabled'] = false;
        }

        if (array_key_exists('guest_name', $validated) && ($validated['guest_name'] ?? null) !== null) {
            $validated['user_id'] = null;
        } elseif (array_key_exists('user_id', $validated) && ($validated['user_id'] ?? null) !== null) {
            $validated['guest_name'] = null;
            $validated['guest_gstin'] = null;
            $validated['guest_address'] = null;
            $validated['guest_desk_count'] = null;
        }

        $effectiveUserId = array_key_exists('user_id', $validated)
            ? $validated['user_id']
            : $transaction->user_id;
        if ($effectiveUserId !== null) {
            $validated['guest_gstin'] = null;
            $validated['guest_address'] = null;
            $validated['guest_desk_count'] = null;
        }

        $isGuest = $effectiveUserId === null;
        $switchingFromMemberToGuest = $isGuest
            && $transaction->user_id !== null
            && array_key_exists('guest_name', $validated)
            && ($validated['guest_name'] ?? null) !== null;

        if (! $isGuest) {
            $this->deleteDocumentFiles(User::normalizeDocumentsArray($transaction->documents ?? []));
            $validated['documents'] = [];
        } else {
            $documents = $switchingFromMemberToGuest
                ? []
                : User::normalizeDocumentsArray($transaction->documents ?? []);

            if ($request->has('remove_document_ids')) {
                $documents = $this->filterDocumentsRemovingIds(
                    $documents,
                    $request->input('remove_document_ids')
                );
            }

            if ($request->hasFile('documents')) {
                foreach ((array) $request->file('documents') as $file) {
                    $this->processUploadedFile($file, $documents);
                }
            }

            $validated['documents'] = User::normalizeDocumentsArray($documents);
        }

        $transaction->update($validated);
        $transaction = $transaction->fresh()->load([
            'user:id,name,email,account_type,gstin',
            'invoice',
        ]);

        return response()->json([
            'message' => 'Transaction updated successfully.',
            'data' => $transaction,
        ], Response::HTTP_OK);
    }

    /**
     * Soft delete a transaction record.
     */
    public function destroy(Transaction $transaction): JsonResponse
    {
        $documents = User::normalizeDocumentsArray($transaction->documents ?? []);

        $transaction->invoice?->delete();
        $transaction->delete();

        $this->deleteDocumentFiles($documents);

        return response()->json([
            'message' => 'Transaction deleted successfully.',
        ], Response::HTTP_OK);
    }

    /**
     * Generate a GST tax invoice for a rent or deposit transaction.
     */
    public function generateInvoice(Transaction $transaction): JsonResponse
    {
        $invoice = $this->gstInvoiceService->generate($transaction);

        return response()->json([
            'message' => 'Invoice generated successfully.',
            'data' => $invoice,
        ], Response::HTTP_CREATED);
    }

    /**
     * Download the tax invoice PDF for a transaction (live amounts/parties).
     */
    public function downloadInvoice(Transaction $transaction): StreamedResponse|JsonResponse
    {
        $invoice = $this->gstInvoiceService->ensureInvoice($transaction);

        return $this->gstInvoiceService->streamPdf($invoice);
    }

    /**
     * @param  array<int, array<string, mixed>>  $documents
     * @param  mixed  $removeIds
     * @return array<int, array<string, mixed>>
     */
    private function filterDocumentsRemovingIds(array $documents, $removeIds): array
    {
        if (is_string($removeIds)) {
            $removeIds = json_decode($removeIds, true) ?? [];
        }
        if (! is_array($removeIds) || empty($removeIds)) {
            return $documents;
        }

        $removeIds = array_values(array_filter($removeIds, function ($id) {
            return $id !== null && $id !== '';
        }));
        if (empty($removeIds)) {
            return $documents;
        }

        $filtered = array_values(array_filter($documents, function ($doc) use ($removeIds) {
            $docId = (string) ($doc['id'] ?? '');
            $docPath = (string) ($doc['path'] ?? '');
            $docName = (string) ($doc['name'] ?? '');

            foreach ($removeIds as $rem) {
                $remStr = (string) $rem;
                if ($remStr === '') {
                    continue;
                }

                if ($docId !== '' && $docId === $remStr) {
                    $this->deletePhysicalStorageFile($docPath);

                    return false;
                }
                if ($docPath !== '' && ($docPath === $remStr || str_contains($docPath, $remStr) || str_contains($remStr, basename($docPath)))) {
                    $this->deletePhysicalStorageFile($docPath);

                    return false;
                }
                if ($docName !== '' && $docName === $remStr) {
                    $this->deletePhysicalStorageFile($docPath);

                    return false;
                }
            }

            return true;
        }));

        foreach ($removeIds as $rem) {
            $remStr = (string) $rem;
            if ($remStr === '') {
                continue;
            }
            if (str_contains($remStr, '/') || str_contains($remStr, 'transaction_documents') || str_contains($remStr, 'storage')) {
                $this->deletePhysicalStorageFile($remStr);
            }
        }

        return $filtered;
    }

    /**
     * @param  array<int, array<string, mixed>>  $documents
     */
    private function deleteDocumentFiles(array $documents): void
    {
        foreach ($documents as $doc) {
            $this->deletePhysicalStorageFile($doc['path'] ?? null);
        }
    }

    private function deletePhysicalStorageFile(?string $path): void
    {
        if (empty($path)) {
            return;
        }
        $relativePath = ltrim(str_replace(['\\', '/storage/'], ['/', ''], $path), '/');
        if ($relativePath === '' || str_contains($relativePath, '..')) {
            return;
        }
        $disk = Storage::disk('public');
        if ($disk->exists($relativePath)) {
            $disk->delete($relativePath);
        }
        $absolute = storage_path('app/public/'.$relativePath);
        if (is_file($absolute)) {
            @unlink($absolute);
        }
    }

    /**
     * @param  array<int, array<string, mixed>>  $documents
     */
    private function processUploadedFile(?UploadedFile $file, array &$documents): void
    {
        if (! $file || ! $file->isValid()) {
            return;
        }

        $originalName = $file->getClientOriginalName();
        $ext = $file->getClientOriginalExtension();
        $filenameWithoutExt = pathinfo($originalName, PATHINFO_FILENAME);

        $existingNames = array_map(function ($d) {
            return is_array($d) ? ($d['name'] ?? '') : '';
        }, $documents);

        $finalName = $originalName;
        $counter = 1;
        while (in_array($finalName, $existingNames, true)) {
            $suffix = sprintf('_%02d', $counter);
            $finalName = $ext ? "{$filenameWithoutExt}{$suffix}.{$ext}" : "{$filenameWithoutExt}{$suffix}";
            $counter++;
        }

        $safeFileName = Str::slug($filenameWithoutExt).'_'.time().'_'.Str::random(4).($ext ? '.'.$ext : '');
        $path = $file->storeAs('transaction_documents', $safeFileName, 'public');

        $documents[] = [
            'id' => (string) Str::uuid(),
            'type' => 'document',
            'name' => $finalName,
            'path' => '/storage/'.$path,
        ];
    }
}
