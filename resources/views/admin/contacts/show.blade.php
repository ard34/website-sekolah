@extends('admin.layouts.app')

@section('title', 'Detail Pesan')
@section('page_title', 'Detail Pesan')

@section('content')
    <article class="max-w-4xl rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex flex-col justify-between gap-4 border-b border-slate-200 pb-5 sm:flex-row sm:items-start">
            <div>
                <p class="text-sm text-slate-500">{{ $contact->created_at->format('d M Y H:i') }}</p>
                <h2 class="mt-2 text-2xl font-bold text-slate-900">{{ $contact->subject }}</h2>
                <p class="mt-2 text-sm text-slate-600">{{ $contact->name }} / {{ $contact->email }} / {{ $contact->phone ?? '-' }}</p>
            </div>
            <span class="w-fit rounded-full px-2.5 py-1 text-xs font-semibold {{ $contact->is_read ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800' }}">
                {{ $contact->is_read ? 'Sudah Dibaca' : 'Belum Dibaca' }}
            </span>
        </div>

        <div class="prose mt-6 max-w-none text-slate-800">
            {!! nl2br(e($contact->message)) !!}
        </div>

        <div class="mt-8 flex flex-wrap gap-3">
            @if (! $contact->is_read)
                <form method="POST" action="{{ route('admin.contacts.mark-as-read', $contact) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">Tandai Sudah Dibaca</button>
                </form>
            @endif
            <form method="POST" action="{{ route('admin.contacts.destroy', $contact) }}" onsubmit="return confirm('Hapus pesan ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="rounded-md border border-red-300 px-4 py-2 text-sm font-semibold text-red-600 hover:bg-red-50">Hapus</button>
            </form>
            <a href="{{ route('admin.contacts.index') }}" class="rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Kembali</a>
        </div>
    </article>
@endsection

