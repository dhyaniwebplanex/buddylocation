<?php

namespace Tests\Feature;

use App\Models\AppSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Tests\TestCase;

class RecaptchaSettingsTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        config([
            'services.recaptcha.site_key' => 'env-site-key',
            'services.recaptcha.secret_key' => 'env-secret-key',
            'services.recaptcha.min_score' => 0.5,
            'services.recaptcha.bypass' => false,
        ]);
    }

    public function test_admin_get_masks_secret_and_never_returns_raw(): void
    {
        AppSetting::setValue(AppSetting::KEY_RECAPTCHA_SITE_KEY, 'db-site-key');
        AppSetting::setValue(
            AppSetting::KEY_RECAPTCHA_SECRET_KEY,
            Crypt::encryptString('my-super-secret-key')
        );
        AppSetting::setValue(AppSetting::KEY_RECAPTCHA_MIN_SCORE, '0.7');

        $response = $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/v1/admin/recaptcha-settings')
            ->assertStatus(200)
            ->assertJsonPath('data.enabled', true)
            ->assertJsonPath('data.site_key', 'db-site-key')
            ->assertJsonPath('data.secret_configured', true)
            ->assertJsonPath('data.min_score', 0.7);

        $data = $response->json('data');
        $this->assertArrayNotHasKey('secret_key', $data);
        $this->assertArrayHasKey('secret_masked', $data);
        $this->assertStringNotContainsString('my-super-secret-key', $data['secret_masked']);
        $this->assertStringStartsWith('my-s', $data['secret_masked']);
        $this->assertStringEndsWith('-key', $data['secret_masked']);
        $this->assertStringContainsString('****', $data['secret_masked']);
        $this->assertStringNotContainsString('...', $data['secret_masked']);
        $this->assertStringNotContainsString('…', $data['secret_masked']);
        $this->assertSame('my-s****-key', $data['secret_masked']);
    }

    public function test_admin_put_updates_fields(): void
    {
        $this->actingAs($this->admin, 'sanctum')
            ->putJson('/api/v1/admin/recaptcha-settings', [
                'enabled' => false,
                'site_key' => 'new-site-key',
                'secret_key' => 'new-secret-key',
                'min_score' => 0.3,
            ])
            ->assertStatus(200)
            ->assertJsonPath('data.enabled', false)
            ->assertJsonPath('data.site_key', 'new-site-key')
            ->assertJsonPath('data.secret_configured', true)
            ->assertJsonPath('data.min_score', 0.3)
            ->assertJsonPath('message', 'reCAPTCHA settings updated.');

        $this->assertSame('0', AppSetting::getValue(AppSetting::KEY_RECAPTCHA_ENABLED));
        $this->assertSame('new-site-key', AppSetting::getValue(AppSetting::KEY_RECAPTCHA_SITE_KEY));
        $this->assertSame('0.3', AppSetting::getValue(AppSetting::KEY_RECAPTCHA_MIN_SCORE));

        $stored = AppSetting::getValue(AppSetting::KEY_RECAPTCHA_SECRET_KEY);
        $this->assertNotSame('new-secret-key', $stored);
        $this->assertSame('new-secret-key', Crypt::decryptString($stored));
    }

    public function test_blank_secret_keeps_previous(): void
    {
        AppSetting::setValue(
            AppSetting::KEY_RECAPTCHA_SECRET_KEY,
            Crypt::encryptString('original-secret')
        );

        $this->actingAs($this->admin, 'sanctum')
            ->putJson('/api/v1/admin/recaptcha-settings', [
                'enabled' => true,
                'site_key' => 'site',
                'secret_key' => '',
                'min_score' => 0.5,
            ])
            ->assertStatus(200)
            ->assertJsonPath('data.secret_configured', true);

        $stored = AppSetting::getValue(AppSetting::KEY_RECAPTCHA_SECRET_KEY);
        $this->assertSame('original-secret', Crypt::decryptString($stored));
    }

    public function test_guest_cannot_access_recaptcha_settings(): void
    {
        $this->getJson('/api/v1/admin/recaptcha-settings')
            ->assertStatus(401);

        $this->putJson('/api/v1/admin/recaptcha-settings', ['enabled' => false])
            ->assertStatus(401);
    }

    public function test_put_requires_enabled_boolean(): void
    {
        $this->actingAs($this->admin, 'sanctum')
            ->putJson('/api/v1/admin/recaptcha-settings', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['enabled']);
    }
}
