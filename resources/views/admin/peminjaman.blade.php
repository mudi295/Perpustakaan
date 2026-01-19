<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manajemen Peminjaman - Admin</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.5.5/dist/sweetalert2.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>

  <style>
    :root {
      --primary: #BF124D;
      --primary-dark: #5A0E24;
      --bg-body: #0B0710;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      min-height: 100vh;
      background: radial-gradient(circle at top, #FFBEDC 0, #76153C 40%, #05030A 100%);
      color: #E5E7EB;
    }

    .page-wrapper { padding-top: 90px; padding-bottom: 40px; }

    /* HEADER */
    .page-header {
      margin-bottom: 20px; padding: 14px 18px; border-radius: 20px;
      background: radial-gradient(circle at top left, rgba(248, 113, 181, 0.18), rgba(15, 23, 42, 0.95));
      border: 1px solid rgba(248, 113, 181, 0.28);
      box-shadow: 0 18px 40px rgba(0, 0, 0, 0.7);
      display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px;
    }

    .page-header-title h1 { font-size: 1.4rem; font-weight: 700; letter-spacing: 0.16em; text-transform: uppercase; margin-bottom: 4px; color: #F9A8D4; }
    .page-header-title p { margin: 0; font-size: 0.86rem; color: #D1D5DB; }

    .page-header-pill {
      display: inline-flex; align-items: center; gap: 8px; padding: 6px 12px; border-radius: 999px;
      border: 1px solid rgba(248, 250, 252, 0.38); background: rgba(15, 23, 42, 0.9); font-size: 0.8rem; color: #E5E7EB;
    }

    /* TABLE WRAPPER */
    .table-wrapper {
      border-radius: 18px; overflow: hidden;
      background: radial-gradient(circle at top, rgba(15,23,42,0.98), rgba(3,7,18,1));
      border: 1px solid rgba(148, 163, 184, 0.4);
      box-shadow: 0 18px 45px rgba(0,0,0,0.85); margin-top: 10px;
    }

    table { margin-bottom: 0; color: #E5E7EB; }
    thead { background: linear-gradient(90deg, #5A0E24, #BF124D); }
    thead th { border-bottom: 1px solid rgba(249,250,251,0.25); font-size: 0.82rem; text-transform: uppercase; letter-spacing: 0.12em; padding: 15px; }
    
    tbody tr:nth-child(even) { background-color: rgba(255, 255, 255, 0.05); }
    tbody tr:nth-child(odd) { background-color: rgba(255, 255, 255, 0.02); }
    tbody tr:hover { background: rgba(191, 18, 77, 0.2); }

    .badge-status { border-radius: 999px; padding: 6px 12px; font-size: 0.75rem; font-weight: 600; }
  </style>
</head>
<body>

@include('template.nav')

<div class="container page-wrapper">

  {{-- HEADER --}}
  <div class="page-header">
    <div class="page-header-title">
      <h1>Kontrol Peminjaman</h1>
      <p>Konfirmasi pembayaran denda dan pengembalian buku di sini.</p>
    </div>
    <div class="page-header-pill">
      <i class="fas fa-tasks text-warning"></i>
      <span>Perlu Tindakan: <strong>{{ $peminjaman->count() }}</strong></span>
    </div>
  </div>

  {{-- ALERT --}}
  @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-lg mb-4" role="alert" style="border-radius: 15px; background: rgba(22, 163, 74, 0.9); color: white;">
      <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
      <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-lg mb-4" role="alert" style="border-radius: 15px; background: rgba(220, 38, 38, 0.9); color: white;">
      <i class="fas fa-exclamation-triangle me-2"></i> {{ session('error') }}
      <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  {{-- TABLE --}}
  <div class="table-wrapper">
    <div class="table-responsive">
      <table class="table table-borderless align-middle text-center">
        <thead>
          <tr>
            <th class="text-white">No</th>
            <th class="text-white">Peminjam</th>
            <th class="text-white">Judul Buku</th>
            <th class="text-white">Tgl Pinjam</th>
            <th class="text-white">Jatuh Tempo</th>
            <th class="text-white">Denda</th>
            <th class="text-white">Status</th>
            <th class="text-white">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($peminjaman as $p)
          <tr>
            <td>{{ $loop->iteration }}</td>
            <td class="text-start">
               <div class="fw-bold text-info">{{ $p->user->nama }}</div>
               <small class="text-light">NIM: {{ $p->user->NIM }}</small>
            </td>
            <td class="text-light">{{ $p->buku->judul }}</td>
            <td class="text-light">{{ optional($p->tanggal_peminjaman)->format('d/m/Y') ?? '-' }}</td>
            <td class="text-light">{{ optional($p->tanggal_jatuh_tempo)->format('d/m/Y') ?? '-' }}</td>
            
            <td>
              @if($p->denda > 0)
                <span class="badge bg-danger">Rp {{ number_format($p->denda, 0, ',', '.') }}</span>
                @if($p->denda_lunas)
                  <br><small class="text-success fw-bold">TERBAYAR</small>
                @endif
              @else
                <span class="text-muted">-</span>
              @endif
            </td>

            <td>
              @if($p->status == 'Menunggu_Pembayaran')
                <span class="badge bg-warning text-dark badge-status">Menunggu Pembayaran</span>
              @elseif($p->status == 'Menunggu_Konfirmasi')
                <span class="badge bg-info text-dark badge-status">Menunggu Konfirmasi</span>
              @endif
            </td>

            <td>
              {{-- FORM KONFIRMASI PEMBAYARAN --}}
              @if($p->status === 'Menunggu_Pembayaran')
              <form action="{{ route('admin.konfirmasiPembayaran', $p->id) }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-warning btn-sm rounded-pill px-3 fw-bold shadow-sm">
                  <i class="fas fa-money-bill-wave me-1"></i> Konfirmasi Bayar
                </button>
              </form>

              {{-- FORM KONFIRMASI PENGEMBALIAN --}}
              @elseif($p->status === 'Menunggu_Konfirmasi')
              <form action="{{ route('admin.konfirmasiPengembalian', $p->id) }}" method="POST" class="confirm-return-form d-inline">
                @csrf
                <button type="submit" 
                        class="btn btn-success btn-sm rounded-pill px-3 fw-bold shadow-sm btn-confirm-kembali"
                        data-nama="{{ $p->user->nama }}"
                        data-judul="{{ $p->buku->judul }}">
                  <i class="fas fa-check-circle me-1"></i> Konfirmasi Balik
                </button>
              </form>
              @endif
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="8" class="py-5">
              <div class="empty-state">
                <i class="fas fa-clipboard-check mb-3"></i>
                <h5 class="text-light">Semua Pekerjaan Selesai!</h5>
                <p class="text-muted">Tidak ada peminjaman yang menunggu konfirmasi.</p>
              </div>
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

</div>

@include('template.footer')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.5.5/dist/sweetalert2.all.min.js"></script>

document.addEventListener('DOMContentLoaded', function () {
    const returnForms = document.querySelectorAll('.confirm-return-form');
    
    returnForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault(); // Menahan form agar tidak langsung lompat
            
            const btn = form.querySelector('.btn-confirm-kembali');
            const nama = btn.getAttribute('data-nama');
            const judul = btn.getAttribute('data-judul');

            Swal.fire({
                title: 'Konfirmasi Pengembalian?',
                html: `Konfirmasi pengembalian buku:<br><b>${judul}</b><br>Oleh: <b>${nama}</b>`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#16a34a',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Konfirmasi!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Gunakan cara manual ini jika form.submit() biasa gagal
                    form.submit();
                }
            });
        });
    });
});
</body>
</html>