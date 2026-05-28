<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LapanganController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\LaporanController;

// Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

// Login
Route::get('/', function () {
    return view('login.view');
})->name('login');

Route::controller(LoginController::class)->group(function () {
    Route::post('/login/proses', 'proses');
    Route::get('/logout', 'logout');
});

// User
Route::prefix('user')->group(function () {
    Route::get('/',           [UserController::class, 'index']);
    Route::get('/tambah',     [UserController::class, 'tambah']);
    Route::post('/simpan',    [UserController::class, 'simpan']);
    Route::get('/hapus/{id}', [UserController::class, 'hapus']);
    Route::post('/edit/{id}', [UserController::class, 'edit']);
    Route::post('/update',    [UserController::class, 'update']);
});

// Lapangan
Route::prefix('lapangan')->group(function () {
    Route::get('/',           [LapanganController::class, 'index']);
    Route::get('/tambah',     [LapanganController::class, 'tambah']);
    Route::post('/simpan',    [LapanganController::class, 'simpan']);
    Route::get('/hapus/{id}', [LapanganController::class, 'hapus']);
    Route::post('/edit/{id}', [LapanganController::class, 'edit']);
    Route::post('/update',    [LapanganController::class, 'update']);
});

// Booking
Route::prefix('booking')->group(function () {
    Route::get('/',           [BookingController::class, 'index']);
    Route::get('/tambah',     [BookingController::class, 'tambah']);
    Route::post('/simpan',    [BookingController::class, 'simpan']);
    Route::get('/hapus/{id}', [BookingController::class, 'hapus']);
    Route::post('/edit/{id}', [BookingController::class, 'edit']);
    Route::post('/update',    [BookingController::class, 'update']);
});

// Pembayaran
Route::prefix('pembayaran')->group(function () {
    Route::get('/',           [PembayaranController::class, 'index']);
    Route::get('/tambah',     [PembayaranController::class, 'tambah']);
    Route::post('/simpan',    [PembayaranController::class, 'simpan']);
    Route::get('/hapus/{id}', [PembayaranController::class, 'hapus']);
    Route::post('/edit/{id}', [PembayaranController::class, 'edit']);
    Route::post('/update',    [PembayaranController::class, 'update']);
});

// Member
Route::prefix('member')->group(function () {
    Route::get('/',           [MemberController::class, 'index']);
    Route::get('/tambah',     [MemberController::class, 'tambah']);
    Route::post('/simpan',    [MemberController::class, 'simpan']);
    Route::get('/hapus/{id}', [MemberController::class, 'hapus']);
    Route::post('/edit/{id}', [MemberController::class, 'edit']);
    Route::post('/update',    [MemberController::class, 'update']);
});

// Laporan
Route::prefix('laporan')->group(function () {
    Route::get('/', [LaporanController::class, 'index']);
});