@extends('layouts.cashier')

@push('styles')
<style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        .filter-active {
            background-color: var(--color-primary-container, #3e2723) !important;
            color: var(--color-on-primary-container, #ae8d87) !important;
            border-color: var(--color-primary-container, #3e2723) !important;
        }
    </style>
@endpush

@section('content')
    <!-- Main Content -->
    <div class="p-gutter md:p-xl w-full max-w-7xl mx-auto h-full">
        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-xl gap-md">
            <div>
                <h1 class="font-h1 text-h1 text-primary">Manajemen Menu</h1>
                <p class="font-body-md text-body-md text-on-surface-variant mt-xs">Kelola ketersediaan dan harga produk.</p>
            </div>
            @if(auth()->user()->role === 'admin')
            <a href="{{ route('cashier.menus.create') }}" class="bg-primary text-on-primary font-button text-button px-md py-sm rounded-lg flex items-center gap-sm hover:opacity-90 transition-opacity">
                <span class="material-symbols-outlined">add</span>
                Tambah Menu
            </a>
            @endif
        </div>

        <!-- Filters & Categories -->
        <div class="flex flex-wrap gap-sm mb-lg border-b border-outline-variant/30 pb-sm">
            <button data-category="semua" class="category-btn filter-active px-md py-xs rounded-full bg-surface text-on-surface-variant font-label-sm text-label-sm border border-outline-variant hover:bg-surface-variant/50 transition-colors">Semua</button>
            @foreach($categories as $category)
            <button data-category="{{ strtolower($category->slug) }}" class="category-btn px-md py-xs rounded-full bg-surface text-on-surface-variant font-label-sm text-label-sm border border-outline-variant hover:bg-surface-variant/50 transition-colors">{{ $category->name }}</button>
            @endforeach
            
            <div class="ml-auto flex items-center bg-surface border border-outline-variant rounded-lg px-sm py-xs focus-within:border-primary transition-colors">
                <span class="material-symbols-outlined text-on-surface-variant text-sm">search</span>
                <input id="searchInput" class="bg-transparent border-none outline-none focus:ring-0 text-on-surface font-body-md text-body-md ml-xs w-48 placeholder-on-surface-variant/50" placeholder="Cari menu..." type="text"/>
            </div>
        </div>

        <!-- Menu Grid -->
        <div id="menusGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-md">
            <!-- Loading Indicator -->
            <div class="col-span-full text-center text-on-surface-variant py-xl" id="loadingState">
                Memuat data menu...
            </div>
        </div>

        <div class="flex justify-center pt-md pb-xl">
            <button id="loadMoreBtn" class="hidden px-xl py-sm bg-surface-container-high border border-outline-variant/50 rounded-lg font-button text-button text-primary hover:bg-surface-variant transition-colors">
                Muat Lebih Banyak
            </button>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        const API_BASE = '/api/cashier';
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const isAdmin = {{ auth()->user()->role === 'admin' ? 'true' : 'false' }};
        
        let currentPage = 1;
        let lastPage = 1;
        let isFetching = false;
        let currentCategory = 'semua';
        let searchQuery = '';

        const formatRupiah = (number) => {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            }).format(number);
        };

        async function fetchMenus(append = false) {
            if (isFetching) return;
            isFetching = true;
            
            if(!append) {
                document.getElementById('menusGrid').innerHTML = '<div class="col-span-full text-center text-on-surface-variant py-xl">Memuat data menu...</div>';
            }

            try {
                let url = `${API_BASE}/menus?page=${currentPage}`;
                if (currentCategory !== 'semua') url += `&category=${currentCategory}`;
                if (searchQuery) url += `&search=${encodeURIComponent(searchQuery)}`;

                const response = await fetch(url);
                const json = await response.json();
                
                if (json.data) {
                    renderGrid(json.data, append);
                    
                    lastPage = json.meta.last_page;
                    const btnLoadMore = document.getElementById('loadMoreBtn');
                    if (currentPage < lastPage) {
                        btnLoadMore.classList.remove('hidden');
                    } else {
                        btnLoadMore.classList.add('hidden');
                    }
                }
            } catch (error) {
                console.error("Gagal menarik data menu:", error);
                if(!append) document.getElementById('menusGrid').innerHTML = '<div class="col-span-full text-center text-error py-xl">Gagal memuat data menu.</div>';
            } finally {
                isFetching = false;
            }
        }

        function renderGrid(menus, append) {
            const container = document.getElementById('menusGrid');
            if (!append) container.innerHTML = '';

            if (menus.length === 0 && !append) {
                container.innerHTML = `<div class="col-span-full text-center py-xl text-on-surface-variant">Tidak ada menu yang ditemukan.</div>`;
                return;
            }

            menus.forEach(menu => {
                const isAvailable = menu.is_available;
                
                // Construct UI based on availability
                const cardClass = isAvailable ? '' : 'opacity-75';
                const imgClass = isAvailable ? 'group-hover:scale-105' : 'grayscale opacity-80';
                const badgeBg = isAvailable ? 'bg-secondary' : 'bg-error';
                const badgeText = isAvailable ? 'text-on-surface' : 'text-error';
                const badgeLabel = isAvailable ? 'Tersedia' : 'Habis';
                const priceClass = isAvailable ? 'text-primary' : 'text-on-surface-variant line-through';
                
                const cardHtml = `
                <div class="bg-surface rounded-xl border border-surface-variant shadow-sm hover:shadow-md transition-shadow flex flex-col overflow-hidden group ${cardClass}">
                    <div class="h-40 w-full relative overflow-hidden bg-surface-variant">
                        <img src="${menu.image_url}" alt="${menu.name}" class="w-full h-full object-cover transition-transform duration-300 ${imgClass}">
                        <div class="absolute top-sm right-sm bg-surface/90 backdrop-blur-sm rounded-full px-sm py-xs flex items-center gap-xs">
                            <span class="w-2 h-2 rounded-full ${badgeBg}"></span>
                            <span class="font-caption text-caption ${badgeText} font-medium">${badgeLabel}</span>
                        </div>
                        ${(menu.discount && menu.discount > 0) ? `
                        <div class="absolute top-sm left-sm bg-[#D4AF37] text-[#2C1A14] font-bold px-2 py-0.5 rounded-full text-[10px] uppercase tracking-wider shadow-md">
                            Diskon
                        </div>
                        ` : ''}
                    </div>
                    <div class="p-md flex-grow flex flex-col justify-between">
                        <div>
                            <div class="flex justify-between items-start mb-xs">
                                <h3 class="font-h3 text-h3 text-on-surface text-lg">${menu.name}</h3>
                                ${isAdmin ? `
                                <a href="/cashier/menu/${menu.id}/edit" class="text-on-surface-variant hover:text-primary transition-colors">
                                    <span class="material-symbols-outlined text-[20px]">edit</span>
                                </a>` : ''}
                            </div>
                            <p class="font-caption text-caption text-on-surface-variant mb-md line-clamp-2">${menu.description || 'Tidak ada deskripsi'}</p>
                        </div>
                        <div class="flex flex-col gap-sm mt-auto pt-sm border-t border-outline-variant/20">
                            <div class="flex justify-between items-center">
                                ${(menu.discount && menu.discount > 0) ? `
                                <div class="flex flex-col">
                                    <span class="text-[10px] text-stone-400 line-through mb-0.5">${formatRupiah(menu.price)}</span>
                                    <span class="font-button text-button text-primary">${formatRupiah(menu.price - menu.discount)}</span>
                                </div>
                                ` : `
                                <span class="font-button text-button ${priceClass}">${formatRupiah(menu.price)}</span>
                                `}
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" class="sr-only peer" ${isAvailable ? 'checked' : ''} onchange="toggleAvailability(${menu.id}, this.checked)">
                                    <div class="w-9 h-5 bg-outline-variant rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-secondary"></div>
                                </label>
                            </div>
                            <div class="flex justify-between items-center bg-surface-container-low px-sm py-xs rounded-md">
                                <span class="font-caption text-caption text-on-surface-variant">Stok:</span>
                                <div class="flex items-center gap-xs">
                                    <input type="number" id="stock-${menu.id}" value="${menu.stock ?? 0}" min="0" class="w-16 px-2 py-1 text-sm border border-outline-variant rounded bg-surface focus:outline-none focus:border-primary text-center">
                                    <button onclick="updateStockManual(${menu.id})" class="p-1 bg-primary text-on-primary rounded hover:opacity-90" title="Simpan Stok">
                                        <span class="material-symbols-outlined text-[16px]">save</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                `;
                container.insertAdjacentHTML('beforeend', cardHtml);
            });
        }

        async function toggleAvailability(id, isAvailable) {
            try {
                const response = await fetch(`${API_BASE}/menus/${id}/toggle-availability`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ is_available: isAvailable })
                });
                
                if (response.ok) {
                    currentPage = 1;
                    fetchMenus();
                } else {
                    alert('Gagal mengubah ketersediaan');
                }
            } catch (error) {
                console.error("Failed to update availability:", error);
                alert('Terjadi kesalahan jaringan');
            }
        }

        async function updateStockManual(id) {
            const stockInput = document.getElementById(`stock-${id}`);
            const newStock = stockInput.value;
            
            if(newStock === '' || newStock < 0) {
                alert('Stok tidak valid');
                return;
            }

            try {
                const response = await fetch(`${API_BASE}/menus/${id}/stock`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ stock: newStock })
                });
                
                if (response.ok) {
                    // Refresh view
                    currentPage = 1;
                    fetchMenus();
                } else {
                    alert('Gagal mengubah stok');
                }
            } catch (error) {
                console.error("Failed to update stock:", error);
                alert('Terjadi kesalahan jaringan');
            }
        }

        // Events
        document.addEventListener('DOMContentLoaded', () => {
            fetchMenus();

            // Search debounce
            let searchTimeout;
            document.getElementById('searchInput').addEventListener('input', (e) => {
                clearTimeout(searchTimeout);
                searchQuery = e.target.value;
                searchTimeout = setTimeout(() => {
                    currentPage = 1;
                    fetchMenus();
                }, 500);
            });

            // Category Chips
            const catBtns = document.querySelectorAll('.category-btn');
            catBtns.forEach(btn => {
                btn.addEventListener('click', (e) => {
                    catBtns.forEach(b => {
                        b.classList.remove('filter-active', 'bg-primary-container', 'text-on-primary-container');
                        b.classList.add('bg-surface');
                    });
                    
                    e.target.classList.add('filter-active');
                    e.target.classList.remove('bg-surface');
                    
                    currentCategory = e.target.getAttribute('data-category');
                    currentPage = 1;
                    fetchMenus();
                });
            });

            // Load More
            document.getElementById('loadMoreBtn').addEventListener('click', () => {
                if (currentPage < lastPage) {
                    currentPage++;
                    fetchMenus(true);
                }
            });
        });
    </script>
@endpush