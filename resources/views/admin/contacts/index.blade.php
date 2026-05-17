@extends('admin.layouts.app')

@section('title', 'Pesan Kontak')
@section('page_title', 'Pesan Kontak')

@section('content')
    <div class="mb-6">
        <h2 class="text-lg font-semibold text-slate-900">Daftar Pesan Kontak</h2>
        <p class="text-sm text-slate-600">Pesan terbaru dari pengunjung website sekolah.</p>
    </div>

    <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Pengirim</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Subjek</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Tanggal</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold uppercase text-slate-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @forelse ($contacts as $contact)
                        <tr>
                            <td class="px-4 py-4">
                                <div class="font-medium text-slate-900">{{ $contact->name }}</div>
                                <div class="text-sm text-slate-500">{{ $contact->email }}</div>
                            </td>
                            <td class="px-4 py-4 text-sm text-slate-700">{{ $contact->subject }}</td>
                            <td class="px-4 py-4">
                                <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $contact->is_read ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $contact->is_read ? 'Sudah Dibaca' : 'Belum Dibaca' }}
                                </span>
                            </td>
                            <td class="px-4 py-4 text-sm text-slate-700">{{ $contact->created_at->format('d M Y H:i') }}</td>
                            <td class="px-4 py-4 text-right text-sm">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('admin.contacts.show', $contact) }}" class="rounded-md border border-slate-300 px-3 py-1.5 font-medium text-slate-700 hover:bg-slate-50">Detail</a>
                                    <form method="POST" action="{{ route('admin.contacts.destroy', $contact) }}" onsubmit="return confirm('Hapus pesan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-md border border-red-300 px-3 py-1.5 font-medium text-red-600 hover:bg-red-50">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-sm text-slate-500">Belum ada pesan kontak.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">
        {{ $contacts->links() }}
    </div>
@endsection

