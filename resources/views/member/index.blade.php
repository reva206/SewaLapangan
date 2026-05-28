@extends('templates.app')
@section('title', 'Data Member')
@section('content')

<div class="card">
  <div class="card-header">
    <h4>Data Member</h4>
    <div class="card-header-action">
      <a href="/member/tambah" class="btn btn-primary">+ Tambah</a>
    </div>
  </div>
  <div class="card-body">
    <table class="table table-bordered table-striped">
      <thead>
        <tr><th>#</th><th>Nama</th><th>No HP</th><th>Email</th><th>Alamat</th><th>Aksi</th></tr>
      </thead>
      <tbody>
        @foreach($data as $i => $row)
        <tr>
          <td>{{ $i+1 }}</td>
          <td>{{ $row->nama }}</td>
          <td>{{ $row->no_hp }}</td>
          <td>{{ $row->email ?? '-' }}</td>
          <td>{{ $row->alamat ?? '-' }}</td>
          <td>
            <form action="/member/edit/{{ $row->id }}" method="POST" class="d-inline">
              @csrf <button class="btn btn-sm btn-warning">Edit</button>
            </form>
            <a href="/member/hapus/{{ $row->id }}"
               onclick="return confirm('Hapus?')"
               class="btn btn-sm btn-danger">Hapus</a>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

@endsection