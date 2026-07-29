@extends('layouts.app')

@section('title', $event->title.' — CampConnect')
@section('meta_description', \Illuminate\Support\Str::limit($event->description, 150))

@section('content')
    <section class="relative overflow-hidden border-b border-emerald-950/8 bg-[#e2f2eb] py-12 sm:py-18">
        <div class="pointer-events-none absolute -right-28 -top-28 size-96 rounded-full bg-sun/35 blur-3xl"></div>
        <div class="site-container relative">
            <a href="{{ route('home') }}#acara" class="inline-flex items-center gap-2 text-sm font-bold text-teal-800 hover:text-teal-600">
                <x-heroicon-o-arrow-left class="size-4" />
                Kembali ke daftar acara
            </a>

            <div class="relative mt-8 aspect-[16/7] min-h-64 overflow-hidden rounded-[2rem] bg-slate-200 shadow-[0_28px_75px_-42px_rgba(15,35,31,.5)]">
                <img
                    src="{{ $event->image_url }}"
                    alt="Gambar acara {{ $event->title }}"
                    class="absolute inset-0 size-full object-cover"
                >
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/55 via-transparent to-transparent"></div>
                <span class="absolute bottom-5 left-5 rounded-full border border-white/20 bg-slate-950/35 px-4 py-2 text-xs font-bold uppercase tracking-[0.14em] text-white backdrop-blur">
                    {{ $event->category }}
                </span>
            </div>

            <div class="mt-8 grid gap-10 lg:grid-cols-[1fr_.55fr] lg:items-end">
                <div>
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="eyebrow">{{ $event->category }}</span>
                        <span class="rounded-full bg-white/70 px-3 py-2 text-xs font-bold text-slate-600">
                            {{ $remainingSeats }} kursi tersisa
                        </span>
                    </div>
                    <h1 class="mt-6 max-w-4xl text-4xl font-bold leading-[1.08] tracking-[-0.06em] sm:text-6xl">{{ $event->title }}</h1>
                    <p class="mt-6 max-w-3xl text-lg leading-8 text-slate-600">{{ $event->description }}</p>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div class="rounded-2xl bg-white/75 p-5">
                        <x-heroicon-o-calendar-days class="size-5 text-teal-700" />
                        <p class="mt-4 text-sm font-bold">{{ $event->event_date->translatedFormat('d F Y') }}</p>
                        <p class="mt-1 text-xs text-slate-500">{{ $event->event_date->format('H.i') }} WIB</p>
                    </div>
                    <div class="rounded-2xl bg-white/75 p-5">
                        <x-heroicon-o-ticket class="size-5 text-teal-700" />
                        <p class="mt-4 text-sm font-bold">{{ (float) $event->registration_fee === 0.0 ? 'Gratis' : 'Rp '.number_format($event->registration_fee, 0, ',', '.') }}</p>
                        <p class="mt-1 text-xs text-slate-500">per peserta</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-14 sm:py-20">
        <div class="site-container grid gap-8 lg:grid-cols-[.65fr_1fr] lg:items-start">
            <aside class="soft-card p-6 lg:sticky lg:top-26">
                <h2 class="text-lg font-bold tracking-[-0.03em]">Detail acara</h2>
                <dl class="mt-6 space-y-5">
                    <div class="flex gap-4">
                        <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-mint text-teal-deep"><x-heroicon-o-map-pin class="size-5" /></span>
                        <div>
                            <dt class="text-xs font-bold uppercase tracking-[0.12em] text-slate-400">Lokasi</dt>
                            <dd class="mt-1 text-sm font-semibold leading-6">{{ $event->location }}</dd>
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-mint text-teal-deep"><x-heroicon-o-clock class="size-5" /></span>
                        <div>
                            <dt class="text-xs font-bold uppercase tracking-[0.12em] text-slate-400">Jadwal</dt>
                            <dd class="mt-1 text-sm font-semibold leading-6">{{ $event->event_date->translatedFormat('l, d F Y') }} · {{ $event->event_date->format('H.i') }} WIB</dd>
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-mint text-teal-deep"><x-heroicon-o-calendar-date-range class="size-5" /></span>
                        <div>
                            <dt class="text-xs font-bold uppercase tracking-[0.12em] text-slate-400">Batas daftar</dt>
                            <dd class="mt-1 text-sm font-semibold leading-6">{{ $event->registration_deadline?->translatedFormat('d F Y, H.i') ?? 'Selama kuota tersedia' }}</dd>
                        </div>
                    </div>
                </dl>

                <div class="mt-7 rounded-2xl bg-amber-50 p-4 text-sm leading-6 text-amber-900">
                    <p class="font-bold">Yang perlu disiapkan</p>
                    <p class="mt-1 text-amber-800/80">Email aktif, nomor HP, dan bukti pembayaran JPG/PNG/PDF maksimal 5 MB.</p>
                </div>
            </aside>

            <div class="soft-card p-6 sm:p-9">
                <div class="flex items-start justify-between gap-6">
                    <div>
                        <span class="eyebrow">Form pendaftaran</span>
                        <h2 class="mt-4 text-3xl font-bold tracking-[-0.045em]">Amankan kursimu.</h2>
                        <p class="mt-2 text-sm leading-6 text-slate-500">Isi data dengan benar. Kode pendaftaran akan dibuat otomatis.</p>
                    </div>
                    <span class="hidden size-12 place-items-center rounded-2xl bg-teal-deep text-white sm:grid">
                        <x-heroicon-o-pencil-square class="size-6" />
                    </span>
                </div>

                @if ($errors->has('registration'))
                    <div class="mt-6 rounded-2xl border border-rose-200 bg-rose-50 px-5 py-4 text-sm font-semibold text-rose-700">
                        {{ $errors->first('registration') }}
                    </div>
                @endif

                @if ($errors->any() && ! $errors->has('registration'))
                    <div class="mt-6 rounded-2xl border border-rose-200 bg-rose-50 px-5 py-4 text-sm text-rose-700">
                        <p class="font-bold">Periksa kembali data berikut:</p>
                        <ul class="mt-2 list-disc space-y-1 pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('seminars.register', $event) }}" method="POST" class="mt-8 grid gap-5 sm:grid-cols-2">
                    @csrf
                    <div class="sm:col-span-2">
                        <label for="name" class="field-label">Nama lengkap</label>
                        <input id="name" name="name" class="form-field" value="{{ old('name') }}" autocomplete="name" placeholder="Nama sesuai identitas" required>
                    </div>
                    <div>
                        <label for="email" class="field-label">Email aktif</label>
                        <input id="email" type="email" name="email" class="form-field" value="{{ old('email') }}" autocomplete="email" placeholder="nama@email.com" required>
                    </div>
                    <div>
                        <label for="phone" class="field-label">Nomor HP / WhatsApp</label>
                        <input id="phone" name="phone" class="form-field" value="{{ old('phone') }}" autocomplete="tel" placeholder="08xxxxxxxxxx" required>
                    </div>
                    <div class="sm:col-span-2">
                        <label for="institution" class="field-label">Asal institusi</label>
                        <input id="institution" name="institution" class="form-field" value="{{ old('institution') }}" placeholder="Universitas / sekolah / instansi" required>
                    </div>

                    <label class="sm:col-span-2 flex items-start gap-3 rounded-2xl bg-slate-50 p-4 text-sm leading-6 text-slate-600">
                        <input type="checkbox" required class="mt-1 size-4 rounded border-slate-300 text-teal-700 focus:ring-teal-500">
                        <span>Saya memastikan data sudah benar dan menyetujui data ini digunakan untuk keperluan penyelenggaraan acara.</span>
                    </label>

                    <div class="sm:col-span-2 flex flex-col gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:items-center sm:justify-between">
                        <p class="text-xs leading-5 text-slate-400">Pendaftaran diamankan dengan validasi Laravel dan session terenkripsi.</p>
                        <button type="submit" class="btn-primary">
                            Daftar sekarang
                            <x-heroicon-o-arrow-right class="size-5" />
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
