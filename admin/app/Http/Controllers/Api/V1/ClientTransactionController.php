<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Services\GstInvoiceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ClientTransactionController extends Controller
{
    public function __construct(
        private readonly GstInvoiceService $gstInvoiceService
    ) {}

    /**
     * List transactions for the authenticated member only.
     */
    public function index(Request $request): JsonResponse
    {
        $transactions = Transaction::query()
            ->with('invoice')
            ->where('user_id', $request->user()->id)
            ->orderByDesc('id')
            ->get();

        return response()->json([
            'data' => $transactions,
            'total' => $transactions->count(),
        ], Response::HTTP_OK);
    }

    /**
     * Download own rent/deposit tax invoice PDF (live amounts/parties).
     */
    public function downloadInvoice(Request $request, Transaction $transaction): StreamedResponse|JsonResponse
    {
        if ((int) $transaction->user_id !== (int) $request->user()->id) {
            return response()->json([
                'message' => 'Forbidden.',
            ], Response::HTTP_FORBIDDEN);
        }

        $invoice = $this->gstInvoiceService->ensureInvoice($transaction);

        return $this->gstInvoiceService->streamPdf($invoice);
    }
}
