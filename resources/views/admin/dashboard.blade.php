@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h2 class="fw-bold mb-1">Dashboard Admin</h2>
        <p class="text-muted">Apotek Sehat - Panel Utama Manajemen Sistem dan Integrasi Data</p>
    </div>
</div>

<!-- Admin Stats Row -->
<div class="row g-4 mb-5">
    <div class="col-lg-3 col-sm-6">
        <div class="card card-custom border-0 p-4 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted text-uppercase fw-semibold fs-8">Apoteker</span>
                    <h2 class="fw-bold mb-0 mt-1">{{ $totalApoteker }}</h2>
                </div>
                <div class="p-3 bg-primary-subtle text-primary rounded-3">
                    <i class="fa-solid fa-user-doctor fs-3"></i>
                </div>
            </div>
            <a href="{{ route('admin.apoteker.index') }}" class="text-primary mt-3 text-decoration-none fs-8 fw-semibold">
                Kelola Apoteker <i class="fa-solid fa-arrow-right ms-1"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-3 col-sm-6">
        <div class="card card-custom border-0 p-4 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted text-uppercase fw-semibold fs-8">Supplier</span>
                    <h2 class="fw-bold mb-0 mt-1">{{ $totalSupplier }}</h2>
                </div>
                <div class="p-3 bg-info-subtle text-info rounded-3">
                    <i class="fa-solid fa-truck-field fs-3"></i>
                </div>
            </div>
            <a href="{{ route('admin.obat_supplier.index') }}#tambah-supplier" class="text-info mt-3 text-decoration-none fs-8 fw-semibold">
                Kelola Supplier <i class="fa-solid fa-arrow-right ms-1"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-3 col-sm-6">
        <div class="card card-custom border-0 p-4 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted text-uppercase fw-semibold fs-8">Total Obat</span>
                    <h2 class="fw-bold mb-0 mt-1">{{ $totalObat }}</h2>
                </div>
                <div class="p-3 bg-success-subtle text-success rounded-3">
                    <i class="fa-solid fa-pills fs-3"></i>
                </div>
            </div>
            <a href="{{ route('admin.obat_supplier.index') }}#daftar-obat" class="text-success mt-3 text-decoration-none fs-8 fw-semibold">
                Cek Stok Obat <i class="fa-solid fa-arrow-right ms-1"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-3 col-sm-6">
        <div class="card card-custom border-0 p-4 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted text-uppercase fw-semibold fs-8">Pelanggan Terdaftar</span>
                    <h2 class="fw-bold mb-0 mt-1">{{ $totalPelanggan }}</h2>
                </div>
                <div class="p-3 bg-warning-subtle text-warning rounded-3">
                    <i class="fa-solid fa-users fs-3"></i>
                </div>
            </div>
            <a href="{{ route('admin.laporan') }}?tab=pelanggan" class="text-warning mt-3 text-decoration-none fs-8 fw-semibold">
                Lihat Pelanggan <i class="fa-solid fa-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</div>

<!-- Financial Summary Row -->
<div class="row g-4 mb-5">
    <div class="col-md-6">
        <div class="card card-custom border-0 p-4 bg-grad-purple-light">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-uppercase fw-bold fs-8 mb-1" style="color: #6d28d9 !important;">Total Pendapatan Penjualan</h6>
                    <h2 class="fw-bold mb-0" style="color: #4c1d95 !important;">Rp {{ number_format($totalSalesRevenue, 0, ',', '.') }}</h2>
                    <small style="color: #7c3aed !important;">Akumulasi seluruh transaksi pembelian oleh pelanggan</small>
                </div>
                <div class="p-3 bg-white rounded-3 text-primary shadow-sm">
                    <i class="fa-solid fa-wallet fs-2"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card card-custom border-0 p-4 bg-grad-red-light">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-uppercase fw-bold fs-8 mb-1" style="color: #991b1b !important;">Total Pengeluaran Pembelian (Restock)</h6>
                    <h2 class="fw-bold mb-0" style="color: #7f1d1d !important;">Rp {{ number_format($totalRestockCost, 0, ',', '.') }}</h2>
                    <small style="color: #b91c1c !important;">Akumulasi pengeluaran belanja obat dari supplier</small>
                </div>
                <div class="p-3 bg-white rounded-3 text-danger shadow-sm">
                    <i class="fa-solid fa-circle-arrow-down fs-2"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Disease & Symptoms Analytics -->
<div class="row g-4 mb-5">
    <div class="col-lg-6">
        <div class="card card-custom border-0 p-4 h-100">
            <h5 class="fw-bold mb-3"><i class="fa-solid fa-virus-covid text-primary me-2"></i>Penyakit yang Paling Banyak Dicari</h5>
            <div style="position: relative; height: 280px; width: 100%;">
                <canvas id="diseaseSearchesChart"></canvas>
            </div>
        </div>
    </div>
    
    <div class="col-lg-6">
        <div class="card card-custom border-0 p-4 h-100">
            <h5 class="fw-bold mb-3"><i class="fa-solid fa-ranking-star text-primary me-2"></i>Obat Terlaris Berdasarkan Kategori</h5>
            <div style="position: relative; height: 280px; width: 100%;">
                <canvas id="bestSellingChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Monthly Performance & Quick Actions -->
<div class="row">
    <div class="col-lg-6 mb-4">
        <div class="card card-custom border-0 p-4 h-100">
            <h5 class="fw-bold mb-4"><i class="fa-solid fa-chart-line text-primary me-2"></i>Rekapitulasi Volume Penjualan Bulanan</h5>
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0">
                    <thead>
                        <tr class="text-muted border-bottom">
                            <th>Bulan</th>
                            <th class="text-end">Jumlah Obat Terjual</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($salesPerMonth as $data)
                            <tr>
                                <td class="py-2 fw-medium">{{ \Carbon\Carbon::parse($data->month . '-01')->format('F Y') }}</td>
                                <td class="text-end py-2 fw-bold text-primary">{{ $data->total_qty }} unit</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-center text-muted py-4">Belum ada volume penjualan yang terekam.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6 mb-4">
        <div class="card card-custom border-0 p-4 h-100">
            <h5 class="fw-bold mb-3"><i class="fa-solid fa-circle-info text-info me-2"></i>Informasi Sistem & Akses</h5>
            <p class="text-muted fs-7">Sebagai Admin, Anda memegang hak akses tertinggi dalam mengelola database supplier, memvalidasi data obat, serta mendaftarkan kredensial apoteker baru.</p>
            <hr>
            <div class="row g-2">
                <div class="col-6">
                    <a href="{{ route('admin.apoteker.index') }}" class="btn btn-outline-primary d-block py-3 text-center fw-semibold rounded-3">
                        <i class="fa-solid fa-user-doctor d-block fs-3 mb-2"></i> Daftar Apoteker
                    </a>
                </div>
                <div class="col-6">
                    <a href="{{ route('admin.obat_supplier.index') }}" class="btn btn-outline-info d-block py-3 text-center fw-semibold rounded-3">
                        <i class="fa-solid fa-truck-field d-block fs-3 mb-2"></i> Obat & Supplier
                    </a>
                </div>
                <div class="col-6">
                    <a href="{{ route('admin.laporan') }}?tab=pembelian" class="btn btn-outline-success d-block py-3 text-center fw-semibold rounded-3">
                        <i class="fa-solid fa-dolly d-block fs-3 mb-2"></i> Restock Obat
                    </a>
                </div>
                <div class="col-6">
                    <a href="{{ route('admin.laporan') }}" class="btn btn-outline-warning d-block py-3 text-center fw-semibold rounded-3">
                        <i class="fa-solid fa-file-invoice-dollar d-block fs-3 mb-2"></i> Laporan Keuangan
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        // 1. Doughnut Chart for Disease Searches
        const searchesCtx = document.getElementById('diseaseSearchesChart').getContext('2d');
        const searchLabels = @json($diseaseSearches->pluck('nama_penyakit'));
        const searchData = @json($diseaseSearches->pluck('count'));
        const totalSearches = {{ $totalSearches ?: 1 }};
        const searchPercentages = searchData.map(val => ((val / totalSearches) * 100).toFixed(1));

        new Chart(searchesCtx, {
            type: 'doughnut',
            data: {
                labels: searchLabels.map((lbl, idx) => `${lbl} (${searchPercentages[idx]}%)`),
                datasets: [{
                    data: searchData,
                    backgroundColor: [
                        '#7c3aed', '#a855f7', '#ec4899', '#f43f5e', 
                        '#10b981', '#0ea5e9', '#f59e0b', '#6b7280'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right',
                        labels: {
                            font: { family: 'Inter', size: 11 }
                        }
                    }
                }
            }
        });

        // 2. Bar Chart for Best Selling Drugs per Disease Category
        const sellingCtx = document.getElementById('bestSellingChart').getContext('2d');
        const sellingLabels = @json($bestSellingByDisease->pluck('nama_penyakit'));
        const sellingData = @json($bestSellingByDisease->pluck('total_sold'));

        new Chart(sellingCtx, {
            type: 'bar',
            data: {
                labels: sellingLabels,
                datasets: [{
                    label: 'Unit Terjual',
                    data: sellingData,
                    backgroundColor: 'rgba(124, 58, 237, 0.7)',
                    borderColor: '#7c3aed',
                    borderWidth: 1.5,
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 5 }
                    }
                },
                plugins: {
                    legend: { display: false }
                }
            }
        });
    });
</script>
@endsection
