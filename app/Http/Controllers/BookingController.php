<?php

// app/Http/Controllers/BookingController.php
namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Lapangan;
use App\Models\Member;
use Illuminate\Http\Request;

class BookingController extends Controller {

    public function index() {
        $data = Booking::with(['lapangan','member'])->latest()->get();
        return view('booking.index', compact('data'));
    }

    public function tambah() {
        $lapangans = Lapangan::where('status','tersedia')->get();
        $members   = Member::all();
        return view('booking.tambah', compact('lapangans','members'));
    }

    public function simpan(Request $request) {
        $request->validate([
            'lapangan_id'  => 'required',
            'nama_pemesan' => 'required',
            'no_hp'        => 'required',
            'tanggal'      => 'required|date',
            'jam_mulai'    => 'required',
            'jam_selesai'  => 'required',
        ]);

        $lapangan = Lapangan::findOrFail($request->lapangan_id);
        $mulai    = \Carbon\Carbon::parse($request->jam_mulai);
        $selesai  = \Carbon\Carbon::parse($request->jam_selesai);
        $durasi   = $mulai->diffInHours($selesai);
        $total    = $durasi * $lapangan->harga_per_jam;

        Booking::create([
            'lapangan_id'  => $request->lapangan_id,
            'member_id'    => $request->member_id,
            'nama_pemesan' => $request->nama_pemesan,
            'no_hp'        => $request->no_hp,
            'tanggal'      => $request->tanggal,
            'jam_mulai'    => $request->jam_mulai,
            'jam_selesai'  => $request->jam_selesai,
            'durasi_jam'   => $durasi,
            'total_bayar'  => $total,
            'status'       => $request->status ?? 'pending',
        ]);

        return redirect('/booking')->with('sukses', 'Booking berhasil disimpan!');
    }

    public function edit(Request $request, $id) {
        $data      = Booking::findOrFail($id);
        $lapangans = Lapangan::all();
        $members   = Member::all();
        return view('booking.edit', compact('data','lapangans','members'));
    }

    public function update(Request $request) {
    $booking  = Booking::findOrFail($request->id);
    $lapangan = Lapangan::findOrFail($request->lapangan_id);

    // Hitung ulang durasi & total
    $mulai   = \Carbon\Carbon::parse($request->jam_mulai);
    $selesai = \Carbon\Carbon::parse($request->jam_selesai);
    $durasi  = $mulai->diffInHours($selesai);
    $total   = $durasi * $lapangan->harga_per_jam;

    $booking->update([
        'lapangan_id'  => $request->lapangan_id,
        'member_id'    => $request->member_id,
        'nama_pemesan' => $request->nama_pemesan,
        'no_hp'        => $request->no_hp,
        'tanggal'      => $request->tanggal,
        'jam_mulai'    => $request->jam_mulai,
        'jam_selesai'  => $request->jam_selesai,
        'durasi_jam'   => $durasi,   // ← otomatis terhitung
        'total_bayar'  => $total,    // ← otomatis terhitung
        'status'       => $request->status,
    ]);

    return redirect('/booking')->with('sukses', 'Booking berhasil diupdate!');
}

    public function hapus($id) {
        Booking::findOrFail($id)->delete();
        return redirect('/booking')->with('sukses', 'Booking berhasil dihapus!');
    }
}