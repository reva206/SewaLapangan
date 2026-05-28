@extends('templates.app')
@section('title', 'Data User')
@section('content')

<div class="card">
  <div class="card-header">
    <h4>Data User</h4>
    <div class="card-header-action">
      <a href="/user/tambah" class="btn btn-primary">+ Tambah</a>
    </div>
  </div>
  <div class="card-body">
    <table class="table table-bordered table-striped">
      <thead>
        <tr><th>#</th><th>Nama</th><th>Email</th><th>Aksi</th></tr>
      </thead>
      <tbody>
        @foreach($data as $i => $row)
        <tr>
          <td>{{ $i+1 }}</td>
          <td>{{ $row->name }}</td>
          <td>{{ $row->email }}</td>
          <td>
            <form action="/user/edit/{{ $row->id }}" method="POST" class="d-inline">
              @csrf <button class="btn btn-sm btn-warning">Edit</button>
            </form>
            <a href="/user/hapus/{{ $row->id }}"
               onclick="return confirm('Hapus user ini?')"
               class="btn btn-sm btn-danger">Hapus</a>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

@endsection