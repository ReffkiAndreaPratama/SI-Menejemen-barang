<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Aset - {{ $asset->kode_barang }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8fafc; padding: 20px; font-family: 'Inter', sans-serif;}
        .card-detail { max-width: 600px; margin: 20px auto; border: 0; box-shadow: 0 4px 12px rgba(0,0,0,0.1); border-radius: 12px; }
        .detail-header { background: linear-gradient(135deg, #1e293b, #3b82f6); color: white; border-radius: 12px 12px 0 0; padding: 20px; text-align: center; }
    </style>
</head>
<body>

<div class="container">
    <div class="card card-detail">
        <div class="detail-header">
            <h4 class="mb-0">{{ $asset->nama_barang }}</h4>
            <span class="badge bg-light text-dark mt-2">{{ $asset->kode_barang }}</span>
        </div>
        <div class="card-body p-4">
            <table class="table table-borderless">
                <tr><th width="40%">Kategori</th><td>: {{ $asset->kategori }}</td></tr>
                <tr><th>Ruangan</th><td>: {{ $asset->ruangan }}</td></tr>
                <tr><th>Kondisi</th><td>: {{ $asset->kondisi }}</td></tr>
                <tr><th>Stok Saat Ini</th><td>: {{ $asset->jumlah }}</td></tr>
                <tr><th>Total Masuk</th><td>: {{ $asset->total_masuk ?? 0 }}</td></tr>
                <tr><th>Total Keluar</th><td>: {{ $asset->total_keluar ?? 0 }}</td></tr>
                <tr><th>Tgl Perolehan</th><td>: {{ date('d-m-Y', strtotime($asset->tanggal_perolehan)) }}</td></tr>
                <tr><th>Status</th>
                    <td>: 
                        @if($asset->status == 'Aktif') <span class="badge bg-success">Aktif</span>
                        @else <span class="badge bg-secondary">{{ $asset->status }}</span>
                        @endif
                    </td>
                </tr>
                <tr><th>Keterangan</th><td>: {{ $asset->keterangan ?: '-' }}</td></tr>
            </table>
            <hr class="text-muted">
            <h6 class="fw-bold mb-3 d-flex align-items-center">
                <i class="fas fa-history me-2 text-primary"></i> Riwayat Aktivitas & Mutasi
            </h6>
            
            <div class="table-responsive">
                <table class="table table-sm table-hover" style="font-size: 0.85rem;">
                    <thead class="table-light">
                        <tr>
                            <th>Waktu</th>
                            <th>Anggota</th>
                            <th>Status/Aksi</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($asset->riwayatMutasi as $mutasi)
                            <tr>
                                <td class="text-muted">{{ $mutasi->created_at->format('d-m-Y H:i') }}</td>
                                <td>{{ $mutasi->user ? $mutasi->user->name : 'Sistem' }}</td>
                                <td><span class="badge bg-secondary">{{ $mutasi->aksi }}</span></td>
                                <td>{{ $mutasi->keterangan }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-2">Belum ada riwayat tercatat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="text-center mt-4">
                <a href="{{ route('assets.index') }}" class="btn btn-outline-primary px-4">Tutup & Kembali</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>
