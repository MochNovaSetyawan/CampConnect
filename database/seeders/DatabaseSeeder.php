<?php

namespace Database\Seeders;

use App\Enums\PaymentStatus;
use App\Enums\RegistrationStatus;
use App\Models\Event;
use App\Models\Participant;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->create([
            'name' => 'Admin Seminar',
            'username' => 'admin',
            'email' => 'admin@campconnect.test',
            'password' => Hash::make('admin123'),
        ]);

        $events = collect([
            [
                'title' => 'Future of AI: Dari Kampus untuk Indonesia',
                'category' => 'Seminar',
                'event_date' => now()->addDays(12)->setTime(9, 0),
                'registration_deadline' => now()->addDays(10)->endOfDay(),
                'location' => 'Auditorium Gedung Rektorat',
                'description' => 'Temukan bagaimana kecerdasan buatan mengubah cara kita belajar, meneliti, dan membangun karier. Hadir bersama praktisi teknologi, peneliti, dan alumni untuk membahas peluang AI yang relevan bagi mahasiswa Indonesia.',
                'registration_fee' => 50000,
                'quota' => 150,
            ],
            [
                'title' => 'Creativepreneur: Build, Brand, Breakthrough',
                'category' => 'Workshop',
                'event_date' => now()->addDays(24)->setTime(13, 0),
                'registration_deadline' => now()->addDays(21)->endOfDay(),
                'location' => 'Innovation Hub Kampus',
                'description' => 'Workshop interaktif untuk mengubah ide kreatif menjadi brand yang bernilai. Pelajari validasi ide, storytelling, strategi konten, dan eksperimen pasar bersama founder muda.',
                'registration_fee' => 75000,
                'quota' => 80,
            ],
            [
                'title' => 'Data Science untuk Riset dan Industri',
                'category' => 'Pelatihan',
                'event_date' => now()->addDays(38)->setTime(8, 30),
                'registration_deadline' => now()->addDays(34)->endOfDay(),
                'location' => 'Laboratorium Komputasi FTI',
                'description' => 'Pelatihan satu hari untuk mengenal alur kerja data science, mulai dari membersihkan data hingga menyampaikan insight. Cocok untuk mahasiswa lintas jurusan yang ingin memulai portofolio data.',
                'registration_fee' => 25000,
                'quota' => 100,
            ],
        ])->map(fn (array $data): Event => Event::query()->create([
            ...$data,
            'slug' => Str::slug($data['title']),
            'is_published' => true,
        ]));

        $events->each(function (Event $event): void {
            Participant::factory()
                ->count(8)
                ->for($event)
                ->create()
                ->each(function (Participant $participant): void {
                    $paymentStatus = fake()->randomElement([
                        PaymentStatus::NotUploaded,
                        PaymentStatus::Waiting,
                        PaymentStatus::Verified,
                    ]);

                    $participant->payment()->create([
                        'payment_status' => $paymentStatus,
                        'uploaded_at' => $paymentStatus === PaymentStatus::NotUploaded
                            ? null
                            : now()->subDays(fake()->numberBetween(0, 6)),
                        'verified_at' => $paymentStatus === PaymentStatus::Verified
                            ? now()->subDays(fake()->numberBetween(0, 3))
                            : null,
                    ]);

                    if ($paymentStatus === PaymentStatus::Verified) {
                        $participant->update([
                            'registration_status' => RegistrationStatus::Confirmed,
                        ]);
                    }
                });
        });
    }
}
