<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Label Barang</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f0f0f0;
        }
        .container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(6cm, 1fr));
            gap: 15px;
            max-width: 21cm; /* A4 width */
            margin: 0 auto;
            background: white;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .label-card {
            border: 2px solid #000;
            border-radius: 8px;
            padding: 10px;
            text-align: center;
            page-break-inside: avoid;
            background: #fff;
        }
        .qr-wrapper {
            margin: 10px 0;
        }
        .qr-wrapper svg {
            width: 100px;
            height: 100px;
        }
        .company-name {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 5px;
            border-bottom: 1px solid #ccc;
            padding-bottom: 5px;
        }
        .asset-kode {
            font-size: 16px;
            font-weight: bold;
            margin: 5px 0;
        }
        .asset-nama {
            font-size: 12px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .print-btn {
            display: block;
            margin: 20px auto;
            padding: 10px 30px;
            background-color: #2563eb;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }
        @media print {
            body {
                background: none;
                padding: 0;
            }
            .container {
                box-shadow: none;
                padding: 0;
                width: 100%;
                max-width: none;
                grid-template-columns: repeat(3, 1fr);
                gap: 10px;
            }
            .print-btn {
                display: none;
            }
        }
    </style>
</head>
<body>

    <button onclick="window.print()" class="print-btn">Cetak Sekarang (Ctrl+P)</button>

    <div class="container">
        @foreach($assets as $asset)
            <div class="label-card">
                <div class="company-name">Sistem Aset RBTV</div>
                <div class="qr-wrapper">
                    {!! $qrcodes[$asset->id] !!}
                </div>
                <div class="asset-kode">{{ $asset->kode_barang }}</div>
                <div class="asset-nama">{{ $asset->nama_barang }}</div>
            </div>
        @endforeach
    </div>

</body>
</html>
