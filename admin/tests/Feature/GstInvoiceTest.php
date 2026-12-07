<?php

namespace Tests\Feature;

use App\Models\AppSetting;
use App\Models\TeamMember;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GstInvoiceTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $member;
    private User $otherMember;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');

        $this->admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->member = User::factory()->create([
            'role' => 'member',
            'is_active' => true,
            'account_type' => 'individual',
            'billing_address' => '42 Test Street, Ahmedabad',
        ]);

        $this->otherMember = User::factory()->create([
            'role' => 'member',
            'is_active' => true,
            'account_type' => 'business',
        ]);

        AppSetting::setValue(AppSetting::KEY_GST_SUPPLIER_NAME, 'Buddy Location');
        AppSetting::setValue(AppSetting::KEY_GST_SUPPLIER_GSTIN, '24AAAAA0000A1Z5');
        AppSetting::setValue(
            AppSetting::KEY_GST_SUPPLIER_ADDRESS,
            "Shapath-2, 506, Sarkhej - Gandhinagar Hwy, opp. Rajpath Club, near Gordhan Thal, Bodakdev, Ahmedabad, Gujarat 380015"
        );
        AppSetting::setValue(AppSetting::KEY_GST_SUPPLIER_EMAIL, 'buddy.coworking@gmail.com');
        AppSetting::setValue(AppSetting::KEY_GST_INVOICE_SHOW_SIGNATURE, '1');
    }

    private function createRent(User $user, float $amount = 10000, bool $gstEnabled = true): Transaction
    {
        return Transaction::create([
            'user_id' => $user->id,
            'type' => Transaction::TYPE_RENT,
            'gst_enabled' => $gstEnabled,
            'amount' => $amount,
            'status' => Transaction::STATUS_PAID,
            'method' => 'UPI',
            'paid_at' => '2026-09-01',
            'period_start' => '2026-09-01',
            'period_end' => '2026-09-30',
        ]);
    }

    private function createDeposit(
        ?User $user = null,
        float $amount = 5000,
        bool $gstEnabled = false,
        ?string $guestName = null,
        ?string $guestGstin = null,
        ?string $guestAddress = null,
        ?int $guestDeskCount = null,
        ?string $paidAt = '2026-09-01'
    ): Transaction {
        return Transaction::create([
            'user_id' => $user?->id,
            'guest_name' => $guestName,
            'guest_gstin' => $guestGstin,
            'guest_address' => $guestAddress,
            'guest_desk_count' => $guestDeskCount,
            'type' => Transaction::TYPE_DEPOSIT,
            'gst_enabled' => $gstEnabled,
            'amount' => $amount,
            'status' => Transaction::STATUS_PAID,
            'method' => 'UPI',
            'paid_at' => $paidAt,
            'period_start' => null,
            'period_end' => null,
        ]);
    }

    public function test_rent_without_gst_enabled_can_generate_invoice_with_zero_tax(): void
    {
        $this->member->update(['gstin' => '24CCCCC0000C1Z5']);
        $rent = $this->createRent($this->member, 10000, false);

        $res = $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/v1/admin/transactions/{$rent->id}/invoice");

        $res->assertStatus(201)
            ->assertJsonPath('data.taxable_amount', '10000.00')
            ->assertJsonPath('data.cgst_rate', '0.00')
            ->assertJsonPath('data.sgst_rate', '0.00')
            ->assertJsonPath('data.cgst_amount', '0.00')
            ->assertJsonPath('data.sgst_amount', '0.00')
            ->assertJsonPath('data.total_amount', '10000.00')
            ->assertJsonPath('data.buyer_gstin', null);

        $service = app(\App\Services\GstInvoiceService::class);
        $viewData = $service->buildPdfViewData($rent->fresh()->invoice);
        $html = view('invoices.tax-invoice', $viewData)->render();
        $this->assertFalse((bool) $viewData['gstEnabled']);
        $this->assertNull($viewData['invoice']->buyer_gstin);
        $this->assertStringNotContainsString('24CCCCC0000C1Z5', $html);
        $this->assertStringNotContainsString('(B2C)', $html);
    }

    public function test_member_deposit_can_generate_and_download_invoice(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-09-15 10:00:00', 'Asia/Kolkata'));

        $res = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/transactions', [
                'user_id' => $this->member->id,
                'type' => Transaction::TYPE_DEPOSIT,
                'gst_enabled' => false,
                'amount' => 5000,
                'status' => Transaction::STATUS_PAID,
                'paid_at' => '2026-09-01',
            ]);

        $res->assertStatus(201)
            ->assertJsonPath('data.type', 'deposit')
            ->assertJsonPath('data.gst_enabled', false);

        $depositId = $res->json('data.id');

        $gen = $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/v1/admin/transactions/{$depositId}/invoice");

        $gen->assertStatus(201)
            ->assertJsonPath('data.invoice_number', 'DC/26-27/0001')
            ->assertJsonPath('data.taxable_amount', '5000.00')
            ->assertJsonPath('data.total_amount', '5000.00');

        $this->assertDatabaseHas('invoices', [
            'transaction_id' => $depositId,
            'invoice_number' => 'DC/26-27/0001',
        ]);

        $this->actingAs($this->admin, 'sanctum')
            ->get("/api/v1/admin/transactions/{$depositId}/invoice/download")
            ->assertStatus(200);

        Carbon::setTestNow();
    }

    public function test_admin_download_assigns_invoice_when_missing(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-09-15 10:00:00', 'Asia/Kolkata'));

        $rent = $this->createRent($this->member, 200, false);

        $this->assertDatabaseMissing('invoices', ['transaction_id' => $rent->id]);

        $this->actingAs($this->admin, 'sanctum')
            ->get("/api/v1/admin/transactions/{$rent->id}/invoice/download")
            ->assertStatus(200)
            ->assertHeader('content-type', 'application/pdf');

        $this->assertDatabaseHas('invoices', [
            'transaction_id' => $rent->id,
            'invoice_number' => 'DC/26-27/0001',
        ]);

        Carbon::setTestNow();
    }

    public function test_member_download_assigns_invoice_when_missing(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-09-15 10:00:00', 'Asia/Kolkata'));

        $rent = $this->createRent($this->member, 200, false);

        $this->assertDatabaseMissing('invoices', ['transaction_id' => $rent->id]);

        $this->actingAs($this->member, 'sanctum')
            ->get("/api/v1/user/transactions/{$rent->id}/invoice/download")
            ->assertStatus(200)
            ->assertHeader('content-type', 'application/pdf');

        $this->assertDatabaseHas('invoices', [
            'transaction_id' => $rent->id,
            'invoice_number' => 'DC/26-27/0001',
        ]);

        Carbon::setTestNow();
    }

    public function test_member_deposit_with_gst_applies_cgst_sgst(): void
    {
        $this->member->update(['gstin' => '24CCCCC0000C1Z5']);
        $deposit = $this->createDeposit($this->member, 10000, true);

        $res = $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/v1/admin/transactions/{$deposit->id}/invoice");

        $res->assertStatus(201)
            ->assertJsonPath('data.taxable_amount', '10000.00')
            ->assertJsonPath('data.cgst_rate', '9.00')
            ->assertJsonPath('data.sgst_rate', '9.00')
            ->assertJsonPath('data.cgst_amount', '900.00')
            ->assertJsonPath('data.sgst_amount', '900.00')
            ->assertJsonPath('data.total_amount', '11800.00')
            ->assertJsonPath('data.buyer_gstin', '24CCCCC0000C1Z5');
    }

    public function test_member_deposit_gst_off_invoice_has_zero_tax(): void
    {
        $deposit = $this->createDeposit($this->member, 5000, false);

        $res = $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/v1/admin/transactions/{$deposit->id}/invoice");

        $res->assertStatus(201)
            ->assertJsonPath('data.taxable_amount', '5000.00')
            ->assertJsonPath('data.cgst_amount', '0.00')
            ->assertJsonPath('data.sgst_amount', '0.00')
            ->assertJsonPath('data.total_amount', '5000.00');
    }

    public function test_deposit_invoice_blade_uses_deposit_wording_not_rent(): void
    {
        $deposit = $this->createDeposit($this->member, 5000, false);

        $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/v1/admin/transactions/{$deposit->id}/invoice")
            ->assertStatus(201);

        $service = app(\App\Services\GstInvoiceService::class);
        $viewData = $service->buildPdfViewData($deposit->fresh()->invoice);
        $html = view('invoices.tax-invoice', $viewData)->render();

        $this->assertStringContainsString('Coworking space deposit', $html);
        $this->assertStringNotContainsString('Coworking space rent', $html);
        $this->assertStringNotContainsString('<strong>Period:</strong>', $html);
    }

    public function test_second_generate_on_same_deposit_is_rejected(): void
    {
        $deposit = $this->createDeposit($this->member, 5000, false);

        $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/v1/admin/transactions/{$deposit->id}/invoice")
            ->assertStatus(201);

        $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/v1/admin/transactions/{$deposit->id}/invoice")
            ->assertStatus(422)
            ->assertJsonValidationErrors(['invoice']);
    }

    public function test_deposit_invoice_date_uses_paid_at_and_follows_live_paid_at(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-09-20 18:30:00', 'Asia/Kolkata'));

        $deposit = $this->createDeposit(
            user: $this->member,
            amount: 5000,
            gstEnabled: false,
            paidAt: '2026-09-05 08:00:00'
        );

        $res = $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/v1/admin/transactions/{$deposit->id}/invoice");

        $res->assertStatus(201)
            ->assertJsonPath('data.invoice_date', '2026-09-05')
            ->assertJsonPath('data.invoice_number', 'DC/26-27/0001');

        $invoiceId = $res->json('data.id');

        $deposit->update(['paid_at' => '2026-09-02 14:00:00']);

        $service = app(\App\Services\GstInvoiceService::class);
        $viewData = $service->buildPdfViewData($deposit->fresh()->invoice);
        $this->assertSame('2026-09-02', $viewData['invoice']->invoice_date->format('Y-m-d'));

        $html = view('invoices.tax-invoice', $viewData)->render();
        $this->assertStringContainsString('02 Sep 2026', $html);
        $this->assertStringNotContainsString('05 Sep 2026', $html);

        $this->assertDatabaseHas('invoices', [
            'id' => $invoiceId,
            'invoice_date' => '2026-09-05',
        ]);

        Carbon::setTestNow();
    }

    public function test_business_deposit_invoice_snapshots_desk_qty_and_unit_rate(): void
    {
        $business = User::factory()->create([
            'role' => 'member',
            'is_active' => true,
            'account_type' => 'business',
            'desk_count' => 2,
            'gstin' => '24BBBBB0000B1Z5',
        ]);
        TeamMember::create(['company_user_id' => $business->id, 'name' => 'A', 'email' => 'a-dep@gstbiz.test']);
        TeamMember::create(['company_user_id' => $business->id, 'name' => 'B', 'email' => 'b-dep@gstbiz.test']);

        $deposit = $this->createDeposit($business, 10000, true);

        $res = $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/v1/admin/transactions/{$deposit->id}/invoice");

        $res->assertStatus(201)
            ->assertJsonPath('data.desk_count', 2)
            ->assertJsonPath('data.unit_rate', '5000.00')
            ->assertJsonPath('data.taxable_amount', '10000.00')
            ->assertJsonPath('data.total_amount', '11800.00');
    }

    public function test_guest_deposit_can_generate_invoice(): void
    {
        $deposit = $this->createDeposit(
            user: null,
            amount: 2000,
            gstEnabled: false,
            guestName: 'Deposit Guest'
        );

        $res = $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/v1/admin/transactions/{$deposit->id}/invoice");

        $res->assertStatus(201)
            ->assertJsonPath('data.buyer_name', 'Deposit Guest')
            ->assertJsonPath('data.buyer_gstin', null)
            ->assertJsonPath('data.total_amount', '2000.00');
    }

    public function test_guest_deposit_gst_requires_guest_gstin_on_store(): void
    {
        $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/transactions', [
                'guest_name' => 'GST Deposit Guest',
                'type' => Transaction::TYPE_DEPOSIT,
                'gst_enabled' => true,
                'amount' => 3000,
                'status' => Transaction::STATUS_PAID,
                'paid_at' => '2026-09-01',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['guest_gstin']);
    }

    public function test_guest_deposit_with_desks_and_gst_invoice(): void
    {
        $res = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/transactions', [
                'guest_name' => 'Desk Deposit Guest',
                'guest_gstin' => '24EEEEE0000E1Z5',
                'guest_address' => 'Guest lane',
                'guest_desk_count' => 4,
                'type' => Transaction::TYPE_DEPOSIT,
                'gst_enabled' => true,
                'amount' => 8000,
                'status' => Transaction::STATUS_PAID,
                'paid_at' => '2026-09-01',
            ]);

        $res->assertStatus(201)
            ->assertJsonPath('data.gst_enabled', true)
            ->assertJsonPath('data.guest_desk_count', 4);

        $depositId = $res->json('data.id');

        $gen = $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/v1/admin/transactions/{$depositId}/invoice");

        $gen->assertStatus(201)
            ->assertJsonPath('data.buyer_name', 'Desk Deposit Guest')
            ->assertJsonPath('data.buyer_gstin', '24EEEEE0000E1Z5')
            ->assertJsonPath('data.desk_count', 4)
            ->assertJsonPath('data.unit_rate', '2000.00')
            ->assertJsonPath('data.taxable_amount', '8000.00')
            ->assertJsonPath('data.total_amount', '9440.00');

        $service = app(\App\Services\GstInvoiceService::class);
        $viewData = $service->buildPdfViewData(Transaction::findOrFail($depositId)->invoice);
        $html = view('invoices.tax-invoice', $viewData)->render();
        $this->assertStringContainsString('Coworking space deposit (4 desks)', $html);
        $this->assertStringNotContainsString('Coworking space rent', $html);
    }

    public function test_client_cannot_download_guest_deposit_invoice(): void
    {
        $deposit = $this->createDeposit(
            user: null,
            amount: 2000,
            gstEnabled: false,
            guestName: 'No Client Deposit Guest'
        );

        $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/v1/admin/transactions/{$deposit->id}/invoice")
            ->assertStatus(201);

        $this->actingAs($this->member, 'sanctum')
            ->getJson("/api/v1/user/transactions/{$deposit->id}/invoice/download")
            ->assertStatus(403);
    }

    public function test_rent_invoice_still_works_after_deposit_support(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-09-15 10:00:00', 'Asia/Kolkata'));

        $rent = $this->createRent($this->member, 10000, true);

        $res = $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/v1/admin/transactions/{$rent->id}/invoice");

        $res->assertStatus(201)
            ->assertJsonPath('data.invoice_number', 'DC/26-27/0001')
            ->assertJsonPath('data.total_amount', '11800.00');

        $service = app(\App\Services\GstInvoiceService::class);
        $html = view('invoices.tax-invoice', $service->buildPdfViewData($rent->fresh()->invoice))->render();
        $this->assertStringContainsString('Coworking space rent', $html);
        $this->assertStringNotContainsString('Coworking space deposit', $html);

        Carbon::setTestNow();
    }

    public function test_rent_invoice_amounts_and_number_format(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-09-15 10:00:00', 'Asia/Kolkata'));

        $rent = $this->createRent($this->member, 10000, true);

        $res = $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/v1/admin/transactions/{$rent->id}/invoice");

        $res->assertStatus(201)
            ->assertJsonPath('data.taxable_amount', '10000.00')
            ->assertJsonPath('data.cgst_amount', '900.00')
            ->assertJsonPath('data.sgst_amount', '900.00')
            ->assertJsonPath('data.igst_amount', '0.00')
            ->assertJsonPath('data.total_amount', '11800.00')
            ->assertJsonPath('data.invoice_number', 'DC/26-27/0001')
            ->assertJsonPath('data.sac', '997212')
            ->assertJsonPath('data.place_of_supply_code', '24')
            ->assertJsonPath('data.buyer_name', $this->member->name)
            ->assertJsonPath('data.desk_count', 1)
            ->assertJsonPath('data.unit_rate', '10000.00');

        $this->assertDatabaseHas('invoices', [
            'transaction_id' => $rent->id,
            'invoice_number' => 'DC/26-27/0001',
            'desk_count' => 1,
            'unit_rate' => 10000.00,
        ]);

        Carbon::setTestNow();
    }

    public function test_business_rent_invoice_uses_desk_count_with_incomplete_fill(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-09-15 10:00:00', 'Asia/Kolkata'));

        $business = User::factory()->create([
            'role' => 'member',
            'is_active' => true,
            'account_type' => 'business',
            'desk_count' => '2',
            'gstin' => '24AAAAA0000A1Z5',
            'billing_address' => 'Company billing addr',
        ]);
        // Only 1 of 2 seats filled — invoice must still use business desk_count.
        TeamMember::create(['company_user_id' => $business->id, 'name' => 'Only One', 'email' => 'only1@gstbiz.test']);

        $rent = $this->createRent($business, 10000, true);

        $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/v1/admin/transactions/{$rent->id}/invoice")
            ->assertStatus(201)
            ->assertJsonPath('data.desk_count', 2)
            ->assertJsonPath('data.unit_rate', '5000.00')
            ->assertJsonPath('data.taxable_amount', '10000.00');

        Carbon::setTestNow();
    }

    public function test_business_rent_invoice_snapshots_desk_qty_and_unit_rate(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-09-15 10:00:00', 'Asia/Kolkata'));

        $business = User::factory()->create([
            'role' => 'member',
            'is_active' => true,
            'account_type' => 'business',
            'desk_count' => '3',
            'gstin' => '24AAAAA0000A1Z5',
            'billing_address' => 'Company billing addr',
        ]);
        TeamMember::create(['company_user_id' => $business->id, 'name' => 'A', 'email' => 'a@gstbiz.test']);
        TeamMember::create(['company_user_id' => $business->id, 'name' => 'B', 'email' => 'b@gstbiz.test']);
        TeamMember::create(['company_user_id' => $business->id, 'name' => 'C', 'email' => 'c@gstbiz.test']);

        $rent = $this->createRent($business, 10000, true);

        $res = $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/v1/admin/transactions/{$rent->id}/invoice");

        $res->assertStatus(201)
            ->assertJsonPath('data.taxable_amount', '10000.00')
            ->assertJsonPath('data.total_amount', '11800.00')
            ->assertJsonPath('data.desk_count', 3)
            ->assertJsonPath('data.unit_rate', '3333.33')
            ->assertJsonPath('data.sac', '997212')
            ->assertJsonPath('data.buyer_name', $business->name)
            ->assertJsonPath('data.buyer_gstin', '24AAAAA0000A1Z5');

        // Changing desk_count later must not rewrite the invoice snapshot.
        $business->update(['desk_count' => '10']);
        $this->assertDatabaseHas('invoices', [
            'transaction_id' => $rent->id,
            'desk_count' => 3,
            'unit_rate' => 3333.33,
        ]);

        Carbon::setTestNow();
    }

    public function test_individual_rent_invoice_uses_desk_qty_one_without_team_rule(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-09-15 10:00:00', 'Asia/Kolkata'));

        $rent = $this->createRent($this->member, 9000, true);

        $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/v1/admin/transactions/{$rent->id}/invoice")
            ->assertStatus(201)
            ->assertJsonPath('data.desk_count', 1)
            ->assertJsonPath('data.unit_rate', '9000.00')
            ->assertJsonPath('data.sac', '997212');

        Carbon::setTestNow();
    }

    public function test_second_generate_is_rejected(): void
    {
        $rent = $this->createRent($this->member, 10000, true);

        $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/v1/admin/transactions/{$rent->id}/invoice")
            ->assertStatus(201);

        $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/v1/admin/transactions/{$rent->id}/invoice")
            ->assertStatus(422)
            ->assertJsonValidationErrors(['invoice']);
    }

    public function test_missing_supplier_gstin_fails_generate(): void
    {
        AppSetting::setValue(AppSetting::KEY_GST_SUPPLIER_GSTIN, '');

        $rent = $this->createRent($this->member, 10000, true);

        $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/v1/admin/transactions/{$rent->id}/invoice")
            ->assertStatus(422)
            ->assertJsonValidationErrors(['gstin']);
    }

    public function test_admin_and_member_can_download_pdf(): void
    {
        $rent = $this->createRent($this->member, 10000, true);

        $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/v1/admin/transactions/{$rent->id}/invoice")
            ->assertStatus(201);

        $expectedFilename = 'Buddy-Location-Cowork-Tax-Invoice-DC-26-27-0001.pdf';

        $adminDl = $this->actingAs($this->admin, 'sanctum')
            ->get("/api/v1/admin/transactions/{$rent->id}/invoice/download");
        $adminDl->assertStatus(200);
        $this->assertStringContainsString('application/pdf', (string) $adminDl->headers->get('content-type'));
        $this->assertStringContainsString($expectedFilename, (string) $adminDl->headers->get('content-disposition'));

        $memberDl = $this->actingAs($this->member, 'sanctum')
            ->get("/api/v1/user/transactions/{$rent->id}/invoice/download");
        $memberDl->assertStatus(200);
        $this->assertStringContainsString('application/pdf', (string) $memberDl->headers->get('content-type'));
        $this->assertStringContainsString($expectedFilename, (string) $memberDl->headers->get('content-disposition'));
    }

    public function test_member_cannot_download_others_invoice(): void
    {
        $rent = $this->createRent($this->member, 10000, true);

        $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/v1/admin/transactions/{$rent->id}/invoice")
            ->assertStatus(201);

        $this->actingAs($this->otherMember, 'sanctum')
            ->getJson("/api/v1/user/transactions/{$rent->id}/invoice/download")
            ->assertStatus(403);
    }

    public function test_lists_include_invoice_relation(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-09-15 10:00:00', 'Asia/Kolkata'));

        $rent = $this->createRent($this->member, 10000, true);

        $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/v1/admin/transactions/{$rent->id}/invoice")
            ->assertStatus(201);

        $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/v1/admin/transactions')
            ->assertStatus(200)
            ->assertJsonPath('data.0.invoice.invoice_number', 'DC/26-27/0001')
            ->assertJsonPath('data.0.gst_enabled', true);

        $this->actingAs($this->member, 'sanctum')
            ->getJson('/api/v1/user/transactions')
            ->assertStatus(200)
            ->assertJsonPath('data.0.invoice.invoice_number', 'DC/26-27/0001')
            ->assertJsonPath('data.0.gst_enabled', true);

        Carbon::setTestNow();
    }

    public function test_rent_defaults_gst_enabled_false_when_omitted(): void
    {
        $res = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/transactions', [
                'user_id' => $this->member->id,
                'type' => Transaction::TYPE_RENT,
                'amount' => 8000,
                'status' => Transaction::STATUS_PENDING,
                'period_start' => '2026-09-01',
                'period_end' => '2026-09-30',
            ]);

        $res->assertStatus(201)
            ->assertJsonPath('data.gst_enabled', false);
    }

    public function test_gst_settings_get_and_put(): void
    {
        $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/v1/admin/gst-settings')
            ->assertStatus(200)
            ->assertJsonPath('data.supplier_gstin', '24AAAAA0000A1Z5')
            ->assertJsonPath('data.rate', 18)
            ->assertJsonPath('data.show_signature', true);

        $this->actingAs($this->admin, 'sanctum')
            ->putJson('/api/v1/admin/gst-settings', [
                'supplier_name' => 'Buddy Location Pvt',
                'supplier_gstin' => '24BBBBB0000B1Z5',
                'supplier_address' => 'New address line',
                'supplier_email' => 'billing@buddylocation.com',
                'show_signature' => false,
            ])
            ->assertStatus(200)
            ->assertJsonPath('data.supplier_gstin', '24BBBBB0000B1Z5')
            ->assertJsonPath('data.show_signature', false);

        $this->assertSame('24BBBBB0000B1Z5', AppSetting::getValue(AppSetting::KEY_GST_SUPPLIER_GSTIN));
        $this->assertSame('0', AppSetting::getValue(AppSetting::KEY_GST_INVOICE_SHOW_SIGNATURE));
    }

    public function test_admin_can_store_member_gstin_and_billing_address(): void
    {
        $this->actingAs($this->admin, 'sanctum')
            ->putJson("/api/v1/admin/users/{$this->member->id}", [
                'name' => $this->member->name,
                'email' => $this->member->email,
                'gstin' => '24ccccc0000c1z5',
                'billing_address' => 'Member billing addr',
            ])
            ->assertStatus(200)
            ->assertJsonPath('data.gstin', '24CCCCC0000C1Z5')
            ->assertJsonPath('data.billing_address', 'Member billing addr');
    }

    public function test_invoice_generate_uses_member_gstin_updated_before_save(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-09-15 10:00:00', 'Asia/Kolkata'));

        $this->assertNull($this->member->gstin);

        // Mimics transaction form UI: PUT gstin on member, then generate invoice
        $this->actingAs($this->admin, 'sanctum')
            ->putJson("/api/v1/admin/users/{$this->member->id}", [
                'gstin' => '24ddddd0000d1z5',
            ])
            ->assertStatus(200)
            ->assertJsonPath('data.gstin', '24DDDDD0000D1Z5');

        $rent = $this->createRent($this->member->fresh(), 10000, true);

        $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/v1/admin/transactions/{$rent->id}/invoice")
            ->assertStatus(201)
            ->assertJsonPath('data.buyer_gstin', '24DDDDD0000D1Z5');

        $this->assertDatabaseHas('invoices', [
            'transaction_id' => $rent->id,
            'buyer_gstin' => '24DDDDD0000D1Z5',
        ]);

        Carbon::setTestNow();
    }

    public function test_business_b2b_invoice_snapshots_buyer_gstin_and_address(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-09-15 10:00:00', 'Asia/Kolkata'));

        $business = User::factory()->create([
            'role' => 'member',
            'is_active' => true,
            'account_type' => 'business',
            'desk_count' => '2',
            'gstin' => '24AAAAA0000A1Z5',
            'billing_address' => "Line 1\nAhmedabad Gujarat",
        ]);
        TeamMember::create(['company_user_id' => $business->id, 'name' => 'A', 'email' => 'a2@gstbiz.test']);
        TeamMember::create(['company_user_id' => $business->id, 'name' => 'B', 'email' => 'b2@gstbiz.test']);

        $rent = $this->createRent($business, 10000, true);

        $res = $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/v1/admin/transactions/{$rent->id}/invoice");

        $res->assertStatus(201)
            ->assertJsonPath('data.buyer_gstin', '24AAAAA0000A1Z5')
            ->assertJsonPath('data.buyer_address', "Line 1\nAhmedabad Gujarat")
            ->assertJsonPath('data.buyer_name', $business->name)
            ->assertJsonPath('data.desk_count', 2);

        $this->assertDatabaseHas('invoices', [
            'transaction_id' => $rent->id,
            'buyer_gstin' => '24AAAAA0000A1Z5',
            'buyer_address' => "Line 1\nAhmedabad Gujarat",
        ]);

        $invoice = $rent->fresh()->invoice;
        $service = app(\App\Services\GstInvoiceService::class);
        $html = view('invoices.tax-invoice', [
            'invoice' => $invoice,
            'transaction' => $rent,
            'amountInWords' => $service->amountInWords((float) $invoice->total_amount),
            'logoPath' => null,
            'signaturePath' => $service->signaturePath(),
        ])->render();

        $this->assertStringContainsString('24AAAAA0000A1Z5', $html);
        $this->assertStringNotContainsString('(B2C)', $html);
        $this->assertStringContainsString('<strong>Name:</strong>', $html);
        $this->assertStringContainsString('<strong>Address:</strong>', $html);

        Carbon::setTestNow();
    }

    public function test_individual_b2c_invoice_has_null_buyer_gstin_and_blade_marker(): void
    {
        $this->assertNull($this->member->gstin);

        $rent = $this->createRent($this->member, 10000, true);

        $res = $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/v1/admin/transactions/{$rent->id}/invoice");

        $res->assertStatus(201)
            ->assertJsonPath('data.buyer_gstin', null)
            ->assertJsonPath('data.buyer_name', $this->member->name);

        $this->assertDatabaseHas('invoices', [
            'transaction_id' => $rent->id,
            'buyer_gstin' => null,
        ]);

        $invoice = $rent->fresh()->invoice;
        $service = app(\App\Services\GstInvoiceService::class);
        $html = view('invoices.tax-invoice', [
            'invoice' => $invoice,
            'transaction' => $rent,
            'amountInWords' => $service->amountInWords((float) $invoice->total_amount),
            'logoPath' => null,
            'signaturePath' => $service->signaturePath(),
        ])->render();

        $this->assertStringContainsString('(B2C)', $html);
    }

    public function test_invoice_html_includes_signature_when_asset_present(): void
    {
        $signaturePath = public_path('assets/images/invoice/authorised-signatory.png');
        $this->assertFileExists($signaturePath);

        $rent = $this->createRent($this->member, 10000, true);

        $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/v1/admin/transactions/{$rent->id}/invoice")
            ->assertStatus(201);

        $invoice = $rent->fresh()->invoice;
        $this->assertNotNull($invoice);

        $service = app(\App\Services\GstInvoiceService::class);
        $html = view('invoices.tax-invoice', [
            'invoice' => $invoice,
            'transaction' => $rent,
            'amountInWords' => $service->amountInWords((float) $invoice->total_amount),
            'logoPath' => null,
            'signaturePath' => $service->signaturePath(),
        ])->render();

        $this->assertStringContainsString('authorised-signatory.png', $html);
        $this->assertStringContainsString('class="sign-img"', $html);
        $this->assertStringContainsString('class="sign-box"', $html);
        $this->assertStringContainsString('class="sign-label"', $html);
        $this->assertStringContainsString('Authorised Signatory', $html);
        $this->assertStringContainsString('text-align: center', $html);
        $this->assertMatchesRegularExpression('/\.sign-img\s*\{[^}]*margin:\s*0\s+auto/s', $html);
        $this->assertMatchesRegularExpression('/\.sign\s*\{[^}]*text-align:\s*center/s', $html);

        $this->actingAs($this->admin, 'sanctum')
            ->get("/api/v1/admin/transactions/{$rent->id}/invoice/download")
            ->assertStatus(200);
    }

    public function test_invoice_generate_succeeds_when_signature_asset_missing(): void
    {
        $signaturePath = public_path('assets/images/invoice/authorised-signatory.png');
        $this->assertFileExists($signaturePath);
        $backupPath = $signaturePath.'.bak-gst-invoice-test';

        rename($signaturePath, $backupPath);

        try {
            $this->assertNull(app(\App\Services\GstInvoiceService::class)->signaturePath());

            $rent = $this->createRent($this->member, 10000, true);

            $this->actingAs($this->admin, 'sanctum')
                ->postJson("/api/v1/admin/transactions/{$rent->id}/invoice")
                ->assertStatus(201);

            $invoice = $rent->fresh()->invoice;
            $this->assertNotNull($invoice);

            $service = app(\App\Services\GstInvoiceService::class);
            $html = view('invoices.tax-invoice', [
                'invoice' => $invoice,
                'transaction' => $rent,
                'amountInWords' => $service->amountInWords((float) $invoice->total_amount),
                'logoPath' => null,
                'signaturePath' => $service->signaturePath(),
                'showSignature' => $service->showSignature(),
            ])->render();

            $this->assertStringNotContainsString('authorised-signatory.png', $html);
            $this->assertStringNotContainsString('class="sign-img"', $html);
            $this->assertStringContainsString('Authorised Signatory', $html);

            $this->actingAs($this->admin, 'sanctum')
                ->get("/api/v1/admin/transactions/{$rent->id}/invoice/download")
                ->assertStatus(200);
        } finally {
            if (is_file($backupPath)) {
                rename($backupPath, $signaturePath);
            }
        }
    }

    private function createGuestRent(
        string $guestName = 'Walk-in Guest',
        float $amount = 10000,
        bool $gstEnabled = true,
        ?string $guestGstin = null,
        ?string $guestAddress = null,
        ?int $guestDeskCount = null,
        ?string $periodStart = '2026-09-01',
        ?string $periodEnd = '2026-09-30',
        ?string $paidAt = '2026-09-01'
    ): Transaction {
        return Transaction::create([
            'user_id' => null,
            'guest_name' => $guestName,
            'guest_gstin' => $guestGstin,
            'guest_address' => $guestAddress,
            'guest_desk_count' => $guestDeskCount,
            'type' => Transaction::TYPE_RENT,
            'gst_enabled' => $gstEnabled,
            'amount' => $amount,
            'status' => Transaction::STATUS_PAID,
            'method' => 'UPI',
            'paid_at' => $paidAt,
            'period_start' => $periodStart,
            'period_end' => $periodEnd,
        ]);
    }

    public function test_guest_rent_gst_invoice_generate_and_blade(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-09-15 10:00:00', 'Asia/Kolkata'));

        $rent = $this->createGuestRent('Asha Guest', 10000, true);

        $res = $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/v1/admin/transactions/{$rent->id}/invoice");

        $res->assertStatus(201)
            ->assertJsonPath('data.buyer_name', 'Asha Guest')
            ->assertJsonPath('data.buyer_gstin', null)
            ->assertJsonPath('data.buyer_email', null)
            ->assertJsonPath('data.desk_count', 1)
            ->assertJsonPath('data.unit_rate', '10000.00')
            ->assertJsonPath('data.total_amount', '11800.00');

        $invoice = $rent->fresh()->invoice;
        $service = app(\App\Services\GstInvoiceService::class);
        $html = view('invoices.tax-invoice', [
            'invoice' => $invoice,
            'transaction' => $rent,
            'amountInWords' => $service->amountInWords((float) $invoice->total_amount),
            'logoPath' => null,
            'signaturePath' => $service->signaturePath(),
        ])->render();

        $this->assertStringContainsString('Asha Guest', $html);
        $this->assertStringContainsString('<strong>Name:</strong>', $html);
        $this->assertStringContainsString('(B2C)', $html);
        if (is_file(public_path('assets/images/invoice/authorised-signatory.png'))) {
            $this->assertStringContainsString('authorised-signatory.png', $html);
        }

        $this->actingAs($this->admin, 'sanctum')
            ->get("/api/v1/admin/transactions/{$rent->id}/invoice/download")
            ->assertStatus(200);

        Carbon::setTestNow();
    }

    public function test_guest_with_guest_gstin_snapshots_buyer_gstin(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-09-15 10:00:00', 'Asia/Kolkata'));

        $rent = $this->createGuestRent('B2B Guest', 10000, true, '24EEEEE0000E1Z5');

        $res = $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/v1/admin/transactions/{$rent->id}/invoice");

        $res->assertStatus(201)
            ->assertJsonPath('data.buyer_name', 'B2B Guest')
            ->assertJsonPath('data.buyer_gstin', '24EEEEE0000E1Z5');

        $invoice = $rent->fresh()->invoice;
        $this->assertDatabaseHas('invoices', [
            'id' => $invoice->id,
            'buyer_gstin' => '24EEEEE0000E1Z5',
        ]);

        $service = app(\App\Services\GstInvoiceService::class);
        $html = view('invoices.tax-invoice', [
            'invoice' => $invoice,
            'transaction' => $rent,
            'amountInWords' => $service->amountInWords((float) $invoice->total_amount),
            'logoPath' => null,
            'signaturePath' => $service->signaturePath(),
        ])->render();

        $this->assertStringContainsString('24EEEEE0000E1Z5', $html);
        $this->assertStringNotContainsString('(B2C)', $html);

        Carbon::setTestNow();
    }

    public function test_guest_deposit_generates_and_gst_off_rent_can(): void
    {
        $deposit = Transaction::create([
            'user_id' => null,
            'guest_name' => 'Deposit Guest',
            'type' => Transaction::TYPE_DEPOSIT,
            'gst_enabled' => false,
            'amount' => 2000,
            'status' => Transaction::STATUS_PAID,
            'paid_at' => '2026-09-01',
        ]);

        $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/v1/admin/transactions/{$deposit->id}/invoice")
            ->assertStatus(201)
            ->assertJsonPath('data.buyer_name', 'Deposit Guest')
            ->assertJsonPath('data.total_amount', '2000.00');

        $rentOff = $this->createGuestRent('GST Off Guest', 10000, false);

        $res = $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/v1/admin/transactions/{$rentOff->id}/invoice");

        $res->assertStatus(201)
            ->assertJsonPath('data.buyer_name', 'GST Off Guest')
            ->assertJsonPath('data.buyer_gstin', null)
            ->assertJsonPath('data.cgst_amount', '0.00')
            ->assertJsonPath('data.sgst_amount', '0.00')
            ->assertJsonPath('data.total_amount', '10000.00');

        $service = app(\App\Services\GstInvoiceService::class);
        $viewData = $service->buildPdfViewData($rentOff->fresh()->invoice);
        $html = view('invoices.tax-invoice', $viewData)->render();
        $this->assertStringNotContainsString('(B2C)', $html);
    }

    public function test_toggling_gst_off_hides_buyer_gstin_on_live_pdf(): void
    {
        $this->member->update(['gstin' => '24HHHHH0000H1Z5']);
        $rent = $this->createRent($this->member, 1500, true);

        $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/v1/admin/transactions/{$rent->id}/invoice")
            ->assertStatus(201)
            ->assertJsonPath('data.buyer_gstin', '24HHHHH0000H1Z5');

        $rent->update(['gst_enabled' => false]);

        $service = app(\App\Services\GstInvoiceService::class);
        $viewData = $service->buildPdfViewData($rent->fresh()->invoice);
        $this->assertFalse((bool) $viewData['gstEnabled']);
        $this->assertNull($viewData['invoice']->buyer_gstin);

        $html = view('invoices.tax-invoice', $viewData)->render();
        $this->assertStringNotContainsString('24HHHHH0000H1Z5', $html);
        $this->assertStringNotContainsString('(B2C)', $html);
        $this->assertStringContainsString('0.00%', $html);
    }

    public function test_guest_second_generate_rejected(): void
    {
        $rent = $this->createGuestRent('Second Gen Guest', 10000, true);

        $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/v1/admin/transactions/{$rent->id}/invoice")
            ->assertStatus(201);

        $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/v1/admin/transactions/{$rent->id}/invoice")
            ->assertStatus(422)
            ->assertJsonValidationErrors(['invoice']);
    }

    public function test_business_deposit_and_pdf_allow_incomplete_desk_fill(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-09-15 10:00:00', 'Asia/Kolkata'));

        $business = User::factory()->create([
            'role' => 'member',
            'is_active' => true,
            'account_type' => 'business',
            'desk_count' => '2',
            'gstin' => '24AAAAA0000A1Z5',
            'billing_address' => 'Company billing addr',
        ]);
        TeamMember::create(['company_user_id' => $business->id, 'name' => 'Seat One', 'email' => 'seat1@gstbiz.test']);

        $deposit = $this->createDeposit($business, 10000, true);

        $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/v1/admin/transactions/{$deposit->id}/invoice")
            ->assertStatus(201)
            ->assertJsonPath('data.desk_count', 2)
            ->assertJsonPath('data.unit_rate', '5000.00');

        $service = app(\App\Services\GstInvoiceService::class);
        $viewData = $service->buildPdfViewData($deposit->fresh()->invoice);
        $this->assertSame(2, (int) $viewData['invoice']->desk_count);
        $this->assertSame('5000.00', (string) $viewData['invoice']->unit_rate);

        Carbon::setTestNow();
    }

    public function test_client_cannot_download_guest_invoice(): void
    {
        $rent = $this->createGuestRent('No Client Guest', 10000, true);

        $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/v1/admin/transactions/{$rent->id}/invoice")
            ->assertStatus(201);

        $this->actingAs($this->member, 'sanctum')
            ->getJson("/api/v1/user/transactions/{$rent->id}/invoice/download")
            ->assertStatus(403);
    }

    public function test_download_uses_live_amount_after_transaction_edit(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-09-15 10:00:00', 'Asia/Kolkata'));

        $rent = $this->createRent($this->member, 500, true);

        $gen = $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/v1/admin/transactions/{$rent->id}/invoice");

        $gen->assertStatus(201)
            ->assertJsonPath('data.invoice_number', 'DC/26-27/0001')
            ->assertJsonPath('data.taxable_amount', '500.00');

        $this->assertNotNull($gen->json('data.id'));

        $invoiceNumber = $gen->json('data.invoice_number');
        $invoiceId = $gen->json('data.id');

        $rent->update(['amount' => 600]);

        $service = app(\App\Services\GstInvoiceService::class);
        $viewData = $service->buildPdfViewData($rent->fresh()->invoice);
        $viewInvoice = $viewData['invoice'];

        $this->assertSame($invoiceNumber, $viewInvoice->invoice_number);
        $this->assertSame($invoiceId, $viewInvoice->id);
        $this->assertEquals(600.0, (float) $viewInvoice->taxable_amount);
        $this->assertEquals(54.0, (float) $viewInvoice->cgst_amount);
        $this->assertEquals(54.0, (float) $viewInvoice->sgst_amount);
        $this->assertEquals(708.0, (float) $viewInvoice->total_amount);

        $html = view('invoices.tax-invoice', $viewData)->render();
        $this->assertStringContainsString('600.00', $html);
        $this->assertStringContainsString('DC/26-27/0001', $html);
        $this->assertStringNotContainsString('500.00', $html);

        // DB row still holds generate-time cache; PDF does not trust it.
        $this->assertDatabaseHas('invoices', [
            'id' => $invoiceId,
            'invoice_number' => 'DC/26-27/0001',
            'taxable_amount' => 500.00,
        ]);

        $dl = $this->actingAs($this->admin, 'sanctum')
            ->get("/api/v1/admin/transactions/{$rent->id}/invoice/download");
        $dl->assertStatus(200);
        $this->assertStringContainsString('application/pdf', (string) $dl->headers->get('content-type'));
        $this->assertStringContainsString(
            'Buddy-Location-Cowork-Tax-Invoice-DC-26-27-0001.pdf',
            (string) $dl->headers->get('content-disposition')
        );

        Carbon::setTestNow();
    }

    public function test_download_uses_live_supplier_after_settings_change(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-09-15 10:00:00', 'Asia/Kolkata'));

        $rent = $this->createRent($this->member, 10000, true);

        $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/v1/admin/transactions/{$rent->id}/invoice")
            ->assertStatus(201)
            ->assertJsonPath('data.supplier_name', 'Buddy Location');

        AppSetting::setValue(AppSetting::KEY_GST_SUPPLIER_NAME, 'Buddy Location Live Pvt');

        $service = app(\App\Services\GstInvoiceService::class);
        $viewData = $service->buildPdfViewData($rent->fresh()->invoice);

        $this->assertSame('Buddy Location Live Pvt', $viewData['invoice']->supplier_name);
        $this->assertSame('DC/26-27/0001', $viewData['invoice']->invoice_number);

        $html = view('invoices.tax-invoice', $viewData)->render();
        $this->assertStringContainsString('Buddy Location Live Pvt', $html);

        Carbon::setTestNow();
    }

    public function test_download_uses_live_member_buyer_fields(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-09-15 10:00:00', 'Asia/Kolkata'));

        $rent = $this->createRent($this->member, 10000, true);

        $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/v1/admin/transactions/{$rent->id}/invoice")
            ->assertStatus(201)
            ->assertJsonPath('data.buyer_gstin', null);

        $this->member->update([
            'name' => 'Updated Member Name',
            'gstin' => '24FFFFF0000F1Z5',
            'billing_address' => 'New billing street',
        ]);

        $service = app(\App\Services\GstInvoiceService::class);
        $viewData = $service->buildPdfViewData($rent->fresh()->invoice);
        $viewInvoice = $viewData['invoice'];

        $this->assertSame('Updated Member Name', $viewInvoice->buyer_name);
        $this->assertSame('24FFFFF0000F1Z5', $viewInvoice->buyer_gstin);
        $this->assertSame('New billing street', $viewInvoice->buyer_address);
        $this->assertSame('DC/26-27/0001', $viewInvoice->invoice_number);

        $html = view('invoices.tax-invoice', $viewData)->render();
        $this->assertStringContainsString('Updated Member Name', $html);
        $this->assertStringContainsString('24FFFFF0000F1Z5', $html);

        Carbon::setTestNow();
    }

    public function test_download_uses_live_guest_buyer_fields(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-09-15 10:00:00', 'Asia/Kolkata'));

        $rent = $this->createGuestRent('Original Guest', 10000, true, null, 'Old guest address', 2);

        $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/v1/admin/transactions/{$rent->id}/invoice")
            ->assertStatus(201)
            ->assertJsonPath('data.buyer_name', 'Original Guest')
            ->assertJsonPath('data.buyer_gstin', null)
            ->assertJsonPath('data.buyer_address', 'Old guest address')
            ->assertJsonPath('data.desk_count', 2);

        $rent->update([
            'guest_name' => 'Live Guest Name',
            'guest_gstin' => '24GGGGG0000G1Z5',
            'guest_address' => "Live guest\nAddress line",
            'guest_desk_count' => 5,
        ]);

        $service = app(\App\Services\GstInvoiceService::class);
        $viewData = $service->buildPdfViewData($rent->fresh()->invoice);
        $viewInvoice = $viewData['invoice'];

        $this->assertSame('Live Guest Name', $viewInvoice->buyer_name);
        $this->assertSame('24GGGGG0000G1Z5', $viewInvoice->buyer_gstin);
        $this->assertSame("Live guest\nAddress line", $viewInvoice->buyer_address);
        $this->assertSame(5, (int) $viewInvoice->desk_count);
        $this->assertSame('2000.00', (string) $viewInvoice->unit_rate);
        $this->assertSame('DC/26-27/0001', $viewInvoice->invoice_number);

        $html = view('invoices.tax-invoice', $viewData)->render();
        $this->assertStringContainsString('Live Guest Name', $html);
        $this->assertStringContainsString('24GGGGG0000G1Z5', $html);
        $this->assertStringContainsString('Live guest', $html);
        $this->assertStringNotContainsString('(B2C)', $html);

        Carbon::setTestNow();
    }

    public function test_member_invoice_uses_billing_address(): void
    {
        $this->member->update(['billing_address' => '42 Test Street, Ahmedabad']);
        $rent = $this->createRent($this->member->fresh(), 10000, true);

        $res = $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/v1/admin/transactions/{$rent->id}/invoice");

        $res->assertStatus(201)
            ->assertJsonPath('data.buyer_address', '42 Test Street, Ahmedabad');
    }

    public function test_guest_invoice_address_and_desk_count_unit_rate(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-09-15 10:00:00', 'Asia/Kolkata'));

        $rent = $this->createGuestRent(
            'Desk Guest',
            10000,
            true,
            null,
            "Guest House\nBopal",
            4
        );

        $res = $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/v1/admin/transactions/{$rent->id}/invoice");

        $res->assertStatus(201)
            ->assertJsonPath('data.buyer_address', "Guest House\nBopal")
            ->assertJsonPath('data.desk_count', 4)
            ->assertJsonPath('data.unit_rate', '2500.00')
            ->assertJsonPath('data.taxable_amount', '10000.00');

        Carbon::setTestNow();
    }

    public function test_guest_invoice_defaults_null_address_and_one_desk(): void
    {
        $rent = $this->createGuestRent('Default Guest', 10000, true);

        $res = $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/v1/admin/transactions/{$rent->id}/invoice");

        $res->assertStatus(201)
            ->assertJsonPath('data.buyer_address', null)
            ->assertJsonPath('data.desk_count', 1)
            ->assertJsonPath('data.unit_rate', '10000.00');
    }

    public function test_invoice_date_uses_paid_at_ist_not_frozen_now(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-09-20 18:30:00', 'Asia/Kolkata'));

        $rent = $this->createGuestRent(
            guestName: 'Paid Date Guest',
            paidAt: '2026-09-05 08:00:00'
        );

        $res = $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/v1/admin/transactions/{$rent->id}/invoice");

        $res->assertStatus(201)
            ->assertJsonPath('data.invoice_date', '2026-09-05');

        $service = app(\App\Services\GstInvoiceService::class);
        $viewData = $service->buildPdfViewData($rent->fresh()->invoice);
        $html = view('invoices.tax-invoice', $viewData)->render();
        $this->assertStringContainsString('05 Sep 2026', $html);
        $this->assertStringNotContainsString('20 Sep 2026', $html);

        Carbon::setTestNow();
    }

    public function test_pdf_invoice_date_follows_live_paid_at_without_rewriting_db(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-09-20 18:30:00', 'Asia/Kolkata'));

        $rent = $this->createGuestRent(
            guestName: 'Live Paid At Guest',
            paidAt: '2026-09-23 10:00:00'
        );

        $res = $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/v1/admin/transactions/{$rent->id}/invoice");

        $res->assertStatus(201)
            ->assertJsonPath('data.invoice_date', '2026-09-23')
            ->assertJsonPath('data.invoice_number', 'DC/26-27/0001');

        $invoiceNumber = $res->json('data.invoice_number');
        $invoiceId = $res->json('data.id');

        $rent->update(['paid_at' => '2026-09-02 14:00:00']);

        $service = app(\App\Services\GstInvoiceService::class);
        $viewData = $service->buildPdfViewData($rent->fresh()->invoice);
        $viewInvoice = $viewData['invoice'];

        $this->assertSame($invoiceNumber, $viewInvoice->invoice_number);
        $this->assertSame('2026-09-02', $viewInvoice->invoice_date->format('Y-m-d'));

        $html = view('invoices.tax-invoice', $viewData)->render();
        $this->assertStringContainsString('02 Sep 2026', $html);
        $this->assertStringNotContainsString('23 Sep 2026', $html);

        // DB row keeps generate-time date and number; PDF does not rewrite them.
        $this->assertDatabaseHas('invoices', [
            'id' => $invoiceId,
            'invoice_number' => 'DC/26-27/0001',
            'invoice_date' => '2026-09-23',
        ]);

        Carbon::setTestNow();
    }

    public function test_invoice_date_falls_back_to_now_when_paid_at_null(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-09-18 11:00:00', 'Asia/Kolkata'));

        $rent = Transaction::create([
            'user_id' => null,
            'guest_name' => 'No Paid At Guest',
            'type' => Transaction::TYPE_RENT,
            'gst_enabled' => false,
            'amount' => 5000,
            'status' => Transaction::STATUS_PENDING,
            'paid_at' => null,
            'period_start' => '2026-09-01',
            'period_end' => '2026-09-30',
        ]);

        $res = $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/v1/admin/transactions/{$rent->id}/invoice");

        $res->assertStatus(201)
            ->assertJsonPath('data.invoice_date', '2026-09-18');

        Carbon::setTestNow();
    }

    public function test_line_table_omits_description_and_sac_columns(): void
    {
        $rent = $this->createGuestRent(
            guestName: 'Layout Guest',
            amount: 5000,
            guestDeskCount: 5
        );

        $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/v1/admin/transactions/{$rent->id}/invoice")
            ->assertStatus(201)
            ->assertJsonPath('data.desk_count', 5)
            ->assertJsonPath('data.unit_rate', '1000.00')
            ->assertJsonPath('data.taxable_amount', '5000.00')
            ->assertJsonPath('data.cgst_amount', '450.00')
            ->assertJsonPath('data.sgst_amount', '450.00')
            ->assertJsonPath('data.total_amount', '5900.00');

        $service = app(\App\Services\GstInvoiceService::class);
        $viewData = $service->buildPdfViewData($rent->fresh()->invoice);
        $html = view('invoices.tax-invoice', $viewData)->render();

        // Supply info box retains SAC, Desks, Description, Period, Tax — without the heading.
        $this->assertStringNotContainsString('Supply Details', $html);
        $this->assertStringContainsString('<strong>SAC:</strong>', $html);
        $this->assertStringContainsString('<strong>Desks:</strong>', $html);
        $this->assertStringContainsString('<strong>Description:</strong>', $html);
        $this->assertStringContainsString('Coworking space rent (5 desks)', $html);
        $this->assertStringContainsString('<strong>Period:</strong>', $html);
        $this->assertStringContainsString('<strong>Tax:</strong>', $html);

        // Bill To / supply boxes: heading row + equal-height box cells (DomPDF-safe).
        $this->assertStringContainsString('class="meta-headings"', $html);
        $this->assertStringContainsString('class="meta-boxes"', $html);
        $this->assertStringContainsString('section-title--spacer', $html);
        $this->assertMatchesRegularExpression(
            '/<tr class="meta-boxes">\s*<td class="box">.*?<\/td>\s*<td class="box">/s',
            $html
        );
        $this->assertMatchesRegularExpression(
            '/table\.meta tr\.meta-boxes td\.box\s*\{[^}]*border:\s*1px solid/s',
            $html
        );
        $this->assertMatchesRegularExpression(
            '/border-spacing:\s*12px\s+0/s',
            $html
        );

        // Line table no longer has Description/SAC headers or description body text.
        $this->assertDoesNotMatchRegularExpression(
            '/<table class="lines">.*?Description/s',
            $html
        );
        $this->assertDoesNotMatchRegularExpression(
            '/<table class="lines">.*?<th[^>]*>SAC<\/th>/s',
            $html
        );
        $this->assertStringNotContainsString('Coworking space rent —', $html);

        // Period appears only in the supply info box (strong label), not nested under a line description.
        $this->assertStringNotContainsString('class="muted">Period:', $html);

        // Line math: desks 5, rate 1000, taxable 5000, CGST/SGST 450, total 5900.
        $this->assertStringContainsString('1,000.00', $html);
        $this->assertStringContainsString('5,000.00', $html);
        $this->assertStringContainsString('450.00', $html);
        $this->assertStringContainsString('5,900.00', $html);
    }

    public function test_meta_boxes_align_with_long_bill_to_address(): void
    {
        $rent = $this->createGuestRent(
            guestName: 'Long Address Guest',
            amount: 5000,
            guestAddress: "Line 1\nLine 2\nLine 3\nLine 4\nLine 5",
            guestDeskCount: 1
        );

        $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/v1/admin/transactions/{$rent->id}/invoice")
            ->assertStatus(201);

        $service = app(\App\Services\GstInvoiceService::class);
        $html = view('invoices.tax-invoice', $service->buildPdfViewData($rent->fresh()->invoice))->render();

        $this->assertStringContainsString('Bill To', $html);
        $this->assertStringContainsString('Line 5', $html);
        $this->assertStringNotContainsString('Supply Details', $html);

        // Both party boxes share one meta-boxes row as bordered tds (equal height in DomPDF).
        $this->assertMatchesRegularExpression(
            '/<tr class="meta-boxes">\s*<td class="box">.*?Line 5.*?<\/td>\s*<td class="box">.*?<strong>SAC:<\/strong>.*?<\/td>\s*<\/tr>/s',
            $html
        );
        $this->assertSame(1, substr_count($html, 'class="meta-boxes"'));
        $this->assertSame(2, preg_match_all('/<td class="box">/', $html));
    }

    public function test_null_period_hides_period_line_on_pdf(): void
    {
        $rent = $this->createGuestRent(
            guestName: 'No Period Guest',
            periodStart: null,
            periodEnd: null
        );

        $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/v1/admin/transactions/{$rent->id}/invoice")
            ->assertStatus(201);

        $service = app(\App\Services\GstInvoiceService::class);
        $viewData = $service->buildPdfViewData($rent->fresh()->invoice);
        $html = view('invoices.tax-invoice', $viewData)->render();

        $this->assertStringNotContainsString('<strong>Period:</strong>', $html);
        $this->assertStringNotContainsString('Period:', $html);
    }

    public function test_signature_hidden_when_setting_off_even_if_asset_present(): void
    {
        $signaturePath = public_path('assets/images/invoice/authorised-signatory.png');
        $this->assertFileExists($signaturePath);

        AppSetting::setValue(AppSetting::KEY_GST_INVOICE_SHOW_SIGNATURE, '0');

        $service = app(\App\Services\GstInvoiceService::class);
        $this->assertFalse($service->showSignature());
        $this->assertNull($service->signaturePath());

        $rent = $this->createRent($this->member, 10000, true);

        $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/v1/admin/transactions/{$rent->id}/invoice")
            ->assertStatus(201);

        $invoice = $rent->fresh()->invoice;
        $this->assertNotNull($invoice);

        $html = view('invoices.tax-invoice', [
            'invoice' => $invoice,
            'transaction' => $rent,
            'amountInWords' => $service->amountInWords((float) $invoice->total_amount),
            'logoPath' => null,
            'signaturePath' => $service->signaturePath(),
            'showSignature' => $service->showSignature(),
        ])->render();

        $this->assertStringNotContainsString('authorised-signatory.png', $html);
        $this->assertStringNotContainsString('class="sign-img"', $html);
        $this->assertStringNotContainsString('Authorised Signatory', $html);

        $this->actingAs($this->admin, 'sanctum')
            ->get("/api/v1/admin/transactions/{$rent->id}/invoice/download")
            ->assertStatus(200);
    }

    public function test_signature_shown_when_setting_on_and_asset_present(): void
    {
        $signaturePath = public_path('assets/images/invoice/authorised-signatory.png');
        $this->assertFileExists($signaturePath);

        AppSetting::setValue(AppSetting::KEY_GST_INVOICE_SHOW_SIGNATURE, '0');
        $service = app(\App\Services\GstInvoiceService::class);
        $this->assertNull($service->signaturePath());

        AppSetting::setValue(AppSetting::KEY_GST_INVOICE_SHOW_SIGNATURE, '1');
        $this->assertTrue($service->showSignature());
        $this->assertNotNull($service->signaturePath());

        $rent = $this->createRent($this->member, 10000, true);

        $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/v1/admin/transactions/{$rent->id}/invoice")
            ->assertStatus(201);

        $invoice = $rent->fresh()->invoice;
        $html = view('invoices.tax-invoice', [
            'invoice' => $invoice,
            'transaction' => $rent,
            'amountInWords' => $service->amountInWords((float) $invoice->total_amount),
            'logoPath' => null,
            'signaturePath' => $service->signaturePath(),
        ])->render();

        $this->assertStringContainsString('authorised-signatory.png', $html);
        $this->assertStringContainsString('class="sign-img"', $html);
    }

    public function test_gst_settings_put_show_signature_persists_and_affects_pdf(): void
    {
        $signaturePath = public_path('assets/images/invoice/authorised-signatory.png');
        $this->assertFileExists($signaturePath);

        $rent = $this->createRent($this->member, 10000, true);

        $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/v1/admin/transactions/{$rent->id}/invoice")
            ->assertStatus(201);

        $invoice = $rent->fresh()->invoice;
        $service = app(\App\Services\GstInvoiceService::class);

        $this->actingAs($this->admin, 'sanctum')
            ->putJson('/api/v1/admin/gst-settings', [
                'supplier_name' => 'Buddy Location',
                'supplier_gstin' => '24AAAAA0000A1Z5',
                'supplier_address' => "Shapath-2, 506, Sarkhej - Gandhinagar Hwy, opp. Rajpath Club, near Gordhan Thal, Bodakdev, Ahmedabad, Gujarat 380015",
                'supplier_email' => 'buddy.coworking@gmail.com',
                'show_signature' => false,
            ])
            ->assertStatus(200)
            ->assertJsonPath('data.show_signature', false);

        $htmlOff = view('invoices.tax-invoice', $service->buildPdfViewData($invoice))->render();
        $this->assertStringNotContainsString('authorised-signatory.png', $htmlOff);
        $this->assertStringNotContainsString('class="sign-img"', $htmlOff);
        $this->assertStringNotContainsString('Authorised Signatory', $htmlOff);
        $this->assertStringNotContainsString('class="sign-label"', $htmlOff);
        $this->assertStringNotContainsString('class="sign-for"', $htmlOff);

        $this->actingAs($this->admin, 'sanctum')
            ->putJson('/api/v1/admin/gst-settings', [
                'supplier_name' => 'Buddy Location',
                'supplier_gstin' => '24AAAAA0000A1Z5',
                'supplier_address' => "Shapath-2, 506, Sarkhej - Gandhinagar Hwy, opp. Rajpath Club, near Gordhan Thal, Bodakdev, Ahmedabad, Gujarat 380015",
                'supplier_email' => 'buddy.coworking@gmail.com',
                'show_signature' => true,
            ])
            ->assertStatus(200)
            ->assertJsonPath('data.show_signature', true);

        $htmlOn = view('invoices.tax-invoice', $service->buildPdfViewData($invoice))->render();
        $this->assertStringContainsString('authorised-signatory.png', $htmlOn);
        $this->assertStringContainsString('class="sign-img"', $htmlOn);
        $this->assertStringContainsString('Authorised Signatory', $htmlOn);
    }

    public function test_gst_settings_rejects_invalid_show_signature(): void
    {
        $this->actingAs($this->admin, 'sanctum')
            ->putJson('/api/v1/admin/gst-settings', [
                'supplier_name' => 'Buddy Location',
                'supplier_gstin' => '24AAAAA0000A1Z5',
                'supplier_address' => "Shapath-2, 506, Sarkhej - Gandhinagar Hwy, opp. Rajpath Club, near Gordhan Thal, Bodakdev, Ahmedabad, Gujarat 380015",
                'supplier_email' => 'buddy.coworking@gmail.com',
                'show_signature' => 'maybe',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['show_signature']);
    }

    public function test_pdf_shows_live_transaction_status_near_invoice_meta(): void
    {
        $rent = Transaction::create([
            'user_id' => $this->member->id,
            'type' => Transaction::TYPE_RENT,
            'gst_enabled' => true,
            'amount' => 200,
            'status' => Transaction::STATUS_PENDING,
            'method' => null,
            'paid_at' => null,
            'period_start' => '2026-10-01',
            'period_end' => '2026-10-31',
        ]);

        $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/v1/admin/transactions/{$rent->id}/invoice")
            ->assertStatus(201);

        $service = app(\App\Services\GstInvoiceService::class);
        $invoice = $rent->fresh()->invoice;

        $viewData = $service->buildPdfViewData($invoice);
        $this->assertSame('Pending', $viewData['statusLabel']);
        $html = view('invoices.tax-invoice', $viewData)->render();
        $this->assertStringContainsString('<strong>Status:</strong> Pending', $html);
        $this->assertStringContainsString('<strong>Invoice No:</strong>', $html);
        $this->assertStringContainsString('<strong>Place of Supply:</strong>', $html);

        $rent->update([
            'status' => Transaction::STATUS_PAID,
            'paid_at' => '2026-10-29',
            'method' => 'UPI',
        ]);
        $paidView = $service->buildPdfViewData($invoice->fresh());
        $this->assertSame('Paid', $paidView['statusLabel']);
        $this->assertStringContainsString(
            '<strong>Status:</strong> Paid',
            view('invoices.tax-invoice', $paidView)->render()
        );

        $rent->update(['status' => Transaction::STATUS_REFUNDED]);
        $refundedView = $service->buildPdfViewData($invoice->fresh());
        $this->assertSame('Refunded', $refundedView['statusLabel']);
        $this->assertStringContainsString(
            '<strong>Status:</strong> Refunded',
            view('invoices.tax-invoice', $refundedView)->render()
        );

        $this->assertSame('Pending', $service->statusLabel(Transaction::STATUS_PENDING));
        $this->assertSame('Paid', $service->statusLabel(Transaction::STATUS_PAID));
        $this->assertSame('Refunded', $service->statusLabel(Transaction::STATUS_REFUNDED));
    }
}
