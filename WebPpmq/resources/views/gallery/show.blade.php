@extends('layouts.app')
@section('title', $gallery->title ?? 'Detail Galeri')

@section('content')
<div class="container py-4">
  <a href="{{ url()->previous() }}" class="btn btn-light mb-3">&larr; Kembali</a>

  <h1 class="h4">{{ $gallery->title }}</h1>
  <p class="text-muted">{{ $gallery->description }}</p>

  @if($gallery->type === 'foto')
    <img src="{{ asset('storage/'.$gallery->file) }}" class="img-fluid rounded border" alt="{{ $gallery->title }}">
  @else
    <div class="ratio ratio-16x9">
      <video controls>
        <source src="{{ asset('storage/'.$gallery->file) }}" type="video/mp4">
      </video>
    </div>
  @endif
</div>
@endsection

@section('main')
  @yield('content')
@endsection
