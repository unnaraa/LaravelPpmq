@extends('layouts.app')
@section('title', 'Tambah Pengurus')

@section('main')
<div class="main-content">
  <section class="section">
    <div class="section-header">
      <h1>Tambah Pengurus</h1>
    </div>

    <div class="section-body">
      <div class="card">
        <div class="card-body">
          <form action="{{ route('admin.pengurus.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
              <label>Nama</label>
              <input type="text" name="nama" class="form-control" required>
            </div>

            <div class="form-group">
              <label>Jabatan</label>
              <input type="text" name="jabatan" class="form-control" required>
            </div>

            <div class="form-group">
              <label>Tahun Jabatan</label>
              <input type="number" name="tahun_jabatan" class="form-control" value="{{ date('Y') }}" required>
            </div>

            <div class="form-group">
              <label>Deskripsi</label>
              <textarea name="deskripsi" class="form-control"></textarea>
            </div>

            <div class="form-group">
              <label>Foto</label>
              <input type="file" name="foto" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
          </form>
        </div>
      </div>
    </div>
  </section>
</div>
@endsection
