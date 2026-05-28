@extends('templates.app')
@section('title', 'Edit Lapangan')
@section('content')

<div class="card">
  <div class="card-header">
    <h4>Edit Lapangan</h4>
    <div class="card-header-action">
      <a href="/lapangan" class="btn btn-secondary">Kembali</a>
    </div>
  </div>
  <div class="card-body">
    <form method="POST" action="/lapangan/update">
      @csrf
      <input type="hidden" name="id" value="{{ $data->id }}">
      <div class="form-group">
        <label>Nama Lapangan</label>
        <input type="text" name="nama" class="form-control" value="{{ $data->nama }}" required>
      </div>
      <div class="form-group">
        <label>Jenis</label>
        <select name="jenis" class="form-control">
          <option {{ $data->jenis=='Indoor'  ? 'selected':'' }}>Indoor</option>
          <option {{ $data->jenis=='Outdoor' ? 'selected':'' }}>Outdoor</option>
        </select>
      </div>
      <div class="form-group">
        <label>Harga per Jam (Rp)</label>
        <input type="number" name="harga_per_jam" class="form-control"
               value="{{ $data->harga_per_jam }}" required>
      </div>
      <div class="form-group">
        <label>Status</label>
        <select name="status" class="form-control">
          <option value="tersedia"       {{ $data->status=='tersedia'      ?'selected':'' }}>Tersedia</option>
          <option value="tidak tersedia" {{ $data->status=='tidak tersedia'?'selected':'' }}>Tidak Tersedia</option>
        </select>
      </div>
      <button type="submit" class="btn btn-primary">Update</button>
    </form>
  </div>
</div>

@endsection