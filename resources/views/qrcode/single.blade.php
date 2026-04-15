<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Code - {{ $asset->nama_barang }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f0f4f8;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            flex-direction: column;
        }
        .container {
            background: white;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            border: 2px solid #2d3748;
            border-radius: 12px;
            text-align: center;
            width: 300px;
        }
        .header {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 15px;
            border-bottom: 2px solid #cbd5e0;
            padding-bottom: 10px;
            color: #1a202c;
            text-transform: uppercase;
        }
        .qr-wrapper {
            margin: 20px 0;
        }
        .asset-kode {
            font-size: 20px;
            font-weight: 900;
            margin: 10px 0 5px 0;
            color: #2b6cb0;
        }
        .asset-nama {
            font-size: 14px;
            color: #4a5568;
            margin: 0;
        }
        .actions {
            margin-top: 30px;
            display: flex;
            gap: 10px;
            justify-content: center;
        }
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            text-decoration: none;
            color: white;
        }
        .btn-print { background: #3182ce; }
        .btn-print:hover { background: #2b6cb0; }
        .btn-close { background: #718096; }
        .btn-close:hover { background: #4a5568; }

        @media print {
            body { 
                background: none; 
                height: auto; 
                display: block; 
                padding: 20px;
            }
            .container { 
                box-shadow: none; 
                width: 6cm; 
                margin: 0; 
                page-break-inside: avoid;
            }
            .actions { display: none; }
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="header">Sistem Aset RBTV</div>
        
        <div class="qr-wrapper">
            {!! $qrCode !!}
        </div>
        
        <div class="asset-kode">{{ $asset->kode_barang }}</div>
        <div class="asset-nama">{{ $asset->nama_barang }}</div>
        
        <div style="margin-top: 15px; font-size: 12px; color: #a0aec0;">
            Scan untuk Info Detail
        </div>
    </div>

    <div class="actions">
        <button onclick="window.print()" class="btn btn-print">🖨️ Cetak / Simpan PDF</button>
        <button onclick="window.close()" class="btn btn-close">Tutup</button>
    </div>

    @if($autoPrint)
    <script>
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 500);
        }
    </script>
    @endif

</body>
</html>
