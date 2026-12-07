<?php

namespace Tests\Feature;

use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TestimonialTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_endpoint_returns_only_active_testimonials(): void
    {
        Testimonial::create([
            'name' => 'Active User',
            'text' => 'Great experience!',
            'rating' => 5,
            'is_active' => true,
        ]);

        Testimonial::create([
            'name' => 'Hidden User',
            'text' => 'Bad experience!',
            'rating' => 1,
            'is_active' => false,
        ]);

        $response = $this->getJson('/api/v1/testimonials');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Active User');
    }

    public function test_unauthenticated_user_cannot_access_admin_testimonials(): void
    {
        $response = $this->getJson('/api/v1/admin/testimonials');
        $response->assertStatus(401);
    }

    public function test_admin_can_create_and_delete_testimonials(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $createResponse = $this->actingAs($admin, 'sanctum')
            ->postJson('/api/v1/admin/testimonials', [
                'name' => 'Test Reviewer',
                'role' => 'CEO',
                'text' => 'Awesome coworking environment!',
                'rating' => 5,
            ]);

        $createResponse->assertStatus(201)
            ->assertJsonPath('data.name', 'Test Reviewer');

        $id = $createResponse->json('data.id');

        $deleteResponse = $this->actingAs($admin, 'sanctum')
            ->deleteJson("/api/v1/admin/testimonials/{$id}");

        $deleteResponse->assertStatus(200);
        $this->assertSoftDeleted('testimonials', ['id' => $id]);
    }
}
