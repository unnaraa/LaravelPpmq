<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login – PPMQ</title>
  <style>
    :root{
      --g50:#f2fbf4;
      --g100:#e7f6ea;
      --g200:#ccead0;
      --g300:#a8d7b1;
      --g400:#7fbe8a;
      --g500:#4CAF50;   /* brand */
      --g600:#2E7D32;   /* brand dark */
      --ink900:#0f172a;
      --ink700:#334155;
      --ink500:#64748b;
      --border:#e5e7eb;
      --radius:16px;
      --shadow-lg:0 20px 50px rgba(2,6,23,.12);
      --focus:0 0 0 3px rgba(76,175,80,.28);
    }
    *{box-sizing:border-box}
    html,body{height:100%}
    body{
      margin:0;
      font-family: ui-sans-serif, system-ui, -apple-system,"Segoe UI", Roboto,"Helvetica Neue", Arial, "Noto Sans", sans-serif;
      color:var(--ink900);
      background:linear-gradient(180deg,#f7faf8, #f5fbf6 60%, #f7faf8);
    }

    /* ===== Layout ===== */
    .shell{
      min-height:100%;
      display:grid;
      grid-template-columns: 1.05fr 1fr;
    }

    /* ===== Left brand panel ===== */
    .brand{
      position:relative;
      padding:48px 48px 56px;
      color:#fff;
      background:
        radial-gradient(1100px 600px at -10% -10%, rgba(255,255,255,.06), transparent 60%),
        linear-gradient(135deg, var(--g600), #257041 55%, #1d5a35);
      display:flex; flex-direction:column; justify-content:space-between;
      overflow:hidden;
    }
    /* Pola islami tipis */
    .brand::after{
      content:"";
      position:absolute; inset:0;
      opacity:.14; pointer-events:none;
      background-image:
        radial-gradient(circle at 12px 12px, rgba(255,255,255,.22) 2px, transparent 2.2px),
        radial-gradient(circle at 0 0, rgba(255,255,255,.16) 1.1px, transparent 1.3px);
      background-size: 24px 24px, 16px 16px;
      mix-blend-mode: overlay;
    }

    .brand-top{position:relative; z-index:1; display:flex; align-items:center; gap:14px}
    .logo{
      width:96px; height:96px; border-radius:12px;
      display:grid; place-items:center; overflow:hidden;
      /* Tidak ada background abu-abu di container */
    }
    .logo img{
      width:100%; height:100%; object-fit:contain;
      image-rendering:auto;
      /* Biar logo tetap kebaca di hijau tanpa BG: */
      filter: drop-shadow(0 2px 6px rgba(0,0,0,.25));
      /* Kalau logomu sudah versi putih/kontras, boleh matikan baris di atas */
    }

    .brand-name{font-size:20px; font-weight:900; letter-spacing:.2px}
    .brand-sub{opacity:.92; font-size:12.5px}

    .brand-mid{position:relative; z-index:1; margin-top:28px; max-width:560px}
    .headline{font-size:36px; line-height:1.12; margin:0 0 10px; font-weight:900; letter-spacing:.2px}
    .tagline{margin:0; opacity:.96; font-size:15px}
    .tagline strong{color:#d8ffd9}

    .brand-foot{position:relative; z-index:1; opacity:.9; font-size:12px}

    /* ===== Right form panel ===== */
    .pane{display:grid; place-items:center; padding:44px 28px}
    .card{
      width:min(460px, 92vw);
      background:#fff; border:1px solid var(--border);
      border-radius:var(--radius); box-shadow:var(--shadow-lg);
      padding:30px 28px;
    }
    .title{margin:0 0 6px; font-size:24px; font-weight:900; color:var(--ink900)}
    .muted{margin:0 0 22px; color:var(--ink500); font-size:14px}

    .alert{
      margin:0 0 16px; padding:10px 12px;
      background:#fff7f7; border:1px solid #ffd2d2; color:#b42318;
      border-radius:12px; font-size:13px;
    }

    .group{margin-bottom:16px}
    label{display:block; font-size:13.5px; color:var(--ink700); margin:0 0 8px; font-weight:700}
    .field{position:relative}
    .field input{
      width:100%;
      padding:12px 12px 12px 46px;
      background:#fafafa; border:1px solid var(--border); border-radius:12px;
      color:var(--ink900); font-size:14.5px; outline:none;
      transition: border-color .2s, background .2s, box-shadow .2s;
    }
    .field input:focus{background:#fff; border-color:var(--g400); box-shadow:var(--focus)}
    .ico{
      position:absolute; left:12px; top:50%; transform:translateY(-50%);
      width:22px; height:22px; color:var(--ink500);
    }

    .row{
      display:flex; justify-content:space-between; align-items:center; gap:10px;
      margin:10px 0 22px; font-size:13.5px; color:var(--ink700);
    }
    .check{display:flex; align-items:center; gap:8px}
    .check input{accent-color:var(--g600)}
    a.link{color:var(--g600); text-decoration:none; font-weight:700}
    a.link:hover{text-decoration:underline}

    .btn{
      width:100%; padding:13px 16px; border:0; border-radius:12px;
      background:var(--g600); color:#fff; font-weight:900; letter-spacing:.2px; cursor:pointer;
      transition: transform .06s ease, filter .2s ease, background .2s;
    }
    .btn:hover{filter:brightness(.98); background:#245f2f}
    .btn:active{transform:translateY(1px)}

    /* ===== Responsive ===== */
    @media (max-width: 980px){
      .shell{grid-template-columns:1fr}
      .brand{min-height:240px; padding:28px 22px 26px}
      .brand-top{gap:12px}
      .logo{width:76px;height:76px}
      .headline{font-size:28px}
      .tagline{font-size:14px}
      .pane{padding:26px 16px}
      .card{padding:22px 18px; border-radius:14px}
    }

    @media (prefers-reduced-motion: reduce){
      *{animation:none !important; transition:none !important}
    }
  </style>
</head>
<body>

  <main class="shell">
    <!-- LEFT: Brand -->
    <section class="brand">
      <div class="brand-top">
        <div class="logo">
          <!-- Pastikan path ini benar & sudah php artisan storage:link -->
          <img src="{{ asset('storage/profile-photos/hIdNYBDHFgqFmKuefO4YEFkFO7ZTKoN8O8vFggpP.png') }}" alt="Logo PPMQ">
        </div>
        <div>
          <div class="brand-name">PPMQ</div>
          <div class="brand-sub">Pusat Percetakan Mushaf Al-Qur’an</div>
        </div>
      </div>

      <div class="brand-mid">
        <h1 class="headline">Kelola konten <br> rapi, aman, dan <span style="color:#d7ffdb">konsisten</span>.</h1>
        <p class="tagline">Dashboard PPMQ dirancang <strong>ringkas</strong>, <strong>stabil</strong>, dan <strong>efisien</strong> untuk tim.</p>
      </div>

      <div class="brand-foot">© {{ date('Y') }} PPMQ. All rights reserved.</div>
    </section>

    <!-- RIGHT: Form -->
    <section class="pane">
      <div class="card">
        <h2 class="title">Masuk ke Dashboard</h2>
        <p class="muted">Gunakan email dan kata sandi terdaftar.</p>

        @if ($errors->any())
        <div class="alert">
          <strong>Oops!</strong> Periksa kembali isian:
          <ul style="margin:6px 0 0 18px">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
          @csrf

          <div class="group">
            <label for="email">Email</label>
            <div class="field">
              <!-- mail icon -->
              <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M4 6h16a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2z"/><path d="m22 8-10 6L2 8"/></svg>
              <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required autofocus />
            </div>
          </div>

          <div class="group">
            <label for="password">Password</label>
            <div class="field">
              <!-- lock icon -->
              <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="4" y="10" width="16" height="10" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
              <input id="password" type="password" name="password" autocomplete="current-password" required />
            </div>
          </div>

          <div class="row">
            <label class="check"><input type="checkbox" name="remember"> Ingat saya</label>
            <a class="link" href="{{ route('password.request') }}">Lupa password?</a>
          </div>

          <button type="submit" class="btn">Masuk</button>
        </form>
      </div>
    </section>
  </main>

</body>
</html>
