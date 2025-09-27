
@auth
<div class="main-sidebar">
  <aside id="sidebar-wrapper" class="ppmq-elegant">
    <div class="sidebar-brand">
      <a href="{{ url('/') }}">PPMQ</a>
    </div>

    <ul class="sidebar-menu">
      @php
        $raw     = strtolower((string)(auth()->user()->role ?? ''));
        $isAdmin = ($raw === 'admin' || $raw === '1');
        $isUser  = ($raw === 'user'  || $raw === '2');
      @endphp

      @if ($isAdmin)
        @include('menu.admin')   
      @elseif ($isUser)
        @include('menu.user')    
      @else
        <li class="menu-header text-muted">Tidak ada menu untuk role ini</li>
      @endif
    </ul>
  </aside>
</div>
@endauth
