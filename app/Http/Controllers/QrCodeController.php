<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QrCodeController extends Controller
{
    /**
     * Generate QR code untuk aset
     */
    public function generate($id)
    {
        $asset = Asset::findOrFail($id);
        
        $qrCode = QrCode::size(150)
            ->format('svg')
            ->generate(route('assets.detail', $asset->id));

        $autoPrint = false;
        return view('qrcode.single', compact('asset', 'qrCode', 'autoPrint'));
    }

    public function batchPrint(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'asset_ids' => 'required|array',
            'asset_ids.*' => 'exists:assets,id'
        ]);

        $assets = Asset::whereIn('id', $request->asset_ids)->get();

        // Generate QRCodes for each
        $qrcodes = [];
        foreach ($assets as $asset) {
            $qrcodes[$asset->id] = QrCode::size(120)->format('svg')->generate(route('assets.detail', $asset->id));
        }

        return view('qrcode.batch_print', compact('assets', 'qrcodes'));
    }

    /**
     * Download QR code sebagai SVG
     */
    public function download($id)
    {
        $asset = Asset::findOrFail($id);
        
        $qrCode = QrCode::size(150)
            ->format('svg')
            ->generate(route('assets.detail', $asset->id));

        $autoPrint = true; // Memicu auto-print untuk kemudian di-"Save as PDF"
        return view('qrcode.single', compact('asset', 'qrCode', 'autoPrint'));
    }

    /**
     * Tampilkan halaman scanner QR code
     */
    public function scanner()
    {
        return view('qrcode.scanner');
    }

    /**
     * Process scan result untuk find aset
     */
    public function scan($id)
    {
        $asset = Asset::findOrFail($id);
        
        return response()->json([
            'success' => true,
            'data' => [
                'id' => $asset->id,
                'kode_aset' => $asset->kode_barang,
                'barang' => $asset->nama_barang,
                'ruangan' => $asset->ruangan,
                'kondisi' => $asset->kondisi,
                'jumlah' => $asset->jumlah,
                'status' => $asset->status,
                'url' => route('assets.detail', $asset->id)
            ]
        ]);
    }

    /**
     * Search aset by kode_barang
     */
    public function search(Request $request)
    {
        $kode = $request->query('code');
        
        $asset = Asset::where('kode_barang', $kode)->first();
        
        if (!$asset) {
            return response()->json([
                'success' => false,
                'message' => 'Aset tidak ditemukan'
            ]);
        }
        
        return response()->json([
            'success' => true,
            'data' => [
                'id' => $asset->id,
                'kode_aset' => $asset->kode_barang,
                'barang' => $asset->nama_barang,
                'ruangan' => $asset->ruangan,
                'kondisi' => $asset->kondisi,
                'jumlah' => $asset->jumlah,
                'status' => $asset->status,
                'url' => route('assets.detail', $asset->id)
            ]
        ]);
    }
}
