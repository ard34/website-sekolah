@extends('frontend.layouts.app')

@section('title', $announcement->title)

@section('content')
    <article class="mx-auto max-w-4xl px-4 py-10 sm:px-6 lg:px-8">
        <a href="{{ route('announcements.index') }}" class="text-sm font-semibold text-slate-700 hover:text-slate-900">Kembali ke Pengumuman</a>

        <header class="mt-6">
            <p class="text-sm text-slate-500">{{ $announcement->published_at?->format('d M Y') }} / {{ $announcement->user?->name ?? 'Admin' }}</p>
            <h1 class="mt-3 text-4xl font-bold text-slate-900">{{ $announcement->title }}</h1>
        </header>

        <div class="prose mt-8 max-w-none text-slate-800">
            {!! nl2br(e($announcement->content)) !!}
        </div>

        @if ($announcement->attachment)
            <a href="{{ asset('storage/'.$announcement->attachment) }}" target="_blank" class="mt-8 inline-flex rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">Download Lampiran</a>
        @endif
    </article>
@endsection

