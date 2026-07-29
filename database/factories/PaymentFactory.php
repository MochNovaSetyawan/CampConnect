<?php

namespace Database\Factories;

use App\Enums\PaymentStatus;
use App\Models\Participant;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'participant_id' => Participant::factory(),
            'proof_file' => null,
            'payment_status' => PaymentStatus::NotUploaded,
            'uploaded_at' => null,
            'verified_at' => null,
        ];
    }
}
