<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Pesanan - Warkop Titik Kopi</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    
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
        /* Chrome, Safari, Edge, Opera hide arrows */
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        /* Firefox hide arrows */
        input[type=number] {
            -moz-appearance: textfield;
        }
    </style>
</head>
<body class="bg-background text-primary font-sans antialiased dot-pattern min-h-screen pb-40 lg:pb-0 flex flex-col">

    <!-- Navbar -->
    <nav class="sticky top-0 z-50 bg-[#FCFAF8]/90 backdrop-blur-md border-b border-stone-200 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16 md:h-20">
                <a href="/" class="text-xl md:text-2xl font-bold tracking-tighter flex items-center gap-2">
                    <span class="material-symbols-outlined text-secondary" style="font-variation-settings: 'FILL' 1;">coffee</span>
                    Titik Kopi
                </a>
                
                <div class="hidden lg:flex items-center gap-8 text-sm font-semibold text-primary/80">
                    <a href="/pilih-meja" class="hover:text-secondary transition-colors">Meja</a>
                    <a href="/pilih-menu" class="hover:text-secondary transition-colors">Menu</a>
                    <a href="/keranjang" class="relative text-primary font-bold after:content-[''] after:absolute after:left-0 after:-bottom-2 after:w-full after:h-[3px] after:bg-primary after:rounded-full">Keranjang</a>
                    <a href="#" class="hover:text-secondary transition-colors">Status</a>
                </div>

                <div class="flex items-center gap-4">
                    <div class="hidden md:flex relative cursor-pointer text-primary hover:text-secondary transition-colors">
                        <span class="material-symbols-outlined text-2xl">shopping_cart</span>
                    </div>
                    <a href="/pilih-menu" class="hidden md:flex bg-primary text-white px-6 py-2.5 rounded-full text-sm font-bold hover:bg-primary/90 transition-all shadow-md">
                        Tambah Menu
                    </a>
                    <button class="lg:hidden text-primary">
                        <span class="material-symbols-outlined text-3xl">menu</span>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12 flex-1 w-full">
        
        <h1 class="text-3xl md:text-4xl font-bold mb-8">Keranjang Pesanan</h1>

        <div class="flex flex-col lg:flex-row gap-8 items-start">
            
            <!-- Left: Daftar Pesanan (65%) -->
            <div class="w-full lg:w-[65%] space-y-4">
                
                @if(count($cartItems) > 0)
                    @foreach($cartItems as $item)
                        <!-- Card Item -->
                        <div class="bg-white p-4 md:p-6 rounded-[1.5rem] border border-stone-200 shadow-sm flex items-center gap-4 transition-all">
                            <img src="{{ $item['image'] ?? 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=500&q=80' }}" class="w-20 h-20 md:w-24 md:h-24 object-cover rounded-xl shrink-0" alt="{{ $item['name'] }}">
                            
                            <div class="flex-1 flex flex-col justify-between h-full py-1">
                                <div>
                                    <h3 class="font-bold text-lg leading-tight">{{ $item['name'] }}</h3>
                                    <p class="text-sm text-stone-500 mt-0.5">{{ $item['variant'] ?? 'Es, Regular' }}</p>
                                </div>
                                <div class="flex items-end justify-between mt-4">
                                    <span class="font-bold text-lg">Rp {{ number_format($item['price'], 0, ',', '.') }}</span>
                                    
                                    <!-- Qty Control Outline -->
                                    <div class="flex items-center gap-2 border border-stone-300 rounded-lg px-2 py-1 shrink-0">
                                        <button onclick="updateQuantity({{ $item['id'] }}, 'minus')" class="w-6 h-6 flex items-center justify-center text-stone-500 hover:text-primary transition-colors">
                                            <span class="material-symbols-outlined text-[16px]">remove</span>
                                        </button>
                                        <input type="number" id="qty-{{ $item['id'] }}" value="{{ $item['qty'] }}" class="w-6 text-center text-sm font-bold bg-transparent outline-none pointer-events-none" readonly>
                                        <button onclick="updateQuantity({{ $item['id'] }}, 'plus')" class="w-6 h-6 flex items-center justify-center text-stone-500 hover:text-primary transition-colors">
                                            <span class="material-symbols-outlined text-[16px]">add</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <!-- Add Note Section -->
                    <div class="mt-6 pt-2">
                        <button onclick="toggleNotes()" class="flex items-center gap-2 text-green-700 font-medium text-sm hover:text-green-800 transition-colors">
                            <span class="material-symbols-outlined text-[18px]">edit_note</span>
                            <span id="notes-toggle-text">{{ session('order_notes') ? 'Ubah Catatan Pesanan' : 'Tambah Catatan Pesanan' }}</span>
                        </button>
                        <div id="notes-section" class="{{ session('order_notes') ? '' : 'hidden' }} mt-3">
                            <textarea id="order-notes" class="w-full bg-white border border-stone-200 rounded-xl p-4 text-sm focus:ring-2 focus:ring-green-300 focus:border-green-400 outline-none transition-all resize-none h-24" placeholder="Misal: Tolong gulanya sedikit aja, tanpa es, dll...">{{ session('order_notes', '') }}</textarea>
                            <button onclick="saveNotes()" class="mt-2 bg-green-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-green-700 transition-colors flex items-center gap-1">
                                <span class="material-symbols-outlined text-[16px]">check</span>
                                Simpan Catatan
                            </button>
                        </div>
                    </div>

                @else
                    <!-- Empty State -->
                    <div class="bg-white p-12 rounded-[1.5rem] border border-stone-200 text-center flex flex-col items-center justify-center opacity-70">
                        <span class="material-symbols-outlined text-6xl text-stone-300 mb-4">shopping_bag</span>
                        <h3 class="text-xl font-bold text-stone-500 mb-2">Keranjang Anda Kosong</h3>
                        <p class="text-stone-400 mb-6">Silakan pilih menu terlebih dahulu.</p>
                        <a href="/pilih-menu" class="bg-primary text-white px-6 py-2.5 rounded-full font-bold shadow-md hover:bg-primary/90 transition-all">Lihat Menu</a>
                    </div>
                @endif
                
            </div>

            <!-- Right: Ringkasan Pesanan (35%) -->
            @php
                $subtotal = 0;
                $totalQty = 0;
                foreach($cartItems as $item) {
                    $subtotal += ($item['price'] * $item['qty']);
                    $totalQty += $item['qty'];
                }
                $tax = $subtotal * 0.10;
                $total = $subtotal + $tax;
            @endphp
            
            <div class="w-full lg:w-[35%] lg:sticky lg:top-28 z-40 fixed bottom-0 left-0 right-0 bg-[#FCFAF8] lg:bg-[#FAF7F2] p-6 md:p-8 rounded-t-[2.5rem] lg:rounded-[2rem] border-t lg:border border-stone-200 shadow-[0_-10px_40px_rgba(0,0,0,0.05)] lg:shadow-sm">
                
                <h2 class="text-xl font-bold mb-6 hidden lg:block">Ringkasan Pesanan</h2>
                
                <!-- Rincian -->
                <div class="space-y-3 mb-6 hidden lg:block">
                    <div class="flex justify-between text-stone-600">
                        <span id="summary-items">Subtotal (<span id="total-qty">{{ $totalQty }}</span> Item)</span>
                        <span id="summary-subtotal">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-stone-600">
                        <span>Pajak (PB1 10%)</span>
                        <span id="summary-tax">Rp {{ number_format($tax, 0, ',', '.') }}</span>
                    </div>
                </div>

                <div class="border-t border-stone-200 pt-4 mb-8 flex justify-between items-end hidden lg:flex">
                    <span class="text-lg font-bold">Total</span>
                    <span id="summary-total" class="text-3xl font-bold">Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>

                <!-- Mobile specific simple summary -->
                <div class="lg:hidden flex justify-between items-center mb-4">
                    <div class="flex flex-col">
                        <span class="text-xs text-stone-500 font-medium uppercase tracking-wider">Total Pembayaran</span>
                        <span id="mobile-summary-total" class="text-2xl font-bold">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                    <span class="text-xs bg-stone-200 text-stone-600 px-2 py-1 rounded-md font-bold">{{ session('table_name', 'Takeaway') }}</span>
                </div>

                <button onclick="proceedToPayment()" id="btn-pay" class="w-full bg-[#3E2723] text-white py-4 rounded-xl font-bold text-lg hover:bg-primary/90 hover:shadow-xl transition-all flex justify-center items-center gap-2 {{ count($cartItems) == 0 ? 'opacity-50 cursor-not-allowed' : '' }}" {{ count($cartItems) == 0 ? 'disabled' : '' }}>
                    <span id="btn-text">Pilih Pembayaran</span>
                    <span id="btn-icon" class="material-symbols-outlined">arrow_forward</span>
                </button>
            </div>

        </div>
    </main>

    <!-- Footer for large screens -->
    <footer class="mt-16 pt-8 border-t border-stone-200 max-w-7xl mx-auto px-4 w-full hidden lg:block mb-8">
        <div class="flex justify-between items-center">
            <div class="text-xl font-bold">Titik Kopi</div>
            <div class="flex gap-6 text-sm text-stone-500">
                <a href="#">Tentang Kami</a>
                <a href="#">Lokasi</a>
                <a href="#">Kontak</a>
                <a href="#">Bantuan</a>
            </div>
            <div class="text-xs text-stone-400">&copy; 2024 Warkop Titik Kopi. Crafted for Community.</div>
        </div>
    </footer>

    @push('scripts')
    <script>
        const formatRp = (number) => {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            }).format(number);
        };

        const setBtnLoading = (isLoading) => {
            const btn = document.getElementById('btn-pay');
            if(isLoading) {
                btn.disabled = true;
                btn.classList.add('opacity-70', 'cursor-not-allowed');
                document.getElementById('btn-text').textContent = 'Menghitung...';
                document.getElementById('btn-icon').textContent = 'progress_activity';
                document.getElementById('btn-icon').classList.add('animate-spin');
            } else {
                btn.disabled = false;
                btn.classList.remove('opacity-70', 'cursor-not-allowed');
                document.getElementById('btn-text').textContent = 'Pilih Pembayaran';
                document.getElementById('btn-icon').textContent = 'arrow_forward';
                document.getElementById('btn-icon').classList.remove('animate-spin');
            }
        };

        const updateQuantity = async (id, action) => {
            // Prevent double click during loading
            if(document.getElementById('btn-pay').disabled && action !== 'first_load') return;
            
            setBtnLoading(true);

            try {
                const response = await fetch('/api/cart/update', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        action: action,
                        item: { id: id }
                    })
                });

                const data = await response.json();
                
                if (response.ok) {
                    // Update specific item qty if it exists in response
                    const item = data.cart.find(c => c.id == id);
                    if (item) {
                        const input = document.getElementById(`qty-${id}`);
                        if(input) input.value = item.qty;
                    } else if (action === 'minus') {
                        // If item not found, it means it was removed. Reload to clear the card.
                        window.location.reload();
                        return;
                    }

                    // Update totals
                    let totalQty = 0;
                    data.cart.forEach(c => totalQty += c.qty);

                    const subEl = document.getElementById('summary-subtotal');
                    const taxEl = document.getElementById('summary-tax');
                    const totEl = document.getElementById('summary-total');
                    const qtyEl = document.getElementById('total-qty');
                    const mobTotEl = document.getElementById('mobile-summary-total');

                    if(subEl) subEl.textContent = formatRp(data.subtotal);
                    if(taxEl) taxEl.textContent = formatRp(data.tax);
                    if(totEl) totEl.textContent = formatRp(data.total);
                    if(mobTotEl) mobTotEl.textContent = formatRp(data.total);
                    if(qtyEl) qtyEl.textContent = totalQty;

                    if (data.cart.length === 0) {
                        window.location.reload(); // Reload to show empty state
                    } else {
                        setBtnLoading(false);
                    }
                } else {
                    alert('Gagal memperbarui keranjang.');
                    setBtnLoading(false);
                }
            } catch (error) {
                console.error(error);
                alert('Terjadi kesalahan jaringan.');
                setBtnLoading(false);
            }
        };

        const proceedToPayment = () => {
            if(document.getElementById('btn-pay').disabled) return;
            window.location.href = '/checkout';
        };

        const toggleNotes = () => {
            const section = document.getElementById('notes-section');
            section.classList.toggle('hidden');
            if (!section.classList.contains('hidden')) {
                document.getElementById('order-notes').focus();
            }
        };

        const saveNotes = async () => {
            const notes = document.getElementById('order-notes').value.trim();
            try {
                const response = await fetch('/api/cart/update', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ action: 'save_notes', notes: notes })
                });
                if (response.ok) {
                    const toggleText = document.getElementById('notes-toggle-text');
                    if (notes) {
                        toggleText.textContent = 'Ubah Catatan Pesanan';
                        // Show brief confirmation
                        const btn = document.querySelector('#notes-section button');
                        const originalText = btn.innerHTML;
                        btn.innerHTML = '<span class="material-symbols-outlined text-[16px]">check_circle</span> Tersimpan!';
                        btn.classList.add('bg-green-700');
                        setTimeout(() => {
                            btn.innerHTML = originalText;
                            btn.classList.remove('bg-green-700');
                        }, 1500);
                    } else {
                        toggleText.textContent = 'Tambah Catatan Pesanan';
                    }
                }
            } catch(e) {
                console.error(e);
                alert('Gagal menyimpan catatan.');
            }
        };
    </script>
    @endpush

    @stack('scripts')
</body>
</html>
