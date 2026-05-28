<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Lapangan extends Model {
    protected $fillable = ['nama', 'jenis', 'harga_per_jam', 'status'];

    public function bookings() {
        return $this->hasMany(Booking::class);
    }
}
