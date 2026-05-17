@extends('frontend.layouts.app')

@section('title', 'Pengumuman')

@section('content')
    <section class="bg-slate-50">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <h1 class="text-3xl font-bold text-slate-900">Pengumuman Sekolah</h1>
                <p class="mt-3 text-slate-600">Informasi resmi dan pemberitahuan terbaru dari sekolah.</p>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="space-y-4">
            @forelse ($announcements as $item)
                <article class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                    <p class="text-sm text-slate-500">{{ $item->published_at?->format('d M Y') }}</p>
                    <h2 class="mt-2 text-xl font-semibold text-slate-900">
                        <a href="{{ route('announcements.show', $item->slug) }}" class="hover:text-slate-700">{{ $item->title }}</a>
                    </h2>
                    <p class="mt-3 text-sm text-slate-600">{{ str($item->content)->limit(180) }}</p>
                    <div class="mt-4 flex flex-wrap gap-3">
                        <a href="{{ route('announcements.show', $item->slug) }}" class="text-sm font-semibold text-slate-900 hover:text-slate-700">Baca selengkapnya</a>
                        @if ($item->attachment)
                            <a href="{{ asset('storage/'.$item->attachment) }}" target="_blank" class="text-sm font-semibold text-slate-900 hover:text-slate-700">Download Lampiran</a>
                        @endif
                    </div>
                </article>
            @empty
                <div class="rounded-lg border border-slate-200 bg-white p-8 text-center text-slate-500">
                    Belum ada pengumuman yang diterbitkan.
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $announcements->links() }}
        </div>
    </section>
@endsection

