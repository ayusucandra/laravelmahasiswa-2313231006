<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    // Data statis tanpa database
    private $data = [
        ['id' => 1, 'nama' => 'I Putu Gupta Bali Cahyono ', 'nim' => '220101001', 'jurusan' => 'Sistem Informasi'],
        ['id' => 2, 'nama' => 'Ni Kadek Ayu Sucandra', 'nim' => '2313231006', 'jurusan' => 'Informatika'],
        ['id' => 3, 'nama' => 'Ni Putu Mawar Anggraini', 'nim' => '220101003', 'jurusan' => 'Teknik Komputer'],
        ['id' => 4, 'nama' => 'Yuda Dharma', 'nim' => '231212333', 'jurusan' => 'Informatika'],
        ['id' => 5, 'nama' => 'Ni Luh Dewi Sanjani Putri', 'nim' => '2313231006', 'jurusan' => 'Informatika'],
        ['id' => 6, 'nama' => 'I Gede Ngurah Kelor', 'nim' => '2313231006', 'jurusan' => 'Informatika'],
        ['id' => 7, 'nama' => 'I Wayan Mahendra Adi Prayoga', 'nim' => '2313231006', 'jurusan' => 'Informatika'],
        ['id' => 8, 'nama' => 'I Komang Bastia Detandra Putra', 'nim' => '2313231006', 'jurusan' => 'Informatika'],
        ['id' => 9, 'nama' => 'I Putu Baswara Gatandra Putra', 'nim' => '2313231006', 'jurusan' => 'Informatika'],
        ['id' => 10, 'nama' => 'Ni Ketut Wiratni', 'nim' => '2313231006', 'jurusan' => 'Informatika'],
    ];

    public function index() {
        $mahasiswa = $this->data;
        return view('mahasiswa.index', compact('mahasiswa'));
    }

    public function create() {
        return view('mahasiswa.create');
    }

    public function store(Request $request) {
        // Simulasi penyimpanan (tanpa DB)
        $new = [
            'id' => rand(4, 999),
            'nama' => $request->nama,
            'nim' => $request->nim,
            'jurusan' => $request->jurusan,
        ];
        return redirect()->route('mahasiswa.index')->with('success', 'Data berhasil ditambah (simulasi)');
    }

    public function show($id) {
        $mhs = collect($this->data)->firstWhere('id', $id);
        return view('mahasiswa.detail', compact('mhs'));
    }

    public function edit($id) {
        $mhs = collect($this->data)->firstWhere('id', $id);
        return view('mahasiswa.edit', compact('mhs'));
    }

    public function update(Request $request, $id) {
        return redirect()->route('mahasiswa.index')->with('success', 'Data berhasil diubah (simulasi)');
    }

    public function destroy($id) {
        return redirect()->route('mahasiswa.index')->with('success', 'Data berhasil dihapus (simulasi)');
    }
}