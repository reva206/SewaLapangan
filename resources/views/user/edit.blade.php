@extends('templates.app')
@section('title', 'Edit User')
@section('content')

<div class="card">
  <div class="card-header">
    <h4>Edit User</h4>
    <div class="card-header-action">
      <a href="/user" class="btn btn-secondary">Kembali</a>
    </div>
  </div>
  <div class="card-body">
    <form method="POST" action="/user/update">
      @csrf
      <input type="hidden" name="id" value="{{ $data->id }}">
      <div class="form-group">
        <label>Nama</label>
        <input type="text" name="name" class="form-control"
               value="{{ $data->name }}" required>
      </div>
      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" class="form-control"
               value="{{ $data->email }}" required>
      </div>
      <div class="form-group">
        <label>Password Baru <small class="text-muted">(kosongkan jika tidak diubah)</small></label>
        <input type="password" name="password" class="form-control">
      </div>
      <button type="submit" class="btn btn-primary">Update</button>
    </form>
  </div>
</div>

@endsection