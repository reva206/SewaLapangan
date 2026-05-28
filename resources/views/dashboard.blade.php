<!-- resources/views/dashboard.blade.php -->
@extends('templates.app')
@section('title', 'Dashboard')
@section('content')

<div class="row">
  <div class="col-lg-3 col-md-6 col-sm-6 col-12">
    <div class="card card-statistic-1">
      <div class="card-icon bg-primary">
        <i class="fas fa-border-all"></i>
      </div>
      <div class="card-wrap">
        <div class="card-header"><h4>Total Lapangan</h4></div>
        <div class="card-body">{{ \App\Models\Lapangan::count() }}</div>
      </div>
    </div>
  </div>
  <div class="col-lg-3 col-md-6 col-sm-6 col-12">
    <div class="card card-statistic-1">
      <div class="card-icon bg-success">
        <i class="fas fa-users"></i>
      </div>
      <div class="card-wrap">
        <div class="card-header"><h4>Total Member</h4></div>
        <div class="card-body">{{ \App\Models\Member::count() }}</div>
      </div>
    </div>
  </div>
  <div class="col-lg-3 col-md-6 col-sm-6 col-12">
    <div class="card card-statistic-1">
      <div class="card-icon bg-warning">
        <i class="fas fa-calendar-check"></i>
      </div>
      <div class="card-wrap">
        <div class="card-header"><h4>Total Booking</h4></div>
        <div class="card-body">{{ \App\Models\Booking::count() }}</div>
      </div>
    </div>
  </div>
  <div class="col-lg-3 col-md-6 col-sm-6 col-12">
    <div class="card card-statistic-1">
      <div class="card-icon bg-danger">
        <i class="fas fa-money-bill-wave"></i>
      </div>
      <div class="card-wrap">
        <div class="card-header"><h4>Pendapatan</h4></div>
        <div class="card-body">
          Rp {{ number_format(\App\Models\Pembayaran::where('status','lunas')->sum('jumlah_bayar'),0,',','.') }}
        </div>
      </div>
    </div>
  </div>
</div>

@endsection