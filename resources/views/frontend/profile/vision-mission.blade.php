@extends('frontend.layouts.app')

@section('title', 'Visi dan Misi')

@section('content')
    <section class="bg-slate-50">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold text-slate-900">Visi dan Misi</h1>
            <p class="mt-3 text-slate-600">{{ $profile?->school_name ?? $profile?->name ?? 'Sekolah' }}</p>
        </div>
    </section>

    <section class="mx-auto grid max-w-7xl gap-6 px-4 py-10 sm:px-6 lg:grid-cols-2 lg:px-8">
        <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-xl font-semibold text-slate-900">Visi</h2>
            <div class="prose mt-4 max-w-none text-slate-700">{!! nl2br(e($profile?->vision ?? 'Belum ada visi sekolah.')) !!}</div>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-xl font-semibold text-slate-900">Misi</h2>
            <div class="prose mt-4 max-w-none text-slate-700">{!! nl2br(e($profile?->mission ?? 'Belum ada misi sekolah.')) !!}</div>
        </div>
    </section>
@endsection

