<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manajemen Buku - Admin</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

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

    /* ALERT */
    #alert-status {
      border-radius: 999px;
      border: 1px solid rgba(34,197,94,0.5);
      background: rgba(22,163,74,0.14);
      color: #BBF7D0;
      font-size: 0.85rem;
    }

    /* BUTTON TAMBAH */
    .btn-add {
      background: linear-gradient(90deg, #5A0E24, #BF124D);
      color: #fff;
      font-weight: 600;
      border-radius: 999px;
      padding: 8px 16px;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      border: none;
      box-shadow: 0 10px 25px rgba(0,0,0,0.5);
      transition: 0.25s ease;
    }

    .btn-add:hover {
      background: linear-gradient(90deg, #BF124D, #5A0E24);
      transform: translateY(-2px);
      box-shadow: 0 16px 32px rgba(0,0,0,0.7);
      color: #fff;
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
    }

    /* TABLE */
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
      background-color: rgba(255, 255, 255, 0.8);
    }

    tbody tr:nth-child(odd) {
      background-color: rgba(255, 255, 255, 0.95);
    }

    tbody tr:hover {
      background: linear-gradient(90deg, #BF124D, #5A0E24);
      color: #fff;
    }

    td, th {
      vertical-align: middle;
    }

    /* THUMBNAIL */
    .book-thumb {
      width: 60px;
      height: 80px;
      object-fit: cover;
      border-radius: 8px;
      border: 1px solid rgba(148,163,184,0.7);
      background-color: #111827;
    }

    /* ACTION BUTTONS */
    .btn-action {
      border-radius: 999px;
      padding: 4px 9px;
      font-size: 0.8rem;
      display: inline-flex;
      align-items: center;
      justify-content: center;
    }

    .btn-edit {
      background: rgba(59,130,246,0.15);
      border: 1px solid rgba(59,130,246,0.7);
      color: #002e66;
    }

    .btn-edit:hover {
      background: rgba(59,130,246,0.25);
      color: #EFF6FF;
    }

    .btn-delete {
      background: rgba(248,113,113,0.14);
      border: 1px solid rgba(239,68,68,0.7);
      color: #970000;
    }

    .btn-delete:hover {
      background: rgba(248,113,113,0.25);
      color: #FEE2E2;
    }

    /* MODAL */
    .modal-content {
      border-radius: 16px;
      background: radial-gradient(circle at top,
                  rgba(15,23,42,0.98),
                  rgba(3,7,18,1));
      color: #E5E7EB;
      border: 1px solid rgba(148,163,184,0.6);
    }

    .modal-header {
      border-top-left-radius: 16px;
      border-top-right-radius: 16px;
      background: linear-gradient(90deg, #5A0E24, #BF124D);
      color: #fff;
    }

    .form-label {
      font-size: 0.85rem;
      text-transform: uppercase;
      letter-spacing: 0.08em;
      color: #9CA3AF;
    }

    .form-control,
    .form-select {
      background: rgba(17,24,39,0.9);
      border-radius: 10px;
      border: 1px solid rgba(148,163,184,0.8);
      color: #F9FAFB;
      font-size: 0.9rem;
    }

    .form-control:focus,
    .form-select:focus {
      outline: none;
      box-shadow:
        0 0 0 1px rgba(248,113,181,0.6),
        0 0 0 6px rgba(248,113,181,0.24);
      border-color: #F472B6;
      background: rgba(255, 255, 255, 0.98);
    }

    .btn-modal-primary {
      border-radius: 999px;
      background: linear-gradient(90deg, #F97316, #EC4899);
      border: none;
      color: #fff;
      font-weight: 600;
      padding: 8px 18px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.7);
    }

    .btn-modal-primary:hover {
      filter: brightness(1.05);
    }

    @media (max-width: 991.98px) {
      .page-wrapper {
        padding-top: 80px;
      }
    }

    @media (max-width: 768px) {
      .btn-add {
        width: 100%;
        justify-content: center;
      }

      thead th {
        font-size: 0.75rem;
      }

      tbody td {
        font-size: 0.84rem;
      }

      .book-thumb {
        width: 40px;
        height: 60px;
      }
    }

    @media (max-width: 576px) {
      .page-wrapper {
        padding-left: 8px;
        padding-right: 8px;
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
        <h1>Manajemen Buku</h1>
        <p>Kelola koleksi buku pada perpustakaan digital.</p>
      </div>
      <div class="page-header-pill">
        <i class="fas fa-layer-group"></i>
        <span>Total Buku: <strong>{{ $bukus->count() }}</strong></span>
      </div>
    </div>

    {{-- ALERT --}}
    @if (Session::has('status'))
      <div id="alert-status" class="alert text-center mb-3">
        {{ Session::get('status') }}
      </div>
    @endif

    {{-- BUTTON TAMBAH --}}
    <div class="d-flex justify-content-end mb-3">
      <button class="btn btn-add" data-bs-toggle="modal" data-bs-target="#addBookModal">
        <i class="fas fa-plus"></i>
        <span>Tambah Buku</span>
      </button>
    </div>

    {{-- TABEL BUKU --}}
    <div class="table-wrapper">
      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <thead>
            <tr>
              <th class="text-light">No</th>
              <th class="text-light">Foto</th>
              <th class="text-light">Judul</th>
              <th class="text-light">Penulis</th>
              <th class="text-light">Tahun</th>
              <th class="text-light">Penerbit</th>
              <th class="text-light">Stok</th>
              <th class="text-light">Kategori</th>
              <th class="text-center text-light">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse($bukus as $b)
              <tr>
                <td>{{ $loop->iteration }}</td>
                <td>
                  @if($b->foto)
                    <img src="{{ asset($b->foto) }}" alt="Foto Buku" class="book-thumb">
                  @else
                    <span class="text-muted fst-italic">Tidak ada</span>
                  @endif
                </td>
                <td>{{ $b->judul }}</td>
                <td>{{ $b->penulis }}</td>
                <td>{{ $b->tahun_terbit }}</td>
                <td>{{ $b->penerbit }}</td>
                <td>{{ $b->stok }}</td>
                <td>{{ $b->kategori->nama ?? '-' }}</td>
                <td class="text-center">
                  {{-- EDIT --}}
                  <button
                    class="btn btn-action btn-edit me-1"
                    data-bs-toggle="modal"
                    data-bs-target="#editBookModal"
                    data-bs-id="{{ $b->id }}"
                    data-bs-judul="{{ $b->judul }}"
                    data-bs-penulis="{{ $b->penulis }}"
                    data-bs-tahun="{{ $b->tahun_terbit }}"
                    data-bs-penerbit="{{ $b->penerbit }}"
                    data-bs-stok="{{ $b->stok }}"
                    data-bs-kategori="{{ $b->kategori_id }}"
                  >
                    <i class="fas fa-pen"></i>
                  </button>

                  {{-- DELETE --}}
                  <form action="{{ route('deleteBuku', $b->id) }}"
                        method="POST"
                        class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button
  type="button"
  class="btn btn-action btn-delete"
  data-bs-toggle="modal"
  data-bs-target="#confirmDeleteModal"
  data-bs-id="{{ $b->id }}"
  data-bs-judul="{{ $b->judul }}"
>
  <i class="fas fa-trash"></i>
</button>

                  </form>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="9" class="text-center text-muted py-4">
                  Belum ada data buku.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    {{-- MODAL TAMBAH BUKU --}}
    <div class="modal fade" id="addBookModal" tabindex="-1" aria-labelledby="addBookModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="addBookModalLabel">Tambah Buku</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <form action="{{ route('tambahBuku') }}" method="POST" enctype="multipart/form-data">
              @csrf
              <div class="mb-3">
                <label for="judul" class="form-label">Judul Buku</label>
                <input type="text" class="form-control" id="judul" name="judul" required>
              </div>
              <div class="mb-3">
                <label for="penulis" class="form-label">Penulis</label>
                <input type="text" class="form-control" id="penulis" name="penulis" required>
              </div>
              <div class="mb-3">
                <label for="tahun_terbit" class="form-label">Tahun Terbit</label>
                <input type="number" class="form-control" id="tahun_terbit" name="tahun_terbit" required>
              </div>
              <div class="mb-3">
                <label for="penerbit" class="form-label">Penerbit</label>
                <input type="text" class="form-control" id="penerbit" name="penerbit" required>
              </div>
              <div class="mb-3">
                <label for="keterangan" class="form-label">Keterangan</label>
                <input type="text" class="form-control" id="keterangan" name="keterangan" required>
              </div>
              <div class="mb-3">
                <label for="stok" class="form-label">Stok</label>
                <input type="number" class="form-control" id="stok" name="stok" required>
              </div>
              <div class="mb-3">
                <label for="kategori" class="form-label">Kategori</label>
                <select class="form-select" id="kategori" name="kategori" required>
                  @foreach ($kategori as $k)
                    <option value="{{ $k->id }}">{{ $k->nama }}</option>
                  @endforeach
                </select>
              </div>
              <div class="mb-3">
                <label for="foto" class="form-label">Foto Buku</label>
                <input type="file" class="form-control" id="foto" name="foto">
              </div>
              <button type="submit" class="btn btn-modal-primary">
                Simpan Buku
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>

    {{-- MODAL EDIT BUKU (GLOBAL) --}}
    <div class="modal fade" id="editBookModal" tabindex="-1" aria-labelledby="editBookModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="editBookModalLabel">Edit Buku</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <form id="editBookForm" method="POST" enctype="multipart/form-data">
              @csrf
              <div class="mb-3">
                <label for="editJudul" class="form-label">Judul Buku</label>
                <input type="text" class="form-control" id="editJudul" name="judul" required>
              </div>
              <div class="mb-3">
                <label for="editPenulis" class="form-label">Penulis</label>
                <input type="text" class="form-control" id="editPenulis" name="penulis" required>
              </div>
              <div class="mb-3">
                <label for="editTahunTerbit" class="form-label">Tahun Terbit</label>
                <input type="number" class="form-control" id="editTahunTerbit" name="tahun_terbit" required>
              </div>
              <div class="mb-3">
                <label for="editPenerbit" class="form-label">Penerbit</label>
                <input type="text" class="form-control" id="editPenerbit" name="penerbit" required>
              </div>
              <div class="mb-3">
                <label for="editStok" class="form-label">Stok</label>
                <input type="number" class="form-control" id="editStok" name="stok" required>
              </div>
              <div class="mb-3">
                <label for="editKategori" class="form-label">Kategori</label>
                <select class="form-select" id="editKategori" name="kategori" required>
                  @foreach ($kategori as $k)
                    <option value="{{ $k->id }}">{{ $k->nama }}</option>
                  @endforeach
                </select>
              </div>
              <div class="mb-3">
                <label for="editFoto" class="form-label">Foto Buku (opsional)</label>
                <input type="file" class="form-control" id="editFoto" name="foto">
              </div>

              <button type="submit" class="btn btn-modal-primary">
                Update Buku
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>

    {{-- MODAL KONFIRMASI HAPUS --}}
<div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius: 18px; background: radial-gradient(circle at top, rgba(30,64,175,0.98), rgba(15,23,42,1)); border: 1px solid rgba(248,113,113,0.6);">
      <div class="modal-header" style="background: linear-gradient(90deg, #b91c1c, #fb7185); border-top-left-radius: 18px; border-top-right-radius: 18px;">
        <h5 class="modal-title d-flex align-items-center gap-2" id="confirmDeleteLabel">
          <i class="fas fa-triangle-exclamation"></i>
          Konfirmasi Hapus
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
        <div class="mb-3">
          <i class="fas fa-trash-can" style="font-size: 2.5rem;"></i>
        </div>
        <p class="mb-1" style="font-size: 0.95rem; color: #E5E7EB;">
          Kamu yakin ingin menghapus buku:
        </p>
        <p class="fw-bold" id="deleteBookTitle" style="color: #fee2e2;"></p>
        <p class="mb-0" style="font-size: 0.8rem; color: #9CA3AF;">
          Tindakan ini tidak bisa dibatalkan.
        </p>
      </div>
      <div class="modal-footer d-flex justify-content-between">
        <button type="button" class="btn btn-sm" data-bs-dismiss="modal"
                style="border-radius: 999px; background: rgba(15,23,42,0.9); color:#E5E7EB; border:1px solid rgba(148,163,184,0.8);">
          Batal
        </button>
        <button type="button" id="btnConfirmDelete" class="btn btn-sm"
                style="border-radius: 999px; background: linear-gradient(90deg,#b91c1c,#fb7185); border:none; color:#fff; font-weight:600;">
          Ya, Hapus
        </button>
      </div>
    </div>
  </div>
</div>


  </div> {{-- end .page-wrapper --}}

  {{-- FOOTER GLOBAL KALAU ADA --}}
  @include('template.footer')

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Auto fade alert
    setTimeout(() => {
      const alertBox = document.getElementById('alert-status');
      if (alertBox) {
        alertBox.style.transition = "opacity 0.5s ease, transform 0.5s ease";
        alertBox.style.opacity = "0";
        alertBox.style.transform = "translateY(-4px)";
        setTimeout(() => alertBox.remove(), 400);
      }
    }, 3000);

    // Modal Edit Buku
    const editBookModalEl = document.getElementById('editBookModal');
    if (editBookModalEl) {
      editBookModalEl.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;

        const bukuId      = button.getAttribute('data-bs-id');
        const judul       = button.getAttribute('data-bs-judul');
        const penulis     = button.getAttribute('data-bs-penulis');
        const tahunTerbit = button.getAttribute('data-bs-tahun');
        const penerbit    = button.getAttribute('data-bs-penerbit');
        const stok        = button.getAttribute('data-bs-stok');
        const kategori    = button.getAttribute('data-bs-kategori');

        const form = editBookModalEl.querySelector('#editBookForm');

        // generate URL route update
        let actionUrl = "{{ route('updateBuku', ['buku' => ':id']) }}";
        actionUrl = actionUrl.replace(':id', bukuId);
        form.action = actionUrl;

        form.querySelector('#editJudul').value        = judul;
        form.querySelector('#editPenulis').value      = penulis;
        form.querySelector('#editTahunTerbit').value  = tahunTerbit;
        form.querySelector('#editPenerbit').value     = penerbit;
        form.querySelector('#editStok').value         = stok;

        if (kategori) {
          form.querySelector('#editKategori').value = kategori;
        }
      });
    }
     // ===== MODAL KONFIRMASI HAPUS =====
  const confirmDeleteModalEl = document.getElementById('confirmDeleteModal');
  let currentDeleteForm = null;

  if (confirmDeleteModalEl) {
    confirmDeleteModalEl.addEventListener('show.bs.modal', function (event) {
      const button = event.relatedTarget;

      // ambil id buku & judul dari data attribute
      const bukuId = button.getAttribute('data-bs-id');
      const judul  = button.getAttribute('data-bs-judul');

      // update teks di modal
      const titleEl = document.getElementById('deleteBookTitle');
      if (titleEl) {
        titleEl.textContent = judul || '(Tanpa judul)';
      }

      // simpan form yang sesuai dengan buku ini
      currentDeleteForm = button.closest('td').querySelector('form');
    });

    // tombol "Ya, Hapus"
    const btnConfirmDelete = document.getElementById('btnConfirmDelete');
    if (btnConfirmDelete) {
      btnConfirmDelete.addEventListener('click', function () {
        if (currentDeleteForm) {
          currentDeleteForm.submit();
        }
      });
    }
  }
  </script>

</body>
</html>
