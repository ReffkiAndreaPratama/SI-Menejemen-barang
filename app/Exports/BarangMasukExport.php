<?php

namespace App\Exports;

use App\Models\BarangMasuk;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class BarangMasukExport implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return BarangMasuk::with(['barang'])->get()->map(function ($barang) {
            return [
                'tanggal' => $barang->tanggal_masuk,
                'barang' => $barang->barang->nama_barang ?? '-',
                'kategori' => $barang->barang->kategori->nama_kategori ?? '-',
                'jumlah' => $barang->jumlah,
                'keterangan' => $barang->keterangan,
                'created_at' => $barang->created_at->format('d-m-Y H:i'),
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Tanggal Masuk',
            'Nama Barang',
            'Kategori',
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
                'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '00CC00']],
                'alignment' => ['horizontal' => 'center', 'vertical' => 'center'],
            ],
        ];
    }
}
