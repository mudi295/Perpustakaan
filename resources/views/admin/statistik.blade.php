<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Statistik Perpustakaan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
:root {
  --primary: #BF124D;
  --dark: #0B0710;
  --glass: rgba(15,23,42,0.9);
}

body {
  background: radial-gradient(circle at top, #FFBEDC 0, #76153C 40%, #05030A 100%);
  color: #E5E7EB;
  font-family: 'Segoe UI', sans-serif;
}

.page-wrapper {
  padding-top: 100px;
  padding-bottom: 50px;
}

/* ===== HEADER ===== */
.page-header {
  padding: 18px 22px;
  border-radius: 20px;
  background: linear-gradient(135deg, rgba(248,113,181,.2), rgba(15,23,42,.95));
  border: 1px solid rgba(248,113,181,.35);
  box-shadow: 0 20px 45px rgba(0,0,0,.75);
  margin-bottom: 25px;
}

.page-header h1 {
  font-size: 1.5rem;
  letter-spacing: .15em;
  text-transform: uppercase;
  color: #F9A8D4;
}

/* ===== STAT CARDS ===== */
.stat-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit,minmax(220px,1fr));
  gap: 16px;
}

.stat-card {
  background: var(--glass);
  border-radius: 18px;
  padding: 18px;
  border: 1px solid rgba(148,163,184,.35);
  box-shadow: 0 18px 40px rgba(0,0,0,.8);
}

.stat-card i {
  font-size: 1.6rem;
  color: #F9A8D4;
}

.stat-card h4 {
  font-size: .85rem;
  text-transform: uppercase;
  color: #9CA3AF;
  margin-top: 10px;
}

.stat-card .count {
  font-size: 1.8rem;
  font-weight: 700;
}

/* ===== SECTION CARD ===== */
.section-card {
  margin-top: 25px;
  background: linear-gradient(180deg, rgba(15,23,42,.98), rgba(3,7,18,1));
  border-radius: 20px;
  padding: 18px;
  border: 1px solid rgba(148,163,184,.35);
  box-shadow: 0 20px 45px rgba(0,0,0,.85);
}

.section-title {
  font-size: .9rem;
  text-transform: uppercase;
  letter-spacing: .14em;
  color: #F9A8D4;
  margin-bottom: 14px;
}

/* ===== TABLE ===== */
.table {
  color: #E5E7EB;
}

thead {
  background: linear-gradient(90deg,#5A0E24,#BF124D);
}

thead th {
  font-size: .75rem;
  text-transform: uppercase;
  letter-spacing: .12em;
}

tbody tr:hover {
  background: linear-gradient(90deg,#BF124D,#5A0E24);
  color: #fff;
}
</style>
</head>

<body>

@include('template.nav')

<div class="container page-wrapper">

<!-- HEADER -->
<div class="page-header">
  <h1>Dashboard Statistik</h1>
  <p class="text-muted">Analisis aktivitas peminjaman & pembayaran</p>
</div>

<!-- STAT CARDS -->
<div class="stat-grid">
  <div class="stat-card">
    <i class="fas fa-book-reader"></i>
    <h4>Peminjaman Aktif</h4>
    <div class="count">{{ $totalAktif }}</div>
  </div>

  <div class="stat-card">
    <i class="fas fa-history"></i>
    <h4>Total Riwayat</h4>
    <div class="count">{{ $totalRiwayat }}</div>
  </div>

  <div class="stat-card">
    <i class="fas fa-coins"></i>
    <h4>Total Denda</h4>
    <div class="count">Rp {{ number_format($totalDenda,0,',','.') }}</div>
  </div>

  <div class="stat-card">
    <i class="fas fa-book"></i>
    <h4>Buku Terpopuler</h4>
    <div class="count">{{ $bukuTerpopuler }}</div>
  </div>
</div>

<!-- CHART -->
<div class="section-card">
  <div class="section-title">Buku Paling Sering Dipinjam</div>
  <canvas id="bukuChart" height="100"></canvas>
</div>

<!-- RIWAYAT PEMINJAMAN -->
<div class="section-card">
  <div class="section-title">Riwayat Peminjaman Terbaru</div>
  <div class="table-responsive">
    <table class="table table-sm align-middle">
      <thead>
        <tr>
          <th>Nama</th>
          <th>Buku</th>
          <th>Tanggal</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        @foreach($riwayat as $r)
        <tr>
          <td>{{ $r->user->nama }}</td>
          <td>{{ $r->buku->judul }}</td>
          <td>{{ $r->tanggal_peminjaman->format('d-m-Y') }}</td>
          <td>
            <span class="badge bg-success">{{ $r->status }}</span>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

<!-- RIWAYAT DENDA -->
<div class="section-card">
  <div class="section-title">Riwayat Pembayaran Denda</div>
  <div class="table-responsive">
    <table class="table table-sm">
      <thead>
        <tr>
          <th>Nama</th>
          <th>Buku</th>
          <th>Denda</th>
          <th>Tanggal</th>
        </tr>
      </thead>
      <tbody>
        @foreach($denda as $d)
        <tr>
          <td>{{ $d->user->nama }}</td>
          <td>{{ $d->buku->judul }}</td>
          <td class="text-danger fw-bold">
            Rp {{ number_format($d->denda,0,',','.') }}
          </td>
          <td>{{ $d->updated_at->format('d-m-Y') }}</td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

</div>

@include('template.footer')

<script>
const ctx = document.getElementById('bukuChart');
new Chart(ctx, {
  type: 'bar',
  data: {
    labels: {!! json_encode($topBooks->pluck('judul')) !!},
    datasets: [{
      data: {!! json_encode($topBooks->pluck('total')) !!},
      backgroundColor: '#F472B6'
    }]
  },
  options: {
    plugins: {
      legend: { display: false }
    }
  }
});
</script>

</body>
</html>
