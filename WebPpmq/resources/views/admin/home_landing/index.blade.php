@extends('layouts.app')
@section('title', 'Data Home Landing')

@section('main')
<div class="main-content">
  <section class="section">
    <div class="section-header">
      <h1>Data Home Landing</h1>
      <div class="section-header-button ml-auto">
        <a href="{{ route('admin.home-landing.create') }}" class="btn btn-success">Tambah Home Landing</a>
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
                  <th>Title</th>
                  <th>Slides</th>
                  <th>Updated</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                @foreach($items as $item)
                  <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->title }}</td>
                    <td>{{ $item->slides_count }}</td>
                    <td>{{ $item->updated_at->diffForHumans() }}</td>
                    <td>
                      <div class="d-flex justify-content-start gap-2">
                        <a href="{{ route('admin.home-landing.edit', $item) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form action="{{ route('admin.home-landing.destroy', $item) }}" method="POST" style="display:inline;">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</button>
                        </form>
                      </div>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>

          @if($items->hasPages())
            <div class="card-footer d-flex justify-content-center">
              {{ $items->links() }}
            </div>
          @endif
        </div>
      </div>
    </div>
  </section>
</div>
@endsection
