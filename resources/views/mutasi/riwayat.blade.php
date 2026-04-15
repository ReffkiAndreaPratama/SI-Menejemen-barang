@extends('layouts.app')

@section('title', 'Riwayat Mutasi')

@section('content')
<div class="card border-0 shadow-sm" style="border-radius: 16px;">
    <div class="card-header bg-white border-0 pt-4 pb-3">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0"><i class="fas fa-history me-2 text-secondary"></i>Riwayat Mutasi Barang</h5>
            <a href="{{ route('mutasi.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Tanggal</th>
                        <th>No. Ref</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Jml</th>
                        <th>Aksi</th>
                        <th>Sumber/Tujuan</th>
                        <th>Keterangan</th>
                        <th>Petugas</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($riwayats as $riwayat)
                        <tr>
                            <td class="ps-4">{{ $riwayat->tanggal ? date('d/m/Y', strtotime($riwayat->tanggal)) : $riwayat->created_at->format('d/m/Y') }}</td>
                            <td><small class="text-muted">{{ $riwayat->no_referensi ?? '-' }}</small></td>
                            <td><span class="badge bg-secondary">{{ $riwayat->asset->kode_barang ?? '-' }}</span></td>
                            <td class="fw-semibold">{{ $riwayat->asset->nama_barang ?? '-' }}</td>
                            <td>
                                @php
                                    preg_match('/(\d+)\s*unit/', $riwayat->keterangan, $match);
                                @endphp
                                {{ $match[1] ?? '-' }}
                            </td>
                            <td>
                                @if($riwayat->aksi == 'Masuk')
                                    <span class="badge bg-success"><i class="fas fa-arrow-down me-1"></i>Masuk</span>
                                @elseif($riwayat->aksi == 'Keluar')
                                    <span class="badge bg-danger"><i class="fas fa-arrow-up me-1"></i>Keluar</span>
                                @else
                                    <span class="badge bg-secondary">{{ $riwayat->aksi }}</span>
                                @endif
                            </td>
                            <td><small>{{ $riwayat->sumber ?? $riwayat->tujuan ?? '-' }}</small></td>
                            <td class="text-muted">{{ $riwayat->keterangan }}</td>
                            <td>{{ $riwayat->user->name ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted">
                                <i class="fas fa-inbox fs-4 d-block mb-2"></i>
                                Belum ada riwayat mutasi
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection