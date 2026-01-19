<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manajemen User - Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>

<style>
body{
  background:radial-gradient(circle at top,#FFBEDC 0,#76153C 40%,#05030A 100%);
  color:#E5E7EB;
  font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;
}

.page-wrapper{
  padding:90px 0 40px;
}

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

tbody tr:hover{
  background:rgba(191,18,77,.12);
}

/* ===============================
   MOBILE RESPONSIVE (DISAMAIN)
   =============================== */
@media (max-width:576px){

  .page-wrapper{
    padding:80px 14px 30px;
  }

  /* HEADER */
  .card-dark.d-flex{
    flex-direction:column;
    align-items:flex-start !important;
    gap:10px;
  }

  .page-title{
    font-size:.9rem;
  }

  .card-dark .btn{
    width:100%;
    text-align:center;
  }

  /* SEARCH */
  .search-input{
    font-size:.85rem;
  }

  /* TABLE */
  .table-responsive{
    border-radius:14px;
    overflow-x:auto;
  }

  table th, table td{
    white-space:nowrap;
    font-size:.75rem;
    padding:8px;
  }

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

  .modal-body input,
  .modal-body select{
    font-size:.85rem;
  }
}
</style>

</head>

<body>
@include('template.nav')

{{-- SUCCESS MODAL --}}
@if(session('success'))
<div class="modal fade" id="successModal">
<div class="modal-dialog modal-dialog-centered">
<div class="modal-content bg-dark text-light">
<div class="modal-body text-center py-4">
<i class="fas fa-circle-check fa-3x text-success mb-3"></i>
<h6 class="fw-bold">Berhasil</h6>
<p class="text-muted mb-0">{{ session('success') }}</p>
</div>
</div>
</div>
</div>
@endif

<div class="container page-wrapper">

{{-- HEADER --}}
<div class="card-dark p-3 mb-3 d-flex justify-content-between align-items-center">
  <div>
    <div class="page-title">Manajemen User</div>
    <small class="text-muted">Kelola akun pengguna sistem</small>
  </div>

  <button style="background: #76153C;" class="btn btn-danger rounded-pill px-4"
          data-bs-toggle="modal"
          data-bs-target="#addUserModal">
    <i class="fas fa-plus me-1"></i> Tambah User
  </button>
</div>

{{-- SEARCH --}}
<div class="mb-3 col-md-6">
  <input type="text" id="searchUser" class="form-control search-input"
         placeholder="Cari NIM, nama, username...">
</div>

{{-- TABLE --}}
<div class="card-dark p-3">
<div class="table-responsive">
<table class="table text-light align-middle mb-0">
<thead>
<tr>
  <th>No</th>
  <th>NIM</th>
  <th>Nama Lengkap</th>
  <th>Username</th>
  <th>Role</th>
  <th class="text-center">Aksi</th>
</tr>
</thead>
<tbody>
@foreach($users as $u)
<tr>
<td>{{ $loop->iteration }}</td>
<td>{{ $u->NIM }}</td>
<td>{{ $u->nama }}</td>
<td>{{ $u->username }}</td>
<td>
<span class="badge {{ $u->role=='admin'?'bg-danger':'bg-success' }}">
{{ ucfirst($u->role) }}
</span>
</td>

<td class="text-center">
<button class="btn btn-sm btn-warning"
        data-bs-toggle="modal"
        data-bs-target="#edit{{ $u->id }}">
<i class="fas fa-edit"></i>
</button>

<button class="btn btn-sm btn-danger"
        data-bs-toggle="modal"
        data-bs-target="#delete{{ $u->id }}">
<i class="fas fa-trash"></i>
</button>
</td>
</tr>

{{-- EDIT MODAL --}}
<div class="modal fade" id="edit{{ $u->id }}">
<div class="modal-dialog modal-dialog-centered">
<div class="modal-content bg-dark text-light">
<form method="POST" action="{{ route('admin.updateUser',$u->id) }}">
@csrf
<div class="modal-header border-0">
<h5 class="text-warning">Edit User</h5>
<button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">
<input name="NIM" class="form-control mb-2" value="{{ $u->NIM }}" placeholder="NIM" required>
<input name="nama" class="form-control mb-2" value="{{ $u->nama }}" placeholder="Nama Lengkap" required>
<input name="username" class="form-control mb-2" value="{{ $u->username }}" placeholder="Username" required>
<select name="role" class="form-select">
<option value="admin" {{ $u->role=='admin'?'selected':'' }}>Admin</option>
<option value="pengunjung" {{ $u->role=='pengunjung'?'selected':'' }}>Pengunjung</option>
</select>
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

{{-- DELETE MODAL --}}
<div class="modal fade" id="delete{{ $u->id }}">
<div class="modal-dialog modal-dialog-centered">
<div class="modal-content bg-dark text-light">
<div class="modal-body">
Yakin hapus user <b>{{ $u->nama }}</b>?
</div>
<div class="modal-footer border-0">
<button class="btn btn-outline-light" data-bs-dismiss="modal">Batal</button>
<form method="POST" action="{{ route('admin.deleteUser',$u->id) }}">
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

{{-- ADD USER MODAL --}}
<div class="modal fade" id="addUserModal">
<div class="modal-dialog modal-dialog-centered">
<div class="modal-content bg-dark text-light">
<form method="POST" action="{{ route('admin.tambahUser') }}">
@csrf
<div class="modal-header border-0">
<h5 class="text-success">Tambah User</h5>
<button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">
<input name="NIM" class="form-control mb-2" placeholder="NIM" required>
<input name="nama" class="form-control mb-2" placeholder="Nama Lengkap" required>
<input name="username" class="form-control mb-2" placeholder="Username" required>
<input name="password" type="password" class="form-control mb-2" placeholder="Password" required>
<select name="role" class="form-select">
<option value="pengunjung">Pengunjung</option>
<option value="admin">Admin</option>
</select>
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
document.getElementById('searchUser').addEventListener('keyup',function(){
const k=this.value.toLowerCase();
document.querySelectorAll('tbody tr').forEach(r=>{
r.style.display=r.innerText.toLowerCase().includes(k)?'':'none';
});
});

document.addEventListener('DOMContentLoaded',()=>{
const m=document.getElementById('successModal');
if(m){
const modal=new bootstrap.Modal(m);
modal.show();
setTimeout(()=>modal.hide(),2500);
}
});
</script>
</body>
</html>
