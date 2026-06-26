@extends('layouts.cashier')

@push('styles')
<style>
    .pos-pattern {
        background-color: #FCFAF8;
        background-image: radial-gradient(rgba(62, 39, 35, 0.1) 1.5px, transparent 1.5px);
        background-size: 24px 24px;
    }
    
    .menu-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px -5px rgba(39, 19, 16, 0.1);
    }
    
    .category-pill.active {
        background-color: #3E2723;
        color: white;
    }

    /* Hide scrollbar for cart but allow scroll */
    .cart-scroll::-webkit-scrollbar {
        width: 4px;
    }
    .cart-scroll::-webkit-scrollbar-thumb {
        background-color: rgba(62, 39, 35, 0.2);
        border-radius: 4px;
    }
</style>
<!-- SweetAlert2 for nice alerts -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Midtrans Snap JS -->
<script src="{{ config('midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}" data-client-key="{{ config('midtrans.client_key') }}"></script>
@endpush

@section('content')
<div class="flex h-full pos-pattern overflow-hidden font-sans">
    
    <!-- LEFT PANEL: Catalog (65%) -->
    <div class="w-[65%] flex flex-col h-full border-r border-stone-200 bg-white/50">
        <!-- Header Left -->
        <div class="p-6 pb-4 bg-white shadow-sm z-10 flex flex-col gap-4">
            <div class="flex justify-between items-center">
                <h1 class="text-2xl font-bold text-[#3E2723]">POS Terminal <span class="text-stone-400 text-lg font-normal">| Quick Order</span></h1>
                
                <!-- Search -->
                <div class="relative w-72">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-stone-400 text-lg">search</span>
                    <input type="text" id="searchInput" placeholder="Cari menu..." class="w-full pl-10 pr-4 py-2 bg-stone-50 border border-stone-200 rounded-full focus:outline-none focus:border-[#3E2723] focus:ring-1 focus:ring-[#3E2723] text-sm text-stone-700 transition-colors">
                </div>
            </div>

            <!-- Categories -->
            <div class="flex items-center gap-2 overflow-x-auto pb-2 scrollbar-hide" id="categoryContainer">
                <button class="category-pill active px-4 py-1.5 rounded-full border border-stone-200 text-sm font-semibold transition-colors whitespace-nowrap" data-category="all">Semua Menu</button>
                @foreach($categories as $category)
                    <button class="category-pill px-4 py-1.5 rounded-full bg-white border border-stone-200 text-stone-600 hover:bg-stone-50 text-sm font-semibold transition-colors whitespace-nowrap" data-category="{{ $category->id }}">{{ $category->name }}</button>
                @endforeach
            </div>
        </div>

        <!-- Menu Grid -->
        <div class="flex-1 overflow-y-auto p-6" id="menuScrollArea">
            <div class="grid grid-cols-3 xl:grid-cols-4 gap-4" id="menuGrid">
                @foreach($menus as $menu)
                @php
                    $actualPrice = (isset($menu->discount) && $menu->discount > 0) ? ($menu->price - $menu->discount) : $menu->price;
                @endphp
                <div class="menu-item menu-card bg-white rounded-2xl border border-stone-200 overflow-hidden cursor-pointer transition-all duration-300 relative flex flex-col h-full" 
                     data-id="{{ $menu->id }}" 
                     data-name="{{ $menu->name }}" 
                     data-price="{{ $actualPrice }}" 
                     data-stock="{{ $menu->stock }}"
                     data-category="{{ $menu->category_id }}"
                     onclick="addToCart({{ $menu->id }}, '{{ addslashes($menu->name) }}', {{ $actualPrice }}, {{ $menu->stock }})">
                    
                    <!-- Stock Badge -->
                    <div class="absolute top-2 right-2 bg-white/90 backdrop-blur-sm px-2 py-0.5 rounded-md shadow-sm border border-stone-100 z-10 flex items-center gap-1">
                        <span class="text-[10px] font-bold uppercase tracking-wide {{ $menu->stock < 5 ? 'text-red-500' : 'text-stone-500' }}">Stok: {{ $menu->stock }}</span>
                    </div>

                    <!-- Image (1:1 Ratio) -->
                    <div class="aspect-square bg-stone-100 relative w-full overflow-hidden">
                        @if(isset($menu->discount) && $menu->discount > 0)
                            <div class="absolute top-2 left-2 bg-[#D4AF37] text-[#2C1A14] font-bold px-2 py-0.5 rounded-md text-[10px] uppercase tracking-wider shadow-sm z-10">
                                Diskon
                            </div>
                        @endif
                        @if($menu->image_path)
                            <img src="{{ Storage::url($menu->image_path) }}" alt="{{ $menu->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-stone-300">
                                <span class="material-symbols-outlined text-4xl">local_cafe</span>
                            </div>
                        @endif
                    </div>

                    <!-- Content -->
                    <div class="p-3 flex flex-col flex-1 justify-between bg-white">
                        <h3 class="font-bold text-stone-800 text-sm leading-tight mb-1">{{ $menu->name }}</h3>
                        <div class="flex flex-col mt-auto">
                            @if(isset($menu->discount) && $menu->discount > 0)
                                <span class="text-[10px] text-stone-400 line-through mb-0.5">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                                <span class="font-bold text-[#D4AF37] text-sm">Rp {{ number_format($actualPrice, 0, ',', '.') }}</span>
                            @else
                                <span class="font-bold text-[#3E2723] text-sm">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            <!-- Empty State -->
            <div id="emptyState" class="hidden h-full flex flex-col items-center justify-center text-stone-400">
                <span class="material-symbols-outlined text-5xl mb-2">search_off</span>
                <p>Menu tidak ditemukan</p>
            </div>
        </div>
    </div>

    <!-- RIGHT PANEL: Summary / Cart (35%) -->
    <div class="w-[35%] flex flex-col h-full bg-white shadow-[-4px_0_15px_rgba(0,0,0,0.03)] z-20 relative">
        
        <!-- Header Right -->
        <div class="p-5 pb-4 border-b border-stone-100 flex justify-between items-center">
            <h2 class="text-xl font-bold text-stone-800">Ringkasan Pesanan</h2>
            @if(isset($table) && $table)
                <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs font-bold uppercase tracking-wider border border-green-200">Meja {{ $table->table_number }} (Dine-in)</span>
            @else
                <span class="bg-stone-100 text-stone-500 px-2 py-1 rounded text-xs font-bold uppercase tracking-wider border border-stone-200">Takeaway Mode</span>
            @endif
        </div>

        <!-- Customer Input & Meta -->
        <div class="p-5 border-b border-stone-100 bg-stone-50/50">
            <input type="hidden" id="tableId" value="{{ isset($table) && $table ? $table->id : '' }}">
            <input type="hidden" id="orderType" value="{{ isset($table) && $table ? 'dine_in' : 'takeaway' }}">
            <label class="block text-xs font-bold text-stone-500 uppercase tracking-wider mb-2">Data Pelanggan (Wajib)</label>
            <div class="relative">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-stone-400 text-sm">person</span>
                <input type="text" id="customerName" placeholder="Nama Pelanggan" class="w-full pl-9 pr-3 py-2 bg-white border border-stone-200 rounded-lg focus:outline-none focus:border-[#3E2723] focus:ring-1 focus:ring-[#3E2723] font-semibold text-stone-800" required>
            </div>
        </div>

        <!-- Cart List -->
        <div class="flex-1 overflow-y-auto p-2 cart-scroll bg-stone-50/30" id="cartContainer">
            <!-- Items injected by JS -->
            <div class="h-full flex flex-col items-center justify-center text-stone-300 opacity-70" id="emptyCartState">
                <span class="material-symbols-outlined text-6xl mb-2">shopping_basket</span>
                <p class="font-medium text-sm">Keranjang masih kosong</p>
            </div>
        </div>

        <!-- Calculation & Action Area -->
        <div class="p-5 bg-white border-t border-stone-200 shadow-[0_-4px_10px_rgba(0,0,0,0.02)]">
            <div class="space-y-2 mb-4">
                <div class="flex justify-between items-center text-sm">
                    <span class="text-stone-500">Subtotal</span>
                    <span class="font-semibold text-stone-700" id="subtotalDisplay">Rp 0</span>
                </div>
                <div class="flex justify-between items-center text-sm">
                    <span class="text-stone-500">Pajak (10%)</span>
                    <span class="font-semibold text-stone-700" id="taxDisplay">Rp 0</span>
                </div>
                <div class="border-t border-stone-100 pt-2 mt-2 flex justify-between items-end">
                    <span class="text-stone-500 font-bold">Total</span>
                    <span class="text-3xl font-bold text-[#3E2723]" id="totalDisplay">Rp 0</span>
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-xs font-bold text-stone-500 uppercase tracking-wider mb-2">Metode Pembayaran</label>
                <div class="grid grid-cols-2 gap-2">
                    <button type="button" onclick="selectPayment('cash')" id="pm-cash"
                        class="pm-card group relative flex flex-col items-center gap-1.5 p-3 rounded-xl border-2 border-[#3E2723] bg-[#3E2723]/5 text-[#3E2723] transition-all">
                        <span class="material-symbols-outlined text-xl" style="font-variation-settings: 'FILL' 1;">payments</span>
                        <span class="text-xs font-bold">Tunai</span>
                        <div class="absolute top-1.5 right-1.5 w-3.5 h-3.5 rounded-full border-2 border-[#3E2723] flex items-center justify-center">
                            <div class="w-1.5 h-1.5 rounded-full bg-[#3E2723]"></div>
                        </div>
                    </button>
                    <button type="button" onclick="selectPayment('qris')" id="pm-qris"
                        class="pm-card group relative flex flex-col items-center gap-1.5 p-3 rounded-xl border-2 border-stone-200 bg-white text-stone-500 hover:border-stone-300 transition-all">
                        <span class="material-symbols-outlined text-xl">qr_code_scanner</span>
                        <span class="text-xs font-bold">Non-Tunai</span>
                        <div class="absolute top-1.5 right-1.5 w-3.5 h-3.5 rounded-full border-2 border-stone-300 flex items-center justify-center">
                        </div>
                    </button>
                </div>
                <input type="hidden" id="paymentMethod" value="cash">
            </div>

            <button onclick="processPayment()" id="btnProcess" class="w-full bg-[#3E2723] text-white py-4 rounded-xl font-bold text-lg hover:bg-stone-800 transition-colors shadow-md flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed">
                <span class="material-symbols-outlined">payments</span>
                Proses Pembayaran
            </button>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    // --- STATE ---
    let cart = [];
    // cart item: { id, name, price, qty, stock }

    // --- DOM Elements ---
    const menuItems = document.querySelectorAll('.menu-item');
    const searchInput = document.getElementById('searchInput');
    const categoryPills = document.querySelectorAll('.category-pill');
    const cartContainer = document.getElementById('cartContainer');
    const emptyCartState = document.getElementById('emptyCartState');
    const emptyState = document.getElementById('emptyState');
    const subtotalDisplay = document.getElementById('subtotalDisplay');
    const taxDisplay = document.getElementById('taxDisplay');
    const totalDisplay = document.getElementById('totalDisplay');
    const customerNameInput = document.getElementById('customerName');
    const paymentMethodSelect = document.getElementById('paymentMethod');
    const tableIdInput = document.getElementById('tableId');
    const orderTypeInput = document.getElementById('orderType');

    // --- Payment Method Card Selection ---
    function selectPayment(method) {
        paymentMethodSelect.value = method;
        // Reset all cards
        document.querySelectorAll('.pm-card').forEach(card => {
            card.className = 'pm-card group relative flex flex-col items-center gap-1.5 p-3 rounded-xl border-2 border-stone-200 bg-white text-stone-500 hover:border-stone-300 transition-all';
            const dot = card.querySelector('div > div');
            if (dot) dot.remove();
            const ring = card.querySelector('.rounded-full');
            if (ring) ring.className = 'absolute top-1.5 right-1.5 w-3.5 h-3.5 rounded-full border-2 border-stone-300 flex items-center justify-center';
        });
        // Activate selected
        const active = document.getElementById('pm-' + method);
        if (active) {
            active.className = 'pm-card group relative flex flex-col items-center gap-1.5 p-3 rounded-xl border-2 border-[#3E2723] bg-[#3E2723]/5 text-[#3E2723] transition-all';
            const ring = active.querySelector('.rounded-full');
            if (ring) {
                ring.className = 'absolute top-1.5 right-1.5 w-3.5 h-3.5 rounded-full border-2 border-[#3E2723] flex items-center justify-center';
                ring.innerHTML = '<div class="w-1.5 h-1.5 rounded-full bg-[#3E2723]"></div>';
            }
        }
    }

    // --- Helpers ---
    const formatRupiah = (number) => {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0
        }).format(number);
    };

    // --- Cart Logic ---
    function addToCart(id, name, price, stock) {
        if (stock <= 0) {
            Swal.fire({ icon: 'error', title: 'Oops...', text: 'Stok menu ini habis!' });
            return;
        }

        const existingItemIndex = cart.findIndex(item => item.id === id);
        
        if (existingItemIndex !== -1) {
            if (cart[existingItemIndex].qty + 1 > stock) {
                Swal.fire({ icon: 'warning', title: 'Batas Stok', text: `Stok hanya tersisa ${stock} porsi.` });
                return;
            }
            cart[existingItemIndex].qty++;
        } else {
            cart.push({ id, name, price: parseFloat(price), qty: 1, stock: parseInt(stock) });
        }
        
        updateCartUI();
    }

    function updateQty(id, delta) {
        const index = cart.findIndex(item => item.id === id);
        if (index === -1) return;

        const item = cart[index];
        const newQty = item.qty + delta;

        if (newQty <= 0) {
            cart.splice(index, 1);
        } else if (newQty > item.stock) {
            Swal.fire({ icon: 'warning', title: 'Batas Stok', text: `Stok maksimal adalah ${item.stock}.` });
            return;
        } else {
            cart[index].qty = newQty;
        }

        updateCartUI();
    }

    function updateCartUI() {
        // Render List
        if (cart.length === 0) {
            cartContainer.innerHTML = '';
            cartContainer.appendChild(emptyCartState);
            emptyCartState.style.display = 'flex';
        } else {
            cartContainer.innerHTML = '';
            
            cart.forEach(item => {
                const subtotal = item.price * item.qty;
                const html = `
                <div class="bg-white p-3 mb-2 rounded-xl border border-stone-100 shadow-sm flex flex-col gap-2 relative group">
                    <div class="flex justify-between items-start">
                        <div class="flex-1 pr-2">
                            <h4 class="font-bold text-stone-800 text-sm leading-tight">${item.name}</h4>
                            <div class="text-xs text-stone-400 mt-0.5">@ ${formatRupiah(item.price)}</div>
                        </div>
                        <div class="font-bold text-[#3E2723] text-sm">${formatRupiah(subtotal)}</div>
                    </div>
                    
                    <div class="flex justify-between items-center mt-1">
                        <div class="flex items-center gap-3 bg-stone-100 rounded-lg p-1">
                            <button onclick="updateQty(${item.id}, -1)" class="w-6 h-6 rounded bg-white text-stone-600 flex items-center justify-center hover:bg-stone-200 transition-colors shadow-sm"><span class="material-symbols-outlined text-[16px]">remove</span></button>
                            <span class="font-bold text-sm w-4 text-center">${item.qty}</span>
                            <button onclick="updateQty(${item.id}, 1)" class="w-6 h-6 rounded bg-white text-stone-600 flex items-center justify-center hover:bg-stone-200 transition-colors shadow-sm"><span class="material-symbols-outlined text-[16px]">add</span></button>
                        </div>
                        <button onclick="updateQty(${item.id}, -999)" class="text-red-400 hover:text-red-600 transition-colors px-2 opacity-0 group-hover:opacity-100">
                            <span class="material-symbols-outlined text-[18px]">delete</span>
                        </button>
                    </div>
                </div>
                `;
                cartContainer.insertAdjacentHTML('beforeend', html);
            });
        }

        // Calculations
        let subtotal = 0;
        cart.forEach(item => subtotal += (item.price * item.qty));
        let tax = subtotal * 0.10;
        let total = subtotal + tax;

        subtotalDisplay.innerText = formatRupiah(subtotal);
        taxDisplay.innerText = formatRupiah(tax);
        totalDisplay.innerText = formatRupiah(total);
    }

    // --- Search & Filter Logic ---
    function filterMenus() {
        const query = searchInput.value.toLowerCase();
        const activePill = document.querySelector('.category-pill.active');
        const categoryFilter = activePill ? activePill.dataset.category : 'all';
        
        let visibleCount = 0;

        menuItems.forEach(item => {
            const name = item.dataset.name.toLowerCase();
            const category = item.dataset.category;
            
            const matchSearch = name.includes(query);
            const matchCategory = categoryFilter === 'all' || category === categoryFilter;

            if (matchSearch && matchCategory) {
                item.style.display = 'flex';
                visibleCount++;
            } else {
                item.style.display = 'none';
            }
        });

        if (visibleCount === 0) {
            emptyState.style.display = 'flex';
        } else {
            emptyState.style.display = 'none';
        }
    }

    searchInput.addEventListener('input', filterMenus);

    categoryPills.forEach(pill => {
        pill.addEventListener('click', (e) => {
            // Remove active class from all
            categoryPills.forEach(p => {
                p.classList.remove('active', 'bg-[#3E2723]', 'text-white');
                p.classList.add('bg-white', 'text-stone-600');
            });
            
            // Add active class to clicked
            const target = e.target;
            target.classList.add('active', 'bg-[#3E2723]', 'text-white');
            target.classList.remove('bg-white', 'text-stone-600');

            filterMenus();
        });
    });

    // --- Print Receipt ---
    function printReceipt(receiptData) {
        sessionStorage.setItem('receipt_data', JSON.stringify(receiptData));
        window.open('/receipt', '_blank', 'width=350,height=600,scrollbars=yes');
    }

    // --- Submission ---
    async function processPayment() {
        if (cart.length === 0) {
            Swal.fire({ icon: 'warning', title: 'Keranjang Kosong', text: 'Silakan pilih menu terlebih dahulu.' });
            return;
        }

        const customerName = customerNameInput.value.trim();
        if (!customerName) {
            Swal.fire({ icon: 'warning', title: 'Data Tidak Lengkap', text: 'Silakan isi Nama Pelanggan.' });
            customerNameInput.focus();
            return;
        }

        // Disable button
        const btn = document.getElementById('btnProcess');
        btn.disabled = true;
        btn.innerHTML = '<span class="material-symbols-outlined animate-spin">refresh</span> Memproses...';

        try {
            const response = await fetch('/cashier/pos', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    customer_name: customerName,
                    order_type: orderTypeInput.value,
                    table_id: tableIdInput.value,
                    payment_method: paymentMethodSelect.value,
                    cart: cart.map(i => ({ id: i.id, qty: i.qty, price: i.price }))
                })
            });

            const data = await response.json();

            if (response.ok && data.success) {
                if (data.snap_token) {
                    // Start Midtrans Snap
                    window.snap.pay(data.snap_token, {
                        onSuccess: function(result) {
                            // Print receipt after successful payment
                            if (data.receipt) printReceipt(data.receipt);
                            Swal.fire({
                                icon: 'success',
                                title: 'Pembayaran Berhasil!',
                                text: `ID Pesanan: ${data.order_number}`,
                                confirmButtonColor: '#3E2723'
                            }).then(() => {
                                window.location.href = '{{ route("cashier.tables") }}';
                            });
                        },
                        onPending: function(result) {
                            Swal.fire({
                                icon: 'info',
                                title: 'Menunggu Pembayaran',
                                text: 'Silakan selesaikan pembayaran.',
                            }).then(() => {
                                window.location.href = '{{ route("cashier.tables") }}';
                            });
                        },
                        onError: function(result) {
                            Swal.fire({ icon: 'error', title: 'Gagal', text: 'Pembayaran gagal!' });
                            btn.disabled = false;
                            btn.innerHTML = '<span class="material-symbols-outlined">payments</span> Proses Pembayaran';
                        },
                        onClose: function() {
                            fetch('/api/checkout/cancel', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                },
                                body: JSON.stringify({ order_number: data.order_number })
                            }).then(() => {
                                if (orderTypeInput.value === 'takeaway') {
                                    Swal.fire({ icon: 'warning', title: 'Dibatalkan', text: 'Anda menutup popup. Pesanan dibatalkan.' });
                                    btn.disabled = false;
                                    btn.innerHTML = '<span class="material-symbols-outlined">payments</span> Proses Pembayaran';
                                } else {
                                    Swal.fire({ icon: 'warning', title: 'Dibatalkan', text: 'Anda menutup popup. Pesanan dibatalkan dan meja dikosongkan.' });
                                    btn.disabled = false;
                                    btn.innerHTML = '<span class="material-symbols-outlined">payments</span> Proses Pembayaran';
                                    setTimeout(() => window.location.href = '{{ route("cashier.tables") }}', 1500);
                                }
                            });
                        }
                    });
                } else {
                    // Cash payment — show print dialog
                    const printIt = data.receipt && (data.receipt.auto_print || orderTypeInput.value === 'takeaway');

                    await Swal.fire({
                        icon: 'success',
                        title: 'Pesanan Berhasil!',
                        html: `<p>ID Pesanan: <strong>${data.order_number}</strong></p>`,
                        confirmButtonColor: '#3E2723',
                        confirmButtonText: printIt ? 'Cetak Struk & Selesai' : 'OK',
                        showDenyButton: !data.receipt?.auto_print && orderTypeInput.value === 'takeaway',
                        denyButtonText: 'Tanpa Struk',
                        denyButtonColor: '#9e9e9e',
                    }).then((result) => {
                        if (result.isConfirmed && data.receipt) {
                            printReceipt(data.receipt);
                        }
                        setTimeout(() => {
                            window.location.href = orderTypeInput.value === 'dine_in' ? '{{ route("cashier.tables") }}' : window.location.href;
                        }, 500);
                    });

                    // If auto-print is enabled, print immediately without asking
                    if (data.receipt?.auto_print) {
                        printReceipt(data.receipt);
                    }
                }
            } else {
                Swal.fire({ icon: 'error', title: 'Gagal', text: data.error || 'Terjadi kesalahan sistem.' });
                btn.disabled = false;
                btn.innerHTML = '<span class="material-symbols-outlined">payments</span> Proses Pembayaran';
            }

        } catch (error) {
            console.error(error);
            Swal.fire({ icon: 'error', title: 'Kesalahan Jaringan', text: 'Tidak dapat menghubungi server.' });
            btn.disabled = false;
            btn.innerHTML = '<span class="material-symbols-outlined">payments</span> Proses Pembayaran';
        }
    }
</script>
@endpush
