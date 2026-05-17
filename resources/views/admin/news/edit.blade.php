@extends('admin.layouts.app')

@section('title', 'Edit Berita')
@section('page_title', 'Edit Berita')

@section('content')
    <form method="POST" action="{{ route('admin.news.update', $news) }}" enctype="multipart/form-data" class="max-w-3xl rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
        @method('PUT')
        @include('admin.news._form')
    </form>
@endsection

