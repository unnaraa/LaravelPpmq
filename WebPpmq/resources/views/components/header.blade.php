{{-- === TOPBAR PPMQ ELEGANT (LIGHT) === --}}

@push('style')
<style>
  /* PALET GLOBAL */
  :root{
    --ink:#22312a; --muted:#6c7a73;
    --brand:#2f7d5a; --brand-600:#3d8e69;
    --surface:#ffffff; --surface-2:#f7fbf9; --line:#e6eee9;
  }

  /* ===== SIDEBAR (ppmq-elegant) ===== */
  .ppmq-elegant{ background:#fff; color:var(--ink); border-right:1px solid var(--line); }
  .ppmq-elegant .sidebar-brand{ padding:18px 20px; font:600 20px/1.1 'Poppins',system-ui; text-align:center; border-bottom:1px solid var(--line); letter-spacing:.3px; }
  .ppmq-elegant .sidebar-brand a{ color:var(--brand); text-decoration:none; }
  .ppmq-elegant .menu-header{ color:var(--muted); padding:12px 18px; font:700 12px/1 'Poppins',system-ui; text-transform:uppercase; opacity:.9; }
  .ppmq-elegant .sidebar-menu{ list-style:none; margin:0; padding:8px 10px; }
  .ppmq-elegant .sidebar-menu > li > a,
  .ppmq-elegant .dropdown-menu li a{
    display:flex; align-items:center; gap:10px; padding:10px 12px;
    border-radius:12px; color:var(--ink); text-decoration:none;
    transition:background .2s, color .2s, box-shadow .2s;
  }
  .ppmq-elegant .sidebar-menu > li > a:hover,
  .ppmq-elegant .dropdown-menu li a:hover{ background:var(--surface-2); }
  .ppmq-elegant i{ color:var(--brand); width:18px; text-align:center; }
  .ppmq-elegant a.active{ background:var(--surface); color:var(--brand); box-shadow: inset 3px 0 0 var(--brand); }
  .ppmq-elegant .dropdown{ margin-bottom:4px; }
  .ppmq-elegant .dropdown-menu{ list-style:none; margin:6px 0 8px 34px; padding:0; border-left:2px solid var(--line); }

  /* ===== NAVBAR OVERRIDE (Stisla) ===== */
  .navbar-bg.ppmq-navbar-bg{
    background: var(--surface) !important;
    box-shadow: 0 2px 0 var(--line) !important;
  }
  .main-navbar.ppmq-navbar{
    background: var(--surface) !important;
    border-bottom: 1px solid var(--line) !important;
  }
  .main-navbar.ppmq-navbar .nav-link{ color: var(--brand) !important; }
  .main-navbar.ppmq-navbar .nav-link:hover{ color: var(--brand-600) !important; }

  /* Dropdown putih */
  .ppmq-dd{
    background:#fff !important;
    border:1px solid var(--line) !important;
    box-shadow:0 12px 32px rgba(34,49,42,.12) !important;
  }
  .ppmq-dd .dropdown-header{
    background:var(--surface-2) !important;
    border-bottom:1px solid var(--line) !important;
    color:var(--ink) !important; font-weight:600;
  }

  /* Search */
  .ppmq-search .form-control{
    border:1px solid var(--line) !important; background:#fff !important;
    border-radius:12px 0 0 12px !important; padding-left:14px !important;
  }
  .ppmq-search .form-control:focus{
    border-color:var(--brand) !important;
    box-shadow:0 0 0 .15rem rgba(47,125,90,.18) !important;
  }
  .ppmq-search .btn{
    background:var(--brand) !important; color:#fff !important;
    border-radius:0 12px 12px 0 !important; padding:8px 12px !important;
  }
  .ppmq-search .btn:hover{ background:var(--brand-600) !important; }
</style>
@endpush

<div class="navbar-bg ppmq-navbar-bg"></div>
<nav class="navbar navbar-expand-lg main-navbar ppmq-navbar">
  <form class="form-inline mr-auto ppmq-search">
    <ul class="navbar-nav mr-3">
      <li>
        <a href="#" data-toggle="sidebar" class="nav-link nav-link-lg text-brand">
          <i class="fas fa-bars"></i>
        </a>
      </li>
      <li class="d-sm-none">
        <a href="#" data-toggle="search" class="nav-link nav-link-lg text-brand">
          <i class="fas fa-search"></i>
        </a>
      </li>
    </ul>

    <div class="search-element">
      <input class="form-control ppmq-input" type="search" placeholder="Search" aria-label="Search" data-width="280">
      <button class="btn ppmq-btn" type="submit"><i class="fas fa-search"></i></button>
      <div class="search-backdrop"></div>
      <div class="search-result">
        <div class="search-header">Histories</div>
        {{-- isi hasil pencarian --}}
      </div>
    </div>
  </form>

  <ul class="navbar-nav navbar-right">
    {{-- Messages --}}
    <li class="dropdown dropdown-list-toggle">
      <a href="#" data-toggle="dropdown" class="nav-link nav-link-lg message-toggle beep text-brand">
        <i class="far fa-envelope"></i>
      </a>
      <div class="dropdown-menu dropdown-list dropdown-menu-right ppmq-dd">
        <div class="dropdown-header">Messages
          <div class="float-right"><a href="#" class="link-muted">Mark All As Read</a></div>
        </div>
        <div class="dropdown-list-content dropdown-list-message">
          {{-- items --}}
        </div>
        <div class="dropdown-footer text-center">
          <a href="#" class="link-brand">View All <i class="fas fa-chevron-right"></i></a>
        </div>
      </div>
    </li>

    {{-- Notifications --}}
    <li class="dropdown dropdown-list-toggle">
      <a href="#" data-toggle="dropdown" class="nav-link notification-toggle nav-link-lg beep text-brand">
        <i class="far fa-bell"></i>
      </a>
      <div class="dropdown-menu dropdown-list dropdown-menu-right ppmq-dd">
        <div class="dropdown-header">Notifications
          <div class="float-right"><a href="#" class="link-muted">Mark All As Read</a></div>
        </div>
        <div class="dropdown-list-content dropdown-list-icons">
          {{-- items --}}
        </div>
        <div class="dropdown-footer text-center">
          <a href="#" class="link-brand">View All <i class="fas fa-chevron-right"></i></a>
        </div>
      </div>
    </li>

    {{-- Profile --}}
    <li class="dropdown">
      <a href="#" data-toggle="dropdown" class="nav-link dropdown-toggle nav-link-lg nav-link-user text-brand">
        <img alt="image" src="{{ asset('img/avatar/avatar-1.png') }}" class="rounded-circle mr-1">
        <div class="d-sm-none d-lg-inline-block">Hi, Admin</div>
      </a>
      <div class="dropdown-menu dropdown-menu-right ppmq-dd">
        <div class="dropdown-title">Logged in 5 min ago</div>
        <a href="#" class="dropdown-item has-icon"><i class="far fa-user"></i> Profile</a>
        <a href="#" class="dropdown-item has-icon"><i class="fas fa-bolt"></i> Activities</a>
        <a href="#" class="dropdown-item has-icon"><i class="fas fa-cog"></i> Settings</a>
        <div class="dropdown-divider"></div>

        {{-- Logout pakai POST --}}
        <a href="#" class="dropdown-item text-danger"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
          <i class="fas fa-sign-out-alt"></i> Logout
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
      </div>
    </li>
  </ul>
</nav>
