<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ImportController extends Controller
{
    /**
     * Show import page
     */
    public function create()
    {
        return view('import.aset-import');
    }

    /**
     * Handle import file
     */
    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv'
        ], [
            'file.required' => 'File harus dipilih',
            'file.mimes' => 'File harus berformat Excel atau CSV'
        ]);

        try {
            $file = $request->file('file');
            $data = [];
            $errors = [];
            $count = 0;

            // Read file
            if ($file->getClientOriginalExtension() === 'csv') {
                $data = $this->readCSV($file);
            } else {
                $data = Excel::toArray([], $file)[0];
            }

            // Validate and insert
            foreach ($data as $index => $row) {
                if ($index === 0) continue; // Skip header

                $result = $this->validateAndCreateAsset($row, $index + 1);
                if ($result['success']) {
                    $count++;
                } else {
                    $errors[] = $result['error'];
                }
            }

            return back()->with([
                'success' => true,
                'message' => "Berhasil import $count data aset. " . (count($errors) > 0 ? 'Error: ' . implode(', ', $errors) : ''),
                'imported' => $count,
                'failed' => count($errors)
            ]);

        } catch (\Exception $e) {
            return back()->with([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Read CSV file
     */
    private function readCSV($file)
    {
        $data = [];
        $handle = fopen($file->getRealPath(), 'r');

        // Menggunakan delimiter ; atau , tergantung file formating-nya
        // Untuk amannya, kita deteksi delimiter atau default ke ;
        while (($line = fgetcsv($handle, 1000, ';')) !== false) {
            // Fallback jika ternyata pakai koma
            if (count($line) == 1 && strpos($line[0], ',') !== false) {
                $line = explode(',', $line[0]);
            }
            $data[] = $line;
        }

        fclose($handle);
        return $data;
    }

    /**
     * Validate and create aset from row
     */
    private function validateAndCreateAsset($row, $lineNumber)
    {
        try {
            // Validate required fields
            if (empty($row[0]) || empty($row[1])) {
                return [
                    'success' => false,
                    'error' => "Baris $lineNumber: Kode/Nama Barang wajib diisi"
                ];
            }

            // Create aset
            Asset::create([
                'kode_barang' => trim($row[0]),
                'nama_barang' => trim($row[1]),
                'kategori'    => trim($row[2] ?? 'Umum'),
                'ruangan'     => trim($row[3] ?? 'Utama'),
                'kondisi'     => trim($row[4] ?? 'Baik'),
                'jumlah'      => intval($row[5] ?? 1),
                'tanggal_perolehan'=> trim($row[6] ?? date('Y-m-d')),
                'status'      => trim($row[7] ?? 'Aktif'),
                'keterangan'  => trim($row[8] ?? ''),
            ]);

            return ['success' => true];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => "Baris $lineNumber: " . $e->getMessage()
            ];
        }
    }

    /**
     * Download template
     */
    public function template()
    {
        $filename = 'assets_import_template.csv';
        
        $callback = function() {
            $handle = fopen('php://output', 'w');
            // Menambahkan UTF-8 BOM agar Excel rapi membacanya jadi tabel
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));
            
            fputcsv($handle, ['Kode Barang', 'Nama Barang', 'Kategori', 'Ruangan', 'Kondisi', 'Jumlah', 'Tanggal Perolehan', 'Status', 'Keterangan'], ';');
            fputcsv($handle, ['AS-001', 'Laptop Dell', 'Elektronik', 'Ruang Koordinator', 'Baik', '1', '2026-01-01', 'Aktif', 'Baru beli'], ';');
            
            fclose($handle);
        };

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ]);
    }
}
