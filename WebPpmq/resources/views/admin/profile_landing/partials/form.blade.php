@csrf

<div class="mb-3">
  <label for="heading" class="form-label">Heading</label>
  <input type="text" name="heading" id="heading" class="form-control" value="{{ old('heading', $item->heading) }}" required>
  @error('heading')<div class="text-danger small">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
  <label for="description" class="form-label">Description</label>
  <textarea name="description" id="description" class="form-control" rows="4" required>{{ old('description', $item->description) }}</textarea>
  @error('description')<div class="text-danger small">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
  <label for="vision" class="form-label">Vision</label>
  <textarea name="vision" id="vision" class="form-control" rows="3" required>{{ old('vision', $item->vision) }}</textarea>
  @error('vision')<div class="text-danger small">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
  <label for="mission" class="form-label">Mission</label>
  <textarea name="mission" id="mission" class="form-control" rows="3" required>{{ old('mission', $item->mission) }}</textarea>
  @error('mission')<div class="text-danger small">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
  <label for="media_type" class="form-label">Media Type</label>
  <select name="media_type" id="media_type" class="form-control" required>
    <option value="image" {{ old('media_type', $item->media_type) == 'image' ? 'selected' : '' }}>Image</option>
    <option value="video" {{ old('media_type', $item->media_type) == 'video' ? 'selected' : '' }}>Video</option>
  </select>
  @error('media_type')<div class="text-danger small">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
  <label for="media_path" class="form-label">Media Path</label>
  <input type="file" name="media_path" id="media_path" class="form-control">
  @error('media_path')<div class="text-danger small">{{ $message }}</div>@enderror
  @if($item->media_path)
    <div class="mt-2">
      <img src="{{ asset('storage/'.$item->media_path) }}" style="height:48px;">
    </div>
  @endif
</div>
