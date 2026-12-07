<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\ContactForm;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminSidebarCountsController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $now = Carbon::now()->utc();

        $enquiriesSince = $this->since($request->query('since_enquiries'), $now);
        $membersSince = $this->since($request->query('since_members'), $now);
        $bookingsSince = $this->since($request->query('since_bookings'), $now);

        $latestEnquiry = ContactForm::query()->latest('id')->first(['id', 'full_name']);
        $latestMember = User::query()->where('role', 'member')->latest('id')->first(['id', 'name']);
        $latestBooking = Booking::query()
            ->where('status', '!=', Booking::STATUS_CANCELLED)
            ->with(['user:id,name', 'room:id,name'])
            ->latest('id')
            ->first();

        return response()->json([
            'server_time' => $now->toIso8601String(),
            'enquiries' => [
                'new' => ContactForm::query()->where('created_at', '>', $enquiriesSince)->count(),
                'active' => ContactForm::query()->where('status', 'Active')->count(),
                'latest_label' => $latestEnquiry?->full_name,
            ],
            'members' => [
                'new' => User::query()->where('role', 'member')->where('created_at', '>', $membersSince)->count(),
                'latest_label' => $latestMember?->name,
            ],
            'bookings' => [
                'new' => Booking::query()
                    ->where('status', '!=', Booking::STATUS_CANCELLED)
                    ->where('created_at', '>', $bookingsSince)
                    ->count(),
                'confirmed' => Booking::query()->where('status', Booking::STATUS_CONFIRMED)->count(),
                'latest_label' => $latestBooking
                    ? trim(($latestBooking->user?->name ?? 'Member') . ' · ' . ($latestBooking->room?->name ?? 'Room'))
                    : null,
            ],
        ], Response::HTTP_OK);
    }

    /**
     * The "last seen" time sent by the browser, kept between 30 days ago and now.
     * With nothing sent (new browser) the last 24 hours count as new.
     */
    private function since(?string $raw, Carbon $now): Carbon
    {
        $default = $now->copy()->subDay();
        if (! $raw) {
            return $default;
        }

        try {
            $time = Carbon::parse($raw)->utc();
        } catch (\Throwable) {
            return $default;
        }

        if ($time->greaterThan($now)) {
            return $now;
        }

        $oldest = $now->copy()->subDays(30);

        return $time->lessThan($oldest) ? $oldest : $time;
    }
}