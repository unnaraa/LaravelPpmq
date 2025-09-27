@extends('layouts.app')
@section('title','Galeri')

@section('content')
<div class="container py-4">
  <div class="d-flex align-items-center justify-content-between mb-3">
    <h1 class="h4 mb-0">Galeri</h1>
    <div class="btn-group">
      <a href="{{ route('gallery.public.index') }}" class="btn btn-outline-secondary {{ !$type ? 'active':'' }}">Semua</a>
      <a href="{{ route('gallery.public.index', ['type'=>'foto']) }}" class="btn btn-outline-secondary {{ $type==='foto' ? 'active':'' }}">Foto</a>
      <a href="{{ route('gallery.public.index', ['type'=>'video']) }}" class="btn btn-outline-secondary {{ $type==='video' ? 'active':'' }}">Video</a>
    </div>
  </div>

  @if($galleries->count())
    <div class="row">
      @foreach($galleries as $g)
        <div class="col-md-3 mb-4">
          <div class="card h-100">
            @if($g->type === 'foto')
              <a href="{{ route('gallery.public.show',$g->id) }}">
                <img src="{{ asset('storage/'.$g->thumbnail ?: $g->file) }}" class="card-img-top" alt="{{ $g->title }}">
              </a>
            @else
              <a href="{{ route('gallery.public.show',$g->id) }}">
                <div class="ratio ratio-16x9">
                  <video muted>
                    <source src="{{ asset('storage/'.$g->file) }}" type="video/mp4">
                  </video>
                </div>
              </a>
            @endif
            <div class="card-body">
              <div class="fw-semibold">{{ $g->title }}</div>
              <small class="text-muted text-uppercase">{{ $g->type }}</small>
            </div>
          </div>
        </div>
      @endforeach
    </div>

    {{ $galleries->links() }}
  @else
    <div class="text-center text-muted py-5">Belum ada konten.</div>
  @endif
</div>
@endsection

@section('main')
  @yield('content')
@endsection
