<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Perpustakaan Digital</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>

<style>
/* ================= GLOBAL ================= */
body {
  background-color: #76153C;
  color: #FDF2F8;
  overflow-x: hidden;
  margin: 0;
  padding: 0;
}

/* ================= NAVBAR ================= */
.navbar {
  position: fixed;
  top: 0;
  inset-inline: 0;
  z-index: 1000;
}

/* ================= HERO ================= */
.hero {
  min-height: 100svh;
  display: flex;
  align-items: center;
  padding: calc(80px + env(safe-area-inset-top)) 20px 80px;
  position: relative;
  background:
    radial-gradient(circle at top,
      rgba(255,67,130,.35),
      rgba(15,4,10,.97));
}

.hero::after {
  content: "";
  position: absolute;
  bottom: 0;
  inset-inline: 0;
  height: 120px;
  background: linear-gradient(to bottom, transparent, #76153C);
}

.hero h1 {
  font-size: clamp(1.9rem, 5vw, 3rem);
  font-weight: 800;
  letter-spacing: .14em;
  text-transform: uppercase;
}

.hero p {
  max-width: 520px;
  color: #F9A8D4;
  margin: 20px 0 32px;
  font-size: clamp(.9rem, 2.5vw, 1rem);
}

.hero-image {
  max-width: 420px;
  margin-inline: auto;
}

.hero-image img {
  width: 100%;
  border-radius: 26px;
  box-shadow: 0 40px 90px rgba(0,0,0,.8);
}

/* ================= SECTION BLEND ================= */
.section-blend {
  position: relative;
}

.section-blend::before {
  content: "";
  position: absolute;
  top: -80px;
  inset-inline: 0;
  height: 80px;
  background: linear-gradient(to top, transparent, #76153C);
}

/* ================= ABOUT ================= */
.about {
  padding: 110px 20px;
}

.about img {
  width: 100%;
  border-radius: 24px;
  box-shadow: 0 30px 70px rgba(0,0,0,.75);
}

.section-title {
  letter-spacing: .16em;
  font-weight: 700;
  margin-bottom: 18px;
  font-size: .8rem;
}

/* ================= HIGHLIGHT ================= */
.highlight {
  padding: 100px 20px;
}

.highlight-box {
  padding: 26px 18px;
  border-radius: 22px;
  background: radial-gradient(circle at top,
    rgba(255,67,130,.22),
    rgba(15,4,10,.96));
  border: 1px solid rgba(255,255,255,.2);
  box-shadow: 0 20px 45px rgba(0,0,0,.7);
}

.highlight-box h2 {
  font-weight: 800;
  letter-spacing: .12em;
  font-size: clamp(1.2rem, 4vw, 1.6rem);
}

.highlight-box span {
  font-size: .8rem;
  color: #F9A8D4;
}

/* ================= FEATURES ================= */
.features {
  padding: 110px 20px;
}

.feature-card {
  background: radial-gradient(circle at top left,
    rgba(255,67,130,.25),
    rgba(15,4,10,.97));
  border: 1px solid rgba(255,255,255,.25);
  border-radius: 24px;
  padding: 32px 24px;
  height: 100%;
  box-shadow: 0 20px 40px rgba(0,0,0,.7);
}

/* ================= CTA ================= */
.cta {
  padding: 120px 20px;
  text-align: center;
  background:
    radial-gradient(circle at center,
      rgba(255,67,130,.35),
      rgba(15,4,10,.98));
}

.btn-main {
  border-radius: 999px;
  padding: 14px 38px;
  background: linear-gradient(90deg, #FF4382, #BF124D);
  border: none;
  letter-spacing: .12em;
  box-shadow: 0 10px 30px rgba(0,0,0,.6);
}

/* ================= ANIMATION ================= */
.js-reveal {
  opacity: 0;
  transform: translateY(50px);
  transition: opacity .8s ease, transform .8s ease;
}

.js-reveal.active {
  opacity: 1;
  transform: none;
}

/* ================= NAV SCROLL ================= */
.nav-scroll {
  backdrop-filter: blur(14px);
  background: rgba(25,6,15,.88)!important;
  box-shadow: 0 10px 40px rgba(0,0,0,.6);
}

/* ================= MOBILE ================= */
@media (max-width: 768px) {

  .hero {
    text-align: center;
    padding: calc(70px + env(safe-area-inset-top)) 16px 60px;
  }

  .hero .row {
    flex-direction: column-reverse;
  }

  .hero-image {
    max-width: 300px;
    margin-bottom: 28px;
  }

  .about,
  .features,
  .highlight {
    padding: 80px 16px;
    text-align: center;
  }

  .section-blend::before {
    display: none;
  }

  /* Highlight jadi 2x2 */
  .highlight .col-6 {
    padding-inline: 6px;
  }

  .cta {
    padding: 90px 16px;
  }

  /* Matikan efek berat */
  .js-parallax {
    transform: none !important;
  }
}


</style>


</head>

<body>

@include('template.nav')

<!-- ================= HERO ================= -->
<section class="hero js-reveal">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6">
        <h1>Digital Library</h1>
        <p>
          Akses koleksi buku digital Universitas Nusa Putra
          dengan pengalaman modern, cepat, dan futuristik.
        </p>
        <a href="{{ route('login') }}" class="btn btn-main text-white">
          Mulai Sekarang
        </a>
      </div>

      <div class="col-lg-6 text-center">
        <div class="hero-image js-parallax">
          <img src="https://images.unsplash.com/photo-1524995997946-a1c2e315a42f" alt="Library">
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ================= ABOUT ================= -->
<section class="about section-blend js-reveal">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6">
        <img src="https://images.unsplash.com/photo-1519682337058-a94d519337bc">
      </div>
      <div class="col-lg-6">
        <h6 class="section-title">TENTANG KAMI</h6>
        <p class="text-light">
          Perpustakaan Digital Nusa Putra dirancang untuk mempermudah
          mahasiswa dalam mengakses buku, jurnal, dan referensi akademik
          secara terintegrasi dan aman.
        </p>
      </div>
    </div>
  </div>
</section>

<!-- ================= HIGHLIGHT ================= -->
<section class="highlight section-blend js-reveal">
  <div class="container">
    <div class="row text-center g-4">

      <div class="col-6 col-md-3">
        <div class="highlight-box">
          <h2>1K+</h2>
          <span>Buku Digital</span>
        </div>
      </div>

      <div class="col-6 col-md-3">
        <div class="highlight-box">
          <h2>24/7</h2>
          <span>Akses Online</span>
        </div>
      </div>

      <div class="col-6 col-md-3">
        <div class="highlight-box">
          <h2>100%</h2>
          <span>Terintegrasi</span>
        </div>
      </div>

      <div class="col-6 col-md-3">
        <div class="highlight-box">
          <h2>Aman</h2>
          <span>Data Pengguna</span>
        </div>
      </div>

    </div>
  </div>
</section>


<!-- ================= FEATURES ================= -->
<section class="features section-blend js-reveal">
  <div class="container">
    <div class="text-center mb-5">
      <h6 class="section-title">FITUR UTAMA</h6>
    </div>

    <div class="row g-4">
      <div class="col-md-4">
        <div class="feature-card text-center">
          <i class="fas fa-book-open fa-2x mb-3"></i>
          <h6>Koleksi Digital</h6>
          <p class="text-muted">Akses ratusan buku kapan saja.</p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="feature-card text-center">
          <i class="fas fa-clock fa-2x mb-3"></i>
          <h6>Peminjaman Mudah</h6>
          <p class="text-muted">Cepat dan terdata otomatis.</p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="feature-card text-center">
          <i class="fas fa-shield-alt fa-2x mb-3"></i>
          <h6>Aman</h6>
          <p class="text-muted">Data pengguna terlindungi.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ================= CTA ================= -->
<section class="cta js-reveal">
  <h3 class="mb-4" style="letter-spacing:.14em;">
    SIAP MENJELAJAHI PENGETAHUAN?
  </h3>
  <a href="{{ route('login') }}" class="btn btn-main text-white">
    Login Sekarang
  </a>
</section>

@include('template.footer')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
/* ===== SCROLL REVEAL ===== */
const reveals = document.querySelectorAll('.js-reveal');
const revealOnScroll = () => {
  const trigger = window.innerHeight * 0.85;
  reveals.forEach(el => {
    if (el.getBoundingClientRect().top < trigger) {
      el.classList.add('active');
    }
  });
};
window.addEventListener('scroll', revealOnScroll);
revealOnScroll();

/* ===== PARALLAX (DESKTOP ONLY) ===== */
const parallax = document.querySelector('.js-parallax');

window.addEventListener('scroll', () => {
  if (!parallax || window.innerWidth < 768) return;
  parallax.style.transform = `translateY(${window.scrollY * 0.12}px)`;
});

/* ===== NAVBAR ===== */
const navbar = document.querySelector('nav');
window.addEventListener('scroll', () => {
  navbar.classList.toggle('nav-scroll', window.scrollY > 60);
});
</script>

</body>
</html>
