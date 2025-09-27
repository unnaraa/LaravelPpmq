@extends('layouts.app')
@section('title', 'Manajemen Galeri')

@section('main')
<div class="main-content">
  <section class="section">
    <div class="section-header">
      <h1>Manajemen Galeri</h1>
      {{-- <div class="section-header-button ms-auto">
        <a href="{{ route('admin.gallery.create') }}" class="btn btn-success">+ Tambah Galeri</a>
      </div> --}}
    </div>

    <div class="section-body">
      @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif

      <div class="card">
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover table-striped table-nowrap mb-0 align-middle">
              <thead class="table-light">
                <tr>
                  <th style="width:56px">No</th>
                  <th>Judul</th>
                  <th style="width:280px">Description</th>
                  <th style="width:110px">Tipe</th>
                  <th style="width:240px">Preview</th>
                  <th style="width:120px">Aksi</th>
                </tr>
              </thead>
              <tbody>
                @forelse($galleries as $g)
                  <tr>
                    <td>{{ ($galleries->currentPage()-1)*$galleries->perPage() + $loop->iteration }}</td>
                    <td class="fw-semibold">{{ $g->title }}</td>
                    <td class="text-muted">
                      {{ \Illuminate\Support\Str::limit($g->description ?? '-', 120) }}
                    </td>
                    <td class="text-uppercase">{{ $g->type }}</td>
                    <td>
                      @if($g->type === 'foto')
                        <img
                          src="{{ asset('storage/' . ($g->thumbnail ?: $g->file)) }}"
                          alt="{{ $g->title }}"
                          width="220"
                          class="img-thumbnail">
                      @else
                        <video width="220" controls>
                          <source src="{{ asset('storage/'.$g->file) }}" type="video/mp4">
                        </video>
                      @endif
                    </td>

                    {{-- Actions --}}
                    <td>
                      <form action="{{ route('admin.gallery.destroy', $g->id) }}" method="POST"
                            onsubmit="return confirm('Hapus item ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger w-100">Hapus</button>
                      </form>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="6" class="text-center text-muted py-5">
                      Belum ada galeri.<br>
                      <a href="{{ route('admin.gallery.create') }}" class="btn btn-sm btn-success mt-3">
                        + Tambah Galeri
                      </a>
                    </td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>

        @if($galleries->hasPages())
          <div class="card-footer d-flex justify-content-center">
            {{ $galleries->links() }}
          </div>
        @endif
      </div>
    </div>
  </section>
</div>
@endsection
