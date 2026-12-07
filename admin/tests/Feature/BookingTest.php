<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Room;
use App\Models\TeamMember;
use App\Models\User;
use Database\Seeders\RoomSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $member;
    private User $otherMember;
    private Room $meeting;
    private Room $executive;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoomSeeder::class);

        $this->admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->member = User::factory()->create([
            'role' => 'member',
            'is_active' => true,
            'account_type' => 'individual',
        ]);

        $this->otherMember = User::factory()->create([
            'role' => 'member',
            'is_active' => true,
            'account_type' => 'business',
        ]);

        $this->meeting = Room::where('slug', 'meeting')->firstOrFail();
        $this->executive = Room::where('slug', 'executive')->firstOrFail();
    }

    /**
     * @param  list<array{name: string, email?: string, phone?: string}>  $members
     * @return list<TeamMember>
     */
    private function createTeamMembers(User $company, array $members): array
    {
        $created = [];
        foreach ($members as $member) {
            $created[] = TeamMember::create([
                'company_user_id' => $company->id,
                'name' => $member['name'],
                'email' => $member['email'] ?? null,
                'phone' => $member['phone'] ?? null,
            ]);
        }

        return $created;
    }

    public function test_rooms_are_seeded(): void
    {
        $this->assertDatabaseCount('rooms', 5);
        $this->assertDatabaseHas('rooms', ['slug' => 'conference', 'name' => 'Conference']);
        $this->assertDatabaseHas('rooms', ['slug' => 'game-table', 'name' => 'Game Table']);
        $this->assertDatabaseHas('rooms', ['slug' => 'printing', 'name' => 'Printing']);
    }

    public function test_admin_can_create_full_day_and_time_slot_bookings(): void
    {
        $fullDay = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings', [
                'user_id' => $this->member->id,
                'room_id' => $this->meeting->id,
                'mode' => 'full_day',
                'date' => '2026-09-01',
                'notes' => 'All day event',
            ]);

        $fullDay->assertStatus(201)
            ->assertJsonPath('data.mode', 'full_day')
            ->assertJsonPath('data.status', 'confirmed');

        $starts = \Carbon\Carbon::parse($fullDay->json('data.starts_at'))->timezone('Asia/Kolkata');
        $ends = \Carbon\Carbon::parse($fullDay->json('data.ends_at'))->timezone('Asia/Kolkata');
        $this->assertSame('2026-09-01 00:00:00', $starts->format('Y-m-d H:i:s'));
        $this->assertSame('2026-09-02 00:00:00', $ends->format('Y-m-d H:i:s'));

        $slot = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings', [
                'user_id' => $this->member->id,
                'room_id' => $this->executive->id,
                'mode' => 'time_slot',
                'starts_at' => '2026-09-01 10:00:00',
                'ends_at' => '2026-09-01 12:00:00',
                // Client-supplied status must be ignored; always confirmed.
                'status' => 'pending',
            ]);

        $slot->assertStatus(201)
            ->assertJsonPath('data.mode', 'time_slot')
            ->assertJsonPath('data.status', 'confirmed');
    }

    public function test_overlapping_bookings_are_rejected_and_adjacent_allowed(): void
    {
        $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings', [
                'user_id' => $this->member->id,
                'room_id' => $this->meeting->id,
                'mode' => 'time_slot',
                'starts_at' => '2026-09-10 10:00:00',
                'ends_at' => '2026-09-10 12:00:00',
            ])->assertStatus(201);

        $overlap = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings', [
                'user_id' => $this->otherMember->id,
                'room_id' => $this->meeting->id,
                'mode' => 'time_slot',
                'starts_at' => '2026-09-10 11:00:00',
                'ends_at' => '2026-09-10 13:00:00',
            ]);

        $overlap->assertStatus(422);

        $adjacent = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings', [
                'user_id' => $this->otherMember->id,
                'room_id' => $this->meeting->id,
                'mode' => 'time_slot',
                'starts_at' => '2026-09-10 12:00:00',
                'ends_at' => '2026-09-10 14:00:00',
            ]);

        $adjacent->assertStatus(201)
            ->assertJsonPath('data.status', 'confirmed');
    }

    public function test_full_day_blocks_entire_day_for_same_room(): void
    {
        $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings', [
                'user_id' => $this->member->id,
                'room_id' => $this->meeting->id,
                'mode' => 'full_day',
                'date' => '2026-09-15',
            ])->assertStatus(201);

        $conflict = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings', [
                'user_id' => $this->otherMember->id,
                'room_id' => $this->meeting->id,
                'mode' => 'time_slot',
                'starts_at' => '2026-09-15 14:00:00',
                'ends_at' => '2026-09-15 16:00:00',
            ]);

        $conflict->assertStatus(422);

        // Different room is fine
        $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings', [
                'user_id' => $this->otherMember->id,
                'room_id' => $this->executive->id,
                'mode' => 'time_slot',
                'starts_at' => '2026-09-15 14:00:00',
                'ends_at' => '2026-09-15 16:00:00',
            ])->assertStatus(201)
            ->assertJsonPath('data.status', 'confirmed');
    }

    public function test_soft_delete_removes_booking_and_frees_overlap(): void
    {
        $create = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings', [
                'user_id' => $this->member->id,
                'room_id' => $this->meeting->id,
                'mode' => 'time_slot',
                'starts_at' => '2026-09-21 10:00:00',
                'ends_at' => '2026-09-21 12:00:00',
            ]);
        $create->assertStatus(201);
        $id = $create->json('data.id');

        $this->actingAs($this->admin, 'sanctum')
            ->deleteJson("/api/v1/admin/bookings/{$id}")
            ->assertStatus(200)
            ->assertJsonPath('message', 'Booking deleted successfully.');

        $this->assertSoftDeleted('bookings', ['id' => $id]);

        $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings', [
                'user_id' => $this->otherMember->id,
                'room_id' => $this->meeting->id,
                'mode' => 'time_slot',
                'starts_at' => '2026-09-21 10:00:00',
                'ends_at' => '2026-09-21 12:00:00',
            ])->assertStatus(201)
            ->assertJsonPath('data.status', 'confirmed');
    }

    public function test_admin_can_book_for_business_team_member(): void
    {
        $this->otherMember->update(['name' => 'Acme Corp']);
        $members = $this->createTeamMembers($this->otherMember, [
            ['name' => 'Alice Team', 'email' => 'alice@acme.test'],
            ['name' => 'Bob Team', 'email' => 'bob@acme.test'],
        ]);

        $res = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings', [
                'user_id' => $this->otherMember->id,
                'room_id' => $this->meeting->id,
                'mode' => 'full_day',
                'date' => '2026-09-22',
                'team_member_id' => $members[1]->id,
            ]);

        $res->assertStatus(201)
            ->assertJsonPath('data.team_member_id', $members[1]->id)
            ->assertJsonPath('data.booked_for_name', 'Bob Team')
            ->assertJsonPath('data.status', 'confirmed');
    }

    public function test_business_team_member_id_invalid_is_rejected(): void
    {
        $this->createTeamMembers($this->otherMember, [
            ['name' => 'Alice Team'],
        ]);

        $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings', [
                'user_id' => $this->otherMember->id,
                'room_id' => $this->meeting->id,
                'mode' => 'full_day',
                'date' => '2026-09-23',
                'team_member_id' => 99999,
            ])->assertStatus(422);
    }

    public function test_cannot_book_with_trashed_team_member_id(): void
    {
        $members = $this->createTeamMembers($this->otherMember, [
            ['name' => 'Alice Team'],
        ]);
        $members[0]->delete();

        $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings', [
                'user_id' => $this->otherMember->id,
                'room_id' => $this->meeting->id,
                'mode' => 'full_day',
                'date' => '2026-09-29',
                'team_member_id' => $members[0]->id,
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['team_member_id']);
    }

    public function test_member_can_create_own_booking_and_cannot_spoof_user_id(): void
    {
        $res = $this->actingAs($this->member, 'sanctum')
            ->postJson('/api/v1/user/bookings', [
                'user_id' => $this->otherMember->id,
                'room_id' => $this->meeting->id,
                'mode' => 'time_slot',
                'starts_at' => '2026-09-24 10:00:00',
                'ends_at' => '2026-09-24 11:00:00',
                'status' => 'pending',
            ]);

        $res->assertStatus(201)
            ->assertJsonPath('data.user_id', $this->member->id)
            ->assertJsonPath('data.status', 'pending');

        $this->assertDatabaseHas('bookings', [
            'user_id' => $this->member->id,
            'status' => Booking::STATUS_PENDING,
        ]);
        $this->assertDatabaseMissing('bookings', [
            'user_id' => $this->otherMember->id,
            'room_id' => $this->meeting->id,
        ]);
    }

    public function test_individual_member_cannot_send_team_member_id(): void
    {
        $company = User::factory()->create([
            'role' => 'member',
            'is_active' => true,
            'account_type' => 'business',
        ]);
        $members = $this->createTeamMembers($company, [
            ['name' => 'Other Co Member'],
        ]);

        $this->actingAs($this->member, 'sanctum')
            ->postJson('/api/v1/user/bookings', [
                'room_id' => $this->meeting->id,
                'mode' => 'full_day',
                'date' => '2026-10-05',
                'team_member_id' => $members[0]->id,
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['team_member_id']);
    }

    public function test_business_cannot_use_another_company_team_member_id(): void
    {
        $companyA = User::factory()->create([
            'role' => 'member',
            'is_active' => true,
            'account_type' => 'business',
            'name' => 'Company A',
        ]);
        $companyB = User::factory()->create([
            'role' => 'member',
            'is_active' => true,
            'account_type' => 'business',
            'name' => 'Company B',
        ]);
        $bMembers = $this->createTeamMembers($companyB, [
            ['name' => 'B Team Person'],
        ]);

        $this->actingAs($companyA, 'sanctum')
            ->postJson('/api/v1/user/bookings', [
                'room_id' => $this->meeting->id,
                'mode' => 'full_day',
                'date' => '2026-10-06',
                'team_member_id' => $bMembers[0]->id,
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['team_member_id']);
    }

    public function test_member_cannot_put_or_delete_admin_booking_routes(): void
    {
        $create = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings', [
                'user_id' => $this->member->id,
                'room_id' => $this->meeting->id,
                'mode' => 'full_day',
                'date' => '2026-10-07',
            ]);
        $create->assertStatus(201);
        $id = $create->json('data.id');

        $this->actingAs($this->member, 'sanctum')
            ->putJson("/api/v1/admin/bookings/{$id}", [
                'status' => 'cancelled',
            ])
            ->assertStatus(403);

        $this->actingAs($this->member, 'sanctum')
            ->deleteJson("/api/v1/admin/bookings/{$id}")
            ->assertStatus(403);
    }

    public function test_member_availability_shows_admin_busy_ranges_and_overlap_rejected(): void
    {
        $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings', [
                'user_id' => $this->otherMember->id,
                'room_id' => $this->meeting->id,
                'mode' => 'time_slot',
                'starts_at' => '2026-09-26 10:00:00',
                'ends_at' => '2026-09-26 12:00:00',
            ])->assertStatus(201);

        $avail = $this->actingAs($this->member, 'sanctum')
            ->getJson('/api/v1/user/bookings/availability?room_id='.$this->meeting->id.'&date=2026-09-26');

        $avail->assertStatus(200)
            ->assertJsonCount(1, 'data');

        $adminAvail = $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/v1/admin/bookings/availability?room_id='.$this->meeting->id.'&date=2026-09-26');

        $adminAvail->assertStatus(200)
            ->assertJsonCount(1, 'data');

        $this->actingAs($this->member, 'sanctum')
            ->postJson('/api/v1/user/bookings', [
                'room_id' => $this->meeting->id,
                'mode' => 'time_slot',
                'starts_at' => '2026-09-26 11:00:00',
                'ends_at' => '2026-09-26 13:00:00',
            ])->assertStatus(422);
    }

    public function test_admin_availability_excludes_booking_being_edited(): void
    {
        $create = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings', [
                'user_id' => $this->member->id,
                'room_id' => $this->executive->id,
                'mode' => 'full_day',
                'date' => '2026-09-28',
            ]);

        $create->assertStatus(201);
        $bookingId = $create->json('data.id');

        $withSelf = $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/v1/admin/bookings/availability?room_id='.$this->executive->id.'&date=2026-09-28');

        $withSelf->assertStatus(200)->assertJsonCount(1, 'data');

        $excluding = $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/v1/admin/bookings/availability?room_id='.$this->executive->id.'&date=2026-09-28&exclude_booking_id='.$bookingId);

        $excluding->assertStatus(200)->assertJsonCount(0, 'data');
    }

    public function test_month_availability_endpoint_returns_busy_dates_grouped_by_day(): void
    {
        $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings', [
                'user_id' => $this->member->id,
                'room_id' => $this->meeting->id,
                'mode' => 'time_slot',
                'starts_at' => '2026-09-10 10:00:00',
                'ends_at' => '2026-09-10 12:00:00',
            ])->assertStatus(201);

        $adminMonth = $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/v1/admin/bookings/month-availability?room_id='.$this->meeting->id.'&month=2026-09');

        $adminMonth->assertStatus(200)
            ->assertJsonPath('data.month', '2026-09')
            ->assertJsonPath('data.dates.2026-09-10.0.mode', 'time_slot');

        $userMonth = $this->actingAs($this->member, 'sanctum')
            ->getJson('/api/v1/user/bookings/month-availability?room_id='.$this->meeting->id.'&month=2026-09');

        $userMonth->assertStatus(200)
            ->assertJsonPath('data.month', '2026-09')
            ->assertJsonPath('data.dates.2026-09-10.0.mode', 'time_slot');
    }

    public function test_member_business_can_book_for_team_member(): void
    {
        $this->otherMember->update(['name' => 'Acme Corp']);
        $members = $this->createTeamMembers($this->otherMember, [
            ['name' => 'Carol Team', 'email' => 'carol@acme.test'],
        ]);

        $res = $this->actingAs($this->otherMember, 'sanctum')
            ->postJson('/api/v1/user/bookings', [
                'room_id' => $this->executive->id,
                'mode' => 'full_day',
                'date' => '2026-09-28',
                'team_member_id' => $members[0]->id,
            ]);

        $res->assertStatus(201)
            ->assertJsonPath('data.user_id', $this->otherMember->id)
            ->assertJsonPath('data.team_member_id', $members[0]->id)
            ->assertJsonPath('data.booked_for_name', 'Carol Team')
            ->assertJsonPath('data.status', 'pending');
    }

    public function test_member_sees_only_own_bookings(): void
    {
        Booking::create([
            'user_id' => $this->member->id,
            'room_id' => $this->meeting->id,
            'mode' => 'full_day',
            'starts_at' => '2026-09-25 00:00:00',
            'ends_at' => '2026-09-26 00:00:00',
            'status' => 'confirmed',
            'created_by' => $this->admin->id,
        ]);

        Booking::create([
            'user_id' => $this->otherMember->id,
            'room_id' => $this->executive->id,
            'mode' => 'full_day',
            'starts_at' => '2026-09-25 00:00:00',
            'ends_at' => '2026-09-26 00:00:00',
            'status' => 'confirmed',
            'created_by' => $this->admin->id,
        ]);

        $res = $this->actingAs($this->member, 'sanctum')
            ->getJson('/api/v1/user/bookings');

        $res->assertStatus(200)
            ->assertJsonPath('total', 1)
            ->assertJsonPath('data.0.user_id', $this->member->id);

        $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/v1/user/bookings')
            ->assertStatus(403);
    }

    public function test_admin_can_list_and_filter_bookings(): void
    {
        Booking::create([
            'user_id' => $this->member->id,
            'room_id' => $this->meeting->id,
            'mode' => 'full_day',
            'starts_at' => '2026-11-02 00:00:00',
            'ends_at' => '2026-11-03 00:00:00',
            'status' => 'confirmed',
            'created_by' => $this->admin->id,
        ]);

        Booking::create([
            'user_id' => $this->otherMember->id,
            'room_id' => $this->meeting->id,
            'mode' => 'time_slot',
            'starts_at' => '2026-11-02 10:00:00',
            'ends_at' => '2026-11-02 11:00:00',
            'status' => 'pending',
            'created_by' => $this->otherMember->id,
        ]);

        $byRoom = $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/v1/admin/bookings?room_id='.$this->meeting->id);
        $byRoom->assertStatus(200)->assertJsonPath('total', 2);

        $pending = $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/v1/admin/bookings?room_id='.$this->meeting->id.'&status=pending');
        $pending->assertStatus(200)
            ->assertJsonPath('total', 1)
            ->assertJsonPath('data.0.status', 'pending');

        $confirmed = $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/v1/admin/bookings?room_id='.$this->meeting->id.'&status=confirmed');
        $confirmed->assertStatus(200)
            ->assertJsonPath('total', 1)
            ->assertJsonPath('data.0.status', 'confirmed');
    }

    public function test_admin_can_filter_bookings_by_user_and_booked_for_name(): void
    {
        $this->otherMember->update(['name' => 'Acme Corp']);
        $members = $this->createTeamMembers($this->otherMember, [
            ['name' => 'Bob Team', 'email' => 'bob@acme.test', 'phone' => '111'],
            ['name' => 'Carol Team', 'email' => 'carol@acme.test', 'phone' => '222'],
        ]);

        Booking::create([
            'user_id' => $this->member->id,
            'room_id' => $this->meeting->id,
            'mode' => 'full_day',
            'starts_at' => '2026-11-05 00:00:00',
            'ends_at' => '2026-11-06 00:00:00',
            'status' => 'confirmed',
            'booked_for_name' => $this->member->name,
            'created_by' => $this->admin->id,
        ]);

        Booking::create([
            'user_id' => $this->otherMember->id,
            'room_id' => $this->executive->id,
            'mode' => 'full_day',
            'starts_at' => '2026-11-05 00:00:00',
            'ends_at' => '2026-11-06 00:00:00',
            'status' => 'confirmed',
            'booked_for_name' => 'Bob Team',
            'team_member_id' => $members[0]->id,
            'created_by' => $this->admin->id,
        ]);

        Booking::create([
            'user_id' => $this->otherMember->id,
            'room_id' => $this->meeting->id,
            'mode' => 'time_slot',
            'starts_at' => '2026-11-06 09:00:00',
            'ends_at' => '2026-11-06 11:00:00',
            'status' => 'confirmed',
            'booked_for_name' => 'Carol Team',
            'team_member_id' => $members[1]->id,
            'created_by' => $this->admin->id,
        ]);

        // Company / member user_id filter
        $byCompany = $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/v1/admin/bookings?user_id='.$this->otherMember->id);

        $byCompany->assertStatus(200)
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.user_id', $this->otherMember->id)
            ->assertJsonPath('data.1.user_id', $this->otherMember->id);

        // Individual member filter
        $byIndividual = $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/v1/admin/bookings?user_id='.$this->member->id);

        $byIndividual->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.user_id', $this->member->id);

        // Company + booked_for_name (team member)
        $byBookedFor = $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/v1/admin/bookings?user_id='.$this->otherMember->id.'&booked_for_name='.urlencode('Bob Team'));

        $byBookedFor->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.booked_for_name', 'Bob Team')
            ->assertJsonPath('data.0.user_id', $this->otherMember->id);

        // Combined room + user filter
        $combined = $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/v1/admin/bookings?user_id='.$this->otherMember->id.'&room_id='.$this->meeting->id);

        $combined->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.room_id', $this->meeting->id)
            ->assertJsonPath('data.0.booked_for_name', 'Carol Team');
    }

    public function test_dynamic_time_slots_accept_short_and_standard_durations(): void
    {
        $short = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings', [
                'user_id' => $this->member->id,
                'room_id' => $this->meeting->id,
                'mode' => 'time_slot',
                'starts_at' => '2026-10-10 10:00:00',
                'ends_at' => '2026-10-10 10:15:00',
            ]);

        $short->assertStatus(201)
            ->assertJsonPath('data.mode', 'time_slot')
            ->assertJsonPath('data.status', 'confirmed');

        // Adjacent 15-minute slot allowed (half-open)
        $adjacent = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings', [
                'user_id' => $this->member->id,
                'room_id' => $this->meeting->id,
                'mode' => 'time_slot',
                'starts_at' => '2026-10-10 10:15:00',
                'ends_at' => '2026-10-10 10:30:00',
            ]);

        $adjacent->assertStatus(201);

        $twoHour = $this->actingAs($this->otherMember, 'sanctum')
            ->postJson('/api/v1/user/bookings', [
                'room_id' => $this->executive->id,
                'mode' => 'time_slot',
                'starts_at' => '2026-10-10 10:00:00',
                'ends_at' => '2026-10-10 12:00:00',
            ]);

        $twoHour->assertStatus(201)
            ->assertJsonPath('data.user_id', $this->otherMember->id)
            ->assertJsonPath('data.mode', 'time_slot');

        // Custom 5-minute-aligned times (e.g. Design Kit picker 2:35–3:05 PM)
        $custom = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings', [
                'user_id' => $this->member->id,
                'room_id' => $this->meeting->id,
                'mode' => 'time_slot',
                'starts_at' => '2026-10-12 14:35:00',
                'ends_at' => '2026-10-12 15:05:00',
            ]);

        $custom->assertStatus(201)
            ->assertJsonPath('data.mode', 'time_slot')
            ->assertJsonPath('data.status', 'confirmed');
    }

    public function test_dynamic_time_slots_reject_invalid_ranges(): void
    {
        $tooShort = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings', [
                'user_id' => $this->member->id,
                'room_id' => $this->meeting->id,
                'mode' => 'time_slot',
                'starts_at' => '2026-10-11 10:00:00',
                'ends_at' => '2026-10-11 10:04:00',
            ]);
        $tooShort->assertStatus(422);

        $misaligned = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings', [
                'user_id' => $this->member->id,
                'room_id' => $this->meeting->id,
                'mode' => 'time_slot',
                'starts_at' => '2026-10-11 09:07:00',
                'ends_at' => '2026-10-11 09:30:00',
            ]);
        $misaligned->assertStatus(422);

        $endBeforeStart = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings', [
                'user_id' => $this->member->id,
                'room_id' => $this->meeting->id,
                'mode' => 'time_slot',
                'starts_at' => '2026-10-11 11:00:00',
                'ends_at' => '2026-10-11 10:00:00',
            ]);
        $endBeforeStart->assertStatus(422);

        $outsideHours = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings', [
                'user_id' => $this->member->id,
                'room_id' => $this->meeting->id,
                'mode' => 'time_slot',
                'starts_at' => '2026-10-11 08:00:00',
                'ends_at' => '2026-10-11 09:00:00',
            ]);
        $outsideHours->assertStatus(422);

        $endsAfterClose = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings', [
                'user_id' => $this->member->id,
                'room_id' => $this->meeting->id,
                'mode' => 'time_slot',
                'starts_at' => '2026-10-11 18:00:00',
                'ends_at' => '2026-10-11 19:30:00',
            ]);
        $endsAfterClose->assertStatus(422);

        $crossDay = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings', [
                'user_id' => $this->member->id,
                'room_id' => $this->meeting->id,
                'mode' => 'time_slot',
                'starts_at' => '2026-10-11 18:00:00',
                'ends_at' => '2026-10-12 10:00:00',
            ]);
        $crossDay->assertStatus(422);

        // Member path also rejects misaligned times
        $this->actingAs($this->member, 'sanctum')
            ->postJson('/api/v1/user/bookings', [
                'room_id' => $this->meeting->id,
                'mode' => 'time_slot',
                'starts_at' => '2026-10-12 09:07:00',
                'ends_at' => '2026-10-12 09:30:00',
            ])->assertStatus(422);
    }

    public function test_full_day_conference_allocates_up_to_allowance(): void
    {
        $conference = Room::where('slug', 'conference')->firstOrFail();

        $first = $this->actingAs($this->member, 'sanctum')
            ->postJson('/api/v1/user/bookings', [
                'room_id' => $conference->id,
                'mode' => 'full_day',
                'date' => '2026-12-01',
            ]);
        $first->assertStatus(201)
            ->assertJsonPath('data.is_complimentary', true)
            ->assertJsonPath('data.complimentary_minutes', 120);

        $remaining = $this->actingAs($this->member, 'sanctum')
            ->getJson('/api/v1/user/bookings/complimentary?date=2026-12-01');
        $remaining->assertStatus(200)
            ->assertJsonPath('data.used_minutes', 120)
            ->assertJsonPath('data.remaining_minutes', 0)
            ->assertJsonPath('data.period_start', '2026-12-01')
            ->assertJsonPath('data.period_end', '2026-12-31');

        $second = $this->actingAs($this->member, 'sanctum')
            ->postJson('/api/v1/user/bookings', [
                'room_id' => $conference->id,
                'mode' => 'full_day',
                'date' => '2026-12-02',
            ]);
        $second->assertStatus(201)
            ->assertJsonPath('data.is_complimentary', false)
            ->assertJsonPath('data.complimentary_minutes', 0);
    }

    public function test_time_slot_then_full_day_shares_remaining_pool(): void
    {
        $conference = Room::where('slug', 'conference')->firstOrFail();

        // Member auto-complimentary requires duration ≥ 120 minutes.
        $slot = $this->actingAs($this->member, 'sanctum')
            ->postJson('/api/v1/user/bookings', [
                'room_id' => $conference->id,
                'mode' => 'time_slot',
                'starts_at' => '2026-12-03 10:00:00',
                'ends_at' => '2026-12-03 12:00:00',
            ]);
        $slot->assertStatus(201)
            ->assertJsonPath('data.complimentary_minutes', 120)
            ->assertJsonPath('data.is_complimentary', true);

        $fullDay = $this->actingAs($this->member, 'sanctum')
            ->postJson('/api/v1/user/bookings', [
                'room_id' => $conference->id,
                'mode' => 'full_day',
                'date' => '2026-12-04',
            ]);
        $fullDay->assertStatus(201)
            ->assertJsonPath('data.complimentary_minutes', 0)
            ->assertJsonPath('data.is_complimentary', false);
    }

    public function test_time_slot_partial_allocation_when_over_remaining(): void
    {
        $conference = Room::where('slug', 'conference')->firstOrFail();

        $slot = $this->actingAs($this->member, 'sanctum')
            ->postJson('/api/v1/user/bookings', [
                'room_id' => $conference->id,
                'mode' => 'time_slot',
                'starts_at' => '2026-12-05 10:00:00',
                'ends_at' => '2026-12-05 12:00:00',
            ]);
        $slot->assertStatus(201)
            ->assertJsonPath('data.complimentary_minutes', 120)
            ->assertJsonPath('data.is_complimentary', true);

        $remaining = $this->actingAs($this->member, 'sanctum')
            ->getJson('/api/v1/user/bookings/complimentary?date=2026-12-05');
        $remaining->assertStatus(200)
            ->assertJsonPath('data.used_minutes', 120)
            ->assertJsonPath('data.remaining_minutes', 0);

        // Exhausted pool still books with 0 free minutes (no 422).
        $extra = $this->actingAs($this->member, 'sanctum')
            ->postJson('/api/v1/user/bookings', [
                'room_id' => $conference->id,
                'mode' => 'time_slot',
                'starts_at' => '2026-12-05 13:00:00',
                'ends_at' => '2026-12-05 13:30:00',
            ]);
        $extra->assertStatus(201)
            ->assertJsonPath('data.complimentary_minutes', 0)
            ->assertJsonPath('data.is_complimentary', false);

        // Next IST month resets allowance; auto-complimentary still requires ≥ 2h.
        $nextMonth = $this->actingAs($this->member, 'sanctum')
            ->postJson('/api/v1/user/bookings', [
                'room_id' => $conference->id,
                'mode' => 'time_slot',
                'starts_at' => '2027-01-05 10:00:00',
                'ends_at' => '2027-01-05 12:00:00',
            ]);
        $nextMonth->assertStatus(201)
            ->assertJsonPath('data.complimentary_minutes', 120)
            ->assertJsonPath('data.is_complimentary', true);
    }

    public function test_company_shares_one_conference_complimentary_pool(): void
    {
        $conference = Room::where('slug', 'conference')->firstOrFail();
        $this->otherMember->update(['name' => 'Acme Corp']);
        $members = $this->createTeamMembers($this->otherMember, [
            ['name' => 'Team A', 'email' => 'a@acme.test'],
            ['name' => 'Team B', 'email' => 'b@acme.test'],
        ]);

        $fullDay = $this->actingAs($this->otherMember, 'sanctum')
            ->postJson('/api/v1/user/bookings', [
                'room_id' => $conference->id,
                'mode' => 'full_day',
                'date' => '2026-12-07',
                'team_member_id' => $members[0]->id,
            ]);
        $fullDay->assertStatus(201)
            ->assertJsonPath('data.complimentary_minutes', 120);

        $slot = $this->actingAs($this->otherMember, 'sanctum')
            ->postJson('/api/v1/user/bookings', [
                'room_id' => $conference->id,
                'mode' => 'time_slot',
                'starts_at' => '2026-12-08 10:00:00',
                'ends_at' => '2026-12-08 10:30:00',
                'team_member_id' => $members[1]->id,
            ]);
        $slot->assertStatus(201)
            ->assertJsonPath('data.complimentary_minutes', 0)
            ->assertJsonPath('data.is_complimentary', false);

        $remaining = $this->actingAs($this->otherMember, 'sanctum')
            ->getJson('/api/v1/user/bookings/complimentary?date=2026-12-07');
        $remaining->assertStatus(200)
            ->assertJsonPath('data.allowance_minutes', 120)
            ->assertJsonPath('data.used_minutes', 120)
            ->assertJsonPath('data.remaining_minutes', 0)
            ->assertJsonPath('data.room', 'conference')
            ->assertJsonPath('data.period_start', '2026-12-01')
            ->assertJsonPath('data.period_end', '2026-12-31');
    }

    public function test_complimentary_summary_returns_ist_month_period_bounds(): void
    {
        $conference = Room::where('slug', 'conference')->firstOrFail();

        $this->actingAs($this->member, 'sanctum')
            ->postJson('/api/v1/user/bookings', [
                'room_id' => $conference->id,
                'mode' => 'time_slot',
                'starts_at' => '2026-08-15 10:00:00',
                'ends_at' => '2026-08-15 12:00:00',
            ])
            ->assertStatus(201)
            ->assertJsonPath('data.complimentary_minutes', 120);

        $summary = $this->actingAs($this->member, 'sanctum')
            ->getJson('/api/v1/user/bookings/complimentary?date=2026-08-15');
        $summary->assertStatus(200)
            ->assertJsonPath('data.period_start', '2026-08-01')
            ->assertJsonPath('data.period_end', '2026-08-31')
            ->assertJsonPath('data.allowance_minutes', 120)
            ->assertJsonPath('data.used_minutes', 120)
            ->assertJsonPath('data.remaining_minutes', 0);
    }

    public function test_meeting_full_day_never_gets_complimentary(): void
    {
        $fullDay = $this->actingAs($this->member, 'sanctum')
            ->postJson('/api/v1/user/bookings', [
                'room_id' => $this->meeting->id,
                'mode' => 'full_day',
                'date' => '2026-12-08',
            ]);
        $fullDay->assertStatus(201)
            ->assertJsonPath('data.is_complimentary', false)
            ->assertJsonPath('data.complimentary_minutes', 0);

        $meetingSlot = $this->actingAs($this->member, 'sanctum')
            ->postJson('/api/v1/user/bookings', [
                'room_id' => $this->meeting->id,
                'mode' => 'time_slot',
                'starts_at' => '2026-12-09 10:00:00',
                'ends_at' => '2026-12-09 12:00:00',
            ]);
        $meetingSlot->assertStatus(201)
            ->assertJsonPath('data.is_complimentary', false)
            ->assertJsonPath('data.complimentary_minutes', 0);

        $remaining = $this->actingAs($this->member, 'sanctum')
            ->getJson('/api/v1/user/bookings/complimentary?date=2026-12-09');
        $remaining->assertStatus(200)
            ->assertJsonPath('data.used_minutes', 0)
            ->assertJsonPath('data.remaining_minutes', 120);
    }

    public function test_admin_extra_and_settings_affect_allocation(): void
    {
        $conference = Room::where('slug', 'conference')->firstOrFail();

        $settings = $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/v1/admin/bookings/complimentary-settings');
        $settings->assertStatus(200)
            ->assertJsonPath('data.minutes', 120)
            ->assertJsonPath('data.hours', 2);

        $extraFullDay = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings', [
                'user_id' => $this->member->id,
                'room_id' => $conference->id,
                'mode' => 'full_day',
                'date' => '2026-12-10',
                'is_complimentary' => false,
            ]);
        $extraFullDay->assertStatus(201)
            ->assertJsonPath('data.is_complimentary', false)
            ->assertJsonPath('data.complimentary_minutes', 0);

        $comp = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings', [
                'user_id' => $this->member->id,
                'room_id' => $conference->id,
                'mode' => 'time_slot',
                'starts_at' => '2026-12-11 10:00:00',
                'ends_at' => '2026-12-11 12:00:00',
                'is_complimentary' => true,
            ]);
        $comp->assertStatus(201)
            ->assertJsonPath('data.complimentary_minutes', 120);

        $adminRemaining = $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/v1/admin/bookings/complimentary?user_id='.$this->member->id.'&date=2026-12-11');
        $adminRemaining->assertStatus(200)
            ->assertJsonPath('data.used_minutes', 120)
            ->assertJsonPath('data.remaining_minutes', 0);

        $put = $this->actingAs($this->admin, 'sanctum')
            ->putJson('/api/v1/admin/bookings/complimentary-settings', [
                'hours' => 3,
            ]);
        $put->assertStatus(200)
            ->assertJsonPath('data.minutes', 180)
            ->assertJsonPath('data.hours', 3);

        $afterSettings = $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/v1/admin/bookings/complimentary?user_id='.$this->member->id.'&date=2026-12-11');
        $afterSettings->assertStatus(200)
            ->assertJsonPath('data.allowance_minutes', 180)
            ->assertJsonPath('data.used_minutes', 120)
            ->assertJsonPath('data.remaining_minutes', 60);

        // With 180 allowance, Full Day can take 180 free minutes for another user month.
        $this->actingAs($this->admin, 'sanctum')
            ->putJson('/api/v1/admin/bookings/complimentary-settings', [
                'minutes' => 180,
            ])->assertStatus(200);

        $fullDay180 = $this->actingAs($this->otherMember, 'sanctum')
            ->postJson('/api/v1/user/bookings', [
                'room_id' => $conference->id,
                'mode' => 'full_day',
                'date' => '2026-12-12',
            ]);
        $fullDay180->assertStatus(201)
            ->assertJsonPath('data.complimentary_minutes', 180)
            ->assertJsonPath('data.is_complimentary', true);

        // Reset for other tests that assume 120.
        $this->actingAs($this->admin, 'sanctum')
            ->putJson('/api/v1/admin/bookings/complimentary-settings', [
                'minutes' => 120,
            ])->assertStatus(200);
    }

    public function test_admin_can_flip_complimentary_and_extra_flags(): void
    {
        $conference = Room::where('slug', 'conference')->firstOrFail();

        $comp = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings', [
                'user_id' => $this->member->id,
                'room_id' => $conference->id,
                'mode' => 'time_slot',
                'starts_at' => '2026-12-15 10:00:00',
                'ends_at' => '2026-12-15 11:00:00',
                'is_complimentary' => true,
            ]);
        $comp->assertStatus(201)
            ->assertJsonPath('data.is_complimentary', true)
            ->assertJsonPath('data.complimentary_minutes', 60);
        $compId = $comp->json('data.id');

        $extra = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings', [
                'user_id' => $this->member->id,
                'room_id' => $conference->id,
                'mode' => 'time_slot',
                'starts_at' => '2026-12-15 11:00:00',
                'ends_at' => '2026-12-15 12:00:00',
                'is_complimentary' => false,
            ]);
        $extra->assertStatus(201)
            ->assertJsonPath('data.is_complimentary', false)
            ->assertJsonPath('data.complimentary_minutes', 0);
        $extraId = $extra->json('data.id');

        $remaining = $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/v1/admin/bookings/complimentary?user_id='.$this->member->id.'&date=2026-12-15');
        $remaining->assertStatus(200)
            ->assertJsonPath('data.used_minutes', 60)
            ->assertJsonPath('data.remaining_minutes', 60);

        $flipToComp = $this->actingAs($this->admin, 'sanctum')
            ->putJson("/api/v1/admin/bookings/{$extraId}", [
                'is_complimentary' => true,
            ]);
        $flipToComp->assertStatus(200)
            ->assertJsonPath('data.is_complimentary', true)
            ->assertJsonPath('data.complimentary_minutes', 60);

        $remaining2 = $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/v1/admin/bookings/complimentary?user_id='.$this->member->id.'&date=2026-12-15');
        $remaining2->assertStatus(200)
            ->assertJsonPath('data.used_minutes', 120)
            ->assertJsonPath('data.remaining_minutes', 0);

        $flipToExtra = $this->actingAs($this->admin, 'sanctum')
            ->putJson("/api/v1/admin/bookings/{$compId}", [
                'is_complimentary' => false,
            ]);
        $flipToExtra->assertStatus(200)
            ->assertJsonPath('data.is_complimentary', false)
            ->assertJsonPath('data.complimentary_minutes', 0);

        $remaining3 = $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/v1/admin/bookings/complimentary?user_id='.$this->member->id.'&date=2026-12-15');
        $remaining3->assertStatus(200)
            ->assertJsonPath('data.used_minutes', 60)
            ->assertJsonPath('data.remaining_minutes', 60);

        // Member cannot force Extra; exhausted remainder still books with 0 free.
        // Auto-complimentary only when duration ≥ 120; with 60 remaining that still allocates 60.
        $memberOver = $this->actingAs($this->member, 'sanctum')
            ->postJson('/api/v1/user/bookings', [
                'room_id' => $conference->id,
                'mode' => 'time_slot',
                'starts_at' => '2026-12-15 14:00:00',
                'ends_at' => '2026-12-15 16:00:00',
                'is_complimentary' => false,
            ]);
        $memberOver->assertStatus(201)
            ->assertJsonPath('data.complimentary_minutes', 60)
            ->assertJsonPath('data.is_complimentary', true);
    }

    public function test_update_reallocates_complimentary_minutes_excluding_self(): void
    {
        $conference = Room::where('slug', 'conference')->firstOrFail();

        $create = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings', [
                'user_id' => $this->member->id,
                'room_id' => $conference->id,
                'mode' => 'time_slot',
                'starts_at' => '2026-12-14 10:00:00',
                'ends_at' => '2026-12-14 12:00:00',
                'is_complimentary' => true,
            ]);
        $create->assertStatus(201)
            ->assertJsonPath('data.complimentary_minutes', 120);
        $id = $create->json('data.id');

        // Extending beyond allowance still succeeds with partial free minutes (cap at 120).
        $extend = $this->actingAs($this->admin, 'sanctum')
            ->putJson("/api/v1/admin/bookings/{$id}", [
                'mode' => 'time_slot',
                'starts_at' => '2026-12-14 10:00:00',
                'ends_at' => '2026-12-14 13:00:00',
                'is_complimentary' => true,
            ]);
        $extend->assertStatus(200)
            ->assertJsonPath('data.complimentary_minutes', 120)
            ->assertJsonPath('data.is_complimentary', true);

        // Same duration moved later still OK (exclude self from used minutes)
        $same = $this->actingAs($this->admin, 'sanctum')
            ->putJson("/api/v1/admin/bookings/{$id}", [
                'mode' => 'time_slot',
                'starts_at' => '2026-12-14 10:00:00',
                'ends_at' => '2026-12-14 12:00:00',
                'is_complimentary' => true,
            ]);
        $same->assertStatus(200)
            ->assertJsonPath('data.complimentary_minutes', 120)
            ->assertJsonPath('data.is_complimentary', true);
    }

    public function test_delete_frees_complimentary_minutes(): void
    {
        $conference = Room::where('slug', 'conference')->firstOrFail();

        $create = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings', [
                'user_id' => $this->member->id,
                'room_id' => $conference->id,
                'mode' => 'full_day',
                'date' => '2026-12-15',
                'is_complimentary' => true,
            ]);
        $create->assertStatus(201)
            ->assertJsonPath('data.complimentary_minutes', 120);
        $id = $create->json('data.id');

        $blocked = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings', [
                'user_id' => $this->member->id,
                'room_id' => $conference->id,
                'mode' => 'time_slot',
                'starts_at' => '2026-12-16 12:00:00',
                'ends_at' => '2026-12-16 12:05:00',
                'is_complimentary' => true,
            ]);
        $blocked->assertStatus(201)
            ->assertJsonPath('data.complimentary_minutes', 0);

        $this->actingAs($this->admin, 'sanctum')
            ->deleteJson("/api/v1/admin/bookings/{$id}")
            ->assertStatus(200);

        $again = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings', [
                'user_id' => $this->member->id,
                'room_id' => $conference->id,
                'mode' => 'time_slot',
                'starts_at' => '2026-12-16 13:00:00',
                'ends_at' => '2026-12-16 13:05:00',
                'is_complimentary' => true,
            ]);
        $again->assertStatus(201)
            ->assertJsonPath('data.complimentary_minutes', 5)
            ->assertJsonPath('data.is_complimentary', true);
    }

    public function test_trashed_user_cannot_be_booked(): void
    {
        $this->member->delete();

        $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings', [
                'user_id' => $this->member->id,
                'room_id' => $this->meeting->id,
                'mode' => 'full_day',
                'date' => '2026-12-20',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['user_id']);
    }

    public function test_admin_bulk_creates_time_slot_bookings_for_multiple_dates(): void
    {
        $res = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings/bulk', [
                'user_id' => $this->member->id,
                'room_id' => $this->meeting->id,
                'dates' => ['2026-09-01', '2026-09-02', '2026-09-03'],
                'start_time' => '10:00',
                'end_time' => '11:00',
                'notes' => 'Recurring series',
            ]);

        $res->assertStatus(201)
            ->assertJsonPath('message', 'Created 3 bookings.')
            ->assertJsonCount(3, 'data');

        $this->assertDatabaseCount('bookings', 3);
        foreach (['2026-09-01', '2026-09-02', '2026-09-03'] as $date) {
            $this->assertDatabaseHas('bookings', [
                'user_id' => $this->member->id,
                'room_id' => $this->meeting->id,
                'mode' => 'time_slot',
                'status' => 'confirmed',
                'notes' => 'Recurring series',
            ]);
            $row = Booking::query()
                ->whereDate('starts_at', $date)
                ->first();
            $this->assertNotNull($row);
            $starts = $row->starts_at->timezone('Asia/Kolkata');
            $ends = $row->ends_at->timezone('Asia/Kolkata');
            $this->assertSame($date.' 10:00:00', $starts->format('Y-m-d H:i:s'));
            $this->assertSame($date.' 11:00:00', $ends->format('Y-m-d H:i:s'));
            $this->assertSame('time_slot', $row->mode);
        }
    }

    public function test_admin_bulk_overlap_on_one_date_creates_zero_rows(): void
    {
        $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings', [
                'user_id' => $this->otherMember->id,
                'room_id' => $this->meeting->id,
                'mode' => 'time_slot',
                'starts_at' => '2026-09-02 10:30:00',
                'ends_at' => '2026-09-02 11:30:00',
            ])->assertStatus(201);

        $before = Booking::query()->count();

        $res = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings/bulk', [
                'user_id' => $this->member->id,
                'room_id' => $this->meeting->id,
                'dates' => ['2026-09-01', '2026-09-02', '2026-09-03'],
                'start_time' => '10:00',
                'end_time' => '11:00',
            ]);

        $res->assertStatus(422)
            ->assertJsonValidationErrors(['dates']);

        $this->assertSame($before, Booking::query()->count());
    }

    public function test_admin_bulk_rejects_sunday_in_dates(): void
    {
        $res = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings/bulk', [
                'user_id' => $this->member->id,
                'room_id' => $this->meeting->id,
                'dates' => ['2026-09-01', '2026-09-06'],
                'start_time' => '10:00',
                'end_time' => '11:00',
            ]);

        $res->assertStatus(422);
        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_admin_bulk_complimentary_allocates_sequentially_by_date(): void
    {
        $conference = Room::where('slug', 'conference')->firstOrFail();

        $res = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings/bulk', [
                'user_id' => $this->member->id,
                'room_id' => $conference->id,
                'dates' => ['2026-12-01', '2026-12-02', '2026-12-03'],
                'start_time' => '10:00',
                'end_time' => '11:00',
                'is_complimentary' => true,
            ]);

        $res->assertStatus(201)->assertJsonCount(3, 'data');

        $minutes = collect($res->json('data'))
            ->sortBy('starts_at')
            ->pluck('complimentary_minutes')
            ->values()
            ->all();

        $this->assertSame([60, 60, 0], $minutes);
        $this->assertTrue((bool) $res->json('data.0.is_complimentary'));
        $this->assertTrue((bool) $res->json('data.1.is_complimentary'));
        $this->assertFalse((bool) $res->json('data.2.is_complimentary'));
    }

    public function test_admin_bulk_rejects_empty_and_duplicate_dates(): void
    {
        $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings/bulk', [
                'user_id' => $this->member->id,
                'room_id' => $this->meeting->id,
                'dates' => [],
                'start_time' => '10:00',
                'end_time' => '11:00',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['dates']);

        $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings/bulk', [
                'user_id' => $this->member->id,
                'room_id' => $this->meeting->id,
                'dates' => ['2026-09-01', '2026-09-01'],
                'start_time' => '10:00',
                'end_time' => '11:00',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['dates.0']);
    }

    public function test_admin_bulk_allows_more_than_sixty_two_dates(): void
    {
        $dates = [];
        $cursor = \Carbon\Carbon::parse('2026-09-01', 'Asia/Kolkata');
        while (count($dates) < 70) {
            if (! $cursor->isSunday()) {
                $dates[] = $cursor->format('Y-m-d');
            }
            $cursor->addDay();
        }

        $this->assertCount(70, $dates);

        $res = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings/bulk', [
                'user_id' => $this->member->id,
                'room_id' => $this->meeting->id,
                'dates' => $dates,
                'start_time' => '10:00',
                'end_time' => '11:00',
            ]);

        $res->assertStatus(201)
            ->assertJsonPath('message', 'Created 70 bookings.')
            ->assertJsonCount(70, 'data')
            ->assertJsonMissingValidationErrors(['dates']);

        $this->assertDatabaseCount('bookings', 70);
    }

    public function test_admin_bulk_rejects_invalid_time_slots(): void
    {
        $outsideHours = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings/bulk', [
                'user_id' => $this->member->id,
                'room_id' => $this->meeting->id,
                'dates' => ['2026-09-01'],
                'start_time' => '09:00',
                'end_time' => '10:00',
            ]);
        $outsideHours->assertStatus(422);

        $tooShort = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings/bulk', [
                'user_id' => $this->member->id,
                'room_id' => $this->meeting->id,
                'dates' => ['2026-09-01'],
                'start_time' => '10:00',
                'end_time' => '10:04',
            ]);
        $tooShort->assertStatus(422);

        $misaligned = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings/bulk', [
                'user_id' => $this->member->id,
                'room_id' => $this->meeting->id,
                'dates' => ['2026-09-01'],
                'start_time' => '10:07',
                'end_time' => '10:30',
            ]);
        $misaligned->assertStatus(422);

        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_admin_bulk_allows_adjacent_half_open_slots(): void
    {
        $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings', [
                'user_id' => $this->otherMember->id,
                'room_id' => $this->meeting->id,
                'mode' => 'time_slot',
                'starts_at' => '2026-09-01 10:00:00',
                'ends_at' => '2026-09-01 12:00:00',
            ])->assertStatus(201);

        $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings/bulk', [
                'user_id' => $this->member->id,
                'room_id' => $this->meeting->id,
                'dates' => ['2026-09-01'],
                'start_time' => '12:00',
                'end_time' => '14:00',
            ])
            ->assertStatus(201)
            ->assertJsonCount(1, 'data');
    }

    public function test_admin_bulk_fails_when_full_day_blocks_one_date(): void
    {
        $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings', [
                'user_id' => $this->otherMember->id,
                'room_id' => $this->meeting->id,
                'mode' => 'full_day',
                'date' => '2026-09-02',
            ])->assertStatus(201);

        $before = Booking::query()->count();

        $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings/bulk', [
                'user_id' => $this->member->id,
                'room_id' => $this->meeting->id,
                'dates' => ['2026-09-01', '2026-09-02', '2026-09-03'],
                'start_time' => '14:00',
                'end_time' => '15:00',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['dates']);

        $this->assertSame($before, Booking::query()->count());
    }

    public function test_admin_bulk_meeting_room_gets_zero_complimentary(): void
    {
        $res = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings/bulk', [
                'user_id' => $this->member->id,
                'room_id' => $this->meeting->id,
                'dates' => ['2026-09-01', '2026-09-02'],
                'start_time' => '10:00',
                'end_time' => '11:00',
                'is_complimentary' => true,
            ]);

        $res->assertStatus(201);
        foreach ($res->json('data') as $row) {
            $this->assertSame(0, $row['complimentary_minutes']);
            $this->assertFalse($row['is_complimentary']);
        }
    }

    public function test_admin_bulk_is_complimentary_false_saves_as_extra(): void
    {
        $conference = Room::where('slug', 'conference')->firstOrFail();

        $res = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings/bulk', [
                'user_id' => $this->member->id,
                'room_id' => $conference->id,
                'dates' => ['2026-12-01', '2026-12-02'],
                'start_time' => '10:00',
                'end_time' => '11:00',
                'is_complimentary' => false,
            ]);

        $res->assertStatus(201);
        foreach ($res->json('data') as $row) {
            $this->assertSame(0, $row['complimentary_minutes']);
            $this->assertFalse($row['is_complimentary']);
        }

        $summary = $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/v1/admin/bookings/complimentary?user_id='.$this->member->id.'&date=2026-12-01');
        $summary->assertStatus(200)
            ->assertJsonPath('data.used_minutes', 0)
            ->assertJsonPath('data.remaining_minutes', 120);
    }

    public function test_non_admin_cannot_bulk_create_bookings(): void
    {
        $this->actingAs($this->member, 'sanctum')
            ->postJson('/api/v1/admin/bookings/bulk', [
                'user_id' => $this->member->id,
                'room_id' => $this->meeting->id,
                'dates' => ['2026-09-01'],
                'start_time' => '10:00',
                'end_time' => '11:00',
            ])
            ->assertStatus(403);

        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_admin_bulk_applies_business_team_member_to_all_rows(): void
    {
        $members = $this->createTeamMembers($this->otherMember, [
            ['name' => 'Alice Team'],
            ['name' => 'Bob Team'],
        ]);

        $res = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings/bulk', [
                'user_id' => $this->otherMember->id,
                'room_id' => $this->executive->id,
                'dates' => ['2026-09-01', '2026-09-02'],
                'start_time' => '10:00',
                'end_time' => '11:00',
                'team_member_id' => $members[1]->id,
                'booked_for_name' => 'Bob Team',
            ]);

        $res->assertStatus(201)->assertJsonCount(2, 'data');
        foreach ($res->json('data') as $row) {
            $this->assertSame($members[1]->id, $row['team_member_id']);
            $this->assertSame('Bob Team', $row['booked_for_name']);
            $this->assertSame($this->otherMember->id, $row['user_id']);
        }
    }

    public function test_member_create_is_pending_and_sends_new_booking_mail(): void
    {
        \Illuminate\Support\Facades\Mail::fake();

        $res = $this->actingAs($this->member, 'sanctum')
            ->postJson('/api/v1/user/bookings', [
                'room_id' => $this->meeting->id,
                'mode' => 'time_slot',
                'starts_at' => '2026-11-02 10:00:00',
                'ends_at' => '2026-11-02 11:00:00',
            ]);

        $res->assertStatus(201)
            ->assertJsonPath('data.status', Booking::STATUS_PENDING);

        \Illuminate\Support\Facades\Mail::assertSent(\App\Mail\NewBookingMail::class);
    }

    public function test_admin_create_and_bulk_are_confirmed_without_mail(): void
    {
        \Illuminate\Support\Facades\Mail::fake();

        $single = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings', [
                'user_id' => $this->member->id,
                'room_id' => $this->meeting->id,
                'mode' => 'time_slot',
                'starts_at' => '2026-11-03 10:00:00',
                'ends_at' => '2026-11-03 11:00:00',
            ]);

        $single->assertStatus(201)
            ->assertJsonPath('data.status', Booking::STATUS_CONFIRMED);

        $bulk = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings/bulk', [
                'user_id' => $this->member->id,
                'room_id' => $this->executive->id,
                'dates' => ['2026-11-04', '2026-11-05'],
                'start_time' => '10:00',
                'end_time' => '11:00',
            ]);

        $bulk->assertStatus(201);
        foreach ($bulk->json('data') as $row) {
            $this->assertSame(Booking::STATUS_CONFIRMED, $row['status']);
        }

        \Illuminate\Support\Facades\Mail::assertNothingSent();
    }

    public function test_pending_member_booking_blocks_slot_for_others(): void
    {
        $this->actingAs($this->member, 'sanctum')
            ->postJson('/api/v1/user/bookings', [
                'room_id' => $this->meeting->id,
                'mode' => 'time_slot',
                'starts_at' => '2026-11-06 10:00:00',
                'ends_at' => '2026-11-06 12:00:00',
            ])
            ->assertStatus(201)
            ->assertJsonPath('data.status', Booking::STATUS_PENDING);

        $this->actingAs($this->otherMember, 'sanctum')
            ->postJson('/api/v1/user/bookings', [
                'room_id' => $this->meeting->id,
                'mode' => 'time_slot',
                'starts_at' => '2026-11-06 11:00:00',
                'ends_at' => '2026-11-06 13:00:00',
            ])
            ->assertStatus(422);

        $avail = $this->actingAs($this->otherMember, 'sanctum')
            ->getJson('/api/v1/user/bookings/availability?room_id='.$this->meeting->id.'&date=2026-11-06');

        $avail->assertStatus(200)->assertJsonCount(1, 'data');
    }

    public function test_admin_can_confirm_and_cancel_booking_status(): void
    {
        \Illuminate\Support\Facades\Mail::fake();

        $create = $this->actingAs($this->member, 'sanctum')
            ->postJson('/api/v1/user/bookings', [
                'room_id' => $this->meeting->id,
                'mode' => 'time_slot',
                'starts_at' => '2026-11-09 10:00:00',
                'ends_at' => '2026-11-09 11:00:00',
            ]);
        $create->assertStatus(201)->assertJsonPath('data.status', Booking::STATUS_PENDING);
        $id = $create->json('data.id');

        \Illuminate\Support\Facades\Mail::assertSent(\App\Mail\NewBookingMail::class);

        $confirm = $this->actingAs($this->admin, 'sanctum')
            ->putJson("/api/v1/admin/bookings/{$id}", [
                'status' => Booking::STATUS_CONFIRMED,
            ]);
        $confirm->assertStatus(200)
            ->assertJsonPath('data.status', Booking::STATUS_CONFIRMED);

        \Illuminate\Support\Facades\Mail::assertSent(\App\Mail\BookingConfirmedMail::class, function ($mail) {
            return $mail->hasTo($this->member->email);
        });

        $cancel = $this->actingAs($this->admin, 'sanctum')
            ->putJson("/api/v1/admin/bookings/{$id}", [
                'status' => Booking::STATUS_CANCELLED,
            ]);
        $cancel->assertStatus(200)
            ->assertJsonPath('data.status', Booking::STATUS_CANCELLED);

        // Cancel must keep the row (status update only) — not soft-delete.
        $this->assertDatabaseHas('bookings', [
            'id' => $id,
            'status' => Booking::STATUS_CANCELLED,
            'deleted_at' => null,
        ]);
        $this->assertNotSoftDeleted('bookings', ['id' => $id]);

        \Illuminate\Support\Facades\Mail::assertSent(\App\Mail\BookingConfirmedMail::class, 1);

        // Cancelled frees the slot for another member.
        $this->actingAs($this->otherMember, 'sanctum')
            ->postJson('/api/v1/user/bookings', [
                'room_id' => $this->meeting->id,
                'mode' => 'time_slot',
                'starts_at' => '2026-11-09 10:00:00',
                'ends_at' => '2026-11-09 11:00:00',
            ])
            ->assertStatus(201)
            ->assertJsonPath('data.status', Booking::STATUS_PENDING);
    }

    public function test_admin_can_reopen_cancelled_to_pending_or_confirmed(): void
    {
        \Illuminate\Support\Facades\Mail::fake();

        $booking = Booking::create([
            'user_id' => $this->member->id,
            'room_id' => $this->meeting->id,
            'mode' => 'time_slot',
            'starts_at' => '2026-11-11 10:00:00',
            'ends_at' => '2026-11-11 11:00:00',
            'status' => Booking::STATUS_CANCELLED,
            'created_by' => $this->admin->id,
        ]);

        $toPending = $this->actingAs($this->admin, 'sanctum')
            ->putJson("/api/v1/admin/bookings/{$booking->id}", [
                'status' => Booking::STATUS_PENDING,
            ]);
        $toPending->assertStatus(200)
            ->assertJsonPath('data.status', Booking::STATUS_PENDING);

        $this->actingAs($this->admin, 'sanctum')
            ->putJson("/api/v1/admin/bookings/{$booking->id}", [
                'status' => Booking::STATUS_CANCELLED,
            ])
            ->assertStatus(200);

        // Cancelled → confirmed is allowed; confirm mail only fires pending → confirmed.
        $toConfirmed = $this->actingAs($this->admin, 'sanctum')
            ->putJson("/api/v1/admin/bookings/{$booking->id}", [
                'status' => Booking::STATUS_CONFIRMED,
            ]);
        $toConfirmed->assertStatus(200)
            ->assertJsonPath('data.status', Booking::STATUS_CONFIRMED);

        \Illuminate\Support\Facades\Mail::assertNotSent(\App\Mail\BookingConfirmedMail::class);
    }

    public function test_admin_destroy_soft_deletes_while_cancel_does_not(): void
    {
        $booking = Booking::create([
            'user_id' => $this->member->id,
            'room_id' => $this->meeting->id,
            'mode' => 'time_slot',
            'starts_at' => '2026-11-10 10:00:00',
            'ends_at' => '2026-11-10 11:00:00',
            'status' => Booking::STATUS_CONFIRMED,
            'created_by' => $this->admin->id,
        ]);

        $this->actingAs($this->admin, 'sanctum')
            ->putJson("/api/v1/admin/bookings/{$booking->id}", [
                'status' => Booking::STATUS_CANCELLED,
            ])
            ->assertStatus(200)
            ->assertJsonPath('data.status', Booking::STATUS_CANCELLED);

        $this->assertNotSoftDeleted('bookings', ['id' => $booking->id]);

        $this->actingAs($this->admin, 'sanctum')
            ->deleteJson("/api/v1/admin/bookings/{$booking->id}")
            ->assertStatus(200);

        $this->assertSoftDeleted('bookings', ['id' => $booking->id]);
    }

    public function test_admin_index_default_excludes_cancelled(): void
    {
        Booking::create([
            'user_id' => $this->member->id,
            'room_id' => $this->meeting->id,
            'mode' => 'full_day',
            'starts_at' => '2026-11-20 00:00:00',
            'ends_at' => '2026-11-21 00:00:00',
            'status' => Booking::STATUS_PENDING,
            'created_by' => $this->member->id,
        ]);
        Booking::create([
            'user_id' => $this->member->id,
            'room_id' => $this->executive->id,
            'mode' => 'full_day',
            'starts_at' => '2026-11-21 00:00:00',
            'ends_at' => '2026-11-22 00:00:00',
            'status' => Booking::STATUS_CONFIRMED,
            'created_by' => $this->admin->id,
        ]);
        Booking::create([
            'user_id' => $this->otherMember->id,
            'room_id' => $this->meeting->id,
            'mode' => 'full_day',
            'starts_at' => '2026-11-22 00:00:00',
            'ends_at' => '2026-11-23 00:00:00',
            'status' => Booking::STATUS_CANCELLED,
            'created_by' => $this->admin->id,
        ]);

        $active = $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/v1/admin/bookings?status=active');
        $active->assertStatus(200)->assertJsonPath('total', 2);
        foreach ($active->json('data') as $row) {
            $this->assertContains($row['status'], Booking::BLOCKING_STATUSES);
        }

        $default = $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/v1/admin/bookings');
        $default->assertStatus(200)->assertJsonPath('total', 2);

        $cancelled = $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/v1/admin/bookings?status=cancelled');
        $cancelled->assertStatus(200)
            ->assertJsonPath('total', 1)
            ->assertJsonPath('data.0.status', Booking::STATUS_CANCELLED);
    }

    public function test_client_index_excludes_cancelled(): void
    {
        Booking::create([
            'user_id' => $this->member->id,
            'room_id' => $this->meeting->id,
            'mode' => 'full_day',
            'starts_at' => '2026-11-23 00:00:00',
            'ends_at' => '2026-11-24 00:00:00',
            'status' => Booking::STATUS_CONFIRMED,
            'created_by' => $this->admin->id,
        ]);
        Booking::create([
            'user_id' => $this->member->id,
            'room_id' => $this->executive->id,
            'mode' => 'full_day',
            'starts_at' => '2026-11-24 00:00:00',
            'ends_at' => '2026-11-25 00:00:00',
            'status' => Booking::STATUS_CANCELLED,
            'created_by' => $this->admin->id,
        ]);

        $res = $this->actingAs($this->member, 'sanctum')
            ->getJson('/api/v1/user/bookings');

        $res->assertStatus(200)
            ->assertJsonPath('total', 1)
            ->assertJsonPath('data.0.status', Booking::STATUS_CONFIRMED);
    }

    public function test_member_conference_under_two_hours_skips_auto_complimentary(): void
    {
        $conference = Room::where('slug', 'conference')->firstOrFail();

        $oneHour = $this->actingAs($this->member, 'sanctum')
            ->postJson('/api/v1/user/bookings', [
                'room_id' => $conference->id,
                'mode' => 'time_slot',
                'starts_at' => '2026-12-21 10:00:00',
                'ends_at' => '2026-12-21 11:00:00',
            ]);
        $oneHour->assertStatus(201)
            ->assertJsonPath('data.is_complimentary', false)
            ->assertJsonPath('data.complimentary_minutes', 0);

        $twoHours = $this->actingAs($this->member, 'sanctum')
            ->postJson('/api/v1/user/bookings', [
                'room_id' => $conference->id,
                'mode' => 'time_slot',
                'starts_at' => '2026-12-21 12:00:00',
                'ends_at' => '2026-12-21 14:00:00',
            ]);
        $twoHours->assertStatus(201)
            ->assertJsonPath('data.is_complimentary', true)
            ->assertJsonPath('data.complimentary_minutes', 120);
    }

    public function test_admin_index_returns_status_counts_and_supports_search(): void
    {
        foreach ([
            [$this->member, $this->meeting, Booking::STATUS_PENDING, '2026-11-20'],
            [$this->member, $this->executive, Booking::STATUS_CONFIRMED, '2026-11-21'],
            [$this->otherMember, $this->meeting, Booking::STATUS_CONFIRMED, '2026-11-22'],
            [$this->otherMember, $this->meeting, Booking::STATUS_CANCELLED, '2026-11-23'],
        ] as [$user, $room, $status, $day]) {
            Booking::create([
                'user_id' => $user->id,
                'room_id' => $room->id,
                'mode' => 'full_day',
                'starts_at' => "{$day} 00:00:00",
                'ends_at' => date('Y-m-d', strtotime($day.' +1 day')).' 00:00:00',
                'status' => $status,
                'created_by' => $this->admin->id,
            ]);
        }

        // Counts ignore the status filter itself, so the Active tab still shows every tab's number.
        $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/v1/admin/bookings?status=pending')
            ->assertStatus(200)
            ->assertJsonPath('total', 1)
            ->assertJsonPath('status_counts.pending', 1)
            ->assertJsonPath('status_counts.confirmed', 2)
            ->assertJsonPath('status_counts.cancelled', 1)
            ->assertJsonPath('status_counts.active', 3);

        // Search narrows the rows AND the counts (member name, email or room name).
        $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/v1/admin/bookings?status=active&search='.urlencode($this->member->email))
            ->assertStatus(200)
            ->assertJsonPath('total', 2)
            ->assertJsonPath('status_counts.pending', 1)
            ->assertJsonPath('status_counts.confirmed', 1)
            ->assertJsonPath('status_counts.cancelled', 0);

        $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/v1/admin/bookings?status=active&search=zzz-no-such-booking')
            ->assertStatus(200)
            ->assertJsonPath('total', 0)
            ->assertJsonPath('status_counts.active', 0);
    }

    public function test_admin_index_filters_by_status(): void
    {
        $this->actingAs($this->member, 'sanctum')
            ->postJson('/api/v1/user/bookings', [
                'room_id' => $this->meeting->id,
                'mode' => 'time_slot',
                'starts_at' => '2026-11-10 10:00:00',
                'ends_at' => '2026-11-10 11:00:00',
            ])->assertStatus(201);

        $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings', [
                'user_id' => $this->otherMember->id,
                'room_id' => $this->executive->id,
                'mode' => 'time_slot',
                'starts_at' => '2026-11-10 10:00:00',
                'ends_at' => '2026-11-10 11:00:00',
            ])->assertStatus(201);

        $pending = $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/v1/admin/bookings?status=pending');
        $pending->assertStatus(200);
        $this->assertNotEmpty($pending->json('data'));
        foreach ($pending->json('data') as $row) {
            $this->assertSame(Booking::STATUS_PENDING, $row['status']);
        }

        $confirmed = $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/v1/admin/bookings?status=confirmed');
        $confirmed->assertStatus(200);
        $this->assertNotEmpty($confirmed->json('data'));
        foreach ($confirmed->json('data') as $row) {
            $this->assertSame(Booking::STATUS_CONFIRMED, $row['status']);
        }
    }

    public function test_game_table_supports_full_day_and_time_slot_with_overlap(): void
    {
        $gameTable = Room::where('slug', 'game-table')->firstOrFail();

        $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings', [
                'user_id' => $this->member->id,
                'room_id' => $gameTable->id,
                'mode' => 'full_day',
                'date' => '2026-09-14',
            ])->assertStatus(201)
            ->assertJsonPath('data.status', 'confirmed')
            ->assertJsonPath('data.complimentary_minutes', 0)
            ->assertJsonPath('data.is_complimentary', false);

        $this->actingAs($this->member, 'sanctum')
            ->postJson('/api/v1/user/bookings', [
                'room_id' => $gameTable->id,
                'mode' => 'time_slot',
                'starts_at' => '2026-09-15 10:00:00',
                'ends_at' => '2026-09-15 12:00:00',
            ])->assertStatus(201)
            ->assertJsonPath('data.status', 'pending')
            ->assertJsonPath('data.complimentary_minutes', 0);

        $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings', [
                'user_id' => $this->otherMember->id,
                'room_id' => $gameTable->id,
                'mode' => 'time_slot',
                'starts_at' => '2026-09-15 11:00:00',
                'ends_at' => '2026-09-15 13:00:00',
            ])->assertStatus(422);

        $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings', [
                'user_id' => $this->otherMember->id,
                'room_id' => $gameTable->id,
                'mode' => 'time_slot',
                'starts_at' => '2026-09-15 14:00:00',
                'ends_at' => '2026-09-15 16:00:00',
                'is_complimentary' => true,
            ])->assertStatus(201)
            ->assertJsonPath('data.complimentary_minutes', 0)
            ->assertJsonPath('data.is_complimentary', false);
    }

    public function test_printing_allocates_complimentary_pages_with_partial_extra(): void
    {
        $printing = Room::where('slug', 'printing')->firstOrFail();

        $first = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings', [
                'user_id' => $this->member->id,
                'room_id' => $printing->id,
                'mode' => 'page_usage',
                'date' => '2026-09-16',
                'pages' => 20,
            ]);
        $first->assertStatus(201)
            ->assertJsonPath('data.mode', 'page_usage')
            ->assertJsonPath('data.status', 'confirmed')
            ->assertJsonPath('data.pages', 20)
            ->assertJsonPath('data.complimentary_pages', 20)
            ->assertJsonPath('data.complimentary_minutes', 0)
            ->assertJsonPath('data.is_complimentary', true);

        $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/v1/admin/bookings/printing-complimentary?user_id='.$this->member->id.'&date=2026-09-16')
            ->assertStatus(200)
            ->assertJsonPath('data.used_pages', 20)
            ->assertJsonPath('data.remaining_pages', 30)
            ->assertJsonPath('data.allowance_pages', 50);

        $second = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings', [
                'user_id' => $this->member->id,
                'room_id' => $printing->id,
                'mode' => 'page_usage',
                'date' => '2026-09-16',
                'pages' => 40,
            ]);
        $second->assertStatus(201)
            ->assertJsonPath('data.pages', 40)
            ->assertJsonPath('data.complimentary_pages', 30)
            ->assertJsonPath('data.is_complimentary', true);

        $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/v1/admin/bookings/printing-complimentary?user_id='.$this->member->id.'&date=2026-09-16')
            ->assertStatus(200)
            ->assertJsonPath('data.used_pages', 50)
            ->assertJsonPath('data.remaining_pages', 0);
    }

    public function test_printing_pools_are_per_account_and_shared_within_company(): void
    {
        $printing = Room::where('slug', 'printing')->firstOrFail();
        [$alice] = $this->createTeamMembers($this->otherMember, [
            ['name' => 'Alice'],
        ]);

        $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings', [
                'user_id' => $this->member->id,
                'room_id' => $printing->id,
                'mode' => 'page_usage',
                'date' => '2026-09-17',
                'pages' => 50,
            ])->assertStatus(201)
            ->assertJsonPath('data.complimentary_pages', 50);

        // Independent account still has a full 50.
        $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings', [
                'user_id' => $this->otherMember->id,
                'room_id' => $printing->id,
                'mode' => 'page_usage',
                'date' => '2026-09-17',
                'pages' => 20,
                'booked_for_name' => 'Alice',
                'team_member_id' => $alice->id,
            ])->assertStatus(201)
            ->assertJsonPath('data.complimentary_pages', 20)
            ->assertJsonPath('data.booked_for_name', 'Alice');

        // Same company account shares the pool regardless of booked_for.
        $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings', [
                'user_id' => $this->otherMember->id,
                'room_id' => $printing->id,
                'mode' => 'page_usage',
                'date' => '2026-09-18',
                'pages' => 40,
            ])->assertStatus(201)
            ->assertJsonPath('data.complimentary_pages', 30)
            ->assertJsonPath('data.pages', 40);
    }

    public function test_printing_extra_flag_and_update_delete_reallocate(): void
    {
        $printing = Room::where('slug', 'printing')->firstOrFail();

        $extra = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings', [
                'user_id' => $this->member->id,
                'room_id' => $printing->id,
                'mode' => 'page_usage',
                'date' => '2026-09-21',
                'pages' => 25,
                'is_complimentary' => false,
            ]);
        $extra->assertStatus(201)
            ->assertJsonPath('data.pages', 25)
            ->assertJsonPath('data.complimentary_pages', 0)
            ->assertJsonPath('data.is_complimentary', false);

        $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/v1/admin/bookings/printing-complimentary?user_id='.$this->member->id.'&date=2026-09-21')
            ->assertStatus(200)
            ->assertJsonPath('data.used_pages', 0)
            ->assertJsonPath('data.remaining_pages', 50);

        $bookingId = $extra->json('data.id');
        $this->actingAs($this->admin, 'sanctum')
            ->putJson('/api/v1/admin/bookings/'.$bookingId, [
                'pages' => 40,
                'is_complimentary' => true,
            ])->assertStatus(200)
            ->assertJsonPath('data.pages', 40)
            ->assertJsonPath('data.complimentary_pages', 40);

        $this->actingAs($this->admin, 'sanctum')
            ->deleteJson('/api/v1/admin/bookings/'.$bookingId)
            ->assertStatus(200);

        $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/v1/admin/bookings/printing-complimentary?user_id='.$this->member->id.'&date=2026-09-21')
            ->assertStatus(200)
            ->assertJsonPath('data.used_pages', 0)
            ->assertJsonPath('data.remaining_pages', 50);
    }

    public function test_member_printing_is_pending_and_rejects_invalid_payloads(): void
    {
        $printing = Room::where('slug', 'printing')->firstOrFail();

        $this->actingAs($this->member, 'sanctum')
            ->postJson('/api/v1/user/bookings', [
                'room_id' => $printing->id,
                'mode' => 'page_usage',
                'date' => '2026-09-22',
                'pages' => 12,
            ])->assertStatus(201)
            ->assertJsonPath('data.status', 'pending')
            ->assertJsonPath('data.pages', 12)
            ->assertJsonPath('data.complimentary_pages', 12);

        $this->actingAs($this->member, 'sanctum')
            ->postJson('/api/v1/user/bookings', [
                'room_id' => $this->meeting->id,
                'mode' => 'full_day',
                'date' => '2026-09-22',
                'pages' => 5,
            ])->assertStatus(422);

        $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings', [
                'user_id' => $this->member->id,
                'room_id' => $printing->id,
                'mode' => 'time_slot',
                'starts_at' => '2026-09-22 10:00:00',
                'ends_at' => '2026-09-22 11:00:00',
            ])->assertStatus(422);

        // Two printing logs on the same day are allowed (no overlap).
        $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings', [
                'user_id' => $this->member->id,
                'room_id' => $printing->id,
                'mode' => 'page_usage',
                'date' => '2026-09-22',
                'pages' => 5,
            ])->assertStatus(201);
    }

    public function test_printing_settings_summary_and_bulk_rejected(): void
    {
        $printing = Room::where('slug', 'printing')->firstOrFail();

        $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/v1/admin/bookings/printing-complimentary-settings')
            ->assertStatus(200)
            ->assertJsonPath('data.pages', 50);

        $this->actingAs($this->admin, 'sanctum')
            ->putJson('/api/v1/admin/bookings/printing-complimentary-settings', [
                'pages' => 80,
            ])->assertStatus(200)
            ->assertJsonPath('data.pages', 80);

        $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings', [
                'user_id' => $this->member->id,
                'room_id' => $printing->id,
                'mode' => 'page_usage',
                'date' => '2026-08-15',
                'pages' => 10,
            ])->assertStatus(201)
            ->assertJsonPath('data.complimentary_pages', 10);

        $this->actingAs($this->member, 'sanctum')
            ->getJson('/api/v1/user/bookings/printing-complimentary?date=2026-08-15')
            ->assertStatus(200)
            ->assertJsonPath('data.allowance_pages', 80)
            ->assertJsonPath('data.used_pages', 10)
            ->assertJsonPath('data.remaining_pages', 70)
            ->assertJsonPath('data.period_start', '2026-08-01')
            ->assertJsonPath('data.period_end', '2026-08-31');

        $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/bookings/bulk', [
                'user_id' => $this->member->id,
                'room_id' => $printing->id,
                'dates' => ['2026-09-23', '2026-09-24'],
                'start_time' => '10:00',
                'end_time' => '11:00',
            ])->assertStatus(422);

        $this->actingAs($this->admin, 'sanctum')
            ->putJson('/api/v1/admin/bookings/printing-complimentary-settings', [
                'pages' => 50,
            ])->assertStatus(200);
    }
}
