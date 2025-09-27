@php $slug = auth()->user()->publisher_slug ?? null; @endphp

<li class="menu-header">KONTEN SAYA</li>

<li class="dropdown {{ request()->routeIs('user.articles.*') ? 'active' : '' }}">
  <a href="#" class="nav-link has-dropdown">
    <i class="fa-solid fa-newspaper"></i><span>Artikel</span>
  </a>
  <ul class="dropdown-menu">
    <li>
      <a class="nav-link {{ request()->routeIs('user.articles.index.*') ? 'active' : '' }}"
         href="{{ $slug ? route('user.articles.index.slug', ['slug'=>$slug]) : route('user.articles.index.shortcut') }}">
        <i class="fa-solid fa-list"></i><span>Artikel Saya</span>
      </a>
    </li>
    <li>
      <a class="nav-link {{ request()->routeIs('user.articles.create.*') ? 'active' : '' }}"
         href="{{ $slug ? route('user.articles.create.slug', ['slug'=>$slug]) : route('user.articles.create.shortcut') }}">
        <i class="fa-solid fa-square-plus"></i><span>Tambah Artikel</span>
      </a>
    </li>
  </ul>
</li>
