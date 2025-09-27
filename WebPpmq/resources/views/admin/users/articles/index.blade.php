@extends('layouts.app')
@section('title', 'Artikel Saya')

@section('main')
<div class="main-content">
  <section class="section">
    <div class="section-header">
      <h1>Artikel Saya</h1>
      <div class="section-header-button ml-auto">
        <a href="{{ route('user.articles.create.slug', ['slug' => $slug]) }}" class="btn btn-success">Tambah Artikel</a>
      </div>
    </div>

    <div class="section-body">
      @if(session('ok')) <div class="alert alert-success">{{ session('ok') }}</div> @endif

      <div class="card">
        <div class="card-body table-responsive p-0">
          <table class="table table-hover mb-0">
            <thead>
              <tr>
                <th>Thumbnail</th>
                <th>Judul</th>
                <th>Status</th>
                <th>Topik</th>
                <th class="text-center">Like</th>
                <th class="text-center">Share</th>
                <th>Updated</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
                @foreach($articles as $a)
                  <tr>
                    <td>
                      @if($a->thumbnail)
                        <img src="{{ asset('storage/' . $a->thumbnail) }}" alt="Thumbnail" width="50" height="50">
                      @else
                        <span>--</span>  
                      @endif
                    </td>
                    <td>{{ $a->title }}</td>
                    <td class="text-capitalize">{{ $a->status }}</td>
                    <td>{{ $a->topic_name }}</td>  
                    <td class="text-center">{{ $a->likes_count }}</td>
                    <td class="text-center">{{ $a->shares_count }}</td>
                    <td>{{ $a->updated_at?->format('d M Y H:i') }}</td>
                    <td>
                      <div class="btn-group">
                        <a href="{{ route('user.articles.edit.slug', ['slug' => $slug, 'id' => $a->id]) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('user.articles.delete.slug', ['slug' => $slug, 'id' => $a->id]) }}" method="POST" style="display:inline;">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                      </div>
                    </td>
                  </tr>
                @endforeach
            </tbody>
          </table>
        </div>
        @if($articles->hasPages())
          <div class="card-footer">
            {{ $articles->links() }}
          </div>
        @endif
      </div>
    </div>
  </section>
</div>
@endsection
