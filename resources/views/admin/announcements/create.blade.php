@extends('admin.layouts.app')

@section('title', 'Tambah Pengumuman')
@section('page_title', 'Tambah Pengumuman')

@section('content')
    <form method="POST" action="{{ route('admin.announcements.store') }}" enctype="multipart/form-data" class="max-w-3xl rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
        @include('admin.announcements._form')
    </form>
@endsection

