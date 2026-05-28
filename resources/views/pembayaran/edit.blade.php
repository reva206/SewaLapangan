@extends('templates.app')
@section('title', 'Edit Pembayaran')
@section('content')

<div class="card">
  <div class="card-header">
    <h4>Edit Pembayaran</h4>
    <div class="card-header-action">
      <a href="/pembayaran" class="btn btn-secondary">Kembali</a>
    </div>
  </div>
  <div class="card-body">
    <form method="POST" action="/pembayaran/update">
      @csrf
      <input type="hidden" name="id" value="{{ $data->id }}">
      <div class="form-group">
        <label>Booking</label>
        <select name="booking_id" class="form-control">
          @foreach($bookings as $b)
          <option value="{{ $b->id }}"
            {{ $data->booking_id==$b->id?'selected':'' }}>
            {{ $b->nama_pemesan }} - {{ $b->lapangan->nama }}
          </option>
          @endforeach
        </select>
      </div>
      <div class="form-group">
        <label>Tanggal Bayar</label>
        <input type="date" name="tanggal_bayar" class="form-control"
               value="{{ $data->tanggal_bayar }}">
      </div>
      <div class="form-group">
        <label>Jumlah Bayar (Rp)</label>
        <input type="number" name="jumlah_bayar" class="form-control"
               value="{{ $data->jumlah_bayar }}">
      </div>
      <div class="form-group">
        <label>Metode</label>
        <select name="metode" class="form-control">
          @foreach(['tunai','transfer','qris'] as $m)
          <option value="{{ $m }}" {{ $data->metode==$m?'selected':'' }}>
            {{ ucfirst($m) }}
          </option>
          @endforeach
        </select>
      </div>
      <div class="form-group">
        <label>Status</label>
        <select name="status" class="form-control">
          <option value="belum lunas" {{ $data->status=='belum lunas'?'selected':'' }}>Belum Lunas</option>
          <option value="lunas"       {{ $data->status=='lunas'      ?'selected':'' }}>Lunas</option>
        </select>
      </div>
      <button type="submit" class="btn btn-primary">Update</button>
    </form>
  </div>
</div>

@endsection