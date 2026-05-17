@extends('frontend.layouts.app')

@section('title', 'Kontak')

@section('content')
    <section class="bg-slate-50">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold text-slate-900">Kontak</h1>
            <p class="mt-3 text-slate-600">Hubungi sekolah melalui informasi kontak atau form pesan berikut.</p>
        </div>
    </section>

    <section class="mx-auto grid max-w-7xl gap-8 px-4 py-10 sm:px-6 lg:grid-cols-3 lg:px-8">
        <aside class="space-y-6">
            <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-xl font-semibold text-slate-900">{{ $profile?->school_name ?? $profile?->name ?? 'Sekolah' }}</h2>
                <dl class="mt-6 space-y-4 text-sm">
                    <div>
                        <dt class="font-semibold text-slate-900">Alamat</dt>
                        <dd class="mt-1 text-slate-600">{{ $profile?->address ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-slate-900">Email</dt>
                        <dd class="mt-1 text-slate-600">{{ $profile?->email ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-slate-900">Telepon</dt>
                        <dd class="mt-1 text-slate-600">{{ $profile?->phone ?? '-' }}</dd>
                    </div>
                </dl>
            </div>

            @if ($profile?->maps_embed)
                <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                    {!! $profile->maps_embed !!}
                </div>
            @endif
        </aside>

        <div class="lg:col-span-2">
            @if (session('success'))
                <div class="mb-6 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('contact.store') }}" class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                @csrf

                <div class="grid gap-6 md:grid-cols-2">
                    <div>
                        <label for="name" class="block text-sm font-medium text-slate-700">Nama</label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" class="mt-2 block w-full rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900" required>
                        @error('name')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" class="mt-2 block w-full rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900" required>
                        @error('email')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="mt-6 grid gap-6 md:grid-cols-2">
                    <div>
                        <label for="phone" class="block text-sm font-medium text-slate-700">Telepon</label>
                        <input id="phone" name="phone" type="text" value="{{ old('phone') }}" class="mt-2 block w-full rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900">
                        @error('phone')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="subject" class="block text-sm font-medium text-slate-700">Subjek</label>
                        <input id="subject" name="subject" type="text" value="{{ old('subject') }}" class="mt-2 block w-full rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900" required>
                        @error('subject')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="mt-6">
                    <label for="message" class="block text-sm font-medium text-slate-700">Pesan</label>
                    <textarea id="message" name="message" rows="7" class="mt-2 block w-full rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900" required>{{ old('message') }}</textarea>
                    @error('message')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <button type="submit" class="mt-6 rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">Kirim Pesan</button>
            </form>
        </div>
    </section>
@endsection

