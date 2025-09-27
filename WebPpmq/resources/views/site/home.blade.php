{{-- Layout publik kamu sendiri --}}
@if($home?->logo_path)
  <img src="{{ asset('storage/'.$home->logo_path) }}" alt="Logo" style="height:56px">
@endif

<div id="hero-slider">
  @forelse($home?->slides ?? [] as $s)
    <section style="background:url('{{ asset('storage/'.$s->image_path) }}') center/cover no-repeat; min-height:60vh; border-radius:16px; margin-bottom:16px; padding:32px; color:#fff;">
      <h1 class="display-5">{{ $s->title }}</h1>
      <p class="lead">{{ $s->description }}</p>
      @if($s->button_url && $s->button_text)
        <a href="{{ $s->button_url }}" class="btn btn-light btn-lg">{{ $s->button_text }}</a>
      @endif
    </section>
  @empty
    <p class="text-muted">Belum ada slide.</p>
  @endforelse
</div>
