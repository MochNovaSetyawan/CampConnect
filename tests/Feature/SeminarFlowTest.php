<?php

namespace Tests\Feature;

use App\Enums\PaymentStatus;
use App\Enums\RegistrationStatus;
use App\Filament\Pages\Auth\Login;
use App\Filament\Resources\Events\Pages\CreateEvent;
use App\Filament\Widgets\RegistrationTrendChart;
use App\Models\Event;
use App\Models\Participant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class SeminarFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_shows_published_upcoming_events(): void
    {
        $event = Event::factory()->create([
            'title' => 'Seminar Masa Depan Digital',
            'event_date' => now()->addWeek(),
            'is_published' => true,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee($event->title)
            ->assertSee('CampConnect')
            ->assertSee($event->image_url, false)
            ->assertDontSee('Seminar Kampus');
    }

    public function test_participant_can_register_for_an_event(): void
    {
        $event = Event::factory()->create([
            'event_date' => now()->addWeek(),
            'registration_deadline' => now()->addDays(5),
            'registration_fee' => 50000,
            'quota' => 20,
            'is_published' => true,
        ]);

        $response = $this->post(route('seminars.register', $event), [
            'name' => 'Nadia Pratama',
            'email' => 'nadia@example.test',
            'phone' => '081234567890',
            'institution' => 'Universitas Nusantara',
        ]);

        $participant = Participant::query()->firstOrFail();

        $response->assertRedirect(route('registrations.show', $participant));
        $this->assertDatabaseHas('participants', [
            'email' => 'nadia@example.test',
            'registration_status' => RegistrationStatus::Pending->value,
        ]);
        $this->assertDatabaseHas('payments', [
            'participant_id' => $participant->id,
            'payment_status' => PaymentStatus::NotUploaded->value,
        ]);
    }

    public function test_event_detail_shows_registration_form(): void
    {
        $event = Event::factory()->create([
            'event_date' => now()->addWeek(),
            'registration_deadline' => now()->addDays(5),
            'is_published' => true,
        ]);

        $this->get(route('seminars.show', $event))
            ->assertOk()
            ->assertSee($event->title)
            ->assertSee($event->image_url, false)
            ->assertSee('Amankan kursimu.');
    }

    public function test_free_event_is_confirmed_automatically(): void
    {
        $event = Event::factory()->create([
            'event_date' => now()->addWeek(),
            'registration_deadline' => now()->addDays(5),
            'registration_fee' => 0,
            'is_published' => true,
        ]);

        $this->post(route('seminars.register', $event), [
            'name' => 'Raka Mahendra',
            'email' => 'raka@example.test',
            'phone' => '081298765432',
            'institution' => 'Politeknik Digital Indonesia',
        ])->assertRedirect();

        $participant = Participant::query()->firstOrFail();

        $this->assertSame(RegistrationStatus::Confirmed, $participant->registration_status);
        $this->assertSame(PaymentStatus::Verified, $participant->payment->payment_status);
    }

    public function test_participant_can_upload_payment_proof(): void
    {
        Storage::fake('public');

        $participant = Participant::factory()->create();
        $participant->payment()->create([
            'payment_status' => PaymentStatus::NotUploaded,
        ]);

        $this->post(route('registrations.payment', $participant), [
            'proof_file' => UploadedFile::fake()->image('bukti.jpg', 800, 800),
        ])->assertRedirect();

        $participant->payment->refresh();

        $this->assertSame(PaymentStatus::Waiting, $participant->payment->payment_status);
        Storage::disk('public')->assertExists($participant->payment->proof_file);
    }

    public function test_registration_status_page_shows_participant_and_payment_status(): void
    {
        $participant = Participant::factory()->create([
            'name' => 'Salsa Aulia',
        ]);
        $participant->payment()->create([
            'payment_status' => PaymentStatus::Waiting,
            'uploaded_at' => now(),
        ]);

        $this->get(route('registrations.show', $participant))
            ->assertOk()
            ->assertSee('Salsa Aulia')
            ->assertSee($participant->registration_code)
            ->assertSee('Menunggu verifikasi')
            ->assertDontSee('Download tiket PNG');
    }

    public function test_verified_participant_can_download_ticket_as_png(): void
    {
        $participant = Participant::factory()->create([
            'name' => 'Salsa Aulia',
            'registration_status' => RegistrationStatus::Confirmed,
        ]);
        $participant->payment()->create([
            'payment_status' => PaymentStatus::Verified,
            'verified_at' => now(),
        ]);

        $this->get(route('registrations.show', $participant))
            ->assertOk()
            ->assertSee('Download tiket PNG')
            ->assertSee('data-ticket-download', false)
            ->assertSee($participant->registration_code);
    }

    public function test_participant_can_recover_registration_code_with_email_and_phone(): void
    {
        $participant = Participant::factory()->create([
            'email' => 'salsa@example.test',
            'phone' => '0812-3456-7890',
        ]);

        $participant->payment()->create([
            'payment_status' => PaymentStatus::Waiting,
        ]);

        $this->post(route('registrations.recover'), [
            'email' => 'SALSA@example.test',
            'phone' => '+62 812 3456 7890',
        ])
            ->assertOk()
            ->assertSee($participant->registration_code)
            ->assertSee($participant->event->title);
    }

    public function test_registration_code_recovery_requires_matching_phone(): void
    {
        $participant = Participant::factory()->create([
            'email' => 'salsa@example.test',
            'phone' => '081234567890',
        ]);

        $this->from(route('registrations.recovery'))
            ->post(route('registrations.recover'), [
                'email' => 'salsa@example.test',
                'phone' => '081200000000',
            ])
            ->assertRedirect(route('registrations.recovery'))
            ->assertSessionHasErrors('recovery')
            ->assertDontSee($participant->registration_code);
    }

    public function test_admin_login_page_uses_username_field(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('Username')
            ->assertSee('Selamat datang kembali');
    }

    public function test_admin_can_authenticate_with_username_and_password(): void
    {
        $admin = User::factory()->create([
            'username' => 'admin',
            'password' => 'admin123',
        ]);

        Livewire::test(Login::class)
            ->set('data.username', 'admin')
            ->set('data.password', 'admin123')
            ->call('authenticate')
            ->assertHasNoErrors();

        $this->assertAuthenticatedAs($admin);
    }

    public function test_authenticated_admin_can_open_dashboard_and_resource_pages(): void
    {
        $admin = User::factory()->create();
        $participant = Participant::factory()->create();
        $participant->payment()->create([
            'payment_status' => PaymentStatus::Waiting,
        ]);

        $this->actingAs($admin);

        $this->get('/admin')
            ->assertOk();
        $this->get('/admin/events')
            ->assertOk()
            ->assertSee('Cari judul atau lokasi acara...')
            ->assertSee('Tindakan');
        $this->get('/admin/events/create')
            ->assertOk()
            ->assertSee('Informasi acara')
            ->assertSee('Sampul &amp; publikasi', false);
        $this->get('/admin/participants')
            ->assertOk()
            ->assertSee('Tindakan');
        $this->get('/admin/payments')
            ->assertOk()
            ->assertSee('Tindakan');

        $this->assertSame('full', app(RegistrationTrendChart::class)->getColumnSpan());
    }

    public function test_admin_can_create_event_with_cover_image(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create();
        $this->actingAs($admin);

        Livewire::test(CreateEvent::class)
            ->fillForm([
                'image_path' => UploadedFile::fake()->image('sampul-acara.jpg', 1600, 900),
                'title' => 'Forum Inovasi Mahasiswa',
                'slug' => 'forum-inovasi-mahasiswa',
                'category' => 'Seminar',
                'description' => 'Forum untuk berbagi ide dan inovasi terbaru dari mahasiswa.',
                'event_date' => now()->addMonth(),
                'registration_deadline' => now()->addWeeks(3),
                'location' => 'Aula Utama',
                'registration_fee' => 25000,
                'quota' => 100,
                'is_published' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $event = Event::query()
            ->where('slug', 'forum-inovasi-mahasiswa')
            ->firstOrFail();

        $this->assertNotNull($event->image_path);
        Storage::disk('public')->assertExists($event->image_path);
    }
}
