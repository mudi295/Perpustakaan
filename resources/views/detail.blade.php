<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detail Buku - {{ $buku->judul }}</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome (untuk ikon jika perlu) -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: radial-gradient(circle at top, #BF124D 0, #5A0E24 35%, #2b0914 75%);
      min-height: 100vh;
      color: #f8f9fa;
    }

    .page-wrapper {
      padding-top: 40px;
      padding-bottom: 40px;
    }

    .book-container {
      background: linear-gradient(145deg, #5A0E24, #8A234C);
      border-radius: 18px;
      padding: 28px 26px;
      margin-top: 20px;
      box-shadow:
        0 18px 40px rgba(0, 0, 0, 0.7),
        0 0 0 1px rgba(255, 255, 255, 0.04);
      transition: 0.3s ease-in-out;
      border: 1px solid rgba(255,255,255,0.15);
    }

    .book-container:hover {
      transform: translateY(-4px);
      box-shadow:
        0 24px 55px rgba(0, 0, 0, 0.85),
        0 0 0 1px rgba(255, 67, 130, 0.35);
    }

    .book-image {
      border-radius: 16px;
      overflow: hidden;
      box-shadow:
        0 10px 28px rgba(0, 0, 0, 0.75),
        0 0 0 1px rgba(255,255,255,0.08);
      height: 470px;
      display: flex;
      justify-content: center;
      align-items: center;
      background: radial-gradient(circle at top, #FF4382, #2b0914);
      position: relative;
    }

    .book-image img {
      object-fit: cover;
      width: 100%;
      height: 100%;
    }

    .book-badge-top {
      position: absolute;
      top: 12px;
      left: 12px;
      padding: 4px 10px;
      border-radius: 999px;
      background: rgba(0,0,0,0.6);
      font-size: 0.7rem;
      text-transform: uppercase;
      letter-spacing: 0.08em;
      color: #ffe2f0;
      display: inline-flex;
      align-items: center;
      gap: 4px;
    }

    .book-badge-top i {
      font-size: 0.8rem;
    }

    .book-title {
      font-size: 2rem;
      font-weight: 700;
      color: #ffffff;
      margin-bottom: 6px;
    }

    .book-subtitle {
      font-size: 0.9rem;
      color: #ffd7ea;
      margin-bottom: 14px;
    }

    .meta-row {
      margin-bottom: 6px;
      font-size: 0.95rem;
    }

    .meta-label {
      color: #fce4f0;
      font-weight: 600;
      min-width: 110px;
      display: inline-block;
    }

    .meta-value {
      color: #f8f9fa;
    }

    .badge-kategori {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 4px 10px;
      border-radius: 999px;
      background: rgba(0,0,0,0.45);
      border: 1px solid rgba(255,255,255,0.25);
      font-size: 0.8rem;
      color: #ffe2f0;
      margin-top: 4px;
    }

    .badge-kategori i {
      font-size: 0.85rem;
    }

    .stok-info {
      margin-top: 10px;
      font-size: 0.95rem;
    }

    .stok-info span {
      font-weight: 600;
    }

    .stok-tersedia {
      color: #c8f7c5;
    }

    .stok-habis {
      color: #ffd6d6;
    }

    .book-description {
      margin-top: 16px;
      padding: 14px 14px 12px;
      border-radius: 12px;
      font-size: 0.93rem;
      color: #f5e9f2;
      line-height: 1.7;
      background: linear-gradient(
        135deg,
        rgba(0,0,0,0.55),
        rgba(255,67,130,0.12)
      );
      border: 1px solid rgba(255,255,255,0.18);
      box-shadow: inset 0 0 12px rgba(0,0,0,0.45);
    }

    .book-description-title {
      font-size: 0.85rem;
      text-transform: uppercase;
      letter-spacing: 0.09em;
      color: #ffd7ea;
      margin-bottom: 6px;
    }

    .form-control {
      padding: 10px 12px;
      border-radius: 10px;
      border: 1px solid rgba(255,255,255,0.2);
      background: rgba(0,0,0,0.35);
      color: #ffffff;
      font-size: 0.95rem;
    }

    .form-control::placeholder {
      color: rgba(255, 255, 255, 0.6);
    }

    .form-control:focus {
      outline: none;
      box-shadow:
        0 0 0 1px rgba(255,67,130,0.7),
        0 0 0 6px rgba(255,67,130,0.18);
      border-color: #FF4382;
      background: rgba(0,0,0,0.65);
    }

    .label-durasi {
      font-size: 0.9rem;
      color: #ffe2f0;
    }

    .btn-pinjam {
      margin-top: 14px;
      background: linear-gradient(90deg, #FF4382, #BF124D);
      color: white;
      font-size: 1.05rem;
      font-weight: 600;
      width: 100%;
      padding: 11px;
      border-radius: 999px;
      transition: 0.25s ease;
      border: none;
      box-shadow: 0 8px 20px rgba(0,0,0,0.6);
    }

    .btn-pinjam:hover:not(:disabled) {
      background: linear-gradient(90deg, #ffffff, #FF4382);
      color: #5A0E24;
      letter-spacing: 0.4px;
      box-shadow: 0 10px 26px rgba(0,0,0,0.8);
      transform: translateY(-1px);
    }

    .btn-pinjam:disabled {
      opacity: 0.55;
      cursor: not-allowed;
      box-shadow: none;
    }

    .back-link {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-size: 0.85rem;
      color: #ffd7ea;
      text-decoration: none;
      margin-bottom: 10px;
      opacity: 0.9;
    }

    .back-link:hover {
      text-decoration: underline;
      color: #ffffff;
    }

    @media (max-width: 992px) {
      .book-image {
        height: 420px;
        margin-bottom: 18px;
      }
    }

    @media (max-width: 768px) {
      .page-wrapper {
        padding-top: 24px;
        padding-bottom: 28px;
      }

      .book-container {
        padding: 20px 18px;
      }

      .book-image {
        height: 56vh;
        min-height: 260px;
      }

      .book-title {
        font-size: 1.6rem;
      }
    }

    @media (max-width: 576px) {
      .book-title {
        font-size: 1.4rem;
      }
    }
  </style>
</head>

<body>

  @include('template.nav')

  <div class="container page-wrapper">
    <div class="row justify-content-center">
      <div class="col-lg-9">

        <a href="{{ route('home') }}" class="back-link">
          <i class="fas fa-arrow-left"></i> Kembali ke beranda
        </a>

        <div class="book-container">
          <form action="{{ route('pinjam', $buku->id) }}" method="POST">
            @csrf

            <div class="row">
              {{-- FOTO BUKU --}}
              <div class="col-md-5 mb-4 mb-md-0">
                <div class="book-image">
                  @if($buku->foto)
                    <img src="{{ asset($buku->foto) }}" alt="Cover {{ $buku->judul }}">
                  @else
                    <div class="text-center text-light">
                      <i class="fas fa-book fa-3x mb-2"></i>
                      <div>Cover belum tersedia</div>
                    </div>
                  @endif

                  @if($buku->kategori)
                    <div class="book-badge-top">
                      <i class="fas fa-layer-group"></i>
                      {{ $buku->kategori->nama }}
                    </div>
                  @endif
                </div>
              </div>

              {{-- DETAIL BUKU --}}
              <div class="col-md-7">
                <h1 class="book-title">{{ $buku->judul }}</h1>

                <div class="book-subtitle">
                  @if($buku->penulis)
                    Oleh {{ $buku->penulis }}
                  @else
                    Penulis tidak diketahui
                  @endif
                </div>

                <div class="meta-row">
                  <span class="meta-label">Tahun Terbit</span>
                  <span class="meta-value">: {{ $buku->tahun_terbit }}</span>
                </div>
                <div class="meta-row">
                  <span class="meta-label">Penerbit</span>
                  <span class="meta-value">: {{ $buku->penerbit }}</span>
                </div>

                @if($buku->kategori)
                  <div class="meta-row">
                    <span class="meta-label">Kategori</span>
                    <span class="meta-value">
                      <span class="badge-kategori">
                        <i class="fas fa-book-open"></i>
                        {{ $buku->kategori->nama }}
                      </span>
                    </span>
                  </div>
                @endif

                {{-- STOK BUKU --}}
                <div class="stok-info">
                  @if ($buku->stok > 0)
                    <span class="stok-tersedia">
                      <i class="fas fa-circle me-1" style="font-size: 0.6rem;"></i>
                      Stok tersedia: {{ $buku->stok }} buku
                    </span>
                  @else
                    <span class="stok-habis">
                      <i class="fas fa-circle me-1" style="font-size: 0.6rem;"></i>
                      Stok habis
                    </span>
                  @endif
                </div>

                {{-- DESKRIPSI --}}
                <div class="book-description mt-3">
                  <div class="book-description-title">Deskripsi Singkat</div>
                  <p class="mb-0">
                    Buku ini menawarkan wawasan mendalam dengan gaya bahasa yang mudah dipahami.
                    Sangat cocok bagi pembaca yang ingin memperluas pengetahuan mereka
                    dan memperkaya cara pandang terhadap topik yang dibahas.
                  </p>
                </div>

                {{-- DURASI PEMINJAMAN --}}
                <div class="mt-3">
                  <label class="mb-1 label-durasi"><b>Durasi Peminjaman (hari)</b></label>
                  <input
                    type="number"
                    class="form-control text-light"
                    name="durasi"
                    placeholder="Contoh: 7"
                    required
                    min="1"
                    @if($buku->stok == 0) disabled @endif
                  >
                </div>

                {{-- TOMBOL PINJAM --}}
                <button
                  class="btn btn-pinjam"
                  type="submit"
                  @if($buku->stok == 0) disabled @endif
                >
                  @if($buku->stok == 0)
                    Stok Habis
                  @else
                    Pinjam Buku
                  @endif
                </button>
              </div>
            </div>
          </form>
        </div>

      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
