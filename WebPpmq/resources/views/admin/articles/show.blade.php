@extends('layouts.app')
@section('title', 'Lihat Artikel')

@section('main')
<div class="main-content">
  <section class="section">
    <div class="section-header">
      <h1>{{ $article->title }}</h1>
    </div>

    @if($article->thumbnail)
    <div class="mb-3 text-center">
      <img src="{{ asset('storage/'.$article->thumbnail) }}" 
           alt="{{ $article->title }}" 
           class="img-fluid rounded shadow-sm article-image">
    </div>
    @endif

    <div class="section-body">
      <div class="card">
        <div class="card-body">
          <h5>Topik: {{ $article->topic_label ?? 'Tidak ada topik' }}</h5>
          <p>{{ $article->body }}</p>
          <small>
            Diupload oleh: {{ optional($article->user)->name ?? 'User tidak ditemukan' }} 
            pada {{ $article->created_at->format('d M Y H:i') }}
          </small>
        </div>
      </div>
    </div>
  </section>
</div>

{{-- CSS khusus artikel --}}
<style>
  .article-image {
    max-width: 500px;
    width: 100%;
    height: auto;
  }

  @media (max-width: 576px) {
    .article-image {
      max-width: 100%;
    }
  }
</style>
@endsection
