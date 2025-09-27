@extends('layouts.app')
@section('title','Tambah User')

@push('style')
<style>
  .avatar-preview{height:56px;width:56px;border-radius:50%;object-fit:cover;}
</style>
@endpush

@section('main')
<div class="main-content"> 
  <section class="section">

    <div class="section-header">
      <h1 class="h4 mb-0">Tambah User</h1>
      <div class="section-header-button ml-auto">
        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Kembali</a>
      </div>
    </div>

    <div class="section-body">

      @if($errors->any())
        <div class="alert alert-danger">
          <ul class="mb-0">
            @foreach($errors->all() as $e)
              <li>{{ $e }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <div class="card">
        <form action="{{ route('admin.users.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="card-body">
            <div class="row">

              <div class="form-group col-md-6">
                <label>Nama</label>
                <input type="text" name="name"
                       class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name') }}" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
              </div>

              <div class="form-group col-md-6">
                <label>Email</label>
                <input type="email" name="email"
                       class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email') }}" required>
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
              </div>

              <div class="form-group col-md-4">
                <label>Username (opsional)</label>
                <input type="text" name="username"
                       class="form-control @error('username') is-invalid @enderror"
                       value="{{ old('username') }}">
                @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
              </div>

              <div class="form-group col-md-4">
                <label>Phone (opsional)</label>
                <input type="text" name="phone"
                       class="form-control @error('phone') is-invalid @enderror"
                       value="{{ old('phone') }}">
                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
              </div>

              <div class="form-group col-md-4">
                <label>Role</label>
                <select name="role"
                        class="form-control @error('role') is-invalid @enderror"
                        required>
                  <option value="">- pilih -</option>
                  <option value="admin" {{ old('role')==='admin' ? 'selected' : '' }}>Admin</option>
                  <option value="user"  {{ old('role')==='user'  ? 'selected' : '' }}>User</option>
                </select>
                @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
              </div>

          <div class="row">
            <div class="col-md-6">
                  <div class="form-group ">
                    <label>Website (opsional)</label>
                      <input type="text" name="website_url" class="form-control" placeholder="https://domain.com"
                        value="{{ old('website_url', $user->website_url ?? '') }}">
                  </div>
                </div>
              <div class="col-md-6 ">
              <div class="form-group ">
                <label>Instagram (opsional)</label>
                  <input type="text" name="instagram_url" class="form-control" placeholder="https://instagram.com/akun"
                   value="{{ old('instagram_url', $user->instagram_url ?? '') }}">
              </div>
            </div>
          </div>

          <div class="form-group col-md-4">
            <label>Tempat (mis: Solo, Jakarta)</label>
              <input type="text" name="location" class="form-control"
                  value="{{ old('location', $user->location ?? '') }}" placeholder="Contoh: Solo">
          </div>

              <div class="form-group col-md-6">
                <label>Password</label>
                <input type="password" name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       required>
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
              </div>
              <div class="form-group col-md-6">
                <label>Publisher Slug (opsional)</label>
                <input type="text" name="publisher_slug" class="form-control" value="{{ old('publisher_slug', $user->publisher_slug ?? '') }}">
                <small class="text-muted">Boleh dikosongkan. Kalau kosong, akan dibuat otomatis.</small>
                </div>

              <div class="form-group col-md-6">
                <label>Foto Profil (opsional)</label>
                <div class="custom-file">
                  <input type="file" name="profile_photo" id="profile_photo"
                         class="custom-file-input @error('profile_photo') is-invalid @enderror"
                         accept="image/*">
                  <label class="custom-file-label" for="profile_photo">Pilih file...</label>
                  @error('profile_photo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
              </div>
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
  // tampilkan nama file di custom-file
  $(document).on('change', '.custom-file-input', function(){
    var fileName = $(this).val().split('\\').pop();
    $(this).next('.custom-file-label').addClass("selected").html(fileName || 'Pilih file...');
  });
</script>
@endpush
