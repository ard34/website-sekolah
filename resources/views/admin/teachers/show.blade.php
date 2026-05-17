@extends('admin.layouts.app')

@section('title', 'Detail Guru')
@section('page_title', 'Detail Guru')

@section('content')
    <article class="max-w-4xl rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex flex-col gap-6 border-b border-slate-200 pb-6 sm:flex-row">
            @if ($teacher->photo)
                <img src="{{ asset('storage/'.$teacher->photo) }}" alt="{{ $teacher->name }}" class="h-40 w-40 rounded-lg object-cover">
            @else
                <div class="flex h-40 w-40 items-center justify-center rounded-lg bg-slate-100 text-4xl font-bold text-slate-500">{{ str($teacher->name)->substr(0, 1) }}</div>
            @endif
            <div class="flex-1">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h2 class="text-2xl font-bold text-slate-900">{{ $teacher->name }}</h2>
                        <p class="mt-2 text-slate-600">{{ $teacher->position ?? '-' }}</p>
                    </div>
                    <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $teacher->is_active ? 'bg-green-100 text-green-800' : 'bg-slate-100 text-slate-700' }}">
                        {{ $teacher->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>
                <dl class="mt-6 grid gap-4 sm:grid-cols-2">
                    <div>
                        <dt class="text-sm font-medium text-slate-500">NIP</dt>
                        <dd class="mt-1 text-slate-900">{{ $teacher->nip ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Mata Pelajaran</dt>
                        <dd class="mt-1 text-slate-900">{{ $teacher->subject ?? '-' }}</dd>
                    </div>
                </dl>
            </div>
        </div>

        <div class="prose mt-6 max-w-none text-slate-800">
            {!! nl2br(e($teacher->description ?? '')) !!}
        </div>

        <div class="mt-8 flex gap-3">
            <a href="{{ route('admin.teachers.edit', $teacher) }}" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">Edit</a>
            <a href="{{ route('admin.teachers.index') }}" class="rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Kembali</a>
        </div>
    </article>
@endsection

