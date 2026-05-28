<?php

// app/Models/Booking.php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model {
    protected $fillable = [
        'lapangan_id','member_id','nama_pemesan','no_hp',
        'tanggal','jam_mulai','jam_selesai','durasi_jam',
        'total_bayar','status'
    ];

    public function lapangan() { return $this->belongsTo(Lapangan::class); }
    public function member()   { return $this->belongsTo(Member::class); }
    public function pembayaran(){ return $this->hasOne(Pembayaran::class); }
}