<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Pesanan - Warkop Titik Kopi</title>
    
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
                        success: '#16A34A', // Green for completed steps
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
        .timeline-line {
            position: absolute;
            left: 11px; /* Center of the 24px icon */
            top: 24px;
            bottom: -24px;
            width: 2px;
            z-index: 0;
        }
        .step-container:last-child .timeline-line {
            display: none;
        }
        /* State transition classes */
        .step-icon, .step-box, .timeline-line {
            transition: all 0.5s ease;
        }
    </style>
</head>
<body class="bg-background text-primary font-sans antialiased dot-pattern min-h-screen flex flex-col">

    <!-- Navbar -->
    <nav class="bg-[#FCFAF8]/90 backdrop-blur-md border-b border-stone-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16 md:h-20">
                <a href="/" class="text-xl md:text-2xl font-bold tracking-tighter flex items-center gap-2">
                    <span class="material-symbols-outlined text-secondary" style="font-variation-settings: 'FILL' 1;">coffee</span>
                    Titik Kopi
                </a>
                
                <div class="hidden lg:flex items-center gap-8 text-sm font-semibold text-primary/80">
                    <a href="/pilih-meja" class="hover:text-secondary transition-colors">Meja</a>
                    <a href="/pilih-menu" class="hover:text-secondary transition-colors">Menu</a>
                    <a href="/keranjang" class="hover:text-secondary transition-colors">Keranjang</a>
                    <a href="/status" class="relative text-primary font-bold after:content-[''] after:absolute after:left-0 after:-bottom-2 after:w-full after:h-[3px] after:bg-success after:rounded-full">Status</a>
                </div>

                <div class="flex items-center gap-4">
                    <div class="hidden md:flex relative cursor-pointer text-primary hover:text-secondary transition-colors">
                        <span class="material-symbols-outlined text-2xl">shopping_cart</span>
                    </div>
                    <div class="hidden lg:flex w-10 h-10 rounded-full border border-stone-300 items-center justify-center cursor-pointer">
                        <span class="material-symbols-outlined text-primary">person</span>
                    </div>
                    <a href="/pilih-menu" class="hidden md:flex bg-primary text-white px-6 py-2.5 rounded-full text-sm font-bold hover:bg-primary/90 transition-all shadow-md">
                        Pesan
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
        
        <div class="mb-8">
            <h1 class="text-3xl md:text-4xl font-bold mb-2">Status Pesanan</h1>
            <p class="text-stone-500">Pantau pesanan Anda di sini.</p>
        </div>

        @if($order)
        <div class="flex flex-col lg:flex-row gap-8 lg:gap-12 items-start" id="order-tracking-container" data-order="{{ $order->order_number }}">
            
            <!-- Left: Ringkasan Pesanan (35%) -->
            <div class="w-full lg:w-[35%] bg-white p-6 rounded-[1.5rem] border border-stone-200 shadow-sm order-1 lg:order-none">
                
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <span class="text-xs text-stone-500 block mb-1">No. Pesanan</span>
                        <h2 class="text-2xl font-bold tracking-tight">{{ $order->order_number }}</h2>
                    </div>
                    <div class="bg-stone-100 text-stone-700 px-3 py-2 rounded-lg text-center min-w-20">
                        <span class="text-[10px] uppercase font-bold text-stone-500 block">Lokasi</span>
                        <span class="font-bold text-sm">Meja {{ $order->table_number }}</span>
                    </div>
                </div>

                <hr class="border-stone-100 mb-6">

                <div class="space-y-4 mb-8">
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-stone-500">Estimasi Waktu</span>
                        <span class="font-bold">10 - 15 Menit</span>
                    </div>
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-stone-500">Total Pembayaran</span>
                        <span class="font-bold text-lg">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                    </div>
                </div>

                <button class="w-full py-3.5 px-4 rounded-xl border-2 border-stone-200 text-stone-700 font-bold hover:bg-stone-50 transition-colors flex justify-center items-center gap-2">
                    <span class="material-symbols-outlined text-[20px]">help</span>
                    Butuh Bantuan?
                </button>
            </div>

            <!-- Right: Perjalanan Pesanan (Timeline) (65%) -->
            <div class="w-full lg:w-[65%] bg-white p-6 md:p-10 rounded-[2rem] border border-stone-200 shadow-sm order-2 lg:order-none">
                
                <h2 class="text-2xl font-bold mb-8">Perjalanan Pesanan</h2>
                
                <div class="space-y-6 md:space-y-8 pl-2">
                    
                    <!-- Step 1: Diterima -->
                    <div class="relative step-container" id="step-1">
                        <div class="timeline-line bg-stone-200" id="line-1"></div>
                        <div class="flex items-start gap-4 md:gap-6 relative z-10">
                            <!-- Icon -->
                            <div class="w-6 h-6 rounded-full flex items-center justify-center shrink-0 mt-1 step-icon bg-stone-200 text-stone-400" id="icon-1">
                                <span class="material-symbols-outlined text-[14px]">receipt_long</span>
                            </div>
                            <!-- Content -->
                            <div class="flex-1 step-box transition-all p-4 -mt-3 rounded-xl" id="box-1">
                                <div class="flex justify-between items-start mb-1">
                                    <h3 class="font-bold text-lg" id="title-1">Pesanan Diterima</h3>
                                    <span class="text-xs font-semibold" id="time-1">--:--</span>
                                </div>
                                <p class="text-sm" id="desc-1">Barista kami telah menerima pesanan Anda.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Step 2: Disiapkan -->
                    <div class="relative step-container" id="step-2">
                        <div class="timeline-line bg-stone-200" id="line-2"></div>
                        <div class="flex items-start gap-4 md:gap-6 relative z-10">
                            <div class="w-6 h-6 rounded-full flex items-center justify-center shrink-0 mt-1 step-icon bg-stone-200 text-stone-400" id="icon-2">
                                <span class="material-symbols-outlined text-[14px]">coffee_maker</span>
                            </div>
                            <div class="flex-1 step-box transition-all p-4 -mt-3 rounded-xl" id="box-2">
                                <div class="flex justify-between items-start mb-1">
                                    <h3 class="font-bold text-lg" id="title-2">Sedang Disiapkan</h3>
                                    <span class="text-xs font-semibold" id="time-2">--:--</span>
                                </div>
                                <p class="text-sm" id="desc-2">Pesanan sedang diracik dengan sepenuh hati.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Step 3: Siap Diambil -->
                    <div class="relative step-container" id="step-3">
                        <div class="flex items-start gap-4 md:gap-6 relative z-10">
                            <div class="w-6 h-6 rounded-full flex items-center justify-center shrink-0 mt-1 step-icon bg-stone-200 text-stone-400" id="icon-3">
                                <span class="material-symbols-outlined text-[14px]">takeout_dining</span>
                            </div>
                            <div class="flex-1 step-box transition-all p-4 -mt-3 rounded-xl" id="box-3">
                                <div class="flex justify-between items-start mb-1">
                                    <h3 class="font-bold text-lg" id="title-3">Siap Diambil</h3>
                                    <span class="text-xs font-semibold" id="time-3">--:--</span>
                                </div>
                                <p class="text-sm" id="desc-3">Pesanan Anda siap untuk diambil atau sedang diantarkan.</p>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

        </div>
        @else
        <!-- Empty State -->
        <div class="bg-white p-12 rounded-[2rem] border border-stone-200 text-center flex flex-col items-center justify-center opacity-80 max-w-2xl mx-auto">
            <span class="material-symbols-outlined text-6xl text-stone-300 mb-4">search_off</span>
            <h3 class="text-xl font-bold text-stone-600 mb-2">Belum Ada Pesanan Aktif</h3>
            <p class="text-stone-500 mb-6">Kami tidak menemukan pesanan aktif di sesi Anda. Silakan memesan melalui menu terlebih dahulu.</p>
            <a href="/pilih-menu" class="bg-primary text-white px-6 py-2.5 rounded-full font-bold shadow-md hover:bg-primary/90 transition-all">Pesan Sekarang</a>
        </div>
        @endif
    </main>

    <!-- Footer for large screens -->
    <footer class="mt-auto pt-8 border-t border-stone-200 max-w-7xl mx-auto px-4 w-full hidden lg:block mb-8">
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

    @if($order)
    @push('scripts')
    <script>
        const orderNumber = document.getElementById('order-tracking-container').dataset.order;

        // UI Update Function
        const updateTimelineUI = (statusLevel, timeStr) => {
            // Reset all first
            for(let i=1; i<=3; i++) {
                document.getElementById(`icon-${i}`).className = "w-6 h-6 rounded-full flex items-center justify-center shrink-0 mt-1 step-icon bg-stone-200 text-stone-400";
                if(i < 3) document.getElementById(`line-${i}`).className = "timeline-line bg-stone-200";
                document.getElementById(`box-${i}`).className = "flex-1 step-box transition-all p-4 -mt-3 rounded-xl";
                document.getElementById(`title-${i}`).className = "font-bold text-lg text-stone-400";
                document.getElementById(`desc-${i}`).className = "text-sm text-stone-400";
            }

            // Loop and apply styles
            for(let i=1; i<=3; i++) {
                const icon = document.getElementById(`icon-${i}`);
                const line = document.getElementById(`line-${i}`);
                const box = document.getElementById(`box-${i}`);
                const title = document.getElementById(`title-${i}`);
                const desc = document.getElementById(`desc-${i}`);
                const time = document.getElementById(`time-${i}`);

                if (i < statusLevel) {
                    // Passed state
                    icon.className = "w-6 h-6 rounded-full flex items-center justify-center shrink-0 mt-1 step-icon bg-success text-white shadow-[0_0_10px_rgba(22,163,74,0.3)]";
                    icon.innerHTML = `<span class="material-symbols-outlined text-[14px] font-bold">check</span>`;
                    if(line) line.className = "timeline-line bg-success";
                    title.className = "font-bold text-lg text-stone-800";
                    desc.className = "text-sm text-stone-600";
                } else if (i === statusLevel) {
                    // Active state
                    icon.className = "w-6 h-6 rounded-full flex items-center justify-center shrink-0 mt-1 step-icon bg-[#3E2723] text-white shadow-md";
                    icon.innerHTML = `<span class="material-symbols-outlined text-[14px]">local_cafe</span>`;
                    if(line) line.className = "timeline-line bg-stone-200 border-l-2 border-dashed border-[#3E2723] bg-transparent"; // Dashed line for active
                    
                    // Highlight box
                    box.className = "flex-1 step-box transition-all p-4 -mt-3 rounded-xl bg-stone-100/80 shadow-sm border border-stone-200/50";
                    title.className = "font-bold text-lg text-stone-800";
                    desc.className = "text-sm text-stone-600";
                    
                    time.textContent = timeStr; // Update current time on active step
                    time.className = "text-xs font-bold text-stone-800";
                }
            }
        }

        const fetchStatus = async () => {
            try {
                const res = await fetch(`/api/orders/${orderNumber}/status`);
                if(res.ok) {
                    const data = await res.json();
                    
                    let level = 1;
                    if(data.status === 'diproses') level = 2;
                    else if(data.status === 'selesai' || data.status === 'diarsipkan') level = 3;

                    updateTimelineUI(level, data.updated_at);
                }
            } catch(e) {
                console.error("Polling error", e);
            }
        };

        // Initial fetch
        fetchStatus();

        // Start polling every 5 seconds
        setInterval(fetchStatus, 5000);
    </script>
    @endpush
    @endif

    @stack('scripts')
</body>
</html>
