@extends('layouts.cashier')

@section('content')
   <!-- Main Content Area -->
    <div class="flex flex-col h-full bg-background">
        <header class="px-xl py-lg flex justify-between items-center border-b border-surface-dim">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
            <div>
                <h1 class="font-h2 text-h2 text-on-background">Daftar Pesanan Aktif</h1>
                <p class="font-body-md text-body-md text-on-surface-variant mt-xs">Kelola pesanan masuk dan pantau status pembuatan.</p>
            </div>
            <div class="flex items-center gap-sm">
                <div class="bg-surface-container-high text-on-surface-variant px-md py-sm rounded-full font-label-sm text-label-sm flex items-center gap-xs">
                    <span class="material-symbols-outlined text-[18px]">sync</span>
                    Otomatis diperbarui
                </div>
            </div>
        </header>

        <!-- Kanban Board Container -->
        <div class="flex-1 p-8 overflow-y-auto bg-surface-bright/50">
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 h-full">
                
                <!-- Column 1: Menunggu -->
                <section class="flex flex-col h-full bg-surface-container-low rounded-xl border border-surface-dim p-sm shadow-sm">
                    <div class="flex justify-between items-center px-sm py-sm mb-sm border-b border-outline-variant/30">
                        <h2 class="font-h3 text-h3 text-on-surface flex items-center gap-sm">
                            <span class="w-3 h-3 rounded-full bg-error"></span> Menunggu
                        </h2>
                        <span id="count-menunggu" class="bg-surface-dim text-on-surface px-sm py-xs rounded-full font-label-sm text-label-sm">0</span>
                    </div>
                    <div id="col-menunggu" class="flex flex-col gap-md overflow-y-auto pr-xs pb-md custom-scrollbar flex-1">
                        <!-- Dynamic Content -->
                    </div>
                </section>

                <!-- Column 2: Diproses -->
                <section class="flex flex-col h-full bg-surface-container-low rounded-xl border border-surface-dim p-sm shadow-sm">
                    <div class="flex justify-between items-center px-sm py-sm mb-sm border-b border-outline-variant/30">
                        <h2 class="font-h3 text-h3 text-on-surface flex items-center gap-sm">
                            <span class="w-3 h-3 rounded-full bg-secondary-fixed-dim"></span> Diproses
                        </h2>
                        <span id="count-diproses" class="bg-surface-dim text-on-surface px-sm py-xs rounded-full font-label-sm text-label-sm">0</span>
                    </div>
                    <div id="col-diproses" class="flex flex-col gap-md overflow-y-auto pr-xs pb-md custom-scrollbar flex-1">
                        <!-- Dynamic Content -->
                    </div>
                </section>

                <!-- Column 3: Selesai -->
                <section class="flex flex-col h-full bg-surface-container-low rounded-xl border border-surface-dim p-sm shadow-sm">
                    <div class="flex justify-between items-center px-sm py-sm mb-sm border-b border-outline-variant/30">
                        <h2 class="font-h3 text-h3 text-on-surface flex items-center gap-sm text-on-surface-variant">
                            <span class="w-3 h-3 rounded-full bg-outline"></span> Selesai
                        </h2>
                        <span id="count-selesai" class="bg-surface-dim text-on-surface px-sm py-xs rounded-full font-label-sm text-label-sm">0</span>
                    </div>
                    <div id="col-selesai" class="flex flex-col gap-md overflow-y-auto pr-xs pb-md custom-scrollbar flex-1">
                        <!-- Dynamic Content -->
                    </div>
                </section>

            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const API_BASE = '/api/cashier';
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const currentUserName = '{{ auth()->user()->name ?? "Kasir" }}';

        // Number formatter
        const formatRupiah = (number) => {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            }).format(number);
        };

        // Global state
        let allOrders = {};
        let previousWaitingCount = -1;

        // Notification Sound Setup (Web Audio API)
        const audioContext = new (window.AudioContext || window.webkitAudioContext)();
        function playNotificationSound() {
            if (audioContext.state === 'suspended') {
                audioContext.resume();
            }
            
            const osc = audioContext.createOscillator();
            const gainNode = audioContext.createGain();
            
            // Suara Notifikasi Modern (Pop / Bloop)
            osc.type = 'sine';
            osc.frequency.setValueAtTime(400, audioContext.currentTime);
            osc.frequency.exponentialRampToValueAtTime(800, audioContext.currentTime + 0.05);
            osc.frequency.exponentialRampToValueAtTime(100, audioContext.currentTime + 0.15);
            
            gainNode.gain.setValueAtTime(0, audioContext.currentTime);
            gainNode.gain.linearRampToValueAtTime(0.5, audioContext.currentTime + 0.02);
            gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.15);
            
            osc.connect(gainNode);
            gainNode.connect(audioContext.destination);
            
            osc.start(audioContext.currentTime);
            osc.stop(audioContext.currentTime + 0.15);
        }

        // Fetch data
        async function fetchOrders() {
            try {
                const response = await fetch(`${API_BASE}/orders/kanban`);
                const json = await response.json();
                
                if(json.status === 'success') {
                    // Check for new waiting orders
                    const currentWaitingCount = json.data.menunggu.length;
                    if (previousWaitingCount !== -1 && currentWaitingCount > previousWaitingCount) {
                        playNotificationSound();
                    }
                    previousWaitingCount = currentWaitingCount;

                    // Update allOrders reference
                    allOrders = {};
                    [...json.data.menunggu, ...json.data.diproses, ...json.data.selesai].forEach(o => {
                        allOrders[o.id] = o;
                    });

                    renderKanban(json.data);
                }
            } catch (error) {
                console.error("Failed to fetch orders:", error);
            }
        }

        // Update status
        async function updateStatus(id, newStatus) {
            try {
                const response = await fetch(`${API_BASE}/orders/${id}/status`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ status: newStatus })
                });
                
                if(response.ok) {
                    if (newStatus === 'diproses') {
                        printReceipt(id);
                    }
                    fetchOrders(); // Refresh board
                }
            } catch (error) {
                console.error("Failed to update status:", error);
            }
        }

        // Print Receipt
        function printReceipt(id) {
            const order = allOrders[id];
            if (!order) return;

            const tableLabel = order.order_type === 'dine_in' 
                               ? (order.table ? `Meja ${order.table.table_number}` : (order.table_number ? `Meja ${order.table_number}` : 'Dine-in'))
                               : 'Takeaway';
            
            const subtotal = order.total_amount / 1.1;
            const tax = order.total_amount - subtotal;

            const storeName = '{!! \App\Models\Setting::where("key", "store_name")->value("value") ?? "Warkop Titik Kopi" !!}';
            const storeAddress = '{!! \App\Models\Setting::where("key", "store_address")->value("value") ?? "" !!}';
            const storePhone = '{!! \App\Models\Setting::where("key", "store_phone")->value("value") ?? "" !!}';

            const receiptData = {
                store_name: storeName,
                store_address: storeAddress,
                store_phone: storePhone,
                order_number: order.order_number,
                date: new Date().toLocaleString('id-ID'),
                cashier: currentUserName,
                customer_name: order.customer_name || tableLabel,
                order_type: order.order_type,
                payment_method: order.payment_method || 'cash',
                items: (order.items || []).map(i => ({
                    name: (i.menu ? i.menu.name : 'Item') + (i.notes ? `\n(Catatan: ${i.notes})` : ''),
                    qty: i.quantity,
                    price: i.price
                })),
                subtotal: Math.round(subtotal),
                tax: Math.round(tax),
                total: order.total_amount,
                auto_print: true
            };

            sessionStorage.setItem('receipt_data', JSON.stringify(receiptData));
            window.open('/receipt', '_blank', 'width=400,height=600');
        }

        // Dummy Open Shift
        async function openShift() {
            alert('Fitur Buka Shift (Harus diintegrasikan dengan Auth User & Modal Input Kas)');
        }

        // Render Kanban
        function renderKanban(data) {
            document.getElementById('count-menunggu').innerText = data.menunggu.length;
            document.getElementById('count-diproses').innerText = data.diproses.length;
            document.getElementById('count-selesai').innerText = data.selesai.length;

            renderColumn('col-menunggu', data.menunggu, 'menunggu');
            renderColumn('col-diproses', data.diproses, 'diproses');
            renderColumn('col-selesai', data.selesai, 'selesai');
        }

        function renderColumn(colId, orders, type) {
            const container = document.getElementById(colId);
            container.innerHTML = ''; // Clear existing

            orders.forEach(order => {
                const labelColor = type === 'menunggu' ? 'text-primary bg-primary-fixed/40 border-primary-fixed' 
                                 : type === 'diproses' ? 'text-on-surface bg-surface-container-high'
                                 : 'text-on-surface-variant bg-surface-container-high';
                
                const tableLabel = order.order_type === 'dine_in' 
                                   ? (order.table ? `MEJA ${order.table.table_number}` : (order.table_number ? `MEJA ${order.table_number}` : 'Dine-in'))
                                   : 'Bungkus';

                let itemsHtml = '';
                if(order.items && order.items.length > 0) {
                    order.items.forEach(item => {
                        itemsHtml += `
                        <div class="flex justify-between items-start">
                            <span class="font-medium text-on-background">${item.quantity}x ${item.menu ? item.menu.name : 'Item'}</span>
                            ${type === 'menunggu' ? `<span class="text-on-surface-variant">${formatRupiah(item.subtotal)}</span>` : ''}
                        </div>
                        ${item.notes ? `<div class="pl-sm border-l-2 border-outline-variant text-on-surface-variant font-caption text-caption mt-xs italic">"${item.notes}"</div>` : ''}
                        `;
                    });
                }

                let cardHtml = `
                <article class="bg-surface rounded-lg p-md border ${type === 'menunggu' ? 'border-primary-fixed-dim shadow-level-2' : 'border-surface-dim'} flex flex-col gap-sm relative ${type === 'selesai' ? 'opacity-70 hover:opacity-100 transition-opacity grayscale hover:grayscale-0' : ''}">
                    <div class="flex flex-col gap-1 mb-sm">
                        <div class="flex justify-between items-start">
                            <span class="font-button text-button ${labelColor} px-sm py-xs rounded border">${tableLabel}</span>
                            <span class="font-caption text-caption text-on-surface-variant bg-surface-container px-2 py-1 rounded">${order.order_number}</span>
                        </div>
                        ${order.customer_name ? `<div class="font-label-sm text-label-sm text-on-surface flex items-center gap-1 mt-1"><span class="material-symbols-outlined text-[16px] text-on-surface-variant">person</span> ${order.customer_name}</div>` : ''}
                    </div>
                    
                    <div class="font-caption text-caption text-on-surface-variant mb-xs flex items-center gap-xs">
                        <span class="material-symbols-outlined text-[14px]">
                            ${type === 'menunggu' ? 'schedule' : type === 'diproses' ? 'local_cafe' : 'check'}
                        </span> 
                        ${type === 'menunggu' ? `${order.formatted_time} • ${order.order_type === 'dine_in' ? 'Dine-in' : 'Takeaway'}` : 
                          type === 'diproses' ? 'Sedang diracik barista' : 'Pesanan siap'}
                    </div>

                    <div class="flex flex-col gap-xs font-body-md text-body-md text-on-surface border-t border-b border-surface-dim py-sm ${type !== 'menunggu' ? 'opacity-70' : ''}">
                        ${itemsHtml}
                    </div>
                    ${order.notes ? `<div class="bg-secondary-container/20 border border-secondary-container/40 rounded-md px-sm py-xs mt-xs"><span class="font-caption text-caption text-on-surface-variant flex items-start gap-1"><span class="material-symbols-outlined text-[14px] mt-0.5 shrink-0">sticky_note_2</span> <span class="italic">${order.notes}</span></span></div>` : ''}
                `;

                if(type === 'menunggu') {
                    cardHtml += `
                    <div class="flex justify-between items-center mt-xs">
                        <span class="font-label-sm text-label-sm text-on-surface-variant">Total Tagihan</span>
                        <span class="font-h3 text-h3 text-primary">${formatRupiah(order.total_amount)}</span>
                    </div>
                    <button onclick="updateStatus(${order.id}, 'diproses')" class="w-full bg-secondary-fixed-dim text-primary-container font-button text-button py-sm rounded-lg mt-sm shadow-sm hover:opacity-90 transition-opacity flex justify-center items-center gap-xs">
                        <span class="material-symbols-outlined text-[18px]">play_arrow</span>
                        Proses Pesanan
                    </button>
                    <button onclick="if(confirm('Batalkan pesanan ini? Stok akan dikembalikan otomatis.')) updateStatus(${order.id}, 'batal')" class="w-full border border-error text-error font-button text-button py-sm rounded-lg mt-2 hover:bg-error/10 transition-colors flex justify-center items-center gap-xs">
                        <span class="material-symbols-outlined text-[18px]">cancel</span>
                        Batalkan Pesanan
                    </button>
                    `;
                } else if(type === 'diproses') {
                    cardHtml += `
                    <button onclick="updateStatus(${order.id}, 'selesai')" class="w-full bg-primary-container text-on-primary-container font-button text-button py-sm rounded-lg mt-md hover:bg-primary transition-colors flex justify-center items-center gap-xs">
                        <span class="material-symbols-outlined text-[18px]">check_circle</span>
                        Tandai Selesai
                    </button>
                    `;
                } else if(type === 'selesai') {
                    cardHtml += `
                    <div class="font-body-md text-body-md text-on-surface-variant mt-xs">
                        ${order.items ? order.items.length : 0} item disajikan
                    </div>
                    <button onclick="updateStatus(${order.id}, 'diarsipkan')" class="w-full border border-outline text-on-surface-variant font-button text-button py-xs rounded-lg mt-sm hover:bg-surface-variant transition-colors flex justify-center items-center gap-xs text-sm">
                        Arsipkan
                    </button>
                    `;
                }

                cardHtml += `</article>`;
                container.innerHTML += cardHtml;
            });
        }

        // Initialize
        document.addEventListener('DOMContentLoaded', () => {
            fetchOrders();
            // Refresh every 15 seconds automatically
            setInterval(fetchOrders, 15000);
        });
    </script>
    @endpush