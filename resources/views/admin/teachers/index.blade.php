@extends('admin.layouts.app')

@section('title', 'Guru')
@section('page_title', 'Guru')

@section('content')
    <div class="mb-6 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <div>
            <h2 class="text-lg font-semibold text-slate-900">Daftar Guru</h2>
            <p class="text-sm text-slate-600">Kelola data guru yang tampil di halaman publik.</p>
        </div>
        <a href="{{ route('admin.teachers.create') }}" class="inline-flex rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">Tambah Guru</a>
    </div>

    <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Guru</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">NIP</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Jabatan</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Status</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold uppercase text-slate-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @forelse ($teachers as $teacher)
                        <tr>
                            <td class="px-4 py-4">
                                <div class="flex items-center gap-3">
                                    @if ($teacher->photo)
                                        <img src="{{ asset('storage/'.$teacher->photo) }}" alt="{{ $teacher->name }}" class="h-12 w-12 rounded-md object-cover">
                                    @else
                                        <div class="flex h-12 w-12 items-center justify-center rounded-md bg-slate-100 text-sm font-semibold text-slate-500">{{ str($teacher->name)->substr(0, 1) }}</div>
                                    @endif
                                    <div>
                                        <div class="font-medium text-slate-900">{{ $teacher->name }}</div>
                                        <div class="text-sm text-slate-500">{{ $teacher->subject ?? '-' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4 text-sm text-slate-700">{{ $teacher->nip ?? '-' }}</td>
                            <td class="px-4 py-4 text-sm text-slate-700">{{ $teacher->position ?? '-' }}</td>
                            <td class="px-4 py-4">
                                <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $teacher->is_active ? 'bg-green-100 text-green-800' : 'bg-slate-100 text-slate-700' }}">
                                    {{ $teacher->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-4 py-4 text-right text-sm">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('admin.teachers.show', $teacher) }}" class="rounded-md border border-slate-300 px-3 py-1.5 font-medium text-slate-700 hover:bg-slate-50">Detail</a>
                                    <a href="{{ route('admin.teachers.edit', $teacher) }}" class="rounded-md border border-slate-300 px-3 py-1.5 font-medium text-slate-700 hover:bg-slate-50">Edit</a>
                                    <form method="POST" action="{{ route('admin.teachers.destroy', $teacher) }}" onsubmit="return confirm('Hapus data guru ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-md border border-red-300 px-3 py-1.5 font-medium text-red-600 hover:bg-red-50">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-sm text-slate-500">Belum ada data guru.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">
        {{ $teachers->links() }}
    </div>
@endsection

