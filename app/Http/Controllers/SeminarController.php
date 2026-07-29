<?php

namespace App\Http\Controllers;

use App\Enums\PaymentStatus;
use App\Enums\RegistrationStatus;
use App\Http\Requests\StoreParticipantRequest;
use App\Http\Requests\UploadPaymentProofRequest;
use App\Models\Event;
use App\Models\Participant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SeminarController extends Controller
{
    public function index(): View
    {
        $events = Event::query()
            ->published()
            ->upcoming()
            ->withCount('participants')
            ->orderBy('event_date')
            ->get();

        return view('seminars.index', [
            'events' => $events,
            'featuredEvent' => $events->first(),
            'eventCount' => Event::query()->published()->count(),
            'participantCount' => Participant::query()->count(),
        ]);
    }

    public function show(Event $event): View
    {
        abort_unless($event->is_published, 404);

        $event->loadCount('participants');

        return view('seminars.show', [
            'event' => $event,
            'remainingSeats' => max($event->quota - $event->participants_count, 0),
        ]);
    }

    public function register(StoreParticipantRequest $request, Event $event): RedirectResponse
    {
        abort_unless($event->is_published, 404);

        if ($event->registration_deadline?->isPast()) {
            return back()->withErrors(['registration' => 'Pendaftaran untuk acara ini sudah ditutup.'])->withInput();
        }

        if ($event->participants()->count() >= $event->quota) {
            return back()->withErrors(['registration' => 'Kuota acara ini sudah penuh.'])->withInput();
        }

        $participant = DB::transaction(function () use ($request, $event): Participant {
            do {
                $registrationCode = 'SMR-'.Str::upper(Str::random(8));
            } while (Participant::query()->where('registration_code', $registrationCode)->exists());

            $isFree = (float) $event->registration_fee === 0.0;

            $participant = $event->participants()->create([
                ...$request->validated(),
                'registration_code' => $registrationCode,
                'registration_status' => $isFree
                    ? RegistrationStatus::Confirmed
                    : RegistrationStatus::Pending,
                'registered_at' => now(),
            ]);

            $participant->payment()->create([
                'payment_status' => $isFree
                    ? PaymentStatus::Verified
                    : PaymentStatus::NotUploaded,
                'verified_at' => $isFree ? now() : null,
            ]);

            return $participant;
        });

        return redirect()
            ->route('registrations.show', $participant)
            ->with('success', 'Pendaftaran berhasil. Simpan kode pendaftaran Anda.');
    }

    public function lookup(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'registration_code' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email:rfc'],
        ]);

        $participant = Participant::query()
            ->where('registration_code', Str::upper($validated['registration_code']))
            ->where('email', $validated['email'])
            ->first();

        if (! $participant) {
            return back()
                ->withErrors(['lookup' => 'Kode pendaftaran dan email tidak cocok.'])
                ->withInput();
        }

        return redirect()->route('registrations.show', $participant);
    }

    public function recoveryForm(): View
    {
        return view('registrations.recover');
    }

    public function recover(Request $request): View|RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email:rfc', 'max:160'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+()\\-\\s]+$/'],
        ], [
            'phone.regex' => 'Nomor HP hanya boleh berisi angka dan tanda telepon.',
        ]);

        $normalizedPhone = $this->normalizePhone($validated['phone']);

        $participants = Participant::query()
            ->with(['event', 'payment'])
            ->whereRaw('LOWER(email) = ?', [Str::lower(trim($validated['email']))])
            ->latest('registered_at')
            ->get()
            ->filter(
                fn (Participant $participant): bool => $this->normalizePhone($participant->phone) === $normalizedPhone,
            );

        if ($participants->isEmpty()) {
            return back()
                ->withErrors([
                    'recovery' => 'Data tidak ditemukan. Pastikan email dan nomor HP sama seperti saat mendaftar.',
                ])
                ->withInput();
        }

        return view('registrations.recover', compact('participants'));
    }

    public function registration(Participant $participant): View
    {
        $participant->load(['event', 'payment']);

        return view('registrations.show', compact('participant'));
    }

    public function uploadProof(
        UploadPaymentProofRequest $request,
        Participant $participant,
    ): RedirectResponse {
        $participant->load('payment');
        $payment = $participant->payment;

        if ($payment->proof_file) {
            Storage::disk('public')->delete($payment->proof_file);
        }

        $path = $request->file('proof_file')->store(
            'payments/'.$participant->registration_code,
            'public',
        );

        $payment->update([
            'proof_file' => $path,
            'payment_status' => PaymentStatus::Waiting,
            'uploaded_at' => now(),
            'verified_at' => null,
            'verified_by' => null,
            'admin_notes' => null,
        ]);

        return back()->with('success', 'Bukti pembayaran berhasil diunggah dan menunggu verifikasi admin.');
    }

    private function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? '';

        if (Str::startsWith($digits, '0')) {
            return '62'.Str::after($digits, '0');
        }

        if (Str::startsWith($digits, '8')) {
            return '62'.$digits;
        }

        return $digits;
    }
}
