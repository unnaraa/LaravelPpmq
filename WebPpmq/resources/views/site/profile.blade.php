<h1 class="display-5">{{ $profile->heading }}</h1>
<p class="lead">{{ $profile->description }}</p>

<div class="my-3">
  @if($profile && $profile->media_type==='video' && $profile->media_path)
    <video controls class="w-100" style="border-radius:12px">
      <source src="{{ asset('storage/'.$profile->media_path) }}" type="video/mp4">
    </video>
  @elseif($profile && $profile->media_path)
    <img src="{{ asset('storage/'.$profile->media_path) }}" class="img-fluid rounded">
  @endif
</div>

<h3>Visi</h3>
<p>{{ $profile->vision }}</p>

<h3>Misi</h3>
<div>{!! nl2br(e($profile->mission)) !!}</div>
