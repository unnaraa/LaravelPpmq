@extends('layouts.app')
@section('title', 'Data Pengurus')

@section('main')
<div class="main-content">
  <section class="section">
    <div class="section-header">
      <h1>Data Pengurus</h1>
    </div>

    <div class="section-body">
      @if(session('ok'))
        <div class="alert alert-success">{{ session('ok') }}</div>
      @endif

      <div class="card">
        <div class="card-body">
          <div class="justify-content-between mb-3">
            <a href="{{ route('admin.pengurus.create') }}" class="btn btn-success">Tambah Pengurus</a>
          </div>

          <form method="GET" action="{{ route('admin.pengurus.index') }}">
            <div class="d-flex justify-content-between mb-3">
              <div class="form-group">
                <label for="tahun_jabatan">Tahun Jabatan:</label>
                <select name="tahun_jabatan" id="tahun_jabatan" class="form-control">
                  @for($i = 2000; $i <= date('Y'); $i++)
                    <option value="{{ $i }}" {{ $i == $tahun_jabatan ? 'selected' : '' }}>{{ $i }}</option>
                  @endfor
                </select>
              </div>
              <button type="submit" class="  justify-content-between mb-5 mt-3 btn btn-success">Filter</button>
            </div>
          </form>

          <div class="table-responsive p-3">
            <table class="table table-hover table-striped table-nowrap mb-0 align-middle">
              <thead class="table-light">
                <tr>
                  <th>No</th>
                  <th>Nama</th>
                  <th>Jabatan</th>
                  <th>Tahun</th>
                  <th>Foto</th>
                  <th>Deskripsi</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                @foreach($pengurus as $item)
                <tr>
                  <td>{{ $loop->iteration }}</td>
                  <td>{{ $item->nama }}</td>
                  <td>{{ $item->jabatan }}</td>
                  <td>{{ $item->tahun_jabatan }}</td>
                  <td>
                    @if($item->foto)
                      <img src="{{ asset('storage/' . $item->foto) }}" alt="Foto Pengurus" width="50">
                    @else
                      No Foto
                    @endif
                  </td>
                  <td>{{ Str::limit($item->deskripsi, 50) }}</td>
                  <td>
                    <div class="d-flex gap-2">
                      <a href="{{ route('admin.pengurus.show', $item->id) }}" class="btn btn-sm btn-outline-info">Lihat</a>
                      <form action="{{ route('admin.pengurus.delete', $item->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger"
                          onclick="return confirm('Apakah Anda yakin ingin menghapus pengurus ini?')">Hapus</button>
                      </form>
                    </div>
                  </td>
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>

          @if($pengurus->hasPages())
            <div class="card-footer d-flex justify-content-center">
              {{ $pengurus->links() }}
            </div>
          @endif
        </div>
      </div>
    </div>
  </section>
</div>
@endsection
