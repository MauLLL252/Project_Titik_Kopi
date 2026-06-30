<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Warkop Titik Kopi</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        background: '#FCFAF8',
                        primary: '#3E2723',
                        secondary: '#D4A373',
                        success: '#4ADE80',
                    }
                }
            }
        }
    </script>
    <style>
        .dot-pattern {
            background-color: #FCFAF8;
            background-image: radial-gradient(rgba(62, 39, 35, 0.1) 1.5px, transparent 1.5px);
            background-size: 24px 24px;
        }
        .method-card {
            border-color: #e5e7eb;
            transition: all 0.2s ease;
        }
        .method-card.active {
            border-color: #3E2723;
            border-width: 2px;
            background-color: #ffffff;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }
        .radio-custom {
            width: 1.25rem;
            height: 1.25rem;
            border-radius: 50%;
            border: 2px solid #d1d5db;
            display: inline-block;
            position: relative;
        }
        .active .radio-custom {
            border-color: #3E2723;
        }
        .active .radio-custom::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 0.5rem;
            height: 0.5rem;
            background-color: #3E2723;
            border-radius: 50%;
        }
    </style>
    
    <!-- Midtrans Snap JS -->
    <script src="{{ config('midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}" data-client-key="{{ config('midtrans.client_key') }}"></script>
</head>
<body class="bg-background text-primary font-sans antialiased dot-pattern min-h-screen flex flex-col">

    <!-- Simple Navbar -->
    <nav class="bg-[#FCFAF8]/90 backdrop-blur-md border-b border-stone-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center h-16 md:h-20">
                <a href="/keranjang" class="flex items-center gap-2 text-stone-500 hover:text-primary transition-colors font-medium">
                    <span class="material-symbols-outlined text-[20px]">arrow_back</span>
                    Kembali ke Keranjang
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12 flex-1 w-full">
        
        <div class="mb-8">
            <h1 class="text-3xl md:text-4xl font-bold mb-2">Pilih Metode Pembayaran</h1>
            <p class="text-stone-500">Pilih cara pembayaran yang paling nyaman untuk Anda.</p>
        </div>

        <div class="flex flex-col lg:flex-row gap-8 lg:gap-12 items-start">
            
            <!-- Left: Metode Pembayaran (60%) -->
            <div class="w-full lg:w-[60%] space-y-4" id="payment-methods">
                
                <!-- QRIS / E-Wallet -->
                <div class="method-card bg-white p-5 rounded-2xl border cursor-pointer group" onclick="selectMethod('qris')">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <span class="material-symbols-outlined text-green-600 text-3xl">qr_code_scanner</span>
                            <div>
                                <h3 class="font-bold text-lg">QRIS / E-Wallet</h3>
                                <p class="text-xs text-stone-500 mt-1">Scan QR code menggunakan aplikasi GoPay, OVO, Dana, atau mobile banking lainnya.</p>
                                <div class="flex gap-2 mt-2">
                                    <span class="text-[10px] bg-stone-100 text-stone-600 px-2 py-0.5 rounded font-bold">GPY</span>
                                    <span class="text-[10px] bg-stone-100 text-stone-600 px-2 py-0.5 rounded font-bold">OVO</span>
                                    <span class="text-[10px] bg-stone-100 text-stone-600 px-2 py-0.5 rounded font-bold">DNA</span>
                                </div>
                            </div>
                        </div>
                        <div class="radio-custom qris-radio"></div>
                    </div>
                </div>

                <!-- Transfer Bank (VA) -->
                <div class="method-card bg-white p-5 rounded-2xl border cursor-pointer relative" id="card-va" onclick="selectMethod('va')">
                    <span id="badge-va" class="hidden absolute -top-3 right-4 bg-stone-100 text-primary text-[10px] font-bold px-3 py-1 rounded-full border border-stone-200">Terpilih</span>
                    <div class="flex items-center justify-between mb-2">
                        <div class="flex items-center gap-4">
                            <span class="material-symbols-outlined text-primary text-3xl">account_balance</span>
                            <h3 class="font-bold text-lg">Transfer Bank (Virtual Account)</h3>
                        </div>
                        <div class="radio-custom va-radio"></div>
                    </div>
                    
                    <!-- VA Accordion -->
                    <div id="accordion-va" class="hidden mt-4 pt-4 border-t border-stone-100">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <label class="flex items-center justify-between p-3 border border-stone-200 rounded-xl cursor-pointer hover:bg-stone-50 transition-colors">
                                <span class="font-semibold text-sm">BCA VA</span>
                                <input type="radio" name="bank" value="bca" class="accent-primary w-4 h-4">
                            </label>
                            <label class="flex items-center justify-between p-3 border border-stone-200 rounded-xl cursor-pointer hover:bg-stone-50 transition-colors">
                                <span class="font-semibold text-sm">Mandiri VA</span>
                                <input type="radio" name="bank" value="mandiri" class="accent-primary w-4 h-4">
                            </label>
                            <label class="flex items-center justify-between p-3 border border-stone-200 rounded-xl cursor-pointer hover:bg-stone-50 transition-colors">
                                <span class="font-semibold text-sm">BNI VA</span>
                                <input type="radio" name="bank" value="bni" class="accent-primary w-4 h-4">
                            </label>
                            <label class="flex items-center justify-between p-3 border border-stone-200 rounded-xl cursor-pointer hover:bg-stone-50 transition-colors">
                                <span class="font-semibold text-sm">BRI VA</span>
                                <input type="radio" name="bank" value="bri" class="accent-primary w-4 h-4">
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Bayar di Kasir -->
                <div class="method-card bg-white p-5 rounded-2xl border cursor-pointer" onclick="selectMethod('cash')">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <span class="material-symbols-outlined text-stone-600 text-3xl">point_of_sale</span>
                            <div>
                                <h3 class="font-bold text-lg">Bayar di Kasir</h3>
                                <p class="text-sm text-stone-500 mt-0.5">Tunai atau Kartu Debit/Kredit.</p>
                            </div>
                        </div>
                        <div class="radio-custom cash-radio"></div>
                    </div>
                </div>

            </div>

            <!-- Right: Ringkasan Pesanan (40%) -->
            @php
                $subtotal = 0;
                foreach($cartItems as $item) {
                    $subtotal += ($item['price'] * $item['qty']);
                }
                $tax = $subtotal * 0.10;
                $total = $subtotal + $tax;
            @endphp
            
            <div class="w-full lg:w-[40%] bg-white p-6 md:p-8 rounded-[2rem] border border-stone-200 shadow-sm sticky top-28">
                
                <h2 class="text-xl font-bold mb-1">Ringkasan Pesanan</h2>
                <p class="text-xs text-stone-400 mb-6">Order {{ $tempOrderId }} &bull; {{ $tableInfo }}</p>
                
                <!-- Items -->
                <div class="space-y-3 mb-6 max-h-40 overflow-y-auto pr-2">
                    @foreach($cartItems as $item)
                        <div class="flex justify-between items-start text-sm">
                            <div class="flex-1 pr-4">
                                <span class="text-stone-800">{{ $item['name'] }}</span>
                                <span class="text-stone-500 text-xs ml-1">x{{ $item['qty'] }}</span>
                            </div>
                            <span class="font-semibold text-stone-700 whitespace-nowrap">Rp {{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>

                <!-- Rincian -->
                <div class="space-y-2 mb-6 border-t border-stone-100 pt-4">
                    <div class="flex justify-between text-sm text-stone-600">
                        <span>Subtotal</span>
                        <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-sm text-stone-600">
                        <span>Pajak & Layanan</span>
                        <span>Termasuk</span> <!-- Simplified for UI match -->
                    </div>
                </div>

                <div class="flex items-end gap-4 mb-8">
                    <div class="flex flex-col">
                        <span class="text-lg font-bold leading-tight">Total</span>
                        <span class="text-stone-500 text-sm">Tagihan</span>
                    </div>
                    <span class="text-4xl font-bold ml-auto text-right tracking-tight text-primary">Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>

                <button onclick="bayarSekarang()" id="btn-pay" class="w-full bg-[#3E2723] text-white py-4 rounded-xl font-bold text-lg hover:bg-primary/90 hover:shadow-xl transition-all flex justify-center items-center gap-2">
                    <span id="btn-text">Bayar Sekarang</span>
                    <span id="btn-icon" class="material-symbols-outlined">arrow_forward</span>
                </button>

                <div class="mt-4 bg-[#Fdf8f5] p-3 rounded-lg border border-[#f5e6df] flex gap-2 items-start text-xs text-stone-600">
                    <span class="material-symbols-outlined text-[14px] text-stone-400 shrink-0 relative top-[1px]">info</span>
                    <p>Dengan menekan tombol bayar, Anda menyetujui syarat & ketentuan yang berlaku di Warkop Titik Kopi.</p>
                </div>
            </div>

        </div>
    </main>

    @push('scripts')
    <script>
        let selectedMethod = null;

        function selectMethod(method) {
            selectedMethod = method;
            
            // Reset all cards
            document.querySelectorAll('.method-card').forEach(card => {
                card.classList.remove('active');
            });
            document.getElementById('accordion-va').classList.add('hidden');
            document.getElementById('badge-va').classList.add('hidden');

            // Set active card
            const activeCard = document.querySelector(`.method-card[onclick="selectMethod('${method}')"]`);
            if(activeCard) activeCard.classList.add('active');

            if(method === 'va') {
                document.getElementById('accordion-va').classList.remove('hidden');
                document.getElementById('badge-va').classList.remove('hidden');
                // Select first bank if none selected
                if(!document.querySelector('input[name="bank"]:checked')) {
                    document.querySelector('input[name="bank"]').checked = true;
                }
            }
        }

        const setBtnLoading = (isLoading) => {
            const btn = document.getElementById('btn-pay');
            if(isLoading) {
                btn.disabled = true;
                btn.classList.add('opacity-70', 'cursor-not-allowed');
                document.getElementById('btn-text').textContent = 'Memproses...';
                document.getElementById('btn-icon').textContent = 'progress_activity';
                document.getElementById('btn-icon').classList.add('animate-spin');
            } else {
                btn.disabled = false;
                btn.classList.remove('opacity-70', 'cursor-not-allowed');
                document.getElementById('btn-text').textContent = 'Bayar Sekarang';
                document.getElementById('btn-icon').textContent = 'arrow_forward';
                document.getElementById('btn-icon').classList.remove('animate-spin');
            }
        };

        async function bayarSekarang() {
            if(!selectedMethod) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Pilih Pembayaran',
                    text: 'Silakan pilih metode pembayaran terlebih dahulu.',
                    confirmButtonColor: '#3E2723'
                });
                return;
            }

            let bank = null;
            if(selectedMethod === 'va') {
                const checkedBank = document.querySelector('input[name="bank"]:checked');
                if(!checkedBank) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Pilih Bank',
                        text: 'Silakan pilih bank untuk Virtual Account.',
                        confirmButtonColor: '#3E2723'
                    });
                    return;
                }
                bank = checkedBank.value;
            }

            setBtnLoading(true);

            try {
                const response = await fetch('/api/checkout/process', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        payment_method: selectedMethod,
                        bank: bank
                    })
                });

                const data = await response.json();

                if(response.ok) {
                    if(data.redirect) {
                        // For Cash payment or errors handling redirect
                        window.location.href = data.redirect;
                    } else if(data.snap_token) {
                        // Midtrans Snap handling
                        window.snap.pay(data.snap_token, {
                            onSuccess: function(result){
                                // Clear local session and redirect
                                fetch('/api/checkout/success', {
                                    method: 'POST',
                                    headers: {'Content-Type':'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}'},
                                    body: JSON.stringify({order_number: data.order_number})
                                }).then(() => {
                                    fetch('/api/cart/update', {
                                        method: 'POST',
                                        headers: {'Content-Type':'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}'},
                                        body: JSON.stringify({action: 'clear'})
                                    }).then(() => {
                                        window.location.href = '/pembayaran/sukses?order=' + data.order_number;
                                    });
                                });
                            },
                            onPending: function(result){
                                // Still pending, maybe waiting for VA payment
                                fetch('/api/cart/update', {
                                    method: 'POST',
                                    headers: {'Content-Type':'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}'},
                                    body: JSON.stringify({action: 'clear'})
                                }).then(() => {
                                    window.location.href = '/pembayaran/sukses?order=' + data.order_number + '&status=pending';
                                });
                            },
                            onError: function(result){
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Gagal',
                                    text: 'Pembayaran gagal. Silakan coba lagi.',
                                    confirmButtonColor: '#3E2723'
                                });
                                setBtnLoading(false);
                            },
                            onClose: function(){
                                fetch('/api/checkout/cancel', {
                                    method: 'POST',
                                    headers: {'Content-Type':'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}'},
                                    body: JSON.stringify({order_number: data.order_number})
                                }).then(() => {
                                    Swal.fire({
                                        icon: 'info',
                                        title: 'Dibatalkan',
                                        text: 'Anda menutup popup tanpa menyelesaikan pembayaran. Pesanan dibatalkan dan meja telah dikosongkan.',
                                        confirmButtonColor: '#3E2723'
                                    }).then(() => {
                                        setBtnLoading(false);
                                        window.location.reload();
                                    });
                                });
                            }
                        });
                    }
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Kesalahan Sistem',
                        text: data.error || 'Terjadi kesalahan sistem.',
                        confirmButtonColor: '#3E2723'
                    });
                    setBtnLoading(false);
                }
            } catch(e) {
                console.error(e);
                Swal.fire({
                    icon: 'error',
                    title: 'Kesalahan Jaringan',
                    text: 'Terjadi kesalahan jaringan.',
                    confirmButtonColor: '#3E2723'
                });
                setBtnLoading(false);
            }
        }
    </script>
    @endpush

    @stack('scripts')
</body>
</html>
