<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\ContactForm;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ClientEnquiryController extends Controller
{
    /**
     * List enquiries belonging to the authenticated member.
     *
     * Data isolation: Only returns enquiries where user_id matches the logged-in user.
     */
    public function index(Request $request): JsonResponse
    {
        $enquiries = ContactForm::where('user_id', $request->user()->id)
            ->orderByDesc('created_at')
            ->get();

        return response()->json([
            'data' => $enquiries,
            'total' => $enquiries->count(),
        ], Response::HTTP_OK);
    }

    /**
     * Create a new enquiry from the member portal.
     *
     * The user_id is set server-side from the authenticated user.
     * Name and email are pre-populated from the user's profile.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'phone' => ['required', 'string', 'max:50'],
            'team_size' => ['required', 'string', 'max:50'],
            'source' => ['nullable', 'string', 'max:100'],
            'industry' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:1000'],
            'shift_time' => ['nullable', 'date'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $user = $request->user();

        $enquiry = ContactForm::create([
            'user_id' => $user->id,
            'full_name' => $user->name,
            'email' => $user->email,
            'phone' => $validated['phone'],
            'team_size' => $validated['team_size'],
            'source' => $validated['source'] ?? 'client-portal',
            'industry' => $validated['industry'] ?? null,
            'address' => $validated['address'] ?? null,
            'shift_time' => $validated['shift_time'] ?? null,
            'description' => $validated['description'] ?? null,
            'status' => 'New',
        ]);

        return response()->json([
            'message' => 'Enquiry submitted successfully.',
            'data' => $enquiry,
        ], Response::HTTP_CREATED);
    }
}
