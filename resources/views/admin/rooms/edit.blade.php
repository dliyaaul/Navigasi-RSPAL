@extends('layouts.admin')
@section('title', 'Edit Ruangan')
@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Edit Ruangan</h1>
    </div>
    @include('admin.rooms.form')
@endsection
