<?php

namespace Tests\Feature;

use App\Models\ContactForm;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class MemberAuthTest extends TestCase
{
    use RefreshDatabase;

    private function seedPasswordResetToken(string $email, string $plainToken, $createdAt = null): void
    {
        DB::table('password_reset_tokens')->upsert(
            [
                'email' => $email,
                'token' => Hash::make($plainToken),
                'created_at' => $createdAt ?? now(),
            ],
            ['email'],
            ['token', 'created_at']
        );
    }

    public function test_member_can_register_with_valid_data(): void
    {
        $response = $this->postJson('/api/v1/auth/register', [
            'name' => 'Test Member',
            'email' => 'member@test.com',
            'phone' => '+919876543210',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure(['token', 'token_type', 'user' => ['id', 'name', 'email', 'role']])
            ->assertJsonPath('user.role', 'member');

        $this->assertDatabaseHas('users', ['email' => 'member@test.com', 'role' => 'member']);
    }

    public function test_registration_requires_password_confirmation(): void
    {
        $response = $this->postJson('/api/v1/auth/register', [
            'name' => 'Test Member',
            'email' => 'member@test.com',
            'phone' => '+919876543210',
            'password' => 'password123',
            'password_confirmation' => 'wrongpassword',
        ]);

        $response->assertStatus(422)->assertJsonValidationErrors('password');
    }

    public function test_registration_prevents_role_escalation(): void
    {
        $response = $this->postJson('/api/v1/auth/register', [
            'name' => 'Hacker',
            'email' => 'hacker@test.com',
            'phone' => '+919876543210',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'superadmin',
        ]);

        $response->assertStatus(201)->assertJsonPath('user.role', 'member');
        $this->assertDatabaseHas('users', ['email' => 'hacker@test.com', 'role' => 'member']);
    }

    public function test_registration_rejects_duplicate_email(): void
    {
        User::factory()->create(['email' => 'existing@test.com']);

        $response = $this->postJson('/api/v1/auth/register', [
            'name' => 'Dup User',
            'email' => 'existing@test.com',
            'phone' => '+919876543210',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertStatus(422)->assertJsonValidationErrors('email');
    }

    public function test_member_can_login(): void
    {
        User::factory()->create([
            'email' => 'member@test.com',
            'password' => 'password123',
            'role' => 'member',
            'is_active' => true,
        ]);

        $response = $this->postJson('/api/v1/auth/login', [
            'email' => 'member@test.com',
            'password' => 'password123',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure(['token', 'user'])
            ->assertJsonPath('user.role', 'member');
    }

    public function test_member_can_access_own_enquiries(): void
    {
        $member = User::factory()->create(['role' => 'member', 'is_active' => true]);

        ContactForm::create([
            'user_id' => $member->id, 'full_name' => $member->name,
            'email' => $member->email, 'phone' => '+919876543210',
            'team_size' => '2-5', 'status' => 'New',
        ]);

        $response = $this->actingAs($member, 'sanctum')
            ->getJson('/api/v1/user/enquiries');

        $response->assertStatus(200)->assertJsonPath('total', 1);
    }

    public function test_member_cannot_see_other_members_enquiries(): void
    {
        $memberA = User::factory()->create(['role' => 'member', 'is_active' => true]);
        $memberB = User::factory()->create(['role' => 'member', 'is_active' => true]);

        ContactForm::create([
            'user_id' => $memberA->id, 'full_name' => $memberA->name,
            'email' => $memberA->email, 'phone' => '+919876543210',
            'team_size' => '2-5', 'status' => 'New',
        ]);

        $response = $this->actingAs($memberB, 'sanctum')
            ->getJson('/api/v1/user/enquiries');

        $response->assertStatus(200)->assertJsonPath('total', 0);
    }

    public function test_member_can_create_enquiry(): void
    {
        $member = User::factory()->create(['role' => 'member', 'is_active' => true]);

        $response = $this->actingAs($member, 'sanctum')
            ->postJson('/api/v1/user/enquiries', [
                'phone' => '+919876543210',
                'team_size' => '6-10',
                'industry' => 'Technology',
                'description' => 'Need 6 desks for dev team',
            ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.user_id', $member->id)
            ->assertJsonPath('data.team_size', '6-10');

        $this->assertDatabaseHas('contact_form', ['user_id' => $member->id, 'team_size' => '6-10']);
    }

    public function test_admin_cannot_access_member_routes(): void
    {
        $admin = User::factory()->create(['role' => 'superadmin', 'is_active' => true]);

        $response = $this->actingAs($admin, 'sanctum')
            ->getJson('/api/v1/user/enquiries');

        $response->assertStatus(403);
    }

    public function test_validate_set_password_returns_valid_for_fresh_token(): void
    {
        $user = User::factory()->create(['email' => 'fresh@test.com', 'role' => 'member']);
        $plain = 'valid-token-plain-string';
        $this->seedPasswordResetToken($user->email, $plain);

        $response = $this->getJson('/api/v1/auth/validate-set-password?' . http_build_query([
            'email' => $user->email,
            'token' => $plain,
        ]));

        $response->assertStatus(200)->assertJson(['valid' => true]);
    }

    public function test_validate_set_password_returns_invalid_when_token_missing(): void
    {
        $response = $this->getJson('/api/v1/auth/validate-set-password?' . http_build_query([
            'email' => 'missing@test.com',
            'token' => 'no-such-token',
        ]));

        $response->assertStatus(200)->assertJson([
            'valid' => false,
            'reason' => 'invalid',
        ]);
    }

    public function test_validate_set_password_returns_invalid_for_wrong_token(): void
    {
        $user = User::factory()->create(['email' => 'wrongtok@test.com', 'role' => 'member']);
        $this->seedPasswordResetToken($user->email, 'correct-token');

        $response = $this->getJson('/api/v1/auth/validate-set-password?' . http_build_query([
            'email' => $user->email,
            'token' => 'incorrect-token',
        ]));

        $response->assertStatus(200)->assertJson([
            'valid' => false,
            'reason' => 'invalid',
        ]);
    }

    public function test_validate_set_password_returns_expired_and_deletes_token(): void
    {
        $user = User::factory()->create(['email' => 'expired@test.com', 'role' => 'member']);
        $plain = 'expired-token';
        $expireMinutes = (int) config('auth.passwords.users.expire');
        $this->seedPasswordResetToken(
            $user->email,
            $plain,
            now()->subMinutes($expireMinutes + 5)
        );

        $response = $this->getJson('/api/v1/auth/validate-set-password?' . http_build_query([
            'email' => $user->email,
            'token' => $plain,
        ]));

        $response->assertStatus(200)->assertJson([
            'valid' => false,
            'reason' => 'expired',
        ]);
        $this->assertDatabaseMissing('password_reset_tokens', ['email' => $user->email]);
    }

    public function test_set_password_rejects_expired_token_using_config_expiry(): void
    {
        $user = User::factory()->create([
            'email' => 'setpw-expired@test.com',
            'role' => 'member',
            'password' => null,
        ]);
        $plain = 'set-expired-token';
        $expireMinutes = (int) config('auth.passwords.users.expire');
        $this->seedPasswordResetToken(
            $user->email,
            $plain,
            now()->subMinutes($expireMinutes + 5)
        );

        $response = $this->postJson('/api/v1/auth/set-password', [
            'email' => $user->email,
            'token' => $plain,
            'password' => 'newpassword1',
            'password_confirmation' => 'newpassword1',
        ]);

        $response->assertStatus(422)
            ->assertJsonFragment(['message' => 'This link has expired (1 hour). Please request a new one.']);
        $this->assertDatabaseMissing('password_reset_tokens', ['email' => $user->email]);
    }

    public function test_set_password_succeeds_with_valid_token(): void
    {
        $user = User::factory()->create([
            'email' => 'setpw-ok@test.com',
            'role' => 'member',
            'password' => null,
        ]);
        $plain = 'set-valid-token';
        $this->seedPasswordResetToken($user->email, $plain);

        $response = $this->postJson('/api/v1/auth/set-password', [
            'email' => $user->email,
            'token' => $plain,
            'password' => 'newpassword1',
            'password_confirmation' => 'newpassword1',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure(['token', 'token_type', 'user' => ['id', 'email', 'role']]);
        $this->assertDatabaseMissing('password_reset_tokens', ['email' => $user->email]);
    }

    public function test_set_password_fails_after_token_already_used(): void
    {
        $user = User::factory()->create([
            'email' => 'setpw-reuse@test.com',
            'role' => 'member',
            'password' => null,
        ]);
        $plain = 'one-time-token';
        $this->seedPasswordResetToken($user->email, $plain);

        $first = $this->postJson('/api/v1/auth/set-password', [
            'email' => $user->email,
            'token' => $plain,
            'password' => 'newpassword1',
            'password_confirmation' => 'newpassword1',
        ]);
        $first->assertStatus(200);

        $second = $this->postJson('/api/v1/auth/set-password', [
            'email' => $user->email,
            'token' => $plain,
            'password' => 'anotherpassword1',
            'password_confirmation' => 'anotherpassword1',
        ]);
        $second->assertStatus(422)
            ->assertJsonFragment(['message' => 'Invalid or expired reset link.']);
    }

    public function test_set_password_validation_errors_for_short_mismatch_and_missing_fields(): void
    {
        $user = User::factory()->create([
            'email' => 'setpw-val@test.com',
            'role' => 'member',
            'password' => null,
        ]);
        $plain = 'validation-token';
        $this->seedPasswordResetToken($user->email, $plain);

        $short = $this->postJson('/api/v1/auth/set-password', [
            'email' => $user->email,
            'token' => $plain,
            'password' => 'short',
            'password_confirmation' => 'short',
        ]);
        $short->assertStatus(422)->assertJsonValidationErrors('password');

        $mismatch = $this->postJson('/api/v1/auth/set-password', [
            'email' => $user->email,
            'token' => $plain,
            'password' => 'newpassword1',
            'password_confirmation' => 'differentpassword',
        ]);
        $mismatch->assertStatus(422)->assertJsonValidationErrors('password');

        $missing = $this->postJson('/api/v1/auth/set-password', []);
        $missing->assertStatus(422)
            ->assertJsonValidationErrors(['email', 'token', 'password']);
    }

    public function test_request_password_reset_always_returns_generic_success_message(): void
    {
        $known = User::factory()->create([
            'email' => 'known-reset@test.com',
            'role' => 'member',
            'is_active' => true,
        ]);

        $knownResponse = $this->postJson('/api/v1/auth/request-password-reset', [
            'email' => $known->email,
        ]);
        $knownResponse->assertStatus(200)
            ->assertJson(['message' => 'If an account exists, a reset link has been sent.']);

        $unknownResponse = $this->postJson('/api/v1/auth/request-password-reset', [
            'email' => 'nobody@example.com',
        ]);
        $unknownResponse->assertStatus(200)
            ->assertJson(['message' => 'If an account exists, a reset link has been sent.']);
    }

    public function test_password_reset_expiry_uses_config_sixty_minutes_not_forty_eight_hours(): void
    {
        $this->assertSame(60, (int) config('auth.passwords.users.expire'));

        $user = User::factory()->create([
            'email' => 'sixty-min@test.com',
            'role' => 'member',
            'password' => null,
        ]);
        $plain = 'sixty-min-token';

        // Still valid after 59 minutes (would be invalid if expiry were much shorter).
        $this->seedPasswordResetToken($user->email, $plain, now()->subMinutes(59));
        $stillValid = $this->getJson('/api/v1/auth/validate-set-password?' . http_build_query([
            'email' => $user->email,
            'token' => $plain,
        ]));
        $stillValid->assertStatus(200)->assertJson(['valid' => true]);

        // Expired well before 48 hours — proves expiry is config minutes (60), not 48h.
        $this->seedPasswordResetToken($user->email, $plain, now()->subMinutes(61));
        $expired = $this->getJson('/api/v1/auth/validate-set-password?' . http_build_query([
            'email' => $user->email,
            'token' => $plain,
        ]));
        $expired->assertStatus(200)->assertJson([
            'valid' => false,
            'reason' => 'expired',
        ]);
    }
}
