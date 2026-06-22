@extends('layouts.app')

@section('content')
<!-- Hero Carousel Promo Slider -->
<style>
    .promo-carousel {
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 40px rgba(124, 58, 237, 0.18);
        margin-bottom: 2.5rem;
    }
    .promo-carousel .carousel-item {
        min-height: 320px;
        transition: transform 0.8s ease-in-out, opacity 0.8s ease-in-out;
    }
    .promo-slide {
        min-height: 320px;
        display: flex;
        align-items: center;
        padding: 3rem 3.5rem;
        position: relative;
        overflow: hidden;
    }
    .promo-slide::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 500px;
        height: 500px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.06);
        pointer-events: none;
    }
    .promo-slide::after {
        content: '';
        position: absolute;
        bottom: -40%;
        left: -10%;
        width: 350px;
        height: 350px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.04);
        pointer-events: none;
    }
    .promo-slide-1 { background: linear-gradient(135deg, #7c3aed, #a855f7, #6d28d9); }
    .promo-slide-2 { background: linear-gradient(135deg, #ff8da1, #f472b6, #ec4899); }
    .promo-slide-3 { background: linear-gradient(135deg, #0369a1, #0ea5e9, #0284c7); }
    .promo-slide-4 { background: linear-gradient(135deg, #ffd194, #fdba74, #f97316); }

    .promo-badge {
        display: inline-block;
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.25);
        color: #fff;
        padding: 6px 16px;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 1rem;
    }
    .promo-discount {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(255, 255, 255, 0.95);
        color: #7c3aed;
        padding: 8px 20px;
        border-radius: 12px;
        font-size: 1.1rem;
        font-weight: 800;
        margin-top: 0.75rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }
    .promo-slide-2 .promo-discount { color: #ec4899; }
    .promo-slide-3 .promo-discount { color: #0369a1; }
    .promo-slide-4 .promo-discount { color: #f97316; }

    .promo-icon-bg {
        position: absolute;
        right: 4rem;
        top: 50%;
        transform: translateY(-50%);
        font-size: 9rem;
        opacity: 0.1;
        color: #fff;
    }

    .promo-carousel .carousel-indicators {
        bottom: 16px;
        margin-bottom: 0;
    }
    .promo-carousel .carousel-indicators button {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        border: 2px solid rgba(255, 255, 255, 0.7);
        background: transparent;
        opacity: 0.6;
        transition: all 0.3s ease;
        margin: 0 4px;
    }
    .promo-carousel .carousel-indicators button.active {
        background: #fff;
        opacity: 1;
        transform: scale(1.2);
    }
    .promo-carousel .carousel-control-prev,
    .promo-carousel .carousel-control-next {
        width: 48px;
        height: 48px;
        top: 50%;
        transform: translateY(-50%);
        bottom: auto;
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(8px);
        border-radius: 14px;
        opacity: 0;
        transition: opacity 0.3s ease;
        margin: 0 12px;
    }
    .promo-carousel:hover .carousel-control-prev,
    .promo-carousel:hover .carousel-control-next {
        opacity: 1;
    }

    @media (max-width: 767.98px) {
        .promo-slide {
            padding: 2rem 1.5rem;
            min-height: 280px;
        }
        .promo-slide h2 { font-size: 1.5rem !important; }
        .promo-icon-bg { display: none; }
    }
</style>

<div id="promoCarousel" class="carousel slide promo-carousel" data-bs-ride="carousel" data-bs-interval="4000">
    <!-- Indicators -->
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#promoCarousel" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#promoCarousel" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#promoCarousel" data-bs-slide-to="2"></button>
        <button type="button" data-bs-target="#promoCarousel" data-bs-slide-to="3"></button>
    </div>

    <!-- Slides -->
    <div class="carousel-inner">
        <!-- Slide 1 -->
        <div class="carousel-item active">
            <div class="promo-slide promo-slide-1">
                <div class="position-relative" style="z-index:2;">
                    <span class="promo-badge"><i class="fa-solid fa-tag me-1"></i> Promo Spesial</span>
                    <h2 class="text-white fw-bold mb-2" style="font-size:2.2rem; line-height:1.2;">Diskon Obat Generik<br>Hingga 30%!</h2>
                    <p class="text-white mb-3" style="opacity:0.85; max-width:500px;">Dapatkan harga terbaik untuk obat generik berkualitas. Promo berlaku untuk semua pelanggan terdaftar.</p>
                    <div class="promo-discount"><i class="fa-solid fa-percent"></i> HEMAT 30%</div>
                </div>
                <i class="fa-solid fa-capsules promo-icon-bg"></i>
            </div>
        </div>

        <!-- Slide 2 -->
        <div class="carousel-item">
            <div class="promo-slide promo-slide-2">
                <div class="position-relative" style="z-index:2;">
                    <span class="promo-badge"><i class="fa-solid fa-truck-fast me-1"></i> Gratis Ongkir</span>
                    <h2 class="text-white fw-bold mb-2" style="font-size:2.2rem; line-height:1.2;">Vitamin & Suplemen<br>Beli 2 Gratis 1</h2>
                    <p class="text-white mb-3" style="opacity:0.85; max-width:500px;">Jaga daya tahan tubuh Anda! Promo vitamin dan suplemen pilihan di Apotek Lyaa.</p>
                    <div class="promo-discount"><i class="fa-solid fa-gift"></i> BELI 2 GRATIS 1</div>
                </div>
                <i class="fa-solid fa-pills promo-icon-bg"></i>
            </div>
        </div>

        <!-- Slide 3 -->
        <div class="carousel-item">
            <div class="promo-slide promo-slide-3">
                <div class="position-relative" style="z-index:2;">
                    <span class="promo-badge"><i class="fa-solid fa-stethoscope me-1"></i> Konsultasi Gratis</span>
                    <h2 class="text-white fw-bold mb-2" style="font-size:2.2rem; line-height:1.2;">Konsultasi Obat<br>Bersama Apoteker Kami</h2>
                    <p class="text-white mb-3" style="opacity:0.85; max-width:500px;">Bingung memilih obat yang tepat? Konsultasikan langsung dengan apoteker profesional kami, gratis!</p>
                    <div class="promo-discount"><i class="fa-solid fa-user-doctor"></i> 100% GRATIS</div>
                </div>
                <i class="fa-solid fa-prescription-bottle-medical promo-icon-bg"></i>
            </div>
        </div>

        <!-- Slide 4 -->
        <div class="carousel-item">
            <div class="promo-slide promo-slide-4">
                <div class="position-relative" style="z-index:2;">
                    <span class="promo-badge"><i class="fa-solid fa-fire me-1"></i> Flash Sale</span>
                    <h2 class="text-white fw-bold mb-2" style="font-size:2.2rem; line-height:1.2;">Flash Sale Mingguan<br>Diskon Hingga 50%!</h2>
                    <p class="text-white mb-3" style="opacity:0.85; max-width:500px;">Setiap minggu ada promo flash sale obat pilihan. Jangan lewatkan kesempatan hemat!</p>
                    <div class="promo-discount"><i class="fa-solid fa-bolt"></i> DISKON 50%</div>
                </div>
                <i class="fa-solid fa-mortar-pestle promo-icon-bg"></i>
            </div>
        </div>
    </div>

    <!-- Controls -->
    <button class="carousel-control-prev" type="button" data-bs-target="#promoCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#promoCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>

<!-- Stats Row -->
<div class="row mb-5">
    <div class="col-md-4 mb-3">
        <div class="card card-custom border-0 bg-white p-4 h-100">
            <div class="d-flex align-items-center">
                <div class="p-3 rounded-3 bg-primary-subtle text-primary me-4">
                    <i class="fa-solid fa-prescription-bottle-medical fs-2"></i>
                </div>
                <div>
                    <h5 class="text-muted mb-1">Total Jenis Obat Aktif</h5>
                    <h2 class="fw-bold mb-0">{{ $totalObat }}</h2>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-8 mb-3">
        <div class="card card-custom border-0 bg-white p-4 h-100">
            <h5 class="fw-bold mb-3"><i class="fa-solid fa-fire text-danger me-2"></i>Obat Paling Populer / Laris</h5>
            <div class="row">
                @forelse ($obatPalingLaku as $populer)
                    <div class="col-6 col-sm-3 text-center mb-2">
                        <span class="d-block badge bg-light text-dark text-truncate mb-1 py-2 px-3">{{ $populer->NmObat }}</span>
                        <small class="text-muted">
                            @if (isset($populer->total_terjual))
                                Terjual: {{ $populer->total_terjual }}
                            @else
                                Stok: {{ $populer->Stok }}
                            @endif
                        </small>
                    </div>
                @empty
                    <p class="text-muted mb-0 ps-3">Belum ada transaksi terekam.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Search & Filter Area -->
<div class="card card-custom border-0 p-4 mb-4 shadow-sm">
    <h5 class="fw-bold mb-3 text-primary"><i class="fa-solid fa-filter me-2"></i>Filter & Cari Obat</h5>
    <form method="GET" action="{{ route('home') }}" class="row g-3">
        <!-- Row 1 -->
        <div class="col-md-4">
            <label class="form-label text-muted fs-7 mb-1">Nama Obat</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                <input type="text" name="search" class="form-control bg-light border-start-0" placeholder="Cari nama obat..." value="{{ request('search') }}">
            </div>
        </div>
        <div class="col-md-2">
            <label class="form-label text-muted fs-7 mb-1">Jenis Sediaan</label>
            <select name="jenis" class="form-select bg-light">
                <option value="">-- Semua --</option>
                @foreach ($jenisList as $jenis)
                    <option value="{{ $jenis }}" {{ request('jenis') == $jenis ? 'selected' : '' }}>{{ $jenis }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label text-muted fs-7 mb-1">Keluhan Penyakit</label>
            <select name="disease_id" class="form-select bg-light">
                <option value="">-- Semua Keluhan --</option>
                @foreach ($diseaseList as $dis)
                    <option value="{{ $dis->id }}" {{ request('disease_id') == $dis->id ? 'selected' : '' }}>{{ $dis->nama_penyakit }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label text-muted fs-7 mb-1">Supplier</label>
            <select name="supplier_id" class="form-select bg-light">
                <option value="">-- Semua Supplier --</option>
                @foreach ($supplierList as $sup)
                    <option value="{{ $sup->KdSuplier }}" {{ request('supplier_id') == $sup->KdSuplier ? 'selected' : '' }}>{{ $sup->NmSupler }}</option>
                @endforeach
            </select>
        </div>
        <!-- Row 2 -->
        <div class="col-md-3">
            <label class="form-label text-muted fs-7 mb-1">Harga Minimum (Rp)</label>
            <input type="number" name="price_min" class="form-control bg-light" placeholder="Contoh: 1000" value="{{ request('price_min') }}">
        </div>
        <div class="col-md-3">
            <label class="form-label text-muted fs-7 mb-1">Harga Maksimum (Rp)</label>
            <input type="number" name="price_max" class="form-control bg-light" placeholder="Contoh: 20000" value="{{ request('price_max') }}">
        </div>
        <div class="col-md-3">
            <label class="form-label text-muted fs-7 mb-1">Status Stok</label>
            <select name="stok_status" class="form-select bg-light">
                <option value="">-- Semua Status --</option>
                <option value="tersedia" {{ request('stok_status') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                <option value="habis" {{ request('stok_status') == 'habis' ? 'selected' : '' }}>Habis</option>
            </select>
        </div>
        <div class="col-md-3 d-flex align-items-end gap-2">
            <button type="submit" class="btn btn-primary fw-semibold flex-grow-1"><i class="fa-solid fa-filter me-1"></i>Filter</button>
            <a href="{{ route('home') }}" class="btn btn-outline-secondary fw-semibold"><i class="fa-solid fa-rotate-left"></i></a>
        </div>
    </form>
</div>

<!-- Drug Catalog -->
<h3 class="fw-bold mb-4">Katalog Obat</h3>
<div class="row">
    @forelse ($obats as $obat)
        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card card-custom border-0 h-100">
                <div class="card-body d-flex flex-column">
                    <span class="badge bg-secondary-subtle text-secondary align-self-start mb-2 text-uppercase fs-7">{{ $obat->Jenis }}</span>
                    <h5 class="card-title fw-bold">
                        <a href="{{ route('obat.detail', $obat->KdObat) }}" class="text-decoration-none text-dark hover-primary">{{ $obat->NmObat }}</a>
                    </h5>
                    <p class="text-muted fs-7 mb-3"><i class="fa-solid fa-box me-1"></i> Stok: <span class="fw-semibold">{{ $obat->Stok }} {{ $obat->Satuan }}</span></p>
                    
                    <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted d-block fs-8">Harga Jual</span>
                            <span class="fw-bold text-primary fs-5">Rp {{ number_format($obat->HargaJual, 0, ',', '.') }}</span>
                        </div>
                        @auth
                            @if (auth()->user()->role === 'pelanggan')
                                <a href="{{ route('pelanggan.dashboard') }}?select={{ $obat->KdObat }}" class="btn btn-sm btn-primary rounded-pill px-3">Beli</a>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">Beli</a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12 text-center py-5">
            <i class="fa-solid fa-prescription-bottle fs-1 text-muted mb-3"></i>
            <p class="text-muted mb-0">Obat yang dicari tidak ditemukan.</p>
        </div>
    @endforelse
</div>

<!-- Pagination -->
<div class="d-flex justify-content-center mt-4">
    {{ $obats->links('pagination::bootstrap-5') }}
</div>
@endsection
