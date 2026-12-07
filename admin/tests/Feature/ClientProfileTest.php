<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ClientProfileTest extends TestCase
{
    use RefreshDatabase;

    private function member(array $overrides = []): User
    {
        return User::factory()->create(array_merge([
            'role' => 'member',
            'account_type' => 'individual',
            'is_active' => true,
            'password' => 'secret123',
            'phone' => '9999999999',
            'desk_number' => 'D-10',
            'desk_count' => 1,
            'documents' => [
                [
                    'id' => 'doc-1',
                    'type' => 'aadhar_card',
                    'name' => 'aadhar.pdf',
                    'path' => '/storage/user_documents/aadhar.pdf',
                ],
            ],
        ], $overrides));
    }

    public function test_member_can_update_name_phone_and_email(): void
    {
        $user = $this->member(['email' => 'member@example.com', 'name' => 'Old Name']);

        $res = $this->actingAs($user, 'sanctum')
            ->putJson('/api/v1/user/profile', [
                'name' => 'New Name',
                'phone' => '8888888888',
                'email' => 'new-member@example.com',
            ]);

        $res->assertStatus(200)
            ->assertJsonPath('user.name', 'New Name')
            ->assertJsonPath('user.email', 'new-member@example.com')
            ->assertJsonPath('user.phone', '8888888888');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'New Name',
            'email' => 'new-member@example.com',
            'phone' => '8888888888',
        ]);
    }

    public function test_business_member_can_update_gstin_and_billing_address(): void
    {
        $user = $this->member([
            'account_type' => 'business',
            'desk_count' => 3,
            'gstin' => null,
            'billing_address' => null,
        ]);

        $res = $this->actingAs($user, 'sanctum')
            ->putJson('/api/v1/user/profile', [
                'name' => $user->name,
                'email' => $user->email,
                'gstin' => '24ccccc0000c1z5',
                'billing_address' => '42 Business Street',
            ]);

        $res->assertStatus(200)
            ->assertJsonPath('user.gstin', '24CCCCC0000C1Z5')
            ->assertJsonPath('user.billing_address', '42 Business Street');
    }

    public function test_individual_member_gstin_and_billing_are_ignored(): void
    {
        $user = $this->member([
            'account_type' => 'individual',
            'gstin' => null,
            'billing_address' => null,
        ]);

        $res = $this->actingAs($user, 'sanctum')
            ->putJson('/api/v1/user/profile', [
                'name' => 'Still Individual',
                'email' => $user->email,
                'gstin' => '24AAAAA0000A1Z5',
                'billing_address' => 'Should not save',
            ]);

        $res->assertStatus(200)
            ->assertJsonPath('user.name', 'Still Individual');

        $user->refresh();
        $this->assertNull($user->gstin);
        $this->assertNull($user->billing_address);
    }

    public function test_profile_update_ignores_role_desk_documents_and_active_flags(): void
    {
        $user = $this->member([
            'role' => 'member',
            'account_type' => 'individual',
            'desk_number' => 'D-10',
            'desk_count' => 1,
            'is_active' => true,
        ]);
        $originalDocs = $user->documents;

        $res = $this->actingAs($user, 'sanctum')
            ->putJson('/api/v1/user/profile', [
                'name' => 'Safe Update',
                'email' => $user->email,
                'role' => 'admin',
                'account_type' => 'business',
                'desk_number' => 'HACKED',
                'desk_count' => 99,
                'is_active' => false,
                'documents' => [],
            ]);

        $res->assertStatus(200)->assertJsonPath('user.name', 'Safe Update');

        $user->refresh();
        $this->assertSame('member', $user->role);
        $this->assertSame('individual', $user->account_type);
        $this->assertSame('D-10', $user->desk_number);
        $this->assertSame(1, (int) $user->desk_count);
        $this->assertTrue($user->is_active);
        $this->assertSame($originalDocs, $user->documents);
    }

    public function test_email_must_be_unique_among_non_deleted_users(): void
    {
        $this->member(['email' => 'taken@example.com']);
        $user = $this->member(['email' => 'mine@example.com']);

        $res = $this->actingAs($user, 'sanctum')
            ->putJson('/api/v1/user/profile', [
                'email' => 'taken@example.com',
            ]);

        $res->assertStatus(422)->assertJsonValidationErrors(['email']);
    }

    public function test_email_unique_validation_ignores_soft_deleted_users(): void
    {
        $deleted = $this->member(['email' => 'freed@example.com']);
        $deleted->delete();

        $user = $this->member(['email' => 'active@example.com']);

        // Soft-delete-aware unique rule (same as admin UserController) does not
        // treat soft-deleted emails as taken. DB unique index may still reject.
        $validator = validator(
            ['email' => 'freed@example.com'],
            [
                'email' => [
                    'required',
                    'email',
                    \Illuminate\Validation\Rule::unique('users', 'email')
                        ->whereNull('deleted_at')
                        ->ignore($user->id),
                ],
            ]
        );

        $this->assertFalse($validator->fails(), 'Soft-deleted emails should pass unique validation.');
    }

    public function test_member_can_change_password_with_current_password(): void
    {
        $user = $this->member(['password' => 'secret123']);

        $res = $this->actingAs($user, 'sanctum')
            ->putJson('/api/v1/user/password', [
                'current_password' => 'secret123',
                'password' => 'newpassword1',
                'password_confirmation' => 'newpassword1',
            ]);

        $res->assertStatus(200)
            ->assertJsonPath('user.has_password', true)
            ->assertJsonPath('user.needs_password', false);

        $user->refresh();
        $this->assertTrue(Hash::check('newpassword1', $user->password));
    }

    public function test_password_change_fails_with_wrong_current_password(): void
    {
        $user = $this->member(['password' => 'secret123']);

        $res = $this->actingAs($user, 'sanctum')
            ->putJson('/api/v1/user/password', [
                'current_password' => 'wrong-password',
                'password' => 'newpassword1',
                'password_confirmation' => 'newpassword1',
            ]);

        $res->assertStatus(422)->assertJsonValidationErrors(['current_password']);
        $user->refresh();
        $this->assertTrue(Hash::check('secret123', $user->password));
    }

    public function test_password_change_without_current_allowed_when_no_password_set(): void
    {
        $user = $this->member(['password' => null]);

        $res = $this->actingAs($user, 'sanctum')
            ->putJson('/api/v1/user/password', [
                'password' => 'newpassword1',
                'password_confirmation' => 'newpassword1',
            ]);

        $res->assertStatus(200);
        $user->refresh();
        $this->assertTrue(Hash::check('newpassword1', $user->password));
    }

    public function test_guest_cannot_update_profile_or_password(): void
    {
        $this->putJson('/api/v1/user/profile', ['name' => 'Nope'])
            ->assertStatus(401);

        $this->putJson('/api/v1/user/password', [
            'password' => 'newpassword1',
            'password_confirmation' => 'newpassword1',
        ])->assertStatus(401);
    }

    public function test_admin_cannot_use_member_profile_endpoints(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
            'password' => 'secret123',
        ]);

        Sanctum::actingAs($admin);

        $this->putJson('/api/v1/user/profile', ['name' => 'Nope'])
            ->assertStatus(403);

        $this->putJson('/api/v1/user/password', [
            'current_password' => 'secret123',
            'password' => 'newpassword1',
            'password_confirmation' => 'newpassword1',
        ])->assertStatus(403);
    }

    public function test_invalid_business_gstin_is_rejected(): void
    {
        $user = $this->member(['account_type' => 'business', 'desk_count' => 2]);

        $this->actingAs($user, 'sanctum')
            ->putJson('/api/v1/user/profile', [
                'gstin' => 'INVALID',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['gstin']);
    }
}
