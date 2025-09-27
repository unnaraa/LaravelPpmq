@extends('layouts.app')

@section('title', 'Create Profile Landing')

@section('main')
<div class="main-content">
  <section class="section">
    <div class="section-header">
      <h1>Create Profile Landing</h1>
    </div>

    <div class="section-body">
      <form method="POST" action="{{ route('admin.profile-landing.store') }}" enctype="multipart/form-data">
        @csrf

        <!-- Heading -->
        <div class="mb-3">
          <label for="heading" class="form-label">Heading</label>
          <input type="text" name="heading" id="heading" class="form-control" value="{{ old('heading') }}" required>
          @error('heading')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>

        <!-- Description -->
        <div class="mb-3">
          <label for="description" class="form-label">Description</label>
          <textarea name="description" id="description" class="form-control" rows="4" required>{{ old('description') }}</textarea>
          @error('description')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>

        <!-- Vision -->
        <div class="mb-3">
          <label for="vision" class="form-label">Vision</label>
          <textarea name="vision" id="vision" class="form-control" rows="3" required>{{ old('vision') }}</textarea>
          @error('vision')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>

        <!-- Mission -->
        <div class="mb-3">
          <label for="mission" class="form-label">Mission</label>
          <textarea name="mission" id="mission" class="form-control" rows="3" required>{{ old('mission') }}</textarea>
          @error('mission')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>

        <!-- Media Type -->
        <div class="mb-3">
          <label for="media_type" class="form-label">Media Type</label>
          <select name="media_type" id="media_type" class="form-control" required>
            <option value="image" {{ old('media_type') == 'image' ? 'selected' : '' }}>Image</option>
            <option value="video" {{ old('media_type') == 'video' ? 'selected' : '' }}>Video</option>
          </select>
          @error('media_type')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>

        <!-- Media Path -->
        <div class="mb-3">
          <label for="media_path" class="form-label">Media Path</label>
          <input type="file" name="media_path" id="media_path" class="form-control" required>
          @error('media_path')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>

        <button type="submit" class="btn btn-primary">Save</button>
      </form>
    </div>
  </section>
</div>
@endsection
