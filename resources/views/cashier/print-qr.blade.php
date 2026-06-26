<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <meta charset="UTF-8">
    <title>Cetak QR Code Meja</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;700;800&display=swap" rel="stylesheet"/>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f3f4f6;
            margin: 0;
            padding: 20px;
        }
        
        .no-print {
            text-align: center;
            margin-bottom: 20px;
        }
        
        .no-print button {
            background-color: #3E2723;
            color: white;
            border: none;
            padding: 12px 24px;
            font-size: 16px;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        .no-print button:hover {
            background-color: #2b1b18;
        }

        .page {
            max-width: 210mm; /* A4 width */
            margin: 0 auto;
            background: white;
            padding: 10mm;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .qr-card {
            border: 2px dashed #d1d5db;
            border-radius: 16px;
            padding: 24px;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            page-break-inside: avoid;
        }

        .brand-name {
            font-size: 24px;
            font-weight: 800;
            color: #3E2723;
            margin-bottom: 4px;
        }

        .subtitle {
            font-size: 14px;
            color: #6b7280;
            margin-bottom: 20px;
        }

        .qr-image-wrapper {
            background: white;
            padding: 12px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            border: 1px solid #f3f4f6;
            margin-bottom: 20px;
        }

        .qr-image {
            width: 200px;
            height: 200px;
            object-fit: contain;
        }

        .table-number {
            font-size: 42px;
            font-weight: 800;
            color: #3E2723;
            line-height: 1;
            margin-bottom: 8px;
        }

        .instruction {
            font-size: 16px;
            font-weight: 700;
            color: #10b981; /* green-500 */
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        @media print {
            body { background: white; padding: 0; }
            .no-print { display: none; }
            .page { 
                box-shadow: none; 
                padding: 0;
                gap: 15px;
            }
            .qr-card {
                border: 1px solid #e5e7eb;
            }
        }
    </style>
</head>
<body>

    <div class="no-print">
        <button onclick="window.print()">Cetak Semua QR Code</button>
    </div>

    <div class="page">
        @foreach($tables as $table)
        <div class="qr-card">
            <div class="brand-name">Warkop Titik Kopi</div>
            <div class="subtitle">Sistem Pemesanan Pintar</div>
            
            <div class="qr-image-wrapper">
                <img class="qr-image" src="https://api.qrserver.com/v1/create-qr-code/?size=300x300&data={{ urlencode(route('scan.table', $table->id)) }}" alt="QR Meja {{ $table->table_number }}">
            </div>
            
            <div class="table-number">{{ $table->table_number }}</div>
            <div class="instruction">Scan untuk Pesan</div>
        </div>
        @endforeach
    </div>

</body>
</html>
