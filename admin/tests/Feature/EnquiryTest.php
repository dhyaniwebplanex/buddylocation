<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\ContactForm;
use App\Models\Room;
use App\Models\Transaction;
use App\Models\User;
use Database\Seeders\RoomSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EnquiryTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_enquiry_with_empty_optional_dates(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $response = $this->actingAs($admin, 'sanctum')
            ->postJson('/api/v1/admin/enquiries', [
                'full_name' => 'testo',
                'email' => 'test@example.com',
                'phone' => '1234567890',
                'team_size' => '2-5',
                'source' => 'referral',
                'status' => 'New',
                'follow_up_date' => '',
                'shift_time' => '',
            ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.full_name', 'testo')
            ->assertJsonPath('data.follow_up_date', null)
            ->assertJsonPath('data.shift_time', null);

        $this->assertDatabaseHas('contact_form', [
            'full_name' => 'testo',
            'email' => 'test@example.com',
            'team_size' => '2-5',
            'source' => 'referral',
            'status' => 'New',
        ]);
    }

    public function test_unauthenticated_admin_enquiry_store_returns_401_not_500(): void
    {
        $response = $this->post('/api/v1/admin/enquiries', [
            'full_name' => 'testo',
            'phone' => '1234567890',
            'team_size' => '2-5',
        ], [
            'Content-Type' => 'application/json',
        ]);

        $response->assertStatus(401)
            ->assertJson(['message' => 'Unauthenticated.']);
    }

    public function test_admin_can_list_and_filter_enquiries(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        ContactForm::create([
            'full_name' => 'Alice Tech',
            'phone' => '1112223333',
            'team_size' => 'solo',
            'status' => 'New',
        ]);

        ContactForm::create([
            'full_name' => 'Bob Finance',
            'phone' => '4445556666',
            'team_size' => '2-5',
            'status' => 'Closed',
        ]);

        $response = $this->actingAs($admin, 'sanctum')
            ->getJson('/api/v1/admin/enquiries?status=New');

        $response->assertStatus(200)
            ->assertJsonPath('total', 1)
            ->assertJsonPath('data.0.full_name', 'Alice Tech');
    }

    public function test_admin_can_bulk_delete_enquiries(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $e1 = ContactForm::create(['full_name' => 'E1', 'phone' => '111', 'team_size' => 'solo']);
        $e2 = ContactForm::create(['full_name' => 'E2', 'phone' => '222', 'team_size' => 'solo']);

        $response = $this->actingAs($admin, 'sanctum')
            ->postJson('/api/v1/admin/enquiries/bulk-delete', [
                'ids' => [$e1->id, $e2->id],
            ]);

        $response->assertStatus(200)
            ->assertJsonPath('deleted_count', 2);

        $this->assertSoftDeleted('contact_form', ['id' => $e1->id]);
        $this->assertSoftDeleted('contact_form', ['id' => $e2->id]);
    }

    public function test_admin_can_convert_enquiry_to_user(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $enquiry = ContactForm::create([
            'full_name' => 'Charlie Innovate',
            'email' => 'charlie@innovate.com',
            'phone' => '9988776655',
            'team_size' => '6-10',
            'status' => 'New',
        ]);

        $response = $this->actingAs($admin, 'sanctum')
            ->postJson("/api/v1/admin/enquiries/{$enquiry->id}/convert-to-user", [
                'password' => 'SecretPassword123!',
            ]);

        $response->assertStatus(200)
            ->assertJsonPath('user.email', 'charlie@innovate.com')
            ->assertJsonPath('enquiry.status', 'Closed');

        $this->assertDatabaseHas('users', [
            'email' => 'charlie@innovate.com',
            'role' => 'member',
        ]);

        $this->assertDatabaseHas('contact_form', [
            'id' => $enquiry->id,
            'status' => 'Closed',
        ]);
    }

    public function test_admin_can_create_and_update_enquiry_with_address_and_shift_time(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        // Create Enquiry with Address and Shift Time
        $response = $this->actingAs($admin, 'sanctum')
            ->postJson('/api/v1/admin/enquiries', [
                'full_name' => 'David Miller',
                'email' => 'david@example.com',
                'phone' => '9876543210',
                'team_size' => '2-5',
                'address' => '456 Innovation Way, Tech Park',
                'shift_time' => '2026-08-15',
            ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.address', '456 Innovation Way, Tech Park')
            ->assertJsonPath('data.shift_time', '2026-08-15T00:00:00.000000Z');

        $enquiryId = $response->json('data.id');

        // Update Enquiry
        $updateResponse = $this->actingAs($admin, 'sanctum')
            ->patchJson("/api/v1/admin/enquiries/{$enquiryId}", [
                'address' => '789 Updated Blvd',
                'shift_time' => '2026-09-01',
            ]);

        $updateResponse->assertStatus(200)
            ->assertJsonPath('data.address', '789 Updated Blvd')
            ->assertJsonPath('data.shift_time', '2026-09-01T00:00:00.000000Z');

        $this->assertDatabaseHas('contact_form', [
            'id' => $enquiryId,
            'address' => '789 Updated Blvd',
        ]);
    }

    public function test_admin_can_convert_enquiry_to_business_user_with_documents_and_members(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');
        \Illuminate\Support\Facades\Mail::fake();

        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $enquiry = ContactForm::create([
            'full_name' => 'Acme Corporation',
            'email' => 'contact@acme.com',
            'phone' => '9988776655',
            'team_size' => '10+',
            'status' => 'New',
        ]);

        $aadharFile = \Illuminate\Http\UploadedFile::fake()->create('aadhar.pdf', 500, 'application/pdf');
        $gstFile = \Illuminate\Http\UploadedFile::fake()->create('gst.pdf', 500, 'application/pdf');

        $response = $this->actingAs($admin, 'sanctum')
            ->postJson("/api/v1/admin/enquiries/{$enquiry->id}/convert-to-user", [
                'account_type' => 'business',
                'desk_number' => 'Desk 101, 102, 103',
                'desk_count' => 1,
                'aadhar_pan_cards' => [$aadharFile],
                'gst_certificate' => $gstFile,
                'additional_members' => [
                    ['name' => 'John Doe', 'email' => 'john@acme.com', 'phone' => '1234567890'],
                ],
            ]);

        $response->assertStatus(200)
            ->assertJsonPath('user.account_type', 'business')
            ->assertJsonPath('user.desk_number', 'Desk 101, 102, 103');

        $this->assertDatabaseHas('users', [
            'email' => 'contact@acme.com',
            'account_type' => 'business',
            'desk_number' => 'Desk 101, 102, 103',
        ]);

        $this->assertDatabaseHas('team_members', [
            'name' => 'John Doe',
            'email' => 'john@acme.com',
        ]);

        \Illuminate\Support\Facades\Mail::assertSent(\App\Mail\UserWelcomeMail::class, function ($mail) {
            return $mail->hasTo('contact@acme.com') && strlen($mail->plainPassword) === 10;
        });
    }

    public function test_enquiry_delete_does_not_delete_user_bookings_or_transactions(): void
    {
        $this->seed(RoomSeeder::class);

        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $member = User::factory()->create(['role' => 'member', 'is_active' => true]);
        $room = Room::where('slug', 'meeting')->firstOrFail();

        $enquiry = ContactForm::create([
            'full_name' => 'Cascade Member',
            'email' => 'cascade@example.com',
            'phone' => '1112223333',
            'team_size' => 'solo',
            'status' => 'Closed',
            'user_id' => $member->id,
        ]);

        $booking = Booking::create([
            'user_id' => $member->id,
            'room_id' => $room->id,
            'mode' => 'full_day',
            'starts_at' => '2026-10-01 00:00:00',
            'ends_at' => '2026-10-02 00:00:00',
            'status' => Booking::STATUS_CONFIRMED,
            'created_by' => $admin->id,
        ]);

        $transaction = Transaction::create([
            'user_id' => $member->id,
            'type' => Transaction::TYPE_DEPOSIT,
            'amount' => 500,
            'status' => Transaction::STATUS_PENDING,
        ]);

        $this->actingAs($admin, 'sanctum')
            ->deleteJson("/api/v1/admin/enquiries/{$enquiry->id}")
            ->assertStatus(200);

        $this->assertSoftDeleted('contact_form', ['id' => $enquiry->id]);
        $this->assertDatabaseHas('users', ['id' => $member->id, 'deleted_at' => null]);
        $this->assertDatabaseHas('bookings', ['id' => $booking->id, 'deleted_at' => null]);
        $this->assertDatabaseHas('transactions', ['id' => $transaction->id, 'deleted_at' => null]);
    }

    public function test_convert_to_user_restores_soft_deleted_user(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $member = User::factory()->create([
            'email' => 'restore@example.com',
            'role' => 'member',
            'is_active' => true,
            'account_type' => 'individual',
        ]);
        $member->delete();

        $enquiry = ContactForm::create([
            'full_name' => 'Restore Test',
            'email' => 'restore@example.com',
            'phone' => '9998887777',
            'team_size' => 'solo',
            'status' => 'New',
        ]);

        $this->actingAs($admin, 'sanctum')
            ->postJson("/api/v1/admin/enquiries/{$enquiry->id}/convert-to-user", [
                'account_type' => 'individual',
                'desk_number' => 'Desk 42',
            ])
            ->assertStatus(200)
            ->assertJsonPath('user.email', 'restore@example.com')
            ->assertJsonPath('user.account_type', 'individual');

        $this->assertDatabaseHas('users', [
            'id' => $member->id,
            'email' => 'restore@example.com',
            'deleted_at' => null,
            'account_type' => 'individual',
            'desk_number' => 'Desk 42',
        ]);
    }

    public function test_admin_enquiry_list_filters_by_created_date_range_in_business_timezone(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $inside = ContactForm::create(['full_name' => 'In Range', 'phone' => '1', 'team_size' => 'solo', 'status' => 'New']);
        $outside = ContactForm::create(['full_name' => 'Out Of Range', 'phone' => '2', 'team_size' => 'solo', 'status' => 'Closed']);

        // 2026-03-10 00:30 IST == 2026-03-09 19:00 UTC (still the 10th in the business timezone)
        $inside->forceFill(['created_at' => '2026-03-09 19:00:00'])->saveQuietly();
        $outside->forceFill(['created_at' => '2026-02-01 08:00:00'])->saveQuietly();

        $response = $this->actingAs($admin, 'sanctum')
            ->getJson('/api/v1/admin/enquiries?date_from=2026-03-10&date_to=2026-03-10&per_page=50');

        $response->assertStatus(200)
            ->assertJsonPath('total', 1)
            ->assertJsonPath('data.0.full_name', 'In Range');

        $this->actingAs($admin, 'sanctum')
            ->getJson('/api/v1/admin/enquiries?date_from=2026-03-11&per_page=50&status=New')
            ->assertStatus(200)
            ->assertJsonPath('total', 0);

        $this->actingAs($admin, 'sanctum')
            ->getJson('/api/v1/admin/enquiries?per_page=50')
            ->assertStatus(200)
            ->assertJsonPath('total', 2);
    }

    public function test_admin_enquiry_list_returns_status_counts_ignoring_status_filter(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        foreach (['New', 'New', 'Active', 'Closed', 'Closed', 'Closed'] as $i => $status) {
            ContactForm::create(['full_name' => 'Lead '.$i, 'phone' => (string) $i, 'team_size' => 'solo', 'status' => $status]);
        }

        $this->actingAs($admin, 'sanctum')
            ->getJson('/api/v1/admin/enquiries?per_page=50')
            ->assertStatus(200)
            ->assertJsonPath('total', 6)
            ->assertJsonPath('status_counts.New', 2)
            ->assertJsonPath('status_counts.Active', 1)
            ->assertJsonPath('status_counts.Closed', 3)
            ->assertJsonPath('status_counts.all', 6);

        // Selecting a status tab narrows the list but tab counts stay stable
        $this->actingAs($admin, 'sanctum')
            ->getJson('/api/v1/admin/enquiries?per_page=50&status=Closed')
            ->assertStatus(200)
            ->assertJsonPath('total', 3)
            ->assertJsonPath('status_counts.New', 2)
            ->assertJsonPath('status_counts.all', 6);

        // Other filters (search) still scope the counts
        $this->actingAs($admin, 'sanctum')
            ->getJson('/api/v1/admin/enquiries?per_page=50&search=Lead 0')
            ->assertStatus(200)
            ->assertJsonPath('status_counts.New', 1)
            ->assertJsonPath('status_counts.all', 1);
    }
}
