@extends('layouts.app')
@section('title','Edit Artikel')

@push('style')
<style>
  .editor-box{
    border:1px solid #e6eee9;
    border-left:4px solid #2f7d5a;
    border-radius:12px;
    background:#fff;
    box-shadow:0 4px 20px rgba(34,49,42,.06);
    padding:12px;
  }
  .editor-box textarea{
    border:0; outline:0; width:100%;
    min-height:60vh; font-size:16px; line-height:1.6; resize:vertical;
  }
  @media (min-width: 1200px){
    .main-content .section .card.editor-wide{
      max-width: 1200px;
      margin-left:auto; margin-right:auto;
    }
  }
</style>
@endpush

@section('main')
<div class="main-content">
  <section class="section">
    <div class="section-header">
      <h1>Edit Artikel</h1>
    </div>

    @if($errors->any())
      <div class="alert alert-danger">
        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
      </div>
    @endif

    <div class="section-body">
      <div class="card editor-wide">
        <div class="card-body">
          <form method="POST" action="{{ route('admin.artikel.update', $article->id) }}" enctype="multipart/form-data">
            @csrf @method('PUT')

            <div class="form-group">
              <label>Judul</label>
              <input type="text" name="title" class="form-control"
                     value="{{ old('title', $article->title) }}" required>
            </div>

            <div class="form-group mb-0">
              <label>Konten</label>
              <div class="editor-box">
                <textarea name="body" id="body" required>{{ old('body', $article->body) }}</textarea>
              </div>
            </div>

            <div class="pt-3">
              <div class="form-row">
                <div class="form-group col-md-4">
                  <label>Status</label>
                  @php $st = old('status', $article->status); @endphp
                  <select name="status" class="form-control" required>
                    <option value="draft"     @selected($st==='draft')>Draft</option>
                    <option value="published" @selected($st==='published')>Published</option>
                  </select>
                </div>

                <div class="form-group col-md-4">
                  <label>Topik (label)</label>
                  <input type="text" name="topic_label" class="form-control"
                         value="{{ old('topic_label', $article->topic_label) }}" placeholder="Opsional">
                </div>

                <div class="form-group col-md-4">
                  <label>Penulis (opsional)</label>
                  @php $author = old('author_id', $article->user_id); @endphp
                  <select name="author_id" class="form-control">
                    <option value="">— Pakai akun admin yang login —</option>
                    @foreach($authors as $a)
                      <option value="{{ $a->id }}" @selected($author==$a->id)>
                        {{ $a->name }} ({{ $a->email }})
                      </option>
                    @endforeach
                  </select>
                </div>
              </div>

              <div class="form-group">
                <label>Thumbnail (opsional)</label><br>
                @if($article->thumbnail)
                  <img src="{{ asset('storage/'.$article->thumbnail) }}" alt="" class="rounded mb-2" style="max-height:120px">
                @endif
                <input type="file" name="thumbnail" accept="image/*" class="form-control-file">
              </div>

              <div class="mt-3">
                <button class="btn btn-success">Update</button>
                <a href="{{ route('admin.artikel.show', $article->id) }}" class="btn btn-secondary">Batal</a>
              </div>
            </div>

          </form>
        </div>
      </div>
    </div>
  </section>
</div>
@endsection
