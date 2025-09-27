@extends('layouts.app')

@section('title', 'Create Home Landing')

@section('main')
<div class="main-content">
  <section class="section">
    <div class="section-header">
      <h1>Create Home Landing</h1>
    </div>

    <div class="section-body">
      <form method="POST" action="{{ route('admin.home-landing.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
          <label for="title" class="form-label">Title</label>
          <input type="text" name="title" id="title" class="form-control" value="{{ old('title') }}" required>
          @error('title')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
          <label for="description" class="form-label">Description</label>
          <textarea name="description" id="description" class="form-control" rows="4" required>{{ old('description') }}</textarea>
          @error('description')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
          <label for="logo" class="form-label">Logo</label>
          <input type="file" name="logo" id="logo" class="form-control" required>
          @error('logo')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>

        <button type="submit" class="btn btn-primary">Save</button>
      </form>
    </div>
  </section>
</div>
@endsection
