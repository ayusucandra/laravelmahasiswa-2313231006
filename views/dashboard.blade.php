@extends('layout')

@section('content')
<div class="text-center py-5">
    <h1 class="fw-bold">Selamat Datang di Sistem Data Mahasiswa</h1>
    <p class="text-muted">Demo CRUD Laravel tanpa database menggunakan Blade dan Bootstrap</p>
    <a href="{{ route('mahasiswa.index') }}" class="btn btn-primary mt-3">Lihat Data Mahasiswa</a>
</div>
@endsection
