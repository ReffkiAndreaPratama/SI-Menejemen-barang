<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Asset;
use App\Models\RiwayatMutasi;
use Illuminate\Support\Facades\Auth;
use App\Helpers\ActivityLogger;

class MutasiController extends Controller
{
    public function index()
    {
        $assets = Asset::all();
        return view('mutasi.index', compact('assets'));
    }

    public function masuk(Request $request)
    {
        $request->validate([
            'barang_id' => 'required|exists:assets,id',
            'jumlah' => 'required|integer|min:1',
            'keterangan' => 'nullable|string',
            'tanggal' => 'required|date',
            'no_referensi' => 'nullable|string',
            'sumber' => 'nullable|string',
        ]);

        $barang = Asset::findOrFail($request->barang_id);
        $barang->total_masuk = ($barang->total_masuk ?? 0) + $request->jumlah;
        $barang->jumlah = ($barang->jumlah ?? 0) + $request->jumlah;
        $barang->save();

        $details = 'Barang masuk: ' . $request->jumlah . ' unit.';
        if ($request->no_referensi) $details .= ' No: ' . $request->no_referensi;
        if ($request->sumber) $details .= ' Dari: ' . $request->sumber;
        if ($request->keterangan) $details .= ' - ' . $request->keterangan;

        $riwayat = RiwayatMutasi::create([
            'asset_id' => $barang->id,
            'user_id' => Auth::id(),
            'aksi' => 'Masuk',
            'tanggal' => $request->tanggal,
            'no_referensi' => $request->no_referensi,
            'sumber' => $request->sumber,
            'tujuan' => null,
            'keterangan' => $details,
        ]);

        ActivityLogger::logMutasi('Create', 'Barang masuk: ' . $barang->nama_barang . ' (' . $barang->kode_barang . ') - ' . $request->jumlah . ' unit', $barang);

        return back()->with('success', 'Barang masuk berhasil dicatat. Stok sekarang: ' . $barang->jumlah);
    }

    public function keluar(Request $request)
    {
        $request->validate([
            'barang_id' => 'required|exists:assets,id',
            'jumlah' => 'required|integer|min:1',
            'keterangan' => 'nullable|string',
            'tanggal' => 'required|date',
            'no_referensi' => 'nullable|string',
            'tujuan' => 'nullable|string',
        ]);

        $barang = Asset::findOrFail($request->barang_id);
        
        if ($barang->jumlah < $request->jumlah) {
            return back()->with('error', 'Stok tidak mencukupi. Stok tersedia: ' . $barang->jumlah);
        }

        $barang->total_keluar = ($barang->total_keluar ?? 0) + $request->jumlah;
        $barang->jumlah = $barang->jumlah - $request->jumlah;
        $barang->save();

        $details = 'Barang keluar: ' . $request->jumlah . ' unit.';
        if ($request->no_referensi) $details .= ' No: ' . $request->no_referensi;
        if ($request->tujuan) $details .= ' Tujuan: ' . $request->tujuan;
        if ($request->keterangan) $details .= ' - ' . $request->keterangan;

        $riwayat = RiwayatMutasi::create([
            'asset_id' => $barang->id,
            'user_id' => Auth::id(),
            'aksi' => 'Keluar',
            'tanggal' => $request->tanggal,
            'no_referensi' => $request->no_referensi,
            'sumber' => null,
            'tujuan' => $request->tujuan,
            'keterangan' => $details,
        ]);

        ActivityLogger::logMutasi('Create', 'Barang keluar: ' . $barang->nama_barang . ' (' . $barang->kode_barang . ') - ' . $request->jumlah . ' unit', $barang);

        return back()->with('success', 'Barang keluar berhasil dicatat. Stok sekarang: ' . $barang->jumlah);
    }

    public function riwayat()
    {
        $riwayats = RiwayatMutasi::with(['asset', 'user'])
            ->orderBy('created_at', 'desc')
            ->get();
        return view('mutasi.riwayat', compact('riwayats'));
    }
}