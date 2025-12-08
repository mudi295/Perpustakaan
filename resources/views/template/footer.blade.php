{{-- resources/views/template/footer.blade.php --}}
<style>
    .footer-wrapper {
        margin-top: 60px;
        background: radial-gradient(circle at top,
                    #BF124D 0,
                    #5A0E24 32%,
                    #290814 100%);
        color: #fef2f8;
        border-top: 1px solid rgba(255,255,255,0.12);
        position: relative;
        overflow: hidden;
    }

    /* Glow garis tipis di atas footer */
    .footer-wrapper::before {
        content: "";
        position: absolute;
        inset: 0;
        border-top: 1px solid rgba(255, 255, 255, 0.25);
        opacity: 0.9;
        pointer-events: none;
    }

    .footer-content {
        max-width: 1200px;
        margin: 0 auto;
        padding: 32px 18px 18px;
        position: relative;
        z-index: 1;
    }

    .footer-brand-title {
        font-weight: 700;
        font-size: 1.2rem;
        letter-spacing: 0.16em;
        text-transform: uppercase;
    }

    .footer-brand-sub {
        font-size: 0.8rem;
        opacity: 0.9;
        letter-spacing: 0.12em;
        text-transform: uppercase;
    }

    .footer-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-top: 10px;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 0.72rem;
        background: rgba(17, 24, 39, 0.45);
        border: 1px solid rgba(255, 255, 255, 0.18);
    }

    .footer-badge-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #4ade80;
        box-shadow: 0 0 8px #4ade80;
    }

    .footer-text-muted {
        font-size: 0.82rem;
        color: #fde0ef;
        opacity: 0.9;
    }

    .footer-heading {
        font-size: 0.9rem;
        font-weight: 600;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        margin-bottom: 10px;
        color: #ffe4f2;
    }

    .footer-link {
        display: block;
        font-size: 0.83rem;
        color: #fde0ef;
        text-decoration: none;
        margin-bottom: 6px;
        opacity: 0.86;
        transition: all 0.2s ease;
    }

    .footer-link:hover {
        opacity: 1;
        transform: translateX(2px);
        text-shadow: 0 0 8px rgba(255,223,245,0.6);
    }

    .footer-meta {
        font-size: 0.8rem;
        margin-bottom: 4px;
        color: #fde0ef;
    }

    .footer-meta span.label {
        display: inline-block;
        min-width: 80px;
        color: #ffd7ea;
    }

    .footer-contact {
        font-size: 0.82rem;
        color: #fde0ef;
    }

    .footer-contact i {
        width: 18px;
        text-align: center;
        margin-right: 4px;
        opacity: 0.9;
    }

    .footer-social {
        margin-top: 10px;
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .footer-social a {
        width: 32px;
        height: 32px;
        border-radius: 999px;
        border: 1px solid rgba(255,255,255,0.5);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #ffe8f5;
        text-decoration: none;
        font-size: 0.9rem;
        transition: all 0.2s ease;
        background: rgba(17,24,39,0.36);
    }

    .footer-social a:hover {
        transform: translateY(-1px) scale(1.03);
        border-color: #ffffff;
        box-shadow: 0 6px 14px rgba(0,0,0,0.6);
        background: linear-gradient(130deg, #FF4382, #BF124D);
    }

    .footer-bottom {
        border-top: 1px solid rgba(255,255,255,0.16);
        margin-top: 18px;
        padding-top: 10px;
        font-size: 0.78rem;
        color: #fcd7ea;
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        gap: 8px;
        align-items: center;
    }

    .footer-breadcrumb {
        font-size: 0.78rem;
        opacity: 0.9;
    }

    .footer-breadcrumb span {
        opacity: 0.7;
    }

    .footer-pill {
        padding: 4px 10px;
        border-radius: 999px;
        background: rgba(17, 24, 39, 0.5);
        border: 1px solid rgba(255,255,255,0.2);
    }

    @media (max-width: 768px) {
        .footer-content {
            padding: 26px 16px 16px;
        }
        .footer-bottom {
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>

<footer class="footer-wrapper">
    <div class="footer-content">
        <div class="row g-4">
            {{-- Kolom Brand --}}
            <div class="col-md-4">
                <div class="d-flex align-items-center mb-2">
                    <img src="{{ asset('img/nusput.png') }}"
                         alt="Logo Nusa Putra"
                         style="height:40px; width:auto; margin-right:10px;">
                    <div>
                        <div class="footer-brand-title">DIGITAL LIBRARY</div>
                        <div class="footer-brand-sub">Nusa Putra University</div>
                    </div>
                </div>

                <div class="footer-badge">
                    <span class="footer-badge-dot"></span>
                    <span>Academic Resource • 24/7 Access</span>
                </div>

                <p class="mt-3 footer-text-muted">
                    Platform perpustakaan digital untuk mendukung riset, pembelajaran,
                    dan eksplorasi ilmu pengetahuan civitas akademika Nusa Putra.
                </p>
            </div>

            {{-- Kolom Navigasi Cepat --}}
            <div class="col-6 col-md-3">
                <h6 class="footer-heading">Navigasi</h6>
                <a href="{{ route('home') }}" class="footer-link">Beranda</a>

                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="footer-link">Dashboard Admin</a>
                        <a href="{{ route('admin.manajemenBuku') }}" class="footer-link">Manajemen Buku</a>
                        <a href="{{ route('admin.peminjaman') }}" class="footer-link">Peminjaman</a>
                        <a href="{{ route('admin.riwayatPeminjaman') }}" class="footer-link">Riwayat</a>
                    @else
                        <a href="{{ route('buku') }}" class="footer-link">Katalog Buku</a>
                        <a href="{{ route('riwayat') }}" class="footer-link">Riwayat Peminjaman</a>
                    @endif
                @endauth

                @guest
                    <a href="{{ route('buku') }}" class="footer-link">Katalog Buku</a>
                    <a href="{{ route('login') }}" class="footer-link">Login</a>
                @endguest>
            </div>

            {{-- Kolom Informasi & Jam Layanan --}}
            <div class="col-6 col-md-2">
                <h6 class="footer-heading">Layanan</h6>
                <div class="footer-meta">
                    <span class="label">Sen–Jum:</span>
                    08.00 – 20.00
                </div>
                <div class="footer-meta">
                    <span class="label">Sabtu:</span>
                    09.00 – 15.00
                </div>
                <div class="footer-meta">
                    <span class="label">Minggu:</span>
                    Tutup
                </div>

                <div class="footer-meta mt-2">
                    <span class="label">Lokasi:</span>
                    Sukabumi
                </div>
            </div>

            {{-- Kolom Kontak & Sosial --}}
            <div class="col-md-3">
                <h6 class="footer-heading">Kontak</h6>
                <div class="footer-contact mb-1">
                    <i class="fas fa-envelope"></i> library@nusaputra.ac.id
                </div>
                <div class="footer-contact mb-1">
                    <i class="fas fa-phone-alt"></i> +62 000-0000-000
                </div>
                <div class="footer-contact mb-1">
                    <i class="fas fa-map-marker-alt"></i> Kampus Nusa Putra, Sukabumi
                </div>

                <div class="footer-social mt-2">
                    <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" aria-label="X / Twitter"><i class="fab fa-x-twitter"></i></a>
                    <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
        </div>

        {{-- Bottom Bar --}}
        <div class="footer-bottom mt-3">
            <div class="footer-breadcrumb">
                <span>© {{ date('Y') }} Digital Library</span> • Nusa Putra University
            </div>
            <div class="footer-pill">
                Versi beta • Dibangun dengan Laravel & Bootstrap
            </div>
        </div>
    </div>
</footer>
