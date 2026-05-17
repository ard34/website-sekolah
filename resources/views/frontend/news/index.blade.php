@extends('frontend.layouts.app')

@section('title', 'Berita')

@section('content')
    <section class="bg-slate-50">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <h1 class="text-3xl font-bold text-slate-900">Berita Sekolah</h1>
                <p class="mt-3 text-slate-600">Informasi terbaru seputar kegiatan dan kabar sekolah.</p>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($news as $item)
                <article class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                    @if ($item->image)
                        <img src="{{ asset('storage/'.$item->image) }}" alt="{{ $item->title }}" class="h-48 w-full object-cover">
                    @else
                        <div class="flex h-48 items-center justify-center bg-slate-100 text-sm font-medium text-slate-500">Berita Sekolah</div>
                    @endif
                    <div class="p-5">
                        <p class="text-sm text-slate-500">{{ $item->published_at?->format('d M Y') }}</p>
                        <h2 class="mt-2 text-lg font-semibold text-slate-900">
                            <a href="{{ route('news.show', $item->slug) }}" class="hover:text-slate-700">{{ $item->title }}</a>
                        </h2>
                        <p class="mt-3 line-clamp-3 text-sm text-slate-600">{{ str($item->content)->limit(140) }}</p>
                        <a href="{{ route('news.show', $item->slug) }}" class="mt-4 inline-flex text-sm font-semibold text-slate-900 hover:text-slate-700">Baca selengkapnya</a>
                    </div>
                </article>
            @empty
                <div class="rounded-lg border border-slate-200 bg-white p-8 text-center text-slate-500 md:col-span-2 lg:col-span-3">
                    Belum ada berita yang diterbitkan.
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $news->links() }}
        </div>
    </section>
@endsection

