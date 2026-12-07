<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoomController extends Controller
{
    /**
     * List rooms (admin).
     */
    public function index(Request $request): JsonResponse
    {
        $query = Room::query()->orderBy('id');

        if ($request->boolean('active_only')) {
            $query->where('is_active', true);
        }

        return response()->json([
            'data' => $query->get(),
        ], Response::HTTP_OK);
    }

    /**
     * Light update (e.g. is_active toggle).
     */
    public function update(Request $request, Room $room): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'is_active' => ['sometimes', 'required', 'boolean'],
        ]);

        $room->update($validated);

        return response()->json([
            'message' => 'Room updated successfully.',
            'data' => $room->fresh(),
        ], Response::HTTP_OK);
    }
}
