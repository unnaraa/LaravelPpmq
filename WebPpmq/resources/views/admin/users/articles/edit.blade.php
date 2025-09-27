@extends('layouts.app')

@section('title', 'Edit Artikel')

@section('main')
<div class="main-content">
  <section class="section">
    <div class="section-header">
      <h1>Edit Artikel</h1>
    </div>

    <div class="section-body">
      @if(session('ok')) <div class="alert alert-success">{{ session('ok') }}</div> @endif

      <div class="card">
        <div class="card-body">
          <form action="{{ route('user.articles.update.slug', ['slug' => $article->publisher_slug, 'id' => $article->id]) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="form-group">
              <label for="title">Judul Artikel</label>
              <input type="text" name="title" class="form-control" value="{{ old('title', $article->title) }}">
            </div>

            <div class="form-group">
              <label for="topic_name">Topik Artikel</label>
              <select name="topic_name" class="form-control">
                @foreach($topics as $topic)
                  <option value="{{ $topic->name }}" {{ $article->topic_name == $topic->name ? 'selected' : '' }}>
                    {{ $topic->name }}
                  </option>
                @endforeach
              </select>
            </div>

            <div class="form-group">
  <label>Konten</label>
  <textarea name="body" id="body" class="form-control w-100" rows="8" required
            style="min-height:60vh; font-size:16px; line-height:1.6; resize:vertical;">{{ old('body') }}</textarea>
</div>


            <div class="form-group">
              <label for="status">Status Artikel</label>
              <select name="status" class="form-control">
                <option value="draft" {{ $article->status == 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="published" {{ $article->status == 'published' ? 'selected' : '' }}>Published</option>
              </select>
            </div>

            <div class="form-group">
              <label for="thumbnail">Thumbnail</label>
              <input type="file" name="thumbnail" class="form-control">
              @if ($article->thumbnail)
                <img src="{{ asset('storage/' . $article->thumbnail) }}" alt="Thumbnail" width="100">
              @endif
            </div>

            <button type="submit" class="btn btn-primary">Update Artikel</button>
          </form>
        </div>
      </div>
    </div>
  </section>
</div>
@endsection
