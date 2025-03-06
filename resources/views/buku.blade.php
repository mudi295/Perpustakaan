<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <title>Perpustakaan Digital</title>
  </head>
  <style>
    .btn {
        margin-left: 47rem;
    }
  </style>
  <body>
    @include('template.nav')
    <div class="container mt-5">
        <h5 class="text-light fw-bold">My Book</h5>
        <div class="container">
            @if (Session::has('status'))
                <div class="alert alert-secondary mt-4"><span>{{ Session::get('status') }}</span></div>
            @endif
        </div>
        <hr class="bg-light">
        @foreach ($peminjaman as $item)
            <div class="card mt-3">
                <div class="row">
                    <div class="col-2 p-4">
                        <div class="card">
                            <img src="{{asset($item->buku->foto)}}" alt="" class="img-thumbnail">
                        </div>
                    </div>

                    <div class="col-8">
                        <div class="card-body">
                            <h5 class="card-title"></h5>
                            <hr>
                            <p class="card-text"></p>
                            <p class="card-text">Judul Buku : {{$item->buku->judul}} </p>
                            <p class="card-text">Penulis : {{$item->buku->penulis}} </p>
                            <p class="card-text">Penerbit : {{$item->buku->penerbit}} </p>
                            <p class="card-text">Tanggal Peminjaman: {{$item->tanggal_peminjaman->format('d-m-Y')}} </p>
                            <p class="card-text">Tanggal Pengembalian: {{$item->tanggal_pengembalian->format('d-m-Y')}}</p>
                            <p class="card-text">Durasi : {{$item->durasi}} Hari</p>
                            <hr>
                            <i class="card-text">status : {{$item->status}} </i>
                            <a href="{{route('kembalikan',$item->id)}}" class="btn btn-primary">Kembalikan</a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Optional JavaScript; choose one of the two! -->

    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">

    </script>

    <!-- Option 2: Separate Popper and Bootstrap JS -->
    <!--
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
    -->
  </body>
</html>