<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// database/migrations/xxxx_create_pembayarans_table.php
return new class extends Migration {
    public function up(): void {
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->onDelete('cascade');
            $table->date('tanggal_bayar');
            $table->integer('jumlah_bayar');
            $table->enum('metode', ['tunai', 'transfer', 'qris'])->default('tunai');
            $table->enum('status', ['lunas', 'belum lunas'])->default('belum lunas');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('pembayarans'); }
};