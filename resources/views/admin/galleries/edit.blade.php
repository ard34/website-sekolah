@extends('admin.layouts.app')

@section('title', 'Edit Galeri')
@section('page_title', 'Edit Galeri')

@section('content')
    <form method="POST" action="{{ route('admin.galleries.update', $gallery) }}" enctype="multipart/form-data" class="max-w-3xl rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
        @method('PUT')
        @include('admin.galleries._form')
    </form>
@endsection

