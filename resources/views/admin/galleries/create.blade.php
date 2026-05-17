@extends('admin.layouts.app')

@section('title', 'Tambah Galeri')
@section('page_title', 'Tambah Galeri')

@section('content')
    <form method="POST" action="{{ route('admin.galleries.store') }}" enctype="multipart/form-data" class="max-w-3xl rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
        @include('admin.galleries._form')
    </form>
@endsection

