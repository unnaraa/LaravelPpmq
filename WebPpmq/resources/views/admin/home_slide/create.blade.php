@extends('layouts.app')

@section('title', 'Create Home Slide')

@section('main')
<div class="main-content">
  <section class="section">
    <div class="section-header">
      <h1>Create Home Slide</h1>
    </div>

    <div class="section-body">
      <form method="POST" action="{{ route('admin.home-slides.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
          <label for="home_id" class="form-label">Home</label>
          <select name="home_id" id="home_id" class="form-control" required>
            @foreach($homes as $id => $title)
                <option value="{{ $id }}" {{ old('home_id') == $id ? 'selected' : '' }}>{{ $title }}</option>
            @endforeach
          </select>
          @error('home_id')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
          <label for="image" class="form-label">Image</label>
          <input type="file" name="image" id="image" class="form-control" required>
          @error('image')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>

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

        <div class="row">
          <div class="col-md-4 mb-3">
            <label for="button_text" class="form-label">Button Text</label>
            <input type="text" name="button_text" id="button_text" class="form-control" value="{{ old('button_text') }}">
          </div>
          <div class="col-md-8 mb-3">
            <label for="button_url" class="form-label">Button URL</label>
            <input type="url" name="button_url" id="button_url" class="form-control" value="{{ old('button_url') }}">
          </div>
        </div>

        <div class="mb-3">
          <label for="order" class="form-label">Order</label>
          <input type="number" name="order" id="order" class="form-control" value="{{ old('order', 0) }}">
        </div>

        <button type="submit" class="btn btn-primary">Save</button>
      </form>
    </div>
  </section>
</div>
@endsection
