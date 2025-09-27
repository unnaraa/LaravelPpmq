@extends('layouts.app')
@section('title', 'Tambah Artikel')

@section('main')
<div class="main-content">
  <section class="section">
    <div class="section-header">
      <h1>Tambah Artikel</h1>
      <div class="section-header-button ml-auto">
        <a href="{{ route('user.articles.index.slug', ['slug' => $slug]) }}" class="btn btn-secondary">Kembali</a>
      </div>
    </div>

    <div class="section-body">
      @if($errors->any())
        <div class="alert alert-danger">
          <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
      @endif

      <div class="card">
        <form action="{{ route('user.articles.store', ['slug' => $slug]) }}" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="card-body">
            <div class="form-group">
              <label>Judul</label>
              <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
            </div>

            <div class="form-group">
              <label>Excerpt (opsional)</label>
              <textarea name="excerpt" class="form-control" rows="2">{{ old('excerpt') }}</textarea>
            </div>

            <div class="form-group">
  <label>Konten</label>
  <textarea name="body" id="body" class="form-control w-100" rows="8" required
            style="min-height:60vh; font-size:16px; line-height:1.6; resize:vertical;">{{ old('body') }}</textarea>
</div>


            <div class="form-row">
              <div class="form-group col-md-6">
                <label>Status</label>
                <select name="status" class="form-control" required>
                  <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                  <option value="published" {{ old('status') === 'published' ? 'selected' : '' }}>Published</option>
                </select>
              </div>
              <div class="form-group col-md-6">
                <label>Thumbnail (opsional)</label>
                <div class="custom-file">
                  <input type="file" name="thumbnail" id="thumb" class="custom-file-input" accept="image/*">
                  <label class="custom-file-label" for="thumb">Pilih file...</label>
                </div>
              </div>
            </div>

            <div class="form-group">
              <label>Topik</label>
                  <input type="text" name="topic_name" class="form-control" value="{{ old('topic_name') }}" required>
            </div>
          </div>

          <div class="card-footer text-right">
            <button class="btn btn-primary">Simpan</button>
          </div>
        </form>
      </div>
    </div>
  </section>
</div>
@endsection

@push('scripts')
<script>
  // tampilkan nama file di label
  $(document).on('change', '#thumb', function(){
    var n = this.value.split('\\').pop();
    $(this).next('.custom-file-label').addClass('selected').text(n || 'Pilih file...');
  });
</script>
@endpush
