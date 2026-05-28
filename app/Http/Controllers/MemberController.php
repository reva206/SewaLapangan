<?php

// app/Http/Controllers/MemberController.php
namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller {

    public function index() {
        $data = Member::all();
        return view('member.index', compact('data'));
    }

    public function tambah() {
        return view('member.tambah');
    }

    public function simpan(Request $request) {
        $request->validate([
            'nama'  => 'required',
            'no_hp' => 'required',
        ]);
        Member::create($request->all());
        return redirect('/member')->with('sukses', 'Member berhasil ditambahkan!');
    }

    public function edit(Request $request, $id) {
        $data = Member::findOrFail($id);
        return view('member.edit', compact('data'));
    }

    public function update(Request $request) {
        Member::findOrFail($request->id)->update($request->except('_token'));
        return redirect('/member')->with('sukses', 'Member berhasil diupdate!');
    }

    public function hapus($id) {
        Member::findOrFail($id)->delete();
        return redirect('/member')->with('sukses', 'Member berhasil dihapus!');
    }
}