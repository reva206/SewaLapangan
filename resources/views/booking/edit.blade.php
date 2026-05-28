@extends('templates.app')
@section('title', 'Edit Booking')
@section('content')

<div class="card">
  <div class="card-header">
    <h4>Edit Booking</h4>
    <div class="card-header-action">
      <a href="/booking" class="btn btn-secondary">Kembali</a>
    </div>
  </div>
  <div class="card-body">
    <form method="POST" action="/booking/update">
      @csrf
      <input type="hidden" name="id" value="{{ $data->id }}">
      <div class="form-group">
        <label>Lapangan</label>
        <select name="lapangan_id" class="form-control">
          @foreach($lapangans as $lap)
          <option value="{{ $lap->id }}"
            {{ $data->lapangan_id==$lap->id?'selected':'' }}>
            {{ $lap->nama }}
          </option>
          @endforeach
        </select>
      </div>
      <div class="form-group">
        <label>Member</label>
        <select name="member_id" class="form-control">
          <option value="">-- Tanpa Member --</option>
          @foreach($members as $m)
          <option value="{{ $m->id }}"
            {{ $data->member_id==$m->id?'selected':'' }}>
            {{ $m->nama }}
          </option>
          @endforeach
        </select>
      </div>
      <div class="form-group">
        <label>Nama Pemesan</label>
        <input type="text" name="nama_pemesan" class="form-control"
               value="{{ $data->nama_pemesan }}" required>
      </div>
      <div class="form-group">
        <label>No HP</label>
        <input type="text" name="no_hp" class="form-control"
               value="{{ $data->no_hp }}" required>
      </div>
      <div class="form-group">
        <label>Tanggal</label>
        <input type="date" name="tanggal" class="form-control"
               value="{{ $data->tanggal }}" required>
      </div>
      <div class="form-row">
        <div class="form-group col-md-6">
          <label>Jam Mulai</label>
          <input type="time" name="jam_mulai" class="form-control"
                 value="{{ $data->jam_mulai }}">
        </div>
        <div class="form-group col-md-6">
          <label>Jam Selesai</label>
          <input type="time" name="jam_selesai" class="form-control"
                 value="{{ $data->jam_selesai }}">
        </div>
      </div>
      <div id="info-kalkulasi"></div>
      <div class="form-group">
        <label>Status</label>
        <select name="status" class="form-control">
          @foreach(['pending','konfirmasi','batal'] as $s)
          <option value="{{ $s }}" {{ $data->status==$s?'selected':'' }}>
            {{ ucfirst($s) }}
          </option>
          @endforeach
        </select>
      </div>
      <button type="submit" class="btn btn-primary">Update</button>
    </form>
  </div>
</div>
  <script>
  document.addEventListener('DOMContentLoaded', function () {
      const lapanganSelect = document.querySelector('[name="lapangan_id"]');
      const jamMulai       = document.querySelector('[name="jam_mulai"]');
      const jamSelesai     = document.querySelector('[name="jam_selesai"]');
      const infoDiv        = document.getElementById('info-kalkulasi');

      // Data harga lapangan (ambil dari blade)
      const hargaMap = {
          @foreach($lapangans as $lap)
          {{ $lap->id }}: {{ $lap->harga_per_jam }},
          @endforeach
      };

      // function hitungDurasi() {
      //     const mulai   = jamMulai.value;
      //     const selesai = jamSelesai.value;
      //     const lapId   = lapanganSelect.value;

      //     if (!mulai || !selesai || !lapId) return;

      //     const [jm, mm] = mulai.split(':').map(Number);
      //     const [js, ms] = selesai.split(':').map(Number);
      //     const durasi   = (js * 60 + ms - (jm * 60 + mm)) / 60;

      //     if (durasi <= 0) {
      //         infoDiv.innerHTML = '<span class="text-danger">Jam selesai harus lebih besar dari jam mulai!</span>';
      //         return;
      //     }

          const harga = hargaMap[lapId] || 0;
          const total = durasi * harga;

          infoDiv.innerHTML = `
              <div class="alert alert-info mt-2">
                  <strong>Durasi:</strong> ${durasi} jam &nbsp;|&nbsp;
                  <strong>Total:</strong> Rp ${total.toLocaleString('id-ID')}
              </div>
          `;
      }

      lapanganSelect.addEventListener('change', hitungDurasi);
      jamMulai.addEventListener('change', hitungDurasi);
      jamSelesai.addEventListener('change', hitungDurasi);

      // Jalankan saat halaman load
      hitungDurasi();
  });
</script>
@endsection