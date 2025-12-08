<!-- resources/views/template/nav.blade.php -->
<style>
  html, body {
    margin: 0;
    padding: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #76153C;
  }

  /* ===== NAV WRAPPER (BIAR FULL-WIDTH & ADA GLOW TIPIS) ===== */
  .nav-outer-shell {
    position: sticky;
    top: 0;
    z-index: 1040;
    backdrop-filter: blur(0px);
    -webkit-backdrop-filter: blur(0px);
  }

  /* ===== NAVBAR GLASS FUTURISTIC ===== */
  .navbar-custom {
    margin: 8px auto 0;
    max-width: 1180px;
    border-radius: 999px;
    padding: 6px 18px;
    background: radial-gradient(circle at top left,
                rgba(255, 67, 130, 0.22),
                rgba(19, 6, 12, 0.95));
    border: 1px solid rgba(255, 255, 255, 0.18);
    box-shadow: 0 18px 40px rgba(0, 0, 0, 0.55);
    transition:
      background 0.35s ease,
      border-color 0.35s ease,
      box-shadow 0.35s ease,
      transform 0.35s ease;
  }

  /* Saat discroll: sedikit mengecil + lebih glassy */
  .nav-outer-shell.navbar-scrolled .navbar-custom {
    transform: translateY(2px) scale(0.995);
    background: radial-gradient(circle at top,
                rgba(255, 67, 130, 0.20),
                rgba(15, 4, 10, 0.96));
    border-color: rgba(255, 255, 255, 0.28);
    box-shadow: 0 22px 48px rgba(0, 0, 0, 0.65);
  }

  .navbar-custom .navbar-brand {
    display: flex;
    align-items: center;
  }

  .navbar-logo-blob {
    position: relative;
    width: 40px;
    height: 40px;
    border-radius: 16px;
    overflow: hidden;
    margin-right: 10px;
    background: radial-gradient(circle at 10% 0%,
                #FFBEDC,
                #BF124D 45%,
                #5A0E24 100%);
    box-shadow: 0 0 0 1px rgba(255,255,255,0.25),
                0 8px 18px rgba(0,0,0,0.6);
  }

  .navbar-logo-blob img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    mix-blend-mode: screen;
  }

  .navbar-brand-text-main {
    font-size: 0.95rem;
    font-weight: 700;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    color: #FDF2F8;
  }

  .navbar-brand-text-sub {
    font-size: 0.7rem;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: #F9A8D4;
    opacity: 0.9;
  }

  /* ===== TOGGLER MODERN ===== */
  .navbar-toggler {
    border-radius: 999px;
    border: 1px solid rgba(255,255,255,0.5);
    padding: 4px 9px;
    transition: all 0.25s ease;
    background: rgba(15,18,30,0.6);
  }

  .navbar-toggler:focus {
    box-shadow: 0 0 0 2px rgba(255, 67, 130, 0.4);
  }

  .navbar-toggler-icon {
    background-image: none;
    position: relative;
    width: 18px;
    height: 18px;
  }

  .navbar-toggler-icon::before,
  .navbar-toggler-icon::after,
  .navbar-toggler-icon span {
    content: "";
    position: absolute;
    left: 0;
    right: 0;
    height: 2px;
    border-radius: 999px;
    background: #FDF2F8;
    transition: all 0.25s ease;
  }

  .navbar-toggler-icon::before {
    top: 3px;
  }

  .navbar-toggler-icon::after {
    bottom: 3px;
  }

  .navbar-toggler-icon span {
    top: 50%;
    transform: translateY(-50%);
  }

  .navbar-toggler[aria-expanded="true"] .navbar-toggler-icon::before {
    transform: translateY(7px) rotate(45deg);
  }
  .navbar-toggler[aria-expanded="true"] .navbar-toggler-icon::after {
    transform: translateY(-7px) rotate(-45deg);
  }
  .navbar-toggler[aria-expanded="true"] .navbar-toggler-icon span {
    opacity: 0;
  }

  /* ===== NAV LINK PILL ===== */
  .nav-link {
    background-color: rgba(255, 255, 255, 0.08);
    color: white !important;
    border-radius: 999px;
    padding: 7px 16px;
    border: 1px solid rgba(255, 255, 255, 0.45);
    transition: all 0.25s ease;
    font-size: 0.88rem;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    position: relative;
    overflow: hidden;
  }

  .nav-link::after {
    content: "";
    position: absolute;
    inset: 0;
    background: radial-gradient(circle at top,
                rgba(255,255,255,0.35),
                transparent 55%);
    opacity: 0;
    transition: opacity 0.25s ease;
  }

  .nav-link:hover::after {
    opacity: 0.5;
  }

  .nav-link:hover {
    background-color: rgba(255, 255, 255, 0.22);
    border-color: #ffffff;
    transform: translateY(-1px);
    box-shadow: 0 6px 14px rgba(0,0,0,0.4);
  }

  .nav-link.active {
    background: radial-gradient(circle at top left,
                #FF4382,
                #BF124D);
    color: #fff !important;
    border-color: #ffffff;
    box-shadow: 0 6px 18px rgba(0,0,0,0.55);
  }

  .nav-link-icon {
    font-size: 0.9rem;
    opacity: 0.9;
  }

  .nav-link.logout {
    background: #ffffff !important;
    color: #BF124D !important;
    border-color: #BF124D;
    font-weight: 600;
  }

  .nav-link.logout:hover {
    background: linear-gradient(90deg, #FF4382, #BF124D) !important;
    color: #fff !important;
    border-color: #FFBEDC;
  }

  /* Desktop spacing */
  @media (min-width: 992px) {
    .navbar-nav .nav-item + .nav-item { margin-left: 10px; }
  }

  /* Mobile layout */
  @media (max-width: 991px) {
    .navbar-custom {
      margin: 6px 10px 0;
      border-radius: 18px;
      padding: 8px 14px;
    }

    .navbar-nav .nav-item {
      margin-bottom: 8px;
    }

    .navbar-nav .nav-link {
      width: 100%;
      text-align: center;
      font-size: 0.92rem;
      justify-content: center;
    }

    .navbar-brand-text-main {
      font-size: 0.9rem;
    }

    .navbar-brand-text-sub {
      font-size: 0.65rem;
    }
  }
</style>

<div class="nav-outer-shell">
  <nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
    <div class="container-fluid">
      {{-- BRAND: Logo + Text 2 baris --}}
      <a class="navbar-brand" href="{{ route('home') }}">
        <div class="navbar-logo-blob">
          <img src="{{ asset('img/nusput.png') }}" alt="Logo">
        </div>
        <div class="d-flex flex-column">
          <span class="navbar-brand-text-main">DIGITAL LIBRARY</span>
          <span class="navbar-brand-text-sub">Nusa Putra University</span>
        </div>
      </a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
              data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
              aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon">
          <span></span>
        </span>
      </button>

      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
          @guest
            <li class="nav-item">
              <a class="nav-link {{ Request::is('/') ? 'active' : '' }}" href="{{ route('home') }}">
                <span class="nav-link-icon"><i class="fas fa-home"></i></span>
                <span>Home</span>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link {{ Request::is('login') ? 'active' : '' }}" href="{{ route('login') }}">
                <span class="nav-link-icon"><i class="fas fa-sign-in-alt"></i></span>
                <span>Login</span>
              </a>
            </li>
          @endguest

          @auth
            @if(auth()->user()->role === 'admin')
              <li class="nav-item">
                <a class="nav-link {{ Request::is('dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                  <span class="nav-link-icon"><i class="fas fa-chart-line"></i></span>
                  <span>Dashboard</span>
                </a>
              </li>
              <li class="nav-item">
                <a class="nav-link {{ Request::is('manajemenBuku') ? 'active' : '' }}" href="{{ route('admin.manajemenBuku') }}">
                  <span class="nav-link-icon"><i class="fas fa-book"></i></span>
                  <span>Manajemen Buku</span>
                </a>
              </li>
              <li class="nav-item">
                <a class="nav-link {{ Request::is('admin/peminjaman') ? 'active' : '' }}" href="{{ route('admin.peminjaman') }}">
                  <span class="nav-link-icon"><i class="fas fa-exchange-alt"></i></span>
                  <span>Peminjaman</span>
                </a>
              </li>
              
              <li class="nav-item">
                <a class="nav-link logout" href="{{ route('logout') }}">
                  <span class="nav-link-icon"><i class="fas fa-sign-out-alt"></i></span>
                  <span>Logout</span>
                </a>
              </li>
            @else
              <li class="nav-item">
                <a class="nav-link {{ Request::is('/') ? 'active' : '' }}" href="{{ route('home') }}">
                  <span class="nav-link-icon"><i class="fas fa-home"></i></span>
                  <span>Home</span>
                </a>
              </li>
              <li class="nav-item">
                <a class="nav-link {{ Request::is('buku') ? 'active' : '' }}" href="{{ route('buku') }}">
                  <span class="nav-link-icon"><i class="fas fa-book-open"></i></span>
                  <span>Buku</span>
                </a>
              </li>
              <li class="nav-item">
                <a class="nav-link {{ Request::is('riwayat') ? 'active' : '' }}" href="{{ route('riwayat') }}">
                  <span class="nav-link-icon"><i class="fas fa-history"></i></span>
                  <span>Riwayat</span>
                </a>
              </li>
              <li class="nav-item">
                <a class="nav-link logout" href="{{ route('logout') }}">
                  <span class="nav-link-icon"><i class="fas fa-sign-out-alt"></i></span>
                  <span>Logout</span>
                </a>
              </li>
            @endif
          @endauth
        </ul>
      </div>
    </div>
  </nav>
</div>

<script>
  document.addEventListener('scroll', function () {
    const shell = document.querySelector('.nav-outer-shell');
    if (!shell) return;

    if (window.scrollY > 8) {
      shell.classList.add('navbar-scrolled');
    } else {
      shell.classList.remove('navbar-scrolled');
    }
  });
</script>
