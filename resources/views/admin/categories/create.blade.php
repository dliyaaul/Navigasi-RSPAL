@extends('layouts.admin')
@section('title', 'Tambah Kategori')
@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Tambah Kategori</h1>
    </div>
    @include('admin.categories.form')
@endsection
