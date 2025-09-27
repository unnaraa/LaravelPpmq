<aside class="main-sidebar sidebar-style-2 ppmq-elegant">
  <style>
    :root {
      --ink: #22312a;
      --muted: #6c7a73;
      --brand: #2f7d5a;
      --brand-600: #3d8e69;
      --surface: #f7fbf9;
      --surface-2: #eef6f1;
      --line: #e6eee9;
    }

    .ppmq-elegant {
      background: #fff;
      color: var(--ink);
      border-right: 1px solid var(--line);
      min-height: 100%;
    }

    .ppmq-elegant .sidebar-brand {
      padding: 18px 20px;
      font: 600 20px/1.1 'Poppins', system-ui;
      text-align: center;
      border-bottom: 1px solid var(--line);
      letter-spacing: .3px;
    }

    .ppmq-elegant .sidebar-brand a {
      color: var(--brand);
      text-decoration: none;
    }

    .ppmq-elegant .menu-header {
      color: var(--muted);
      padding: 12px 18px;
      font: 700 12px/1 'Poppins', system-ui;
      text-transform: uppercase;
      opacity: .9;
    }

    .ppmq-elegant .sidebar-menu {
      list-style: none;
      margin: 0;
      padding: 8px 10px;
    }

    .ppmq-elegant .sidebar-menu > li > a,
    .ppmq-elegant .dropdown-menu li a {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 10px 12px;
      border-radius: 12px;
      color: var(--ink);
      text-decoration: none;
      transition: background .2s ease, color .2s ease, box-shadow .2s ease;
    }

    .ppmq-elegant .sidebar-menu > li > a:hover,
    .ppmq-elegant .dropdown-menu li a:hover {
      background: var(--surface-2);
    }

    .ppmq-elegant i {
      color: var(--brand);
      width: 18px;
      text-align: center;
    }

    .ppmq-elegant a.active,
    .ppmq-elegant .dropdown.active > a {
      background: var(--surface);
      color: var(--brand);
      box-shadow: inset 3px 0 0 var(--brand);
    }

    .ppmq-elegant .dropdown {
      margin-bottom: 4px;
    }

    .ppmq-elegant .dropdown-menu {
      list-style: none;
      margin: 6px 0 8px 34px;
      padding: 0;
      border-left: 2px solid var(--line);
    }

    /* === Hilangkan highlight biru bawaan sidebar-style-2 === */
    .ppmq-elegant.sidebar-style-2 .sidebar-menu li > a::before,
    .ppmq-elegant.sidebar-style-2 .sidebar-menu li.active > a::before,
    .ppmq-elegant.sidebar-style-2 .dropdown-menu li > a::before,
    .ppmq-elegant.sidebar-style-2 .dropdown-menu li.active > a::before,
    .ppmq-elegant.sidebar-style-2 .sidebar-menu li > a::after,
    .ppmq-elegant.sidebar-style-2 .dropdown-menu li > a::after {
      content: none !important;
      display: none !important;
      background: transparent !important;
      box-shadow: none !important;
    }

    /* ====== FIX SIDEBAR MINI (hilangin biru/ungu & kotak tidak rapi) ====== */
    /* 1) Matikan pseudo-element biru saat mini */
    body.sidebar-mini .main-sidebar.sidebar-style-2 .sidebar-menu li > a::before,
    body.sidebar-mini .main-sidebar.sidebar-style-2 .sidebar-menu li.active > a::before,
    body.sidebar-mini .main-sidebar.sidebar-style-2 .dropdown-menu li > a::before,
    body.sidebar-mini .main-sidebar.sidebar-style-2 .dropdown-menu li.active > a::before,
    body.sidebar-mini .main-sidebar.sidebar-style-2 .sidebar-menu li > a::after,
    body.sidebar-mini .main-sidebar.sidebar-style-2 .dropdown-menu li > a::after {
      content: none !important;
      display: none !important;
      background: transparent !important;
      box-shadow: none !important;
    }

    /* 2) Ganti warna aktif saat mini (pakai tema kamu) */
    body.sidebar-mini .main-sidebar.sidebar-style-2 .sidebar-menu > li.active > a,
    body.sidebar-mini .main-sidebar.sidebar-style-2 .dropdown.active > a {
      background: var(--surface) !important;
      color: var(--brand) !important;
      box-shadow: inset 3px 0 0 var(--brand) !important;
    }

    /* 3) Hilangkan box-shadow/warna ungu default Stisla */
    body.sidebar-mini .main-sidebar .sidebar-menu > li.active > a {
      background: var(--surface) !important;
      box-shadow: none !important;
    }

    /* 4) Rapikan icon-only layout saat mini */
    body.sidebar-mini .main-sidebar .sidebar-menu > li > a,
    body.sidebar-mini .main-sidebar .dropdown-menu li a {
      border-radius: 12px !important;
      padding: 10px !important;
      justify-content: center !important;
    }

    body.sidebar-mini .main-sidebar .sidebar-menu i {
      margin: 0 auto !important;
      width: 20px !important;
    }

    body.sidebar-mini .main-sidebar .sidebar-menu span {
      display: none !important; /* sembunyikan teks label saat mini */
    }

    /* 5) Tanda dropdown (chevron) & highlight hover bawaan */
    body.sidebar-mini .main-sidebar .nav-link.has-dropdown::after {
      display: none !important;
    }

    body.sidebar-mini .main-sidebar .sidebar-menu > li > a:hover,
    body.sidebar-mini .main-sidebar .dropdown-menu li a:hover {
      background: var(--surface-2) !important;
      color: var(--brand) !important;
    }

    /* 6) Pastikan tidak ada background/rounded biru pada ikon */
    body.sidebar-mini .main-sidebar .sidebar-menu i {
      background: transparent !important;
      box-shadow: none !important;
      border-radius: 0 !important;
    }
  </style>

  <div class="sidebar-brand">
    <a href="{{ route('admin.dashboard') }}">PPMQ</a>
  </div>

  {{-- Dashboard --}}
  <ul class="sidebar-menu">
    <li class="menu-header">Dashboard</li>
    <li>
      <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i class="fa-solid fa-gauge-high"></i><span>Dashboard Admin</span>
      </a>
    </li>
  </ul>

  {{-- Pengelolaan --}}
  <ul class="sidebar-menu">
    <li class="menu-header">Pengelolaan</li>
    <li class="nav-item">
      <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.index') ? 'active' : '' }}">
        <i class="fa-solid fa-users"></i><span>Data User</span>
      </a>
    </li>
    <li class="nav-item">
      <a href="{{ route('admin.users.create') }}" class="nav-link {{ request()->routeIs('admin.users.create') ? 'active' : '' }}">
        <i class="fa-solid fa-user-plus"></i><span>Tambah User</span>
      </a>
    </li>
  </ul>

  {{-- Data Konten --}}
  <ul class="sidebar-menu">
    <li class="menu-header">Data</li>
    @php
      $isDataActive =
        request()->routeIs('admin.pengurus.*') ||
        request()->routeIs('admin.artikel.*')  ||
        request()->routeIs('admin.gallery.*')  ||
        request()->routeIs('admin.home.*')     ||
        request()->routeIs('admin.profile.*')  ||
        request()->routeIs('admin.home-slides.*') ||
        request()->routeIs('admin.profile-landing.*') ||
        request()->routeIs('admin.home-landing.*');
    @endphp

    <li class="dropdown {{ $isDataActive ? 'active' : '' }}">
      <a href="#" class="nav-link has-dropdown" data-toggle="dropdown">
        <i class="fa-solid fa-layer-group"></i><span>Data Konten</span>
      </a>

      <ul class="dropdown-menu">
        <li>
          <a class="nav-link {{ request()->routeIs('admin.pengurus.*') ? 'active' : '' }}"
             href="{{ route('admin.pengurus.index') }}">
            <i class="fa-solid fa-id-badge"></i><span>Pengurus/Jabatan</span>
          </a>
        </li>
        <li>
          <a class="nav-link {{ request()->routeIs('admin.artikel.*') ? 'active' : '' }}"
             href="{{ route('admin.artikel.index') }}">
            <i class="fa-solid fa-newspaper"></i><span>Artikel</span>
          </a>
        </li>
        <li>
          <a class="nav-link {{ request()->routeIs('admin.gallery.index') ? 'active' : '' }}"
             href="{{ route('admin.gallery.index') }}">
            <i class="fa-solid fa-images"></i><span>Gallery</span>
          </a>
        </li>
        <li>
          <a class="nav-link {{ request()->routeIs('admin.gallery.create') ? 'active' : '' }}"
             href="{{ route('admin.gallery.create') }}">
            <i class="fa-solid fa-plus"></i><span>Tambah Gallery</span>
          </a>
        </li>
       <li>
    <a class="nav-link {{ request()->routeIs('admin.home-landing.index') ? 'active' : '' }}"
       href="{{ route('admin.home-landing.index') }}">
        <i class="fa-solid fa-home"></i><span>Home Landing</span>
    </a>
</li>

<li>
    <a class="nav-link {{ request()->routeIs('admin.home-slides.index') ? 'active' : '' }}"
       href="{{ route('admin.home-slides.index') }}">
        <i class="fa-solid fa-images"></i><span>Slide Landing</span>
    </a>
</li>

<li>
    <a class="nav-link {{ request()->routeIs('admin.profile-landing.index') ? 'active' : '' }}"
       href="{{ route('admin.profile-landing.index') }}">
        <i class="fa-solid fa-id-card"></i><span>Profile Landing</span>
    </a>
</li>


      </ul>
    </li>
  </ul>
</aside>
