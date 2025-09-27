@extends('layouts.app')
@section('title', 'Tambah Galeri')

@section('main')
<div class="main-content">
  <section class="section">
    <div class="section-header">
      <h1>Tambah Galeri</h1>
      <div class="section-header-breadcrumb">
        <a href="{{ route('admin.gallery.index') }}" class="btn btn-light">Kembali</a>
      </div>
    </div>

    <div class="section-body">
      @if ($errors->any())
        <div class="alert alert-danger">
          <ul class="mb-0">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <div class="card">
        <div class="card-body">
          <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
              <label class="form-label">Judul</label>
              <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Deskripsi</label>
              <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
            </div>

            <div class="row g-3">
              <div class="col-md-4">
                <label class="form-label">Tipe</label>
                <select id="type" name="type" class="form-control" required>
                  <option value="foto"  {{ old('type')==='foto' ? 'selected':'' }}>Foto</option>
                  <option value="video" {{ old('type')==='video' ? 'selected':'' }}>Video</option>
                </select>
              </div>
              <div class="col-md-8">
                <label class="form-label">File (<span id="fileHint">jpg/png</span>)</label>
                <input id="file" type="file" name="file" class="form-control" required>
                <small class="text-muted d-block mt-1">Format foto: jpg/png/webp. Format video: mp4/mov/avi. Maksimum 50MB. Disarankan 720p untuk video.</small>
              </div>
            </div>

            <div id="thumbWrap" class="mt-3" style="display:none;">
              <label class="form-label">Thumbnail (opsional untuk video)</label>
              <input type="file" name="thumbnail" class="form-control" accept="image/*">
              <small class="text-muted d-block mt-1">Jika diisi, thumbnail ini dipakai untuk pratinjau video.</small>
            </div>

            <div class="mt-4 d-flex gap-2">
              <button id="submitBtn" type="submit" class="btn btn-primary">Simpan</button>
              <a href="{{ route('admin.gallery.index') }}" class="btn btn-light">Batal</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>
</div>


<script>
  (function () {
    const typeSel   = document.getElementById('type');
    const fileInput = document.getElementById('file');
    const fileHint  = document.getElementById('fileHint');
    const thumbWrap = document.getElementById('thumbWrap');

    function applyAccept() {
      const isVideo = typeSel.value === 'video';
      fileInput.setAttribute('accept', isVideo ? 'video/*' : 'image/*');
      fileHint.textContent = isVideo ? 'mp4/mov/avi' : 'jpg/png/webp';
      thumbWrap.style.display = isVideo ? '' : 'none';
    }
    applyAccept();
    typeSel.addEventListener('change', applyAccept);

    // Batas ukuran 50MB
    const MAX = 50 * 1024 * 1024;
    fileInput.addEventListener('change', () => {
      const f = fileInput.files[0];
      if (f && f.size > MAX) {
        alert('Ukuran file melebihi 50MB. Tolong kompres terlebih dahulu (video disarankan 720p).');
        fileInput.value = '';
      }
    });

    const form = document.querySelector('form');
    const btn  = document.getElementById('submitBtn');
    form.addEventListener('submit', () => {
      btn.disabled = true;
      btn.innerText = 'Mengunggah…';
    });
  })();
</script>
@endsection
