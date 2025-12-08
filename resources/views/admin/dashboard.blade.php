<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin - Perpustakaan Digital</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome -->
  <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>

  <style>
    :root {
      --primary: #BF124D;
      --primary-dark: #5A0E24;
      --bg-body: #0B0710;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background:
        radial-gradient(circle at top, #FFBEDC 0, #76153C 40%, #05030A 100%);
      min-height: 100vh;
      color: #E5E7EB;
    }

    /* Wrapper supaya konten nggak terlalu nempel */
    .dashboard-wrapper {
      padding-top: 90px;
      padding-bottom: 40px;
    }

    /* HEADER DASHBOARD */
    .dashboard-header {
      margin-bottom: 24px;
      padding: 14px 18px;
      border-radius: 20px;
      background: radial-gradient(circle at top left,
                  rgba(248, 113, 181, 0.18),
                  rgba(15, 23, 42, 0.95));
      border: 1px solid rgba(248, 113, 181, 0.28);
      box-shadow: 0 18px 40px rgba(0, 0, 0, 0.7);
      display: flex;
      flex-wrap: wrap;
      gap: 12px;
      justify-content: space-between;
      align-items: center;
    }

    .dashboard-title-block h1 {
      font-size: 1.4rem;
      font-weight: 700;
      letter-spacing: 0.16em;
      text-transform: uppercase;
      margin-bottom: 4px;
      color: #F9A8D4;
    }

    .dashboard-title-block p {
      margin: 0;
      font-size: 0.86rem;
      color: #D1D5DB;
    }

    .admin-pill {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 6px 12px;
      border-radius: 999px;
      border: 1px solid rgba(248, 250, 252, 0.38);
      background: rgba(15, 23, 42, 0.9);
      font-size: 0.8rem;
      color: #E5E7EB;
    }

    .admin-pill .dot-online {
      width: 8px;
      height: 8px;
      border-radius: 999px;
      background: #22C55E;
      box-shadow: 0 0 8px #22C55E;
    }

    /* SUMMARY GRID */
    .summary-row {
      margin-top: 10px;
    }

    .summary-card-shell {
      position: relative;
      border-radius: 22px;
      padding: 18px 16px;
      overflow: hidden;
      background: radial-gradient(circle at top,
                  rgba(15,23,42,0.98),
                  rgba(3,7,18,1));
      border: 1px solid rgba(148,163,184,0.4);
      box-shadow:
        0 18px 45px rgba(0,0,0,0.85),
        0 0 0 1px rgba(15,23,42, 0.9);
      color: #E5E7EB;
      transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
      cursor: pointer;
      height: 100%;
    }

    .summary-card-shell::before {
      content: "";
      position: absolute;
      inset: 0;
      background:
        radial-gradient(circle at top left, rgba(248,113,181,0.20), transparent 55%);
      opacity: 0;
      transition: opacity 0.25s ease;
      pointer-events: none;
    }

    .summary-card-shell:hover {
      transform: translateY(-4px);
      box-shadow: 0 24px 60px rgba(0,0,0,0.9);
      border-color: rgba(248,113,181,0.75);
    }

    .summary-card-shell:hover::before {
      opacity: 1;
    }

    .summary-icon-wrap {
      width: 44px;
      height: 44px;
      border-radius: 16px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 10px;
      font-size: 1.4rem;
    }

    .sum-books {
      background: radial-gradient(circle at top, rgba(248,113,181,0.25), rgba(190,24,93,0.1));
      color: #F9A8D4;
    }

    .sum-loans {
      background: radial-gradient(circle at top, rgba(248,250,252,0.2), rgba(248,113,113,0.1));
      color: #FECACA;
    }

    .sum-users {
      background: radial-gradient(circle at top, rgba(56,189,248,0.25), rgba(15,118,110,0.1));
      color: #A5F3FC;
    }

    .sum-stock {
      background: radial-gradient(circle at top, rgba(251,191,36,0.3), rgba(245,158,11,0.12));
      color: #FACC15;
    }

    .summary-label {
      font-size: 0.8rem;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: #9CA3AF;
      margin-bottom: 2px;
    }

    .summary-value {
      font-size: 1.7rem;
      font-weight: 700;
      color: #F9FAFB;
      line-height: 1.1;
    }

    .summary-footer {
      margin-top: 8px;
      font-size: 0.78rem;
      color: #9CA3AF;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .summary-footer span.badge-soft {
      padding: 3px 8px;
      border-radius: 999px;
      border: 1px solid rgba(148,163,184,0.7);
      font-size: 0.72rem;
      color: #E5E7EB;
      background: rgba(15,23,42,0.85);
    }

    /* RESPONSIVE */
    @media (max-width: 991.98px) {
      .dashboard-wrapper {
        padding-top: 80px;
      }
      .dashboard-header {
        flex-direction: column;
        align-items: flex-start;
      }
    }

    @media (max-width: 576px) {
      .dashboard-wrapper {
        padding-top: 76px;
        padding-left: 10px;
        padding-right: 10px;
      }
    }
  </style>
</head>
<body>

  {{-- NAVBAR GLOBAL --}}
  @include('template.nav')

  <div class="container dashboard-wrapper">
    {{-- HEADER ADMIN --}}
    <div class="dashboard-header">
      <div class="dashboard-title-block">
        <h1>Dashboard Admin</h1>
        <p>
          Halo, <strong>{{ auth()->user()->nama ?? 'Admin' }}</strong> —
          pantau ringkasan aktivitas perpustakaan digital Anda.
        </p>
      </div>
      <div class="admin-pill">
        <span class="dot-online"></span>
        <span><i class="fas fa-user-shield me-1"></i> Mode Admin Aktif</span>
      </div>
    </div>

    {{-- ALERT (opsional, kalau mau tampilkan status) --}}
    @if (Session::has('status'))
      <div class="mb-3">
        <div id="alert-status" class="alert alert-success text-center mb-0"
             style="border-radius: 999px; padding: 8px 14px;">
          {{ Session::get('status') }}
        </div>
      </div>
    @endif

    {{-- SUMMARY CARDS --}}
    <div class="row g-3 summary-row">
      {{-- Jumlah Buku --}}
      <div class="col-md-3 col-sm-6">
        <div class="summary-card-shell">
          <div class="summary-icon-wrap sum-books">
            <i class="fas fa-book"></i>
          </div>
          <div class="summary-label">Jumlah Buku</div>
          <div class="summary-value">
            {{ $jumlahBuku}}
          </div>
          <div class="summary-footer">
            <span>Seluruh koleksi terdaftar.</span>
            <span class="badge-soft">
              <i class="fas fa-arrow-right me-1"></i>
              <a href="{{ route('admin.manajemenBuku') }}"
                 style="text-decoration:none;color:inherit;">Kelola</a>
            </span>
          </div>
        </div>
      </div>

      {{-- Peminjaman Aktif --}}
      <div class="col-md-3 col-sm-6">
        <div class="summary-card-shell">
          <div class="summary-icon-wrap sum-loans">
            <i class="fas fa-hand-holding"></i>
          </div>
          <div class="summary-label">Peminjaman Aktif</div>
          <div class="summary-value">
            {{ $peminjamanAktif }}
          </div>
          <div class="summary-footer">
            <span>Belum dikembalikan.</span>
            <span class="badge-soft">
              <i class="fas fa-clock-rotate-left me-1"></i>
              <a href="{{ route('admin.peminjaman') }}"
                 style="text-decoration:none;color:inherit;">Detail</a>
            </span>
          </div>
        </div>
      </div>

      {{-- Jumlah User --}}
      <div class="col-md-3 col-sm-6">
        <div class="summary-card-shell">
          <div class="summary-icon-wrap sum-users">
            <i class="fas fa-users"></i>
          </div>
          <div class="summary-label">Jumlah User</div>
          <div class="summary-value">
            {{ $jumlahUser }}
          </div>
          <div class="summary-footer">
            <span>Admin & pengunjung terdaftar.</span>
            <span class="badge-soft">
              <i class="fas fa-user-graduate me-1"></i>
              Civitas kampus
            </span>
          </div>
        </div>
      </div>

      {{-- Stok Habis --}}
      <div class="col-md-3 col-sm-6">
        <div class="summary-card-shell">
          <div class="summary-icon-wrap sum-stock">
            <i class="fas fa-boxes"></i>
          </div>
          <div class="summary-label">Stok Habis</div>
          <div class="summary-value">
            {{ $stokHabis}}
          </div>
          <div class="summary-footer">
            <span>Buku sedang dipinjam semua.</span>
            <span class="badge-soft">
              <i class="fas fa-triangle-exclamation me-1"></i>
              Perlu perhatian
            </span>
          </div>
        </div>
      </div>
    </div>

  </div>

  {{-- FOOTER GLOBAL --}}
  @include('template.footer')

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Auto fade alert (kalau dipakai)
    setTimeout(() => {
      const alertBox = document.getElementById('alert-status');
      if (alertBox) {
        alertBox.style.transition = "opacity 0.5s ease, transform 0.5s ease";
        alertBox.style.opacity = "0";
        alertBox.style.transform = "translateY(-4px)";
        setTimeout(() => alertBox.remove(), 400);
      }
    }, 3000);
  </script>
</body>
</html>
