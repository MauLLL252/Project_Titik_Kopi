@extends('layouts.cashier')

@push('scripts')
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 1, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
    </style>
@endpush

@section('content')
    <!-- Main Content Canvas -->
    <main class="flex-1 h-full overflow-y-auto relative pb-24 md:pb-0">
        <div class="max-w-[1200px] mx-auto p-gutter md:p-xl flex flex-col gap-lg">
            <!-- Page Header -->
            <header class="flex flex-col md:flex-row md:items-end justify-between gap-md pt-sm">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
                <div>
                    <h1 class="font-h1 text-h1 text-primary">Laporan Kinerja</h1>
                    <p class="font-body-md text-body-md text-on-surface-variant mt-xs">Ringkasan penjualan dan aktivitas kasir hari ini.</p>
                </div>
                <div class="flex items-center gap-md self-start md:self-auto">
                    <div class="inline-flex items-center gap-sm bg-surface rounded-full border border-outline-variant/50 px-md py-xs shadow-sm">
                        <span class="material-symbols-outlined text-on-surface-variant text-[18px]">calendar_today</span>
                        <span class="font-label-sm text-label-sm text-on-surface">Bulan Ini, {{ $currentMonthName }}</span>
                        <span class="material-symbols-outlined text-on-surface-variant text-[20px] cursor-pointer hover:text-primary transition-colors">expand_more</span>
                    </div>

                    <!-- Export Excel -->
                    <a href="{{ route('cashier.reports.export', ['month' => $selectedMonth]) }}" class="inline-flex items-center gap-sm bg-[#16A34A] text-white hover:bg-green-700 transition-colors rounded-full px-md py-xs shadow-sm font-label-sm font-semibold">
                        <span class="material-symbols-outlined text-[18px]">download</span>
                        Export Excel
                    </a>
                </div>
            </header>

            <!-- Bento Grid Layout -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-md md:gap-lg">
                <!-- Stat Card 1: Total Pendapatan -->
                <div class="bg-surface rounded-xl border border-outline-variant/30 p-lg shadow-[0_4px_12px_rgba(62,39,35,0.02)] hover:shadow-[0_4px_12px_rgba(62,39,35,0.06)] transition-shadow flex flex-col justify-between gap-md">
                    <div class="flex items-center justify-between">
                        <h3 class="font-label-sm text-label-sm text-on-surface-variant">Total Pendapatan</h3>
                        <div class="w-8 h-8 rounded-full bg-primary-container/10 flex items-center justify-center text-primary">
                            <span class="material-symbols-outlined text-[18px]">payments</span>
                        </div>
                    </div>
                    <div>
                        <div class="font-h2 text-h2 text-on-surface">Rp {{ number_format($totalRevenueThisMonth, 0, ',', '.') }}</div>
                        <div class="flex items-center gap-xs mt-sm font-caption text-caption {{ $revenueChange >= 0 ? 'text-secondary' : 'text-error' }}">
                            <span class="material-symbols-outlined text-[16px]">{{ $revenueChange >= 0 ? 'trending_up' : 'trending_down' }}</span>
                            <span>{{ $revenueChange >= 0 ? '+' : '' }}{{ number_format($revenueChange, 1) }}% dari bulan lalu</span>
                        </div>
                    </div>
                </div>

                <!-- Stat Card 2: Total Pesanan -->
                <div class="bg-surface rounded-xl border border-outline-variant/30 p-lg shadow-[0_4px_12px_rgba(62,39,35,0.02)] hover:shadow-[0_4px_12px_rgba(62,39,35,0.06)] transition-shadow flex flex-col justify-between gap-md">
                    <div class="flex items-center justify-between">
                        <h3 class="font-label-sm text-label-sm text-on-surface-variant">Total Pesanan</h3>
                        <div class="w-8 h-8 rounded-full bg-secondary-container/30 flex items-center justify-center text-on-secondary-container">
                            <span class="material-symbols-outlined text-[18px]">receipt</span>
                        </div>
                    </div>
                    <div>
                        <div class="font-h2 text-h2 text-on-surface">{{ $totalOrdersThisMonth }}</div>
                        <div class="flex items-center gap-xs mt-sm font-caption text-caption {{ $ordersChange >= 0 ? 'text-secondary' : 'text-on-surface-variant' }}">
                            <span class="material-symbols-outlined text-[16px]">{{ $ordersChange >= 0 ? 'trending_up' : 'horizontal_rule' }}</span>
                            <span>{{ $ordersChange > 0 ? '+'.$ordersChange : $ordersChange }} pesanan dari bulan lalu</span>
                        </div>
                    </div>
                </div>

                <!-- Stat Card 3: Rata-rata Transaksi -->
                <div class="bg-surface rounded-xl border border-outline-variant/30 p-lg shadow-[0_4px_12px_rgba(62,39,35,0.02)] hover:shadow-[0_4px_12px_rgba(62,39,35,0.06)] transition-shadow flex flex-col justify-between gap-md">
                    <div class="flex items-center justify-between">
                        <h3 class="font-label-sm text-label-sm text-on-surface-variant">Rata-rata Transaksi</h3>
                        <div class="w-8 h-8 rounded-full bg-surface-variant flex items-center justify-center text-on-surface-variant">
                            <span class="material-symbols-outlined text-[18px]">calculate</span>
                        </div>
                    </div>
                    <div>
                        <div class="font-h2 text-h2 text-on-surface">Rp {{ number_format($avgTransactionThisMonth, 0, ',', '.') }}</div>
                        <div class="flex items-center gap-xs mt-sm font-caption text-caption text-on-surface-variant">
                            <span class="material-symbols-outlined text-[16px]">horizontal_rule</span>
                            <span>Stabil</span>
                        </div>
                    </div>
                </div>

                <!-- Chart Section: Grafik Penjualan (Span 2 Cols) -->
                <div class="bg-surface rounded-xl border border-outline-variant/30 p-lg shadow-[0_4px_12px_rgba(62,39,35,0.02)] md:col-span-2 flex flex-col h-80">
                    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-lg gap-4">
                        <h3 class="font-h3 text-h3 text-on-surface">Tren Pendapatan Bulanan: {{ $currentMonthName }}</h3>
                        
                        <div class="flex items-center gap-2 bg-surface-container-low p-1 rounded-lg border border-outline-variant/30 shadow-sm">
                            <a href="?month={{ $prevMonth }}" class="w-8 h-8 rounded text-on-surface-variant flex items-center justify-center hover:bg-surface-variant hover:text-primary transition-colors" title="Bulan Sebelumnya"><span class="material-symbols-outlined text-[20px]">chevron_left</span></a>
                            
                            <form action="" method="GET" class="flex items-center m-0">
                                <input type="month" name="month" value="{{ $selectedMonth }}" class="bg-transparent font-label-sm text-label-sm text-primary focus:outline-none cursor-pointer px-2" onchange="this.form.submit()">
                            </form>
                            
                            <a href="?month={{ $nextMonth }}" class="w-8 h-8 rounded text-on-surface-variant flex items-center justify-center hover:bg-surface-variant hover:text-primary transition-colors" title="Bulan Berikutnya"><span class="material-symbols-outlined text-[20px]">chevron_right</span></a>
                        </div>
                    </div>
                    <!-- Chart Canvas -->
                    <div class="flex-1 w-full h-full relative">
                        <canvas id="revenueChart"></canvas>
                    </div>
                </div>

                <!-- Category Split -->
                <div class="bg-surface rounded-xl border border-outline-variant/30 p-lg shadow-[0_4px_12px_rgba(62,39,35,0.02)] flex flex-col gap-md">
                    <h3 class="font-h3 text-h3 text-on-surface">Proporsi Kategori</h3>
                    <div class="flex flex-col gap-sm mt-sm flex-1 justify-center">
                        @if(count($categoryProportions) > 0)
                            @foreach($categoryProportions as $cat)
                            <div class="flex items-center gap-sm">
                                <div class="w-3 h-3 rounded-full {{ $cat['color'] }}"></div>
                                <span class="font-body-md text-body-md text-on-surface flex-1">{{ $cat['name'] }}</span>
                                <span class="font-label-sm text-label-sm font-semibold">{{ $cat['percentage'] }}%</span>
                            </div>
                            @endforeach
                        @else
                            <div class="text-on-surface-variant text-sm">Belum ada data penjualan bulan ini.</div>
                        @endif
                    </div>
                    <!-- Mini horizontal progress bar representation -->
                    <div class="h-2 w-full flex rounded-full overflow-hidden mt-auto bg-surface-variant">
                        @foreach($categoryProportions as $cat)
                        <div class="{{ $cat['color'] }} h-full" style="width: {{ $cat['percentage'] }}%;"></div>
                        @endforeach
                    </div>
                </div>

                <!-- Top Selling Items -->
                <div class="bg-surface rounded-xl border border-outline-variant/30 p-lg shadow-[0_4px_12px_rgba(62,39,35,0.02)] md:col-span-3 mt-sm">
                    <div class="flex items-center justify-between mb-lg border-b border-outline-variant/20 pb-md">
                        <h3 class="font-h3 text-h3 text-on-surface">Menu Terlaris Bulan Ini</h3>
                        <button onclick="document.getElementById('modal-top-items').classList.remove('hidden')" class="flex items-center gap-xs font-label-sm text-label-sm text-on-surface-variant hover:text-primary transition-colors">
                            Lihat Semua <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                        </button>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-md">
                        @forelse($topItems as $index => $item)
                        <!-- Item -->
                        <div class="flex items-center gap-md p-sm rounded-lg hover:bg-surface-container-low transition-colors group cursor-default">
                            <div class="w-16 h-16 rounded-lg overflow-hidden flex-shrink-0 bg-surface-container border border-outline-variant/20">
                                <img src="{{ $item->image_path ? asset('storage/'.$item->image_path) : 'https://ui-avatars.com/api/?name='.urlencode($item->name).'&background=f4eceb&color=271310' }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"/>
                            </div>
                            <div class="flex-1 flex flex-col justify-center">
                                <div class="flex justify-between items-start">
                                    <h4 class="font-label-sm text-label-sm text-on-surface line-clamp-1">{{ $item->name }}</h4>
                                    <span class="font-caption text-caption {{ $index === 0 ? 'text-secondary bg-secondary-container/50' : 'text-on-surface-variant bg-surface-variant' }} font-semibold px-xs py-[2px] rounded">#{{ $index + 1 }}</span>
                                </div>
                                <span class="font-caption text-caption text-on-surface-variant mt-xs">{{ $item->category_name ?? 'Tanpa Kategori' }}</span>
                                <div class="flex justify-between items-end mt-xs">
                                    <span class="font-body-md text-body-md text-on-surface font-semibold">{{ $item->total_quantity }} Terjual</span>
                                    <span class="font-label-sm text-label-sm text-primary">Rp {{ number_format($item->total_revenue, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-span-full text-on-surface-variant text-center py-sm">Belum ada menu yang terjual bulan ini.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- Modal Top Items -->
<div id="modal-top-items" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm hidden">
    <div class="bg-surface rounded-2xl w-full max-w-2xl max-h-[80vh] flex flex-col shadow-2xl overflow-hidden mx-4">
        <div class="p-lg border-b border-outline-variant/30 flex justify-between items-center bg-surface-container-low">
            <h2 class="font-h3 text-h3 text-on-surface">Semua Menu Terjual Bulan Ini</h2>
            <button onclick="document.getElementById('modal-top-items').classList.add('hidden')" class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-surface-variant transition-colors text-on-surface-variant">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <div class="p-lg overflow-y-auto flex-1 bg-surface flex flex-col gap-sm custom-scrollbar">
            @forelse($topItemsAll as $index => $item)
            <div class="flex items-center gap-md p-sm rounded-lg hover:bg-surface-container-low transition-colors group border border-transparent hover:border-outline-variant/30">
                <div class="w-16 h-16 rounded-lg overflow-hidden flex-shrink-0 bg-surface-container border border-outline-variant/20">
                    <img src="{{ $item->image_path ? asset('storage/'.$item->image_path) : 'https://ui-avatars.com/api/?name='.urlencode($item->name).'&background=f4eceb&color=271310' }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"/>
                </div>
                <div class="flex-1 flex flex-col justify-center">
                    <div class="flex justify-between items-start">
                        <h4 class="font-label-sm text-label-sm text-on-surface line-clamp-1">{{ $item->name }}</h4>
                        <span class="font-caption text-caption {{ $index === 0 ? 'text-secondary bg-secondary-container/50' : 'text-on-surface-variant bg-surface-variant' }} font-semibold px-xs py-[2px] rounded">#{{ $index + 1 }}</span>
                    </div>
                    <span class="font-caption text-caption text-on-surface-variant mt-xs">{{ $item->category_name ?? 'Tanpa Kategori' }}</span>
                    <div class="flex justify-between items-end mt-xs">
                        <span class="font-body-md text-body-md text-on-surface font-semibold">{{ $item->total_quantity }} Terjual</span>
                        <span class="font-label-sm text-label-sm text-primary">Rp {{ number_format($item->total_revenue, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
            @empty
            <div class="text-on-surface-variant text-center py-xl">Belum ada menu yang terjual bulan ini.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Initialize Chart.js
    const ctx = document.getElementById('revenueChart').getContext('2d');
    
    // Data from Laravel Backend
    const chartLabels = @json($chartLabels);
    const chartData = @json($chartData);

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: chartLabels,
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: chartData,
                borderColor: '#3e2723', // primary-container color
                backgroundColor: 'rgba(62, 39, 35, 0.1)', // primary-container semi-transparent
                borderWidth: 3,
                pointBackgroundColor: '#271310', // primary
                pointBorderColor: '#ffffff',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6,
                fill: true,
                tension: 0.4 // smooth curve
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false // hide legend to keep it clean like the design
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let value = context.raw || 0;
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            if (value >= 1000000) {
                                return (value / 1000000) + 'jt';
                            } else if (value >= 1000) {
                                return (value / 1000) + 'k';
                            }
                            return value;
                        },
                        font: {
                            family: "'Plus Jakarta Sans', sans-serif"
                        }
                    },
                    grid: {
                        color: 'rgba(211, 195, 192, 0.3)', // outline-variant with opacity
                        drawBorder: false,
                    }
                },
                x: {
                    grid: {
                        display: false,
                        drawBorder: false,
                    },
                    ticks: {
                        font: {
                            family: "'Plus Jakarta Sans', sans-serif"
                        }
                    }
                }
            }
        }
    });
</script>
@endpush