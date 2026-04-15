@extends('layouts.app')

@section('title', 'Ambil Laporan')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col">
            <div class="d-flex align-items-center gap-3">
                <i class="fas fa-chart-bar" style="font-size: 32px; color: #3b82f6;"></i>
                <div>
                    <h2 class="mb-1">📊 Ambil Laporan</h2>
                    <p class="text-muted mb-0">Pilih jenis laporan yang ingin diambil/export</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- LAPORAN ASET -->
        <div class="col-lg-4 col-md-6">
            <div class="card h-100 shadow-sm border-0 hover-lift">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-primary bg-opacity-10 p-3 rounded-circle me-3">
                            <i class="fas fa-laptop text-primary fs-4"></i>
                        </div>
                        <div>
                            <h5 class="card-title mb-1">Laporan Aset Lengkap</h5>
                            <small class="text-muted">Data aset keseluruhan</small>
                        </div>
                    </div>
                    <div class="flex-grow-1 d-flex align-items-center">
                        <a href="{{ route('laporan.aset') }}" class="btn btn-primary btn-lg w-100">
                            <i class="fas fa-eye"></i> Lihat Laporan
                        </a>
                    </div>
                    <div class="mt-3 pt-3 border-top">
                        <div class="d-grid gap-2">
                            <a href="{{ route('laporan.aset.cetak') }}" class="btn btn-outline-info btn-sm">
                                <i class="fas fa-print"></i> Cetak PDF
                            </a>
                            <a href="{{ route('laporan.aset.export') }}" class="btn btn-success btn-sm">
                                <i class="fas fa-file-excel"></i> Export CSV
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.hover-lift {
    transition: all 0.3s ease;
}

.hover-lift:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1) !important;
}

.card {
    border-radius: 12px;
}

.card-title {
    color: #1e293b;
    font-weight: 600;
}

.btn-lg {
    font-size: 1rem;
    padding: 12px 20px;
}
</style>

@endsection
