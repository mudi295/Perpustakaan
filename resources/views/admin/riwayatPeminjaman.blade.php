<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Peminjaman - Admin</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>

    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f9;
        }

        .page-header {
            margin: 20px 0;
            text-align: center;
            color: #ffffff;
        }

        .page-header h1 {
            font-weight: 700;
            font-size: 2rem;
            letter-spacing: 1px;
        }

        .page-header p {
            font-size: 1rem;
            color: #eeeeee;
        }

        .page-status h5 {
            font-weight: 700;
            font-size: 1rem;
            letter-spacing: 1px;
            box-shadow: rgba(0, 0, 0, 0.1);
        }

        /* Card Styling */
        .card-custom {
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            margin-bottom: 15px;
            background-color: #ffffff;
        }

        .card-custom:hover {
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
        }

        .card-body {
            padding: 20px;
        }

        .badge-status {
            font-size: 0.85rem;
            padding: 6px 12px;
            border-radius: 20px;
        }

        .btn-action {
            font-size: 0.9rem;
            padding: 8px 15px;
            border-radius: 5px;
            transition: 0.3s;
        }

        .btn-action:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        /* Responsive Grid */
        @media (max-width: 768px) {
            .card-custom {
                margin-bottom: 10px;
            }
        }

    </style>
</head>
<body>

@include('template.nav')

<div class="container mt-4">
    <div class="page-header text-center py-4 mb-5 rounded" style="background: linear-gradient(90deg, #5A0E24, #BF124D);">
        <h1>Riwayat Peminjaman</h1>
        <p>Kelola riwayat buku perpustakaan digital</p>
    </div>

    @if(session('status'))
        <div id="alert-status" class="alert alert-success text-center mb-3">
            {{ session('status') }}
        </div>
    @endif

    <!-- Buku yang Dipinjam -->
    <div class="mb-4 page-status">
        <h5 class="text-dark mb-5 text-center card shadow justify-content-center">Buku yang Dipinjam</h5>
        @if($peminjamanDipinjam->isEmpty())
            <div class="alert alert-info text-center">
                Tidak ada buku yang dipinjam saat ini.
            </div>
        @else
            <div class="row">
                @foreach($peminjamanDipinjam as $p)
                    <div class="col-md-4 mb-3">
                        <div class="card card-custom">
                            <div class="card-body">
                                <h5 class="card-title">{{ $p->buku->judul }}</h5>
                                <p class="card-text"><b>Nama Pengguna:</b> {{ $p->user->nama }}</p>
                                <p class="card-text"><b>Tanggal Pinjam:</b> {{ $p->tanggal_peminjaman->format('d-m-Y') }}</p>
                                <p class="card-text"><b>Batas Pengembalian:</b> {{ $p->tanggal_pengembalian->format('d-m-Y') }}</p>
                                <div class="badge-status bg-warning text-dark">Dipinjam</div>
                                <div class="mt-3">
                                    @if($p->status == 'Dipinjam')
                                        <form action="{{ route('admin.kembalikan', $p->id) }}" method="POST">
                                            @csrf
                                            
                                        </form>
                                    @else
                                        <span class="text-muted">Sudah dikembalikan</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Buku yang Sudah Dikembalikan -->
    <div class="mb-4 page-status">
        <h5 class="text-dark mb-5 text-center card">Buku yang Sudah Dikembalikan</h5>
        @if($peminjamanDikembalikan->isEmpty())
            <div class="alert alert-info text-center">
                Tidak ada buku yang sudah dikembalikan.
            </div>
        @else
            <div class="row">
                @foreach($peminjamanDikembalikan as $p)
                    <div class="col-md-4 mb-3">
                        <div class="card card-custom">
                            <div class="card-body">
                                <h5 class="card-title">{{ $p->buku->judul }}</h5>
                                <p class="card-text"><b>Nama Pengguna:</b> {{ $p->user->nama }}</p>
                                <p class="card-text"><b>Tanggal Pinjam:</b> {{ $p->tanggal_peminjaman->format('d-m-Y') }}</p>
                                <p class="card-text"><b>Tanggal Kembali:</b> {{ $p->tanggal_pengembalian->format('d-m-Y') }}</p>
                                <div class="badge-status bg-success text-light">Dikembalikan</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
