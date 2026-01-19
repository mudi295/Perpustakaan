<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>Registrasi - Digital Library</title>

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
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background:
        radial-gradient(circle at top left, #FFBEDC 0, #76153C 36%, #1B0710 100%);
      color: #FDF2F8;
    }

        /* ================= POPUP ANIMATION ================= */
@keyframes popupEnter {
  0% {
    opacity: 0;
    transform: translateY(40px) scale(0.96);
    filter: blur(6px);
  }
  60% {
    opacity: 1;
    transform: translateY(-6px) scale(1.01);
    filter: blur(0);
  }
  100% {
    transform: translateY(0) scale(1);
  }
}

.auth-animate {
  animation: popupEnter 0.9s cubic-bezier(.22,.9,.28,1) forwards;
}

/* Background fade */
@keyframes fadeBg {
  from { opacity: 0; }
  to   { opacity: 1; }
}

.auth-page-wrapper {
  animation: fadeBg .6s ease forwards;
}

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

    .card-register-shell {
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

    .card-register-shell::before {
      content: "";
      position: absolute;
      inset: -1px;
      border-radius: inherit;
      border: 1px solid rgba(255, 255, 255, 0.12);
      mix-blend-mode: screen;
      pointer-events: none;
      opacity: 0.7;
    }

    .card-register-inner {
      position: relative;
      z-index: 1;
    }

    /* LEFT HERO */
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

    /* RIGHT FORM */
    .auth-form-wrapper {
      padding: 28px 26px 24px;
      background: radial-gradient(circle at top,
                  rgba(17,24,39,0.9),
                  rgba(15,23,42,0.96));
      color: #E5E7EB;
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

    .form-label-custom {
      font-size: 0.78rem;
      text-transform: uppercase;
      letter-spacing: 0.14em;
      color: #9CA3AF;
      margin-bottom: 4px;
    }

    .form-control {
      border-radius: 999px;
      padding: 10px 14px;
      font-size: 0.9rem;
      border: 1px solid rgba(156,163,175,0.9);
      background: rgba(17,24,39,0.85);
      color: #F9FAFB;
      transition: all 0.25s ease;
    }

    .form-control::placeholder {
      color: rgba(249,250,251,0.7);
    }

    .form-control:focus {
      outline: none;
      box-shadow:
        0 0 0 1px rgba(248,113,181,0.5),
        0 0 0 7px rgba(248,113,181,0.2);
      border-color: #F472B6;
      background: rgba(15,23,42,0.98);
      color: #F9FAFB;
    }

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
    }

    .toggle-password:hover {
      color: #E5E7EB;
    }

    .btn-register-main {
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

    .btn-register-main:hover {
      transform: translateY(-1px);
      box-shadow: 0 14px 32px rgba(0,0,0,0.65);
      filter: brightness(1.02);
      color: #fff;
    }

    .btn-back-login {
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
      text-decoration: none;
    }

    .btn-back-login:hover {
      background: rgba(55,65,81,0.9);
      border-color: #E5E7EB;
      color: #F9FAFB;
      transform: translateY(-1px);
      text-decoration: none;
    }

    .text-small-muted {
      font-size: 0.78rem;
      color: #9CA3AF;
    }

    /* Divider "atau daftar menggunakan" – garis tidak nutup teks */
    .divider-wrapper {
      display: flex;
      align-items: center;
      gap: 10px;
      margin: 16px 0 12px;
    }

    .divider-line {
      flex: 1;
      height: 1px;
      background: rgba(75,85,99,0.9);
    }

    .divider-text {
      white-space: nowrap;
      font-size: 0.75rem;
      color: #9CA3AF;
    }

    .btn-oauth {
      border-radius: 999px;
      border: 1px solid rgba(156,163,175,0.9);
      color: #E5E7EB;
      font-size: 0.85rem;
      padding: 8px 10px;
      width: 100%;
      max-width: 280px;
      margin-inline: auto;
      background: rgba(17,24,39,0.85);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      transition: all 0.25s ease;
      text-decoration: none;
      margin-bottom: 4px;
      margin-left: 120px;
    }

    .btn-oauth i {
      font-size: 1rem;
    }

    .btn-oauth:hover {
      background: rgba(55,65,81,0.95);
      border-color: #E5E7EB;
      color: #F9FAFB;
      text-decoration: none;
      transform: translateY(-1px);
    }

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
      .card-register-shell {
        border-radius: 22px;
      }
    }

    @media (max-width: 576px) {
      .auth-main {
        padding-top: 80px;
        padding-bottom: 24px;
      }
      .divider-wrapper {
        gap: 6px;
      }
      .divider-text {
        font-size: 0.7rem;
      }

      .btn-oauth {
        margin-left: 10px;
      }
    }
  </style>
</head>
<body>

<div class="auth-page-wrapper">
  @include('template.nav')

  <main class="auth-main">
    <div class="card-register-shell auth-animate">
      <div class="card-register-inner">
        <div class="row g-0">
          {{-- LEFT HERO (desktop) --}}
          <div class="col-lg-5 d-none d-lg-flex">
            <div class="auth-hero">
              <div class="auth-hero-content">
                <div class="auth-badge">
                  <span class="auth-badge-dot"></span>
                  <span>Digital Library • Nusa Putra</span>
                </div>
                <h1 class="auth-title mt-3">Buat Akun</h1>
                <p class="auth-subtitle">
                  Daftarkan akun perpustakaan digital menggunakan NIM kampus
                  untuk mengakses koleksi dan layanan akademik.
                </p>
              </div>
              <div class="auth-metadata">
                <span><i class="fas fa-id-card"></i> Verifikasi berbasis NIM</span>
                <span><i class="fas fa-shield-alt"></i> Data akun dilindungi</span>
              </div>
            </div>
          </div>

          {{-- RIGHT FORM --}}
          <div class="col-lg-7">
            <div class="auth-form-wrapper">
              <div class="mb-3">
                <div class="auth-form-title">Registrasi</div>
                <div class="auth-form-subtitle">
                  Isi data dengan benar sesuai identitas kampus Anda.
                </div>
              </div>

              @if (Session::has('status'))
                <div class="alert alert-danger py-2 px-3 mb-3" style="border-radius: 999px; font-size: 0.8rem;">
                  <i class="fas fa-circle-exclamation me-1"></i>
                  {{ Session::get('status') }}
                </div>
              @endif

              <form action="{{ route('postreg') }}" method="POST" autocomplete="off">
                @csrf

                <div class="mb-2">
                  <label class="form-label-custom" for="nim">NIM</label>
                  <input
                    type="number"
                    id="nim"
                    name="NIM"
                    class="form-control"
                    placeholder="Masukkan NIM"
                    required
                    >
                </div>

                <div class="mb-2">
                  <label class="form-label-custom" for="nama">Nama Lengkap</label>
                  <input
                    type="text"
                    id="nama"
                    name="nama"
                    class="form-control"
                    placeholder="Masukkan nama lengkap"
                    required>
                </div>

                <div class="mb-2">
                  <label class="form-label-custom" for="username">Username</label>
                  <input
                    type="text"
                    id="username"
                    name="username"
                    class="form-control"
                    placeholder="Buat username"
                    required>
                </div>

                <div class="mb-3 position-relative">
                  <label class="form-label-custom" for="password">Password</label>
                  <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control"
                    placeholder="Buat password"
                    required>
                  <button type="button" class="toggle-password" id="togglePassword">
                    <i class="fa fa-eye mt-4"></i>
                  </button>
                </div>

                <p class="text-small-muted mb-3">
                  Pastikan NIM benar dan aktif. Data ini digunakan untuk memvalidasi akun perpustakaan Anda.
                </p>

                <button type="submit" class="btn-register-main mb-2">
                  <i class="fas fa-user-check"></i>
                  <span>Buat Akun</span>
                </button>

                <a href="{{ route('login') }}" class="btn-back-login mb-2">
                  <i class="fas fa-arrow-left"></i>
                  <span>Sudah punya akun? Masuk di sini</span>
                </a>

                {{-- DIVIDER + GOOGLE KAMPUS --}}
                <div class="divider-wrapper">
                  <div class="divider-line"></div>
                  <div class="divider-text">atau daftar menggunakan</div>
                  <div class="divider-line"></div>
                </div>

                <a href="#"
                   class="btn-oauth">
                  <i class="fab fa-google"></i>
                  <span>Google Kampus</span>
                </a>

              </form>
            </div>
          </div>
        </div> {{-- row --}}
      </div>
    </div>
  </main>
</div>
@include('template.footer')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
  const togglePassword = document.querySelector('#togglePassword');
  const password = document.querySelector('#password');
  const icon = togglePassword.querySelector('i');

  togglePassword.addEventListener('click', function () {
    const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
    password.setAttribute('type', type);
    icon.classList.toggle('fa-eye');
    icon.classList.toggle('fa-eye-slash');
  });
</script>

</body>
</html>
