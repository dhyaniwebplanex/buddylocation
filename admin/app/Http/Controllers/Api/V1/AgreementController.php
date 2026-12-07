<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\GenerateAgreementRequest;
use App\Models\AgreementTemplate as AgreementTemplateModel;
use App\Models\AppSetting;
use App\Services\AgreementService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\Response;

class AgreementController extends Controller
{
    public function __construct(
        private readonly AgreementService $agreementService
    ) {}

    // ── Template ─────────────────────────────────────────────────────────────

    /**
     * GET /api/v1/admin/agreements/template?template_id=3
     * Returns one template by id (no id = the first template).
     */
    public function getTemplate(Request $request): JsonResponse
    {
        $request->validate([
            'template_id' => ['nullable', 'integer', Rule::exists('agreement_templates', 'id')],
        ]);

        $row     = AgreementTemplateModel::resolve((int) $request->query('template_id') ?: null);
        $content = AgreementTemplateModel::contentFor($row->id);

        return response()->json([
            'data' => [
                'id'            => $row->id,
                'template_name' => $row->template_name,
                'content'       => $content,
            ],
        ], Response::HTTP_OK);
    }

    /**
     * PUT /api/v1/admin/agreements/template
     * Body: template_id, content
     */
        /**
     * PUT /api/v1/admin/agreements/template
     * Body: template_id, content, template_name (optional rename)
     */
    public function saveTemplate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'template_id'   => ['required', 'integer', Rule::exists('agreement_templates', 'id')],
            'template_name' => [
                'sometimes', 'required', 'string', 'max:100',
                Rule::unique('agreement_templates', 'template_name')->ignore($request->input('template_id')),
            ],
            'content'       => ['required', 'string', 'max:50000'],
        ], [
            'template_name.required' => 'Please enter a template name.',
            'template_name.max'      => 'Template name may not be longer than 100 characters.',
            'template_name.unique'   => 'Another template already uses this name.',
        ]);

        $template = AgreementTemplateModel::whereKey($validated['template_id'])->firstOrFail();

        $update = ['template_content' => $validated['content']];
        if (isset($validated['template_name'])) {
            $update['template_name'] = trim($validated['template_name']);
        }
        $template->update($update);

        return response()->json([
            'message' => 'Agreement template saved successfully.',
            'data'    => [
                'id'            => $template->id,
                'template_name' => $template->template_name,
            ],
        ], Response::HTTP_OK);
    }

    /**
     * POST /api/v1/admin/agreements/template/reset
     * Body: template_id — resets only that template back to the built-in default text.
     */
    public function resetTemplate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'template_id' => ['required', 'integer', Rule::exists('agreement_templates', 'id')],
        ]);

        $default = \App\Services\AgreementTemplate::defaultHtml();

        AgreementTemplateModel::whereKey($validated['template_id'])
            ->firstOrFail()
            ->update(['template_content' => $default]);

        return response()->json([
            'message' => 'Agreement template reset to default.',
            'data'    => ['content' => $default],
        ], Response::HTTP_OK);
    }

    // ── Last-saved form values ────────────────────────────────────────────────

    /**
     * GET /api/v1/admin/agreements/last-saved
     */
    public function getLastSaved(): JsonResponse
    {
        $raw  = AppSetting::getValue(AppSetting::KEY_AGREEMENT_LAST_SAVED) ?? '{}';
        $data = json_decode($raw, true) ?: [];

        return response()->json(['data' => $data], Response::HTTP_OK);
    }

    /**
     * PUT /api/v1/admin/agreements/last-saved
     */
    public function saveLastSaved(Request $request): JsonResponse
    {
        $request->validate([
            'form_data' => ['required', 'array'],
        ]);

        AppSetting::setValue(
            AppSetting::KEY_AGREEMENT_LAST_SAVED,
            json_encode($request->input('form_data'))
        );

        return response()->json(['message' => 'Form data saved.'], Response::HTTP_OK);
    }

    // ── Generate PDF ──────────────────────────────────────────────────────────

    /**
     * POST /api/v1/admin/agreements/generate
     * Validate form data, generate the .pdf agreement, return public URL + filename.
     */
    public function generate(GenerateAgreementRequest $request): JsonResponse
    {
        $validated = $request->validated();

        // Normalise — ensure every optional key exists (avoids "Undefined array key")
        $data = array_merge([
            'user_id'        => null,
            'name'           => null,
            'prefix' => null,
            'agreement_date' => null,
            'address'        => null,
            'desk_count'     => null,
            'total_rent'     => null,
            'single_rent'    => null,
            'start_date'     => null,
            'show_signature' => false,
            'signatory_name' => null,
            'template_id'    => null,
        ], $validated);

        try {
            $relativePath = $this->agreementService->generatePdf($data);
            $url          = url('storage/' . $relativePath);
            $filename     = 'Agreement_' . \Illuminate\Support\Str::slug((string) ($data['name'] ?? 'document')) . '.pdf';

            return response()->json([
                'message'  => 'Agreement generated successfully.',
                'url'      => $url,
                'path'     => $relativePath,
                'filename' => $filename,
            ], Response::HTTP_OK);
        } catch (\Throwable $e) {
            Log::error('Agreement PDF generation failed: ' . $e->getMessage());

            return response()->json([
                'message' => 'Failed to generate agreement document. Please try again.',
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    // ── Signature image ────────────────────────────────────────────────────────

    /**
     * GET /api/v1/admin/agreements/signature
     * Returns whether a signature exists and its URL.
     */
    public function getSignature(): JsonResponse
    {
        $rel    = AppSetting::getValue(AppSetting::KEY_AGREEMENT_SIGNATURE_PATH);
        $exists = $rel && Storage::disk('public')->exists($rel);

        return response()->json([
            'data' => [
                'exists' => (bool) $exists,
                'url'    => $exists ? url('storage/' . $rel) . '?t=' . time() : null,
            ],
        ], Response::HTTP_OK);
    }

    /**
     * POST /api/v1/admin/agreements/signature
     * Upload (or replace) the signature image. Deletes any previous file.
     */
    public function uploadSignature(Request $request): JsonResponse
    {
        $request->validate([
            'signature' => ['required', 'image', 'mimes:png,jpg,jpeg', 'max:2048'],
        ]);

        // Delete old signature file if present
        $old = AppSetting::getValue(AppSetting::KEY_AGREEMENT_SIGNATURE_PATH);
        if ($old && Storage::disk('public')->exists($old)) {
            Storage::disk('public')->delete($old);
        }

        Storage::disk('public')->makeDirectory('signatures');
        $path = $request->file('signature')->store('signatures', 'public');

        AppSetting::setValue(AppSetting::KEY_AGREEMENT_SIGNATURE_PATH, $path);

        return response()->json([
            'message' => 'Signature uploaded successfully.',
            'url'     => url('storage/' . $path) . '?t=' . time(),
            'path'    => $path,
        ], Response::HTTP_OK);
    }

    /**
     * DELETE /api/v1/admin/agreements/signature
     * Remove the stored signature image.
     */
    public function deleteSignature(): JsonResponse
    {
        $old = AppSetting::getValue(AppSetting::KEY_AGREEMENT_SIGNATURE_PATH);
        if ($old && Storage::disk('public')->exists($old)) {
            Storage::disk('public')->delete($old);
        }
        AppSetting::setValue(AppSetting::KEY_AGREEMENT_SIGNATURE_PATH, '');

        return response()->json(['message' => 'Signature removed.'], Response::HTTP_OK);
    }
}
