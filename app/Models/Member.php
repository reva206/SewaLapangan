<?php

// app/Models/Member.php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Member extends Model {
    protected $fillable = ['nama', 'no_hp', 'email', 'alamat'];

    public function bookings() {
        return $this->hasMany(Booking::class);
    }
}