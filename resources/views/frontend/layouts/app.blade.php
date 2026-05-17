<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Website Sekolah') - {{ config('app.name', 'Laravel') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@php
    $siteProfile = null;
    try {
        $siteProfile = \Illuminate\Support\Facades\Schema::hasTable('school_profiles')
            ? \App\Models\SchoolProfile::first()
            : null;
    } catch (\Throwable $e) {
        $siteProfile = null;
    }

    $schoolName = $siteProfile?->school_name ?? $siteProfile?->name ?? 'Website Sekolah';
    $navLink = 'whitespace-nowrap rounded-md px-3 py-2 transition';
@endphp
<body class="bg-white font-sans text-slate-900 antialiased">
    <div class="min-h-screen bg-white">
        <header class="sticky top-0 z-40 border-b border-slate-200 bg-white/95 backdrop-blur">
            <div class="site-container flex flex-col gap-3 py-4 lg:flex-row lg:items-center lg:justify-between">
                <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-3">
                    @if ($siteProfile?->logo)
                        <img src="{{ asset('storage/'.$siteProfile->logo) }}" alt="{{ $schoolName }}" class="h-10 w-10 rounded-md object-contain">
                    @else
                        <span class="flex h-10 w-10 items-center justify-center rounded-md bg-slate-950 text-sm font-bold text-white">S</span>
                    @endif
                    <span class="truncate text-lg font-bold text-slate-950">{{ $schoolName }}</span>
                </a>
                <nav class="-mx-1 flex gap-1 overflow-x-auto px-1 pb-1 text-sm font-medium text-slate-700 lg:mx-0 lg:flex-wrap lg:justify-end lg:overflow-visible lg:pb-0">
                    <a href="{{ route('home') }}" class="{{ $navLink }} {{ request()->routeIs('home') ? 'bg-slate-950 text-white' : 'hover:bg-slate-100' }}">Beranda</a>
                    <a href="{{ route('profile.index') }}" class="{{ $navLink }} {{ request()->routeIs('profile.index') ? 'bg-slate-950 text-white' : 'hover:bg-slate-100' }}">Profil Sekolah</a>
                    <a href="{{ route('profile.vision-mission') }}" class="{{ $navLink }} {{ request()->routeIs('profile.vision-mission') ? 'bg-slate-950 text-white' : 'hover:bg-slate-100' }}">Visi Misi</a>
                    <a href="{{ route('academic.index') }}" class="{{ $navLink }} {{ request()->routeIs('academic.*') ? 'bg-slate-950 text-white' : 'hover:bg-slate-100' }}">Akademik</a>
                    <a href="{{ route('news.index') }}" class="{{ $navLink }} {{ request()->routeIs('news.*') ? 'bg-slate-950 text-white' : 'hover:bg-slate-100' }}">Berita</a>
                    <a href="{{ route('announcements.index') }}" class="{{ $navLink }} {{ request()->routeIs('announcements.*') ? 'bg-slate-950 text-white' : 'hover:bg-slate-100' }}">Pengumuman</a>
                    <a href="{{ route('teachers.index') }}" class="{{ $navLink }} {{ request()->routeIs('teachers.*') ? 'bg-slate-950 text-white' : 'hover:bg-slate-100' }}">Guru</a>
                    <a href="{{ route('galleries.index') }}" class="{{ $navLink }} {{ request()->routeIs('galleries.*') ? 'bg-slate-950 text-white' : 'hover:bg-slate-100' }}">Galeri</a>
                    <a href="{{ route('contact.index') }}" class="{{ $navLink }} {{ request()->routeIs('contact.*') ? 'bg-slate-950 text-white' : 'hover:bg-slate-100' }}">Kontak</a>
                </nav>
            </div>
        </header>

        <main>
            @yield('content')
        </main>

        <footer class="border-t border-slate-200 bg-slate-950 text-slate-200">
            <div class="site-container grid gap-8 py-10 md:grid-cols-3">
                <div>
                    <h2 class="text-lg font-bold text-white">{{ $schoolName }}</h2>
                    <p class="mt-3 text-sm leading-6 text-slate-300">Website resmi sekolah untuk informasi profil, akademik, berita, pengumuman, guru, galeri, dan kontak.</p>
                </div>
                <div>
                    <h3 class="text-sm font-semibold uppercase tracking-wide text-white">Kontak</h3>
                    <dl class="mt-3 space-y-2 text-sm text-slate-300">
                        <div><dt class="sr-only">Alamat</dt><dd>{{ $siteProfile?->address ?? '-' }}</dd></div>
                        <div><dt class="sr-only">Email</dt><dd>{{ $siteProfile?->email ?? '-' }}</dd></div>
                        <div><dt class="sr-only">Telepon</dt><dd>{{ $siteProfile?->phone ?? '-' }}</dd></div>
                    </dl>
                </div>
                <div class="md:text-right">
                    <h3 class="text-sm font-semibold uppercase tracking-wide text-white">Navigasi</h3>
                    <div class="mt-3 flex flex-wrap gap-3 text-sm md:justify-end">
                        <a href="{{ route('profile.index') }}" class="hover:text-white">Profil</a>
                        <a href="{{ route('news.index') }}" class="hover:text-white">Berita</a>
                        <a href="{{ route('contact.index') }}" class="hover:text-white">Kontak</a>
                    </div>
                </div>
            </div>
            <div class="border-t border-white/10 py-4">
                <div class="site-container text-sm text-slate-400">&copy; {{ date('Y') }} {{ $schoolName }}. All rights reserved.</div>
            </div>
        </footer>
    </div>
</body>
</html>
