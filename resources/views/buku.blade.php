<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <title>Perpustakaan Digital</title>

    <style>
        body {
            background-color: #76153C !important;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .book-card {
            border-radius: 15px;
            overflow: hidden;
            background: #ffffff;
            box-shadow: 0 8px 20px rgba(0,0,0,0.25);
            transition: 0.3s ease;
        }

        .book-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(0,0,0,0.35);
        }

        .book-img {
            height: 170px;
            width: 130px;
            object-fit: cover;
            border-radius: 10px;
        }

        .book-title {
            font-size: 1.2rem;
            font-weight: bold;
            color: #333;
        }

        .btn-return {
            background: linear-gradient(90deg, #5A0E24, #BF124D);
            border: none;
            color: white;
            padding: 8px 18px;
            border-radius: 8px;
            transition: 0.3s;
        }

        .btn-return:hover {
            background: linear-gradient(90deg, #BF124D, #5A0E24);
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.25);
        }

        .status-badge {
            font-size: 0.85rem;
            padding: 6px 12px;
            border-radius: 8px;
        }

        hr {
            border-top: 2px solid #eee;
        }

    </style>
</head>

<body>

@include('template.nav')

<div class="container mt-5">

    <h3 class="text-light fw-bold mb-3">📚 Buku yang dipinjam</h3>

    @if (Session::has('status'))
        <div id="alert-status" class="alert alert-success text-center mt-3">
            {{ Session::get('status') }}
        </div>
    @endif

    <hr class="bg-light">

    @php 
        $adaBelumDikembalikan = false;
    @endphp

    @foreach ($peminjaman as $item)
        @if (in_array($item->status, ['Dipinjam', 'Menunggu_Konfirmasi']))

        @php 
            $adaBelumDikembalikan = true;
        @endphp

        <div class="book-card p-4 mt-4">
            <div class="row g-4">

                <!-- FOTO BUKU -->
                <div class="col-md-3 d-flex justify-content-center align-items-center">
                    <img src="{{ asset($item->buku->foto) }}" class="book-img shadow-sm" alt="">
                </div>

                <!-- DETAIL BUKU -->
                <div class="col-md-6">
                    <h5 class="book-title">{{ $item->buku->judul }}</h5>
                    <p class="mb-1"><b>Penulis:</b> {{ $item->buku->penulis }}</p>
                    <p class="mb-1"><b>Penerbit:</b> {{ $item->buku->penerbit }}</p>
                    <p class="mb-1"><b>Durasi Pinjam:</b> {{ $item->durasi }} Hari</p>
                    <p class="mb-1">
                        <b>Tanggal Pinjam:</b> {{ $item->tanggal_peminjaman->format('d-m-Y') }}
                    </p>
                    <p class="mb-1">
                        <b>Batas Pengembalian:</b> {{ $item->tanggal_jatuh_tempo->format('d-m-Y') }}
                    </p>

                    <hr>

                    @if ($item->status == 'Dipinjam')
    <span class="status-badge bg-warning text-dark">
        Status: Dipinjam
    </span>
@elseif ($item->status == 'Menunggu_Konfirmasi')
    <span class="status-badge bg-secondary text-light">
        Status: Menunggu Konfirmasi
    </span>
@else
    <span class="status-badge bg-success text-dark">
        Status: Dikembalikan
    </span>
@endif
                </div>

                <!-- BUTTON -->
<div class="col-md-3 d-flex flex-column justify-content-center text-center">
    @if($item->status == 'Menunggu_Konfirmasi')
        <button class="btn btn-sm btn-secondary mt-2" disabled>
            <i class="fas fa-check-circle"></i> Kembalikan Buku
        </button>
    @elseif($item->status == 'Dipinjam')
        <a href="{{ route('kembalikan', $item->id) }}" class="btn btn-sm btn-return mt-2">
            <i class="fas fa-check-circle"></i> Kembalikan Buku
        </a>
    @else
        <span class="text-muted">Buku sudah dikembalikan</span>
    @endif
</div>

            </div>
        </div>

        @endif
    @endforeach

    @if (!$adaBelumDikembalikan)
        <div class="text-center text-light mt-4 fs-6">
            Belum ada buku yang sedang dipinjam.
        </div>
    @endif

</div>

<script>
    setTimeout(() => {
        const alertBox = document.getElementById('alert-status');
        if (alertBox) {
            alertBox.style.opacity = "0";
            alertBox.style.transition = "0.5s";
            setTimeout(() => alertBox.remove(), 300);
        }
    }, 3000);
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
