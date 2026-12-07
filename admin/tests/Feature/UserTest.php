<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\ContactForm;
use App\Models\Room;
use App\Models\TeamMember;
use App\Models\Transaction;
use App\Models\User;
use Database\Seeders\RoomSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    public function test_normal_admin_cannot_access_superadmin_users_endpoint(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $response = $this->actingAs($admin, 'sanctum')
            ->getJson('/api/v1/superadmin/users');

        $response->assertStatus(403);
    }

    public function test_superadmin_can_create_user(): void
    {
        $superadmin = User::factory()->create(['role' => 'superadmin', 'is_active' => true]);

        $response = $this->actingAs($superadmin, 'sanctum')
            ->postJson('/api/v1/superadmin/users', [
                'name' => 'New Staff',
                'email' => 'staff@buddylocation.com',
                'password' => 'password123',
                'role' => 'admin',
            ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.email', 'staff@buddylocation.com');

        $this->assertDatabaseHas('users', ['email' => 'staff@buddylocation.com']);
    }

    public function test_superadmin_cannot_delete_themselves(): void
    {
        $superadmin = User::factory()->create(['role' => 'superadmin', 'is_active' => true]);

        $response = $this->actingAs($superadmin, 'sanctum')
            ->deleteJson("/api/v1/superadmin/users/{$superadmin->id}");

        $response->assertStatus(403)
            ->assertJsonPath('message', 'Forbidden: You cannot delete your own account.');
    }

    public function test_cannot_delete_last_remaining_superadmin(): void
    {
        $superadmin1 = User::factory()->create(['role' => 'superadmin', 'is_active' => true]);
        $superadmin2 = User::factory()->create(['role' => 'superadmin', 'is_active' => true]);

        $res1 = $this->actingAs($superadmin1, 'sanctum')
            ->deleteJson("/api/v1/superadmin/users/{$superadmin2->id}");
        $res1->assertStatus(200);

        $anotherUser = User::factory()->create(['role' => 'superadmin', 'is_active' => true]);
        User::where('id', $anotherUser->id)->delete();

        $res2 = $this->actingAs($superadmin1, 'sanctum');
        $admin = User::factory()->create(['role' => 'superadmin', 'is_active' => true]);
        $admin->delete();
        $anotherAdmin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $res3 = $this->actingAs($anotherAdmin, 'sanctum')
            ->deleteJson("/api/v1/superadmin/users/{$superadmin1->id}");

        $res3->assertStatus(403);
    }

    public function test_admin_can_list_update_and_delete_members_via_admin_users_api(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $member = User::create([
            'name' => 'Tech Solutions Ltd',
            'email' => 'tech@solutions.com',
            'password' => 'password123',
            'role' => 'member',
            'account_type' => 'business',
            'desk_number' => 'Desk 201',
            'desk_count' => '5',
        ]);

        TeamMember::create([
            'company_user_id' => $member->id,
            'name' => 'Alice Team',
            'email' => 'alice@solutions.com',
            'phone' => '9876543210',
        ]);

        $listRes = $this->actingAs($admin, 'sanctum')
            ->getJson('/api/v1/admin/users?account_type=business');

        $listRes->assertStatus(200)
            ->assertJsonPath('data.0.name', 'Tech Solutions Ltd')
            ->assertJsonPath('data.0.desk_count', '5');

        $updateRes = $this->actingAs($admin, 'sanctum')
            ->putJson("/api/v1/admin/users/{$member->id}", [
                'name' => 'Tech Solutions Updated',
                'email' => 'tech@solutions.com',
                'account_type' => 'business',
                'desk_number' => 'Desk 201, 202',
                'desk_count' => 10,
            ]);

        $updateRes->assertStatus(200)
            ->assertJsonPath('data.name', 'Tech Solutions Updated')
            ->assertJsonPath('data.desk_count', '10');

        $deleteRes = $this->actingAs($admin, 'sanctum')
            ->deleteJson("/api/v1/admin/users/{$member->id}");

        $deleteRes->assertStatus(200);
        $this->assertSoftDeleted('users', ['id' => $member->id]);
    }

    public function test_admin_users_list_returns_type_counts_ignoring_type_filter(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        foreach ([
            ['Acme Corp', 'acme@example.com', 'business'],
            ['Beta Works', 'beta@example.com', 'business'],
            ['Chandra Solo', 'chandra@example.com', 'individual'],
        ] as [$name, $email, $type]) {
            User::create([
                'name' => $name,
                'email' => $email,
                'password' => 'password123',
                'role' => 'member',
                'account_type' => $type,
            ]);
        }

        $this->actingAs($admin, 'sanctum')
            ->getJson('/api/v1/admin/users?role=member&account_type=business')
            ->assertStatus(200)
            ->assertJsonPath('total', 2)
            ->assertJsonPath('type_counts.business', 2)
            ->assertJsonPath('type_counts.individual', 1)
            ->assertJsonPath('type_counts.all', 3);

        // Search narrows the counts too; the type tabs keep reflecting the search.
        $this->actingAs($admin, 'sanctum')
            ->getJson('/api/v1/admin/users?role=member&search=chandra')
            ->assertStatus(200)
            ->assertJsonPath('total', 1)
            ->assertJsonPath('type_counts.business', 0)
            ->assertJsonPath('type_counts.individual', 1)
            ->assertJsonPath('type_counts.all', 1);
    }

    public function test_member_delete_soft_deletes_bookings_transactions_team_members_and_nulls_enquiry_link(): void
    {
        $this->seed(RoomSeeder::class);

        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $member = User::factory()->create([
            'role' => 'member',
            'is_active' => true,
            'account_type' => 'business',
        ]);

        $alice = TeamMember::create([
            'company_user_id' => $member->id,
            'name' => 'Alice Team',
            'email' => 'alice@corp.test',
        ]);
        TeamMember::create([
            'company_user_id' => $member->id,
            'name' => 'Bob Team',
            'email' => 'bob@corp.test',
        ]);

        $room = Room::where('slug', 'meeting')->firstOrFail();

        $enquiry = ContactForm::create([
            'full_name' => 'Linked Member',
            'email' => $member->email,
            'phone' => '5556667777',
            'team_size' => 'solo',
            'status' => 'Closed',
            'user_id' => $member->id,
        ]);

        $companyBooking = Booking::create([
            'user_id' => $member->id,
            'room_id' => $room->id,
            'mode' => 'full_day',
            'starts_at' => '2026-10-05 00:00:00',
            'ends_at' => '2026-10-06 00:00:00',
            'status' => Booking::STATUS_CONFIRMED,
            'created_by' => $admin->id,
        ]);

        $teamMemberBooking = Booking::create([
            'user_id' => $member->id,
            'room_id' => $room->id,
            'mode' => 'full_day',
            'starts_at' => '2026-10-07 00:00:00',
            'ends_at' => '2026-10-08 00:00:00',
            'status' => Booking::STATUS_CONFIRMED,
            'booked_for_name' => 'Alice Team',
            'team_member_id' => $alice->id,
            'created_by' => $admin->id,
        ]);

        $transaction = Transaction::create([
            'user_id' => $member->id,
            'type' => Transaction::TYPE_RENT,
            'amount' => 3000,
            'status' => Transaction::STATUS_PAID,
            'paid_at' => '2026-10-01',
            'period_start' => '2026-10-01',
            'period_end' => '2026-10-31',
        ]);

        $this->actingAs($admin, 'sanctum')
            ->deleteJson("/api/v1/admin/users/{$member->id}")
            ->assertStatus(200);

        $this->assertSoftDeleted('users', ['id' => $member->id]);
        $this->assertSoftDeleted('team_members', ['company_user_id' => $member->id]);
        $this->assertSoftDeleted('bookings', ['id' => $companyBooking->id]);
        $this->assertSoftDeleted('bookings', ['id' => $teamMemberBooking->id]);
        $this->assertSoftDeleted('transactions', ['id' => $transaction->id]);
        $this->assertDatabaseHas('contact_form', [
            'id' => $enquiry->id,
            'user_id' => null,
            'deleted_at' => null,
        ]);
    }

    public function test_remove_team_member_soft_deletes_member_and_bookings(): void
    {
        $this->seed(RoomSeeder::class);

        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $company = User::factory()->create([
            'role' => 'member',
            'is_active' => true,
            'account_type' => 'business',
        ]);

        $alice = TeamMember::create([
            'company_user_id' => $company->id,
            'name' => 'Alice Team',
            'email' => 'alice@corp.test',
        ]);
        $bob = TeamMember::create([
            'company_user_id' => $company->id,
            'name' => 'Bob Team',
            'email' => 'bob@corp.test',
        ]);

        $room = Room::where('slug', 'meeting')->firstOrFail();

        $booking0 = Booking::create([
            'user_id' => $company->id,
            'room_id' => $room->id,
            'mode' => 'full_day',
            'starts_at' => '2026-11-01 00:00:00',
            'ends_at' => '2026-11-02 00:00:00',
            'status' => Booking::STATUS_CONFIRMED,
            'booked_for_name' => 'Alice Team',
            'team_member_id' => $alice->id,
            'created_by' => $admin->id,
        ]);

        $booking1 = Booking::create([
            'user_id' => $company->id,
            'room_id' => $room->id,
            'mode' => 'full_day',
            'starts_at' => '2026-11-03 00:00:00',
            'ends_at' => '2026-11-04 00:00:00',
            'status' => Booking::STATUS_CONFIRMED,
            'booked_for_name' => 'Bob Team',
            'team_member_id' => $bob->id,
            'created_by' => $admin->id,
        ]);

        $transaction = Transaction::create([
            'user_id' => $company->id,
            'type' => Transaction::TYPE_RENT,
            'amount' => 5000,
            'status' => Transaction::STATUS_PAID,
            'paid_at' => '2026-11-01',
            'period_start' => '2026-11-01',
            'period_end' => '2026-11-30',
        ]);

        $this->actingAs($admin, 'sanctum')
            ->deleteJson("/api/v1/admin/users/{$company->id}/team-members/{$alice->id}")
            ->assertStatus(200)
            ->assertJsonPath('data.id', $company->id)
            ->assertJsonPath('message', 'Team member removed successfully.');

        $this->assertSoftDeleted('team_members', ['id' => $alice->id]);
        $this->assertSoftDeleted('bookings', ['id' => $booking0->id]);
        $this->assertDatabaseHas('bookings', [
            'id' => $booking1->id,
            'team_member_id' => $bob->id,
            'deleted_at' => null,
        ]);
        $this->assertDatabaseHas('transactions', [
            'id' => $transaction->id,
            'deleted_at' => null,
        ]);
        $this->assertDatabaseHas('users', [
            'id' => $company->id,
            'deleted_at' => null,
        ]);

        $company->refresh();
        $this->assertCount(1, $company->teamMembers);
        $this->assertSame('Bob Team', $company->teamMembers->first()->name);
    }

    public function test_remove_team_member_rejects_invalid_id_and_non_business(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $company = User::factory()->create([
            'role' => 'member',
            'is_active' => true,
            'account_type' => 'business',
        ]);

        TeamMember::create([
            'company_user_id' => $company->id,
            'name' => 'Only Member',
            'email' => 'only@corp.test',
        ]);

        $this->actingAs($admin, 'sanctum')
            ->deleteJson("/api/v1/admin/users/{$company->id}/team-members/99999")
            ->assertStatus(404);

        $individual = User::factory()->create([
            'role' => 'member',
            'is_active' => true,
            'account_type' => 'individual',
        ]);

        $this->actingAs($admin, 'sanctum')
            ->deleteJson("/api/v1/admin/users/{$individual->id}/team-members/1")
            ->assertStatus(422);
    }

    public function test_admin_can_create_direct_business_member_with_team_members(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');
        \Illuminate\Support\Facades\Mail::fake();

        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $response = $this->actingAs($admin, 'sanctum')
            ->postJson('/api/v1/admin/users', [
                'role' => 'member',
                'account_type' => 'business',
                'name' => 'Direct Business Corp',
                'email' => 'contact@directbiz.com',
                'phone' => '9988776655',
                'desk_number' => 'Desk 501, 502',
                'desk_count' => 1,
                'additional_members' => [
                    ['name' => 'Team One', 'email' => 'one@directbiz.com', 'phone' => '1111111111'],
                ],
            ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.account_type', 'business')
            ->assertJsonPath('data.name', 'Direct Business Corp');

        $this->assertDatabaseHas('users', [
            'email' => 'contact@directbiz.com',
            'account_type' => 'business',
            'desk_number' => 'Desk 501, 502',
        ]);

        $this->assertDatabaseHas('team_members', [
            'name' => 'Team One',
            'email' => 'one@directbiz.com',
        ]);
    }

    public function test_business_create_requires_exact_desk_fill(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $this->actingAs($admin, 'sanctum')
            ->postJson('/api/v1/admin/users', [
                'role' => 'member',
                'account_type' => 'business',
                'name' => 'Zero Fill Corp',
                'email' => 'zero@corp.com',
                'desk_count' => 3,
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['team_members']);

        $this->actingAs($admin, 'sanctum')
            ->postJson('/api/v1/admin/users', [
                'role' => 'member',
                'account_type' => 'business',
                'name' => 'Partial Fill Corp',
                'email' => 'partial@corp.com',
                'desk_count' => 3,
                'additional_members' => [
                    ['name' => 'One', 'email' => 'one@partial.com'],
                    ['name' => 'Two', 'email' => 'two@partial.com'],
                ],
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['team_members']);

        $this->actingAs($admin, 'sanctum')
            ->postJson('/api/v1/admin/users', [
                'role' => 'member',
                'account_type' => 'business',
                'name' => 'Exact Fill Corp',
                'email' => 'exact@corp.com',
                'desk_count' => 3,
                'additional_members' => [
                    ['name' => 'One', 'email' => 'one@exact.com'],
                    ['name' => 'Two', 'email' => 'two@exact.com'],
                    ['name' => 'Three', 'email' => 'three@exact.com'],
                ],
            ])
            ->assertStatus(201);

        $this->assertDatabaseCount('team_members', 3);
    }

    public function test_cannot_add_team_member_when_desk_capacity_full(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $company = User::factory()->create([
            'role' => 'member',
            'is_active' => true,
            'account_type' => 'business',
            'desk_count' => '1',
        ]);
        TeamMember::create([
            'company_user_id' => $company->id,
            'name' => 'Only Seat',
            'email' => 'only@biz.test',
        ]);

        $this->actingAs($admin, 'sanctum')
            ->postJson("/api/v1/admin/users/{$company->id}/team-members", [
                'name' => 'Overflow',
                'email' => 'overflow@biz.test',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['team_members']);
    }

    public function test_fourth_team_member_rejected_when_desk_count_is_three(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $company = User::factory()->create([
            'role' => 'member',
            'is_active' => true,
            'account_type' => 'business',
            'desk_count' => '3',
        ]);
        TeamMember::create(['company_user_id' => $company->id, 'name' => 'A', 'email' => 'a@three.test']);
        TeamMember::create(['company_user_id' => $company->id, 'name' => 'B', 'email' => 'b@three.test']);
        TeamMember::create(['company_user_id' => $company->id, 'name' => 'C', 'email' => 'c@three.test']);

        $this->actingAs($admin, 'sanctum')
            ->postJson("/api/v1/admin/users/{$company->id}/team-members", [
                'name' => 'Fourth',
                'email' => 'fourth@three.test',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['team_members']);
    }

    public function test_cannot_lower_desk_count_below_active_team_members(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $company = User::factory()->create([
            'role' => 'member',
            'is_active' => true,
            'account_type' => 'business',
            'desk_count' => '3',
        ]);
        TeamMember::create(['company_user_id' => $company->id, 'name' => 'A', 'email' => 'a@biz.test']);
        TeamMember::create(['company_user_id' => $company->id, 'name' => 'B', 'email' => 'b@biz.test']);

        $this->actingAs($admin, 'sanctum')
            ->putJson("/api/v1/admin/users/{$company->id}", [
                'name' => $company->name,
                'email' => $company->email,
                'account_type' => 'business',
                'desk_count' => 1,
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['desk_count']);
    }

    public function test_update_user_with_additional_members_creates_team_members(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $company = User::factory()->create([
            'role' => 'member',
            'is_active' => true,
            'account_type' => 'business',
            'desk_count' => '3',
        ]);
        TeamMember::create([
            'company_user_id' => $company->id,
            'name' => 'Existing',
            'email' => 'existing@biz.test',
        ]);

        $response = $this->actingAs($admin, 'sanctum')
            ->putJson("/api/v1/admin/users/{$company->id}", [
                'name' => $company->name,
                'email' => $company->email,
                'account_type' => 'business',
                'desk_count' => 3,
                'additional_members' => [
                    ['name' => 'New One', 'email' => 'new1@biz.test', 'phone' => '111'],
                    ['name' => 'New Two', 'email' => 'new2@biz.test'],
                ],
            ]);

        $response->assertOk()
            ->assertJsonPath('message', 'User updated successfully.');

        $this->assertDatabaseHas('team_members', [
            'company_user_id' => $company->id,
            'email' => 'new1@biz.test',
            'name' => 'New One',
        ]);
        $this->assertDatabaseHas('team_members', [
            'company_user_id' => $company->id,
            'email' => 'new2@biz.test',
            'name' => 'New Two',
        ]);
        $this->assertSame(3, TeamMember::where('company_user_id', $company->id)->count());
        $response->assertJsonCount(3, 'data.team_members');
    }

    public function test_update_additional_members_rejected_when_capacity_full(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $company = User::factory()->create([
            'role' => 'member',
            'is_active' => true,
            'account_type' => 'business',
            'desk_count' => '2',
        ]);
        TeamMember::create(['company_user_id' => $company->id, 'name' => 'A', 'email' => 'a@full.test']);
        TeamMember::create(['company_user_id' => $company->id, 'name' => 'B', 'email' => 'b@full.test']);

        $this->actingAs($admin, 'sanctum')
            ->putJson("/api/v1/admin/users/{$company->id}", [
                'name' => $company->name,
                'email' => $company->email,
                'account_type' => 'business',
                'desk_count' => 2,
                'additional_members' => [
                    ['name' => 'Overflow', 'email' => 'overflow@full.test'],
                ],
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['team_members']);

        $this->assertSame(2, TeamMember::where('company_user_id', $company->id)->count());
    }

    public function test_bulk_additional_members_respect_desk_capacity_on_create(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $this->actingAs($admin, 'sanctum')
            ->postJson('/api/v1/admin/users', [
                'role' => 'member',
                'account_type' => 'business',
                'name' => 'Cap Corp',
                'email' => 'cap@corp.com',
                'desk_count' => 1,
                'additional_members' => [
                    ['name' => 'One', 'email' => 'one@cap.com'],
                    ['name' => 'Two', 'email' => 'two@cap.com'],
                ],
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['team_members']);
    }

    public function test_team_member_desk_number_is_persisted(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $company = User::factory()->create([
            'role' => 'member',
            'is_active' => true,
            'account_type' => 'business',
            'desk_count' => '5',
        ]);

        $res = $this->actingAs($admin, 'sanctum')
            ->postJson("/api/v1/admin/users/{$company->id}/team-members", [
                'name' => 'Desked',
                'email' => 'desked@biz.test',
                'desk_number' => '104',
            ]);

        $res->assertStatus(201)
            ->assertJsonPath('data.desk_number', '104');

        $this->assertDatabaseHas('team_members', [
            'company_user_id' => $company->id,
            'email' => 'desked@biz.test',
            'desk_number' => '104',
        ]);
    }

    public function test_soft_deleted_team_members_do_not_count_toward_capacity(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $company = User::factory()->create([
            'role' => 'member',
            'is_active' => true,
            'account_type' => 'business',
            'desk_count' => '1',
        ]);
        $gone = TeamMember::create([
            'company_user_id' => $company->id,
            'name' => 'Gone',
            'email' => 'gone@biz.test',
        ]);
        $gone->delete();

        $this->actingAs($admin, 'sanctum')
            ->postJson("/api/v1/admin/users/{$company->id}/team-members", [
                'name' => 'New Seat',
                'email' => 'new@biz.test',
            ])
            ->assertStatus(201);
    }

    public function test_admin_can_create_member_with_notes(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $response = $this->actingAs($admin, 'sanctum')
            ->postJson('/api/v1/admin/users', [
                'name' => 'VIP Member',
                'email' => 'vip@buddylocation.com',
                'role' => 'member',
                'account_type' => 'individual',
                'notes' => 'Prefers window desk, allergic to peanuts. Priority client.',
            ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.name', 'VIP Member')
            ->assertJsonPath('data.notes', 'Prefers window desk, allergic to peanuts. Priority client.');

        $this->assertDatabaseHas('users', [
            'email' => 'vip@buddylocation.com',
            'notes' => 'Prefers window desk, allergic to peanuts. Priority client.',
        ]);
    }

    public function test_admin_can_update_member_notes(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $member = User::factory()->create([
            'role' => 'member',
            'is_active' => true,
            'notes' => 'Old initial notes',
        ]);

        $response = $this->actingAs($admin, 'sanctum')
            ->putJson("/api/v1/admin/users/{$member->id}", [
                'name' => $member->name,
                'email' => $member->email,
                'notes' => 'Updated contract terms discussed on 21 Oct 2026.',
            ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.notes', 'Updated contract terms discussed on 21 Oct 2026.');

        $this->assertDatabaseHas('users', [
            'id' => $member->id,
            'notes' => 'Updated contract terms discussed on 21 Oct 2026.',
        ]);
    }

    public function test_admin_can_search_members_by_notes(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $target = User::factory()->create([
            'name' => 'John Doe',
            'email' => 'john@test.com',
            'role' => 'member',
            'is_active' => true,
            'notes' => 'SpecialFintechStartup VIP account',
        ]);
        User::factory()->create([
            'name' => 'Jane Smith',
            'email' => 'jane@test.com',
            'role' => 'member',
            'is_active' => true,
            'notes' => 'Regular freelance designer',
        ]);

        $response = $this->actingAs($admin, 'sanctum')
            ->getJson('/api/v1/admin/users?search=SpecialFintechStartup');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $target->id);
    }
}
