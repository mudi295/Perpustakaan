<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Perpustakaan Digital</title>

<script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
 <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

<style>
:root{
    --primary:#BF124D;
    --primary-dark:#5A0E24;
    --bg-dark:#0B0710;
}

body{
    min-height:100vh;
    background:
        radial-gradient(circle at top,#FFBEDC 0,#76153C 35%,#05030A 100%);
    font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;
    color:#F8FAFC;
}

/* ================= HEADER ================= */
.section-header{
    text-align:center;
    margin-bottom:36px;
}

.section-title{
    font-size:1.4rem;
    font-weight:800;
    letter-spacing:.2em;
    text-transform:uppercase;
    color:#FDF2F8;
}

.section-subtitle{
    margin-top:6px;
    font-size:.9rem;
    color:#E5E7EB;
}

/* FULL WIDTH LINE INSIDE CONTAINER */
.section-line{
    margin:18px auto 0;
    width:100%;
    height:3px;
    border-radius:999px;
    background:linear-gradient(
        90deg,
        rgba(244,114,182,.15),
        #BF124D,
        #F472B6,
        #BF124D,
        rgba(244,114,182,.15)
    );
}

/* ================= ALERT ================= */
#alert-status{
    border-radius:999px;
    font-size:.85rem;
}

/* ================= EMPTY STATE ================= */
.empty-state{
    margin-top:60px;
    padding:48px 24px;
    border-radius:24px;
    background:linear-gradient(180deg,rgba(15,23,42,.95),rgba(3,7,18,.92));
    border:1px solid rgba(248,113,181,.25);
    box-shadow:0 25px 55px rgba(0,0,0,.85);
    text-align:center;
}

.empty-state h5{
    font-weight:700;
    margin-bottom:6px;
    color:#FDF2F8;
}

.empty-state p{
    font-size:.9rem;
    color:#CBD5E1;
}

/* ================= CARD ================= */
.book-card{
    margin-top:26px;
    padding:26px;
    border-radius:22px;
    background:linear-gradient(180deg,rgba(15,23,42,.97),rgba(3,7,18,.96));
    border:1px solid rgba(248,113,181,.3);
    box-shadow:0 18px 45px rgba(0,0,0,.9);
    transition:.35s ease;
}

.book-card:hover{
    transform:translateY(-6px);
    box-shadow:0 30px 65px rgba(0,0,0,.95);
}

/* ================= IMAGE ================= */
.book-img{
    width:140px;
    height:190px;
    object-fit:cover;
    border-radius:14px;
    box-shadow:0 12px 30px rgba(0,0,0,.75);
}

/* ================= TEXT ================= */
.book-title{
    font-size:1.25rem;
    font-weight:700;
    color:#FBCFE8;
}

.book-meta{
    font-size:.9rem;
    color:#E5E7EB;
}

/* ================= STATUS ================= */
.status-badge{
    padding:6px 14px;
    border-radius:999px;
    font-size:.75rem;
    font-weight:600;
}

.badge-dipinjam{
    background:rgba(250,204,21,.18);
    color:#FACC15;
    border:1px solid rgba(250,204,21,.45);
}

.badge-wait{
    background:rgba(148,163,184,.18);
    color:#E5E7EB;
    border:1px solid rgba(148,163,184,.45);
}

/* ================= BUTTON ================= */
.btn-return{
    background:linear-gradient(90deg,#16a34a,#22c55e);
    border:none;
    color:#f9fafb;
    padding:10px 22px;
    border-radius:999px;
    font-weight:600;
    box-shadow:0 12px 30px rgba(0,0,0,.75);
    transition:.3s;
}

.btn-return:hover{
    transform:translateY(-2px);
    filter:brightness(1.05);
}

.btn-disabled{
    background:transparent;
    border:1px solid #64748b;
    color:#94a3b8;
    padding:10px 22px;
    border-radius:999px;
}

.badge-denda{
    background:rgba(239,68,68,.18);
    color:#F87171;
    border:1px solid rgba(239,68,68,.45);
}


/* ================= RESPONSIVE ================= */
@media(max-width:768px){
    .section-title{
        font-size:1.2rem;
        letter-spacing:.15em;
    }

    .book-img{
        width:120px;
        height:170px;
    }

    .book-card{
        padding:22px;
    }
}
</style>
</head>

<body>

@include('template.nav')
@php
use Carbon\Carbon;
@endphp

<div class="container mt-5">

<!-- ===== HEADER ===== -->
<div class="section-header">
    <div class="section-title">Buku yang Dipinjam</div>
    <div class="section-subtitle">
        Daftar buku yang sedang Anda pinjam saat ini
    </div>
    <div class="section-line"></div>
</div>

@php $adaBelumDikembalikan = $peminjaman->count() > 0; @endphp

@foreach ($peminjaman as $item)

<div class="book-card">
<div class="row g-4 align-items-center">

<!-- ===== FOTO ===== -->
<div class="col-md-3 text-center">
    <img src="{{ asset($item->buku->foto) }}" class="book-img">
</div>

<!-- ===== INFO BUKU ===== -->
<div class="col-md-6">
    <div class="book-title">{{ $item->buku->judul }}</div>

    <div class="book-meta mt-2">
        <div>Penulis : {{ $item->buku->penulis }}</div>
        <div>Penerbit : {{ $item->buku->penerbit }}</div>
        <div>Durasi : {{ $item->durasi }} Hari</div>
        <div>Pinjam : {{ $item->tanggal_peminjaman->format('d-m-Y') }}</div>
        <div>Jatuh Tempo : {{ $item->tanggal_jatuh_tempo->format('d-m-Y') }}</div>
    </div>

    <!-- ===== STATUS ===== -->
    <div class="mt-3">
        @switch($item->status)
            @case('Dipinjam')
                <span class="status-badge badge-dipinjam">Dipinjam</span>
                @break

            @case('Menunggu_Pembayaran')
                <span class="status-badge badge-denda">Terlambat</span>
                @break

            @case('Menunggu_Konfirmasi')
                <span class="status-badge badge-wait">Menunggu Konfirmasi</span>
                @break
        @endswitch
    </div>
</div>

<!-- ===== DENDA & AKSI ===== -->
<div class="col-md-3 text-center">

    <div style="margin-bottom:2.5rem">
        <strong>Denda:</strong><br>

        @if($item->denda > 0)
            <span class="text-danger fw-bold">
                Rp {{ number_format($item->denda,0,',','.') }}
            </span>
            <div class="text-warning small">
                (Telat {{ $item->hari_telat }} hari)
            </div>
        @else
            <span class="text-success fw-bold">Rp 0</span>
        @endif
    </div>

    <!-- ===== TOMBOL ===== -->
    @if($item->status === 'Dipinjam' && $item->denda == 0)
        <a href="{{ route('kembalikan',$item->id) }}" class="btn btn-return">
            Kembalikan Buku
        </a>

    @elseif($item->status === 'Menunggu_Pembayaran')
        <button class="btn btn-disabled" disabled>
            Bayar Denda ke Admin
        </button>

    @else
        <button class="btn btn-disabled" disabled>
            Menunggu Konfirmasi
        </button>
    @endif

</div>

</div>
</div>

@endforeach


@if(!$adaBelumDikembalikan)
<div class="empty-state">
    <h5>Tidak Ada Buku Dipinjam</h5>
    <p>Semua buku telah dikembalikan atau belum ada peminjaman aktif.</p>
</div>
@endif
</div>
@include('template.footer')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
 Pusher.logToConsole = false;

const pusher = new Pusher(
    "{{ config('broadcasting.connections.pusher.key') }}",
    {
        cluster: "{{ config('broadcasting.connections.pusher.options.cluster') }}",
        forceTLS: true
    }
);

const userId = {{ auth()->id() }};
const channel = pusher.subscribe('user.' + userId);

channel.bind('peminjaman.updated', function(data) {
    Swal.fire({
        icon: 'success',
        title: 'Status Peminjaman',
        text: data.message,
        confirmButtonText: 'OK',
        background: '#0B0710',
        color: '#FDF2F8',
        confirmButtonColor: '#BF124D'
    });
});
setTimeout(()=>{
const alert=document.getElementById('alert-status');
if(alert){
alert.style.opacity="0";
alert.style.transition=".5s";
setTimeout(()=>alert.remove(),300);
}
},3000);
</script>

</body>
</html>
