<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') - {{ config('app.name', 'Laravel') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@php
    $adminLink = 'block rounded-md px-4 py-2.5 text-sm font-semibold transition';
    $adminMobileLink = 'whitespace-nowrap rounded-md px-3 py-2 text-sm font-semibold transition';
@endphp
<body class="bg-slate-100 font-sans text-slate-900 antialiased">
    <div class="min-h-screen">
        <aside class="fixed inset-y-0 left-0 hidden w-72 border-r border-slate-800 bg-slate-950 text-slate-200 lg:block">
            <div class="flex h-16 items-center border-b border-white/10 px-6">
                <a href="{{ route('admin.dashboard') }}" class="text-lg font-bold text-white">Admin Sekolah</a>
            </div>
            <nav class="space-y-1 p-4">
                <p class="px-4 pb-2 pt-1 text-xs font-semibold uppercase tracking-wide text-slate-500">Menu Utama</p>
                <a href="{{ route('admin.dashboard') }}" class="{{ $adminLink }} {{ request()->routeIs('admin.dashboard') ? 'bg-white text-slate-950' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">Dashboard</a>
                <a href="{{ route('admin.news.index') }}" class="{{ $adminLink }} {{ request()->routeIs('admin.news.*') ? 'bg-white text-slate-950' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">Berita</a>
                <a href="{{ route('admin.announcements.index') }}" class="{{ $adminLink }} {{ request()->routeIs('admin.announcements.*') ? 'bg-white text-slate-950' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">Pengumuman</a>
                <a href="{{ route('admin.teachers.index') }}" class="{{ $adminLink }} {{ request()->routeIs('admin.teachers.*') ? 'bg-white text-slate-950' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">Guru</a>
                <a href="{{ route('admin.galleries.index') }}" class="{{ $adminLink }} {{ request()->routeIs('admin.galleries.*') ? 'bg-white text-slate-950' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">Galeri</a>
                <a href="{{ route('admin.school-profile.edit') }}" class="{{ $adminLink }} {{ request()->routeIs('admin.school-profile.*') ? 'bg-white text-slate-950' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">Profil Sekolah</a>
                <a href="{{ route('admin.contacts.index') }}" class="{{ $adminLink }} {{ request()->routeIs('admin.contacts.*') ? 'bg-white text-slate-950' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">Pesan Kontak</a>
                <form method="POST" action="{{ route('logout') }}" class="pt-3">
                    @csrf
                    <button type="submit" class="w-full rounded-md px-4 py-2.5 text-left text-sm font-semibold text-red-200 transition hover:bg-red-500/10 hover:text-red-100">Logout</button>
                </form>
            </nav>
        </aside>

        <div class="lg:pl-72">
            <header class="sticky top-0 z-30 border-b border-slate-200 bg-white/95 backdrop-blur">
                <div class="flex min-h-16 items-center justify-between px-4 sm:px-6 lg:px-8">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Panel Admin</p>
                        <h1 class="text-xl font-bold text-slate-950">@yield('page_title', 'Dashboard')</h1>
                    </div>
                    <div class="rounded-full bg-slate-100 px-3 py-1.5 text-sm font-medium text-slate-700">{{ auth()->user()->name }}</div>
                </div>
                <nav class="flex gap-2 overflow-x-auto border-t border-slate-100 px-4 py-3 lg:hidden">
                    <a href="{{ route('admin.dashboard') }}" class="{{ $adminMobileLink }} {{ request()->routeIs('admin.dashboard') ? 'bg-slate-950 text-white' : 'bg-slate-100 text-slate-700' }}">Dashboard</a>
                    <a href="{{ route('admin.news.index') }}" class="{{ $adminMobileLink }} {{ request()->routeIs('admin.news.*') ? 'bg-slate-950 text-white' : 'bg-slate-100 text-slate-700' }}">Berita</a>
                    <a href="{{ route('admin.announcements.index') }}" class="{{ $adminMobileLink }} {{ request()->routeIs('admin.announcements.*') ? 'bg-slate-950 text-white' : 'bg-slate-100 text-slate-700' }}">Pengumuman</a>
                    <a href="{{ route('admin.teachers.index') }}" class="{{ $adminMobileLink }} {{ request()->routeIs('admin.teachers.*') ? 'bg-slate-950 text-white' : 'bg-slate-100 text-slate-700' }}">Guru</a>
                    <a href="{{ route('admin.galleries.index') }}" class="{{ $adminMobileLink }} {{ request()->routeIs('admin.galleries.*') ? 'bg-slate-950 text-white' : 'bg-slate-100 text-slate-700' }}">Galeri</a>
                    <a href="{{ route('admin.school-profile.edit') }}" class="{{ $adminMobileLink }} {{ request()->routeIs('admin.school-profile.*') ? 'bg-slate-950 text-white' : 'bg-slate-100 text-slate-700' }}">Profil Sekolah</a>
                    <a href="{{ route('admin.contacts.index') }}" class="{{ $adminMobileLink }} {{ request()->routeIs('admin.contacts.*') ? 'bg-slate-950 text-white' : 'bg-slate-100 text-slate-700' }}">Pesan Kontak</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="whitespace-nowrap rounded-md bg-red-50 px-3 py-2 text-sm font-semibold text-red-600">Logout</button>
                    </form>
                </nav>
            </header>

            <main class="px-4 py-8 sm:px-6 lg:px-8">
                @if (session('success'))
                    <div class="mb-6 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800 shadow-sm">
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('error'))
                    <div class="mb-6 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800 shadow-sm">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>

