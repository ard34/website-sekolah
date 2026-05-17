@extends('admin.layouts.app')

@section('title', 'Tambah Berita')
@section('page_title', 'Tambah Berita')

@section('content')
    <form method="POST" action="{{ route('admin.news.store') }}" enctype="multipart/form-data" class="max-w-3xl rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
        @include('admin.news._form')
    </form>
@endsection

