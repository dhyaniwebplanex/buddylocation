<?php

namespace Database\Factories;

use App\Models\Agreement;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Agreement>
 */
class AgreementFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->create([
                'role'         => 'member',
                'is_active'    => true,
                'account_type' => 'individual',
            ])->id,
            'form_data' => [
                'member_name'         => fake()->name(),
                'company_name'        => fake()->company(),
                'plan_type'           => 'hot_desk',
                'agreement_date'      => now()->toDateString(),
                'start_date'          => now()->toDateString(),
                'monthly_fee'         => 8000,
                'address'             => 'Test Address, Ahmedabad',
                'pan_card'            => 'ABCDE1234F',
                'aadhar_card'         => '1234-5678-9012',
                'documents'           => [],
                'gstin'               => null,
                'security_deposit'    => null,
                'complimentary_hours' => null,
                'penalty_amount'      => null,
                'rules_accepted'      => false,
            ],
            'pdf_path'     => null,
            'generated_at' => null,
        ];
    }

    /**
     * State: agreement with a PDF already generated.
     */
    public function withPdf(): static
    {
        return $this->state(fn (array $attributes) => [
            'pdf_path'     => 'agreements/agreement_test.pdf',
            'generated_at' => now(),
        ]);
    }
}
