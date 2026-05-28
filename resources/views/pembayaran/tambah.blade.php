@extends('templates.app')
@section('title', 'Tambah Pembayaran')
@section('content')

<div class="card">
  <div class="card-header">
    <h4>Tambah Pembayaran</h4>
    <div class="card-header-action">
      <a href="/pembayaran" class="btn btn-secondary">Kembali</a>
    </div>
  </div>
  <div class="card-body">
    <form method="POST" action="/pembayaran/simpan">
      @csrf
      <div class="form-group">
        <label>Booking <span class="text-danger">*</span></label>
        <select name="booking_id" class="form-control" required>
          <option value="">-- Pilih Booking --</option>
          @foreach($bookings as $b)
          <option value="{{ $b->id }}">
            {{ $b->nama_pemesan }} - {{ $b->lapangan->nama }}
            ({{ \Carbon\Carbon::parse($b->tanggal)->format('d/m/Y') }})
          </option>
          @endforeach
        </select>
      </div>
      <div class="form-group">
        <label>Tanggal Bayar <span class="text-danger">*</span></label>
        <input type="date" name="tanggal_bayar" class="form-control" required>
      </div>
      <div class="form-group">
        <label>Jumlah Bayar (Rp) <span class="text-danger">*</span></label>
        <input type="number" name="jumlah_bayar" class="form-control" required>
      </div>
      <div class="form-group">
        <label>Metode Pembayaran</label>
        <select name="metode" class="form-control">
          <option value="tunai">Tunai</option>
          <option value="transfer">Transfer</option>
          <option value="qris">QRIS</option>
        </select>
      </div>
      <div class="form-group">
        <label>Status</label>
        <select name="status" class="form-control">
          <option value="belum lunas">Belum Lunas</option>
          <option value="lunas">Lunas</option>
        </select>
      </div>
      <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
  </div>
</div>

@endsection