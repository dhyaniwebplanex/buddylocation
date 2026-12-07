<?php

namespace Tests\Feature;

use App\Mail\MonthlyRentCronMail;
use App\Models\Transaction;
use App\Models\User;
use App\Services\MemberRentBillingService;
use App\Support\MemberMembershipFields;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class MemberRentBillingTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private MemberRentBillingService $billing;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $this->billing = app(MemberRentBillingService::class);
        Carbon::setTestNow(Carbon::parse('2026-10-29 10:00:00', MemberMembershipFields::TIMEZONE));
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function makeMember(array $attrs = []): User
    {
        return User::factory()->create(array_merge([
            'role' => 'member',
            'is_active' => true,
            'account_type' => 'individual',
            'joining_date' => '2026-11-05',
            'last_date' => '2026-12-31',
            'rent_amount' => 1000,
            'auto_rent_gst' => false,
            'created_at' => Carbon::parse('2026-10-29', MemberMembershipFields::TIMEZONE),
        ], $attrs));
    }

    public function test_create_member_defaults_joining_date_and_accepts_membership_fields(): void
    {
        $response = $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/v1/admin/users', [
                'name' => 'Rent Member',
                'email' => 'rent.member@example.com',
                'role' => 'member',
                'last_date' => '2026-12-31',
                'rent_amount' => 1000,
                'auto_rent_gst' => true,
                'is_active' => true,
            ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.rent_amount', '1000.00')
            ->assertJsonPath('data.auto_rent_gst', true)
            ->assertJsonPath('data.joining_date', '2026-10-29');
    }

    public function test_joining_date_before_created_is_rejected(): void
    {
        $member = $this->makeMember(['joining_date' => '2026-10-29']);

        $response = $this->actingAs($this->admin, 'sanctum')
            ->putJson('/api/v1/admin/users/'.$member->id, [
                'joining_date' => '2026-10-20',
            ]);

        $response->assertStatus(422)->assertJsonValidationErrors(['joining_date']);
    }

    public function test_last_date_before_joining_is_rejected(): void
    {
        $member = $this->makeMember();

        $response = $this->actingAs($this->admin, 'sanctum')
            ->putJson('/api/v1/admin/users/'.$member->id, [
                'joining_date' => '2026-11-10',
                'last_date' => '2026-11-05',
            ]);

        $response->assertStatus(422)->assertJsonValidationErrors(['last_date']);
    }

    public function test_last_date_in_the_past_is_rejected_on_update(): void
    {
        $member = $this->makeMember(['last_date' => null]);

        $response = $this->actingAs($this->admin, 'sanctum')
            ->putJson('/api/v1/admin/users/'.$member->id, [
                'last_date' => '2026-10-01',
            ]);

        $response->assertStatus(422)->assertJsonValidationErrors(['last_date']);
    }

    public function test_case_a_november_pro_rata_and_december_full(): void
    {
        $member = $this->makeMember([
            'joining_date' => '2026-11-05',
            'last_date' => '2026-12-31',
            'rent_amount' => 1000,
        ]);

        $nov = Carbon::parse('2026-11-01', MemberMembershipFields::TIMEZONE);
        $dec = Carbon::parse('2026-12-01', MemberMembershipFields::TIMEZONE);

        $novOverlap = $this->billing->billableOverlap($nov, $member);
        $this->assertNotNull($novOverlap);
        $this->assertSame('2026-11-05', $novOverlap['start']);
        $this->assertSame('2026-11-30', $novOverlap['end']);
        $this->assertSame(26, $novOverlap['days']);
        $this->assertSame(30, $novOverlap['month_days']);
        $this->assertSame('866.67', $novOverlap['amount']);

        $decOverlap = $this->billing->billableOverlap($dec, $member);
        $this->assertNotNull($decOverlap);
        $this->assertSame('2026-12-01', $decOverlap['start']);
        $this->assertSame('2026-12-31', $decOverlap['end']);
        $this->assertSame(31, $decOverlap['days']);
        $this->assertSame('1000.00', $decOverlap['amount']);
    }

    public function test_case_b_dec_jan_feb_partial_full_partial(): void
    {
        $member = $this->makeMember([
            'joining_date' => '2026-12-05',
            'last_date' => '2027-02-05',
            'rent_amount' => 1000,
        ]);

        $dec = $this->billing->billableOverlap(Carbon::parse('2026-12-01', MemberMembershipFields::TIMEZONE), $member);
        $jan = $this->billing->billableOverlap(Carbon::parse('2027-01-01', MemberMembershipFields::TIMEZONE), $member);
        $feb = $this->billing->billableOverlap(Carbon::parse('2027-02-01', MemberMembershipFields::TIMEZONE), $member);

        $this->assertSame(27, $dec['days']);
        $this->assertSame('870.97', $dec['amount']);
        $this->assertSame('1000.00', $jan['amount']);
        $this->assertSame(5, $feb['days']);
        $this->assertSame(28, $feb['month_days']);
        $this->assertSame('178.57', $feb['amount']);
    }

    public function test_case_c_short_december_stay(): void
    {
        $member = $this->makeMember([
            'joining_date' => '2026-12-07',
            'last_date' => '2026-12-11',
            'rent_amount' => 1000,
        ]);

        $overlap = $this->billing->billableOverlap(
            Carbon::parse('2026-12-01', MemberMembershipFields::TIMEZONE),
            $member
        );

        $this->assertSame('2026-12-07', $overlap['start']);
        $this->assertSame('2026-12-11', $overlap['end']);
        $this->assertSame(5, $overlap['days']);
        $this->assertSame('161.29', $overlap['amount']);
    }

    public function test_no_overlap_after_last_date_skips_month(): void
    {
        $member = $this->makeMember([
            'joining_date' => '2026-11-01',
            'last_date' => '2026-12-31',
            'rent_amount' => 1000,
        ]);

        $jan = $this->billing->billableOverlap(
            Carbon::parse('2027-01-01', MemberMembershipFields::TIMEZONE),
            $member
        );

        $this->assertNull($jan);
    }

    public function test_generate_creates_pending_rent_with_gst_flag(): void
    {
        $member = $this->makeMember([
            'joining_date' => '2026-12-07',
            'last_date' => '2026-12-11',
            'rent_amount' => 1000,
            'auto_rent_gst' => true,
        ]);

        $tx = $this->billing->createMonthlyRent(
            $member,
            Carbon::parse('2026-12-01', MemberMembershipFields::TIMEZONE)
        );

        $this->assertNotNull($tx);
        $this->assertSame(Transaction::TYPE_RENT, $tx->type);
        $this->assertSame(Transaction::STATUS_PENDING, $tx->status);
        $this->assertTrue($tx->gst_enabled);
        $this->assertSame('161.29', (string) $tx->amount);
        $this->assertSame('2026-12-07', $tx->period_start->toDateString());
        $this->assertSame('2026-12-11', $tx->period_end->toDateString());
    }

    public function test_duplicate_month_is_skipped(): void
    {
        $member = $this->makeMember([
            'joining_date' => '2026-12-01',
            'last_date' => '2026-12-31',
            'rent_amount' => 1000,
        ]);

        $month = Carbon::parse('2026-12-01', MemberMembershipFields::TIMEZONE);
        $first = $this->billing->createMonthlyRent($member, $month);
        $second = $this->billing->createMonthlyRent($member, $month);

        $this->assertNotNull($first);
        $this->assertNull($second);
        $this->assertTrue($this->billing->alreadyBilled($member, $month));
    }

    public function test_inactive_and_no_rent_are_skipped_in_report(): void
    {
        $this->makeMember([
            'email' => 'inactive@example.com',
            'is_active' => false,
            'joining_date' => '2026-12-01',
            'last_date' => '2026-12-31',
            'rent_amount' => 1000,
        ]);
        $this->makeMember([
            'email' => 'norent@example.com',
            'joining_date' => '2026-12-01',
            'last_date' => '2026-12-31',
            'rent_amount' => null,
        ]);

        $report = $this->billing->generateForMonth(
            Carbon::parse('2026-12-01', MemberMembershipFields::TIMEZONE)
        );

        $this->assertCount(0, $report['created']);
        $reasons = collect($report['skipped_other'])->pluck('reason')->all();
        $this->assertContains('inactive', $reasons);
        $this->assertContains('no_rent', $reasons);
    }

    public function test_deactivate_expired_sets_inactive(): void
    {
        $member = $this->makeMember([
            'joining_date' => '2026-09-01',
            'last_date' => '2026-10-15',
            'is_active' => true,
        ]);

        $deactivated = $this->billing->deactivateExpired();

        $this->assertCount(1, $deactivated);
        $this->assertFalse($member->fresh()->is_active);
    }

    public function test_artisan_generate_monthly_rent_sends_summary_mail(): void
    {
        Mail::fake();
        config([
            'mail.default' => 'array',
            'mail.mailers.smtp.username' => 'admin@buddylocation.com',
        ]);

        $this->makeMember([
            'joining_date' => '2026-12-07',
            'last_date' => '2026-12-11',
            'rent_amount' => 1000,
        ]);

        $exit = Artisan::call('members:generate-monthly-rent', ['--month' => '2026-12']);

        $this->assertSame(0, $exit);
        $this->assertDatabaseCount('transactions', 1);
        Mail::assertSent(MonthlyRentCronMail::class, function (MonthlyRentCronMail $mail) {
            $this->assertSame('Monthly rent cron (Dec 2026)', $mail->envelope()->subject);
            $html = $mail->content()->htmlString ?? '';
            $this->assertStringContainsString('Monthly rent cron (Dec 2026)', $html);
            $this->assertStringNotContainsString('Created: <strong>', $html);
            $this->assertStringContainsString('Created <span', $html);
            $this->assertStringContainsString('Skipped (already billed)', $html);
            $this->assertStringContainsString('Skipped (Empty rent amount)', $html);
            $this->assertStringNotContainsString('Skipped — already billed', $html);
            $this->assertStringNotContainsString('Skipped — other', $html);

            return true;
        });
    }

    public function test_monthly_rent_cron_mail_sections_include_counts_and_reasons(): void
    {
        $mail = new MonthlyRentCronMail('Nov 2026', [
            'created' => [[
                'name' => 'Richa Pujara',
                'amount' => '8500.00',
                'period_start' => '2026-11-01',
                'period_end' => '2026-11-30',
            ]],
            'skipped_duplicate' => [[
                'name' => 'SHARP SHEETS SOLUTIONS (Deeksha Priyani)',
                'amount' => '1600.00',
                'period_start' => '2026-11-16',
                'period_end' => '2026-11-30',
                'reason' => 'already_billed',
            ]],
            'skipped_other' => [
                ['name' => 'Rain Test', 'reason' => 'no_rent'],
                ['name' => 'Inactive Member', 'reason' => 'inactive'],
            ],
            'deactivated' => [],
        ]);

        $this->assertSame('Monthly rent cron (Nov 2026)', $mail->envelope()->subject);
        $html = $mail->content()->htmlString ?? '';

        $this->assertStringContainsString('Monthly rent cron (Nov 2026)', $html);
        $this->assertStringNotContainsString('Skipped (already billed): <strong>', $html);
        $this->assertStringContainsString('Created <span style="color:#737680; font-weight:600;">(1)</span>', $html);
        $this->assertStringContainsString('Skipped (already billed) <span style="color:#737680; font-weight:600;">(1)</span>', $html);
        $this->assertStringContainsString('Skipped (Empty rent amount) <span style="color:#737680; font-weight:600;">(1)</span>', $html);
        $this->assertStringContainsString('Skipped (other) <span style="color:#737680; font-weight:600;">(1)</span>', $html);
        $this->assertStringContainsString('Deactivated (last date passed) <span style="color:#737680; font-weight:600;">(0)</span>', $html);
        $this->assertStringContainsString('Already billed', $html);
        $this->assertStringContainsString('Rain Test', $html);
        $this->assertStringNotContainsString('>no_rent<', $html);
        $this->assertStringContainsString('Member inactive', $html);
        $this->assertStringContainsString('Richa Pujara', $html);
    }

    public function test_artisan_deactivate_expired_command(): void
    {
        $this->makeMember([
            'joining_date' => '2026-09-01',
            'last_date' => '2026-10-01',
            'is_active' => true,
        ]);

        $exit = Artisan::call('members:deactivate-expired');

        $this->assertSame(0, $exit);
        $this->assertDatabaseHas('users', [
            'last_date' => '2026-10-01',
            'is_active' => false,
        ]);
    }

    public function test_edit_rent_does_not_change_existing_transaction(): void
    {
        $member = $this->makeMember([
            'joining_date' => '2026-12-01',
            'last_date' => '2026-12-31',
            'rent_amount' => 1000,
        ]);

        $month = Carbon::parse('2026-12-01', MemberMembershipFields::TIMEZONE);
        $tx = $this->billing->createMonthlyRent($member, $month);
        $this->assertNotNull($tx);
        $this->assertSame('1000.00', (string) $tx->amount);

        $this->actingAs($this->admin, 'sanctum')
            ->putJson('/api/v1/admin/users/'.$member->id, [
                'rent_amount' => 1500,
            ])
            ->assertOk();

        $this->assertSame('1000.00', (string) $tx->fresh()->amount);
        $this->assertSame('1500.00', (string) $member->fresh()->rent_amount);
    }
}
