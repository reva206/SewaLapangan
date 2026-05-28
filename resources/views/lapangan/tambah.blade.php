@extends('templates.app')
@section('title', 'Tambah Lapangan')
@section('content')

<div class="card">
  <div class="card-header">
    <h4>Tambah Lapangan</h4>
    <div class="card-header-action">
      <a href="/lapangan" class="btn btn-secondary">Kembali</a>
    </div>
  </div>
  <div class="card-body">
    <form method="POST" action="/lapangan/simpan">
      @csrf
      <div class="form-group">
        <label>Nama Lapangan</label>
        <input type="text" name="nama" class="form-control" required>
      </div>
      <div class="form-group">
        <label>Jenis</label>
        <select name="jenis" class="form-control">
          <option>Indoor</option>
          <option>Outdoor</option>
        </select>
      </div>
      <div class="form-group">
        <label>Harga per Jam (Rp)</label>
        <input type="number" name="harga_per_jam" class="form-control" required>
      </div>
      <div class="form-group">
        <label>Status</label>
        <select name="status" class="form-control">
          <option value="tersedia">Tersedia</option>
          <option value="tidak tersedia">Tidak Tersedia</option>
        </select>
      </div>
      <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
  </div>
</div>

@endsection