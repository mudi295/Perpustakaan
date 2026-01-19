<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manajemen Buku - Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>

<style>
body{
  background:radial-gradient(circle at top,#FFBEDC 0,#76153C 40%,#05030A 100%);
  color:#E5E7EB;
  font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;
}
.page-wrapper{padding:90px 0 40px}
.card-dark{
  background:rgba(15,23,42,.95);
  border-radius:18px;
  border:1px solid rgba(148,163,184,.3);
  box-shadow:0 18px 40px rgba(0,0,0,.8);
}
.page-title{
  letter-spacing:.12em;
  text-transform:uppercase;
  color:#F9A8D4;
  font-weight:700;
}
.search-input{
  background:rgba(15,23,42,.9);
  border:1px solid rgba(148,163,184,.4);
  color:#fff;
  border-radius:12px;
}
thead th{
  font-size:.75rem;
  text-transform:uppercase;
  color:#9CA3AF;
}
tbody tr:hover{background:rgba(191,18,77,.12)}
.book-thumb{
  width:45px;height:65px;
  object-fit:cover;
  border-radius:6px;
  cursor:pointer;
}
/* ===============================
   MOBILE RESPONSIVE FIX (AMAN)
   =============================== */
@media (max-width: 576px){

  /* SAFE AREA */
  .page-wrapper{
    padding:80px 14px 30px;
  }

  /* HEADER STACK */
  .page-title{
    font-size:0.9rem;
  }

  .card-dark.d-flex{
    flex-direction:column;
    align-items:flex-start !important;
    gap:10px;
  }

  .card-dark .btn{
    width:100%;
    text-align:center;
  }

  /* SEARCH */
  .search-input{
    font-size:0.85rem;
  }

  /* TABLE */
  .table-responsive{
    border-radius:14px;
    overflow-x:auto;
  }

  table th, table td{
    white-space:nowrap;
    font-size:0.75rem;
    padding:8px;
  }

  /* THUMBNAIL */
  .book-thumb{
    width:38px;
    height:55px;
  }

  /* AKSI BUTTON */
  td.text-center{
    display:flex;
    gap:6px;
    justify-content:center;
  }

  td.text-center .btn{
    padding:4px 8px;
  }

  /* MODAL */
  .modal-dialog{
    margin:12px;
  }

  .modal-body label{
    font-size:0.8rem;
  }

  .modal-body input,
  .modal-body select{
    font-size:0.85rem;
  }

}


</style>
</head>

<body>
@include('template.nav')

{{-- MODAL ALERT SUCCESS --}}
@if(session('success'))
<div class="modal fade" id="successModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content bg-dark text-light rounded-4 shadow-lg">
      <div class="modal-body text-center py-4">

        <div class="mb-3">
          <i class="fas fa-circle-check fa-3x text-success"></i>
        </div>

        <h5 class="fw-bold mb-1">Berhasil</h5>
        <p class="mb-0 text-muted">
          {{ session('success') }}
        </p>

      </div>
    </div>
  </div>
</div>
@endif



<div class="container page-wrapper">

{{-- HEADER --}}
<div class="card-dark p-3 mb-3 d-flex justify-content-between align-items-center">
  <div>
    <div class="page-title">Manajemen Buku</div>
    <small class="text-muted">Kelola data buku perpustakaan</small>
  </div>

  <button style="background: #76153C;" class="btn btn-danger rounded-pill px-4"
          data-bs-toggle="modal"
          data-bs-target="#addBookModal">
    <i class="fas fa-plus me-1"></i> Tambah Buku
  </button>
</div>

{{-- SEARCH --}}
<div class="mb-3 col-md-6">
  <input type="text" id="searchBook" class="form-control search-input"
         placeholder="Cari judul, penulis, penerbit...">
</div>

{{-- TABLE --}}
<div class="card-dark p-3">
<div class="table-responsive">
<table class="table text-light align-middle mb-0">
<thead>
<tr>
<th>No</th>
<th>Foto</th>
<th>Judul</th>
<th>Penulis</th>
<th>Penerbit</th>
<th>Tahun</th>
<th>Kategori</th>
<th>Stok</th>
<th class="text-center">Aksi</th>
</tr>
</thead>

<tbody>
@foreach($bukus as $b)
<tr>
<td>{{ $loop->iteration }}</td>

<td>
@if($b->foto)
<img src="{{ asset($b->foto) }}" class="book-thumb"
     data-bs-toggle="modal" data-bs-target="#preview{{ $b->id }}">
@else
<span class="text-muted small">Kosong</span>
@endif
</td>

<td>{{ $b->judul }}</td>
<td>{{ $b->penulis }}</td>
<td>{{ $b->penerbit }}</td>
<td>{{ $b->tahun_terbit }}</td>
<td>{{ $b->kategori->nama ?? '-' }}</td>
<td><span class="badge bg-success">{{ $b->stok }}</span></td>

<td class="text-center">
<button class="btn btn-sm btn-warning"
        data-bs-toggle="modal"
        data-bs-target="#edit{{ $b->id }}">
<i class="fas fa-edit"></i>
</button>

<button class="btn btn-sm btn-danger"
        data-bs-toggle="modal"
        data-bs-target="#delete{{ $b->id }}">
<i class="fas fa-trash"></i>
</button>
</td>
</tr>

{{-- PREVIEW FOTO --}}
@if($b->foto)
<div class="modal fade" id="preview{{ $b->id }}">
<div class="modal-dialog modal-lg modal-dialog-centered">
<div class="modal-content bg-dark text-light">
<div class="modal-body text-center">
<img src="{{ asset($b->foto) }}" class="img-fluid rounded">
</div>
</div>
</div>
</div>
@endif

{{-- MODAL EDIT --}}
<div class="modal fade" id="edit{{ $b->id }}">
<div class="modal-dialog modal-lg modal-dialog-centered">
<div class="modal-content bg-dark text-light">
<form action="{{ route('updateBuku',$b->id) }}"
      method="POST" enctype="multipart/form-data">
@csrf

<div class="modal-header border-0">
<h5 class="text-warning">Edit Buku</h5>
<button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">
<div class="row g-3">
<div class="col-md-6">
<label>Judul</label>
<input name="judul" class="form-control" value="{{ $b->judul }}" required>
</div>

<div class="col-md-6">
<label>Penulis</label>
<input name="penulis" class="form-control" value="{{ $b->penulis }}">
</div>

<div class="col-md-6">
<label>Penerbit</label>
<input name="penerbit" class="form-control" value="{{ $b->penerbit }}">
</div>

<div class="col-md-6">
<label>Keterangan</label>
<input name="keterangan" class="form-control" value="{{ $b->keterangan }}">
</div>

<div class="col-md-3">
<label>Tahun</label>
<input name="tahun_terbit" class="form-control" value="{{ $b->tahun_terbit }}">
</div>

<div class="col-md-3">
<label>Stok</label>
<input name="stok" class="form-control" value="{{ $b->stok }}">
</div>

<div class="col-md-12">
  <label>Kategori</label>
  <select name="kategori" class="form-select" required>
    @foreach($kategori as $k)
      <option value="{{ $k->id }}"
        {{ $b->kategori_id == $k->id ? 'selected' : '' }}>
        {{ $k->nama }}
      </option>
    @endforeach
  </select>
</div>


<div class="col-md-12">
<label>Foto Buku (opsional)</label>
@if($b->foto)
<img src="{{ asset($b->foto) }}" class="d-block mb-2 rounded" width="120">
@endif
<input type="file" name="foto" class="form-control">
<small class="text-muted">Kosongkan jika tidak ingin mengganti foto</small>
</div>
</div>
</div>

<div class="modal-footer border-0">
  <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">
    Batal
  </button>
  <button type="submit" class="btn btn-success">
    Simpan
  </button>
</div>

</form>
</div>
</div>
</div>

{{-- DELETE --}}
<div class="modal fade" id="delete{{ $b->id }}">
<div class="modal-dialog modal-dialog-centered">
<div class="modal-content bg-dark text-light">
<div class="modal-body">
Yakin hapus <b>{{ $b->judul }}</b>?
</div>
<div class="modal-footer border-0">
<button class="btn btn-outline-light" data-bs-dismiss="modal">Batal</button>
<form action="{{ route('deleteBuku',$b->id) }}" method="POST">
@csrf @method('DELETE')
<button class="btn btn-danger">Hapus</button>
</form>
</div>
</div>
</div>
</div>

@endforeach
</tbody>
</table>
</div>
</div>

</div>

{{-- MODAL TAMBAH --}}
<div class="modal fade" id="addBookModal">
<div class="modal-dialog modal-lg modal-dialog-centered">
<div class="modal-content bg-dark text-light">
<form action="{{ route('tambahBuku') }}" method="POST" enctype="multipart/form-data">
@csrf
<div class="modal-header border-0">
<h5 class="text-success">Tambah Buku</h5>
<button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">
<div class="row g-3">
<input name="judul" class="form-control" placeholder="Judul" required autofocus>
<input name="penulis" class="form-control" placeholder="Penulis">
<input name="penerbit" class="form-control" placeholder="Penerbit">
<input name="tahun_terbit" class="form-control" placeholder="Tahun">
<input name="keterangan" class="form-control" placeholder="Keterangan">
<input name="stok" class="form-control" placeholder="Stok">
 {{-- KATEGORI --}}
    <div class="col-md-12">
      <label>Kategori</label>
      <select name="kategori" class="form-select" required>
        <option value="">-- Pilih Kategori --</option>
        @foreach($kategori as $k)
          <option value="{{ $k->id }}">{{ $k->nama }}</option>
        @endforeach
      </select>
    </div>
<input type="file" name="foto" class="form-control">
</div>
</div>

<div class="modal-footer border-0">
<button class="btn btn-outline-light" data-bs-dismiss="modal">Batal</button>
<button class="btn btn-success">Tambah</button>
</div>
</form>
</div>
</div>
</div>

@include('template.footer')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('searchBook').addEventListener('keyup',function(){
const k=this.value.toLowerCase();
document.querySelectorAll('tbody tr').forEach(r=>{
r.style.display=r.innerText.toLowerCase().includes(k)?'':'none';
});
});

 document.addEventListener('DOMContentLoaded', function () {
    const successModal = document.getElementById('successModal');
    if (successModal) {
      const modal = new bootstrap.Modal(successModal);
      modal.show();

      // auto close 2.5 detik
      setTimeout(() => {
        modal.hide();
      }, 2500);
    }
  });
</script>

</body>
</html>
