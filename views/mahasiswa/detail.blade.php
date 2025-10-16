@extends('layout')

@section('content')
<div class="card shadow">
    <div class="card-header bg-info text-white">Detail Mahasiswa</div>
    <div class="card-body">
        <p><strong>Nama:</strong> {{ $mhs['nama'] }}</p>
        <p><strong>NIM:</strong> {{ $mhs['nim'] }}</p>
        <p><strong>Jurusan:</strong> {{ $mhs['jurusan'] }}</p>
        <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>
@endsection
