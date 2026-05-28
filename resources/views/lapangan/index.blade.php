@extends('templates.app')
@section('title', 'Data Lapangan')
@section('content')

<div class="card">
  <div class="card-header">
    <h4>Data Lapangan</h4>
    <div class="card-header-action">
      <a href="/lapangan/tambah" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah
      </a>
    </div>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered table-striped">
        <thead>
          <tr>
            <th>#</th><th>Nama</th><th>Jenis</th>
            <th>Harga/Jam</th><th>Status</th><th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($data as $i => $row)
          <tr>
            <td>{{ $i+1 }}</td>
            <td>{{ $row->nama }}</td>
            <td>{{ $row->jenis }}</td>
            <td>Rp {{ number_format($row->harga_per_jam,0,',','.') }}</td>
            <td>
              <span class="badge badge-{{ $row->status=='tersedia'?'success':'danger' }}">
                {{ ucfirst($row->status) }}
              </span>
            </td>
            <td>
              <form action="/lapangan/edit/{{ $row->id }}" method="POST" class="d-inline">
                @csrf
                <button class="btn btn-sm btn-warning">Edit</button>
              </form>
              <a href="/lapangan/hapus/{{ $row->id }}"
                 onclick="return confirm('Hapus?')"
                 class="btn btn-sm btn-danger">Hapus</a>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>

@endsection