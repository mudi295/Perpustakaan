<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manajemen Peminjaman - Admin</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- SweetAlert2 -->
  <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.5.5/dist/sweetalert2.min.css" rel="stylesheet">
  <!-- Font Awesome -->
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
      background:
        radial-gradient(circle at top, #FFBEDC 0, #76153C 40%, #05030A 100%);
      color: #E5E7EB;
    }

    .page-wrapper {
      padding-top: 90px;
      padding-bottom: 40px;
    }

    /* HEADER */
    .page-header {
      margin-bottom: 20px;
      padding: 14px 18px;
      border-radius: 20px;
      background: radial-gradient(circle at top left,
                  rgba(248, 113, 181, 0.18),
                  rgba(15, 23, 42, 0.95));
      border: 1px solid rgba(248, 113, 181, 0.28);
      box-shadow: 0 18px 40px rgba(0, 0, 0, 0.7);
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
    }

    .page-header-title h1 {
      font-size: 1.4rem;
      font-weight: 700;
      letter-spacing: 0.16em;
      text-transform: uppercase;
      margin-bottom: 4px;
      color: #F9A8D4;
    }

    .page-header-title p {
      margin: 0;
      font-size: 0.86rem;
      color: #D1D5DB;
    }

    .page-header-pill {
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

    .page-header-pill i {
      color: #FBBF24;
    }

    /* ALERT STATUS */
    #alert-status {
      border-radius: 999px;
      border: 1px solid rgba(34,197,94,0.5);
      background: rgba(22,163,74,0.15);
      color: #BBF7D0;
      font-size: 0.85rem;
      box-shadow: 0 10px 30px rgba(0,0,0,0.7);
      backdrop-filter: blur(6px);
    }

    /* TABLE WRAPPER */
    .table-wrapper {
      border-radius: 18px;
      overflow: hidden;
      background: radial-gradient(circle at top,
                  rgba(15,23,42,0.98),
                  rgba(3,7,18,1));
      border: 1px solid rgba(148, 163, 184, 0.4);
      box-shadow:
        0 18px 45px rgba(0,0,0,0.85),
        0 0 0 1px rgba(15,23,42, 0.9);
      margin-top: 10px;
    }

    table {
      margin-bottom: 0;
      color: #E5E7EB;
    }

    thead {
      background: linear-gradient(90deg, #5A0E24, #BF124D);
    }

    thead th {
      border-bottom: 1px solid rgba(249,250,251,0.25);
      font-size: 0.82rem;
      text-transform: uppercase;
      letter-spacing: 0.12em;
      white-space: nowrap;
    }

    tbody tr:nth-child(even) {
      background-color: rgba(175, 175, 175, 0.9);
    }

    tbody tr:nth-child(odd) {
      background-color: rgba(255, 238, 238, 0.96);
    }

    tbody tr:hover {
      background: linear-gradient(90deg, #BF124D, #5A0E24);
      color: #fff;
    }

    td, th {
      vertical-align: middle;
      font-size: 0.9rem;
    }

    /* BADGE STATUS */
    .badge-status-wait {
      background: rgb(187, 150, 2);
      color: #ffffff;
      border-radius: 999px;
      padding: 6px 10px;
      font-size: 0.75rem;
      border: 1px solid rgba(250,204,21,0.6);
    }

    .badge-status-done {
      background: rgba(34,197,94,0.2);
      color: #4ade80;
      border-radius: 999px;
      padding: 6px 10px;
      font-size: 0.75rem;
      border: 1px solid rgba(34,197,94,0.6);
    }

    /* BUTTON AKSI */
    .btn-confirm-kembali {
      border-radius: 999px;
      padding: 5px 12px;
      font-size: 0.8rem;
      background: linear-gradient(90deg, #16a34a, #22c55e);
      border: none;
      color: #f9fafb;
      font-weight: 600;
      box-shadow: 0 10px 25px rgba(0,0,0,0.6);
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }

    .btn-confirm-kembali:hover {
      filter: brightness(1.05);
      transform: translateY(-1px);
    }

    .empty-state {
      padding: 32px 16px;
      text-align: center;
      color: #e5e7eb;
    }

    .empty-state i {
      font-size: 2.2rem;
      margin-bottom: 8px;
      color: #F9A8D4;
    }

    /* SUMMARY CARDS */
    .summary-cards {
      margin-top: 20px;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 16px;
    }

    .summary-card {
      border-radius: 16px;
      padding: 16px 18px;
      background: linear-gradient(180deg, rgba(15,23,42,0.98), rgba(3,7,18,0.95));
      border: 1px solid rgba(148, 163, 184, 0.4);
      box-shadow: 0 16px 40px rgba(0,0,0,0.8);
    }

    .summary-card h4 {
      font-size: 1rem;
      margin-bottom: 6px;
      color: #F9A8D4;
    }

    .summary-card .subtitle {
      font-size: 0.8rem;
      color: #9CA3AF;
      margin-bottom: 10px;
    }

    .summary-card .count {
      font-size: 1.4rem;
      font-weight: 700;
      color: #E5E7EB;
      margin-bottom: 10px;
    }

    .mini-list {
      max-height: 220px;
      overflow-y: auto;
      padding-right: 6px;
    }

    .mini-item {
      display: grid;
      grid-template-columns: 1fr auto;
      gap: 6px;
      padding: 8px 0;
      border-bottom: 1px dashed rgba(148, 163, 184, 0.4);
      font-size: 0.8rem;
    }

    .mini-item:last-child {
      border-bottom: none;
    }

    .mini-item strong {
      color: #F3F4F6;
    }

    .mini-dates {
      text-align: right;
      font-size: 0.75rem;
      color: #9CA3AF;
    }

    @media (max-width: 768px) {
      .page-header {
        flex-direction: column;
        align-items: flex-start;
      }

      thead th {
        font-size: 0.75rem;
      }

      tbody td {
        font-size: 0.82rem;
      }

      .summary-cards {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>

  @include('template.nav')

  <div class="container page-wrapper">

    {{-- HEADER --}}
    <div class="page-header">
      <div class="page-header-title">
        <h1>Kontrol Peminjaman</h1>
        <p>Kelola dan konfirmasi peminjaman serta pengembalian buku.</p>
      </div>
      <div class="page-header-pill">
        <i class="fas fa-book-reader"></i>
        <span>Total Peminjaman: <strong>{{ $peminjaman->count() }}</strong></span>
      </div>
    </div>

    {{-- ALERT STATUS --}}
    @if(session('status'))
      <div id="alert-status" class="alert text-center mb-3">
        {{ session('status') }}
      </div>
    @endif

    {{-- KONTEN PEMINJAMAN --}}
    @if($peminjaman->isEmpty())
      <div class="table-wrapper">
        <div class="empty-state">
          <i class="fas fa-inbox"></i>
          <h5 class="mb-1">Tidak ada peminjaman buku saat ini</h5>
          <p class="mb-0 text-muted" style="font-size:0.9rem;">
            Semua buku telah dikembalikan atau belum ada permintaan peminjaman baru.
          </p>
        </div>
      </div>
    @else
      <div class="table-wrapper">
        <div class="table-responsive">
          <table class="table align-middle mb-0">
            <thead>
              <tr>
                <th class="text-light">No</th>
                <th class="text-light">Nama Pengguna</th>
                <th class="text-light">Judul Buku</th>
                <th class="text-light">Tanggal Pinjam</th>
                <th class="text-light">Tanggal Kembali (Rencana)</th>
                <th class="text-light">Tanggal Kembali (Realisasi)</th>
                <th class="text-light">Status</th>
                <th class="text-center text-light">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @foreach($peminjaman as $p)
                <tr>
                  <td>{{ $loop->iteration }}</td>
                  <td class="text-center">{{ $p->user->nama }}</td>
                  <td class="text-center">{{ $p->buku->judul }}</td>
                  <td class="text-center">{{ optional($p->tanggal_peminjaman)->format('d-m-Y') }}</td>
                  {{-- GANTI nama kolom rencana jika beda --}}
                  <td class="text-center">{{ optional($p->tanggal_jatuh_tempo)->format('d-m-Y') }}</td>
                  <td class="text-center">{{ optional($p->tanggal_pengembalian)->format('d-m-Y') }}</td>
                  <td>
                    @if($p->status == 'Menunggu_Konfirmasi')
                      <span class="badge-status-wait">
                        <i class="fas fa-hourglass-half me"></i>
                      </span>
                    @else
                      <span class="badge-status-done">
                        <i class="fas fa-check-circle "></i>
                      </span>
                    @endif
                  </td>
                  <td class="text-center">
                    @if($p->status == 'Menunggu_Konfirmasi')
                      {{-- FORM PUNYA KELAS UNTUK DI-INTERCEPT JS --}}
                      <form action="{{ route('admin.konfirmasi', $p->id) }}" method="POST" class="d-inline confirm-return-form" enctype="multipart/form-data">
                        @csrf
                        @method('POST')
                        <button
                          type="submit"
                          class="btn-confirm-kembali"
                          data-nama="{{ $p->user->nama }}"
                          data-judul="{{ $p->buku->judul }}"
                        >
                          <i class="fas fa-check-circle"></i>
                          <span>Konfirmasi</span>
                        </button>
                      </form>
                    @else
                      <span class="text-muted" style="font-size:0.8rem;">Tidak ada aksi</span>
                    @endif
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    @endif

    {{-- CARD LIVE & RIWAYAT DI BAWAH TABEL --}}
    @php
      use App\Models\peminjaman;
      // peminjaman aktif
      $live = peminjaman::where('status', 'Dipinjam')->latest()->get();
      $liveCount = $live->count();

      // riwayat dikembalikan
      $history = peminjaman::where('status', 'Dikembalikan')->latest()->get();
      $historyCount = $history->count();
    @endphp

    <div class="summary-cards">
      {{-- LIVE PEMINJAMAN --}}
      <div class="summary-card">
        <h4><i class="fas fa-broadcast-tower me-1"></i> Live Peminjaman Buku</h4>
        <div class="subtitle">Daftar buku yang sedang dipinjam.</div>
        <div class="count">{{ $liveCount }} buku</div>

        <div class="mini-list">
          @forelse($live as $data)
            <div class="mini-item">
              <div>
                <strong>{{ \Illuminate\Support\Str::limit($data->buku->judul, 40) }}</strong>
                <div class="text-muted small">{{ $data->user->nama }}</div>
                <div class="text-muted small">
                  Pinjam: {{ optional($data->tanggal_peminjaman)->format('d-m-Y') }}<br>
                  Kembali (rencana): {{ optional($data->tanggal_jatuh_tempo)->format('d-m-Y') }}
                </div>
              </div>
              <div class="mini-dates">
                {{-- bisa juga kasih info telat/lebih cepat di sini --}}
              </div>
            </div>
          @empty
            <div class="text-muted small">Tidak ada peminjaman aktif.</div>
          @endforelse
        </div>
      </div>

      {{-- RIWAYAT PENGEMBALIAN --}}
      <div class="summary-card">
        <h4><i class="fas fa-history me-1"></i> Riwayat Pengembalian</h4>
        <div class="subtitle">Buku yang sudah dikembalikan.</div>
        <div class="count">{{ $historyCount }} buku</div>

        <div class="mini-list">
          @forelse($history as $data)
            <div class="mini-item">
              <div>
                <strong>{{ \Illuminate\Support\Str::limit($data->buku->judul, 40) }}</strong>
                <div class="text-muted small">{{ $data->user->nama }}</div>
                <div class="text-muted small">
                  Pinjam: {{ optional($data->tanggal_peminjaman)->format('d-m-Y') }}<br>
                  Kembali (rencana): {{ optional($data->tanggal_jatuh_tempo)->format('d-m-Y') }}<br>
                  Kembali (realtime): {{ optional($data->tanggal_pengembalian)->format('d-m-Y') }}
                </div>
              </div>
              <div class="mini-dates">
                @if($data->tanggal_pengembalian && $data->tanggal_jatuh_tempo)
                  @php
                    $selisih = $data->tanggal_pengembalian->diffInDays($data->tanggal_jatuh_tempo, false);
                  @endphp
                  @if($selisih < 0)
                    <span class="text-danger">Telat {{ abs($selisih) }} hari</span>
                  @elseif($selisih > 0)
                    <span class="text-success">Lebih cepat {{ $selisih }} hari</span>
                  @else
                    <span class="text-info">Tepat waktu</span>
                  @endif
                @endif
              </div>
            </div>
          @empty
            <div class="text-muted small">Belum ada riwayat pengembalian.</div>
          @endforelse
        </div>
      </div>
    </div>

  </div>
@include('template.footer')
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.5.5/dist/sweetalert2.all.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // Auto fade alert status (atas)
    setTimeout(() => {
      const alertBox = document.getElementById('alert-status');
      if (alertBox) {
        alertBox.style.transition = "opacity 0.5s ease, transform 0.5s ease";
        alertBox.style.opacity = "0";
        alertBox.style.transform = "translateY(-4px)";
        setTimeout(() => alertBox.remove(), 400);
      }
    }, 3000);

    // Intercept submit form untuk SweetAlert konfirmasi
    document.addEventListener('DOMContentLoaded', function () {
      const forms = document.querySelectorAll('.confirm-return-form');

      forms.forEach(form => {
        form.addEventListener('submit', function (e) {
          e.preventDefault(); // cegah submit langsung

          const btn = form.querySelector('.btn-confirm-kembali');
          const nama  = btn.getAttribute('data-nama');
          const judul = btn.getAttribute('data-judul');

          Swal.fire({
            title: 'Konfirmasi pengembalian?',
            html: `
              <div style="font-size:0.95rem; text-align:left;">
                <p class="mb-1">Pengguna: <strong>${$p->user->nama}</strong></p>
                <p class="mb-0">Buku: <strong>${$p->buku->judul}</strong></p>
              </div>
            `,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, konfirmasi',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            background: '#020617',
            color: '#e5e7eb',
            customClass: {
              popup: 'rounded-4',
              confirmButton: 'swal2-confirm-custom',
              cancelButton: 'swal2-cancel-custom'
            },
            buttonsStyling: false
          }).then((result) => {
            if (result.isConfirmed) {
              form.submit(); // submit beneran ke route admin.kembalikan
            }
          });
        });
      });
    });
  </script>

  <style>
    .swal2-confirm-custom {
      border-radius: 999px !important;
      background: linear-gradient(90deg, #22c55e, #16a34a) !important;
      border: none !important;
      color: #f9fafb !important;
      padding: 8px 18px !important;
      font-weight: 600 !important;
      margin: 0 4px !important;
    }

    .swal2-cancel-custom {
      border-radius: 999px !important;
      background: transparent !important;
      border: 1px solid #64748b !important;
      color: #e5e7eb !important;
      padding: 8px 18px !important;
      font-weight: 500 !important;
      margin: 0 4px !important;
    }

    .swal2-popup {
      box-shadow: 0 20px 45px rgba(15,23,42,0.9) !important;
    }
  </style>

</body>
</html>
