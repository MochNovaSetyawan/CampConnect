<?php

namespace Database\Factories;

use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->randomElement([
            'Future of AI: Dari Kampus untuk Indonesia',
            'Creativepreneur: Build, Brand, Breakthrough',
            'Data Science untuk Riset dan Industri',
        ]);

        return [
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(10, 999),
            'category' => fake()->randomElement(['Seminar', 'Workshop', 'Pelatihan']),
            'event_date' => fake()->dateTimeBetween('+7 days', '+3 months'),
            'registration_deadline' => fake()->dateTimeBetween('+2 days', '+6 days'),
            'location' => fake()->randomElement([
                'Auditorium Gedung Rektorat',
                'Aula Fakultas Teknologi Informasi',
                'Innovation Hub Kampus',
            ]),
            'description' => fake()->paragraphs(3, true),
            'registration_fee' => fake()->randomElement([0, 25000, 50000, 75000]),
            'quota' => fake()->randomElement([80, 100, 150]),
            'is_published' => true,
        ];
    }
}
