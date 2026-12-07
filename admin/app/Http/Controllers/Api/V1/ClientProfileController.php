<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateClientPasswordRequest;
use App\Http\Requests\UpdateClientProfileRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

class ClientProfileController extends Controller
{
    /**
     * Update the authenticated member's editable profile fields.
     * Whitelist only — never touches role, account_type, desk_*, documents, is_active.
     */
    public function update(UpdateClientProfileRequest $request): JsonResponse
    {
        $user = $request->user();
        $validated = $request->validated();

        $data = [];
        foreach (['name', 'phone', 'email'] as $field) {
            if (array_key_exists($field, $validated)) {
                $data[$field] = $validated[$field];
            }
        }

        $isBusiness = ($user->account_type ?? 'individual') === 'business';
        if ($isBusiness) {
            if (array_key_exists('gstin', $validated)) {
                $data['gstin'] = strtoupper(trim((string) ($validated['gstin'] ?? ''))) ?: null;
            }
            if (array_key_exists('billing_address', $validated)) {
                $billing = trim((string) ($validated['billing_address'] ?? ''));
                $data['billing_address'] = $billing !== '' ? $billing : null;
            }
        }

        if ($data !== []) {
            $user->update($data);
        }

        $user->load('teamMembers');
        $userData = $user->fresh(['teamMembers'])->toArray();
        $userData['has_password'] = ! is_null($user->password) && $user->password !== '';
        $userData['needs_password'] = is_null($user->password) || $user->password === '';

        return response()->json([
            'message' => 'Profile updated successfully.',
            'user' => $userData,
        ], Response::HTTP_OK);
    }

    /**
     * Update the authenticated member's password.
     * Requires current_password when the account already has a password set.
     */
    public function updatePassword(UpdateClientPasswordRequest $request): JsonResponse
    {
        $user = $request->user();
        $validated = $request->validated();

        if (filled($user->getAuthPassword())) {
            $current = (string) ($validated['current_password'] ?? '');
            if ($current === '' || ! Hash::check($current, $user->getAuthPassword())) {
                throw ValidationException::withMessages([
                    'current_password' => ['The current password is incorrect.'],
                ]);
            }
        }

        $user->password = $validated['password'];
        $user->save();

        $user->load('teamMembers');
        $userData = $user->fresh(['teamMembers'])->toArray();
        $userData['has_password'] = true;
        $userData['needs_password'] = false;

        return response()->json([
            'message' => 'Password updated successfully.',
            'user' => $userData,
        ], Response::HTTP_OK);
    }
}
