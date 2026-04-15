@extends('layouts.app')

@section('title', 'Kelola Barang')

@section('content')
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0 fw-bold text-primary"><i class="fas fa-database me-2"></i>Daftar Data Barang</h5>
            <div>
                <button type="submit" form="batchPrintForm" class="btn btn-warning text-white me-2" id="btnBatchPrint" disabled>
                    <i class="fas fa-print"></i> Cetak QR Terpilih
                </button>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
                    <i class="fas fa-plus"></i> Tambah Data
                </button>
            </div>
        </div>

        <!-- Search & Filter -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="fas fa-search"></i></span>
                    <input type="text" class="form-control" placeholder="Cari kode atau nama barang..." id="searchInput">
                </div>
            </div>
            <div class="col-md-2">
                <select class="form-select" id="filterKategori">
                    <option value="">Semua Kategori</option>
                    @foreach($assets->pluck('kategori')->unique() as $k)
                        <option value="{{ $k }}">{{ $k }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select class="form-select" id="filterRuangan">
                    <option value="">Semua Ruangan</option>
                    @foreach($assets->pluck('ruangan')->unique() as $r)
                        <option value="{{ $r }}">{{ $r }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select class="form-select" id="filterKondisi">
                    <option value="">Semua Kondisi</option>
                    <option value="Baik">Baik</option>
                    <option value="Rusak Ringan">Rusak Ringan</option>
                    <option value="Rusak Berat">Rusak Berat</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-outline-secondary w-100" onclick="resetFilter()">
                    <i class="fas fa-redo"></i> Reset
                </button>
            </div>
        </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <form action="{{ route('qrcode.batch-print') }}" method="POST" id="batchPrintForm" target="_blank">
            @csrf
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th width="30"><input type="checkbox" class="form-check-input" id="selectAll"></th>
                        <th width="80">Foto</th>
                        <th>Kode</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Ruangan</th>
                        <th>Kondisi</th>
                        <th>Jumlah</th>
                        <th>Tgl Perolehan</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>

                    </tr>
                </thead>
                <tbody>
                    @forelse($assets as $item)
                        <tr>
                            <td class="text-center">
                                <input type="checkbox" name="asset_ids[]" value="{{ $item->id }}" form="batchPrintForm" class="form-check-input asset-checkbox">
                            </td>
                            <!-- REMOVE _method from here to fix POST/DELETE conflict -->
                            <td>
                                @if($item->foto)
                                    <img src="{{ asset('foto_aset/' . $item->foto) }}" 
                                         alt="Foto {{ $item->nama_barang }}" 
                                         style="width: 50px; height: 50px; object-fit: cover; border-radius: 6px; border: 1px solid #ddd;"
                                         class="img-thumbnail">
                                @else
                                    <div style="width: 50px; height: 50px; background: #f8f9fa; border: 2px dashed #dee2e6; border-radius: 6px; display: flex; align-items: center; justify-content: center; font-size: 12px; color: #6c757d;">
                                        📷
                                    </div>
                                @endif
                            </td>
                            <td><strong>{{ $item->kode_barang }}</strong></td>
                            <td>{{ $item->nama_barang }}</td>
                            <td>{{ $item->kategori }}</td>
                            <td>{{ $item->ruangan }}</td>
                            <td>{{ $item->kondisi }}</td>
                            <td>{{ $item->jumlah }}</td>
                            <td>{{ date('d-m-Y', strtotime($item->tanggal_perolehan)) }}</td>
                            <td>
                                @if($item->status == 'Aktif')
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-secondary">{{ $item->status }}</span>
                                @endif
                            </td>

                            <td class="text-end">
                                <div class="d-flex justify-content-end gap-1">
                                    <a href="{{ route('assets.detail', $item->id) }}" class="btn btn-sm btn-info text-white" title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    
                                    <a href="{{ route('qrcode.generate', $item->id) }}" target="_blank" class="btn btn-sm btn-warning text-white" title="Lihat QR Code">
                                        <i class="fas fa-qrcode"></i>
                                    </a>
                                    
                                    <a href="{{ route('qrcode.download', $item->id) }}" target="_blank" class="btn btn-sm btn-secondary" title="Download QR">
                                        <i class="fas fa-download"></i>
                                    </a>

                                    <button class="btn btn-sm btn-primary" title="Edit Data"
                                        data-bs-toggle="modal" data-bs-target="#editModal{{ $item->id }}">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    
                                    <form action="{{ route('assets.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Hapus Data">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        <!-- Modal Edit -->
                        <div class="modal fade" id="editModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">

                                    <form action="{{ route('assets.update', $item->id) }}" method="POST" enctype="multipart/form-data">

                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Data: {{ $item->nama_barang }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">

                            <div class="row">
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Foto Saat Ini</label>
                                    @if($item->foto)
                                        <div style="position: relative;">
                                            <img src="{{ asset('foto_aset/' . $item->foto) }}" style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px;">
                                            <input type="file" name="foto" class="form-control mt-2" accept="image/*">
                                            <small>Ganti foto baru (kosongkan untuk tetap)</small>
                                        </div>
                                    @else
                                        <input type="file" name="foto" class="form-control" accept="image/*">
                                    @endif
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Kode Barang</label>
                                    <input type="text" name="kode_barang" class="form-control bg-light" value="{{ $item->kode_barang }}" readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nama Barang</label>
                                    <input type="text" name="nama_barang" class="form-control" value="{{ $item->nama_barang }}" required>
                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">Kategori</label>
                                                    <input type="text" name="kategori" class="form-control" value="{{ $item->kategori }}" required>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">Ruangan</label>
                                                    <input type="text" name="ruangan" class="form-control" value="{{ $item->ruangan }}" required>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">Kondisi</label>
                                                    <select name="kondisi" class="form-select" required>
                                                        <option value="Baik" {{ $item->kondisi=='Baik'?'selected':'' }}>Baik</option>
                                                        <option value="Rusak Ringan" {{ $item->kondisi=='Rusak Ringan'?'selected':'' }}>Rusak Ringan</option>
                                                        <option value="Rusak Berat" {{ $item->kondisi=='Rusak Berat'?'selected':'' }}>Rusak Berat</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">Jumlah</label>
                                                    <input type="number" name="jumlah" class="form-control" value="{{ $item->jumlah }}" required min="1">
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">Tgl Perolehan</label>
                                                    <input type="date" name="tanggal_perolehan" class="form-control" value="{{ $item->tanggal_perolehan }}" required>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">Status</label>
                                                    <select name="status" class="form-select" required>
                                                        <option value="Aktif" {{ $item->status=='Aktif'?'selected':'' }}>Aktif</option>
                                                        <option value="Non-Aktif" {{ $item->status=='Non-Aktif'?'selected':'' }}>Non-Aktif</option>
                                                        <option value="Dihapuskan" {{ $item->status=='Dihapuskan'?'selected':'' }}>Dihapuskan</option>
                                                    </select>
                                                </div>
                                                <div class="col-12 mb-3">
                                                    <label class="form-label">Keterangan</label>
                                                    <textarea name="keterangan" class="form-control" rows="2">{{ $item->keterangan }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-4">Belum ada data barang.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const selectAll = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.asset-checkbox');
    const btnBatchPrint = document.getElementById('btnBatchPrint');
    const searchInput = document.getElementById('searchInput');
    const filterKategori = document.getElementById('filterKategori');
    const filterRuangan = document.getElementById('filterRuangan');
    const filterKondisi = document.getElementById('filterKondisi');

    function updateBtnState() {
        const anyChecked = Array.from(checkboxes).some(cb => cb.checked);
        btnBatchPrint.disabled = !anyChecked;
    }

    if (selectAll) {
        selectAll.addEventListener('change', function() {
            checkboxes.forEach(cb => {
                cb.checked = selectAll.checked;
            });
            updateBtnState();
        });
    }

    checkboxes.forEach(cb => {
        cb.addEventListener('change', function() {
            updateBtnState();
            if(!this.checked) selectAll.checked = false;
        });
    });

    // Filter functionality
    function filterTable() {
        const search = searchInput.value.toLowerCase();
        const kat = filterKategori.value.toLowerCase();
        const ruang = filterRuangan.value.toLowerCase();
        const kon = filterKondisi.value.toLowerCase();
        
        document.querySelectorAll('tbody tr').forEach(row => {
            if(row.querySelector('td[colspan]')) return;
            const kode = row.cells[2]?.textContent.toLowerCase() || '';
            const nama = row.cells[3]?.textContent.toLowerCase() || '';
            const kategori = row.cells[4]?.textContent.toLowerCase() || '';
            const ruangan = row.cells[5]?.textContent.toLowerCase() || '';
            const kondisi = row.cells[6]?.textContent.toLowerCase() || '';
            
            const match = (!search || kode.includes(search) || nama.includes(search))
                && (!kat || kategori.includes(kat))
                && (!ruang || ruangan.includes(ruang))
                && (!kon || kondisi.includes(kon));
            
            row.style.display = match ? '' : 'none';
        });
    }

    searchInput.addEventListener('input', filterTable);
    filterKategori.addEventListener('change', filterTable);
    filterRuangan.addEventListener('change', filterTable);
    filterKondisi.addEventListener('change', filterTable);

    window.resetFilter = function() {
        searchInput.value = '';
        filterKategori.value = '';
        filterRuangan.value = '';
        filterKondisi.value = '';
        filterTable();
    };
});
</script>

<!-- Modal Tambah -->
<div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <form action="{{ route('assets.store') }}" method="POST" enctype="multipart/form-data">

                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Data Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">

                            <div class="row">
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Foto Aset</label>
                                    <input type="file" name="foto" class="form-control" accept="image/*">
                                    <small class="form-text text-muted">JPG/PNG (max 2MB)</small>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Kode Barang</label>
                                    <input type="text" class="form-control bg-light" placeholder="Otomatis" disabled>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nama Barang</label>
                                    <input type="text" name="nama_barang" class="form-control" required>
                                </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kategori</label>
                            <input type="text" name="kategori" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Ruangan</label>
                            <input type="text" name="ruangan" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kondisi</label>
                            <select name="kondisi" class="form-select" required>
                                <option value="Baik">Baik</option>
                                <option value="Rusak Ringan">Rusak Ringan</option>
                                <option value="Rusak Berat">Rusak Berat</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Jumlah</label>
                            <input type="number" name="jumlah" class="form-control" required min="1" value="1">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tgl Perolehan</label>
                            <input type="date" name="tanggal_perolehan" class="form-control" required value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select" required>
                                <option value="Aktif">Aktif</option>
                                <option value="Non-Aktif">Non-Aktif</option>
                                <option value="Dihapuskan">Dihapuskan</option>
                            </select>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Keterangan</label>
                            <textarea name="keterangan" class="form-control" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
