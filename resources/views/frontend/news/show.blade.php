@extends('frontend.layouts.app')

@section('title', $news->title)

@section('content')
    <article class="mx-auto max-w-4xl px-4 py-10 sm:px-6 lg:px-8">
        <a href="{{ route('news.index') }}" class="text-sm font-semibold text-slate-700 hover:text-slate-900">Kembali ke Berita</a>

        <header class="mt-6">
            <p class="text-sm text-slate-500">{{ $news->published_at?->format('d M Y') }} / {{ $news->user?->name ?? 'Admin' }}</p>
            <h1 class="mt-3 text-4xl font-bold text-slate-900">{{ $news->title }}</h1>
        </header>

        @if ($news->image)
            <img src="{{ asset('storage/'.$news->image) }}" alt="{{ $news->title }}" class="mt-8 max-h-[520px] w-full rounded-lg object-cover">
        @endif

        <div class="prose mt-8 max-w-none text-slate-800">
            {!! nl2br(e($news->content)) !!}
        </div>
    </article>
@endsection

