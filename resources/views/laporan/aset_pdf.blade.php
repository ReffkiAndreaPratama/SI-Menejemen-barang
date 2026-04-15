<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Aset</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h3 { margin: 0; font-size: 16px; }
        .header h4 { margin: 5px 0 0 0; font-weight: normal; font-size: 14px; }
        .info { margin-bottom: 15px; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 4px; font-size: 10px; }
        th { background-color: #f2f2f2; text-align: center; font-weight: bold; }
        td { vertical-align: middle; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .foto-cell { width: 40px; height: 40px; text-align: center; vertical-align: middle; }
        .footer { margin-top: 40px; width: 100%; font-size: 10px; }
        .signature { width: 250px; float: right; text-align: center; }
        img { max-width: 35px; max-height: 35px; object-fit: cover; }
    </style>
</head>
<body>

    <div class="header">
        <h3>LAPORAN DATA ASET BARANG KANTOR</h3>
        <h4>RBTV Bengkulu</h4>
    </div>

    <div class="info">
        Tanggal Cetak: {{ date('d-m-Y') }}
    </div>

    <table>
        <thead>
            <tr>
                <th width="45" class="foto-cell">Foto</th>
                <th width="30">No</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Ruangan</th>
                <th>Kondisi</th>
                <th>Tanggal Perolehan</th>
                <th width="50">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @php $total = 0; @endphp

            @foreach($assets as $a)
                @php $total += $a->jumlah; @endphp
                <tr>
                    <td class="foto-cell">
                        @if(isset($a->foto) && $a->foto)
                            <img src="{{ public_path('foto_aset/' . $a->foto) }}" 
                                 style="width: 35px; height: 35px; object-fit: cover; border-radius: 2px;"
                                 alt="Foto Aset">
                        @else
                            -
                        @endif
                    </td>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $a->kode_barang }}</td>
                    <td>{{ $a->nama_barang }}</td>
                    <td>{{ $a->ruangan }}</td>
                    <td class="text-center">{{ $a->kondisi }}</td>
                    <td class="text-center">
                        {{ \Carbon\Carbon::parse($a->tanggal_perolehan)->format('d-m-Y') }}
                    </td>
                    <td class="text-center">{{ $a->jumlah }}</td>
                </tr>
            @endforeach

            <tr style="background-color: #f0f0f0; font-weight: bold;">
                <td colspan="7" class="text-right">Total Aset</td>
                <td class="text-center">{{ $total }}</td>
            </tr>

        </tbody>
    </table>

    <div class="footer">
        <div class="signature">
            Bengkulu, {{ date('d-m-Y') }}<br><br>
            Petugas Inventaris<br><br><br>
            ______________________
        </div>
    </div>

</body>
</html>

