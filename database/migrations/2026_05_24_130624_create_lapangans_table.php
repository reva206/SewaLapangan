<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// database/migrations/xxxx_create_lapangans_table.php
return new class extends Migration {
    public function up(): void {
        Schema::create('lapangans', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('jenis')->default('Indoor'); // Indoor / Outdoor
            $table->integer('harga_per_jam');
            $table->enum('status', ['tersedia', 'tidak tersedia'])->default('tersedia');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('lapangans'); }
};