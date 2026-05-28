<?php

// app/Models/Pembayaran.php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model {
    protected $fillable = [
        'booking_id','tanggal_bayar',
        'jumlah_bayar','metode','status'
    ];

    public function booking() { return $this->belongsTo(Booking::class); }
}