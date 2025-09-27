@extends('layouts.app')
@section('title','Data User')

@push('style')
<style>
  .table td, .table th { vertical-align: middle; }
  .avatar { height:36px;width:36px;border-radius:50%;object-fit:cover; }
  .table-nowrap td, .table-nowrap th { white-space: nowrap; }
  code.slug { padding:.15rem .35rem; background:#f1f3f5; border-radius:6px; }
  .btn-xxs{ padding:.125rem .35rem; font-size:.75rem; line-height:1; }
</style>
@endpush

@section('main')
<div class="main-content">
  <section class="section">
    <div class="section-header">
      <h1 class="h4">Data User</h1>
      <div class="section-header-button ml-auto">
        <a href="{{ route('admin.users.create') }}" class="btn btn-success">Tambah User</a>
      </div>
    </div>

    <div class="section-body">
      @if(session('ok'))
        <div class="alert alert-success">{{ session('ok') }}</div>
      @endif
      @if($errors->any())
        <div class="alert alert-danger mb-3">
          <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
      @endif

      <div class="card">
        <div class="card-body table-responsive p-0">
          <table class="table table-hover table-striped table-nowrap mb-0 align-middle">
            <thead class="table-light">
              <tr>
                <th style="width:60px;">No</th>
                <th>Foto</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Username</th>
                <th>Tempat</th>
                <th>Links</th>
                <th>Phone</th>
                <th>Slug</th>        
                <th>Role</th>
                <th>Joined</th>
                <th style="width:220px;">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($users as $i => $u)
              <tr>
                <td>{{ $users->firstItem() + $i }}</td>
                <td>
                  @if($u->profile_photo)
                    <img src="{{ asset('storage/'.$u->profile_photo) }}" class="avatar" alt="">
                  @else
                    <div class="bg-secondary avatar"></div>
                  @endif
                </td>
                <td>{{ $u->name }}</td>
                <td>{{ $u->email }}</td>
                <td>{{ $u->username ?? '-' }}</td>
                <td>{{ $u->location ?? '-' }}
                  @if(!empty($m->location))
                    <div class="mt-2">
                      <span class="badge badge-success" style="background:#e7f6ea;color:#1f5131;border-radius:999px;padding:.35rem .6rem;">
                    📍 {{ $m->location }}
                      </span>
                    </div>
                  @endif
                </td>
                <td class="text-nowrap">
                  @if($u->website_url)
                    <a href="{{ $u->website_url }}" target="_blank" rel="noopener" class="btn btn-xxs btn-outline-secondary">🌐</a>
                  @endif
                  @if($u->instagram_url)
                    <a href="{{ $u->instagram_url }}" target="_blank" rel="noopener" class="btn btn-xxs btn-outline-secondary">
                      <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="bi bi-instagram" viewBox="0 0 16 16">
                        <path d="M8 0C5.828 0 5.555.01 4.703.048c-.851.04-1.432.176-1.943.376a3.92 3.92 0 0 0-1.418.923 3.92 3.92 0 0 0-.923 1.418c-.2.511-.336 1.092-.376 1.943C.01 5.555 0 5.828 0 8s.01 2.445.048 3.297c.04.851.176 1.432.376 1.943.2.511.49.957.923 1.418.461.433.907.723 1.418.923.511.2 1.092.336 1.943.376C5.555 15.99 5.828 16 8 16s2.445-.01 3.297-.048c.851-.04 1.432-.176 1.943-.376a3.92 3.92 0 0 0 1.418-.923 3.92 3.92 0 0 0 .923-1.418c.2-.511.336-1.092.376-1.943.038-.852.048-1.125.048-3.297s-.01-2.445-.048-3.297c-.04-.851-.176-1.432-.376-1.943a3.92 3.92 0 0 0-.923-1.418 3.92 3.92 0 0 0-1.418-.923c-.511-.2-1.092-.336-1.943-.376C10.445.01 10.172 0 8 0zM8 3.889a4.111 4.111 0 1 1 0 8.222 4.111 4.111 0 0 1 0-8.222zm0 6.778a2.667 2.667 0 1 0 0-5.334 2.667 2.667 0 0 0 0 5.334zm5.406-7.778a.96.96 0 1 1-1.92 0 .96.96 0 0 1 1.92 0z"/>
                      </svg>
                    </a>
                  @endif
                </td>
                <td>{{ $u->phone ?? '-' }}</td>
                <td>
                  @if($u->publisher_slug)
                    <code class="slug">{{ $u->publisher_slug }}</code>
                    <div class="mt-1">
                      {{-- <a href="{{ route('user.dashboard.slug', $u->publisher_slug) }}"
                         class="btn btn-xxs btn-outline-secondary" target="_blank">Dashboard</a> --}}
                      {{-- <a href="{{ route('user.articles.index.slug', $u->publisher_slug) }}"
                         class="btn btn-xxs btn-outline-info" target="_blank">Artikel</a> --}}
                    </div>
                  @else
                    <span class="badge badge-warning">Belum ada</span>
                  @endif
                </td>

                <td class="text-capitalize">{{ $u->role }}</td>
                <td>{{ $u->created_at?->format('d M Y') }}</td>
                <td>
                  <a href="{{ route('admin.users.edit', $u->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                  <form action="{{ route('admin.users.destroy', $u->id) }}"
                        method="POST" class="d-inline"
                        onsubmit="return confirm('Hapus user ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                  </form>
                </td>
              </tr>
              @empty
                <tr><td colspan="11" class="text-center text-muted">Belum ada data.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
        @if($users->hasPages())
        <div class="card-footer d-flex justify-content-center">
          {{ $users->links() }}
        </div>
        @endif
      </div>
    </div>
  </section>
</div>
@endsection
