@csrf

<div class="space-y-6">
    <div>
        <label for="title" class="block text-sm font-medium text-slate-700">Judul</label>
        <input id="title" name="title" type="text" value="{{ old('title', $announcement->title ?? '') }}" class="mt-2 block w-full rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900" required>
        @error('title')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="content" class="block text-sm font-medium text-slate-700">Konten</label>
        <textarea id="content" name="content" rows="12" class="mt-2 block w-full rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900" required>{{ old('content', $announcement->content ?? '') }}</textarea>
        @error('content')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="attachment" class="block text-sm font-medium text-slate-700">Lampiran</label>
        <input id="attachment" name="attachment" type="file" accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png" class="mt-2 block w-full text-sm text-slate-700 file:mr-4 file:rounded-md file:border-0 file:bg-slate-900 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-slate-800">
        @isset($announcement)
            @if ($announcement->attachment)
                <a href="{{ asset('storage/'.$announcement->attachment) }}" target="_blank" class="mt-3 inline-flex text-sm font-semibold text-slate-900 hover:text-slate-700">Lihat lampiran saat ini</a>
            @endif
        @endisset
        @error('attachment')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="status" class="block text-sm font-medium text-slate-700">Status</label>
        <select id="status" name="status" class="mt-2 block w-full rounded-md border-slate-300 shadow-sm focus:border-slate-900 focus:ring-slate-900" required>
            @foreach (['draft' => 'Draft', 'published' => 'Published'] as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $announcement->status ?? 'draft') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('status')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex items-center gap-3">
        <button type="submit" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">Simpan</button>
        <a href="{{ route('admin.announcements.index') }}" class="rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</a>
    </div>
</div>

