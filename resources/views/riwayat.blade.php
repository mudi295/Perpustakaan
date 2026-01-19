<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Riwayat Peminjaman - Perpustakaan Digital</title>
 <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
:root{
    --primary:#BF124D;
    --soft-pink:#F472B6;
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
    padding:6px 16px;
    border-radius:999px;
    font-size:.75rem;
    font-weight:600;
    background:rgba(34,197,94,.18);
    color:#22c55e;
    border:1px solid rgba(34,197,94,.45);
}

/* ================= EMPTY STATE ================= */
.empty-state{
    margin-top:70px;
    padding:48px 24px;
    border-radius:24px;
    background:linear-gradient(180deg,rgba(15,23,42,.95),rgba(3,7,18,.92));
    border:1px solid rgba(248,113,181,.25);
    box-shadow:0 25px 55px rgba(0,0,0,.85);
    text-align:center;
}

.empty-state h5{
    font-weight:700;
    margin-bottom:8px;
    color:#FDF2F8;
}

.empty-state p{
    font-size:.9rem;
    color:#CBD5E1;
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

<div class="container mt-5">

<!-- ===== HEADER ===== -->
<div class="section-header">
    <div class="section-title">Riwayat Peminjaman</div>
    <div class="section-subtitle">
        Daftar buku yang telah Anda kembalikan
    </div>
    <div class="section-line"></div>
</div>

@if (Session::has('status'))
<div id="alert-status" class="alert alert-success text-center">
    {{ Session::get('status') }}
</div>
@endif

@php $adaBukuDikembalikan=false; @endphp

@foreach ($peminjaman as $item)
@if ($item->status=='Dikembalikan')
@php $adaBukuDikembalikan=true; @endphp

<div class="book-card">
<div class="row g-4 align-items-center">

<div class="col-md-3 text-center">
    <img src="{{ asset($item->buku->foto) }}" class="book-img">
</div>

<div class="col-md-6">
    <div class="book-title">{{ $item->buku->judul }}</div>
    <div class="book-meta mt-2">
        <div>Penulis : {{ $item->buku->penulis }}</div>
        <div>Penerbit : {{ $item->buku->penerbit }}</div>
        <div>Durasi : {{ $item->durasi }} Hari</div>
        <div>Pinjam : {{ $item->tanggal_peminjaman->format('d-m-Y') }}</div>
        <div>Dikembalikan : {{ $item->tanggal_pengembalian->format('d-m-Y') }}</div>
    </div>

    <div class="mt-3">
        <span class="status-badge">Dikembalikan</span>
    </div>
</div>



</div>
</div>

@endif
@endforeach

@if(!$adaBukuDikembalikan)
<div class="empty-state">
    <h5>Belum Ada Riwayat</h5>
    <p>Anda belum mengembalikan buku apa pun.</p>
</div>
@endif

</div>
@include('template.footer')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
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
