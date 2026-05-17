@csrf

<div class="space-y-6">
    <div>
        <label for="title" class="block text-sm font-medium text-slate-700">Judul</label>
        <input id="title" name="title" type="text" value="{{ old('title', $gallery->title ?? '') }}" class="mt-2 block w-full rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900" required>
        @error('title')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="image" class="block text-sm font-medium text-slate-700">Gambar</label>
        <input id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="mt-2 block w-full text-sm text-slate-700 file:mr-4 file:rounded-md file:border-0 file:bg-slate-900 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-slate-800" @required(! isset($gallery))>
        @isset($gallery)
            @if ($gallery->image)
                <img src="{{ asset('storage/'.$gallery->image) }}" alt="{{ $gallery->title }}" class="mt-3 h-40 w-64 rounded-md object-cover">
            @endif
        @endisset
        @error('image')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="description" class="block text-sm font-medium text-slate-700">Deskripsi</label>
        <textarea id="description" name="description" rows="5" class="mt-2 block w-full rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900">{{ old('description', $gallery->description ?? '') }}</textarea>
        @error('description')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid gap-6 md:grid-cols-2">
        <div>
            <label for="event_date" class="block text-sm font-medium text-slate-700">Tanggal Kegiatan</label>
            <input id="event_date" name="event_date" type="date" value="{{ old('event_date', isset($gallery) ? $gallery->event_date?->format('Y-m-d') : '') }}" class="mt-2 block w-full rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900">
            @error('event_date')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="status" class="block text-sm font-medium text-slate-700">Status</label>
            <select id="status" name="status" class="mt-2 block w-full rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900" required>
                @foreach (['draft' => 'Draft', 'published' => 'Published'] as $value => $label)
                    <option value="{{ $value }}" @selected(old('status', $gallery->status ?? 'draft') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('status')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="flex items-center gap-3">
        <button type="submit" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">Simpan</button>
        <a href="{{ route('admin.galleries.index') }}" class="rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</a>
    </div>
</div>

