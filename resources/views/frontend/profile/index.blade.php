@extends('frontend.layouts.app')

@section('title', 'Profil Sekolah')

@section('content')
    <section class="bg-slate-50">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold text-slate-900">{{ $profile?->school_name ?? $profile?->name ?? 'Profil Sekolah' }}</h1>
            <p class="mt-3 text-slate-600">Informasi umum dan sejarah sekolah.</p>
        </div>
    </section>

    <section class="mx-auto grid max-w-7xl gap-8 px-4 py-10 sm:px-6 lg:grid-cols-3 lg:px-8">
        <div class="lg:col-span-2">
            @if ($profile?->school_photo)
                <img src="{{ asset('storage/'.$profile->school_photo) }}" alt="{{ $profile->school_name ?? $profile->name }}" class="mb-8 max-h-[480px] w-full rounded-lg object-cover">
            @endif

            <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-xl font-semibold text-slate-900">Sambutan Kepala Sekolah</h2>
                <p class="mt-2 text-sm font-medium text-slate-700">{{ $profile?->headmaster_name ?? '-' }}</p>
                <div class="prose mt-4 max-w-none text-slate-700">{!! nl2br(e($profile?->headmaster_message ?? 'Belum ada sambutan kepala sekolah.')) !!}</div>
            </div>

            <div class="mt-6 rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-xl font-semibold text-slate-900">Sejarah Sekolah</h2>
                <div class="prose mt-4 max-w-none text-slate-700">{!! nl2br(e($profile?->history ?? 'Belum ada sejarah sekolah.')) !!}</div>
            </div>
        </div>

        <aside class="space-y-6">
            <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                @if ($profile?->logo)
                    <img src="{{ asset('storage/'.$profile->logo) }}" alt="Logo" class="mb-4 h-24 w-24 object-contain">
                @endif
                <dl class="space-y-4 text-sm">
                    <div><dt class="font-semibold text-slate-900">NPSN</dt><dd class="mt-1 text-slate-600">{{ $profile?->npsn ?? '-' }}</dd></div>
                    <div><dt class="font-semibold text-slate-900">Alamat</dt><dd class="mt-1 text-slate-600">{{ $profile?->address ?? '-' }}</dd></div>
                    <div><dt class="font-semibold text-slate-900">Email</dt><dd class="mt-1 text-slate-600">{{ $profile?->email ?? '-' }}</dd></div>
                    <div><dt class="font-semibold text-slate-900">Telepon</dt><dd class="mt-1 text-slate-600">{{ $profile?->phone ?? '-' }}</dd></div>
                </dl>
            </div>

            @if ($profile?->maps_embed)
                <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                    {!! $profile->maps_embed !!}
                </div>
            @endif
        </aside>
    </section>
@endsection

