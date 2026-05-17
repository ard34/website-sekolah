@extends('admin.layouts.app')

@section('title', 'Detail Pengumuman')
@section('page_title', 'Detail Pengumuman')

@section('content')
    <article class="max-w-4xl rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex flex-col justify-between gap-4 border-b border-slate-200 pb-5 sm:flex-row sm:items-start">
            <div>
                <p class="text-sm text-slate-500">{{ $announcement->user?->name ?? '-' }} / {{ $announcement->published_at?->format('d M Y H:i') ?? 'Belum diterbitkan' }}</p>
                <h2 class="mt-2 text-2xl font-bold text-slate-900">{{ $announcement->title }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ $announcement->slug }}</p>
            </div>
            <span class="w-fit rounded-full px-2.5 py-1 text-xs font-semibold {{ $announcement->status === 'published' ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800' }}">
                {{ ucfirst($announcement->status) }}
            </span>
        </div>

        <div class="prose mt-6 max-w-none text-slate-800">
            {!! nl2br(e($announcement->content)) !!}
        </div>

        @if ($announcement->attachment)
            <a href="{{ asset('storage/'.$announcement->attachment) }}" target="_blank" class="mt-6 inline-flex rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">Download Lampiran</a>
        @endif

        <div class="mt-8 flex gap-3">
            <a href="{{ route('admin.announcements.edit', $announcement) }}" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">Edit</a>
            <a href="{{ route('admin.announcements.index') }}" class="rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Kembali</a>
        </div>
    </article>
@endsection

