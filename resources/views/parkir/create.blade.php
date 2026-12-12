@extends('layouts.admin')
@section('title', 'Tambah Data Parkir')
@section('content')
<div class="card shadow-sm border-0"><div class="card-body">
    <h4 class="mb-3">Tambah Data Parkir</h4>
    <form action="{{ route('parkir.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('parkir._form')
    </form>
</div></div>
@endsection