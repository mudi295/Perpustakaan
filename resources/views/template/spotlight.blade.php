<style>
    /* ===== HERO SPOTLIGHT BUKU ===== */
    .spotlight-wrapper {
        border-radius: 20px;
        padding: 18px 22px;
        margin-top: 24px;
        background: radial-gradient(circle at top left, #FF4382, #5A0E24 38%, #37091A);
        box-shadow: 0 14px 36px rgba(0,0,0,0.6);
        border: 1px solid rgba(255,255,255,0.2);
    }

    .spotlight-cover img {
        width: 100%;
        border-radius: 16px;
        box-shadow: 0 10px 28px rgba(0,0,0,0.7);
        object-fit: cover;
        max-height: 260px;
    }

    .spotlight-content {
        color: #fff;
    }

    .spotlight-badge {
        display: inline-block;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        background: rgba(255,255,255,0.15);
        padding: 4px 10px;
        border-radius: 999px;
        margin-bottom: 8px;
    }

    .spotlight-title {
        font-size: 1.6rem;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .spotlight-author {
        font-size: 0.9rem;
        opacity: 0.9;
        margin-bottom: 8px;
    }

    .spotlight-desc {
        font-size: 0.9rem;
        max-width: 520px;
        opacity: 0.9;
        margin-bottom: 14px;
    }

    .spotlight-actions .btn {
        margin-right: 8px;
        margin-bottom: 6px;
    }

    .btn-spotlight-primary {
        background: linear-gradient(90deg, #ffffff, #FFB2D0);
        color: #5A0E24;
        border-radius: 999px;
        border: none;
        font-weight: 600;
        padding: 7px 16px;
    }

    .btn-spotlight-primary:hover {
        filter: brightness(1.05);
    }

    .btn-spotlight-ghost {
        background: transparent;
        color: #fff;
        border-radius: 999px;
        border: 1px solid rgba(255,255,255,0.6);
        padding: 7px 16px;
        font-weight: 500;
    }

    .btn-spotlight-ghost:hover {
        background: linear-gradient(90deg, #ffffff, #FFB2D0);
        color: #000;
    }

    @media (max-width: 768px) {
        .spotlight-wrapper {
            padding: 14px 14px 16px;
        }
        .spotlight-title {
            font-size: 1.3rem;
        }
        .spotlight-desc {
            font-size: 0.85rem;
        }
        .spotlight-cover img {
            max-height: 220px;
        }
    }
</style>
@php
    // Ambil 1 buku pertama sebagai spotlight
    $spotlight = $data->first();
@endphp

@if($spotlight)
<div class="container mt-4">
    <div class="spotlight-wrapper">
        <div class="row g-3 align-items-center">
            {{-- Cover besar --}}
            <div class="col-md-3">
                <div class="spotlight-cover">
                    @if($spotlight->foto)
                        <img src="{{ asset($spotlight->foto) }}" alt="Cover {{ $spotlight->judul }}">
                    @else
                        <img src="https://via.placeholder.com/300x400?text=No+Cover" alt="Cover tidak tersedia">
                    @endif
                </div>
            </div>

            {{-- Info buku --}}
            <div class="col-md-9">
                <div class="spotlight-content">
                    <span class="spotlight-badge">Rekomendasi Hari Ini</span>

                    <h1 class="spotlight-title">{{ $spotlight->judul }}</h1>

                    @if($spotlight->penulis)
                        <p class="spotlight-author">oleh {{ $spotlight->penulis }}</p>
                    @endif

                    <p class="spotlight-desc">
                        Temukan insight baru dengan koleksi pilihan dari Digital Library Nusa Putra University.
                    </p>

                    <div class="spotlight-actions">
                        <a href="{{ route('detail', $spotlight->id) }}" class="btn btn-spotlight-primary">
                            Lihat Detail
                        </a>
                        <a href="#koleksi-buku" class="btn btn-spotlight-ghost">
                            Lihat Koleksi Lain
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
