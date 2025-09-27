@extends('layouts.app')
@section('title', 'Detail Pengurus')

@section('main')
<div class="main-content">
  <section class="section">
    <div class="section-header">
      <h1>Detail Pengurus</h1>
    </div>

    <div class="section-body">
      <div class="card">
        <div class="card-body">
          <div class="form-group">
            <label for="nama">Nama Pengurus:</label>
            <p>{{ $pengurus->nama }}</p>
          </div>

          <div class="form-group">
            <label for="jabatan">Jabatan:</label>
            <p>{{ $pengurus->jabatan }}</p>
          </div>

          <div class="form-group">
            <label for="tahun_jabatan">Tahun Jabatan:</label>
            <p>{{ $pengurus->tahun_jabatan }}</p>
          </div>

          <div class="form-group">
            <label for="deskripsi">Deskripsi:</label>
            <p>{{ $pengurus->deskripsi ?? 'Tidak ada deskripsi.' }}</p>
          </div>

          <div class="form-group">
            <label for="foto">Foto:</label>
            <p>
              @if($pengurus->foto)
                <img src="{{ asset('storage/' . $pengurus->foto) }}" alt="Foto Pengurus" width="150">
              @else
                Tidak ada foto
              @endif
            </p>
          </div>

          <div class=" justify-content-between mt-4 mb-3">
            <a href="{{ route('admin.pengurus.index') }}" class="btn btn-secondary">Kembali</a>
            <form action="{{ route('admin.pengurus.delete', $pengurus->id) }}" method="POST" style="display:inline;">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus pengurus ini?')">Hapus</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>
@endsection
