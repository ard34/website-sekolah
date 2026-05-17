@extends('frontend.layouts.app')

@section('title', 'Informasi Akademik')

@section('content')
    <section class="bg-slate-50">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold text-slate-900">Informasi Akademik</h1>
            <p class="mt-3 text-slate-600">Informasi program, kegiatan, dan layanan akademik sekolah.</p>
        </div>
    </section>

    <section class="mx-auto max-w-4xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
            <div class="prose max-w-none text-slate-700">{!! nl2br(e($profile?->academic_info ?? 'Belum ada informasi akademik.')) !!}</div>
        </div>
    </section>
@endsection

