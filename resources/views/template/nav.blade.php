<style>
  body {
    background-color: rgb(3, 87, 59);
  }
  </style>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
    <div class="container-fluid">
      <a class="navbar-brand fs-3 fw-bold" href="{{route('home')}}">Perpustakaan Digital</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
          @guest
          <li class="nav-item">
            <a class="nav-link card text-light {{Request::is('/') ? 'bg-primary' : 'bg-secondary'}}"  href="{{route('home')}}">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link card ms-2 text-light {{Request::is('login') ? 'bg-primary' : 'bg-secondary'}}" href="{{route('login')}}">Login</a>
          </li>
          @endguest
          @auth
              @if (auth()->user()->role == 'admin')
                  <a href=""></a>
              @else
                  <a href="{{route('buku')}}" class="nav-link card text-light {{Request::is('buku') ? 'bg-primary' : 'bg-secondary'}}">Buku</a>
                  <a href="{{route('riwayat')}}" class="nav-link card text-light ms-2 {{Request::is('riwayat') ? 'bg-primary' : 'bg-secondary'}}">Riwayat</a>
                  <a href="{{route('logout')}}" class="nav-link card text-light ms-2 {{Request::is('logout') ? 'bg-primary' : 'bg-secondary'}}">Logout</a>
              @endif
          @endauth
        </ul>
      </div>
    </div>
  </nav>