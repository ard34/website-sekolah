@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')
    <div class="grid gap-4 md:grid-cols-3">
        <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Total Berita</p>
            <p class="mt-3 text-3xl font-bold text-slate-900">{{ $totalNews }}</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Published</p>
            <p class="mt-3 text-3xl font-bold text-green-700">{{ $publishedNews }}</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Draft</p>
            <p class="mt-3 text-3xl font-bold text-amber-700">{{ $draftNews }}</p>
        </div>
    </div>

    <div class="mt-8 rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-semibold text-slate-900">Kelola Konten</h2>
        <p class="mt-2 text-sm text-slate-600">Gunakan menu Berita untuk membuat, mengedit, menerbitkan, atau menghapus berita sekolah.</p>
        <a href="{{ route('admin.news.index') }}" class="mt-4 inline-flex rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">Buka Berita</a>
    </div>
@endsection

