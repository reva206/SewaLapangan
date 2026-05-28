@extends('templates.app')
@section('title', 'Tambah Booking')
@section('content')

<div class="card">
  <div class="card-header">
    <h4>Tambah Booking</h4>
    <div class="card-header-action">
      <a href="/booking" class="btn btn-secondary">Kembali</a>
    </div>
  </div>
  <div class="card-body">
    <form method="POST" action="/booking/simpan">
      @csrf
      <div class="form-group">
        <label>Lapangan <span class="text-danger">*</span></label>
        <select name="lapangan_id" class="form-control" required>
          <option value="">-- Pilih Lapangan --</option>
          @foreach($lapangans as $lap)
          <option value="{{ $lap->id }}">
            {{ $lap->nama }} (Rp {{ number_format($lap->harga_per_jam,0,',','.') }}/jam)
          </option>
          @endforeach
        </select>
      </div>
      <div class="form-group">
        <label>Member <small class="text-muted">(opsional)</small></label>
        <select name="member_id" class="form-control">
          <option value="">-- Tanpa Member --</option>
          @foreach($members as $m)
          <option value="{{ $m->id }}">{{ $m->nama }} - {{ $m->no_hp }}</option>
          @endforeach
        </select>
      </div>
      <div class="form-group">
        <label>Nama Pemesan <span class="text-danger">*</span></label>
        <input type="text" name="nama_pemesan" class="form-control" required>
      </div>
      <div class="form-group">
        <label>No HP <span class="text-danger">*</span></label>
        <input type="text" name="no_hp" class="form-control" required>
      </div>
      <div class="form-group">
        <label>Tanggal <span class="text-danger">*</span></label>
        <input type="date" name="tanggal" class="form-control" required>
      </div>
      <div class="form-row">
        <div class="form-group col-md-6">
          <label>Jam Mulai</label>
          <input type="time" name="jam_mulai" class="form-control" required>
        </div>
        <div class="form-group col-md-6">
          <label>Jam Selesai</label>
          <input type="time" name="jam_selesai" class="form-control" required>
        </div>
      </div>
      <div class="form-group">
        <label>Status</label>
        <select name="status" class="form-control">
          <option value="pending">Pending</option>
          <option value="konfirmasi">Konfirmasi</option>
          <option value="batal">Batal</option>
        </select>
      </div>
      <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
  </div>
</div>

@endsection