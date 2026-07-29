<?php

namespace Database\Factories;

use App\Enums\RegistrationStatus;
use App\Models\Event;
use App\Models\Participant;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Participant>
 */
class ParticipantFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'registration_code' => 'SMR-'.Str::upper(Str::random(8)),
            'event_id' => Event::factory(),
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'institution' => fake()->randomElement([
                'Universitas Nusantara',
                'Politeknik Digital Indonesia',
                'Institut Teknologi Mandiri',
            ]),
            'registration_status' => RegistrationStatus::Pending,
            'registered_at' => fake()->dateTimeBetween('-14 days', 'now'),
        ];
    }
}
