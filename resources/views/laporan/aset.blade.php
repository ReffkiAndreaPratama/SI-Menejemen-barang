<!DOCTYPE html>
<html>
<head>
    <title>Laporan Aset Barang Kantor RBTV</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 12px; line-height: 1.4; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #3b82f6; padding-bottom: 20px; }
        .header h1 { color: #1e293b; font-size: 20px; margin-bottom: 5px; }
        .header p { color: #64748b; margin: 0; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { padding: 8px; text-align: left; border: 1px solid #dee2e6; }
        th { background-color: #3b82f6; color: white; font-weight: bold; font-size: 11px; text-transform: uppercase; }
        tr:nth-child(even) { background-color: #f8fafc; }
        .status-aktif { background-color: #d1fae5; color: #065f46; }
        .total-count { background: linear-gradient(135deg, #3b82f6, #2563eb); color: white; padding: 15px; border-radius: 8px; text-align: center; margin-top: 20px; }
        .footer { margin-top: 40px; text-align: center; color: #6b7280; font-size: 10px; }
        .foto-thumbnail { width: 60px; height: 60px; object-fit: cover; border-radius: 4px; border: 1px solid #ddd; }
    </style>
</head>
<body>
    <div class="header">
        <h1>📊 LAPORAN DATA ASET BARANG KANTOR</h1>
        <p>RBTV Bengkulu - {{ date('d F Y') }}</p>
    </div>

    <h3 style="color: #1e293b; margin-bottom: 20px;">Daftar Aset Lengkap</h3>

    <table>
        <thead>
            <tr>
                <th width="80">Foto</th>
                <th>No</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Ruangan</th>
                <th>Kondisi</th>
                <th>Status</th>
                <th>Tanggal Perolehan</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @forelse($assets as $index => $item)
                <tr>
                    <td>
                        @if($item->foto)
                            <img src="{{ asset('foto_aset/' . $item->foto) }}" 
                                 alt="Foto {{ $item->nama_barang }}" 
                                 class="foto-thumbnail"
                                 onerror="this.style.display='none'">
                        @else
                            <div style="width: 60px; height: 60px; background: #f3f4f6; border: 1px solid #ddd; border-radius: 4px; display: flex; align-items: center; justify-content: center; font-size: 10px; color: #6b7280;">
                                No foto
                            </div>
                        @endif
                    </td>
                    <td>{{ $loop->iteration }}</td>
                    <td><strong>{{ $item->kode_barang ?? 'N/A' }}</strong></td>
                    <td>{{ $item->nama_barang ?? '-' }}</td>
                    <td>{{ $item->kategori ?? '-' }}</td>
                    <td>{{ $item->ruangan ?? '-' }}</td>
                    <td>{{ $item->kondisi ?? '-' }}</td>
                    <td>{{ ucfirst($item->status ?? 'unknown') }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal_perolehan)->format('d/m/Y') }}</td>
                    <td><strong>{{ $item->jumlah }}</strong></td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" style="text-align: center; padding: 40px; color: #6b7280;">
                        Belum ada data aset
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="total-count">
        <h3>Total Aset: {{ $assets->count() }}</h3>
        <p>Dicetak pada {{ date('d F Y H:i:s') }}</p>
    </div>

    <div class="footer">
        <p>Laporan ini dihasilkan otomatis oleh Sistem Informasi Manajemen Aset RBTV Bengkulu</p>
        <p>Sistem versi 2.0 - Dicetak dari browser</p>
    </div>
</body>
</html>

