<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    /**
     * Tampilkan laporan aset (halaman)
     */
    public function index()
    {
        return view('laporan.index');
    }

    public function aset()
    {
        $assets = Asset::get();
        return view('laporan.aset', compact('assets'));
    }

    /**
     * Download laporan aset PDF
     */
    public function cetakAset()
    {
        $assets = Asset::get();

        $pdf = Pdf::loadView('laporan.aset_pdf', compact('assets'));

        return $pdf->download('laporan_assets.pdf');
    }

    /**
     * Export laporan aset ke CSV
     */
    public function exportAset()
    {
        $assets = Asset::get();
        
        $filename = 'laporan_assets_'.date('d-m-Y').'.csv';
        
        $callback = function() use ($assets) {
            $handle = fopen('php://output', 'w');
            // Menambahkan UTF-8 BOM agar Excel membacanya dengan rapi
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Format delimiter diubah ke ; agar rapi di Microsoft Excel versi Indonesia/Eropa
            fputcsv($handle, ['Kode Barang', 'Nama Barang', 'Kategori', 'Ruangan', 'Kondisi', 'Jumlah', 'Tanggal Perolehan', 'Status', 'Keterangan'], ';');
            
            foreach ($assets as $item) {
                fputcsv($handle, [
                    $item->kode_barang ?? '',
                    $item->nama_barang ?? '',
                    $item->kategori ?? '',
                    $item->ruangan ?? '',
                    $item->kondisi ?? '',
                    strval($item->jumlah),
                    $item->tanggal_perolehan ? \Carbon\Carbon::parse($item->tanggal_perolehan)->format('d-m-Y') : '',
                    $item->status ?? '',
                    str_replace([',', ';', "\n"], [' ', ' ', ' '], $item->keterangan ?? ''), 
                ], ';');
            }
            
            fclose($handle);
        };

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ]);
    }
}
