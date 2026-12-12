@extends('layouts.admin')
@section('title', 'Edit Data Parkir')
@section('content')
<div class="card shadow-sm border-0"><div class="card-body">
    <h4 class="mb-3">Edit Data Parkir</h4>
    <form action="{{ route('parkir.update', $parkir) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        @include('parkir._form')
    </form>
</div></div>
@endsection