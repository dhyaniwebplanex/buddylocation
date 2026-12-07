<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTestimonialRequest;
use App\Models\Testimonial;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TestimonialController extends Controller
{
    /**
     * Public list of active testimonials.
     */
    public function index(): JsonResponse
    {
        $testimonials = Testimonial::active()->orderBy('id', 'desc')->get();

        return response()->json([
            'data' => $testimonials,
        ], Response::HTTP_OK);
    }

    /**
     * Admin list of all testimonials with pagination.
     */
    public function adminIndex(Request $request): JsonResponse
    {
        $perPage = (int) $request->query('per_page', 15);
        $testimonials = Testimonial::orderBy('id', 'desc')->paginate($perPage);

        return response()->json($testimonials, Response::HTTP_OK);
    }

    /**
     * Store a newly created testimonial.
     */
    public function store(StoreTestimonialRequest $request): JsonResponse
    {
        $testimonial = Testimonial::create($request->validated());

        return response()->json([
            'message' => 'Testimonial created successfully.',
            'data' => $testimonial,
        ], Response::HTTP_CREATED);
    }

    /**
     * Display the specified testimonial.
     */
    public function show(Testimonial $testimonial): JsonResponse
    {
        return response()->json([
            'data' => $testimonial,
        ], Response::HTTP_OK);
    }

    /**
     * Update the specified testimonial.
     */
    public function update(StoreTestimonialRequest $request, Testimonial $testimonial): JsonResponse
    {
        $testimonial->update($request->validated());

        return response()->json([
            'message' => 'Testimonial updated successfully.',
            'data' => $testimonial,
        ], Response::HTTP_OK);
    }

    /**
     * Remove the specified testimonial.
     */
    public function destroy(Testimonial $testimonial): JsonResponse
    {
        $testimonial->delete();

        return response()->json([
            'message' => 'Testimonial deleted successfully.',
        ], Response::HTTP_OK);
    }

    /**
     * Bulk delete testimonials.
     */
    public function bulkDelete(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['integer', 'exists:testimonials,id'],
        ]);

        $deletedCount = Testimonial::whereIn('id', $validated['ids'])->delete();

        return response()->json([
            'message' => "Successfully deleted {$deletedCount} testimonial(s).",
            'deleted_count' => $deletedCount,
        ], Response::HTTP_OK);
    }
}
