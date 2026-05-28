<?php

namespace App\Http\Controllers;

use App\Models\Lapangan;
use Illuminate\Http\Request;

class LapanganController extends Controller {

    public function index() {
        $data = Lapangan::all();
        return view('lapangan.index', compact('data'));
    }

    public function tambah() {
        return view('lapangan.tambah');
    }

    public function simpan(Request $request) {
        $request->validate([
            'nama'          => 'required',
            'jenis'         => 'required',
            'harga_per_jam' => 'required|integer',
            'status'        => 'required',
        ]);
        Lapangan::create($request->all());
        return redirect('/lapangan')->with('sukses', 'Lapangan berhasil ditambahkan!');
    }

    public function edit(Request $request, $id) {
        $data = Lapangan::findOrFail($id);
        return view('lapangan.edit', compact('data'));
    }

    public function update(Request $request) {
        Lapangan::findOrFail($request->id)->update($request->except('_token'));
        return redirect('/lapangan')->with('sukses', 'Lapangan berhasil diupdate!');
    }

    public function hapus($id) {
        Lapangan::findOrFail($id)->delete();
        return redirect('/lapangan')->with('sukses', 'Lapangan berhasil dihapus!');
    }
}