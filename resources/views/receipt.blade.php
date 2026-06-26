<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <meta charset="UTF-8">
    <title>Struk - Warkop Titik Kopi</title>
    <style>
        @page { margin: 0; size: 80mm auto; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Courier New', monospace;
            font-size: 12px;
            width: 80mm;
            padding: 8mm 5mm;
            color: #000;
        }
        .center { text-align: center; }
        .bold { font-weight: bold; }
        .divider { border-top: 1px dashed #333; margin: 6px 0; }
        .double-divider { border-top: 2px double #333; margin: 6px 0; }
        .row { display: flex; justify-content: space-between; line-height: 1.6; }
        .item-name { flex: 1; padding-right: 8px; }
        .item-qty { width: 35px; text-align: center; }
        .item-price { width: 80px; text-align: right; }
        .total-row { font-size: 14px; font-weight: bold; }
        .store-name { font-size: 16px; font-weight: bold; letter-spacing: 1px; }
        .tagline { font-size: 10px; color: #555; margin-top: 2px; }
        .footer { font-size: 10px; color: #555; margin-top: 8px; }
        .badge { display: inline-block; border: 1px solid #333; padding: 1px 6px; font-size: 10px; font-weight: bold; border-radius: 3px; margin-top: 4px; }
        @media print {
            body { width: 80mm; }
            .no-print { display: none !important; }
        }
        .print-actions {
            position: fixed; top: 0; left: 0; right: 0;
            background: #3E2723; color: white; padding: 12px 20px;
            display: flex; justify-content: center; gap: 12px; z-index: 100;
            font-family: 'Segoe UI', sans-serif;
        }
        .print-actions button {
            padding: 8px 20px; border: none; border-radius: 8px; font-weight: bold;
            cursor: pointer; font-size: 13px; display: flex; align-items: center; gap: 6px;
        }
        .btn-print { background: #4ADE80; color: #1a1a1a; }
        .btn-close { background: rgba(255,255,255,0.15); color: white; }
    </style>
</head>
<body>
    <!-- Print Actions Bar (hidden on print) -->
    <div class="print-actions no-print">
        <button class="btn-print" onclick="window.print()">Cetak Struk</button>
        <button class="btn-close" onclick="window.close()">✕ Tutup</button>
    </div>
    <div style="margin-top: 50px;" class="no-print"></div>

    <!-- Store Header -->
    <div class="center">
        <div class="store-name" id="r-store-name">WARKOP TITIK KOPI</div>
        <div class="tagline" id="r-store-address">-</div>
        <div class="tagline" id="r-store-phone">No. Telp: </div>
    </div>

    <div class="double-divider"></div>

    <!-- Order Info -->
    <div class="row"><span>No. Order</span><span class="bold" id="r-order-no">-</span></div>
    <div class="row"><span>Tanggal</span><span id="r-date">-</span></div>
    <div class="row"><span>Kasir</span><span id="r-cashier">-</span></div>
    <div class="row"><span>Pelanggan</span><span class="bold" id="r-customer">-</span></div>
    <div class="row"><span>Tipe</span><span id="r-type">-</span></div>

    <div class="divider"></div>

    <!-- Items Header -->
    <div class="row bold" style="font-size: 11px;">
        <span class="item-name">Item</span>
        <span class="item-qty">Qty</span>
        <span class="item-price">Harga</span>
    </div>
    <div class="divider"></div>

    <!-- Items -->
    <div id="r-items"></div>

    <div class="divider"></div>

    <!-- Totals -->
    <div class="row"><span>Subtotal</span><span id="r-subtotal">-</span></div>
    <div class="row"><span>Pajak (10%)</span><span id="r-tax">-</span></div>
    <div class="double-divider"></div>
    <div class="row total-row"><span>TOTAL</span><span id="r-total">-</span></div>
    <div class="divider"></div>
    <div class="row"><span>Bayar</span><span id="r-payment-method">-</span></div>

    <!-- Footer -->
    <div class="center footer">
        <div class="divider"></div>
        <p>Terima kasih atas kunjungan Anda!</p>
        <p>Silakan datang kembali</p>
        <p style="margin-top:4px; font-size:9px;">Powered by Warkop Titik Kopi POS</p>
    </div>

    <script>
        // This page is opened via window.open() with receipt data in sessionStorage
        function formatRp(n) {
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(n);
        }

        function loadReceipt() {
            const raw = sessionStorage.getItem('receipt_data');
            if (!raw) {
                document.body.innerHTML = '<div style="padding:40px;font-family:sans-serif;text-align:center;"><h2>Tidak ada data struk</h2><p>Halaman ini dibuka dari POS Terminal setelah pemesanan berhasil.</p></div>';
                return;
            }
            const data = JSON.parse(raw);

            document.getElementById('r-store-name').textContent = data.store_name || 'WARKOP TITIK KOPI';
            document.getElementById('r-store-address').textContent = data.store_address || '';
            // Menggabungkan string "No. Telp: " dengan data nomor telepon
            document.getElementById('r-store-phone').textContent = data.store_phone ? 'No. Telp: ' + data.store_phone : 'No. Telp: -';
            document.getElementById('r-order-no').textContent = data.order_number || '-';
            document.getElementById('r-date').textContent = data.date || '-';
            document.getElementById('r-cashier').textContent = data.cashier || '-';
            document.getElementById('r-customer').textContent = data.customer_name || '-';
            document.getElementById('r-type').textContent = data.order_type === 'takeaway' ? 'TAKEAWAY' : 'DINE IN';
            document.getElementById('r-payment-method').textContent = (data.payment_method || 'cash').toUpperCase();

            // Items
            const itemsHtml = (data.items || []).map(item => `
                <div class="row">
                    <span class="item-name">${item.name}</span>
                    <span class="item-qty">${item.qty}x</span>
                    <span class="item-price">${formatRp(item.price * item.qty)}</span>
                </div>
            `).join('');
            document.getElementById('r-items').innerHTML = itemsHtml;

            document.getElementById('r-subtotal').textContent = formatRp(data.subtotal || 0);
            document.getElementById('r-tax').textContent = formatRp(data.tax || 0);
            document.getElementById('r-total').textContent = formatRp(data.total || 0);

            // Auto-print if flagged
            if (data.auto_print) {
                setTimeout(() => window.print(), 500);
            }
        }

        loadReceipt();
    </script>
</body>
</html>
