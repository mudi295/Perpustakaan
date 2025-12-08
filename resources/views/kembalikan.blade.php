<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <title>Perpustakaan Digital</title>

    <style>
        body {
            background-color: #76153C !important;
            min-height: 100vh;
        }

        /* Card wrapper styling */
        .return-card {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.25);
            overflow: hidden;
            padding: 20px;
            border-left: 6px solid #BF124D;
        }

        /* Book image */
        .book-img {
            border-radius: 10px;
            width: 100%;
            height: auto;
        }

        h5.section-title {
            font-size: 1.6rem;
            font-weight: 700;
            color: #fff;
        }

        label {
            font-weight: 600;
        }

        .btn-upload {
            background: #28a745;
            color: white;
            font-weight: 600;
            padding: 10px 25px;
            border-radius: 6px;
            transition: 0.3s ease;
        }

        .btn-upload:hover {
            background: #1e7e34;
        }

        .file-input {
            border: 2px dashed #aaa;
            padding: 10px;
            border-radius: 10px;
            width: 100%;
            background: #f5f5f5;
        }

        .file-input:hover {
            border-color: #555;
        }

        @media (max-width: 768px) {
            .return-card {
                padding: 15px;
            }
        }
    </style>
</head>

<body>
    @include('template.nav')

    <div class="container mt-5">
        <h5 class="section-title">Kembalikan Buku</h5>

        <form action="{{ route('kembali', $peminjaman->id) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="return-card mt-3">

                <div class="row">

                    <!-- BOOK IMAGE -->
                    <div class="col-md-4 text-center mb-3">
                        <img src="{{ asset($buku->foto) }}" class="book-img shadow-sm" alt="Buku">
                    </div>

                    <!-- BOOK DETAIL -->
                    <div class="col-md-8">
                        <h4 class="fw-bold">{{ $buku->judul }}</h4>
                        <hr>

                        <p><b>Tanggal Peminjaman:</b> {{ $peminjaman->tanggal_peminjaman->format('d-m-Y') }}</p>
                        <p><b>Tanggal Pengembalian:</b> {{ $peminjaman->tanggal_pengembalian->format('d-m-Y') }}</p>
                        <p><b>Durasi:</b> {{ $peminjaman->durasi }} Hari</p>

                        <hr>

                        <!-- FILE INPUT -->
                        <label><b>Bukti Pengembalian</b></label>
                        <input type="file" class="file-input mt-1" name="bukti" accept="image/*" required>

                        <hr>

                        <button class="btn btn-upload w-100" type="submit">
                            Upload Bukti Pengembalian
                        </button>
                    </div>

                </div>

            </div>
        </form>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
