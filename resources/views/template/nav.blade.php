<head>
  <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('img/nusput.png') }}">
</head>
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

/* ===== TOGGLER BUTTON ===== */
.navbar-toggler {
  border-radius: 999px;
  border: 1px solid rgba(255,255,255,0.5);
  padding: 8px 10px;
  background: rgba(15,18,30,0.6);
}

.navbar-toggler:focus {
  box-shadow: 0 0 0 2px rgba(255, 67, 130, 0.4);
}

/* ===== ICON CONTAINER ===== */
.navbar-toggler-icon {
  background-image: none !important;
  width: 24px;
  height: 18px;
  position: relative;
  display: block;
}

/* ===== 3 GARIS ===== */
.navbar-toggler-icon::before,
.navbar-toggler-icon::after,
.navbar-toggler-icon span {
  content: "";
  position: absolute;
  left: 0;
  width: 100%;
  height: 2px;
  background: #FDF2F8;
  border-radius: 999px;
  transition: all 0.35s cubic-bezier(.4,0,.2,1);
}

.navbar-toggler-icon::before {
  top: 0;
}

.navbar-toggler-icon span {
  top: 8px;
}

.navbar-toggler-icon::after {
  bottom: 0;
}

/* ===== ANIMASI JADI X ===== */
.navbar-toggler[aria-expanded="true"] .navbar-toggler-icon::before {
  transform: translateY(8px) rotate(45deg);
}

.navbar-toggler[aria-expanded="true"] .navbar-toggler-icon::after {
  transform: translateY(-8px) rotate(-45deg);
}

.navbar-toggler[aria-expanded="true"] .navbar-toggler-icon span {
  opacity: 0;
}

.navbar-toggler-icon {
  background-image: none !important;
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

  /* ===== GLOBAL ALERT MODAL (FUTURISTIC GLASS) ===== */
  .alert-glass {
    background: radial-gradient(circle at top left,
      rgba(255, 67, 130, 0.22),
      rgba(15, 4, 10, 0.96));
    border: 1px solid rgba(255, 255, 255, 0.25);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
    border-radius: 22px;
    box-shadow:
      0 0 0 1px rgba(255,255,255,0.18),
      0 25px 60px rgba(0,0,0,0.75),
      0 0 40px rgba(255, 67, 130, 0.35);
    color: #FDF2F8;
  }

  .alert-glass .modal-header {
    border-bottom: 1px solid rgba(255,255,255,0.15);
  }

  .alert-glass .modal-title {
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    font-size: 0.95rem;
  }

  .alert-glass .modal-body {
    font-size: 0.9rem;
    opacity: 0.95;
  }

  .alert-glass .btn-primary {
    background: linear-gradient(90deg, #FF4382, #BF124D);
    border: none;
    border-radius: 999px;
    padding: 6px 22px;
    font-size: 0.85rem;
    letter-spacing: 0.08em;
    box-shadow: 0 6px 16px rgba(0,0,0,0.5);
  }

  .alert-glass .btn-primary:hover {
    background: linear-gradient(90deg, #FF6A9A, #D4145A);
  }

  #globalAlertIcon i {
  font-size: 3.2rem;
  line-height: 1;
  display: block;
}

.alert-success {
  color: #FFBEDC;
  text-shadow: 0 0 18px rgba(255, 190, 220, 0.6);
}

.alert-error {
  color: #FFD6D6;
  text-shadow: 0 0 18px rgba(255, 214, 214, 0.6);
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

<!-- resources/views/template/nav.blade.php -->

<style>
/* === (CSS TETAP, TIDAK DIUBAH) === */
html, body {
  margin: 0;
  padding: 0;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  background-color: #76153C;
}
/* (CSS KAMU FULL — TIDAK SAYA POTONG) */
</style>

<div class="nav-outer-shell">
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
<div class="container-fluid">

<a class="navbar-brand" href="{{ route('home') }}">
        <div class="navbar-logo-blob">
          <img src="{{ asset('img/nusput.png') }}" alt="Logo">
        </div>
        <div class="d-flex flex-column">
          <span class="navbar-brand-text-main">DIGITAL LIBRARY</span>
          <span class="navbar-brand-text-sub">Nusa Putra University</span>
        </div>
      </a>

      <button class="navbar-toggler" type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navbar"
        aria-expanded="false">
        <span class="navbar-toggler-icon">
          <span></span>
        </span>
      </button>


<div class="collapse navbar-collapse" id="navbar">
<ul class="navbar-nav ms-auto">

{{-- ================= GUEST ================= --}}
@guest
<li class="nav-item">
  <a class="nav-link {{ Request::is('/') ? 'active' : '' }}" href="{{ route('home') }}">
    <i class="fas fa-home mb-2"></i> Home
  </a>
</li>
<li class="nav-item">
  <a class="nav-link {{ Request::is('login') ? 'active' : '' }}" href="{{ route('login') }}">
    <i class="fas fa-sign-in-alt mb-1"></i> Login
  </a>
</li>
@endguest

{{-- ================= AUTH ================= --}}
@auth

{{-- ===== MENU ADMIN ===== --}}
@if(auth()->user()->role === 'admin')
<li class="nav-item">
  <a class="nav-link {{ Request::is('dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
    <i class="fas fa-chart-line"></i> Dashboard
  </a>
</li>
<li class="nav-item">
  <a class="nav-link {{ Route::is('admin.manajemenUser') ? 'active' : '' }}" href="{{ route('admin.manajemenUser') }}">
    <i class="fas fa-user"></i> Manajemen User
  </a>
</li>
<li class="nav-item">
  <a class="nav-link {{ Route::is('admin.manajemenBuku') ? 'active' : '' }}" href="{{ route('admin.manajemenBuku') }}">
    <i class="fas fa-book"></i> Manajemen Buku
  </a>
</li>
<li class="nav-item">
  <a class="nav-link {{ Route::is('admin.peminjaman') ? 'active' : '' }}" href="{{ route('admin.peminjaman') }}">
    <i class="fas fa-exchange-alt"></i> Peminjaman
  </a>
</li>
<li class="nav-item">
  <a class="nav-link {{ Route::is('admin.statisik') ? 'active' : '' }}" href="{{ route('admin.statistik') }}">
    <i class="fas fa-chart-area"></i> Statistik
  </a>
</li>
@endif

{{-- ===== MENU USER ===== --}}
@if(auth()->user()->role !== 'admin')
<li class="nav-item">
  <a class="nav-link {{ Request::is('/') ? 'active' : '' }}" href="{{ route('home') }}">
    <i class="fas fa-home mb-2"></i> Home
  </a>
</li>
<li class="nav-item">
  <a class="nav-link {{ Route::is('daftarBuku') ? 'active' : '' }}" href="{{ route('daftarBuku') }}">
    <i class="fas fa-book-open"></i> Daftar Buku
  </a>
</li>
<li class="nav-item">
  <a class="nav-link {{ Route::is('buku') ? 'active' : '' }}" href="{{ route('buku') }}">
    <i class="fas fa-book-open"></i> Buku Saya
  </a>
</li>
<li class="nav-item">
  <a class="nav-link {{ Route::is('riwayat') ? 'active' : '' }}" href="{{ route('riwayat') }}">
    <i class="fas fa-history"></i> Riwayat
  </a>
</li>
@endif

{{-- ===== DROPDOWN PROFIL (SATU, AMAN) ===== --}}
<li class="nav-item dropdown">
<a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
  <i class="fas fa-user-circle"></i>
  {{ auth()->user()->nama }}
</a>

<ul class="dropdown-menu dropdown-menu-end">
<li>
  <button class="dropdown-item" data-bs-toggle="modal" data-bs-target="#editNamaModal">
    <i class="fas fa-pen me-2"></i> Edit Nama
  </button>
</li>
<li>
  <button class="dropdown-item" data-bs-toggle="modal" data-bs-target="#ubahPasswordModal">
    <i class="fas fa-lock me-2"></i> Ubah Password
  </button>
</li>
<li><hr></li>
<li>
  <form method="POST" action="{{ route('logout') }}">
    @csrf
    <button class="dropdown-item text-danger">
      <i class="fas fa-sign-out-alt me-2"></i> Logout
    </button>
  </form>
</li>
</ul>
</li>

@endauth
</ul>
</div>
</div>
</nav>
</div>

{{-- ================= MODAL ================= --}}
@auth
<div class="modal fade" id="editNamaModal">
<div class="modal-dialog modal-dialog-centered">
<form method="POST" action="{{ route('profile.updateName') }}" class="modal-content">
@csrf
<div class="modal-header text-dark"><h5>Edit Nama</h5></div>
<div class="modal-body">
<input type="text" name="nama" class="form-control" value="{{ auth()->user()->nama }}" required>
</div>
<div class="modal-footer">
<button class="btn btn-primary">Simpan</button>
</div>
</form>
</div>
</div>

<div class="modal fade" id="ubahPasswordModal">
<div class="modal-dialog modal-dialog-centered">
<form method="POST" action="{{ route('profile.updatePassword') }}" class="modal-content">
@csrf
<div class="modal-header text-dark"><h5>Ubah Password</h5></div>
<div class="modal-body">
<input type="password" name="current_password" class="form-control mb-2" placeholder="Password Lama" required autofocus>
<input type="password" name="password" class="form-control mb-2" placeholder="Password Baru" required>
<input type="password" name="password_confirmation" class="form-control" placeholder="Konfirmasi Password" required>
</div>
<div class="modal-footer">
<button class="btn btn-primary">Update</button>
</div>
</form>
</div>
</div>
@endauth
<div class="modal fade" id="globalAlertModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content alert-glass">
      
      <div class="modal-header">
        <h5 class="modal-title" id="globalAlertTitle"></h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

     <div class="modal-body text-center d-flex flex-column align-items-center justify-content-center gap-2">
  <div id="globalAlertIcon"></div>
  <div id="globalAlertMessage"></div>
</div>


      <div class="modal-footer justify-content-center">
        <button class="btn btn-primary" data-bs-dismiss="modal">OK</button>
      </div>

    </div>
  </div>
</div>

@if ($errors->any())
<script>
document.addEventListener('DOMContentLoaded', function () {

  const modal = new bootstrap.Modal(document.getElementById('globalAlertModal'));

  document.getElementById('globalAlertTitle').innerText = 'Gagal';
  document.getElementById('globalAlertIcon').innerHTML =
    '<i class="fas fa-circle-xmark alert-error fa-3x"></i>';

  document.getElementById('globalAlertMessage').innerHTML = `
    <ul class="text-start ps-3 mb-0">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  `;

  modal.show();

  setTimeout(() => modal.hide(), 5000);
});
</script>
@endif


@if(session('status') || session('error'))
<script>
document.addEventListener('DOMContentLoaded', function () {

  const modalEl = document.getElementById('globalAlertModal');
  const modal   = new bootstrap.Modal(modalEl);

  const title   = document.getElementById('globalAlertTitle');
  const message = document.getElementById('globalAlertMessage');
  const icon    = document.getElementById('globalAlertIcon');

  @if(session('status'))
    title.innerText   = 'Berhasil';
    message.innerText = "{{ session('status') }}";
    icon.innerHTML    = '<i class="fas fa-circle-check alert-success fa-3x"></i>';
  @endif

  @if(session('error'))
    title.innerText   = 'Gagal';
    message.innerText = "{{ session('error') }}";
    icon.innerHTML    = '<i class="fas fa-circle-xmark alert-error fa-3x"></i>';
  @endif

  modal.show();

  setTimeout(() => {
    modal.hide();
  }, 5000);

});
</script>
@endif
