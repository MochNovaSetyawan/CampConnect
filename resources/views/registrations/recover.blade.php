@extends('layouts.app')

@section('title', 'Lupa Kode Pendaftaran — CampConnect')

@section('meta_description', 'Temukan kembali kode pendaftaran seminar menggunakan email dan nomor HP yang didaftarkan.')

@section('content')
    <section class="relative min-h-[72vh] overflow-hidden py-12 sm:py-18">
        <div class="pointer-events-none absolute -left-32 top-10 size-80 rounded-full bg-teal-200/35 blur-3xl"></div>
        <div class="pointer-events-none absolute -right-28 bottom-0 size-80 rounded-full bg-amber-200/30 blur-3xl"></div>

        <div class="site-container relative">
            <div class="mx-auto max-w-4xl">
                <a href="{{ route('home') }}#cek-status" class="inline-flex items-center gap-2 text-sm font-bold text-teal-800 transition hover:text-teal-600">
                    <x-heroicon-o-arrow-left class="size-4" />
                    Kembali ke cek status
                </a>

                <div class="mt-6 overflow-hidden rounded-[2rem] border border-emerald-950/8 bg-white shadow-[0_30px_90px_-55px_rgba(15,35,31,.5)]">
                    <div class="grid lg:grid-cols-[.85fr_1.15fr]">
                        <div class="relative overflow-hidden bg-[#103a35] p-7 text-white sm:p-10">
                            <div class="absolute -right-14 -top-16 size-52 rounded-full border-[30px] border-white/5"></div>
                            <div class="relative">
                                <span class="grid size-13 place-items-center rounded-2xl bg-white/10 text-teal-100">
                                    <x-heroicon-o-key class="size-7" />
                                </span>
                                <p class="mt-8 text-xs font-bold uppercase tracking-[0.17em] text-teal-200">Pemulihan kode</p>
                                <h1 class="mt-3 text-3xl font-bold tracking-[-0.05em] sm:text-4xl">Lupa kode pendaftaran?</h1>
                                <p class="mt-4 text-sm leading-7 text-white/65">
                                    Gunakan email dan nomor HP yang sama seperti saat mendaftar. Keduanya harus cocok agar kode dapat ditampilkan.
                                </p>

                                <div class="mt-8 flex items-start gap-3 rounded-2xl border border-white/10 bg-white/5 p-4">
                                    <x-heroicon-o-shield-check class="mt-0.5 size-5 shrink-0 text-teal-200" />
                                    <p class="text-xs leading-6 text-white/60">
                                        Data ini hanya dipakai untuk memverifikasi pendaftaran dan tidak dikirim ke layanan email.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="p-7 sm:p-10">
                            @if (isset($participants))
                                <span class="eyebrow">Kode ditemukan</span>
                                <h2 class="mt-5 text-2xl font-bold tracking-[-0.04em]">
                                    {{ $participants->count() === 1 ? 'Pendaftaranmu berhasil ditemukan.' : $participants->count().' pendaftaran berhasil ditemukan.' }}
                                </h2>
                                <p class="mt-2 text-sm leading-6 text-slate-500">Pilih acara untuk membuka status pendaftaran dan pembayaran.</p>

                                <div class="mt-7 space-y-4">
                                    @foreach ($participants as $participant)
                                        <a href="{{ route('registrations.show', $participant) }}" class="group block rounded-2xl border border-slate-200 p-5 transition hover:-translate-y-0.5 hover:border-teal-300 hover:shadow-lg hover:shadow-teal-900/5">
                                            <div class="flex items-start justify-between gap-5">
                                                <div>
                                                    <p class="text-xs font-bold uppercase tracking-[0.14em] text-teal-700">Kode pendaftaran</p>
                                                    <p class="mt-1 text-xl font-bold tracking-[-0.03em]">{{ $participant->registration_code }}</p>
                                                </div>
                                                <span class="grid size-10 shrink-0 place-items-center rounded-full bg-teal-50 text-teal-700 transition group-hover:bg-teal-700 group-hover:text-white">
                                                    <x-heroicon-o-arrow-up-right class="size-5" />
                                                </span>
                                            </div>
                                            <div class="mt-4 border-t border-slate-100 pt-4">
                                                <p class="text-sm font-bold">{{ $participant->event->title }}</p>
                                                <p class="mt-1 text-xs text-slate-500">
                                                    {{ $participant->event->event_date->translatedFormat('d F Y') }}
                                                    · {{ $participant->registration_status->getLabel() }}
                                                </p>
                                            </div>
                                        </a>
                                    @endforeach
                                </div>

                                <a href="{{ route('registrations.recovery') }}" class="btn-secondary mt-6 w-full">
                                    Cari dengan data lain
                                </a>
                            @else
                                <span class="eyebrow">Verifikasi peserta</span>
                                <h2 class="mt-5 text-2xl font-bold tracking-[-0.04em]">Temukan kembali kodemu.</h2>
                                <p class="mt-2 text-sm leading-6 text-slate-500">Masukkan data persis seperti yang digunakan saat mengisi formulir pendaftaran.</p>

                                @if ($errors->has('recovery'))
                                    <div class="mt-6 flex items-start gap-3 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">
                                        <x-heroicon-o-exclamation-circle class="mt-0.5 size-5 shrink-0" />
                                        <p class="font-semibold">{{ $errors->first('recovery') }}</p>
                                    </div>
                                @endif

                                <form action="{{ route('registrations.recover') }}" method="POST" class="mt-7">
                                    @csrf
                                    <div class="grid gap-5">
                                        <div>
                                            <label for="recovery_email" class="field-label">Email pendaftaran</label>
                                            <input
                                                id="recovery_email"
                                                type="email"
                                                name="email"
                                                class="form-field"
                                                value="{{ old('email') }}"
                                                placeholder="nama@email.com"
                                                autocomplete="email"
                                                required
                                            >
                                            @error('email')
                                                <p class="mt-2 text-xs font-semibold text-rose-600">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <div>
                                            <label for="recovery_phone" class="field-label">Nomor HP / WhatsApp</label>
                                            <input
                                                id="recovery_phone"
                                                type="tel"
                                                name="phone"
                                                class="form-field"
                                                value="{{ old('phone') }}"
                                                placeholder="0812 3456 7890"
                                                autocomplete="tel"
                                                required
                                            >
                                            @error('phone')
                                                <p class="mt-2 text-xs font-semibold text-rose-600">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <button type="submit" class="btn-primary w-full">
                                            Temukan kode pendaftaran
                                            <x-heroicon-o-magnifying-glass class="size-5" />
                                        </button>
                                    </div>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
