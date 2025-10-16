@extends('layout')

@section('content')
<div class="card shadow">
    <div class="card-header bg-warning text-white">Edit Data Mahasiswa</div>
    <div class="card-body">
        <form action="{{ route('mahasiswa.update', $mhs['id']) }}" method="POST">
            @csrf
            <div class="mb-3">
                <label>Nama</label>
                <input type="text" name="nama" value="{{ $mhs['nama'] }}" class="form-control">
            </div>
            <div class="mb-3">
                <label>NIM</label>
                <input type="text" name="nim" value="{{ $mhs['nim'] }}" class="form-control">
            </div>
            <div class="mb-3">
                <label>Jurusan</label>
                <input type="text" name="jurusan" value="{{ $mhs['jurusan'] }}" class="form-control">
            </div>
            <button class="btn btn-warning text-white">Update</button>
            <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection