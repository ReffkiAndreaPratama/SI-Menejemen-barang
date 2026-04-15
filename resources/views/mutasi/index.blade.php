@extends('layouts.app')

@section('title', 'Mutasi Barang')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #059669, #10b981); color: white; border-radius: 16px;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="mb-1 text-white-50 fw-semibold text-uppercase" style="font-size: 0.8rem;">Total Barang Masuk</p>
                        <h2 class="mb-0 fw-bold display-6">{{ $assets->sum('total_masuk') ?? 0 }}</h2>
                    </div>
                    <div class="rounded-circle p-3 bg-white bg-opacity-25">
                        <i class="fas fa-arrow-down fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #dc2626, #ef4444); color: white; border-radius: 16px;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="mb-1 text-white-50 fw-semibold text-uppercase" style="font-size: 0.8rem;">Total Barang Keluar</p>
                        <h2 class="mb-0 fw-bold display-6">{{ $assets->sum('total_keluar') ?? 0 }}</h2>
                    </div>
                    <div class="rounded-circle p-3 bg-white bg-opacity-25">
                        <i class="fas fa-arrow-up fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #1e40af, #3b82f6); color: white; border-radius: 16px;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="mb-1 text-white-50 fw-semibold text-uppercase" style="font-size: 0.8rem;">Total Stok Saat Ini</p>
                        <h2 class="mb-0 fw-bold display-6">{{ $assets->sum('jumlah') }}</h2>
                    </div>
                    <div class="rounded-circle p-3 bg-white bg-opacity-25">
                        <i class="fas fa-boxes fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Form Barang Masuk -->
    <div class="col-md-6">
        <div class="card border-0 shadow-sm" style="border-radius: 16px;">
            <div class="card-header bg-white border-0 pt-4 pb-0">
                <h5 class="fw-bold text-success"><i class="fas fa-arrow-down me-2"></i>Barang Masuk</h5>
            </div>
            <div class="card-body p-4">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <form action="{{ route('mutasi.masuk') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Tanggal</label>
                            <input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">No. Referensi</label>
                            <input type="text" name="no_referensi" class="form-control" placeholder="Contoh: BM-001">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pilih Barang</label>
                        <select name="barang_id" class="form-select" required>
                            <option value="">-- Pilih Barang --</option>
                            @foreach($assets as $asset)
                                <option value="{{ $asset->id }}">{{ $asset->kode_barang }} - {{ $asset->nama_barang }} (Stok: {{ $asset->jumlah ?? 0 }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Jumlah</label>
                            <input type="number" name="jumlah" class="form-control" min="1" value="1" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Sumber/Supplier</label>
                            <input type="text" name="sumber" class="form-control" placeholder="Contoh: Supplier ABC">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="2" placeholder="Contoh: Pembelian baru dari supplier"></textarea>
                    </div>
                    <button type="submit" class="btn btn-success w-100 fw-semibold">
                        <i class="fas fa-plus-circle me-2"></i>Simpan Barang Masuk
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Form Barang Keluar -->
    <div class="col-md-6">
        <div class="card border-0 shadow-sm" style="border-radius: 16px;">
            <div class="card-header bg-white border-0 pt-4 pb-0">
                <h5 class="fw-bold text-danger"><i class="fas fa-arrow-up me-2"></i>Barang Keluar</h5>
            </div>
            <div class="card-body p-4">
                @if(session('success_keluar'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success_keluar') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if(session('error_keluar'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error_keluar') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <form action="{{ route('mutasi.keluar') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Tanggal</label>
                            <input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">No. Referensi</label>
                            <input type="text" name="no_referensi" class="form-control" placeholder="Contoh: BK-001">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pilih Barang</label>
                        <select name="barang_id" class="form-select" required>
                            <option value="">-- Pilih Barang --</option>
                            @foreach($assets as $asset)
                                <option value="{{ $asset->id }}">{{ $asset->kode_barang }} - {{ $asset->nama_barang }} (Stok: {{ $asset->jumlah ?? 0 }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Jumlah</label>
                            <input type="number" name="jumlah" class="form-control" min="1" value="1" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Tujuan</label>
                            <input type="text" name="tujuan" class="form-control" placeholder="Contoh: Ruang Meeting">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="2" placeholder="Contoh: Digunakan untuk kebutuhan operasional"></textarea>
                    </div>
                    <button type="submit" class="btn btn-danger w-100 fw-semibold">
                        <i class="fas fa-minus-circle me-2"></i>Simpan Barang Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="mt-4">
    <a href="{{ route('mutasi.riwayat') }}" class="btn btn-outline-primary">
        <i class="fas fa-history me-2"></i>Lihat Riwayat Mutasi
    </a>
</div>
@endsection