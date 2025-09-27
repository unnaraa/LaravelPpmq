@csrf
<div class="mb-3">
  <label for="title" class="form-label">Title</label>
  <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $item->title ?? '') }}" required>
  @error('title')<div class="text-danger small">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
  <label for="description" class="form-label">Description</label>
  <textarea name="description" id="description" class="form-control" rows="4" required>{{ old('description', $item->description ?? '') }}</textarea>
  @error('description')<div class="text-danger small">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
  <label for="logo" class="form-label">Logo</label>
  <input type="file" name="logo" id="logo" class="form-control">
  @error('logo')<div class="text-danger small">{{ $message }}</div>@enderror
  @if(!empty($item->logo_path))
    <div class="mt-2">
      <img src="{{ asset('storage/'.$item->logo_path) }}" style="height:48px;">
    </div>
  @endif
</div>
