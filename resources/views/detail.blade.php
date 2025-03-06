<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detail Buku</title>
  <!-- Link ke CSS Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <style>
    body {
      background-color: #f4f4f4;
    }
    .book-container {
      background-color: #fff;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.5);
      overflow: hidden;
      margin: 20px auto;
      max-width: 900px;
      padding: 20px;
    }
    .book-title {
      font-size: 2rem;
      font-weight: bold;
      text-align: center;
      color: #333;
    }
    .book-author {
      font-weight: bold;
      font-size: 1.2rem;
      color: #555;
      margin-bottom: 10px;
    }
    .book-price {
      font-weight: bold;
      font-size: 1rem;
      margin-top: 25px;
    }
    .book-description {
      font-size: 1rem;
      color: #555;
      margin-bottom: 30px;
      line-height: 1.6;
    }
    .btn-pinjam {
      margin-top: 6.3rem; 
      background-color: blue;
      color: white;
      font-size: 1.2rem;
      border-radius: 5px;
      padding: 12px 25px;
      width: 100%;
    }
    .btn-pinjam:hover {
      background-color: rgb(3, 87, 59) ;
      color: white;
      display: flex;
      justify-content: center;
      text-align: center;
    }
  </style>
</head>
<body>

    @include('template.nav')
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-8 book-container">

        <form action="{{route('pinjam',$buku->id)}}" method="POST">
          @csrf
          <div class="row">
            <!-- Gambar Buku -->
            <div class="col-md-6">
              <img src="{{asset($buku->foto)}}" alt="Gambar Buku" class="img-fluid rounded">
            </div>
            
            <!-- Detail Buku -->
            <div class="col-md-6">
              <h1 class="book-title">{{$buku->judul}}</h1>
              <hr>
              <span><b>Tahun Terbit: {{$buku->tahun_terbit}}</b></span>
              <hr>
              <span class="book-author">Penulis: {{$buku->penulis}}</span>
              <p class="book-price">Penerbit: {{$buku->penerbit}}</p>
              <hr>
              <p class="book-description">
                Buku ini menawarkan wawasan yang mendalam tentang topik tertentu. Dengan gaya bahasa yang mudah dipahami, buku ini sangat cocok untuk pembaca yang tertarik dengan tema ini. Anda akan menemukan banyak pengetahuan baru yang bermanfaat dalam setiap bab.
              </p>
              <input type="text" class="form-control form-control-user" placeholder="Masukan Jumlah Hari" name="durasi" required min="1" autofocus>
              <button class="btn btn-pinjam" type="submit">Pinjam</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Link ke JS Bootstrap 5 -->
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js" integrity="sha384-oBqDVmMz4fnFO9gybE6Y8kT5o6d2jv3dLzWmd0tX5SY6sHAY0yMdp5f5Yw7w6Jk" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js" integrity="sha384-pzjw8f+ua7Kw1TIq0s+XUklgggM7dA7b0HfMdk3vF1Yylnw9b0VxldYjT+02k+Tt" crossorigin="anonymous"></script>
</body>
</html>
