@extends('frontend.layouts.app')

@section('title', 'Galeri')

@section('content')
    <section class="bg-slate-50">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <h1 class="text-3xl font-bold text-slate-900">Galeri Sekolah</h1>
                <p class="mt-3 text-slate-600">Dokumentasi kegiatan dan suasana sekolah.</p>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($galleries as $gallery)
                <article class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                    <img src="{{ asset('storage/'.$gallery->image) }}" alt="{{ $gallery->title }}" class="h-64 w-full object-cover">
                    <div class="p-5">
                        <p class="text-sm text-slate-500">{{ $gallery->event_date?->format('d M Y') ?? $gallery->created_at->format('d M Y') }}</p>
                        <h2 class="mt-2 text-lg font-semibold text-slate-900">{{ $gallery->title }}</h2>
                        <p class="mt-3 line-clamp-3 text-sm text-slate-600">{{ str($gallery->description)->limit(140) }}</p>
                    </div>
                </article>
            @empty
                <div class="rounded-lg border border-slate-200 bg-white p-8 text-center text-slate-500 sm:col-span-2 lg:col-span-3">
                    Belum ada galeri yang diterbitkan.
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $galleries->links() }}
        </div>
    </section>
@endsection

