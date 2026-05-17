@extends('admin.layouts.app')

@section('title', 'Edit Guru')
@section('page_title', 'Edit Guru')

@section('content')
    <form method="POST" action="{{ route('admin.teachers.update', $teacher) }}" enctype="multipart/form-data" class="max-w-3xl rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
        @method('PUT')
        @include('admin.teachers._form')
    </form>
@endsection

