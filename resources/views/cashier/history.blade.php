@extends('layouts.cashier')

@push('styles')
<style>
    body { background-color: #fff8f6; }
    .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
    .ambient-shadow-sm { box-shadow: 0 1px 2px 0 rgba(39, 19, 16, 0.05); }
        .ambient-shadow-md { box-shadow: 0 4px 12px 0 rgba(39, 19, 16, 0.06); }
        .ambient-shadow-lg { box-shadow: 0 10px 25px -5px rgba(39, 19, 16, 0.08); }
        .glass-card { background: rgba(249, 246, 240, 0.7); backdrop-filter: blur(10px); border: 1px solid rgba(224, 221, 215, 0.5); }
        
        /* Filter Button Active States */
        .filter-active {
            background-color: var(--color-primary-container, #3e2723) !important;
            color: var(--color-on-primary-container, #ae8d87) !important;
            font-weight: 600;
        }
        </style>
@endpush

@section('content')
    <!-- Main Content Canvas -->
    <main class="flex-1 flex flex-col h-full overflow-hidden bg-background">
        <!-- Header Section -->
        <header class="px-xl py-lg flex items-center justify-between border-b border-outline-variant/30 bg-surface/90 backdrop-blur-md z-30 flex-shrink-0">
            <div>
                <h1 class="font-h2 text-h2 text-primary">Riwayat Pesanan</h1>
                <p class="font-body-md text-body-md text-on-surface-variant mt-xs">Kelola semua transaksi harian Warkop Titik Kopi.</p>
            </div>
            <div class="flex items-center gap-md">
                <button class="w-10 h-10 rounded-full bg-surface-container flex items-center justify-center text-on-surface hover:bg-surface-variant transition-colors ambient-shadow-sm">
                    <span class="material-symbols-outlined" data-icon="notifications">notifications</span>
                </button>
                <div class="hidden lg:flex flex-col text-right">
                    <span class="font-label-sm text-label-sm text-on-surface" id="headerDate">--</span>
                    <span class="font-caption text-caption text-on-surface-variant" id="headerTime">--</span>
                </div>
            </div>
        </header>

        <!-- Content Area -->
        <div class="flex-1 overflow-y-auto p-xl custom-scrollbar" id="mainScrollArea">
            <div class="max-w-[1200px] mx-auto space-y-lg">
                <!-- Action Bar: Search & Filters -->
                <div class="glass-card rounded-xl p-md flex flex-col md:flex-row gap-md items-center justify-between ambient-shadow-sm">
                    <!-- Search Input -->
                    <div class="relative w-full md:w-96">
                        <span class="material-symbols-outlined absolute left-sm top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
                        <input id="searchInput" class="w-full pl-xl pr-md py-sm bg-surface-container-lowest border border-outline-variant/50 rounded-lg font-body-md text-body-md text-on-surface focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors placeholder:text-on-surface-variant/70" placeholder="Cari ID Pesanan, Meja, atau Item..." type="text"/>
                    </div>
                    
                    <!-- Filters -->
                    <div class="flex flex-wrap items-center gap-sm w-full md:w-auto">
                        <!-- Date Filter -->
                        <div class="relative overflow-hidden group">
                            <button class="flex items-center gap-xs px-md py-sm bg-surface-container-lowest border border-outline-variant/50 rounded-lg font-label-sm text-label-sm text-on-surface group-hover:bg-surface-variant/50 transition-colors w-full">
                                <span class="material-symbols-outlined text-[18px]">calendar_today</span>
                                <span id="dateFilterLabel">Hari Ini</span>
                                <span class="material-symbols-outlined text-[18px]">arrow_drop_down</span>
                            </button>
                            <input type="date" id="dateFilter" class="absolute inset-0 opacity-0 cursor-pointer w-full h-full">
                        </div>

                        <!-- Status Filter Chips -->
                        <div class="flex bg-surface-container rounded-lg p-xs" id="statusFilters">
                            <button data-status="semua" class="status-btn filter-active px-md py-xs rounded-md font-label-sm text-label-sm shadow-sm transition-colors text-on-surface-variant">Semua</button>
                            <button data-status="selesai" class="status-btn px-md py-xs rounded-md text-on-surface-variant font-label-sm text-label-sm hover:text-on-surface transition-colors">Selesai</button>
                            <button data-status="diarsipkan" class="status-btn px-md py-xs rounded-md text-on-surface-variant font-label-sm text-label-sm hover:text-on-surface transition-colors">Diarsipkan</button>
                            <button data-status="menunggu" class="status-btn px-md py-xs rounded-md text-on-surface-variant font-label-sm text-label-sm hover:text-on-surface transition-colors">Menunggu</button>
                            <button data-status="diproses" class="status-btn px-md py-xs rounded-md text-on-surface-variant font-label-sm text-label-sm hover:text-on-surface transition-colors">Diproses</button>
                        </div>
                    </div>
                </div>

                <!-- Bento Grid Layout for Orders -->
                <div id="ordersGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-md">
                    <!-- Cards will be injected here via JS -->
                </div>
                
                <!-- Pagination / Load More -->
                <div class="flex justify-center pt-md pb-xl">
                    <button id="loadMoreBtn" class="hidden px-xl py-sm bg-surface-container-high border border-outline-variant/50 rounded-lg font-button text-button text-primary hover:bg-surface-variant transition-colors ambient-shadow-sm">
                        Muat Lebih Banyak
                    </button>
                </div>
            </div>
        </div>
    </main>

    <!-- Modal Detail Pesanan -->
    <div id="detailModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" onclick="closeDetailModal()"></div>
        <div class="relative bg-surface rounded-xl max-w-lg w-full ambient-shadow-lg flex flex-col max-h-[90vh]">
            <div class="p-md border-b border-outline-variant/30 flex justify-between items-center">
                <h3 class="font-h3 text-h3 text-primary">Detail Pesanan <span id="modalOrderId"></span></h3>
                <button onclick="closeDetailModal()" class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-surface-variant text-on-surface-variant">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            <div class="p-md overflow-y-auto" id="modalContent">
                <!-- Detail injected here -->
            </div>
            <div class="p-md border-t border-outline-variant/30 bg-surface-container-lowest rounded-b-xl flex justify-between items-center">
                <span class="font-label-sm text-on-surface-variant">Total Pembayaran</span>
                <span class="font-h2 text-h3 text-primary" id="modalTotal">Rp 0</span>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const API_BASE = '/api/cashier';
        let currentPage = 1;
        let lastPage = 1;
        let isFetching = false;

        // Filter state
        let currentStatus = 'semua';
        let searchQuery = '';
        let dateQuery = ''; // empty means today logically, but user can set date

        // Number formatter
        const formatRupiah = (number) => {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            }).format(number);
        };

        // UI Date/Time header
        setInterval(() => {
            const now = new Date();
            document.getElementById('headerDate').innerText = now.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
            document.getElementById('headerTime').innerText = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) + ' WIB';
        }, 1000);

        // Fetch Data
        async function fetchHistory(append = false) {
            if (isFetching) return;
            isFetching = true;
            
            const btnLoadMore = document.getElementById('loadMoreBtn');
            if(btnLoadMore) btnLoadMore.innerText = "Memuat...";

            try {
                let url = `${API_BASE}/orders/history?page=${currentPage}`;
                if (currentStatus !== 'semua') url += `&status=${currentStatus}`;
                if (searchQuery) url += `&search=${encodeURIComponent(searchQuery)}`;
                if (dateQuery) url += `&date=${dateQuery}`;

                const response = await fetch(url);
                const json = await response.json();
                
                if (json.data) {
                    renderGrid(json.data, append);
                    
                    // Pagination handling
                    lastPage = json.meta.last_page;
                    if (currentPage < lastPage) {
                        btnLoadMore.classList.remove('hidden');
                        btnLoadMore.innerText = "Muat Lebih Banyak";
                    } else {
                        btnLoadMore.classList.add('hidden');
                    }
                }
            } catch (error) {
                console.error("Gagal menarik data riwayat:", error);
            } finally {
                isFetching = false;
            }
        }

        // Render Cards
        function renderGrid(orders, append) {
            const container = document.getElementById('ordersGrid');
            if (!append) container.innerHTML = '';

            if(orders.length === 0 && !append) {
                container.innerHTML = `<div class="col-span-full text-center py-xl text-on-surface-variant">Tidak ada riwayat pesanan yang ditemukan.</div>`;
                return;
            }

            orders.forEach(order => {
                const isBatal = order.status === 'DIARSIPKAN' || order.status === 'BATAL';
                const isSelesai = order.status === 'SELESAI';
                const isProses = order.status === 'DIPROSES';
                
                const tableLabel = order.is_takeaway ? 'Takeaway' : `Meja ${order.table ? order.table.table_number : '-'}`;
                
                let badgeClass = 'bg-surface-tint/20 text-primary'; // default/proses
                if(isSelesai) badgeClass = 'bg-secondary-container/30 text-on-secondary-container';
                if(isBatal) badgeClass = 'bg-error-container text-on-error-container';

                let itemsHtml = '';
                if(order.items && order.items.length > 0) {
                    order.items.forEach(item => {
                        itemsHtml += `
                        <li class="flex justify-between">
                            <span>${item.quantity}x ${item.menu_name}</span> 
                            <span>${formatRupiah(item.subtotal)}</span>
                        </li>`;
                    });
                }

                const cardHtml = `
                <div class="bg-surface-container-lowest rounded-xl border ${isProses ? 'border-l-4 border-l-primary' : ''} border-outline-variant/50 p-md flex flex-col gap-md ambient-shadow-sm hover:ambient-shadow-md transition-shadow ${isBatal ? 'opacity-75 grayscale-[20%]' : ''}">
                    <div class="flex justify-between items-start">
                        <div>
                            <span class="font-h3 text-h3 ${isBatal ? 'text-on-surface-variant line-through' : 'text-primary'}">${order.order_number}</span>
                            <div class="font-caption text-caption text-on-surface-variant mt-xs">${order.time} - ${order.date}</div>
                            ${order.customer_name ? `<div class="font-label-sm text-label-sm text-on-surface flex items-center gap-1 mt-1"><span class="material-symbols-outlined text-[14px]">person</span> ${order.customer_name}</div>` : ''}
                        </div>
                        <span class="inline-flex items-center px-sm py-xs rounded-full ${badgeClass} font-label-sm text-[11px] uppercase tracking-wider">${order.status}</span>
                    </div>
                    
                    <div class="flex items-center gap-sm bg-surface-container p-sm rounded-lg">
                        <span class="material-symbols-outlined ${isBatal ? 'text-on-surface-variant' : 'text-primary'}">${order.is_takeaway ? 'takeout_dining' : 'table_restaurant'}</span>
                        <span class="font-label-sm text-label-sm ${isBatal ? 'text-on-surface-variant' : 'text-on-surface'}">${tableLabel}</span>
                    </div>
                    
                    <div class="flex-1">
                        <ul class="space-y-xs font-body-md text-body-md text-on-surface-variant ${isBatal ? 'line-through' : ''}">
                            ${itemsHtml}
                        </ul>
                    </div>
                    
                    <div class="pt-sm border-t border-outline-variant/30 flex justify-between items-center">
                        <span class="font-h3 text-body-lg ${isBatal ? 'text-on-surface-variant' : 'text-primary'}">${formatRupiah(order.total_amount)}</span>
                        <button onclick="fetchDetail(${order.id})" class="px-md py-sm ${isProses ? 'bg-primary-container text-on-primary-container hover:opacity-90' : 'border border-primary text-primary hover:bg-primary/5'} font-button text-button rounded-lg transition-colors">Detail</button>
                    </div>
                </div>
                `;
                
                container.insertAdjacentHTML('beforeend', cardHtml);
            });
        }

        // Fetch Detail Modal
        async function fetchDetail(id) {
            try {
                const response = await fetch(`${API_BASE}/orders/${id}`);
                const json = await response.json();
                
                if(json.data) {
                    showDetailModal(json.data);
                }
            } catch(e) {
                console.error("Gagal memuat detail:", e);
                alert("Gagal memuat detail pesanan.");
            }
        }

        function showDetailModal(order) {
            document.getElementById('modalOrderId').innerText = order.order_number;
            document.getElementById('modalTotal').innerText = formatRupiah(order.total_amount);
            
            let itemsHtml = '';
            order.items.forEach(item => {
                itemsHtml += `
                <div class="flex justify-between items-center py-sm border-b border-outline-variant/20 last:border-0">
                    <div>
                        <div class="font-medium text-on-surface">${item.quantity}x ${item.menu_name}</div>
                        ${item.notes ? `<div class="text-caption text-on-surface-variant italic mt-xs">"${item.notes}"</div>` : ''}
                    </div>
                    <div class="text-on-surface-variant">${formatRupiah(item.subtotal)}</div>
                </div>`;
            });

            const content = `
                <div class="flex flex-col gap-sm mb-md bg-surface-container p-md rounded-lg">
                    <div class="flex justify-between"><span class="text-on-surface-variant">Status</span> <span class="font-medium">${order.status}</span></div>
                    <div class="flex justify-between"><span class="text-on-surface-variant">Tipe</span> <span class="font-medium">${order.is_takeaway ? 'Takeaway' : 'Dine In'}</span></div>
                    ${order.customer_name ? `<div class="flex justify-between"><span class="text-on-surface-variant">Pelanggan</span> <span class="font-medium">${order.customer_name}</span></div>` : ''}
                    ${!order.is_takeaway && order.table ? `<div class="flex justify-between"><span class="text-on-surface-variant">Meja</span> <span class="font-medium">${order.table.table_number}</span></div>` : ''}
                    <div class="flex justify-between"><span class="text-on-surface-variant">Waktu</span> <span class="font-medium">${order.date} ${order.time}</span></div>
                    ${order.shift && order.shift.user ? `<div class="flex justify-between"><span class="text-on-surface-variant">Kasir</span> <span class="font-medium">${order.shift.user.name}</span></div>` : ''}
                </div>
                <h4 class="font-label-sm text-on-surface-variant mb-sm uppercase tracking-wider">Item Pesanan</h4>
                <div class="flex flex-col">
                    ${itemsHtml}
                </div>
                ${order.notes ? `
                <div class="mt-md p-sm bg-error-container/30 text-on-surface rounded border border-error-container">
                    <strong>Catatan Transaksi:</strong> ${order.notes}
                </div>` : ''}
            `;

            document.getElementById('modalContent').innerHTML = content;
            document.getElementById('detailModal').classList.remove('hidden');
        }

        function closeDetailModal() {
            document.getElementById('detailModal').classList.add('hidden');
        }

        // Event Listeners
        document.addEventListener('DOMContentLoaded', () => {
            fetchHistory(); // initial load

            // Search with debounce
            let searchTimeout;
            document.getElementById('searchInput').addEventListener('input', (e) => {
                clearTimeout(searchTimeout);
                searchQuery = e.target.value;
                searchTimeout = setTimeout(() => {
                    currentPage = 1;
                    fetchHistory();
                }, 500);
            });

            // Date Filter
            document.getElementById('dateFilter').addEventListener('change', (e) => {
                dateQuery = e.target.value; // format: YYYY-MM-DD
                
                // Update Label
                const label = document.getElementById('dateFilterLabel');
                if (dateQuery) {
                    const d = new Date(dateQuery);
                    label.innerText = d.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
                } else {
                    label.innerText = "Hari Ini";
                }

                currentPage = 1;
                fetchHistory();
            });

            // Status Filter Chips
            const statusBtns = document.querySelectorAll('.status-btn');
            statusBtns.forEach(btn => {
                btn.addEventListener('click', (e) => {
                    // Update active styling
                    statusBtns.forEach(b => b.classList.remove('filter-active', 'bg-primary-container', 'text-on-primary-container'));
                    e.target.classList.add('filter-active');
                    
                    currentStatus = e.target.getAttribute('data-status');
                    currentPage = 1;
                    fetchHistory();
                });
            });

            // Load More
            document.getElementById('loadMoreBtn').addEventListener('click', () => {
                if(currentPage < lastPage) {
                    currentPage++;
                    fetchHistory(true);
                }
            });
        });
    </script>
@endpush