@extends('templates.app')
@section('title', 'Data Pembayaran')
@section('content')

<div class="card">
  <div class="card-header">
    <h4>Data Pembayaran</h4>
    <div class="card-header-action">
      <a href="/pembayaran/tambah" class="btn btn-primary">+ Tambah</a>
    </div>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered table-striped">
        <thead>
          <tr>
            <th>#</th><th>Booking</th><th>Lapangan</th>
            <th>Tgl Bayar</th><th>Jumlah</th><th>Metode</th>
            <th>Status</th><th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($data as $i => $row)
          <tr>
            <td>{{ $i+1 }}</td>
            <td>{{ $row->booking->nama_pemesan }}</td>
            <td>{{ $row->booking->lapangan->nama }}</td>
            <td>{{ \Carbon\Carbon::parse($row->tanggal_bayar)->format('d/m/Y') }}</td>
            <td>Rp {{ number_format($row->jumlah_bayar,0,',','.') }}</td>
            <td>{{ ucfirst($row->metode) }}</td>
            <td>
              <span class="badge badge-{{ $row->status=='lunas'?'success':'warning' }}">
                {{ ucfirst($row->status) }}
              </span>
            </td>
            <td>
              <form action="/pembayaran/edit/{{ $row->id }}" method="POST" class="d-inline">
                @csrf <button class="btn btn-sm btn-warning">Edit</button>
              </form>
              <a href="/pembayaran/hapus/{{ $row->id }}"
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