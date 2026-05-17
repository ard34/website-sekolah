@extends('admin.layouts.app')

@section('title', 'Profil Sekolah')
@section('page_title', 'Profil Sekolah')

@section('content')
    <form method="POST" action="{{ route('admin.school-profile.update') }}" enctype="multipart/form-data" class="max-w-5xl rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
        @csrf
        @method('PUT')

        <div class="grid gap-6 md:grid-cols-2">
            <div>
                <label for="school_name" class="block text-sm font-medium text-slate-700">Nama Sekolah</label>
                <input id="school_name" name="school_name" type="text" value="{{ old('school_name', $profile->school_name ?? $profile->name) }}" class="mt-2 block w-full rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900" required>
                @error('school_name')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="npsn" class="block text-sm font-medium text-slate-700">NPSN</label>
                <input id="npsn" name="npsn" type="text" value="{{ old('npsn', $profile->npsn) }}" class="mt-2 block w-full rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900">
                @error('npsn')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email', $profile->email) }}" class="mt-2 block w-full rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900">
                @error('email')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="phone" class="block text-sm font-medium text-slate-700">Telepon</label>
                <input id="phone" name="phone" type="text" value="{{ old('phone', $profile->phone) }}" class="mt-2 block w-full rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900">
                @error('phone')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="mt-6">
            <label for="address" class="block text-sm font-medium text-slate-700">Alamat</label>
            <textarea id="address" name="address" rows="3" class="mt-2 block w-full rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900">{{ old('address', $profile->address) }}</textarea>
            @error('address')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        <div class="mt-6 grid gap-6 md:grid-cols-2">
            <div>
                <label for="headmaster_name" class="block text-sm font-medium text-slate-700">Nama Kepala Sekolah</label>
                <input id="headmaster_name" name="headmaster_name" type="text" value="{{ old('headmaster_name', $profile->headmaster_name) }}" class="mt-2 block w-full rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900">
                @error('headmaster_name')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="logo" class="block text-sm font-medium text-slate-700">Logo</label>
                <input id="logo" name="logo" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="mt-2 block w-full text-sm text-slate-700 file:mr-4 file:rounded-md file:border-0 file:bg-slate-900 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-slate-800">
                @if ($profile->logo)
                    <img src="{{ asset('storage/'.$profile->logo) }}" alt="Logo" class="mt-3 h-20 w-20 rounded-md object-contain">
                @endif
                @error('logo')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="mt-6">
            <label for="school_photo" class="block text-sm font-medium text-slate-700">Foto Sekolah</label>
            <input id="school_photo" name="school_photo" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="mt-2 block w-full text-sm text-slate-700 file:mr-4 file:rounded-md file:border-0 file:bg-slate-900 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-slate-800">
            @if ($profile->school_photo)
                <img src="{{ asset('storage/'.$profile->school_photo) }}" alt="Foto Sekolah" class="mt-3 h-40 w-72 rounded-md object-cover">
            @endif
            @error('school_photo')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        <div class="mt-6 space-y-6">
            @foreach ([
                'headmaster_message' => ['Sambutan Kepala Sekolah', 5],
                'history' => ['Sejarah Sekolah', 7],
                'vision' => ['Visi', 4],
                'mission' => ['Misi', 6],
                'academic_info' => ['Informasi Akademik', 7],
                'maps_embed' => ['Google Maps Embed', 4],
            ] as $field => [$label, $rows])
                <div>
                    <label for="{{ $field }}" class="block text-sm font-medium text-slate-700">{{ $label }}</label>
                    <textarea id="{{ $field }}" name="{{ $field }}" rows="{{ $rows }}" class="mt-2 block w-full rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900">{{ old($field, $profile->{$field} ?? '') }}</textarea>
                    @error($field)<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
            @endforeach
        </div>

        <div class="mt-6 flex items-center gap-3">
            <button type="submit" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">Simpan Profil</button>
            <a href="{{ route('admin.dashboard') }}" class="rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</a>
        </div>
    </form>
@endsection

