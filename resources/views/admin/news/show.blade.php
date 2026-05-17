@extends('admin.layouts.app')

@section('title', 'Detail Berita')
@section('page_title', 'Detail Berita')

@section('content')
    <article class="max-w-4xl rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex flex-col justify-between gap-4 border-b border-slate-200 pb-5 sm:flex-row sm:items-start">
            <div>
                <p class="text-sm text-slate-500">{{ $news->user?->name ?? '-' }} / {{ $news->published_at?->format('d M Y H:i') ?? 'Belum diterbitkan' }}</p>
                <h2 class="mt-2 text-2xl font-bold text-slate-900">{{ $news->title }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ $news->slug }}</p>
            </div>
            <span class="w-fit rounded-full px-2.5 py-1 text-xs font-semibold {{ $news->status === 'published' ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800' }}">
                {{ ucfirst($news->status) }}
            </span>
        </div>

        @if ($news->image)
            <img src="{{ asset('storage/'.$news->image) }}" alt="{{ $news->title }}" class="mt-6 max-h-96 w-full rounded-lg object-cover">
        @endif

        <div class="prose mt-6 max-w-none text-slate-800">
            {!! nl2br(e($news->content)) !!}
        </div>

        <div class="mt-8 flex gap-3">
            <a href="{{ route('admin.news.edit', $news) }}" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">Edit</a>
            <a href="{{ route('admin.news.index') }}" class="rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Kembali</a>
        </div>
    </article>
@endsection

