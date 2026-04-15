<?php

namespace App\Exports;

use App\Models\Aset;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AsetExport implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return Aset::with(['barang', 'ruangan', 'kondisi'])->get()->map(function ($aset) {
            return [
                'kode_aset' => $aset->kode_aset,
                'barang' => $aset->barang->nama_barang ?? '-',
                'kategori' => $aset->barang->kategori->nama_kategori ?? '-',
                'ruangan' => $aset->ruangan->nama_ruangan ?? '-',
                'kondisi' => $aset->kondisi->nama_kondisi ?? '-',
                'jumlah' => $aset->jumlah,
                'status' => $aset->status,
                'tanggal_perolehan' => $aset->tanggal_perolehan,
                'created_at' => $aset->created_at->format('d-m-Y'),
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Kode Aset',
            'Nama Barang',
            'Kategori',
            'Ruangan',
            'Kondisi',
            'Jumlah',
            'Status',
            'Tanggal Perolehan',
            'Tanggal Input',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '0066CC']],
                'alignment' => ['horizontal' => 'center', 'vertical' => 'center'],
            ],
        ];
    }
}
