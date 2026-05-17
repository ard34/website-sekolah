@extends('admin.layouts.app')

@section('title', 'Tambah Guru')
@section('page_title', 'Tambah Guru')

@section('content')
    <form method="POST" action="{{ route('admin.teachers.store') }}" enctype="multipart/form-data" class="max-w-3xl rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
        @include('admin.teachers._form')
    </form>
@endsection

