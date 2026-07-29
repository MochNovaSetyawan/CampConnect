@extends('layouts.app')

@section('title', 'Status '.$participant->registration_code.' — CampConnect')

@section('content')
    @php
        $payment = $participant->payment;
        $isVerified = $payment->payment_status === \App\Enums\PaymentStatus::Verified;
        $isRejected = $payment->payment_status === \App\Enums\PaymentStatus::Rejected;
        $isWaiting = $payment->payment_status === \App\Enums\PaymentStatus::Waiting;
    @endphp

    <section class="min-h-[72vh] py-12 sm:py-18">
        <div class="site-container">
            @if (session('success'))
                <div class="mx-auto mb-6 flex max-w-5xl items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-800">
                    <x-heroicon-o-check-circle class="mt-0.5 size-5 shrink-0" />
                    <p class="font-semibold">{{ session('success') }}</p>
                </div>
            @endif

            @if ($errors->any())
                <div class="mx-auto mb-6 max-w-5xl rounded-2xl border border-rose-200 bg-rose-50 px-5 py-4 text-sm text-rose-700">
                    <p class="font-bold">Bukti pembayaran belum dapat diproses.</p>
                    <ul class="mt-2 list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="mx-auto max-w-5xl overflow-hidden rounded-[2rem] border border-emerald-950/8 bg-white shadow-[0_30px_90px_-55px_rgba(15,35,31,.5)]">
                <div class="relative overflow-hidden bg-[#103a35] px-6 py-8 text-white sm:px-10">
                    <div class="absolute -right-12 -top-20 size-56 rounded-full border-[32px] border-white/5"></div>
                    <div class="relative flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.17em] text-teal-200">Kode pendaftaran</p>
                            <h1 class="mt-2 text-3xl font-bold tracking-[-0.04em]">{{ $participant->registration_code }}</h1>
                            <p class="mt-2 text-sm text-white/60">Simpan kode ini untuk mengecek status kapan saja.</p>
                        </div>
                        <div class="inline-flex w-fit items-center gap-2 rounded-full bg-white/10 px-4 py-2 text-sm font-bold">
                            <span @class([
                                'size-2.5 rounded-full',
                                'bg-emerald-400' => $isVerified,
                                'bg-amber-400' => $isWaiting,
                                'bg-rose-400' => $isRejected,
                                'bg-slate-300' => ! $isVerified && ! $isWaiting && ! $isRejected,
                            ])></span>
                            {{ $payment->payment_status->getLabel() }}
                        </div>
                    </div>
                </div>

                <div class="grid lg:grid-cols-[1fr_.75fr]">
                    <div class="border-b border-slate-100 p-6 sm:p-10 lg:border-b-0 lg:border-r">
                        <span class="eyebrow">Ringkasan peserta</span>
                        <h2 class="mt-5 text-2xl font-bold tracking-[-0.04em]">{{ $participant->event->title }}</h2>

                        <div class="mt-7 grid gap-4 sm:grid-cols-2">
                            <div class="rounded-2xl bg-slate-50 p-4">
                                <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Nama peserta</p>
                                <p class="mt-2 text-sm font-bold">{{ $participant->name }}</p>
                            </div>
                            <div class="rounded-2xl bg-slate-50 p-4">
                                <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Asal institusi</p>
                                <p class="mt-2 text-sm font-bold">{{ $participant->institution }}</p>
                            </div>
                            <div class="rounded-2xl bg-slate-50 p-4">
                                <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Tanggal acara</p>
                                <p class="mt-2 text-sm font-bold">{{ $participant->event->event_date->translatedFormat('d F Y') }}</p>
                            </div>
                            <div class="rounded-2xl bg-slate-50 p-4">
                                <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Status peserta</p>
                                <p class="mt-2 text-sm font-bold">{{ $participant->registration_status->getLabel() }}</p>
                            </div>
                        </div>

                        <div class="mt-6 flex gap-4 rounded-2xl border border-slate-200 p-4">
                            <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-mint text-teal-deep"><x-heroicon-o-map-pin class="size-5" /></span>
                            <div>
                                <p class="text-sm font-bold">{{ $participant->event->location }}</p>
                                <p class="mt-1 text-xs text-slate-500">{{ $participant->event->event_date->translatedFormat('l, d F Y') }} · {{ $participant->event->event_date->format('H.i') }} WIB</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-[#f8faf8] p-6 sm:p-10">
                        @if ($isVerified)
                            <div class="grid size-13 place-items-center rounded-2xl bg-emerald-100 text-emerald-700">
                                <x-heroicon-o-check-badge class="size-7" />
                            </div>
                            <h2 class="mt-5 text-2xl font-bold tracking-[-0.04em]">Pembayaran terverifikasi.</h2>
                            <p class="mt-3 text-sm leading-6 text-slate-500">Kursimu sudah dikonfirmasi. Tunjukkan kode pendaftaran saat registrasi ulang di lokasi.</p>
                            <div class="mt-6 rounded-2xl bg-emerald-50 p-4 text-sm text-emerald-800">
                                <p class="font-bold">Siap hadir</p>
                                <p class="mt-1 leading-6 text-emerald-700/80">Datang 30 menit lebih awal agar proses registrasi berjalan nyaman.</p>
                            </div>
                            <button
                                type="button"
                                class="btn-primary mt-4 w-full disabled:cursor-wait disabled:opacity-70"
                                data-ticket-download
                                data-code="{{ $participant->registration_code }}"
                                data-name="{{ $participant->name }}"
                                data-institution="{{ $participant->institution }}"
                                data-event="{{ $participant->event->title }}"
                                data-date="{{ $participant->event->event_date->translatedFormat('d F Y') }}"
                                data-time="{{ $participant->event->event_date->format('H.i') }}"
                                data-location="{{ $participant->event->location }}"
                            >
                                <x-heroicon-o-arrow-down-tray class="size-5" />
                                <span data-ticket-label>Download tiket PNG</span>
                            </button>
                            <p class="mt-3 text-center text-xs leading-5 text-slate-400">
                                Simpan di galeri agar mudah ditunjukkan kepada panitia.
                            </p>
                        @else
                            <div class="grid size-13 place-items-center rounded-2xl bg-amber-100 text-amber-700">
                                <x-heroicon-o-cloud-arrow-up class="size-7" />
                            </div>
                            <h2 class="mt-5 text-2xl font-bold tracking-[-0.04em]">
                                {{ $isWaiting ? 'Bukti sedang diperiksa.' : 'Unggah bukti pembayaran.' }}
                            </h2>
                            <p class="mt-3 text-sm leading-6 text-slate-500">
                                @if ($isRejected)
                                    Bukti sebelumnya ditolak. Periksa catatan admin dan unggah file baru.
                                @elseif ($isWaiting)
                                    Admin akan melakukan verifikasi. Kamu tetap dapat mengganti file jika diperlukan.
                                @else
                                    Selesaikan pembayaran sebesar Rp {{ number_format($participant->event->registration_fee, 0, ',', '.') }}, lalu unggah buktinya.
                                @endif
                            </p>

                            @if ($isRejected && $payment->admin_notes)
                                <div class="mt-5 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">
                                    <p class="font-bold">Catatan admin</p>
                                    <p class="mt-1 leading-6">{{ $payment->admin_notes }}</p>
                                </div>
                            @endif

                            <form action="{{ route('registrations.payment', $participant) }}" method="POST" enctype="multipart/form-data" class="mt-6">
                                @csrf
                                <label for="proof_file" class="block cursor-pointer rounded-2xl border-2 border-dashed border-slate-300 bg-white p-5 text-center transition hover:border-teal-500">
                                    <x-heroicon-o-document-arrow-up class="mx-auto size-7 text-teal-700" />
                                    <span class="mt-3 block text-sm font-bold">Pilih bukti pembayaran</span>
                                    <span class="mt-1 block text-xs text-slate-400">JPG, PNG, atau PDF · maksimal 5 MB</span>
                                    <input id="proof_file" name="proof_file" type="file" accept=".jpg,.jpeg,.png,.pdf" class="mt-4 block w-full text-xs text-slate-500 file:mr-3 file:rounded-full file:border-0 file:bg-teal-50 file:px-3 file:py-2 file:font-bold file:text-teal-700" required>
                                </label>
                                <button type="submit" class="btn-primary mt-4 w-full">
                                    {{ $isWaiting || $isRejected ? 'Unggah file baru' : 'Kirim bukti pembayaran' }}
                                    <x-heroicon-o-arrow-up-tray class="size-5" />
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
