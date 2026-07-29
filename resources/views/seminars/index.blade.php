@extends('layouts.app')

@section('title', 'CampConnect — Temukan Ruang untuk Bertumbuh')

@section('content')
    <section class="relative overflow-hidden pb-22 pt-12 sm:pt-18">
        <div class="pointer-events-none absolute -left-28 top-10 size-80 rounded-full bg-teal-200/35 blur-3xl"></div>
        <div class="pointer-events-none absolute -right-36 bottom-0 size-96 rounded-full bg-amber-200/35 blur-3xl"></div>

        <div class="site-container relative grid items-center gap-14 lg:grid-cols-[1.05fr_.95fr]">
            <div>
                <span class="eyebrow">
                    <span class="size-2 rounded-full bg-teal-500"></span>
                    Ruang belajar di luar kelas
                </span>

                <h1 class="mt-7 max-w-3xl text-5xl font-bold leading-[1.02] tracking-[-0.065em] text-ink sm:text-6xl lg:text-7xl">
                    Temukan ruang untuk
                    <span class="relative inline-block text-teal-deep">
                        bertumbuh.
                        <span class="absolute -bottom-1 left-1 h-2 w-full -rotate-1 rounded-full bg-sun/60 -z-10"></span>
                    </span>
                </h1>

                <p class="mt-6 max-w-xl text-lg leading-8 text-slate-600">
                    Seminar, workshop, dan pelatihan pilihan kampus—dikurasi agar setiap pertemuan membawa ide baru, koneksi baru, dan langkah baru.
                </p>

                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <a href="#acara" class="btn-primary">
                        Lihat acara terdekat
                        <x-heroicon-o-arrow-down-right class="size-5" />
                    </a>
                    <a href="#cek-status" class="btn-secondary">
                        <x-heroicon-o-magnifying-glass class="size-5" />
                        Cek status pendaftaran
                    </a>
                </div>

                <div class="mt-10 flex flex-wrap items-center gap-x-8 gap-y-4 border-t border-emerald-950/10 pt-7">
                    <div>
                        <p class="text-2xl font-bold tracking-[-0.04em]">{{ $eventCount }}+</p>
                        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Acara pilihan</p>
                    </div>
                    <div class="h-10 w-px bg-emerald-950/10"></div>
                    <div>
                        <p class="text-2xl font-bold tracking-[-0.04em]">{{ number_format($participantCount) }}+</p>
                        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Pendaftar aktif</p>
                    </div>
                    <div class="h-10 w-px bg-emerald-950/10"></div>
                    <div class="flex -space-x-2" aria-label="Komunitas mahasiswa">
                        @foreach (['S', 'A', 'R', 'N'] as $initial)
                            <span class="grid size-9 place-items-center rounded-full border-2 border-paper bg-teal-100 text-xs font-bold text-teal-800">{{ $initial }}</span>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="relative mx-auto w-full max-w-xl lg:mr-0">
                <div class="absolute -left-3 top-10 h-[82%] w-[92%] -rotate-3 rounded-[2.25rem] bg-coral/85"></div>
                <div class="absolute -right-3 bottom-7 h-[84%] w-[92%] rotate-3 rounded-[2.25rem] bg-sun/85"></div>

                <div class="floating-card relative overflow-hidden rounded-[2rem] bg-[#103a35] p-4 text-white shadow-2xl shadow-teal-950/25">
                    <div class="relative min-h-[480px] overflow-hidden rounded-[1.45rem] bg-[#103a35] p-7 sm:p-9">
                        @if ($featuredEvent)
                            <img
                                src="{{ $featuredEvent->image_url }}"
                                alt="Gambar acara {{ $featuredEvent->title }}"
                                class="absolute inset-0 size-full object-cover"
                            >
                            <div class="absolute inset-0 bg-gradient-to-t from-[#071d1b] via-[#0b2421]/78 to-[#0b2421]/30"></div>
                        @endif
                        <div class="absolute -right-18 -top-20 size-60 rounded-full border-[34px] border-white/8"></div>
                        <div class="absolute -bottom-24 -left-20 size-64 rounded-full bg-coral/20 blur-2xl"></div>

                        <div class="relative flex items-center justify-between">
                            <span class="rounded-full border border-white/15 bg-white/10 px-3 py-1.5 text-xs font-bold uppercase tracking-[0.15em]">
                                Featured
                            </span>
                            <span class="grid size-11 place-items-center rounded-full bg-white text-teal-deep">
                                <x-heroicon-o-arrow-up-right class="size-5" />
                            </span>
                        </div>

                        @if ($featuredEvent)
                            <div class="relative mt-20">
                                <p class="text-sm font-semibold text-teal-200">{{ $featuredEvent->category }} pilihan bulan ini</p>
                                <h2 class="mt-3 max-w-md text-3xl font-bold leading-tight tracking-[-0.045em] sm:text-4xl">
                                    {{ $featuredEvent->title }}
                                </h2>

                                <div class="mt-8 grid gap-3 sm:grid-cols-2">
                                    <div class="rounded-2xl border border-white/10 bg-white/8 p-4 backdrop-blur">
                                        <x-heroicon-o-calendar-days class="size-5 text-teal-200" />
                                        <p class="mt-3 text-sm font-semibold">{{ $featuredEvent->event_date->translatedFormat('d F Y') }}</p>
                                        <p class="text-xs text-white/55">{{ $featuredEvent->event_date->format('H.i') }} WIB</p>
                                    </div>
                                    <div class="rounded-2xl border border-white/10 bg-white/8 p-4 backdrop-blur">
                                        <x-heroicon-o-map-pin class="size-5 text-teal-200" />
                                        <p class="mt-3 line-clamp-1 text-sm font-semibold">{{ $featuredEvent->location }}</p>
                                        <p class="text-xs text-white/55">{{ $featuredEvent->quota }} kursi tersedia</p>
                                    </div>
                                </div>

                                <a href="{{ route('seminars.show', $featuredEvent) }}" class="mt-6 inline-flex items-center gap-2 text-sm font-bold text-white hover:text-teal-200">
                                    Lihat detail dan daftar
                                    <x-heroicon-o-arrow-right class="size-4" />
                                </a>
                            </div>
                        @else
                            <div class="relative mt-28">
                                <p class="text-sm font-semibold text-teal-200">Program baru segera hadir</p>
                                <h2 class="mt-3 text-4xl font-bold tracking-[-0.045em]">Sampai jumpa di ruang inspirasi berikutnya.</h2>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="acara" class="bg-white/65 py-22">
        <div class="site-container">
            <div class="flex flex-col gap-5 md:flex-row md:items-end md:justify-between">
                <div>
                    <span class="eyebrow">Agenda terdekat</span>
                    <h2 class="mt-5 text-4xl font-bold tracking-[-0.055em] sm:text-5xl">Pilih ruang belajarmu.</h2>
                </div>
                <p class="max-w-md text-sm leading-7 text-slate-500">
                    Setiap acara dirancang untuk memberi pengalaman yang relevan, praktis, dan dekat dengan perjalanan mahasiswa.
                </p>
            </div>

            <div class="mt-10 grid gap-6 lg:grid-cols-3">
                @forelse ($events as $index => $event)
                    @php
                        $palette = match ($index % 3) {
                            0 => ['icon' => 'bg-teal-700'],
                            1 => ['icon' => 'bg-amber-500'],
                            default => ['icon' => 'bg-indigo-600'],
                        };
                    @endphp
                    <article class="group overflow-hidden rounded-[1.75rem] border border-slate-200/70 bg-white shadow-[0_24px_70px_-48px_rgba(15,35,31,.38)] transition duration-300 hover:-translate-y-1 hover:shadow-[0_28px_75px_-42px_rgba(15,35,31,.48)]">
                        <div class="relative min-h-56 overflow-hidden bg-slate-200 p-6">
                            <img
                                src="{{ $event->image_url }}"
                                alt="Gambar acara {{ $event->title }}"
                                loading="lazy"
                                class="absolute inset-0 size-full object-cover transition duration-500 group-hover:scale-105"
                            >
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-slate-950/15 to-slate-950/25"></div>
                            <div class="relative flex items-start justify-between gap-4">
                                <span class="rounded-full bg-white/90 px-3 py-1.5 text-[11px] font-bold uppercase tracking-[0.14em] text-slate-700 backdrop-blur">
                                    {{ $event->category }}
                                </span>
                                <span class="{{ $palette['icon'] }} grid size-11 place-items-center rounded-full text-white shadow-lg">
                                    <x-heroicon-o-light-bulb class="size-5" />
                                </span>
                            </div>
                            <div class="relative mt-14 flex items-end justify-between gap-5 text-white">
                                <div>
                                    <p class="text-4xl font-bold tracking-[-0.06em]">{{ $event->event_date->format('d') }}</p>
                                    <p class="text-xs font-bold uppercase tracking-[0.16em] text-white/75">{{ $event->event_date->translatedFormat('M Y') }}</p>
                                </div>
                                <p class="rounded-full border border-white/15 bg-slate-950/35 px-3 py-2 text-xs font-semibold text-white backdrop-blur">{{ $event->event_date->format('H.i') }} WIB</p>
                            </div>
                        </div>

                        <div class="p-6">
                            <h3 class="min-h-14 text-xl font-bold leading-7 tracking-[-0.03em] text-ink">{{ $event->title }}</h3>
                            <div class="mt-5 space-y-3 text-sm text-slate-500">
                                <p class="flex items-center gap-2.5">
                                    <x-heroicon-o-map-pin class="size-4 shrink-0 text-teal-700" />
                                    <span class="line-clamp-1">{{ $event->location }}</span>
                                </p>
                                <p class="flex items-center gap-2.5">
                                    <x-heroicon-o-user-group class="size-4 shrink-0 text-teal-700" />
                                    {{ $event->participants_count }} terdaftar · {{ max($event->quota - $event->participants_count, 0) }} kursi tersisa
                                </p>
                            </div>

                            <div class="mt-6 flex items-center justify-between border-t border-slate-100 pt-5">
                                <div>
                                    <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Kontribusi</p>
                                    <p class="font-bold text-ink">
                                        {{ (float) $event->registration_fee === 0.0 ? 'Gratis' : 'Rp '.number_format($event->registration_fee, 0, ',', '.') }}
                                    </p>
                                </div>
                                <a href="{{ route('seminars.show', $event) }}" class="grid size-11 place-items-center rounded-full border border-slate-200 text-slate-700 transition group-hover:border-teal-700 group-hover:bg-teal-700 group-hover:text-white" aria-label="Lihat {{ $event->title }}">
                                    <x-heroicon-o-arrow-up-right class="size-5" />
                                </a>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="soft-card col-span-full p-12 text-center">
                        <x-heroicon-o-calendar-days class="mx-auto size-10 text-teal-700" />
                        <h3 class="mt-4 text-xl font-bold">Belum ada acara yang dipublikasikan.</h3>
                        <p class="mt-2 text-slate-500">Silakan kembali lagi—agenda baru sedang kami siapkan.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section id="cara-kerja" class="py-22">
        <div class="site-container">
            <div class="mx-auto max-w-2xl text-center">
                <span class="eyebrow">Sederhana dari awal</span>
                <h2 class="mt-5 text-4xl font-bold tracking-[-0.055em] sm:text-5xl">Tiga langkah, satu pengalaman.</h2>
                <p class="mt-4 leading-7 text-slate-500">Kami membuat proses pendaftaran tetap ringkas agar kamu bisa fokus pada pengalaman belajarnya.</p>
            </div>

            <div class="relative mt-12 grid gap-5 md:grid-cols-3">
                <div class="absolute left-[17%] right-[17%] top-10 hidden border-t-2 border-dashed border-teal-200 md:block"></div>
                @foreach ([
                    ['01', 'Pilih acara', 'Temukan seminar atau workshop yang paling relevan dengan minatmu.', 'calendar-days'],
                    ['02', 'Isi pendaftaran', 'Lengkapi data diri. Kode pendaftaran langsung tersedia setelah tersimpan.', 'pencil-square'],
                    ['03', 'Unggah & pantau', 'Kirim bukti pembayaran dan cek status verifikasi kapan saja.', 'check-badge'],
                ] as [$number, $title, $description, $icon])
                    <div class="relative rounded-[1.6rem] border border-emerald-950/8 bg-white p-7">
                        <div class="flex items-center justify-between">
                            <span class="grid size-12 place-items-center rounded-2xl bg-mint text-teal-deep">
                                <x-dynamic-component :component="'heroicon-o-'.$icon" class="size-6" />
                            </span>
                            <span class="text-4xl font-bold tracking-[-0.08em] text-teal-900/8">{{ $number }}</span>
                        </div>
                        <h3 class="mt-7 text-xl font-bold tracking-[-0.03em]">{{ $title }}</h3>
                        <p class="mt-3 text-sm leading-6 text-slate-500">{{ $description }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="cek-status" class="pb-24 pt-4">
        <div class="site-container">
            <div class="relative overflow-hidden rounded-[2rem] bg-[#103a35] px-6 py-10 text-white sm:px-10 lg:grid lg:grid-cols-[1fr_.9fr] lg:items-center lg:gap-16 lg:px-14 lg:py-14">
                <div class="absolute -right-20 -top-24 size-72 rounded-full border-[42px] border-white/5"></div>
                <div class="relative">
                    <span class="inline-flex rounded-full bg-white/10 px-3 py-1.5 text-xs font-bold uppercase tracking-[0.14em] text-teal-100">Sudah mendaftar?</span>
                    <h2 class="mt-5 text-3xl font-bold tracking-[-0.05em] sm:text-4xl">Pantau perjalanan pendaftaranmu.</h2>
                    <p class="mt-4 max-w-lg leading-7 text-white/65">Masukkan kode pendaftaran dan email untuk melihat status peserta, pembayaran, dan catatan dari admin.</p>
                </div>

                <form action="{{ route('registrations.lookup') }}" method="POST" class="relative mt-8 rounded-2xl bg-white p-5 text-ink shadow-2xl lg:mt-0">
                    @csrf
                    @if ($errors->has('lookup'))
                        <p class="mb-4 rounded-xl bg-rose-50 px-4 py-3 text-sm font-semibold text-rose-700">{{ $errors->first('lookup') }}</p>
                    @endif
                    <div class="grid gap-4">
                        <div>
                            <div class="mb-1.5 flex items-center justify-between gap-4">
                                <label for="registration_code" class="field-label !mb-0">Kode pendaftaran</label>
                                <a href="{{ route('registrations.recovery') }}" class="text-xs font-bold text-teal-700 transition hover:text-teal-900">
                                    Lupa kode?
                                </a>
                            </div>
                            <input id="registration_code" name="registration_code" class="form-field uppercase" value="{{ old('registration_code') }}" placeholder="SMR-XXXXXXXX" required>
                        </div>
                        <div>
                            <label for="lookup_email" class="field-label">Email</label>
                            <input id="lookup_email" type="email" name="email" class="form-field" value="{{ old('email') }}" placeholder="nama@email.com" required>
                        </div>
                        <button class="btn-primary w-full" type="submit">
                            Cek status sekarang
                            <x-heroicon-o-arrow-right class="size-5" />
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
