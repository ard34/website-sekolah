@extends('admin.layouts.app')

@section('title', 'Detail Galeri')
@section('page_title', 'Detail Galeri')

@section('content')
    <article class="max-w-4xl rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex flex-col justify-between gap-4 border-b border-slate-200 pb-5 sm:flex-row sm:items-start">
            <div>
                <p class="text-sm text-slate-500">{{ $gallery->event_date?->format('d M Y') ?? 'Tanpa tanggal kegiatan' }}</p>
                <h2 class="mt-2 text-2xl font-bold text-slate-900">{{ $gallery->title }}</h2>
            </div>
            <span class="w-fit rounded-full px-2.5 py-1 text-xs font-semibold {{ $gallery->status === 'published' ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800' }}">
                {{ ucfirst($gallery->status) }}
            </span>
        </div>

        <img src="{{ asset('storage/'.$gallery->image) }}" alt="{{ $gallery->title }}" class="mt-6 max-h-[520px] w-full rounded-lg object-cover">

        <div class="prose mt-6 max-w-none text-slate-800">
            {!! nl2br(e($gallery->description ?? '')) !!}
        </div>

        <div class="mt-8 flex gap-3">
            <a href="{{ route('admin.galleries.edit', $gallery) }}" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">Edit</a>
            <a href="{{ route('admin.galleries.index') }}" class="rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Kembali</a>
        </div>
    </article>
@endsection

