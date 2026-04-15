@extends('layouts.app')

@section('title', 'Dashboard Monitoring')

@section('content')
<!-- Include Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="container-fluid px-4 py-4">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1" style="color: #1e293b; letter-spacing: -0.5px;">Dashboard Monitoring</h2>
            <p class="text-muted mb-0">Ringkasan real-time inventaris aset RBTV</p>
        </div>
        <div class="text-end">
            <div class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-semibold">
                <i class="fas fa-clock me-1"></i> {{ date('l, d F Y') }}
            </div>
        </div>
    </div>

    <!-- Stats Cards (4 Columns) -->
    <div class="row g-4 mb-4">
        <!-- Card 1: Total Barang -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card stat-card border-0 shadow-sm h-100 overflow-hidden" style="background: linear-gradient(135deg, #1e40af, #3b82f6); color: white;">
                <div class="card-body p-4 position-relative">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="mb-1 text-white-50 fw-semibold text-uppercase" style="font-size: 0.85rem; letter-spacing: 1px;">Total Keseluruhan</p>
                            <h2 class="mb-0 fw-bold display-5">{{ number_format($totalAset) }}</h2>
                        </div>
                        <div class="stat-icon-wrapper rounded-circle p-3 bg-white bg-opacity-25 backdrop-blur">
                            <i class="fas fa-boxes fs-3 text-white"></i>
                        </div>
                    </div>
                </div>
                <!-- decorative blob -->
                <div class="position-absolute rounded-circle bg-white opacity-10" style="width: 150px; height: 150px; top: -50px; right: -30px;"></div>
            </div>
        </div>

        <!-- Card 2: Barang Baik -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card stat-card border-0 shadow-sm h-100 overflow-hidden" style="background: linear-gradient(135deg, #065f46, #10b981); color: white;">
                <div class="card-body p-4 position-relative">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="mb-1 text-white-50 fw-semibold text-uppercase" style="font-size: 0.85rem; letter-spacing: 1px;">Kondisi Baik</p>
                            <h2 class="mb-0 fw-bold display-5">{{ number_format($asetBaik) }}</h2>
                        </div>
                        <div class="stat-icon-wrapper rounded-circle p-3 bg-white bg-opacity-25 backdrop-blur">
                            <i class="fas fa-check-circle fs-3 text-white"></i>
                        </div>
                    </div>
                </div>
                <div class="position-absolute rounded-circle bg-white opacity-10" style="width: 150px; height: 150px; bottom: -50px; left: -30px;"></div>
            </div>
        </div>

        <!-- Card 3: Barang Rusak -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card stat-card border-0 shadow-sm h-100 overflow-hidden" style="background: linear-gradient(135deg, #991b1b, #ef4444); color: white;">
                <div class="card-body p-4 position-relative">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="mb-1 text-white-50 fw-semibold text-uppercase" style="font-size: 0.85rem; letter-spacing: 1px;">Butuh Perbaikan</p>
                            <h2 class="mb-0 fw-bold display-5">{{ number_format($asetRusak) }}</h2>
                        </div>
                        <div class="stat-icon-wrapper rounded-circle p-3 bg-white bg-opacity-25 backdrop-blur">
                            <i class="fas fa-exclamation-triangle fs-3 text-white"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 4: Ruangan -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card stat-card border-0 shadow-sm h-100 overflow-hidden" style="background: linear-gradient(135deg, #4c1d95, #8b5cf6); color: white;">
                <div class="card-body p-4 position-relative">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="mb-1 text-white-50 fw-semibold text-uppercase" style="font-size: 0.85rem; letter-spacing: 1px;">Total Ruangan</p>
                            <h2 class="mb-0 fw-bold display-5">{{ number_format($totalRuangan) }}</h2>
                        </div>
                        <div class="stat-icon-wrapper rounded-circle p-3 bg-white bg-opacity-25 backdrop-blur">
                            <i class="fas fa-door-open fs-3 text-white"></i>
                        </div>
                    </div>
                </div>
                <div class="position-absolute rounded-circle bg-white opacity-10" style="width: 150px; height: 150px; top: 10px; right: -75px;"></div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="row g-4 mb-4">
        <!-- Pie Chart -->
        <div class="col-12 col-lg-5">
            <div class="card border-0 shadow-sm h-100 chart-card">
                <div class="card-header bg-white border-0 pt-4 pb-0">
                    <h5 class="fw-bold mb-0 text-slate-800"><i class="fas fa-chart-pie me-2 text-primary"></i>Distribusi Kondisi</h5>
                </div>
                <div class="card-body d-flex justify-content-center align-items-center">
                    <div style="height: 280px; width: 100%;">
                        <canvas id="kondisiChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bar Chart -->
        <div class="col-12 col-lg-7">
            <div class="card border-0 shadow-sm h-100 chart-card">
                <div class="card-header bg-white border-0 pt-4 pb-0">
                    <h5 class="fw-bold mb-0 text-slate-800"><i class="fas fa-chart-bar me-2 text-primary"></i>Top 5 Kategori Barang</h5>
                </div>
                <div class="card-body">
                    <div style="height: 280px; width: 100%;">
                        <canvas id="kategoriChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Table Section -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4 pb-3 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-slate-800"><i class="fas fa-history me-2 text-secondary"></i>Barang Terbaru Ditambahkan</h5>
                    <a href="{{ route('assets.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">Lihat Semua <i class="fas fa-arrow-right ms-1"></i></a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4 border-0 text-uppercase text-muted" style="font-size: 0.8rem; letter-spacing: 0.5px;">Kode</th>
                                    <th class="border-0 text-uppercase text-muted" style="font-size: 0.8rem; letter-spacing: 0.5px;">Barang</th>
                                    <th class="border-0 text-uppercase text-muted" style="font-size: 0.8rem; letter-spacing: 0.5px;">Kategori</th>
                                    <th class="border-0 text-uppercase text-muted" style="font-size: 0.8rem; letter-spacing: 0.5px;">Kondisi</th>
                                    <th class="border-0 text-uppercase text-muted" style="font-size: 0.8rem; letter-spacing: 0.5px;">Status</th>
                                    <th class="pe-4 border-0 text-uppercase text-muted text-end" style="font-size: 0.8rem; letter-spacing: 0.5px;">Ruangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentAssets as $asset)
                                <tr>
                                    <td class="ps-4"><span class="badge bg-secondary bg-opacity-10 text-secondary">{{ $asset->kode_barang }}</span></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-3">
                                                <i class="fas fa-box text-primary"></i>
                                            </div>
                                            <div>
                                                <div class="fw-semibold text-slate-800">{{ $asset->nama_barang }}</div>
                                                <div class="text-muted small">Qty: {{ $asset->jumlah }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $asset->kategori }}</td>
                                    <td>
                                        @if($asset->kondisi === 'Baik')
                                            <span class="text-success fw-semibold"><i class="fas fa-circle ms-1" style="font-size: 8px;"></i> Baik</span>
                                        @else
                                            <span class="text-danger fw-semibold"><i class="fas fa-circle ms-1" style="font-size: 8px;"></i> {{ $asset->kondisi }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($asset->status === 'Aktif')
                                            <span class="badge bg-success rounded-pill px-3 py-2">Aktif</span>
                                        @else
                                            <span class="badge bg-warning text-dark rounded-pill px-3 py-2">{{ $asset->status }}</span>
                                        @endif
                                    </td>
                                    <td class="pe-4 text-end text-muted">{{ $asset->ruangan }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">Belum ada barang terdaftar.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Dashboard Styles */
.text-slate-800 { color: #1e293b; }
.backdrop-blur { backdrop-filter: blur(4px); }

.stat-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border-radius: 16px;
}
.stat-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04) !important;
}

.chart-card {
    border-radius: 16px;
    transition: all 0.3s ease;
}
.chart-card:hover {
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1) !important;
}

.table > :not(caption) > * > * {
    padding: 1rem 0.5rem;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. Setup Pie Chart (Kondisi)
    const ctxKondisi = document.getElementById('kondisiChart').getContext('2d');
    
    const kondisiLabels = {!! json_encode($kondisiDistribusi->pluck('kondisi')) !!};
    const kondisiData = {!! json_encode($kondisiDistribusi->pluck('total')) !!};
    
    // Dynamic color generation for variety
    const pieColors = [
        '#10b981', // green for baik
        '#f59e0b', // yellow for rusak ringan
        '#ef4444', // red for rusak berat
        '#6366f1', '#8b5cf6', '#ec4899'
    ];

    new Chart(ctxKondisi, {
        type: 'doughnut',
        data: {
            labels: kondisiLabels,
            datasets: [{
                data: kondisiData,
                backgroundColor: pieColors,
                borderWidth: 0,
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: {
                legend: { position: 'bottom', labels: { usePointStyle: true, padding: 20 } }
            }
        }
    });

    // 2. Setup Bar Chart (Kategori)
    const ctxKategori = document.getElementById('kategoriChart').getContext('2d');
    
    const kategoriLabels = {!! json_encode($kategoriDistribusi->pluck('kategori')) !!};
    const kategoriData = {!! json_encode($kategoriDistribusi->pluck('total')) !!};

    new Chart(ctxKategori, {
        type: 'bar',
        data: {
            labels: kategoriLabels,
            datasets: [{
                label: 'Jumlah Aset',
                data: kategoriData,
                backgroundColor: 'rgba(59, 130, 246, 0.8)',
                borderColor: 'rgb(37, 99, 235)',
                borderWidth: 1,
                borderRadius: 6,
                barThickness: 'flex',
                maxBarThickness: 45
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 },
                    grid: { borderDash: [4, 4], color: '#e2e8f0' }
                },
                x: {
                    grid: { display: false }
                }
            }
        }
    });
});
</script>
@endsection
