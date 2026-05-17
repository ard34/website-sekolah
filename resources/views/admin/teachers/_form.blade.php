@csrf

<div class="space-y-6">
    <div>
        <label for="name" class="block text-sm font-medium text-slate-700">Nama Guru</label>
        <input id="name" name="name" type="text" value="{{ old('name', $teacher->name ?? '') }}" class="mt-2 block w-full rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900" required>
        @error('name')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid gap-6 md:grid-cols-2">
        <div>
            <label for="nip" class="block text-sm font-medium text-slate-700">NIP</label>
            <input id="nip" name="nip" type="text" value="{{ old('nip', $teacher->nip ?? '') }}" class="mt-2 block w-full rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900">
            @error('nip')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="position" class="block text-sm font-medium text-slate-700">Jabatan</label>
            <input id="position" name="position" type="text" value="{{ old('position', $teacher->position ?? '') }}" class="mt-2 block w-full rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900">
            @error('position')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="subject" class="block text-sm font-medium text-slate-700">Mata Pelajaran</label>
        <input id="subject" name="subject" type="text" value="{{ old('subject', $teacher->subject ?? '') }}" class="mt-2 block w-full rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900">
        @error('subject')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="photo" class="block text-sm font-medium text-slate-700">Foto</label>
        <input id="photo" name="photo" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="mt-2 block w-full text-sm text-slate-700 file:mr-4 file:rounded-md file:border-0 file:bg-slate-900 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-slate-800">
        @isset($teacher)
            @if ($teacher->photo)
                <img src="{{ asset('storage/'.$teacher->photo) }}" alt="{{ $teacher->name }}" class="mt-3 h-32 w-32 rounded-md object-cover">
            @endif
        @endisset
        @error('photo')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="description" class="block text-sm font-medium text-slate-700">Deskripsi</label>
        <textarea id="description" name="description" rows="6" class="mt-2 block w-full rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900">{{ old('description', $teacher->description ?? '') }}</textarea>
        @error('description')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <label class="flex items-center gap-3">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $teacher->is_active ?? true)) class="rounded border-slate-300 text-slate-900 focus:ring-slate-900">
        <span class="text-sm font-medium text-slate-700">Aktif</span>
    </label>
    @error('is_active')
        <p class="text-sm text-red-600">{{ $message }}</p>
    @enderror

    <div class="flex items-center gap-3">
        <button type="submit" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">Simpan</button>
        <a href="{{ route('admin.teachers.index') }}" class="rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</a>
    </div>
</div>

