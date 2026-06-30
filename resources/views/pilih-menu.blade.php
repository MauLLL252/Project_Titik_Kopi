<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Menu - Warkop Titik Kopi</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- Tailwind CSS -->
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
                        danger: '#EF4444',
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
        /* Hide scrollbar for category filter */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        .truncate-2-lines {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
</head>
<body class="bg-background text-primary font-sans antialiased dot-pattern min-h-screen pb-32 lg:pb-0">

    <!-- Navbar -->
    <nav class="sticky top-0 z-50 bg-[#FCFAF8]/90 backdrop-blur-md border-b border-stone-200 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16 md:h-20">
                <a href="/" class="text-xl md:text-2xl font-bold tracking-tighter flex items-center gap-2">
                    <span class="material-symbols-outlined text-secondary" style="font-variation-settings: 'FILL' 1;">coffee</span>
                    Warkop Titik Kopi
                </a>
                
                <div class="hidden lg:flex items-center gap-8 text-sm font-semibold text-primary/80">
                    <a href="/pilih-meja" class="hover:text-secondary transition-colors">Meja</a>
                    <a href="#" class="relative text-primary font-bold after:content-[''] after:absolute after:left-0 after:-bottom-2 after:w-full after:h-[3px] after:bg-primary after:rounded-full">Menu</a>
                    <a href="/keranjang" class="hover:text-secondary transition-colors">Keranjang</a>
                    <a href="#" class="hover:text-secondary transition-colors">Status</a>
                </div>

                <div class="flex items-center gap-4">
                    <a href="/keranjang" class="lg:hidden text-primary relative">
                        <span class="material-symbols-outlined text-[28px]">shopping_cart</span>
                        <span id="nav-cart-badge" class="absolute -top-1 -right-1 bg-red-500 text-white text-[10px] w-4 h-4 rounded-full flex items-center justify-center hidden opacity-0 transition-opacity">0</span>
                    </a>
                    <button class="lg:hidden text-primary">
                        <span class="material-symbols-outlined text-3xl">menu</span>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12">
        <div class="flex flex-col lg:flex-row gap-8 items-start">
            
            <!-- Left: Katalog Menu (70%) -->
            <div class="w-full lg:w-[65%] xl:w-[70%]">
                
                <!-- Kategori Filter -->
                <div class="flex items-center gap-3 overflow-x-auto no-scrollbar pb-4 mb-6">
                    <button class="cat-filter shrink-0 px-6 py-2.5 bg-[#3E2723] text-white rounded-full text-sm font-bold shadow-md" data-category="all">Semua</button>
                    @foreach($categories as $category)
                        <button class="cat-filter shrink-0 px-6 py-2.5 bg-white border border-stone-300 text-primary hover:border-primary rounded-full text-sm font-semibold transition-colors" data-category="{{ $category->id }}">{{ $category->name }}</button>
                    @endforeach
                </div>

                <!-- Grid Menu -->
                <div class="grid grid-cols-2 sm:grid-cols-2 xl:grid-cols-3 gap-3 md:gap-6">
                    @php
                        // Dummy data fallback
                        $displayMenus = $menus->isEmpty() ? collect([
                            (object)['id' => 1, 'name' => 'Kopi Susu Aren', 'price' => 22000, 'description' => 'Signature espresso blend with creamy fresh milk and authentic pure palm sugar.', 'image_path' => 'https://images.unsplash.com/photo-1599305090598-fe179d501227?w=500&q=80', 'category' => (object)['name' => 'ICED']],
                            (object)['id' => 2, 'name' => 'Cafe Latte', 'price' => 25000, 'description' => 'Smooth, micro-foamed steamed milk poured over a single shot of our house blend espresso.', 'image_path' => 'https://images.unsplash.com/photo-1570968915860-54d5c301fa9f?w=500&q=80', 'category' => (object)['name' => 'HOT']],
                            (object)['id' => 3, 'name' => 'Matcha Latte', 'price' => 28000, 'description' => 'Premium Uji matcha blended with creamy milk and a touch of sweetness.', 'image_path' => 'https://images.unsplash.com/photo-1515823662972-da6a2e4d3002?w=500&q=80', 'category' => (object)['name' => 'ICED']],
                            (object)['id' => 4, 'name' => 'Pisang Goreng Keju', 'price' => 18000, 'description' => 'Crispy fried plantains topped with generous shredded cheese and condensed milk.', 'image_path' => 'https://images.unsplash.com/photo-1604544335559-998816f1a8b6?w=500&q=80', 'category' => (object)['name' => 'SNACK']],
                        ]) : $menus;
                    @endphp

                    @foreach($displayMenus as $menu)
                        @php
                            $isOutOfStock = isset($menu->stock) && $menu->stock <= 0;
                        @endphp
                        <div class="menu-card bg-white rounded-[1.5rem] border border-stone-200 overflow-hidden flex flex-col hover:shadow-xl transition-all group {{ $isOutOfStock ? 'opacity-60 grayscale' : '' }}" data-category="{{ $menu->category_id ?? '' }}">
                            <div class="relative aspect-square w-full bg-stone-100 overflow-hidden">
                                @php
                                    $imgSrc = str_starts_with($menu->image_path, 'http') ? $menu->image_path : asset('storage/' . $menu->image_path);
                                    if(empty($menu->image_path)) $imgSrc = 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=500&q=80';
                                @endphp
                                <img src="{{ $imgSrc }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="{{ $menu->name }}">
                                @if($isOutOfStock)
                                    <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
                                        <span class="bg-red-500 text-white font-bold px-3 py-1 rounded-full text-xs uppercase tracking-wider">Habis</span>
                                    </div>
                                @elseif(isset($menu->discount) && $menu->discount > 0)
                                    <div class="absolute top-3 left-3 bg-[#D4AF37] text-[#2C1A14] font-bold px-3 py-1 rounded-full text-[10px] sm:text-xs uppercase tracking-wider shadow-md">
                                        Diskon
                                    </div>
                                @endif
                            </div>
                            <div class="p-5 flex flex-col flex-1">
                                <div class="flex justify-between items-start mb-2 gap-2">
                                    <h3 class="font-bold text-lg leading-tight truncate" title="{{ $menu->name }}">{{ $menu->name }}</h3>
                                    <span class="bg-stone-100 text-stone-600 text-[10px] font-bold px-2 py-1 rounded-md uppercase tracking-wider shrink-0">
                                        {{ $menu->category->name ?? 'MENU' }}
                                    </span>
                                </div>
                                <p class="text-sm text-primary/50 truncate-2-lines mb-4 flex-1">
                                    {{ $menu->description ?? 'Deskripsi menu belum tersedia.' }}
                                </p>
                                <div class="flex items-center justify-between mt-auto">
                                    <div class="flex flex-col">
                                        @if(isset($menu->discount) && $menu->discount > 0)
                                            <span class="text-xs text-stone-400 line-through mb-0.5">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                                            <span class="font-bold text-lg leading-none text-[#D4AF37]">Rp {{ number_format($menu->price - $menu->discount, 0, ',', '.') }}</span>
                                        @else
                                            <span class="font-bold text-lg leading-none">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                                        @endif
                                        <span class="text-[11px] {{ $isOutOfStock ? 'text-red-500 font-bold' : 'text-stone-500 font-medium' }} mt-1">Stok: {{ $menu->stock ?? 'Tersedia' }}</span>
                                    </div>
                                    @if(!$isOutOfStock)
                                    @php
                                        $actualPrice = (isset($menu->discount) && $menu->discount > 0) ? ($menu->price - $menu->discount) : $menu->price;
                                    @endphp
                                    <button onclick="addToCart({{ $menu->id }}, '{{ addslashes($menu->name) }}', {{ $actualPrice }}, '{{ $imgSrc }}')" class="w-8 h-8 rounded-full border border-stone-300 flex items-center justify-center text-primary hover:bg-primary hover:text-white hover:border-primary transition-colors active:scale-95 shrink-0">
                                        <span class="material-symbols-outlined text-[20px]">add</span>
                                    </button>
                                    @else
                                    <button disabled class="w-8 h-8 rounded-full border border-stone-200 flex items-center justify-center text-stone-400 bg-stone-100 shrink-0 cursor-not-allowed">
                                        <span class="material-symbols-outlined text-[20px]">close</span>
                                    </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                

            </div>

            <!-- Right: Sidebar Keranjang (30%) - Desktop Only -->
            <div class="hidden lg:flex w-[35%] xl:w-[30%] sticky top-28 bg-white rounded-[2rem] border border-stone-200 shadow-sm p-6 flex-col max-h-[calc(100vh-140px)]">
                <div class="flex items-center justify-between mb-4 pb-4 border-b border-stone-100 shrink-0">
                    <h2 class="text-xl font-bold flex items-center gap-2">
                        <span class="material-symbols-outlined">receipt_long</span>
                        Pesanan Saya
                    </h2>
                    <span class="bg-[#2D6A4F] text-white text-xs font-bold px-3 py-1 rounded-full">
                        {{ session('table_name', 'Takeaway') }}
                    </span>
                </div>

                <!-- Cart Items Container (scrollable) -->
                <div id="cart-container" class="flex-1 overflow-y-auto no-scrollbar space-y-4 min-h-0">
                    <!-- Empty State -->
                    <div id="cart-empty" class="h-full flex flex-col items-center justify-center text-center opacity-50 py-10">
                        <span class="material-symbols-outlined text-5xl mb-2">shopping_bag</span>
                        <p class="text-sm font-medium">Keranjang masih kosong.</p>
                    </div>
                    
                    <!-- Items will be injected here via JS -->
                </div>

                <!-- Summary (pinned at bottom) -->
                <div class="border-t border-stone-100 pt-4 space-y-2 mb-4 mt-4 shrink-0">
                    <div class="flex justify-between text-sm text-primary/60">
                        <span>Subtotal</span>
                        <span id="summary-subtotal">Rp 0</span>
                    </div>
                    <div class="flex justify-between text-sm text-primary/60">
                        <span>Pajak (10%)</span>
                        <span id="summary-tax">Rp 0</span>
                    </div>
                    <div class="flex justify-between text-xl font-bold mt-2 pt-2 border-t border-stone-100">
                        <span>Total</span>
                        <span id="summary-total">Rp 0</span>
                    </div>
                </div>

                <button onclick="checkout()" id="btn-checkout" class="w-full bg-[#3E2723] text-white py-4 rounded-xl font-bold hover:bg-primary/90 transition-all flex justify-between items-center px-6 opacity-50 cursor-not-allowed shrink-0" disabled>
                    <span>Lanjut ke Keranjang</span>
                    <span class="material-symbols-outlined">arrow_forward</span>
                </button>
            </div>
        </div>
    </main>

    <!-- Mobile Fixed Bottom Floating Bar -->
    <div id="mobile-bottom-bar" class="lg:hidden fixed bottom-6 left-4 right-4 bg-[#3E2723] text-white rounded-[1.5rem] p-4 flex justify-between items-center shadow-2xl transform translate-y-32 transition-transform duration-300 z-[60]">
        <div class="flex flex-col">
            <span id="mobile-qty" class="text-xs text-white/70 font-medium">0 Item</span>
            <span id="mobile-total" class="font-bold text-lg leading-none">Rp 0</span>
        </div>
        <button onclick="openMobileCart()" class="bg-white text-[#3E2723] px-5 py-2.5 rounded-xl font-bold text-sm flex items-center gap-2">
            Lihat Keranjang
            <span class="material-symbols-outlined text-[18px]">shopping_cart</span>
        </button>
    </div>

    <!-- Mobile Cart Modal (Drawer) -->
    <div id="mobile-cart-modal" class="fixed inset-0 z-[70] hidden">
        <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" onclick="closeMobileCart()"></div>
        <div class="absolute bottom-0 left-0 right-0 bg-white rounded-t-[2rem] flex flex-col max-h-[85vh] transform translate-y-full transition-transform duration-300" id="mobile-cart-drawer">
            <div class="p-6 border-b border-stone-100 flex justify-between items-center shrink-0">
                <h2 class="text-xl font-bold flex items-center gap-2">Pesanan Saya</h2>
                <button onclick="closeMobileCart()" class="w-8 h-8 flex items-center justify-center bg-stone-100 rounded-full">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            
            <div id="mobile-cart-container" class="flex-1 overflow-y-auto p-6 space-y-4">
                <!-- Items injected here -->
            </div>

            <div class="p-6 border-t border-stone-100 bg-stone-50 rounded-t-3xl shrink-0">
                <div class="flex justify-between text-sm text-primary/60 mb-2">
                    <span>Subtotal</span>
                    <span id="mobile-summary-subtotal">Rp 0</span>
                </div>
                <div class="flex justify-between text-sm text-primary/60 mb-4">
                    <span>Pajak (10%)</span>
                    <span id="mobile-summary-tax">Rp 0</span>
                </div>
                <div class="flex justify-between text-xl font-bold mb-6">
                    <span>Total</span>
                    <span id="mobile-summary-total">Rp 0</span>
                </div>
                <button onclick="checkout()" class="w-full bg-[#3E2723] text-white py-4 rounded-xl font-bold flex justify-between items-center px-6">
                    <span>Lanjut ke Keranjang</span>
                    <span class="material-symbols-outlined">arrow_forward</span>
                </button>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        let cart = [];

        // Format Currency Helper
        const formatRp = (number) => {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            }).format(number);
        };

        const addToCart = async (id, name, price, image) => {
            if (navigator.vibrate) navigator.vibrate(50);
            
            try {
                const response = await fetch('/api/cart/update', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({ action: 'add', item: { id, name, price, image } })
                });
                const data = await response.json();
                if(response.ok) {
                    cart = data.cart;
                    renderCart();
                } else {
                    if (data.error) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Batas Stok',
                            text: data.error,
                            confirmButtonColor: '#3E2723'
                        });
                    }
                }
            } catch(e) { console.error(e); }
        };

        const updateQuantity = async (id, action) => {
            try {
                const response = await fetch('/api/cart/update', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({ action: action, item: { id } })
                });
                const data = await response.json();
                if(response.ok) {
                    cart = data.cart;
                    renderCart();
                } else {
                    if (data.error) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Batas Stok',
                            text: data.error,
                            confirmButtonColor: '#3E2723'
                        });
                    }
                }
            } catch(e) { console.error(e); }
        };

        const removeItem = async (id) => {
            try {
                const response = await fetch('/api/cart/update', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({ action: 'remove', item: { id } })
                });
                const data = await response.json();
                if(response.ok) {
                    cart = data.cart;
                    renderCart();
                }
            } catch(e) { console.error(e); }
        };

        const generateCartHTML = () => {
            if (cart.length === 0) return '';
            
            return cart.map(item => `
                <div class="flex gap-3 bg-white p-2 border-b border-stone-50 last:border-0 relative group">
                    <img src="${item.image}" class="w-16 h-16 object-cover rounded-xl shrink-0" alt="${item.name}">
                    <div class="flex-1 flex flex-col justify-between py-1">
                        <div class="flex justify-between items-start">
                            <h4 class="font-bold text-sm leading-tight pr-6">${item.name}</h4>
                            <button onclick="removeItem(${item.id})" class="text-stone-400 hover:text-danger absolute top-2 right-2">
                                <span class="material-symbols-outlined text-[16px]">close</span>
                            </button>
                        </div>
                        <div class="flex justify-between items-center mt-2">
                            <div class="flex items-center gap-3 bg-stone-50 border border-stone-200 rounded-lg px-2 py-1">
                                <button onclick="updateQuantity(${item.id}, 'minus')" class="text-stone-500 hover:text-primary"><span class="material-symbols-outlined text-[14px]">remove</span></button>
                                <span class="text-xs font-bold w-4 text-center">${item.qty}</span>
                                <button onclick="updateQuantity(${item.id}, 'plus')" class="text-stone-500 hover:text-primary"><span class="material-symbols-outlined text-[14px]">add</span></button>
                            </div>
                            <span class="font-semibold text-sm">${formatRp(item.price * item.qty)}</span>
                        </div>
                    </div>
                </div>
            `).join('');
        };

        const renderCart = () => {
            const containerDesktop = document.getElementById('cart-container');
            const containerMobile = document.getElementById('mobile-cart-container');
            const emptyState = document.getElementById('cart-empty');
            
            const btnCheckout = document.getElementById('btn-checkout');
            const mobileBottomBar = document.getElementById('mobile-bottom-bar');
            
            let subtotal = 0;
            let totalItems = 0;

            cart.forEach(item => {
                subtotal += (item.price * item.qty);
                totalItems += item.qty;
            });

            const tax = subtotal * 0.10;
            const total = subtotal + tax;

            // Render HTML
            if (cart.length > 0) {
                const html = generateCartHTML();
                containerDesktop.innerHTML = html;
                containerMobile.innerHTML = html;
                if(emptyState) emptyState.style.display = 'none';
                
                // Enable Checkout Button
                btnCheckout.disabled = false;
                btnCheckout.classList.remove('opacity-50', 'cursor-not-allowed');
                
                // Show Mobile Bar
                mobileBottomBar.classList.remove('translate-y-32');
            } else {
                containerDesktop.innerHTML = '';
                containerDesktop.appendChild(emptyState);
                if(emptyState) emptyState.style.display = 'flex';
                
                containerMobile.innerHTML = '<div class="text-center py-10 opacity-50"><p>Keranjang kosong.</p></div>';
                
                // Disable Checkout Button
                btnCheckout.disabled = true;
                btnCheckout.classList.add('opacity-50', 'cursor-not-allowed');
                
                // Hide Mobile Bar
                mobileBottomBar.classList.add('translate-y-32');
                closeMobileCart(); // close drawer if empty
            }

            // Update Summaries Desktop
            document.getElementById('summary-subtotal').textContent = formatRp(subtotal);
            document.getElementById('summary-tax').textContent = formatRp(tax);
            document.getElementById('summary-total').textContent = formatRp(total);

            // Update Summaries Mobile
            document.getElementById('mobile-summary-subtotal').textContent = formatRp(subtotal);
            document.getElementById('mobile-summary-tax').textContent = formatRp(tax);
            document.getElementById('mobile-summary-total').textContent = formatRp(total);

            // Update Mobile Bar info
            document.getElementById('mobile-qty').textContent = `${totalItems} Item`;
            document.getElementById('mobile-total').textContent = formatRp(total);
            
            // Update Nav Badge
            const navBadge = document.getElementById('nav-cart-badge');
            navBadge.textContent = totalItems;
            if(totalItems > 0) {
                navBadge.classList.remove('opacity-0');
            } else {
                navBadge.classList.add('opacity-0');
            }
        };

        const openMobileCart = () => {
            const modal = document.getElementById('mobile-cart-modal');
            const drawer = document.getElementById('mobile-cart-drawer');
            modal.classList.remove('hidden');
            // Small delay for transition
            setTimeout(() => {
                drawer.classList.remove('translate-y-full');
            }, 10);
            document.body.style.overflow = 'hidden';
        };

        const closeMobileCart = () => {
            const modal = document.getElementById('mobile-cart-modal');
            const drawer = document.getElementById('mobile-cart-drawer');
            drawer.classList.add('translate-y-full');
            setTimeout(() => {
                modal.classList.add('hidden');
                document.body.style.overflow = '';
            }, 300);
        };

        const checkout = () => {
            window.location.href = '/keranjang';
        };
        
        // Initial render: load cart from session via initial fetch, or just rely on server side injecting. 
        // We can just fetch it once on load:
        const initCart = async () => {
            try {
                // To just get the current cart, we can send a dummy update or create a getCart endpoint.
                // For simplicity, we'll just inject the session cart from Blade directly into JS on load.
                cart = {!! json_encode(session('cart', [])) !!};
                renderCart();
            } catch(e) {}
        };
        initCart();

        // --- Category Filter Logic ---
        const catFilters = document.querySelectorAll('.cat-filter');
        const menuCards = document.querySelectorAll('.menu-card');

        catFilters.forEach(btn => {
            btn.addEventListener('click', () => {
                // Update active style
                catFilters.forEach(b => {
                    b.classList.remove('bg-[#3E2723]', 'text-white', 'shadow-md');
                    b.classList.add('bg-white', 'text-primary', 'border', 'border-stone-300');
                });
                btn.classList.add('bg-[#3E2723]', 'text-white', 'shadow-md');
                btn.classList.remove('bg-white', 'text-primary', 'border', 'border-stone-300');

                const cat = btn.dataset.category;

                menuCards.forEach(card => {
                    if (cat === 'all' || card.dataset.category === cat) {
                        card.style.display = 'flex';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        });
    </script>
    @endpush

    @stack('scripts')
</body>
</html>
