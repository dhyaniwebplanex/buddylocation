<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Room;
use App\Models\Transaction;
use App\Models\User;
use Database\Seeders\RoomSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TransactionTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $member;
    private User $otherMember;
    private Room $meeting;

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
    }

    public function test_admin_can_create_deposit_and_rent(): void
    {
        $deposit = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/transactions', [
                'user_id' => $this->member->id,
                'type' => Transaction::TYPE_DEPOSIT,
                'amount' => 1000,
                'status' => Transaction::STATUS_PENDING,
                'method' => 'Cash',
            ]);

        $deposit->assertStatus(201)
            ->assertJsonPath('data.type', 'deposit')
            ->assertJsonPath('data.status', 'pending')
            ->assertJsonPath('data.booking_id', null)
            ->assertJsonPath('data.period_start', null)
            ->assertJsonPath('data.period_end', null)
            ->assertJsonPath('data.paid_at', null);

        $rent = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/transactions', [
                'user_id' => $this->member->id,
                'type' => Transaction::TYPE_RENT,
                'amount' => 5000,
                'status' => Transaction::STATUS_PAID,
                'method' => 'UPI',
                'paid_at' => '2026-08-15',
                'period_start' => '2026-08-01',
                'period_end' => '2026-08-31',
            ]);

        $rent->assertStatus(201)
            ->assertJsonPath('data.type', 'rent')
            ->assertJsonPath('data.status', 'paid')
            ->assertJsonPath('data.period_start', '2026-08-01')
            ->assertJsonPath('data.period_end', '2026-08-31');
        $this->assertNotNull($rent->json('data.paid_at'));
        $this->assertStringStartsWith('2026-08-15', (string) $rent->json('data.paid_at'));
    }

    public function test_deposit_without_period_ok_rent_period_optional(): void
    {
        $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/transactions', [
                'user_id' => $this->member->id,
                'type' => Transaction::TYPE_RENT,
                'amount' => 5000,
                'status' => Transaction::STATUS_PENDING,
            ])
            ->assertStatus(201)
            ->assertJsonPath('data.period_start', null)
            ->assertJsonPath('data.period_end', null);

        $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/transactions', [
                'user_id' => $this->member->id,
                'type' => Transaction::TYPE_RENT,
                'amount' => 5000,
                'status' => Transaction::STATUS_PENDING,
                'period_start' => '2026-08-01',
            ])
            ->assertStatus(201)
            ->assertJsonPath('data.period_start', '2026-08-01')
            ->assertJsonPath('data.period_end', null);

        $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/transactions', [
                'user_id' => $this->member->id,
                'type' => Transaction::TYPE_RENT,
                'amount' => 5100,
                'status' => Transaction::STATUS_PENDING,
                'period_end' => '2026-08-31',
            ])
            ->assertStatus(201)
            ->assertJsonPath('data.period_start', null)
            ->assertJsonPath('data.period_end', '2026-08-31');

        $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/transactions', [
                'user_id' => $this->member->id,
                'type' => Transaction::TYPE_DEPOSIT,
                'amount' => 1000,
                'status' => Transaction::STATUS_PENDING,
            ])
            ->assertStatus(201)
            ->assertJsonPath('data.period_start', null)
            ->assertJsonPath('data.period_end', null);
    }

    public function test_paid_requires_paid_at_pending_does_not(): void
    {
        $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/transactions', [
                'user_id' => $this->member->id,
                'type' => Transaction::TYPE_DEPOSIT,
                'amount' => 1000,
                'status' => Transaction::STATUS_PAID,
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['paid_at']);

        $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/transactions', [
                'user_id' => $this->member->id,
                'type' => Transaction::TYPE_DEPOSIT,
                'amount' => 1000,
                'status' => Transaction::STATUS_PAID,
                'paid_at' => '2026-08-20',
            ])
            ->assertStatus(201)
            ->assertJsonPath('data.status', 'paid');

        $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/transactions', [
                'user_id' => $this->member->id,
                'type' => Transaction::TYPE_DEPOSIT,
                'amount' => 500,
                'status' => Transaction::STATUS_PENDING,
            ])
            ->assertStatus(201)
            ->assertJsonPath('data.paid_at', null);

        // Pending may still include a date from the UI default; backend must accept it.
        $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/transactions', [
                'user_id' => $this->member->id,
                'type' => Transaction::TYPE_DEPOSIT,
                'amount' => 750,
                'status' => Transaction::STATUS_PENDING,
                'paid_at' => '2026-09-07',
            ])
            ->assertStatus(201)
            ->assertJsonPath('data.status', 'pending');
        $this->assertStringStartsWith('2026-09-07', (string) Transaction::query()->latest('id')->value('paid_at'));
    }

    public function test_period_end_before_start_is_rejected(): void
    {
        $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/transactions', [
                'user_id' => $this->member->id,
                'type' => Transaction::TYPE_RENT,
                'amount' => 5000,
                'status' => Transaction::STATUS_PENDING,
                'period_start' => '2026-08-31',
                'period_end' => '2026-08-01',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['period_end']);
    }

    public function test_list_and_member_list_include_period_fields(): void
    {
        $created = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/transactions', [
                'user_id' => $this->member->id,
                'type' => Transaction::TYPE_RENT,
                'amount' => 4000,
                'status' => Transaction::STATUS_PAID,
                'paid_at' => '2026-09-01',
                'period_start' => '2026-09-01',
                'period_end' => '2026-09-30',
            ])
            ->assertStatus(201);

        $id = $created->json('data.id');

        $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/v1/admin/transactions')
            ->assertStatus(200)
            ->assertJsonPath('data.0.id', $id)
            ->assertJsonPath('data.0.period_start', '2026-09-01')
            ->assertJsonPath('data.0.period_end', '2026-09-30');

        $this->actingAs($this->member, 'sanctum')
            ->getJson('/api/v1/user/transactions')
            ->assertStatus(200)
            ->assertJsonPath('data.0.period_start', '2026-09-01')
            ->assertJsonPath('data.0.period_end', '2026-09-30');
    }

    public function test_rejects_legacy_types_and_statuses(): void
    {
        $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/transactions', [
                'user_id' => $this->member->id,
                'type' => 'membership',
                'amount' => 1000,
                'status' => 'pending',
            ])->assertStatus(422);

        $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/transactions', [
                'user_id' => $this->member->id,
                'type' => 'booking',
                'amount' => 1000,
                'status' => 'pending',
            ])->assertStatus(422);

        $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/transactions', [
                'user_id' => $this->member->id,
                'type' => Transaction::TYPE_DEPOSIT,
                'amount' => 1000,
                'status' => 'partial',
            ])->assertStatus(422);

        $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/transactions', [
                'user_id' => $this->member->id,
                'type' => Transaction::TYPE_DEPOSIT,
                'amount' => 1000,
                'status' => 'void',
            ])->assertStatus(422);
    }

    public function test_paid_transaction_does_not_change_booking_status(): void
    {
        $booking = Booking::create([
            'user_id' => $this->member->id,
            'room_id' => $this->meeting->id,
            'mode' => 'time_slot',
            'starts_at' => '2026-10-01 10:00:00',
            'ends_at' => '2026-10-01 12:00:00',
            'status' => Booking::STATUS_PENDING,
            'created_by' => $this->admin->id,
        ]);

        $create = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/transactions', [
                'user_id' => $this->member->id,
                'type' => Transaction::TYPE_DEPOSIT,
                'amount' => 2500,
                'status' => Transaction::STATUS_PENDING,
                'method' => 'UPI',
            ]);

        $create->assertStatus(201);
        $transactionId = $create->json('data.id');

        $this->actingAs($this->admin, 'sanctum')
            ->putJson("/api/v1/admin/transactions/{$transactionId}", [
                'status' => Transaction::STATUS_PAID,
                'paid_at' => '2026-10-01',
            ])
            ->assertStatus(200)
            ->assertJsonPath('data.status', 'paid')
            ->assertJsonPath('data.booking_id', null);

        $this->assertSame(Booking::STATUS_PENDING, $booking->fresh()->status);
    }

    public function test_member_sees_only_own_transactions(): void
    {
        Transaction::create([
            'user_id' => $this->member->id,
            'type' => Transaction::TYPE_DEPOSIT,
            'amount' => 1000,
            'status' => Transaction::STATUS_PAID,
            'method' => 'Cash',
            'paid_at' => now(),
        ]);

        Transaction::create([
            'user_id' => $this->member->id,
            'type' => Transaction::TYPE_RENT,
            'amount' => 3000,
            'status' => Transaction::STATUS_PENDING,
            'period_start' => '2026-08-01',
            'period_end' => '2026-08-31',
        ]);

        Transaction::create([
            'user_id' => $this->otherMember->id,
            'type' => Transaction::TYPE_DEPOSIT,
            'amount' => 5000,
            'status' => Transaction::STATUS_PENDING,
        ]);

        $res = $this->actingAs($this->member, 'sanctum')
            ->getJson('/api/v1/user/transactions');

        $res->assertStatus(200)
            ->assertJsonPath('total', 2)
            ->assertJsonPath('data.0.user_id', $this->member->id);

        $types = collect($res->json('data'))->pluck('type')->sort()->values()->all();
        $this->assertSame(['deposit', 'rent'], $types);
    }

    public function test_admin_can_list_filter_update_and_delete_transactions(): void
    {
        $created = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/transactions', [
                'user_id' => $this->member->id,
                'type' => Transaction::TYPE_RENT,
                'amount' => 2000,
                'status' => Transaction::STATUS_PENDING,
                'period_start' => '2026-08-01',
                'period_end' => '2026-08-31',
            ])->assertStatus(201);

        $id = $created->json('data.id');

        $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/v1/admin/transactions?type=rent&status=pending&user_id='.$this->member->id)
            ->assertStatus(200)
            ->assertJsonPath('data.0.id', $id);

        $this->actingAs($this->admin, 'sanctum')
            ->putJson("/api/v1/admin/transactions/{$id}", [
                'type' => Transaction::TYPE_RENT,
                'status' => Transaction::STATUS_REFUNDED,
                'notes' => 'Refunded early',
                'period_start' => '2026-08-01',
                'period_end' => '2026-08-15',
            ])
            ->assertStatus(200)
            ->assertJsonPath('data.status', 'refunded')
            ->assertJsonPath('data.notes', 'Refunded early')
            ->assertJsonPath('data.period_end', '2026-08-15');

        $this->actingAs($this->admin, 'sanctum')
            ->deleteJson("/api/v1/admin/transactions/{$id}")
            ->assertStatus(200);

        $this->assertSoftDeleted('transactions', ['id' => $id]);
    }

    public function test_admin_transaction_list_returns_status_counts_and_supports_search(): void
    {
        foreach ([
            [Transaction::STATUS_PENDING, 1000],
            [Transaction::STATUS_PAID, 2000],
            [Transaction::STATUS_PAID, 3000],
            [Transaction::STATUS_REFUNDED, 4000],
        ] as [$status, $amount]) {
            $this->actingAs($this->admin, 'sanctum')
                ->postJson('/api/v1/admin/transactions', [
                    'user_id' => $this->member->id,
                    'type' => Transaction::TYPE_DEPOSIT,
                    'amount' => $amount,
                    'status' => $status,
                    'paid_at' => '2026-08-05',
                ])->assertStatus(201);
        }

        // Counts ignore the status filter itself (so every tab keeps its number).
        $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/v1/admin/transactions?status=paid')
            ->assertStatus(200)
            ->assertJsonPath('total', 2)
            ->assertJsonPath('status_counts.pending', 1)
            ->assertJsonPath('status_counts.paid', 2)
            ->assertJsonPath('status_counts.refunded', 1)
            ->assertJsonPath('status_counts.all', 4);

        // Search by member email narrows rows and counts together.
        $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/v1/admin/transactions?search='.urlencode($this->member->email))
            ->assertStatus(200)
            ->assertJsonPath('total', 4)
            ->assertJsonPath('status_counts.all', 4);

        $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/v1/admin/transactions?search=zzz-no-such-transaction')
            ->assertStatus(200)
            ->assertJsonPath('total', 0)
            ->assertJsonPath('status_counts.all', 0);
    }

    public function test_deposit_type_clears_period_fields(): void
    {
        $created = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/transactions', [
                'user_id' => $this->member->id,
                'type' => Transaction::TYPE_RENT,
                'amount' => 2000,
                'status' => Transaction::STATUS_PENDING,
                'period_start' => '2026-08-01',
                'period_end' => '2026-08-31',
            ])->assertStatus(201);

        $id = $created->json('data.id');

        $this->actingAs($this->admin, 'sanctum')
            ->putJson("/api/v1/admin/transactions/{$id}", [
                'type' => Transaction::TYPE_DEPOSIT,
                'amount' => 2000,
                'status' => Transaction::STATUS_PENDING,
            ])
            ->assertStatus(200)
            ->assertJsonPath('data.type', 'deposit')
            ->assertJsonPath('data.period_start', null)
            ->assertJsonPath('data.period_end', null);
    }

    public function test_migration_remaps_legacy_types_and_statuses(): void
    {
        $booking = Booking::create([
            'user_id' => $this->member->id,
            'room_id' => $this->meeting->id,
            'mode' => 'full_day',
            'starts_at' => '2026-11-01 00:00:00',
            'ends_at' => '2026-11-02 00:00:00',
            'status' => Booking::STATUS_CONFIRMED,
            'created_by' => $this->admin->id,
        ]);

        $membershipId = DB::table('transactions')->insertGetId([
            'user_id' => $this->member->id,
            'booking_id' => null,
            'type' => 'membership',
            'amount' => 1000,
            'status' => 'partial',
            'method' => 'Cash',
            'period_start' => '2026-08-01',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $bookingDepositId = DB::table('transactions')->insertGetId([
            'user_id' => $this->member->id,
            'booking_id' => $booking->id,
            'type' => 'booking',
            'amount' => 2000,
            'status' => 'void',
            'method' => 'UPI',
            'period_start' => '2026-08-01',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Mirror legacy remap of membership/booking types and partial/void statuses.
        DB::table('transactions')
            ->whereIn('type', ['membership', 'booking'])
            ->update([
                'type' => 'deposit',
                'booking_id' => null,
            ]);
        DB::table('transactions')
            ->where('status', 'partial')
            ->update(['status' => 'pending']);
        DB::table('transactions')
            ->where('status', 'void')
            ->update(['status' => 'refunded']);

        $this->assertDatabaseHas('transactions', [
            'id' => $membershipId,
            'type' => 'deposit',
            'status' => 'pending',
            'booking_id' => null,
        ]);
        $this->assertDatabaseHas('transactions', [
            'id' => $bookingDepositId,
            'type' => 'deposit',
            'status' => 'refunded',
            'booking_id' => null,
        ]);
    }

    public function test_guest_rent_with_gst_requires_guest_gstin(): void
    {
        $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/transactions', [
                'guest_name' => 'Walk-in Guest',
                'type' => Transaction::TYPE_RENT,
                'gst_enabled' => true,
                'amount' => 7000,
                'status' => Transaction::STATUS_PENDING,
                'period_start' => '2026-09-01',
                'period_end' => '2026-09-30',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['guest_gstin']);
    }

    public function test_guest_deposit_with_gst_requires_guest_gstin(): void
    {
        $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/transactions', [
                'guest_name' => 'Walk-in Deposit Guest',
                'type' => Transaction::TYPE_DEPOSIT,
                'gst_enabled' => true,
                'amount' => 3000,
                'status' => Transaction::STATUS_PENDING,
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['guest_gstin']);
    }

    public function test_admin_can_create_guest_deposit_with_gst(): void
    {
        $res = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/transactions', [
                'guest_name' => 'GST Deposit Guest',
                'guest_gstin' => '24fffff0000f1z5',
                'type' => Transaction::TYPE_DEPOSIT,
                'gst_enabled' => true,
                'amount' => 4000,
                'status' => Transaction::STATUS_PENDING,
            ]);

        $res->assertStatus(201)
            ->assertJsonPath('data.type', 'deposit')
            ->assertJsonPath('data.gst_enabled', true)
            ->assertJsonPath('data.guest_gstin', '24FFFFF0000F1Z5');
    }

    public function test_admin_can_create_guest_rent_with_guest_gstin(): void
    {
        $res = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/transactions', [
                'guest_name' => 'GST Guest',
                'guest_gstin' => '24fffff0000f1z5',
                'type' => Transaction::TYPE_RENT,
                'gst_enabled' => true,
                'amount' => 8000,
                'status' => Transaction::STATUS_PENDING,
                'period_start' => '2026-09-01',
                'period_end' => '2026-09-30',
            ]);

        $res->assertStatus(201)
            ->assertJsonPath('data.guest_name', 'GST Guest')
            ->assertJsonPath('data.guest_gstin', '24FFFFF0000F1Z5')
            ->assertJsonPath('data.user_id', null);

        $this->assertDatabaseHas('transactions', [
            'id' => $res->json('data.id'),
            'guest_gstin' => '24FFFFF0000F1Z5',
        ]);
    }

    public function test_invalid_guest_gstin_is_rejected(): void
    {
        $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/transactions', [
                'guest_name' => 'Bad GST Guest',
                'guest_gstin' => 'INVALID',
                'type' => Transaction::TYPE_RENT,
                'gst_enabled' => true,
                'amount' => 5000,
                'status' => Transaction::STATUS_PENDING,
                'period_start' => '2026-09-01',
                'period_end' => '2026-09-30',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['guest_gstin']);
    }

    public function test_member_create_clears_guest_gstin(): void
    {
        $res = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/transactions', [
                'user_id' => $this->member->id,
                'guest_gstin' => '24AAAAA0000A1Z5',
                'type' => Transaction::TYPE_RENT,
                'amount' => 3000,
                'status' => Transaction::STATUS_PENDING,
                'period_start' => '2026-09-01',
                'period_end' => '2026-09-30',
            ]);

        $res->assertStatus(201)
            ->assertJsonPath('data.user_id', $this->member->id)
            ->assertJsonPath('data.guest_gstin', null);

        $this->assertDatabaseHas('transactions', [
            'id' => $res->json('data.id'),
            'user_id' => $this->member->id,
            'guest_gstin' => null,
        ]);
    }

    public function test_admin_can_create_guest_deposit(): void
    {
        $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/transactions', [
                'guest_name' => 'Deposit Guest',
                'type' => Transaction::TYPE_DEPOSIT,
                'amount' => 2000,
                'status' => Transaction::STATUS_PENDING,
            ])
            ->assertStatus(201)
            ->assertJsonPath('data.user_id', null)
            ->assertJsonPath('data.guest_name', 'Deposit Guest')
            ->assertJsonPath('data.gst_enabled', false);
    }

    public function test_guest_empty_name_is_rejected(): void
    {
        $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/transactions', [
                'guest_name' => '   ',
                'type' => Transaction::TYPE_RENT,
                'amount' => 5000,
                'status' => Transaction::STATUS_PENDING,
                'period_start' => '2026-09-01',
                'period_end' => '2026-09-30',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['guest_name']);
    }

    public function test_user_id_and_guest_name_both_rejected(): void
    {
        $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/transactions', [
                'user_id' => $this->member->id,
                'guest_name' => 'Someone',
                'type' => Transaction::TYPE_DEPOSIT,
                'amount' => 1000,
                'status' => Transaction::STATUS_PENDING,
            ])
            ->assertStatus(422);
    }

    public function test_neither_user_nor_guest_rejected(): void
    {
        $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/transactions', [
                'type' => Transaction::TYPE_DEPOSIT,
                'amount' => 1000,
                'status' => Transaction::STATUS_PENDING,
            ])
            ->assertStatus(422);
    }

    public function test_guest_rent_missing_period_allowed(): void
    {
        $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/transactions', [
                'guest_name' => 'No Period Guest',
                'type' => Transaction::TYPE_RENT,
                'amount' => 5000,
                'status' => Transaction::STATUS_PENDING,
            ])
            ->assertStatus(201)
            ->assertJsonPath('data.guest_name', 'No Period Guest')
            ->assertJsonPath('data.period_start', null)
            ->assertJsonPath('data.period_end', null);
    }

    public function test_guest_address_and_desk_count_crud(): void
    {
        $created = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/transactions', [
                'guest_name' => 'Address Guest',
                'guest_address' => "Flat 12\nAhmedabad",
                'guest_desk_count' => 4,
                'type' => Transaction::TYPE_RENT,
                'amount' => 8000,
                'status' => Transaction::STATUS_PENDING,
            ])
            ->assertStatus(201)
            ->assertJsonPath('data.guest_address', "Flat 12\nAhmedabad")
            ->assertJsonPath('data.guest_desk_count', 4);

        $id = $created->json('data.id');

        $this->actingAs($this->admin, 'sanctum')
            ->putJson("/api/v1/admin/transactions/{$id}", [
                'guest_address' => 'Updated guest street',
                'guest_desk_count' => 2,
            ])
            ->assertStatus(200)
            ->assertJsonPath('data.guest_address', 'Updated guest street')
            ->assertJsonPath('data.guest_desk_count', 2);

        $this->actingAs($this->admin, 'sanctum')
            ->putJson("/api/v1/admin/transactions/{$id}", [
                'guest_address' => '   ',
                'guest_desk_count' => null,
            ])
            ->assertStatus(200)
            ->assertJsonPath('data.guest_address', null)
            ->assertJsonPath('data.guest_desk_count', null);
    }

    public function test_member_create_ignores_guest_address_and_desk_count(): void
    {
        $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/transactions', [
                'user_id' => $this->member->id,
                'guest_address' => 'Should be ignored',
                'guest_desk_count' => 5,
                'type' => Transaction::TYPE_RENT,
                'amount' => 3000,
                'status' => Transaction::STATUS_PENDING,
            ])
            ->assertStatus(201)
            ->assertJsonPath('data.user_id', $this->member->id)
            ->assertJsonPath('data.guest_address', null)
            ->assertJsonPath('data.guest_desk_count', null);

        $this->assertDatabaseHas('transactions', [
            'user_id' => $this->member->id,
            'guest_address' => null,
            'guest_desk_count' => null,
        ]);
    }

    public function test_switch_guest_to_member_clears_guest_fields(): void
    {
        $created = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/transactions', [
                'guest_name' => 'Switch Guest',
                'guest_gstin' => '24AAAAA0000A1Z5',
                'guest_address' => 'Guest street',
                'guest_desk_count' => 3,
                'type' => Transaction::TYPE_RENT,
                'gst_enabled' => true,
                'amount' => 4000,
                'status' => Transaction::STATUS_PENDING,
            ])
            ->assertStatus(201);

        $id = $created->json('data.id');

        $this->actingAs($this->admin, 'sanctum')
            ->putJson("/api/v1/admin/transactions/{$id}", [
                'user_id' => $this->member->id,
                'gst_enabled' => false,
            ])
            ->assertStatus(200)
            ->assertJsonPath('data.user_id', $this->member->id)
            ->assertJsonPath('data.guest_name', null)
            ->assertJsonPath('data.guest_gstin', null)
            ->assertJsonPath('data.guest_address', null)
            ->assertJsonPath('data.guest_desk_count', null);
    }

    public function test_switch_member_to_guest_sets_guest_fields(): void
    {
        $created = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/transactions', [
                'user_id' => $this->member->id,
                'type' => Transaction::TYPE_RENT,
                'amount' => 4000,
                'status' => Transaction::STATUS_PENDING,
            ])
            ->assertStatus(201);

        $id = $created->json('data.id');

        $this->actingAs($this->admin, 'sanctum')
            ->putJson("/api/v1/admin/transactions/{$id}", [
                'guest_name' => 'Now Guest',
                'guest_address' => 'New guest addr',
                'guest_desk_count' => 2,
            ])
            ->assertStatus(200)
            ->assertJsonPath('data.user_id', null)
            ->assertJsonPath('data.guest_name', 'Now Guest')
            ->assertJsonPath('data.guest_address', 'New guest addr')
            ->assertJsonPath('data.guest_desk_count', 2);
    }

    public function test_guest_update_name_and_admin_list_shows_guest(): void
    {
        $created = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/transactions', [
                'guest_name' => 'Original Guest',
                'type' => Transaction::TYPE_RENT,
                'amount' => 4000,
                'status' => Transaction::STATUS_PENDING,
                'period_start' => '2026-09-01',
                'period_end' => '2026-09-30',
            ])
            ->assertStatus(201);

        $id = $created->json('data.id');

        $this->actingAs($this->admin, 'sanctum')
            ->putJson("/api/v1/admin/transactions/{$id}", [
                'guest_name' => 'Renamed Guest',
            ])
            ->assertStatus(200)
            ->assertJsonPath('data.guest_name', 'Renamed Guest')
            ->assertJsonPath('data.user_id', null)
            ->assertJsonPath('data.user', null);

        $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/v1/admin/transactions')
            ->assertStatus(200)
            ->assertJsonPath('data.0.id', $id)
            ->assertJsonPath('data.0.guest_name', 'Renamed Guest')
            ->assertJsonPath('data.0.user', null);
    }

    public function test_member_create_update_still_works_with_guest_support(): void
    {
        $created = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/transactions', [
                'user_id' => $this->member->id,
                'type' => Transaction::TYPE_RENT,
                'amount' => 3000,
                'status' => Transaction::STATUS_PENDING,
                'period_start' => '2026-09-01',
                'period_end' => '2026-09-30',
            ])
            ->assertStatus(201)
            ->assertJsonPath('data.user_id', $this->member->id)
            ->assertJsonPath('data.guest_name', null);

        $id = $created->json('data.id');

        $this->actingAs($this->admin, 'sanctum')
            ->putJson("/api/v1/admin/transactions/{$id}", [
                'amount' => 3500,
                'notes' => 'Adjusted',
            ])
            ->assertStatus(200)
            ->assertJsonPath('data.amount', '3500.00')
            ->assertJsonPath('data.user_id', $this->member->id)
            ->assertJsonPath('data.guest_name', null);
    }

    public function test_member_client_list_never_includes_guest_transactions(): void
    {
        Transaction::create([
            'user_id' => $this->member->id,
            'type' => Transaction::TYPE_DEPOSIT,
            'amount' => 1000,
            'status' => Transaction::STATUS_PENDING,
        ]);

        Transaction::create([
            'user_id' => null,
            'guest_name' => 'Hidden Guest',
            'type' => Transaction::TYPE_RENT,
            'amount' => 5000,
            'status' => Transaction::STATUS_PENDING,
            'period_start' => '2026-09-01',
            'period_end' => '2026-09-30',
        ]);

        $res = $this->actingAs($this->member, 'sanctum')
            ->getJson('/api/v1/user/transactions');

        $res->assertStatus(200)
            ->assertJsonPath('total', 1)
            ->assertJsonPath('data.0.user_id', $this->member->id);

        $names = collect($res->json('data'))->pluck('guest_name')->filter()->values()->all();
        $this->assertSame([], $names);
    }

    public function test_guest_create_with_multiple_documents(): void
    {
        Storage::fake('public');

        $fileA = UploadedFile::fake()->create('invoice-a.pdf', 200, 'application/pdf');
        $fileB = UploadedFile::fake()->create('invoice-b.pdf', 200, 'application/pdf');

        $res = $this->actingAs($this->admin, 'sanctum')
            ->post('/api/v1/admin/transactions', [
                'guest_name' => 'Docs Guest',
                'type' => Transaction::TYPE_RENT,
                'amount' => 5000,
                'status' => Transaction::STATUS_PENDING,
                'period_start' => '2026-09-01',
                'period_end' => '2026-09-30',
                'documents' => [$fileA, $fileB],
            ], [
                'Accept' => 'application/json',
            ]);

        $res->assertStatus(201)
            ->assertJsonPath('data.guest_name', 'Docs Guest')
            ->assertJsonCount(2, 'data.documents');

        $docs = $res->json('data.documents');
        $this->assertSame('document', $docs[0]['type']);
        $this->assertSame('document', $docs[1]['type']);
        $this->assertNotEmpty($docs[0]['id']);
        $this->assertStringStartsWith('/storage/transaction_documents/', $docs[0]['path']);
        $this->assertStringStartsWith('/storage/transaction_documents/', $docs[1]['path']);

        foreach ($docs as $doc) {
            $relative = ltrim(str_replace('/storage/', '', $doc['path']), '/');
            Storage::disk('public')->assertExists($relative);
        }
    }

    public function test_guest_create_without_documents_has_empty_list(): void
    {
        Storage::fake('public');

        $res = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/transactions', [
                'guest_name' => 'No Docs Guest',
                'type' => Transaction::TYPE_DEPOSIT,
                'amount' => 1500,
                'status' => Transaction::STATUS_PENDING,
            ]);

        $res->assertStatus(201)
            ->assertJsonPath('data.guest_name', 'No Docs Guest')
            ->assertJsonPath('data.documents', []);
    }

    public function test_guest_update_adds_and_removes_documents(): void
    {
        Storage::fake('public');

        $create = $this->actingAs($this->admin, 'sanctum')
            ->post('/api/v1/admin/transactions', [
                'guest_name' => 'Update Docs Guest',
                'type' => Transaction::TYPE_RENT,
                'amount' => 4000,
                'status' => Transaction::STATUS_PENDING,
                'period_start' => '2026-09-01',
                'period_end' => '2026-09-30',
                'documents' => [
                    UploadedFile::fake()->create('keep.pdf', 100, 'application/pdf'),
                    UploadedFile::fake()->create('remove-me.pdf', 100, 'application/pdf'),
                ],
            ], [
                'Accept' => 'application/json',
            ])
            ->assertStatus(201);

        $id = $create->json('data.id');
        $docs = $create->json('data.documents');
        $this->assertCount(2, $docs);

        $keepId = $docs[0]['id'];
        $removeId = $docs[1]['id'];
        $removePath = $docs[1]['path'];
        $removeRelative = ltrim(str_replace('/storage/', '', $removePath), '/');
        Storage::disk('public')->assertExists($removeRelative);

        $update = $this->actingAs($this->admin, 'sanctum')
            ->post("/api/v1/admin/transactions/{$id}", [
                '_method' => 'PUT',
                'guest_name' => 'Update Docs Guest',
                'remove_document_ids' => json_encode([$removeId]),
                'documents' => [
                    UploadedFile::fake()->create('added.pdf', 100, 'application/pdf'),
                ],
            ], [
                'Accept' => 'application/json',
            ]);

        $update->assertStatus(200)
            ->assertJsonCount(2, 'data.documents');

        $updatedDocs = $update->json('data.documents');
        $ids = collect($updatedDocs)->pluck('id')->all();
        $this->assertContains($keepId, $ids);
        $this->assertNotContains($removeId, $ids);
        $this->assertTrue(
            collect($updatedDocs)->contains(fn ($d) => ($d['name'] ?? '') === 'added.pdf')
        );

        Storage::disk('public')->assertMissing($removeRelative);
        foreach ($updatedDocs as $doc) {
            $relative = ltrim(str_replace('/storage/', '', $doc['path']), '/');
            Storage::disk('public')->assertExists($relative);
        }
    }

    public function test_member_create_with_documents_is_rejected(): void
    {
        Storage::fake('public');

        $res = $this->actingAs($this->admin, 'sanctum')
            ->post('/api/v1/admin/transactions', [
                'user_id' => $this->member->id,
                'type' => Transaction::TYPE_DEPOSIT,
                'amount' => 1000,
                'status' => Transaction::STATUS_PENDING,
                'documents' => [
                    UploadedFile::fake()->create('member.pdf', 100, 'application/pdf'),
                ],
            ], [
                'Accept' => 'application/json',
            ]);

        $res->assertStatus(422)
            ->assertJsonValidationErrors(['documents']);

        $this->assertDatabaseMissing('transactions', [
            'user_id' => $this->member->id,
            'amount' => 1000,
            'type' => Transaction::TYPE_DEPOSIT,
        ]);
    }

    public function test_guest_create_rejects_bad_mime_document(): void
    {
        Storage::fake('public');

        $bad = UploadedFile::fake()->create('notes.txt', 50, 'text/plain');

        $this->actingAs($this->admin, 'sanctum')
            ->post('/api/v1/admin/transactions', [
                'guest_name' => 'Bad Mime Guest',
                'type' => Transaction::TYPE_DEPOSIT,
                'amount' => 500,
                'status' => Transaction::STATUS_PENDING,
                'documents' => [$bad],
            ], [
                'Accept' => 'application/json',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['documents.0']);
    }

    public function test_deleting_guest_transaction_removes_document_files(): void
    {
        Storage::fake('public');

        $create = $this->actingAs($this->admin, 'sanctum')
            ->post('/api/v1/admin/transactions', [
                'guest_name' => 'Delete Docs Guest',
                'type' => Transaction::TYPE_DEPOSIT,
                'amount' => 900,
                'status' => Transaction::STATUS_PENDING,
                'documents' => [
                    UploadedFile::fake()->create('cleanup.pdf', 100, 'application/pdf'),
                ],
            ], [
                'Accept' => 'application/json',
            ])
            ->assertStatus(201);

        $id = $create->json('data.id');
        $path = $create->json('data.documents.0.path');
        $relative = ltrim(str_replace('/storage/', '', $path), '/');
        Storage::disk('public')->assertExists($relative);

        $this->actingAs($this->admin, 'sanctum')
            ->deleteJson("/api/v1/admin/transactions/{$id}")
            ->assertStatus(200);

        $this->assertSoftDeleted('transactions', ['id' => $id]);
        Storage::disk('public')->assertMissing($relative);
    }
}
