@extends('frontend.layouts.app')

@section('title', 'Beranda')

@section('content')
    <section class="bg-slate-950 text-white">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 py-14 sm:px-6 lg:grid-cols-2 lg:items-center lg:px-8">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wide text-slate-300">Website Profil Sekolah</p>
                <h1 class="mt-4 text-4xl font-bold leading-tight sm:text-5xl">{{ $profile?->school_name ?? $profile?->name ?? 'Nama Sekolah' }}</h1>
                <p class="mt-5 text-lg text-slate-200">
                    {{ str(strip_tags($profile?->headmaster_message ?? $profile?->description ?? 'Selamat datang di website profil sekolah. Temukan informasi terbaru seputar profil, akademik, berita, pengumuman, guru, galeri, dan kontak sekolah.'))->limit(180) }}
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('profile.index') }}" class="rounded-md bg-white px-4 py-2 text-sm font-semibold text-slate-900 hover:bg-slate-100">Profil Sekolah</a>
                    <a href="{{ route('contact.index') }}" class="rounded-md border border-white/40 px-4 py-2 text-sm font-semibold text-white hover:bg-white/10">Kontak</a>
                </div>
            </div>

            <div>
                @if ($profile?->school_photo)
                    <img src="{{ asset('storage/'.$profile->school_photo) }}" alt="{{ $profile->school_name ?? $profile->name }}" class="h-80 w-full rounded-lg object-cover shadow-lg">
                @else
                    <div class="flex h-80 w-full items-center justify-center rounded-lg bg-white/10 text-sm font-medium text-slate-300">Foto sekolah belum tersedia</div>
                @endif
            </div>
        </div>
    </section>

    <section class="mx-auto grid max-w-7xl gap-6 px-4 py-10 sm:px-6 lg:grid-cols-3 lg:px-8">
        <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm lg:col-span-2">
            <h2 class="text-2xl font-bold text-slate-900">Profil Sekolah</h2>
            <dl class="mt-5 grid gap-4 text-sm sm:grid-cols-2">
                <div><dt class="font-semibold text-slate-900">Nama Sekolah</dt><dd class="mt-1 text-slate-600">{{ $profile?->school_name ?? $profile?->name ?? '-' }}</dd></div>
                <div><dt class="font-semibold text-slate-900">NPSN</dt><dd class="mt-1 text-slate-600">{{ $profile?->npsn ?? '-' }}</dd></div>
                <div class="sm:col-span-2"><dt class="font-semibold text-slate-900">Alamat</dt><dd class="mt-1 text-slate-600">{{ $profile?->address ?? '-' }}</dd></div>
            </dl>
            <p class="mt-5 text-slate-700">{{ str(strip_tags($profile?->headmaster_message ?? 'Belum ada sambutan kepala sekolah.'))->limit(220) }}</p>
            <a href="{{ route('profile.index') }}" class="mt-5 inline-flex rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">Lihat Profil</a>
        </div>

        <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-2xl font-bold text-slate-900">Kontak Sekolah</h2>
            <dl class="mt-5 space-y-4 text-sm">
                <div><dt class="font-semibold text-slate-900">Alamat</dt><dd class="mt-1 text-slate-600">{{ $profile?->address ?? '-' }}</dd></div>
                <div><dt class="font-semibold text-slate-900">Email</dt><dd class="mt-1 text-slate-600">{{ $profile?->email ?? '-' }}</dd></div>
                <div><dt class="font-semibold text-slate-900">Telepon</dt><dd class="mt-1 text-slate-600">{{ $profile?->phone ?? '-' }}</dd></div>
            </dl>
            <a href="{{ route('contact.index') }}" class="mt-5 inline-flex rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Hubungi Kami</a>
        </div>
    </section>

    <section class="bg-slate-50">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
            <div class="mb-6 flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
                <div>
                    <h2 class="text-2xl font-bold text-slate-900">Berita Terbaru</h2>
                    <p class="mt-2 text-slate-600">Kabar terbaru dari sekolah.</p>
                </div>
                <a href="{{ route('news.index') }}" class="text-sm font-semibold text-slate-900 hover:text-slate-700">Lihat semua berita</a>
            </div>

            <div class="grid gap-6 md:grid-cols-3">
                @forelse ($latestNews as $news)
                    <article class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                        @if ($news->image)
                            <img src="{{ asset('storage/'.$news->image) }}" alt="{{ $news->title }}" class="h-44 w-full object-cover">
                        @else
                            <div class="flex h-44 items-center justify-center bg-slate-100 text-sm font-medium text-slate-500">Berita Sekolah</div>
                        @endif
                        <div class="p-5">
                            <p class="text-sm text-slate-500">{{ $news->published_at?->format('d M Y') }}</p>
                            <h3 class="mt-2 text-lg font-semibold text-slate-900"><a href="{{ route('news.show', $news->slug) }}" class="hover:text-slate-700">{{ $news->title }}</a></h3>
                            <p class="mt-3 text-sm text-slate-600">{{ str(strip_tags($news->content))->limit(120) }}</p>
                        </div>
                    </article>
                @empty
                    <div class="rounded-lg border border-slate-200 bg-white p-8 text-center text-slate-500 md:col-span-3">Belum ada berita.</div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="mb-6 flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
            <div>
                <h2 class="text-2xl font-bold text-slate-900">Pengumuman Terbaru</h2>
                <p class="mt-2 text-slate-600">Informasi resmi sekolah.</p>
            </div>
            <a href="{{ route('announcements.index') }}" class="text-sm font-semibold text-slate-900 hover:text-slate-700">Lihat semua pengumuman</a>
        </div>

        <div class="grid gap-4 md:grid-cols-3">
            @forelse ($latestAnnouncements as $announcement)
                <article class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm text-slate-500">{{ $announcement->published_at?->format('d M Y') }}</p>
                    <h3 class="mt-2 text-lg font-semibold text-slate-900"><a href="{{ route('announcements.show', $announcement->slug) }}" class="hover:text-slate-700">{{ $announcement->title }}</a></h3>
                    <p class="mt-3 text-sm text-slate-600">{{ str(strip_tags($announcement->content))->limit(120) }}</p>
                </article>
            @empty
                <div class="rounded-lg border border-slate-200 bg-white p-8 text-center text-slate-500 md:col-span-3">Belum ada pengumuman.</div>
            @endforelse
        </div>
    </section>

    <section class="bg-slate-50">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
            <div class="mb-6 flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
                <div>
                    <h2 class="text-2xl font-bold text-slate-900">Guru</h2>
                    <p class="mt-2 text-slate-600">Tenaga pendidik aktif di sekolah.</p>
                </div>
                <a href="{{ route('teachers.index') }}" class="text-sm font-semibold text-slate-900 hover:text-slate-700">Lihat semua guru</a>
            </div>

            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @forelse ($teachers as $teacher)
                    <article class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                        @if ($teacher->photo)
                            <img src="{{ asset('storage/'.$teacher->photo) }}" alt="{{ $teacher->name }}" class="h-56 w-full object-cover">
                        @else
                            <div class="flex h-56 items-center justify-center bg-slate-100 text-4xl font-bold text-slate-500">{{ str($teacher->name)->substr(0, 1) }}</div>
                        @endif
                        <div class="p-5">
                            <h3 class="text-lg font-semibold text-slate-900">{{ $teacher->name }}</h3>
                            <p class="mt-2 text-sm text-slate-600">{{ $teacher->position ?? 'Guru' }}</p>
                            <p class="mt-1 text-sm font-medium text-slate-900">{{ $teacher->subject ?? '-' }}</p>
                        </div>
                    </article>
                @empty
                    <div class="rounded-lg border border-slate-200 bg-white p-8 text-center text-slate-500 sm:col-span-2 lg:col-span-4">Belum ada data guru.</div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="mb-6 flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
            <div>
                <h2 class="text-2xl font-bold text-slate-900">Galeri Terbaru</h2>
                <p class="mt-2 text-slate-600">Dokumentasi kegiatan sekolah.</p>
            </div>
            <a href="{{ route('galleries.index') }}" class="text-sm font-semibold text-slate-900 hover:text-slate-700">Lihat semua galeri</a>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($galleries as $gallery)
                <article class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                    <img src="{{ asset('storage/'.$gallery->image) }}" alt="{{ $gallery->title }}" class="h-48 w-full object-cover">
                    <div class="p-4">
                        <p class="text-sm text-slate-500">{{ $gallery->event_date?->format('d M Y') ?? $gallery->created_at->format('d M Y') }}</p>
                        <h3 class="mt-2 font-semibold text-slate-900">{{ $gallery->title }}</h3>
                    </div>
                </article>
            @empty
                <div class="rounded-lg border border-slate-200 bg-white p-8 text-center text-slate-500 sm:col-span-2 lg:col-span-3">Belum ada galeri.</div>
            @endforelse
        </div>
    </section>
@endsection

