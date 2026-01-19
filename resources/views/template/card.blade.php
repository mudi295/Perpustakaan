<style>
    body {
        font-family: 'Poppins', sans-serif;
        background-color: #76153C;
    }

    .books-section-wrapper {
        max-width: 1200px;
        margin: 30px auto 40px;
        padding: 18px 22px 24px;
        border-radius: 18px;
        background: linear-gradient(135deg, #5A0E24, #76153C);
        box-shadow: 0 10px 28px rgba(0, 0, 0, 0.4);
        border: 1px solid rgba(255, 255, 255, 0.08);
    }

    .books-section-title {
        font-weight: 700;
        font-size: 1.2rem;
        margin-bottom: 2px;
        color: #ffffff;
    }

    .books-section-subtitle {
        font-size: 0.85rem;
        color: #f9d2e6;
        margin-bottom: 16px;
    }

    /* ===== FILTER BAR LUXURY ===== */
    .filter-bar {
        padding: 14px 16px 14px;
        margin-bottom: 8px;
        border-radius: 14px;
        background: radial-gradient(
            circle at top right,
            rgba(255,67,130,0.35),
            rgba(0,0,0,0.15) 45%,
            rgba(0,0,0,0.5) 80%
        );
        border: 1px solid rgba(255,255,255,0.18);
        box-shadow: 0 10px 26px rgba(0,0,0,0.55);
    }

    .filter-bar-header {
        margin-bottom: 10px;
    }

    .filter-bar-form {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        gap: 12px;
    }

    .filter-group {
        min-width: 180px;
    }

    .filter-label {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #ffd7ea;
        margin-bottom: 4px;
    }

    .filter-input-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }

    .filter-icon {
        position: absolute;
        left: 10px;
        font-size: 0.8rem;
        color: rgba(255,255,255,0.7);
        pointer-events: none;
    }

    .filter-input,
    .filter-select {
        width: 100%;
        border-radius: 999px;
        padding-left: 30px;
        padding-right: 34px; /* ruang buat panah di kanan */
        font-size: 0.85rem;
        height: 34px;
        border: 1px solid rgba(255,255,255,0.35);
        background: rgba(21,6,15,0.7);
        color: #ffffff;
        box-shadow: inset 0 0 0 1px rgba(0,0,0,0.4);
    }

    .filter-select {
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
    }

    .filter-input::placeholder {
        color: rgba(255,255,255,0.55);
    }

    .filter-input:focus,
    .filter-select:focus {
        outline: none;
        border-color: #FF4382;
        box-shadow:
            0 0 0 1px rgba(255,67,130,0.7),
            0 0 0 6px rgba(255,67,130,0.18);
        background: rgba(33,10,22,0.95);
    }

    .filter-select option {
        color: #111827;
    }

    .filter-actions {
        display: flex;
        gap: 8px;
        margin-left: auto;
    }

    .btn-filter-primary {
        border-radius: 999px;
        padding: 6px 18px;
        font-size: 0.85rem;
        font-weight: 600;
        border: none;
        background: linear-gradient(90deg, #ffffff, #FFB2D0);
        color: #5A0E24;
        box-shadow: 0 6px 18px rgba(0,0,0,0.6);
        white-space: nowrap;
    }

    .btn-filter-primary:hover {
        filter: brightness(1.03);
        transform: translateY(-1px);
    }

    .btn-filter-reset {
        border-radius: 999px;
        padding: 6px 14px;
        font-size: 0.8rem;
        border: 1px solid rgba(255,255,255,0.6);
        color: #fff;
        background: transparent;
        white-space: nowrap;
    }

    .btn-filter-reset:hover {
        background: rgba(255,255,255,0.12);
    }

    /* === PANAH DROPDOWN CUSTOM === */
    .filter-arrow {
        position: absolute;
        right: 10px;
        font-size: 0.8rem;
        color: rgba(255,255,255,0.8);
        pointer-events: none;
    }

    /* ===== CARD BUKU ===== */
    .card-book {
        height: 100%;
        border-radius: 14px;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.18);
        background: linear-gradient(145deg, #8A234C, #5A0E24);
        display: flex;
        flex-direction: column;
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }

    .card-book:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 22px rgba(0, 0, 0, 0.6);
        border-color: #FF4382;
    }

    .card-book-img-wrapper {
        background-color: #2f1722;
        overflow: hidden;
    }

    .card-book img {
        width: 100%;
        height: 180px;
        object-fit: cover;
        display: block;
        transition: transform 0.3s ease;
    }

    .card-book:hover img {
        transform: scale(1.04);
    }

    .card-book-placeholder {
        height: 180px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        background: radial-gradient(circle at top, #FF4382, #5A0E24);
        color: #ffe8f3;
        font-size: 0.8rem;
    }

    .card-book-placeholder i {
        font-size: 2rem;
        margin-bottom: 4px;
    }

    .card-book-body {
        padding: 8px 10px 8px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        justify-content: flex-start;
    }

    .card-book-title {
        font-size: 0.95rem;
        font-weight: 600;
        color: #ffffff;
        text-align: center;
        margin-bottom: 4px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .card-book-meta {
        font-size: 0.78rem;
        color: #f9d2e6;
        text-align: center;
        margin-top: auto;
        padding-top: 2px;
        min-height: 1.1em;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .card-book-footer {
        padding: 8px 10px 10px;
        border-top: 1px solid rgba(255, 255, 255, 0.18);
    }

    .btn-book-detail {
        background: linear-gradient(90deg, #FF4382, #BF124D);
        border: none;
        color: #fff;
        font-weight: 500;
        font-size: 0.85rem;
        border-radius: 999px;
        width: 100%;
        padding: 7px 10px;
        transition: all 0.2s ease;
    }

    .btn-book-detail:hover {
        background: linear-gradient(90deg, #ffffff, #FF4382);
        color: #5A0E24;
        transform: translateY(-1px);
        box-shadow: 0 6px 14px rgba(0, 0, 0, 0.6);
    }

    /* RESPONSIVE */
    @media (max-width: 992px) {
        .card-book img,
        .card-book-placeholder {
            height: 170px;
        }
    }

    @media (max-width: 768px) {
        .books-section-wrapper {
            margin: 24px 12px 30px;
            padding: 14px 14px 18px;
        }

        .filter-bar {
            padding: 12px 12px 13px;
        }

        .filter-bar-form {
            flex-direction: column;
            align-items: stretch;
        }

        .filter-actions {
            margin-left: 0;
            justify-content: flex-start;
        }

        .card-book img,
        .card-book-placeholder {
            height: 160px;
        }
    }

    .empty-state{
    margin:60px auto;
    max-width:520px;
    padding:48px 28px;
    border-radius:24px;
    background:linear-gradient(180deg,rgba(15,23,42,.95),rgba(3,7,18,.92));
    border:1px solid rgba(248,113,181,.25);
    box-shadow:0 25px 55px rgba(0,0,0,.85);
    text-align:center;
}

.empty-state h5{
    font-weight:700;
    margin-bottom:8px;
    color:#FDF2F8;
}

.empty-state p{
    font-size:.9rem;
    color:#CBD5E1;
}

.empty-state i{
    color:#F472B6;
}


    @media (max-width: 576px) {
        .filter-group {
            width: 100%;
        }

        .filter-input,
        .filter-select {
            height: 36px;
        }

        .filter-actions {
            flex-wrap: wrap;
        }

        .card-book img,
        .card-book-placeholder {
            height: 150px;
        }

        .card-book-title {
            font-size: 0.9rem;
        }
    }
</style>
<div class="row">
    <div class="container" id="koleksi-buku">
    <div class="books-section-wrapper">

        {{-- HEADER + FILTER --}}
        <div class="filter-bar">
            <div class="filter-bar-header">
                <h2 class="books-section-title mb-1">Koleksi Buku</h2>
                <p class="books-section-subtitle mb-0">
                    Temukan buku terbaik untuk perjalanan belajarmu.
                </p>
            </div>

            <form action="{{ route('daftarBuku') }}" method="GET" class="filter-bar-form">
                {{-- Search --}}
                <div class="filter-group flex-grow-1">
                    <label class="filter-label">Pencarian</label>
                    <div class="filter-input-wrapper">
                        <i class="fas fa-search filter-icon"></i>
                        <input
                            type="text"
                            name="q"
                            value="{{ request('q') }}"
                            class="form-control filter-input text-light"
                            placeholder="Cari judul atau penulis...">
                    </div>
                </div>

                {{-- Kategori --}}
                <div class="filter-group">
                    <label class="filter-label">Kategori</label>
                    <div class="filter-input-wrapper">
                        <i class="fas fa-layer-group filter-icon"></i>

                        <select
                            name="kategori"
                            class="form-select filter-select">
                            <option value="">Semua</option>
                            @foreach($kategori as $k)
                                <option value="{{ $k->id }}" {{ request('kategori') == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama }}
                                </option>
                            @endforeach
                        </select>

                        {{-- ikon panah dropdown --}}
                        <span class="filter-arrow">
                            <i class="fas fa-chevron-down"></i>
                        </span>
                    </div>
                </div>

                {{-- Tombol --}}
                <div class="filter-actions">
                    <button class="btn btn-filter-primary" type="submit">
                        Terapkan
                    </button>

                    <a href="{{ route('daftarBuku') }}" class="btn btn-filter-reset">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        {{-- GRID BUKU --}}
        <div class="row g-3 mt-3">
            @foreach ($data as $item)
                <div class="col-6 col-sm-6 col-md-4 col-lg-3 col-xl-2">
                    <div class="card-book">
                        {{-- Cover buku --}}
                        <div class="card-book-img-wrapper">
                            @if ($item->foto)
                                <img src="{{ asset($item->foto) }}" alt="Cover {{ $item->judul }}">
                            @else
                                <div class="card-book-placeholder">
                                    <i class="fas fa-book"></i>
                                    <span>Cover belum tersedia</span>
                                </div>
                            @endif
                        </div>

                        {{-- Judul & penulis --}}
                        <div class="card-book-body">
                            <h5 class="card-book-title" title="{{ $item->judul }}">
                                {{ $item->judul }}
                            </h5>

                            <div class="card-book-meta" title="{{ $item->penulis }}">
                                {{ $item->penulis ?? 'Penulis tidak diketahui' }}
                            </div>
                        </div>

                        {{-- Tombol detail --}}
                        <div class="card-book-footer">
                            <a href="{{ route('detail', $item->id) }}" class="btn btn-book-detail">
                                Detail Buku
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
</div>
@forelse ($data as $item)




@empty
    {{-- EMPTY STATE SEARCH / FILTER --}}
    <div class="col-12">
        <div class="empty-state">

            <i class="fas fa-book-open fa-3x mb-3"></i>

            <h5>Buku Tidak Ditemukan</h5>

            <p>
                @if(request('q') && request('kategori'))
                    Tidak ada buku dengan kata kunci
                    <b>"{{ request('q') }}"</b>
                    pada kategori yang dipilih.
                @elseif(request('q'))
                    Tidak ada buku dengan kata kunci
                    <b>"{{ request('q') }}"</b>.
                @elseif(request('kategori'))
                    Tidak ada buku pada kategori yang dipilih.
                @else
                    Belum ada buku tersedia saat ini.
                @endif
            </p>

            @if(request('q') || request('kategori'))
            <a href="{{ route('daftarBuku') }}" class="btn btn-outline-light mt-3 px-4 rounded-pill">
                Reset Pencarian
            </a>
            @endif

        </div>
    </div>
@endforelse

</div>