<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - Digital Library</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- FontAwesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

  <style>
    :root {
      --primary: #BF124D;
      --primary-dark: #5A0E24;
      --bg-main: #76153C;
    }

    html, body {
      height: 100%;
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background:
        radial-gradient(circle at top left, #FFBEDC 0, #76153C 36%, #1B0710 100%);
      color: #FDF2F8;
    }

    /* ===== LAYOUT WRAPPER ===== */
    .auth-page-wrapper {
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    .auth-main {
      flex: 1;
      display: flex;
      align-items: center;
      padding: 90px 12px 40px;
    }

    /* ===== CARD LOGIN FUTURISTIC ===== */
    .card-login-shell {
      max-width: 980px;
      width: 100%;
      margin: 0 auto;
      border-radius: 26px;
      background: radial-gradient(circle at top,
                  rgba(255, 255, 255, 0.12),
                  rgba(0,0,0,0.82));
      box-shadow:
        0 20px 60px rgba(0, 0, 0, 0.8),
        0 0 0 1px rgba(255,255,255,0.12);
      overflow: hidden;
      position: relative;
      border: 1px solid rgba(255,255,255,0.18);
    }

    /* Glow garis di pinggir */
    .card-login-shell::before {
      content: "";
      position: absolute;
      inset: -1px;
      border-radius: inherit;
      border: 1px solid rgba(255, 255, 255, 0.12);
      mix-blend-mode: screen;
      pointer-events: none;
      opacity: 0.7;
    }

    .card-login-inner {
      position: relative;
      z-index: 1;
    }

    /* ===== LEFT PANEL: HERO / ILLUSTRATION ===== */
    .auth-hero {
      min-height: 100%;
      background:
        linear-gradient(145deg, rgba(191,18,77,0.95), rgba(90,14,36,0.96)),
        url('{{ asset("img/perpus.jpg") }}') center center / cover no-repeat;
      color: #FDF2F8;
      padding: 30px 26px;
      position: relative;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    .auth-hero::after {
      content: "";
      position: absolute;
      inset: 0;
      background: radial-gradient(circle at top, rgba(255,255,255,0.12), transparent 60%);
      mix-blend-mode: soft-light;
      opacity: 0.7;
      pointer-events: none;
    }

    .auth-hero-content {
      position: relative;
      z-index: 1;
    }

    .auth-badge {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 4px 10px;
      border-radius: 999px;
      background: rgba(15,23,42,0.45);
      border: 1px solid rgba(255,255,255,0.25);
      font-size: 0.72rem;
      letter-spacing: 0.08em;
      text-transform: uppercase;
    }

    .auth-badge-dot {
      width: 7px;
      height: 7px;
      border-radius: 999px;
      background: #4ade80;
      box-shadow: 0 0 10px #4ade80;
    }

    .auth-title {
      margin-top: 18px;
      font-size: 1.6rem;
      font-weight: 700;
      letter-spacing: 0.12em;
      text-transform: uppercase;
    }

    .auth-subtitle {
      font-size: 0.9rem;
      margin-top: 6px;
      color: #ffe4f2;
      max-width: 260px;
    }

    .auth-metadata {
      position: relative;
      z-index: 1;
      font-size: 0.78rem;
      color: #ffe4f2;
      opacity: 0.9;
    }

    .auth-metadata span {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      margin-right: 10px;
    }

    /* ===== RIGHT PANEL: FORM ===== */
    .auth-form-wrapper {
      padding: 28px 26px 24px;
      background: radial-gradient(circle at top,
                  rgba(17,24,39,0.9),
                  rgba(15,23,42,0.96));
      color: #E5E7EB;
    }

    .auth-form-header {
      margin-bottom: 16px;
    }

    .auth-form-title {
      font-size: 1.4rem;
      font-weight: 700;
      letter-spacing: 0.16em;
      text-transform: uppercase;
      color: #F9A8D4;
    }

    .auth-form-subtitle {
      font-size: 0.85rem;
      color: #9CA3AF;
      margin-top: 4px;
    }

    .role-pill {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 4px 10px;
      border-radius: 999px;
      background: rgba(31, 41, 55, 0.9);
      border: 1px solid rgba(156,163,175,0.8);
      font-size: 0.75rem;
      margin-top: 8px;
    }

    .role-pill i {
      font-size: 0.85rem;
      color: #FBBF24;
    }

     /* Input */
    .form-control {
      border-radius: 999px;
      padding: 10px 44px 10px 14px;  /* kanan dibesarin untuk ruang icon */
      font-size: 0.9rem;
      border: 1px solid rgba(156,163,175,0.9);
      background: rgba(17,24,39,0.85);
      color: #F9FAFB;
      transition: all 0.25s ease;
      height: 44px;                  /* tinggi fix */
      line-height: 1.2;
      display: block;
      width: 100%;
      box-sizing: border-box;
    }

    .form-control::placeholder {
      color: #6B7280;
    }

    .form-control:focus {
      outline: none;
      box-shadow:
        0 0 0 1px rgba(248,113,181,0.5),
        0 0 0 7px rgba(248,113,181,0.2);
      border-color: #F472B6;
      background: rgba(248, 248, 248, 0.98);
    }


     /* Toggle password */
    .toggle-password {
      position: absolute;
      top: 50%;
      right: 0.9rem;
      transform: translateY(-50%);
      background: transparent;
      border: none;
      cursor: pointer;
      color: #9CA3AF;
      font-size: 1rem;
      padding: 0;
      line-height: 1;
      width: 28px;
      height: 28px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .toggle-password i {
      line-height: 1;
      display: inline-block;
    }

    .toggle-password:hover {
      color: #E5E7EB;
    }

    .form-label-custom {
      font-size: 0.78rem;
      text-transform: uppercase;
      letter-spacing: 0.14em;
      color: #9CA3AF;
      margin-bottom: 4px;
    }

    /* Alert */
    .alert-custom {
      border-radius: 999px;
      font-size: 0.8rem;
      padding: 8px 12px;
      border: 1px solid transparent;
    }

    .alert-error {
      background: rgba(248,113,113,0.2);
      border-color: rgba(248,113,113,0.7);
      color: #FCA5A5;
    }

    .alert-success {
      background: rgba(52,211,153,0.1);
      border-color: rgba(52,211,153,0.7);
      color: #A7F3D0;
    }

    /* Buttons */
    .btn-login {
      border-radius: 999px;
      background: linear-gradient(90deg, #F97316, #EC4899);
      border: none;
      color: #fff;
      font-weight: 600;
      font-size: 0.95rem;
      padding: 10px 16px;
      width: 100%;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      transition: all 0.25s ease;
      box-shadow: 0 10px 25px rgba(0,0,0,0.55);
    }

    .btn-login:hover {
      transform: translateY(-1px);
      box-shadow: 0 14px 32px rgba(0,0,0,0.65);
      filter: brightness(1.02);
      color: #fff;
    }

    .btn-register {
      border-radius: 999px;
      border: 1px solid rgba(156,163,175,0.9);
      color: #E5E7EB;
      font-weight: 500;
      font-size: 0.9rem;
      padding: 9px 16px;
      width: 100%;
      background: transparent;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      transition: all 0.25s ease;
    }

    .btn-register:hover {
      background: rgba(55,65,81,0.9);
      border-color: #E5E7EB;
      color: #F9FAFB;
      transform: translateY(-1px);
    }

    .text-small-muted {
      font-size: 0.78rem;
      color: #9CA3AF;
    }

    /* Mobile */
    @media (max-width: 991.98px) {
      .auth-main {
        padding-top: 90px;
      }
      .auth-hero {
        display: none;
      }
      .auth-form-wrapper {
        padding: 24px 20px 22px;
      }
      .card-login-shell {
        border-radius: 22px;
      }
    }

    @media (max-width: 576px) {
      .auth-main {
        padding-top: 80px;
        padding-bottom: 24px;
      }
    }
  </style>
</head>
<body>

<div class="auth-page-wrapper">
  {{-- NAVBAR --}}
  @include('template.nav')

  {{-- MAIN CONTENT --}}
  <main class="auth-main">
    <div class="card-login-shell">
      <div class="card-login-inner">
        <div class="row g-0">
          {{-- LEFT HERO (desktop saja) --}}
          <div class="col-lg-5 d-none d-lg-flex">
            <div class="auth-hero">
              <div class="auth-hero-content">
                <div class="auth-badge">
                  <span class="auth-badge-dot"></span>
                  <span>Digital Library • Nusa Putra</span>
                </div>
                <h1 class="auth-title mt-3">Selamat Datang</h1>
                <p class="auth-subtitle">
                  Akses koleksi buku digital, pantau riwayat peminjaman,
                  dan kelola literasi akademik dalam satu tempat.
                </p>
              </div>
              <div class="auth-metadata">
                <span><i class="fas fa-clock"></i> 24/7 Access</span>
                <span><i class="fas fa-shield-alt"></i> Akun Terproteksi</span>
              </div>
            </div>
          </div>

          {{-- RIGHT FORM --}}
          <div class="col-lg-7">
            <div class="auth-form-wrapper">
              <div class="auth-form-header">
                <div class="d-flex justify-content-between align-items-center">
                  <div>
                    <div class="auth-form-title">Login</div>
                    <div class="auth-form-subtitle">
                      Gunakan akun yang terdaftar untuk mengakses perpustakaan digital.
                    </div>
                  </div>
                </div>
              </div>

              {{-- ALERT --}}
              @if (Session::has('status'))
                <div id="alert-status" class="alert-custom alert-error mb-3">
                  <i class="fas fa-circle-exclamation me-1"></i>
                  {{ Session::get('status') }}
                </div>
              @endif

              @if (Session::has('status1'))
                <div id="alert-status" class="alert-custom alert-success mb-3">
                  <i class="fas fa-check-circle me-1"></i>
                  {{ Session::get('status1') }}
                </div>
              @endif

              <form action="{{ route('postlogin') }}" method="POST" autocomplete="off">
                @csrf

                <div class="mb-3">
                  <label class="form-label-custom" for="username">Username</label>
                  <input
                    type="text"
                    id="username"
                    name="username"
                    class="form-control"
                    placeholder="Masukkan username"
                    required
                    autofocus>
                </div>

                <div class="mb-2 position-relative">
                  <label class="form-label-custom" for="password">Password</label>
                  <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control"
                    placeholder="Masukkan password"
                    required>
                  <button type="button" class="toggle-password" id="togglePassword">
                    <i class="fa fa-eye mt-4"></i>
                  </button>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-3">
                  <span class="text-small-muted">
                    Pastikan username dan password sudah benar.
                  </span>
                </div>

                <button type="submit" class="btn btn-login mb-2">
                  <i class="fas fa-right-to-bracket"></i>
                  <span>Login</span>
                </button>

                <button type="button"
                        class="btn btn-register"
                        onclick="window.location.href='{{ route('register') }}'">
                  <i class="fas fa-user-plus"></i>
                  <span>Daftar Akun Baru</span>
                </button>
              </form>
            </div>
          </div>
          
        </div> {{-- row --}}
      </div>
    </div>
  </main>
</div>
@include('template.footer')
<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Toggle password
  const togglePassword = document.querySelector('#togglePassword');
  const password = document.querySelector('#password');
  const icon = togglePassword.querySelector('i');

  togglePassword.addEventListener('click', function () {
    const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
    password.setAttribute('type', type);
    icon.classList.toggle('fa-eye');
    icon.classList.toggle('fa-eye-slash');
  });

  // Auto fade alert
  setTimeout(() => {
    const alertBox = document.getElementById('alert-status');
    if (alertBox) {
      alertBox.style.transition = "opacity 0.5s ease";
      alertBox.style.opacity = "0";
      setTimeout(() => alertBox.remove(), 400);
    }
  }, 3000);
</script>

</body>
</html>
