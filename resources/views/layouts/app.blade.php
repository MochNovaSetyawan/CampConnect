<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#0c625b">
        <meta
            name="description"
            content="@yield('meta_description', 'Temukan dan daftar seminar, workshop, serta pelatihan kampus dengan mudah.')"
        >

        <title>@yield('title', 'CampConnect')</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @stack('head')
    </head>
    <body class="min-h-screen antialiased">
        <header class="sticky top-0 z-50 border-b border-emerald-950/5 bg-[#f5f7f3]/90 backdrop-blur-xl">
            <div class="site-container flex h-18 items-center justify-between gap-6">
                <a href="{{ route('home') }}" class="group" aria-label="CampConnect">
                    <x-brand-logo class="transition-transform group-hover:-rotate-1" />
                </a>

                <nav class="hidden items-center gap-7 text-sm font-semibold text-slate-600 md:flex" aria-label="Navigasi utama">
                    <a href="{{ route('home') }}#acara" class="transition hover:text-teal-700">Acara</a>
                    <a href="{{ route('home') }}#cara-kerja" class="transition hover:text-teal-700">Cara kerja</a>
                    <a href="{{ route('home') }}#cek-status" class="transition hover:text-teal-700">Cek status</a>
                </nav>

                <div class="hidden items-center gap-3 md:flex">
                    <a href="{{ route('home') }}#cek-status" class="btn-secondary !px-4 !py-2.5 text-sm">
                        Cek pendaftaran
                    </a>
                    <a href="{{ route('home') }}#acara" class="btn-primary !px-4 !py-2.5 text-sm">
                        Jelajahi acara
                    </a>
                </div>

                <details class="relative md:hidden">
                    <summary class="grid size-10 cursor-pointer list-none place-items-center rounded-xl border border-slate-200 bg-white text-slate-700">
                        <span class="sr-only">Buka menu</span>
                        <x-heroicon-o-bars-3 class="size-5" />
                    </summary>
                    <div class="absolute right-0 top-13 w-56 rounded-2xl border border-slate-200 bg-white p-2 shadow-xl">
                        <a href="{{ route('home') }}#acara" class="block rounded-xl px-4 py-3 text-sm font-semibold hover:bg-emerald-50">Acara</a>
                        <a href="{{ route('home') }}#cara-kerja" class="block rounded-xl px-4 py-3 text-sm font-semibold hover:bg-emerald-50">Cara kerja</a>
                        <a href="{{ route('home') }}#cek-status" class="block rounded-xl px-4 py-3 text-sm font-semibold hover:bg-emerald-50">Cek status</a>
                        <a href="{{ url('/admin') }}" class="mt-1 block rounded-xl bg-slate-950 px-4 py-3 text-sm font-semibold text-white">Admin</a>
                    </div>
                </details>
            </div>
        </header>

        <main>
            @yield('content')
        </main>

        <footer class="border-t border-emerald-950/8 bg-[#edf2ee] py-10">
            <div class="site-container flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
                <div>
                    <x-brand-logo compact />
                    <p class="mt-2 text-xs text-slate-500">Ruang bertemu, belajar, dan tumbuh.</p>
                </div>
                <p class="text-sm text-slate-500">
                    © {{ now()->year }} CampConnect · Dibangun dengan Laravel & Filament.
                </p>
                <a href="{{ url('/admin') }}" class="text-sm font-semibold text-teal-800 hover:text-teal-600">
                    Masuk sebagai admin
                </a>
            </div>
        </footer>
    </body>
</html>
