@extends('layouts.app')
@section('title', 'Data Artikel')

@section('main')
<div class="main-content">
  <section class="section">

    <div class="section-header">
      <h1>Data Artikel</h1>
        <div class="section-header-button ml-auto">
          <a href="{{ route('admin.artikel.create') }}" class="btn btn-success">Tambah Artikel</a> {{-- ⟵ NEW --}}
        </div>
    </div>


    <div class="section-body">
      @if(session('ok'))
        <div class="alert alert-success">{{ session('ok') }}</div>
      @endif

      <div class="card">
        <div class="card-body">
          <div class="table-responsive p-3">
            <table class="table table-hover table-striped table-nowrap mb-0 align-middle">
              <thead class="table-light">
                <tr>
                  <th>No</th>
                  <th>Judul</th>
                  <th>Topik</th>
                  <th>Status</th>
                  <th>Penerbit</th>
                  <th>Updated</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                @foreach($articles as $article)
                  <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $article->title }}</td>                  
                    <td>{{ $article->topic_label ?? 'No Topic' }}</td>
                    <td>{{ $article->status }}</td>
                    <td>{{ $article->user->name }}</td>
                    <td>{{ $article->updated_at->format('d M Y H:i') }}</td>
                    <td>
                      <div class="d-flex justify-content-start gap-2">
                        <a href="{{ route('admin.artikel.show', $article->id) }}" class="btn btn-sm btn-outline-info">Lihat</a>
                        <a href="{{ route('admin.artikel.edit', $article->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form action="{{ route('admin.artikel.delete', $article->id) }}" method="POST" style="display:inline;">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus artikel ini?')">Hapus</button>
                        </form>
                      </div>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>

          @if($articles->hasPages())
            <div class="card-footer d-flex justify-content-center">
              {{ $articles->links() }}
            </div>
          @endif
        </div>
      </div>
    </div>
  </section>
</div>
@endsection
