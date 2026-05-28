@extends('templates.app')
@section('title', 'Tambah Member')
@section('content')

<div class="card">
  <div class="card-header">
    <h4>Tambah Member</h4>
    <div class="card-header-action">
      <a href="/member" class="btn btn-secondary">Kembali</a>
    </div>
  </div>
  <div class="card-body">
    <form method="POST" action="/member/simpan">
      @csrf
      <div class="form-group">
        <label>Nama <span class="text-danger">*</span></label>
        <input type="text" name="nama" class="form-control" required>
      </div>
      <div class="form-group">
        <label>No HP <span class="text-danger">*</span></label>
        <input type="text" name="no_hp" class="form-control" required>
      </div>
      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" class="form-control">
      </div>
      <div class="form-group">
        <label>Alamat</label>
        <textarea name="alamat" class="form-control" rows="3"></textarea>
      </div>
      <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
  </div>
</div>

@endsection