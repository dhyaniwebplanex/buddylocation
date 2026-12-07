<?php

namespace Tests\Feature;

use App\Models\AppSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ContactTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.recaptcha.site_key' => 'test-site-key',
            'services.recaptcha.secret_key' => 'test-secret-key',
            'services.recaptcha.min_score' => 0.5,
            'services.recaptcha.verify_url' => 'https://www.google.com/recaptcha/api/siteverify',
            'services.recaptcha.bypass' => false,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'full_name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '+1234567890',
            'team_size' => '2-5',
            'source' => 'google',
            'industry' => 'Technology',
            'description' => 'Looking for dedicated desks for 3 team members.',
            'g-recaptcha-response' => 'test-token',
        ], $overrides);
    }

    private function fakeRecaptcha(array $body, int $status = 200): void
    {
        Http::fake([
            'https://www.google.com/recaptcha/api/siteverify' => Http::response($body, $status),
        ]);
    }

    public function test_user_can_submit_contact_form_with_valid_data(): void
    {
        $this->fakeRecaptcha([
            'success' => true,
            'score' => 0.9,
            'action' => 'contact',
        ]);

        $payload = $this->validPayload();

        $response = $this->postJson('/api/v1/contact', $payload);

        $response->assertStatus(201)
            ->assertJsonPath('success', true);

        $this->assertDatabaseHas('contact_form', [
            'full_name' => 'John Doe',
            'phone' => '+1234567890',
            'team_size' => '2-5',
        ]);

        $this->assertDatabaseMissing('contact_form', [
            'full_name' => 'John Doe',
            'description' => 'test-token',
        ]);
    }

    public function test_contact_form_fails_validation_without_required_fields(): void
    {
        $response = $this->postJson('/api/v1/contact', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['full_name', 'phone', 'team_size', 'g-recaptcha-response']);
    }

    public function test_contact_form_fails_validation_with_invalid_team_size(): void
    {
        $this->fakeRecaptcha([
            'success' => true,
            'score' => 0.9,
            'action' => 'contact',
        ]);

        $payload = $this->validPayload([
            'full_name' => 'Jane Smith',
            'phone' => '9876543210',
            'team_size' => '100+', // Invalid value
        ]);

        $response = $this->postJson('/api/v1/contact', $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['team_size']);
    }

    public function test_contact_form_rejects_missing_recaptcha_token(): void
    {
        $payload = $this->validPayload();
        unset($payload['g-recaptcha-response']);

        $response = $this->postJson('/api/v1/contact', $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['g-recaptcha-response']);

        $this->assertDatabaseCount('contact_form', 0);
    }

    public function test_contact_form_rejects_low_recaptcha_score(): void
    {
        $this->fakeRecaptcha([
            'success' => true,
            'score' => 0.2,
            'action' => 'contact',
        ]);

        $response = $this->postJson('/api/v1/contact', $this->validPayload());

        $response->assertStatus(422)
            ->assertJsonPath('message', 'reCAPTCHA verification failed. Please try again.');

        $this->assertDatabaseCount('contact_form', 0);
    }

    public function test_contact_form_rejects_wrong_recaptcha_action(): void
    {
        $this->fakeRecaptcha([
            'success' => true,
            'score' => 0.9,
            'action' => 'homepage',
        ]);

        $response = $this->postJson('/api/v1/contact', $this->validPayload());

        $response->assertStatus(422)
            ->assertJsonPath('message', 'reCAPTCHA verification failed. Please try again.');

        $this->assertDatabaseCount('contact_form', 0);
    }

    public function test_public_config_returns_recaptcha_site_key(): void
    {
        $response = $this->getJson('/api/v1/public-config');

        $response->assertStatus(200)
            ->assertExactJson([
                'recaptcha_enabled' => true,
                'recaptcha_site_key' => 'test-site-key',
            ]);
    }

    public function test_local_bypass_allows_contact_without_google(): void
    {
        config(['services.recaptcha.bypass' => true]);
        $this->app['env'] = 'local';

        $payload = $this->validPayload();
        unset($payload['g-recaptcha-response']);

        $response = $this->postJson('/api/v1/contact', $payload);

        $response->assertStatus(201)
            ->assertJsonPath('success', true);

        $this->assertDatabaseHas('contact_form', [
            'full_name' => 'John Doe',
        ]);
    }

    public function test_public_config_hides_site_key_when_bypassed(): void
    {
        config(['services.recaptcha.bypass' => true]);
        $this->app['env'] = 'local';

        $response = $this->getJson('/api/v1/public-config');

        $response->assertStatus(200)
            ->assertExactJson([
                'recaptcha_enabled' => false,
                'recaptcha_site_key' => '',
            ]);
    }

    public function test_admin_toggle_off_allows_contact_without_token(): void
    {
        AppSetting::setValue(AppSetting::KEY_RECAPTCHA_ENABLED, '0');

        $payload = $this->validPayload();
        unset($payload['g-recaptcha-response']);

        $response = $this->postJson('/api/v1/contact', $payload);

        $response->assertStatus(201)
            ->assertJsonPath('success', true);

        $this->assertDatabaseHas('contact_form', [
            'full_name' => 'John Doe',
        ]);

        $this->getJson('/api/v1/public-config')
            ->assertStatus(200)
            ->assertExactJson([
                'recaptcha_enabled' => false,
                'recaptcha_site_key' => '',
            ]);
    }

    public function test_admin_toggle_on_requires_token_and_verifies(): void
    {
        AppSetting::setValue(AppSetting::KEY_RECAPTCHA_ENABLED, '1');

        $payload = $this->validPayload();
        unset($payload['g-recaptcha-response']);

        $this->postJson('/api/v1/contact', $payload)
            ->assertStatus(422)
            ->assertJsonValidationErrors(['g-recaptcha-response']);

        $this->fakeRecaptcha([
            'success' => true,
            'score' => 0.9,
            'action' => 'contact',
        ]);

        $this->postJson('/api/v1/contact', $this->validPayload())
            ->assertStatus(201)
            ->assertJsonPath('success', true);
    }

    public function test_contact_with_appsetting_keys_and_fake_verifies(): void
    {
        config([
            'services.recaptcha.site_key' => '',
            'services.recaptcha.secret_key' => '',
        ]);

        AppSetting::setValue(AppSetting::KEY_RECAPTCHA_ENABLED, '1');
        AppSetting::setValue(AppSetting::KEY_RECAPTCHA_SITE_KEY, 'app-site-key');
        AppSetting::setValue(
            AppSetting::KEY_RECAPTCHA_SECRET_KEY,
            Crypt::encryptString('app-secret-key')
        );
        AppSetting::setValue(AppSetting::KEY_RECAPTCHA_MIN_SCORE, '0.5');

        $this->fakeRecaptcha([
            'success' => true,
            'score' => 0.9,
            'action' => 'contact',
        ]);

        $this->postJson('/api/v1/contact', $this->validPayload())
            ->assertStatus(201)
            ->assertJsonPath('success', true);

        $this->getJson('/api/v1/public-config')
            ->assertStatus(200)
            ->assertExactJson([
                'recaptcha_enabled' => true,
                'recaptcha_site_key' => 'app-site-key',
            ]);
    }

    public function test_contact_off_allows_without_token(): void
    {
        AppSetting::setValue(AppSetting::KEY_RECAPTCHA_ENABLED, '0');

        $payload = $this->validPayload();
        unset($payload['g-recaptcha-response']);

        $this->postJson('/api/v1/contact', $payload)
            ->assertStatus(201)
            ->assertJsonPath('success', true);
    }

    public function test_contact_on_without_token_returns_422(): void
    {
        AppSetting::setValue(AppSetting::KEY_RECAPTCHA_ENABLED, '1');
        AppSetting::setValue(AppSetting::KEY_RECAPTCHA_SITE_KEY, 'app-site-key');
        AppSetting::setValue(
            AppSetting::KEY_RECAPTCHA_SECRET_KEY,
            Crypt::encryptString('app-secret-key')
        );

        $payload = $this->validPayload();
        unset($payload['g-recaptcha-response']);

        $this->postJson('/api/v1/contact', $payload)
            ->assertStatus(422)
            ->assertJsonValidationErrors(['g-recaptcha-response']);
    }
}
