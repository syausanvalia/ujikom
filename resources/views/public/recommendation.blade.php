@extends('layouts.app')

@section('content')
<!-- Page Header -->
<div class="row align-items-center mb-5 bg-grad-primary text-white p-5 rounded-4 shadow-sm">
    <div class="col-lg-8">
        <h1 class="display-5 fw-bold mb-3"><i class="fa-solid fa-hand-holding-medical me-2"></i>Rekomendasi & Cari Obat Cerdas</h1>
        <p class="lead mb-0">Temukan obat dengan cepat berdasarkan gejala atau keluhan penyakit yang Anda rasakan menggunakan sistem pencarian pintar kami.</p>
    </div>
    <div class="col-lg-4 text-center d-none d-lg-block">
        <i class="fa-solid fa-stethoscope" style="font-size: 8rem; opacity: 0.15;"></i>
    </div>
</div>

<div class="row g-4">
    <!-- Search Inputs Column -->
    <div class="col-lg-4">
        <!-- 1. Dropdown Keluhan -->
        <div class="card card-custom border-0 p-4 mb-4">
            <h5 class="fw-bold mb-3 text-primary"><i class="fa-solid fa-disease me-2"></i>Pilih Berdasarkan Keluhan</h5>
            <form method="GET" action="{{ route('rekomendasi') }}" id="complaintForm">
                <div class="mb-3">
                    <label for="disease_id" class="form-label text-muted fs-7">Apa yang Anda rasakan?</label>
                    <select name="disease_id" id="disease_id" class="form-select bg-light" onchange="document.getElementById('complaintForm').submit()">
                        <option value="">-- Pilih Keluhan --</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $diseaseId == $cat->id ? 'selected' : '' }}>
                                {{ $cat->nama_penyakit }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </form>
        </div>

        <!-- 2. Smart Search -->
        <div class="card card-custom border-0 p-4">
            <h5 class="fw-bold mb-3 text-primary"><i class="fa-solid fa-brain me-2"></i>Smart Search</h5>
            <form method="GET" action="{{ route('rekomendasi') }}">
                <div class="mb-3">
                    <label for="query" class="form-label text-muted fs-7">Ketik keluhan Anda (natural language)</label>
                    <input type="text" name="query" id="query" class="form-control bg-light" 
                           placeholder="Contoh: Saya sedang demam / Obat sakit kepala" 
                           value="{{ $searchQuery }}">
                    <div class="form-text fs-8 text-muted mt-2">
                        Sistem mendeteksi kata kunci gejala secara otomatis.
                    </div>
                </div>
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary fw-semibold">Cari Solusi</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Recommendations Result Column -->
    <div class="col-lg-8">
        <div class="card card-custom border-0 p-4 h-100 d-flex flex-column">
            @if ($selectedCategory || $searchQuery)
                <div class="border-bottom pb-3 mb-4">
                    <h5 class="fw-bold mb-1">
                        @if ($selectedCategory)
                            <i class="fa-solid fa-circle-check text-success me-2"></i>Keluhan Terdeteksi: <span class="text-primary">{{ $selectedCategory->nama_penyakit }}</span>
                        @else
                            <i class="fa-solid fa-magnifying-glass text-primary me-2"></i>Pencarian: <span class="text-primary">"{{ $searchQuery }}"</span>
                        @endif
                    </h5>
                    @if ($selectedCategory && $selectedCategory->deskripsi)
                        <p class="text-muted fs-7 mb-0 mt-2"><i class="fa-solid fa-info-circle me-1"></i> {{ $selectedCategory->deskripsi }}</p>
                    @endif
                </div>

                <!-- Recommended Drugs List -->
                <div class="row g-3 flex-grow-1">
                    @forelse ($obats as $obat)
                        <div class="col-md-6">
                            <div class="card border border-light-subtle rounded-3 h-100 shadow-sm d-flex flex-column hover-primary">
                                <div class="card-body d-flex flex-column">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <span class="badge bg-primary-subtle text-primary text-uppercase fs-8">{{ $obat->Jenis }}</span>
                                        <span class="badge bg-secondary-subtle text-secondary fs-8"><i class="fa-solid fa-box me-1"></i>Stok: {{ $obat->Stok }}</span>
                                    </div>
                                    <h5 class="fw-bold text-dark mb-2">{{ $obat->NmObat }}</h5>
                                    <p class="text-muted fs-7 mb-3 flex-grow-1">{{ Str::limit($obat->deskripsi ?? 'Tidak ada deskripsi detail obat.', 85) }}</p>
                                    
                                    <div class="border-top pt-3 mt-auto d-flex justify-content-between align-items-center">
                                        <div>
                                            <span class="text-muted d-block fs-8">Harga Jual</span>
                                            <span class="fw-bold text-primary fs-5">Rp {{ number_format($obat->HargaJual, 0, ',', '.') }}</span>
                                        </div>
                                        <div class="d-flex gap-1">
                                            <a href="{{ route('obat.detail', $obat->KdObat) }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                                                Detail
                                            </a>
                                            @auth
                                                @if (auth()->user()->role === 'pelanggan')
                                                    <a href="{{ route('pelanggan.dashboard') }}?select={{ $obat->KdObat }}#KdObat" class="btn btn-sm btn-primary rounded-pill px-3">Beli</a>
                                                @endif
                                            @else
                                                <a href="{{ route('login') }}" class="btn btn-sm btn-primary rounded-pill px-3">Beli</a>
                                            @endauth
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center my-auto py-5">
                            <i class="fa-solid fa-prescription-bottle fs-1 text-muted mb-3"></i>
                            <p class="text-muted mb-0">Rekomendasi obat untuk keluhan ini tidak ditemukan atau sedang kosong.</p>
                        </div>
                    @endforelse
                </div>
            @else
                <div class="text-center my-auto py-5">
                    <i class="fa-solid fa-heart-pulse text-primary mb-3" style="font-size: 4rem; opacity: 0.8;"></i>
                    <h5 class="fw-bold">Silakan Pilih Keluhan atau Gunakan Smart Search</h5>
                    <p class="text-muted fs-7 col-md-8 mx-auto">Masukkan keluhan atau penyakit yang sedang Anda rasakan untuk melihat rekomendasi obat-obatan terbaik dari tim medis kami.</p>
                </div>
            @endif

            <!-- Health Disclaimer Box -->
            <div class="mt-4 p-3 bg-warning-subtle border border-warning-subtle text-warning-emphasis rounded-3 d-flex align-items-center gap-3">
                <i class="fa-solid fa-triangle-exclamation fs-3 text-warning"></i>
                <div class="fs-8">
                    <strong>Pemberitahuan Kesehatan / Disclaimer:</strong> Rekomendasi obat hanya sebagai informasi. Konsultasikan dengan apoteker atau tenaga medis sebelum penggunaan obat.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
