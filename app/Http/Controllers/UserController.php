<?php

// app/Http/Controllers/UserController.php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller {

    public function index() {
        $data = User::all();
        return view('user.index', compact('data'));
    }

    public function tambah() {
        return view('user.tambah');
    }

    public function simpan(Request $request) {
        $request->validate([
            'name'     => 'required',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);
        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);
        return redirect('/user')->with('sukses', 'User berhasil ditambahkan!');
    }

    public function edit(Request $request, $id) {
        $data = User::findOrFail($id);
        return view('user.edit', compact('data'));
    }

    public function update(Request $request) {
        $user = User::findOrFail($request->id);
        $upd  = ['name' => $request->name, 'email' => $request->email];
        if ($request->filled('password')) {
            $upd['password'] = Hash::make($request->password);
        }
        $user->update($upd);
        return redirect('/user')->with('sukses', 'User berhasil diupdate!');
    }

    public function hapus($id) {
        User::findOrFail($id)->delete();
        return redirect('/user')->with('sukses', 'User berhasil dihapus!');
    }
}