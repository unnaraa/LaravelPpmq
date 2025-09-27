<nav class="main-header navbar navbar-expand navbar-primary navbar-dark" style="background:#3f9f66;">
  <!-- Left -->
  <ul class="navbar-nav">
    <li class="nav-item">
      <a class="nav-link d-inline" href="#" data-toggle="sidebar" role="button" aria-label="Toggle sidebar">
        <i class="fas fa-bars"></i>
      </a>
    </li>
  </ul>

  <!-- Right -->
  <ul class="navbar-nav ml-auto">
    <li class="nav-item dropdown">
      <a class="nav-link" data-toggle="dropdown" href="#"><i class="far fa-bell"></i></a>
      <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
        <span class="dropdown-item dropdown-header">Notifikasi</span>
      </div>
    </li>
    <li class="nav-item dropdown">
      <a class="nav-link" data-toggle="dropdown" href="#">
        <i class="far fa-user"></i> Hi, {{ auth()->user()->name ?? 'User' }}
      </a>
      <div class="dropdown-menu dropdown-menu-right">
        <a href="{{ route('profile.show') }}" class="dropdown-item">Profil</a>
        <div class="dropdown-divider"></div>
        <form action="{{ route('logout') }}" method="POST">@csrf
          <button class="dropdown-item text-danger">Logout</button>
        </form>
      </div>
    </li>
  </ul>
</nav>
