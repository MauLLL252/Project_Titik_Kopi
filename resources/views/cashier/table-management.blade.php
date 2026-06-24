@extends('layouts.cashier')

@push('styles')
<style>
    .dot-pattern {
        background-color: #FCFAF8;
        background-image: radial-gradient(rgba(62, 39, 35, 0.1) 1.5px, transparent 1.5px);
        background-size: 24px 24px;
    }
    
    /* Override local colors to match cashier theme if needed, or use layout colors */
    .bg-background { background-color: #FCFAF8; }
    .text-primary { color: #3E2723; }
    .bg-primary { background-color: #3E2723; }
    .text-success { color: #16A34A; }
    .bg-success { background-color: #16A34A; }
    .bg-successbg { background-color: #DCFCE7; }
</style>
@endpush

@section('content')
<div class="dot-pattern min-h-full">
    <div class="p-6 md:p-8 max-w-7xl mx-auto">
            
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
                <div>
                    <h1 class="text-3xl font-bold mb-1">Manajemen Meja</h1>
                    <p class="text-stone-500 text-sm">Kelola ketersediaan meja dan pantau pesanan pelanggan.</p>
                </div>
                <!-- Search or Actions -->
                <div class="flex flex-col md:flex-row items-center gap-4 w-full md:w-auto">
                    <a href="{{ route('cashier.tables.print-qr') }}" target="_blank" class="w-full md:w-auto bg-white border border-primary text-primary px-4 py-2.5 rounded-full font-bold text-sm hover:bg-primary hover:text-white transition-all flex items-center justify-center gap-2 shadow-sm whitespace-nowrap">
                        <span class="material-symbols-outlined text-[18px]">qr_code_2</span> Cetak QR Meja
                    </a>
                    <div class="relative w-full md:w-64">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-stone-400 text-[20px]">search</span>
                        <input type="text" id="searchInput" placeholder="Cari meja..." class="w-full pl-10 pr-4 py-2.5 rounded-full border border-stone-200 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary text-sm bg-white/80 backdrop-blur-sm">
                    </div>
                </div>
            </div>

            <!-- Dashboard Mini & Filter -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-8 gap-6">
                <!-- Stats -->
                <div class="flex gap-4">
                    <div class="bg-white px-5 py-3 rounded-2xl border border-stone-200 shadow-sm flex flex-col justify-center min-w-[100px]">
                        <span class="text-[10px] uppercase font-bold text-stone-400 mb-1">Total Meja</span>
                        <span class="text-2xl font-bold">{{ $totalTables }}</span>
                    </div>
                    <div class="bg-white px-5 py-3 rounded-2xl border border-stone-200 shadow-sm flex flex-col justify-center min-w-[100px]">
                        <span class="text-[10px] uppercase font-bold text-stone-400 mb-1">Tersedia</span>
                        <span class="text-2xl font-bold text-success">{{ $availableTables }}</span>
                    </div>
                    <div class="bg-white px-5 py-3 rounded-2xl border border-stone-200 shadow-sm flex flex-col justify-center min-w-[100px]">
                        <span class="text-[10px] uppercase font-bold text-stone-400 mb-1">Terisi</span>
                        <span class="text-2xl font-bold text-primary">{{ $occupiedTables }}</span>
                    </div>
                </div>

                <!-- Tabs Filter -->
                <div class="flex bg-white rounded-full p-1 border border-stone-200 shadow-sm overflow-x-auto w-full md:w-auto">
                    <a href="?filter=all" class="px-5 py-1.5 rounded-full text-sm font-semibold {{ $filter == 'all' ? 'bg-primary text-white shadow' : 'text-stone-500 hover:text-primary' }} transition-all whitespace-nowrap">Semua</a>
                    <a href="?filter=available" class="px-5 py-1.5 rounded-full text-sm font-semibold {{ $filter == 'available' ? 'bg-success text-white shadow' : 'text-stone-500 hover:text-success' }} transition-all whitespace-nowrap">Tersedia</a>
                    <a href="?filter=occupied" class="px-5 py-1.5 rounded-full text-sm font-semibold {{ $filter == 'occupied' ? 'bg-primary text-white shadow' : 'text-stone-500 hover:text-primary' }} transition-all whitespace-nowrap">Terisi</a>
                </div>
            </div>

            <!-- Grid Meja -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                
                @foreach($tables as $table)
                    @if($table->status === 'available')
                        <!-- Card Meja Tersedia -->
                        <div class="table-card bg-white rounded-[1.5rem] p-5 border border-stone-200 hover:-translate-y-1 hover:shadow-xl transition-all duration-300 flex flex-col h-full"
                             data-table="{{ $table->table_number }}" 
                             data-customer="" 
                             data-order="">
                            <div class="flex justify-between items-start mb-4">
                                <h3 class="text-xl font-bold">Meja {{ $table->table_number }}</h3>
                                <span class="material-symbols-outlined text-stone-300">chair_alt</span>
                            </div>
                            
                            <div class="mb-4">
                                <span class="inline-flex items-center gap-1.5 bg-successbg text-success px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider">
                                    <span class="w-1.5 h-1.5 bg-success rounded-full"></span>
                                    Tersedia
                                </span>
                            </div>

                            <div class="flex-1">
                                <p class="text-sm text-stone-400 mt-2">Tidak ada pesanan aktif. Siap digunakan.</p>
                            </div>

                            <div class="mt-6">
                                <a href="{{ route('cashier.pos', ['table_id' => $table->id]) }}" class="block text-center w-full bg-[#16A34A] text-white py-3 rounded-xl font-bold hover:bg-green-700 transition-colors shadow-sm">
                                    Pesan
                                </a>
                            </div>
                        </div>
                    @else
                        <!-- Card Meja Terisi -->
                        <div class="table-card bg-[#3E2723] text-white rounded-[1.5rem] p-5 border border-[#3E2723] hover:-translate-y-1 hover:shadow-xl transition-all duration-300 flex flex-col h-full shadow-lg"
                             data-table="{{ $table->table_number }}" 
                             data-customer="{{ $table->activeOrder->customer_name ?? '' }}" 
                             data-order="{{ $table->activeOrder->order_number ?? '' }}">
                            <div class="flex justify-between items-start mb-4">
                                <h3 class="text-xl font-bold">Meja {{ $table->table_number }}</h3>
                                <span class="material-symbols-outlined text-stone-400">groups</span>
                            </div>
                            
                            <div class="mb-4">
                                <span class="inline-flex items-center gap-1.5 bg-white/10 text-stone-200 px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider backdrop-blur-sm border border-white/5">
                                    <span class="w-1.5 h-1.5 bg-stone-300 rounded-full"></span>
                                    Terisi
                                </span>
                            </div>

                            <div class="flex-1 space-y-3 mt-1">
                                @if($table->activeOrder)
                                    <div>
                                        <span class="text-[10px] text-stone-400 uppercase font-bold tracking-wider block">ID Order</span>
                                        <span class="text-sm font-semibold">{{ $table->activeOrder->order_number }}</span>
                                    </div>
                                    <div>
                                        <span class="text-[10px] text-stone-400 uppercase font-bold tracking-wider block">Pelanggan</span>
                                        <span class="text-sm font-semibold">{{ $table->activeOrder->customer_name ?? 'Tanpa Nama' }}</span>
                                    </div>
                                    <div class="flex items-center gap-1.5 text-stone-300 text-xs mt-2 bg-white/5 p-2 rounded-lg">
                                        <span class="material-symbols-outlined text-[14px]">schedule</span>
                                        @php
                                            $diffMins = $table->activeOrder->created_at->diffInMinutes(now());
                                            $timeText = $diffMins < 60 ? $diffMins . ' menit yang lalu' : floor($diffMins/60) . ' jam yang lalu';
                                        @endphp
                                        <span>{{ $timeText }}</span>
                                    </div>
                                @else
                                    <div class="text-sm text-stone-400 italic">Pesanan tidak ditemukan (Sistem Mismatch).</div>
                                @endif
                            </div>

                            <div class="mt-6">
                                <button onclick="checkoutTable({{ $table->id }}, '{{ $table->table_number }}')" class="w-full bg-white text-[#3E2723] py-3 rounded-xl font-bold hover:bg-stone-100 transition-colors shadow-sm border border-stone-200">
                                    Kosongkan Meja
                                </button>
                            </div>
                        </div>
                    @endif
                @endforeach

            </div>

        </div>
</div>
@endsection

@push('scripts')
<script>
    async function checkoutTable(tableId, tableNumber) {
        const isConfirmed = confirm(`Apakah Anda yakin ingin mengosongkan Meja ${tableNumber}?\nIni akan mengarsipkan pesanan yang aktif di meja ini.`);
        
        if (isConfirmed) {
            try {
                const response = await fetch(`/cashier/tables/${tableId}/checkout`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    // Reload the page to reflect changes
                    window.location.reload();
                } else {
                    alert(data.error || 'Terjadi kesalahan saat mengosongkan meja.');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan jaringan.');
            }
        }
    }

    // Search Logic
    document.addEventListener('DOMContentLoaded', () => {
        const searchInput = document.getElementById('searchInput');
        const tableCards = document.querySelectorAll('.table-card');

        searchInput.addEventListener('input', (e) => {
            const query = e.target.value.toLowerCase();
            
            tableCards.forEach(card => {
                const tableNo = card.dataset.table.toLowerCase();
                const customer = card.dataset.customer.toLowerCase();
                const order = card.dataset.order.toLowerCase();
                
                if (tableNo.includes(query) || customer.includes(query) || order.includes(query)) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });
</script>
@endpush
