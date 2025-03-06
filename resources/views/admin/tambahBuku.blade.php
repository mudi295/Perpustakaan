<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <title>Tambah Buku</title>
</head>

<body>

    @include('template.nav')

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-10 col-lg-12 col-md-9">
                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                                <div class="p-5">
                                    <div class="text-center">
                                        <h1 class="h4 text-gray-900 mb-4 mt-4 fs-2">Tambah Buku</h1>
                                    </div>
                                    <form action="{{route('tambahbuku')}}" method="POST"  enctype="multipart/form-data">
                                        @csrf
                                        <div class="mb-3">
                                            <select name="kategori_id" class="form-select" id="">
                                                @foreach ($kategori as $item)
                                                    <option value="{{ $item->id }}">{{ $item->nama }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <input type="text" class="form-control form-control-user mb-3" name="judul" placeholder="Judul" value="" required>
                                        </div>
                                        <div class="form-group">
                                            <input type="text" class="form-control form-control-user mb-3" name="penulis" placeholder="Penulis" value="" required>
                                        </div>
                                        <div class="form-group">
                                            <input type="text" class="form-control form-control-user mb-3" name="penerbit" placeholder="Penerbit" value="" required>
                                        </div>
                                        <div class="form-group">
                                            <input type="text" class="form-control form-control-user mb-3" name="tahun_terbit" placeholder="Tahun Terbit" value="" required>
                                        </div>
                                        <div class="form-group">
                                            <input type="text" class="form-control form-control-user mb-3" name="keterangan" placeholder="Keterangan" value="" required>
                                        </div>
                                        <label for="" class="form-control mb-3"><b>Cover Buku</b></label>
                                        <input class="btn btn-outline-secondary" type="file" name="foto" accept="image/*"required>
                                        <div class="form-group">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-user w-100 mt-3">
                                                Tambah
                                            </button>
                                            <hr>
                                            <a href="{{route('admin.index')}}" class="btn btn-primary">Kembali</a>
                                        </div>
                                    </form>
                                </div>
                            
                    </div>
                </div>
            </div>
        </div>

</body>

</html>