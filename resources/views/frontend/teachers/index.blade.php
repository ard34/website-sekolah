@extends('frontend.layouts.app')

@section('title', 'Guru')

@section('content')
    <section class="bg-slate-50">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <h1 class="text-3xl font-bold text-slate-900">Data Guru</h1>
                <p class="mt-3 text-slate-600">Daftar guru aktif yang mengajar dan mendampingi siswa di sekolah.</p>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @forelse ($teachers as $teacher)
                <article class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                    @if ($teacher->photo)
                        <img src="{{ asset('storage/'.$teacher->photo) }}" alt="{{ $teacher->name }}" class="h-64 w-full object-cover">
                    @else
                        <div class="flex h-64 items-center justify-center bg-slate-100 text-5xl font-bold text-slate-500">{{ str($teacher->name)->substr(0, 1) }}</div>
                    @endif
                    <div class="p-5">
                        <h2 class="text-lg font-semibold text-slate-900">{{ $teacher->name }}</h2>
                        <p class="mt-2 text-sm text-slate-600">{{ $teacher->position ?? 'Guru' }}</p>
                        <p class="mt-1 text-sm font-medium text-slate-900">{{ $teacher->subject ?? '-' }}</p>
                    </div>
                </article>
            @empty
                <div class="rounded-lg border border-slate-200 bg-white p-8 text-center text-slate-500 sm:col-span-2 lg:col-span-3 xl:col-span-4">
                    Belum ada data guru yang ditampilkan.
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $teachers->links() }}
        </div>
    </section>
@endsection

