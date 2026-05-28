@extends('templates.app')
@section('title', 'Data Booking')
@section('content')

<div class="card">
  <div class="card-header">
    <h4>Data Booking</h4>
    <div class="card-header-action">
      <a href="/booking/tambah" class="btn btn-primary">+ Tambah</a>
    </div>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered table-striped">
        <thead>
          <tr>
            <th>#</th><th>Lapangan</th><th>Pemesan</th><th>No HP</th>
            <th>Tanggal</th><th>Jam</th><th>Durasi</th>
            <th>Total</th><th>Status</th><th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($data as $i => $row)
          <tr>
            <td>{{ $i+1 }}</td>
            <td>{{ $row->lapangan->nama }}</td>
            <td>{{ $row->nama_pemesan }}</td>
            <td>{{ $row->no_hp }}</td>
            <td>{{ \Carbon\Carbon::parse($row->tanggal)->format('d/m/Y') }}</td>
            <td>{{ $row->jam_mulai }} - {{ $row->jam_selesai }}</td>
            <td>{{ $row->durasi_jam }} jam</td>
            <td>Rp {{ number_format($row->total_bayar,0,',','.') }}</td>
            <td>
              <span class="badge badge-{{
                $row->status=='konfirmasi' ? 'success' :
                ($row->status=='batal'     ? 'danger'  : 'warning')
              }}">
                {{ ucfirst($row->status) }}
              </span>
            </td>
            <td>
              <form action="/booking/edit/{{ $row->id }}" method="POST" class="d-inline">
                @csrf <button class="btn btn-sm btn-warning">Edit</button>
              </form>
              <a href="/booking/hapus/{{ $row->id }}"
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