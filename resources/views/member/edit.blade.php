@extends('templates.app')
@section('title', 'Edit Member')
@section('content')

<div class="card">
  <div class="card-header">
    <h4>Edit Member</h4>
    <div class="card-header-action">
      <a href="/member" class="btn btn-secondary">Kembali</a>
    </div>
  </div>
  <div class="card-body">
    <form method="POST" action="/member/update">
      @csrf
      <input type="hidden" name="id" value="{{ $data->id }}">
      <div class="form-group">
        <label>Nama</label>
        <input type="text" name="nama" class="form-control" value="{{ $data->nama }}" required>
      </div>
      <div class="form-group">
        <label>No HP</label>
        <input type="text" name="no_hp" class="form-control" value="{{ $data->no_hp }}" required>
      </div>
      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="{{ $data->email }}">
      </div>
      <div class="form-group">
        <label>Alamat</label>
        <textarea name="alamat" class="form-control" rows="3">{{ $data->alamat }}</textarea>
      </div>
      <button type="submit" class="btn btn-primary">Update</button>
    </form>
  </div>
</div>

@endsection