<?php

namespace App\Exports;

use App\Models\BarangKeluar;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class BarangKeluarExport implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return BarangKeluar::with(['barang', 'aset'])->get()->map(function ($barang) {
            return [
                'tanggal' => $barang->tanggal_keluar,
                'barang' => $barang->barang->nama_barang ?? '-',
                'kategori' => $barang->barang->kategori->nama_kategori ?? '-',
                'kode_aset' => $barang->aset->kode_aset ?? '-',
                'jumlah' => $barang->jumlah,
                'keterangan' => $barang->keterangan,
                'created_at' => $barang->created_at->format('d-m-Y H:i'),
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Tanggal Keluar',
            'Nama Barang',
            'Kategori',
            'Kode Aset',
            'Jumlah',
            'Keterangan',
            'Dicatat Pada',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'CC0000']],
                'alignment' => ['horizontal' => 'center', 'vertical' => 'center'],
            ],
        ];
    }
}
