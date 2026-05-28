<?php

// app/Http/Controllers/PembayaranController.php
namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Booking;
use Illuminate\Http\Request;

class PembayaranController extends Controller {

    public function index() {
        $data = Pembayaran::with('booking.lapangan')->latest()->get();
        return view('pembayaran.index', compact('data'));
    }

    public function tambah() {
        $bookings = Booking::where('status','konfirmasi')->get();
        return view('pembayaran.tambah', compact('bookings'));
    }

    public function simpan(Request $request) {
        $request->validate([
            'booking_id'    => 'required',
            'tanggal_bayar' => 'required|date',
            'jumlah_bayar'  => 'required|integer',
            'metode'        => 'required',
            'status'        => 'required',
        ]);
        Pembayaran::create($request->all());
        return redirect('/pembayaran')->with('sukses', 'Pembayaran berhasil disimpan!');
    }

    public function edit(Request $request, $id) {
        $data     = Pembayaran::findOrFail($id);
        $bookings = Booking::all();
        return view('pembayaran.edit', compact('data','bookings'));
    }

    public function update(Request $request) {
        Pembayaran::findOrFail($request->id)->update($request->except('_token'));
        return redirect('/pembayaran')->with('sukses', 'Pembayaran berhasil diupdate!');
    }

    public function hapus($id) {
        Pembayaran::findOrFail($id)->delete();
        return redirect('/pembayaran')->with('sukses', 'Pembayaran berhasil dihapus!');
    }
}