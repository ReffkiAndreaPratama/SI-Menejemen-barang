@extends('layouts.app')

@section('title', 'Import Aset')

@section('content')

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold">Import Aset Massal</h2>
            <p class="text-muted">Import data aset dari file Excel atau CSV</p>
        </div>
    </div>

    @if ($message = Session::get('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Sukses!</strong> {{ $message }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($message = Session::get('message'))
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            {{ $message }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <!-- LEFT - UPLOAD FORM -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title mb-3">Pilih File</h5>

                    <form action="{{ route('import.store') }}" method="POST" enctype="multipart/form-data" id="importForm">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">File (Excel/CSV)</label>
                            <input type="file" name="file" class="form-control @error('file') is-invalid @enderror"
                                accept=".xlsx,.xls,.csv" required>
                            @error('file')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label small text-muted">Format yang Diterima:</label>
                            <ul class="text-muted small">
                                <li>.xlsx (Excel)</li>
                                <li>.xls (Excel Lama)</li>
                                <li>.csv (Comma Separated)</li>
                            </ul>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-upload"></i> Upload & Import
                            </button>
                        </div>
                    </form>

                    <hr class="my-3">

                    <h6 class="mb-2">Bantuan</h6>
                    <p class="text-muted small">
                        Download template di bawah untuk melihat format file yang benar. Pastikan kolom sesuai dengan urutan: 
                        <strong>Kode Aset, Nama Barang, Ruangan, Kondisi, Status, Jumlah</strong>
                    </p>

                    <a href="{{ route('import.template') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-download"></i> Download Template
                    </a>
                </div>
            </div>
        </div>

        <!-- RIGHT - FORMAT GUIDE -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title mb-3">Format File</h5>

                    <div class="table-responsive">
                        <table class="table table-sm table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>Kolom</th>
                                    <th>Contoh</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><strong>Kode Aset</strong></td>
                                    <td>AS-001</td>
                                    <td>Unik, wajib</td>
                                </tr>
                                <tr>
                                    <td><strong>Nama Barang</strong></td>
                                    <td>Laptop Dell</td>
                                    <td>Harus ada di Master Data</td>
                                </tr>
                                <tr>
                                    <td><strong>Ruangan</strong></td>
                                    <td>Ruang Koordinator</td>
                                    <td>Harus ada di Master Data</td>
                                </tr>
                                <tr>
                                    <td><strong>Kondisi</strong></td>
                                    <td>Baik</td>
                                    <td>Default: Baik</td>
                                </tr>
                                <tr>
                                    <td><strong>Status</strong></td>
                                    <td>aktif</td>
                                    <td>aktif/maintenance</td>
                                </tr>
                                <tr>
                                    <td><strong>Jumlah</strong></td>
                                    <td>1</td>
                                    <td>Default: 1</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="alert alert-info alert-sm">
                        <i class="fas fa-info-circle"></i> <strong>Tips:</strong>
                        <ul class="mb-0 mt-2">
                            <li>Pastikan Master Data (Barang, Ruangan, Kondisi) sudah lengkap terlebih dahulu</li>
                            <li>Baris pertama adalah header (tidak akan diimport)</li>
                            <li>Baris dengan data tidak lengkap akan ditolak</li>
                            <li>Gunakan format yang konsisten untuk hasil terbaik</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- SAMPLE DATA -->
            <div class="card border-0 shadow-sm mt-3">
                <div class="card-body">
                    <h6 class="card-title mb-2">Contoh Data</h6>
<div class="table-responsive">
<table class="table table-sm table-bordered">
<thead class="table-light">
<tr>
<th>Kolom A</th>
<th>Kolom B</th>
<th>Kolom C</th>
<th>Kolom D</th>
<th>Kolom E</th>
<th>Kolom F</th>
</tr>
</thead>
<tbody>
<tr>
<td>AS-001</td>
<td>Laptop Dell</td>
<td>Ruang Koordinator</td>
<td>Baik</td>
<td>aktif</td>
<td>1</td>
</tr>
<tr>
<td>AS-002</td>
<td>Monitor LG</td>
<td>Ruang Koordinator</td>
<td>Baik</td>
<td>aktif</td>
<td>1</td>
</tr>
<tr>
<td>AS-003</td>
<td>Keyboard</td>
<td>Ruang Admin</td>
<td>Baik</td>
<td>aktif</td>
<td>5</td>
</tr>
<tr>
<td>AS-004</td>
<td>Mouse</td>
<td>Ruang Admin</td>
<td>Rusak</td>
<td>maintenance</td>
<td>2</td>
</tr>
</tbody>
</table>
</div>
<small class="text-muted">CSV format: <code>Kode,Nama,Ruangan,Kondisi,Status,Jumlah</code></small>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
