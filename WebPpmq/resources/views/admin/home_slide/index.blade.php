@extends('layouts.app')
@section('title', 'Data Home Slides')

@section('main')
<div class="main-content">
  <section class="section">
    <div class="section-header">
      <h1>Data Home Slides</h1>
      <div class="section-header-button ml-auto">
        <a href="{{ route('admin.home-slides.create') }}" class="btn btn-success">Tambah Home Slide</a>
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
                  <th>Home</th>
                  <th>Order</th>
                  <th>Title</th>
                  <th>Image</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                @foreach($slides as $slide)
                  <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $slide->home->title ?? '—' }}</td>
                    <td>{{ $slide->order }}</td>
                    <td>{{ $slide->title }}</td>
                    <td><img src="{{ asset('storage/'.$slide->image_path) }}" style="height:42px; border-radius:6px;"></td>
                    <td>
                      <div class="d-flex justify-content-start gap-2">
                        <a href="{{ route('admin.home-slides.edit', $slide) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form action="{{ route('admin.home-slides.destroy', $slide) }}" method="POST" style="display:inline;">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus?')">Hapus</button>
                        </form>
                      </div>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>

          @if($slides->hasPages())
            <div class="card-footer d-flex justify-content-center">
              {{ $slides->links() }}
            </div>
          @endif
        </div>
      </div>
    </div>
  </section>
</div>
@endsection
