<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Warkop Titik Kopi</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    
    <!-- AOS CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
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
                        background: '#FAF7F2',
                        primary: '#3E2723',
                        secondary: '#D4A373',
                        surface: '#FFFFFF',
                    }
                }
            }
        }
    </script>
    <style>
        .glass {
            background: rgba(255, 255, 255, 0.5);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }
        .polaroid {
            background: white;
            padding: 10px 10px 40px 10px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }
        .polaroid::after {
            content: attr(data-caption);
            position: absolute;
            bottom: 12px;
            left: 0;
            width: 100%;
            text-align: center;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 500;
            font-size: 0.875rem;
            color: #504442;
        }
        .polaroid:nth-child(1) { transform: rotate(-3deg); }
        .polaroid:nth-child(2) { transform: rotate(2deg); margin-top: 2rem; }
        .polaroid:nth-child(3) { transform: rotate(-1deg); }
        .polaroid:nth-child(4) { transform: rotate(4deg); margin-top: -1rem; }
        .polaroid:hover { 
            transform: scale(1.05) rotate(0deg); 
            z-index: 20; 
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
        }
        .menu-card {
            transition: all 0.3s ease;
        }
        .menu-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 40px -10px rgba(62, 39, 35, 0.15);
        }
        .dot-pattern {
            background-color: #FCFAF8;
            background-image: radial-gradient(rgba(62, 39, 35, 0.15) 1.5px, transparent 1.5px);
            background-size: 24px 24px;
        }
        .nav-item.active {
            font-weight: 700;
            color: #3E2723;
        }
        .nav-item.active::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -4px;
            width: 100%;
            height: 3px;
            background-color: #3E2723;
            border-radius: 2px;
        }
    </style>
</head>
<body class="bg-background text-primary font-sans antialiased dot-pattern overflow-x-hidden">

    <!-- Spotlight Glow Follower -->
    <div id="spotlight-glow" class="fixed top-0 left-0 w-96 h-96 rounded-full bg-[#D4A373] blur-[100px] opacity-30 pointer-events-none z-0 will-change-transform"></div>

    <nav class="fixed w-full z-50 top-4 px-2 md:px-4 transition-all duration-300">
        <div class="glass max-w-5xl mx-auto px-4 md:px-6 py-3 md:py-4 rounded-full flex justify-between items-center shadow-[0_4px_30px_rgba(0,0,0,0.05)]">
            <a href="#" class="text-lg md:text-xl font-bold tracking-tighter flex items-center gap-1 md:gap-2">
                <span class="material-symbols-outlined text-secondary text-[20px] md:text-[24px]" style="font-variation-settings: 'FILL' 1;">coffee</span>
                Titik Kopi.
            </a>
            <div class="hidden md:flex items-center gap-8 text-sm font-semibold text-primary/80" id="nav-links">
                <a href="#beranda" class="nav-item hover:text-secondary transition-colors relative pb-1">Beranda</a>
                <a href="#menu" class="nav-item hover:text-secondary transition-colors relative pb-1">Menu</a>
                <a href="#lokasi" class="nav-item hover:text-secondary transition-colors relative pb-1">Lokasi</a>
                <a href="#galeri" class="nav-item hover:text-secondary transition-colors relative pb-1">Galeri</a>
                <a href="#filosofi" class="nav-item hover:text-secondary transition-colors relative pb-1">Tentang Kami</a>
            </div>
            <a href="/pilih-meja" class="bg-primary text-white px-4 md:px-6 py-2 md:py-2.5 rounded-full text-xs md:text-sm font-bold hover:bg-primary/90 hover:scale-105 active:scale-95 transition-all shadow-lg flex items-center gap-2">
                Pesan <span class="hidden md:inline">Sekarang</span>
            </a>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="beranda" class="relative min-h-screen flex items-center justify-center pt-20 overflow-hidden">
        
        <!-- Hero Content -->
        <div class="relative z-10 w-full max-w-4xl mx-auto px-4 mt-12" data-aos="fade-up">
            <div class="tilt-effect bg-white p-8 md:p-16 rounded-[2.5rem] text-center shadow-2xl relative overflow-hidden group">
                <!-- Decorative Blur -->
                <div class="absolute -top-24 -right-24 w-48 h-48 bg-secondary/30 rounded-full blur-3xl group-hover:bg-secondary/40 transition-colors duration-700"></div>
                <div class="absolute -bottom-24 -left-24 w-48 h-48 bg-primary/20 rounded-full blur-3xl group-hover:bg-primary/30 transition-colors duration-700"></div>
                
                <h1 class="text-4xl md:text-6xl lg:text-7xl font-bold mb-4 md:mb-6 tracking-tight leading-[1.1] relative z-10 text-primary">
                    Menyeduh Cerita <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-secondary">dalam Setiap Cangkir</span>
                </h1>
                <p class="text-sm md:text-lg text-primary/70 mb-8 md:mb-10 max-w-xl mx-auto leading-relaxed relative z-10 font-medium">
                    Selamat datang di ruang hangat yang menenangkan. Nikmati secangkir kopi artisanal kami, diseduh perlahan untuk menemani hari dan ceritamu.
                </p>
                <a href="#menu" class="inline-flex items-center gap-2 bg-primary text-white px-8 py-4 rounded-full font-bold hover:bg-primary/90 hover:-translate-y-1 transition-all shadow-xl relative z-10 group">
                    Lihat Menu
                    <span class="material-symbols-outlined transition-transform group-hover:translate-y-1">arrow_downward</span>
                </a>
            </div>
        </div>
    </section>

    <!-- Menu Section (Dynamic) -->
    <section id="menu" class="py-24 px-4 max-w-6xl mx-auto">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold mb-4">Pilihan Kami</h2>
            <p class="text-primary/60 max-w-2xl mx-auto">Kurasi racikan biji kopi Nusantara dan sajian autentik kami.</p>
        </div>

        <!-- Filter Categories -->
        <div class="flex flex-wrap justify-center gap-3 mb-12" id="category-filters">
            <button class="filter-btn active px-6 py-2 rounded-full border border-primary/20 bg-primary text-white font-medium text-sm transition-colors" data-category="all">Semua Menu</button>
            <button class="filter-btn px-6 py-2 rounded-full border border-primary/20 bg-transparent text-primary hover:bg-primary/5 font-medium text-sm transition-colors" data-category="1">Makanan</button>
            <button class="filter-btn px-6 py-2 rounded-full border border-primary/20 bg-transparent text-primary hover:bg-primary/5 font-medium text-sm transition-colors" data-category="2">Minuman</button>
            <button class="filter-btn px-6 py-2 rounded-full border border-primary/20 bg-transparent text-primary hover:bg-primary/5 font-medium text-sm transition-colors" data-category="3">Cemilan</button>
        </div>

        <!-- Grid Menu -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6" id="menu-grid">
            <!-- Initial SSR Render -->
            @foreach($menus as $menu)
            <div class="menu-card tilt-effect glass rounded-2xl overflow-hidden flex flex-col group cursor-pointer" data-category="{{ $menu->category_id }}" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
                <div class="relative h-48 overflow-hidden bg-primary/5">
                    @if($menu->image_path)
                        <img src="{{ asset('storage/' . $menu->image_path) }}" alt="{{ $menu->name }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                    @else
                        <!-- Placeholder Image based on category -->
                        @php
                            $placeholder = 'https://images.unsplash.com/photo-1559525839-b184a4d698c7?w=500&q=80'; // Default coffee
                            if($menu->category_id == 1) $placeholder = 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?w=500&q=80'; // Food
                            if($menu->category_id == 3) $placeholder = 'https://images.unsplash.com/photo-1621303837174-89787a7d4729?w=500&q=80'; // Snack
                        @endphp
                        <img src="{{ $placeholder }}" alt="{{ $menu->name }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                    @endif
                    <!-- Signature Badge (Optional, just for aesthetics) -->
                    @if($loop->first)
                    <div class="absolute top-3 left-3 bg-white/90 backdrop-blur-sm text-primary text-xs font-bold px-3 py-1 rounded-full shadow-sm">
                        ✨ Signature
                    </div>
                    @endif
                </div>
                <div class="p-5 flex flex-col flex-grow">
                    <h3 class="font-bold text-lg mb-1">{{ $menu->name }}</h3>
                    <p class="text-sm text-primary/60 line-clamp-2 mb-4 flex-grow">{{ $menu->description ?? 'Nikmati kelezatan rasa autentik dari Warkop Titik Kopi.' }}</p>
                    <div class="flex justify-between items-center mt-auto pt-4 border-t border-primary/10">
                        <div class="flex flex-col">
                            <span class="font-bold text-lg leading-none">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                            <span class="text-[11px] text-primary/60 font-medium mt-1">Stok: {{ $menu->stock ?? 'Tersedia' }}</span>
                        </div>
                        <button class="w-10 h-10 rounded-full bg-primary text-white flex items-center justify-center hover:bg-secondary transition-colors shadow-md group-hover:scale-110 shrink-0" onclick="window.location.href='/pilih-meja'" aria-label="Add to cart">
                            <span class="material-symbols-outlined text-[20px]">add</span>
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <!-- Empty State (Hidden by default) -->
        <div id="empty-state" class="hidden text-center py-16">
            <span class="material-symbols-outlined text-6xl text-primary/20 mb-4">search_off</span>
            <p class="text-lg text-primary/60 font-medium">Belum ada menu di kategori ini.</p>
        </div>
    </section>

    <!-- Lokasi Section -->
    <section id="lokasi" class="py-24 px-4 max-w-7xl mx-auto">
        <!-- Hero Banner Lokasi -->
        <div class="relative w-full h-[400px] rounded-[2.5rem] overflow-hidden mb-16 shadow-2xl" data-aos="zoom-in">
            <img src="https://images.unsplash.com/photo-1559525839-b184a4d698c7?q=80&w=2000&auto=format&fit=crop" class="w-full h-full object-cover" alt="Lokasi Warkop Titik Kopi">
            <!-- Overlay gelap gradasi dari bawah -->
            <div class="absolute inset-0 bg-gradient-to-t from-[#2C1A14]/90 via-[#2C1A14]/40 to-transparent"></div>
            <!-- Teks di pojok kiri bawah -->
            <div class="absolute bottom-8 left-8 md:bottom-12 md:left-12 text-white z-10">
                <h2 class="text-3xl md:text-5xl font-bold mb-3 tracking-tight">Kunjungi Titik Temu Kami</h2>
                <p class="text-white/80 md:text-lg max-w-xl font-medium">Ruang hangat untuk cerita dan secangkir kopi berkualitas di jantung kota Bekasi.</p>
            </div>
        </div>

        <!-- Section Info & Peta (Grid 2 Kolom) -->
        <div class="grid lg:grid-cols-2 gap-8 mb-16">
            <!-- Kolom Kiri: Alamat -->
            <div class="bg-primary/5 rounded-[2.5rem] p-8 md:p-12 border border-primary/10 relative overflow-hidden group" data-aos="fade-right">
                <div class="absolute -right-20 -top-20 w-64 h-64 bg-secondary/10 rounded-full blur-3xl group-hover:bg-secondary/20 transition-colors duration-700"></div>
                
                <div class="inline-flex items-center gap-2 bg-[#81B29A]/20 text-[#81B29A] px-4 py-2 rounded-full font-bold text-sm mb-6 relative z-10">
                    <span class="material-symbols-outlined text-[18px]">location_on</span>
                    ALAMAT KAMI
                </div>
                <h3 class="text-3xl md:text-4xl font-bold text-primary mb-4 relative z-10">{{ $settingsData['store_address'] ?? 'Jl. Kali Abang Tengah No.8, Bekasi' }}</h3>
                <p class="text-primary/70 leading-relaxed mb-8 relative z-10 text-lg">
                    Terletak di area yang tenang dengan rimbunnya pepohonan, Warkop Titik Kopi adalah tempat pelarian sempurna dari hiruk pikuk kota. Mudah dijangkau baik dengan kendaraan pribadi maupun transportasi umum.
                </p>
                
                <div class="space-y-6 relative z-10">
                    <div class="flex items-center gap-4 text-primary group/item cursor-pointer">
                        <div class="w-12 h-12 rounded-full bg-white shadow-sm flex items-center justify-center shrink-0 group-hover/item:scale-110 group-hover/item:bg-secondary group-hover/item:text-white transition-all">
                            <a class="material-symbols-outlined" href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $settingsData['store_phone'] ?? '6281289073178') }}" target="_blank">call</a>
                        </div>
                        <a class="font-bold text-lg" href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $settingsData['store_phone'] ?? '6281289073178') }}" target="_blank">{{ $settingsData['store_phone'] ?? '+6281289073178' }}</a>
                    </div>
                    <div class="flex items-center gap-4 text-primary group/item cursor-pointer">
                        <div class="w-12 h-12 rounded-full bg-white shadow-sm flex items-center justify-center shrink-0 group-hover/item:scale-110 group-hover/item:bg-secondary group-hover/item:text-white transition-all">
                            <span class="material-symbols-outlined">mail</span>
                        </div>
                        <a class="font-bold text-lg" href="mailto:admin@titikkopi.id" target="_blank">admin@titikkopi.id</a>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Peta -->
            <div class="bg-primary rounded-[2.5rem] p-4 md:p-6 relative overflow-hidden group shadow-2xl" data-aos="fade-left">
                <div class="w-full h-[300px] md:h-full rounded-[2rem] overflow-hidden relative">
                    <img src="img/Warkop.png" class="tilt-effect w-full h-full object-cover opacity-80 group-hover:scale-105 transition-transform duration-700" alt="Peta Lokasi">
                    <div class="absolute inset-0 bg-primary/20 group-hover:bg-primary/10 transition-colors duration-500"></div>
                    
                    <a href="https://www.google.com/maps/dir//Bina+Sarana+Informatika,+Jl.+Kali+Abang+Tengah+No.8,+Perwira,+Bekasi+Utara,+Bekasi,+West+Java+17122/data=!4m6!4m5!1m1!4e2!1m2!1m1!1s0x2e698bddb90ba0e5:0x6ca31bc5f1daa29e?sa=X&ved=1t:57443&ictx=111" target="_blank" class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 bg-white text-primary px-8 py-4 rounded-full font-bold flex items-center gap-3 hover:scale-110 active:scale-95 hover:bg-secondary hover:text-white transition-all shadow-[0_10px_40px_rgba(0,0,0,0.2)] z-10">
                        <span class="material-symbols-outlined">map</span>
                        Buka di Google Maps
                    </a>
                </div>
            </div>
        </div>

        <!-- Section Jam Operasional -->
        <div class="bg-white border border-outline-variant/30 shadow-[0_8px_30px_rgb(0,0,0,0.04)] rounded-[2.5rem] p-8 md:p-12 mb-16" data-aos="fade-up">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-8">
                <!-- Kiri -->
                <div class="lg:w-1/3">
                    <div class="inline-flex items-center gap-2 bg-secondary/10 text-secondary px-4 py-2 rounded-full font-bold text-sm mb-4">
                        <span class="material-symbols-outlined text-[18px]">schedule</span>
                        JADWAL BUKA
                    </div>
                    <h3 class="text-3xl font-bold text-primary mb-3">Jam Operasional</h3>
                    <p class="text-primary/70 text-lg">Pintu kami selalu terbuka untuk menyambut ceritamu di waktu-waktu berikut.</p>
                </div>
                
                <!-- Kanan -->
                <div class="lg:w-2/3 flex flex-col sm:flex-row gap-4">
                    @php
                        $schedule = isset($settingsData['operating_hours']) ? json_decode($settingsData['operating_hours'], true) : [
                            ['label' => 'Senin - Kamis', 'open' => '08:00', 'close' => '22:00'],
                            ['label' => 'Jumat - Sabtu', 'open' => '08:00', 'close' => '23:00'],
                            ['label' => 'Minggu', 'open' => '07:00', 'close' => '21:00'],
                        ];
                    @endphp
                    @foreach($schedule as $s)
                    <div class="flex-1 bg-background hover:bg-white p-6 rounded-3xl border border-primary/5 hover:border-secondary/30 hover:shadow-lg transition-all group">
                        <h4 class="font-bold text-primary/70 mb-2 uppercase tracking-wider text-sm">{{ $s['label'] }}</h4>
                        <p class="text-[#2C1A14] font-black text-2xl group-hover:text-secondary transition-colors">{{ $s['open'] }} <span class="text-primary/30 mx-1">-</span> {{ $s['close'] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- Galeri Section -->
    <section id="galeri" class="py-24 overflow-hidden relative">
        <div class="absolute inset-0 bg-primary/5 -skew-y-3 transform origin-bottom-right z-0"></div>
        <div class="max-w-6xl mx-auto px-4 relative z-10">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold mb-4">Galeri Momen</h2>
                <p class="text-primary/60 max-w-2xl mx-auto">Kisah kami dalam bingkai yang tak terlupa.</p>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 md:gap-12 px-4 md:px-12 items-center justify-center">
                <div class="polaroid" data-caption="Sudut Pagi" data-aos="zoom-in-up" data-aos-delay="100">
                    <img src="https://images.unsplash.com/photo-1554118811-1e0d58224f24?q=80&w=600&auto=format&fit=crop" class="tilt-effect w-full aspect-square object-cover" alt="Interior Warkop">
                </div>
                <div class="polaroid" data-caption="Biji Pilihan" data-aos="zoom-in-up" data-aos-delay="200">
                    <img src="https://images.unsplash.com/photo-1559525839-b184a4d698c7?q=80&w=600&auto=format&fit=crop" class="tilt-effect w-full aspect-square object-cover" alt="Biji Kopi">
                </div>
                <div class="polaroid" data-caption="Seduhan Pertama" data-aos="zoom-in-up" data-aos-delay="300">
                    <img src="https://images.unsplash.com/photo-1497935586351-b67a49e012bf?q=80&w=600&auto=format&fit=crop" class="tilt-effect w-full aspect-square object-cover" alt="Kopi Panas">
                </div>
                <div class="polaroid" data-caption="Karya Barista" data-aos="zoom-in-up" data-aos-delay="400">
                    <img src="https://images.unsplash.com/photo-1511920170033-f8396924c348?q=80&w=600&auto=format&fit=crop" class="tilt-effect w-full aspect-square object-cover" alt="Latte Art">
                </div>
            </div>
        </div>
    </section>

    <!-- Filosofi & Kata Mereka -->
    <!-- Filosofi & Kata Mereka -->
    <section id="filosofi" class="py-24 px-4 max-w-6xl mx-auto overflow-hidden">
        <div class="text-center mb-16" data-aos="fade-up">
            <h2 class="text-3xl md:text-4xl font-bold font-serif italic text-primary">Filosofi Kopi Kami</h2>
        </div>

        <div class="flex flex-col gap-4 md:block md:relative w-full max-w-4xl mx-auto md:h-[550px] mb-16 md:mb-0">
            <!-- Pill 1: Seduhan Asli, Cerita Abadi -->
            <div class="relative md:absolute md:top-[0%] md:left-[10%] bg-white/70 backdrop-blur-xl border border-white shadow-[0_8px_30px_rgb(0,0,0,0.04)] rounded-full px-4 py-3 md:px-5 md:py-3 flex items-center gap-3 md:gap-4 md:hover:scale-105 transition-transform z-10 w-fit mx-auto" data-aos="fade-up" data-aos-delay="100">
                <div class="w-8 h-8 md:w-10 md:h-10 rounded-full bg-[#E07A5F] text-white flex items-center justify-center shrink-0 shadow-inner">
                    <span class="material-symbols-outlined text-[16px] md:text-[18px]">local_cafe</span>
                </div>
                <span class="font-medium text-sm md:text-base italic text-primary/80 font-serif whitespace-nowrap">Seduhan Asli, Cerita Abadi</span>
            </div>

            <!-- Pill 2: Harmoni Rasa, Damai di Hati -->
            <div class="relative md:absolute md:top-[16%] md:right-[10%] bg-white/70 backdrop-blur-xl border border-white shadow-[0_8px_30px_rgb(0,0,0,0.04)] rounded-full px-4 py-3 md:px-5 md:py-3 flex items-center gap-3 md:gap-4 md:hover:scale-105 transition-transform z-10 w-fit mx-auto" data-aos="fade-up" data-aos-delay="200">
                <div class="w-8 h-8 md:w-10 md:h-10 rounded-full bg-[#5D8BF4] text-white flex items-center justify-center shrink-0 shadow-inner">
                    <span class="material-symbols-outlined text-[16px] md:text-[18px]">favorite</span>
                </div>
                <span class="font-medium text-sm md:text-base italic text-primary/80 font-serif whitespace-nowrap">Harmoni Rasa, Damai di Hati</span>
            </div>

            <!-- Pill 3: Kopi Hitam, Inspirasi Jernih -->
            <div class="relative md:absolute md:top-[33%] md:left-[5%] bg-white/70 backdrop-blur-xl border border-white shadow-[0_8px_30px_rgb(0,0,0,0.04)] rounded-full px-4 py-3 md:px-5 md:py-3 flex items-center gap-3 md:gap-4 md:hover:scale-105 transition-transform z-10 w-fit mx-auto" data-aos="fade-up" data-aos-delay="300">
                <div class="w-8 h-8 md:w-10 md:h-10 rounded-full bg-[#2B2D42] text-white flex items-center justify-center shrink-0 shadow-inner">
                    <span class="material-symbols-outlined text-[16px] md:text-[18px]">lightbulb</span>
                </div>
                <span class="font-medium text-sm md:text-base italic text-primary/80 font-serif whitespace-nowrap">Kopi Hitam, Inspirasi Jernih</span>
            </div>

            <!-- Pill 4: Sentuhan Susu, Manisnya Koneksi -->
            <div class="relative md:absolute md:top-[50%] md:right-[5%] bg-white/70 backdrop-blur-xl border border-white shadow-[0_8px_30px_rgb(0,0,0,0.04)] rounded-full px-4 py-3 md:px-5 md:py-3 flex items-center gap-3 md:gap-4 md:hover:scale-105 transition-transform z-10 w-fit mx-auto" data-aos="fade-up" data-aos-delay="400">
                <div class="w-8 h-8 md:w-10 md:h-10 rounded-full bg-[#F4D35E] text-white flex items-center justify-center shrink-0 shadow-inner">
                    <span class="material-symbols-outlined text-[16px] md:text-[18px]">link</span>
                </div>
                <span class="font-medium text-sm md:text-base italic text-primary/80 font-serif whitespace-nowrap">Sentuhan Susu, Manisnya Koneksi</span>
            </div>

            <!-- Pill 5: Koneksi dalam Komunitas -->
            <div class="relative md:absolute md:top-[66%] md:left-[15%] bg-white/70 backdrop-blur-xl border border-white shadow-[0_8px_30px_rgb(0,0,0,0.04)] rounded-full px-4 py-3 md:px-5 md:py-3 flex items-center gap-3 md:gap-4 md:hover:scale-105 transition-transform z-10 w-fit mx-auto" data-aos="fade-up" data-aos-delay="500">
                <div class="w-8 h-8 md:w-10 md:h-10 rounded-full bg-[#D25492] text-white flex items-center justify-center shrink-0 shadow-inner">
                    <span class="material-symbols-outlined text-[16px] md:text-[18px]">groups</span>
                </div>
                <span class="font-medium text-sm md:text-base italic text-primary/80 font-serif whitespace-nowrap">Koneksi dalam Komunitas</span>
            </div>

            <!-- Pill 6: Aroma Kopi, Solusi Hari -->
            <div class="relative md:absolute md:top-[83%] md:right-[20%] bg-white/70 backdrop-blur-xl border border-white shadow-[0_8px_30px_rgb(0,0,0,0.04)] rounded-full px-4 py-3 md:px-5 md:py-3 flex items-center gap-3 md:gap-4 md:hover:scale-105 transition-transform z-10 w-fit mx-auto" data-aos="fade-up" data-aos-delay="600">
                <div class="w-8 h-8 md:w-10 md:h-10 rounded-full bg-[#69D66D] text-white flex items-center justify-center shrink-0 shadow-inner">
                    <span class="material-symbols-outlined text-[16px] md:text-[18px]">check_circle</span>
                </div>
                <span class="font-medium text-sm md:text-base italic text-primary/80 font-serif whitespace-nowrap">Aroma Kopi, Solusi Hari</span>
            </div>
        </div>

        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold mb-4">Kata Mereka Tentang Kami</h2>
        </div>

        <div class="grid md:grid-cols-2 gap-8">
            <!-- Testimonial 1 -->
            <div class="glass p-8 rounded-3xl relative" data-aos="fade-right" data-aos-delay="100">
                <span class="material-symbols-outlined absolute top-6 right-6 text-5xl text-primary/10">format_quote</span>
                <p class="text-primary/80 italic leading-relaxed mb-8 relative z-10">
                    "Bekerja dari Warkop Titik Kopi adalah pengalaman yang sangat tenang. Es Kopi Susu Titik-nya memiliki keseimbangan yang sempurna antara manis dan creamy. Menjadikannya teman ideal untuk menyelesaikan pekerjaan. Rasa nyamannya sangat pantas untuk saya prefferensikan."
                </p>
                <div class="flex items-center gap-4">
    <!-- Ganti URL_GAMBAR_DI_SINI dengan path atau link gambar kamu -->
    <img 
        src="img/a.png" 
        alt="Foto Profil" 
        class="w-12 h-12 rounded-full object-cover shadow-sm"
    />
    
    <div>
        <h4 class="font-bold">Aureal Naila Belindasari</h4>
        <span class="text-sm text-primary/60">Pekerja Lepas</span>
    </div>
</div>
            </div>

            <!-- Testimonial 2 -->
            <div class="glass p-8 rounded-3xl relative" data-aos="fade-left" data-aos-delay="200">
                <span class="material-symbols-outlined absolute top-6 right-6 text-5xl text-primary/10">format_quote</span>
                <p class="text-primary/80 italic leading-relaxed mb-8 relative z-10">
                    "Saya sangat terkesan menikmati V60 Pour Over di sini. Baristanya membawa sayap ke dunia kopi yang memiliki rasa karamel dan florall. Ini membuat setiap tegukan menjadi pengalaman antusias yang menyenangkan. Suasananya juga bikin betah ngobrol santai bersama teman."
                </p>
                <div class="flex items-center gap-4">
                    <img 
        src="img/n.png" 
        alt="Foto Profil" 
        class="w-12 h-12 rounded-full object-cover shadow-sm"
    />
    
    <div>
        <h4 class="font-bold">Nabila Laila Safitri</h4>
        <span class="text-sm text-primary/60">Mahasiswa</span>
    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-primary text-white py-12 px-4 mt-12 relative z-10">
        <div class="max-w-6xl mx-auto flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="flex items-center gap-2 text-xl font-bold">
                <span class="material-symbols-outlined text-white" style="font-variation-settings: 'FILL' 1;">coffee</span>
                {{ $settingsData['store_name'] ?? 'Warkop Titik Kopi' }}
            </div>
            <div class="flex gap-6 text-sm font-medium text-white/80">
                <a href="#filosofi" class="hover:text-white transition-colors">Tentang Kami</a>
                <a href="#lokasi" class="hover:text-white transition-colors">Lokasi</a>
                <a href="https://wa.me/6281289073178" class="hover:text-white transition-colors">WhatsApp</a>
                <a href="https://www.instagram.com/maulzzz_9/" class="hover:text-white transition-colors">Instagram</a>
            </div>
            <div class="text-sm text-white/70 text-center md:text-right">
                &copy; {{ date('Y') }} {{ $settingsData['store_name'] ?? 'Warkop Titik Kopi' }}.
            </div>
        </div>
    </footer>

    <!-- Image Lightbox Modal -->
    <div id="image-modal" class="fixed inset-0 z-[100] bg-black/90 backdrop-blur-sm hidden flex-col items-center justify-center opacity-0 transition-opacity duration-300">
        <button id="modal-close" class="absolute top-6 right-6 text-white hover:text-secondary transition-colors z-10">
            <span class="material-symbols-outlined text-5xl drop-shadow-md cursor-pointer">close</span>
        </button>
        <div class="relative w-full h-full flex flex-col items-center justify-center p-4 md:p-12" id="modal-backdrop">
            <img id="modal-image" src="" class="max-w-full max-h-[85vh] object-contain rounded-2xl shadow-2xl transform scale-95 transition-transform duration-300 select-none" alt="Enlarged view">
            <p id="modal-caption" class="text-white/90 text-xl font-medium mt-6 tracking-wide drop-shadow-md"></p>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // --- Navbar Scroll Effect & Scroll Spy ---
            const navbar = document.getElementById('navbar') || document.querySelector('nav');
            const sections = document.querySelectorAll('section');
            const navItems = document.querySelectorAll('.nav-item');

            window.addEventListener('scroll', () => {
                // Navbar minimize
                if (navbar) {
                    if (window.scrollY > 50) {
                        navbar.classList.add('py-2');
                        navbar.classList.remove('py-4');
                    } else {
                        navbar.classList.add('py-4');
                        navbar.classList.remove('py-2');
                    }
                }

                // Scroll Spy
                let current = '';
                sections.forEach(section => {
                    const sectionTop = section.offsetTop;
                    if (scrollY >= (sectionTop - 300)) {
                        current = section.getAttribute('id');
                    }
                });

                navItems.forEach(item => {
                    item.classList.remove('active');
                    if (item.getAttribute('href') === `#${current}`) {
                        item.classList.add('active');
                    }
                });
            });
            
            // Trigger scroll event on load
            window.dispatchEvent(new Event('scroll'));

            // --- Menu Filtering via Fetch API ---
            const filterBtns = document.querySelectorAll('.filter-btn');
            const menuGrid = document.getElementById('menu-grid');
            const emptyState = document.getElementById('empty-state');
            
            // Format Rupiah Helper
            const formatRupiah = (number) => {
                return new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR',
                    minimumFractionDigits: 0
                }).format(number);
            };

            // Fetch Menus Function
            const fetchMenus = async (categoryId = 'all') => {
                try {
                    // Visual feedback during loading
                    menuGrid.style.opacity = '0.5';
                    
                    // Fetch data from API
                    const response = await fetch('/api/cashier/menus');
                    const json = await response.json();
                    
                    if(json.status === 'success') {
                        let menus = json.data;
                        
                        // Filter by category if not 'all'
                        if (categoryId !== 'all') {
                            menus = menus.filter(menu => menu.category_id == categoryId);
                        }
                        
                        // Render Menus
                        renderMenus(menus);
                    }
                } catch (error) {
                    console.error("Gagal mengambil data menu:", error);
                } finally {
                    menuGrid.style.opacity = '1';
                }
            };

            // Render DOM Function
            const renderMenus = (menus) => {
                menuGrid.innerHTML = '';
                
                if (menus.length === 0) {
                    emptyState.classList.remove('hidden');
                    return;
                }
                
                emptyState.classList.add('hidden');
                
                menus.forEach((menu, index) => {
                    // Determine image
                    let imgSource = '';
                    if (menu.image_path) {
                        imgSource = `/storage/${menu.image_path}`;
                    } else {
                        imgSource = 'https://images.unsplash.com/photo-1559525839-b184a4d698c7?w=500&q=80';
                        if(menu.category_id == 1) imgSource = 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?w=500&q=80';
                        if(menu.category_id == 3) imgSource = 'https://images.unsplash.com/photo-1621303837174-89787a7d4729?w=500&q=80';
                    }

                    const isSignature = index === 0 && categoryId === 'all' ? 
                        `<div class="absolute top-3 left-3 bg-white/90 backdrop-blur-sm text-primary text-xs font-bold px-3 py-1 rounded-full shadow-sm">✨ Signature</div>` : '';

                    const delay = (index + 1) * 100;

                    const cardHtml = `
                        <div class="menu-card tilt-effect glass rounded-2xl overflow-hidden flex flex-col group cursor-pointer" data-category="${menu.category_id}" data-aos="fade-up" data-aos-delay="${delay}">
                            <div class="relative h-48 overflow-hidden bg-primary/5">
                                <img src="${imgSource}" alt="${menu.name}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                                ${isSignature}
                            </div>
                            <div class="p-5 flex flex-col flex-grow">
                                <h3 class="font-bold text-lg mb-1">${menu.name}</h3>
                                <p class="text-sm text-primary/60 line-clamp-2 mb-4 flex-grow">${menu.description || 'Nikmati kelezatan rasa autentik dari Warkop Titik Kopi.'}</p>
                                <div class="flex justify-between items-center mt-auto pt-4 border-t border-primary/10">
                                    <span class="font-bold text-lg">${formatRupiah(menu.price)}</span>
                                    <button class="w-10 h-10 rounded-full bg-primary text-white flex items-center justify-center hover:bg-secondary transition-colors shadow-md group-hover:scale-110" aria-label="Add to cart">
                                        <span class="material-symbols-outlined text-[20px]">add</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    `;
                    menuGrid.innerHTML += cardHtml;
                });
                
                // Refresh AOS so it detects the newly injected DOM elements
                setTimeout(() => {
                    AOS.refresh();
                    initTiltEffect();
                }, 50);
            };

            // Filter Button Click Event
            let categoryId = 'all';
            filterBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    // Update active state styling
                    filterBtns.forEach(b => {
                        b.classList.remove('bg-primary', 'text-white');
                        b.classList.add('bg-transparent', 'text-primary');
                    });
                    btn.classList.remove('bg-transparent', 'text-primary');
                    btn.classList.add('bg-primary', 'text-white');

                    // Fetch and filter
                    categoryId = btn.getAttribute('data-category');
                    fetchMenus(categoryId);
                });
            });

            // --- Spotlight Glow Follower ---
            const glow = document.getElementById('spotlight-glow');
            let mouseX = window.innerWidth / 2;
            let mouseY = window.innerHeight / 2;
            let glowX = mouseX;
            let glowY = mouseY;
            
            window.addEventListener('mousemove', (e) => {
                mouseX = e.clientX;
                mouseY = e.clientY;
            });

            const animateGlow = () => {
                glowX += (mouseX - glowX) * 0.1;
                glowY += (mouseY - glowY) * 0.1;
                if(glow) glow.style.transform = `translate(${glowX - 192}px, ${glowY - 192}px)`;
                requestAnimationFrame(animateGlow);
            };
            if(glow) animateGlow();

            // --- 3D Hover Parallax (Tilt Effect) ---
            const initTiltEffect = () => {
                const tiltElements = document.querySelectorAll('.tilt-effect');
                tiltElements.forEach(card => {
                    if (card.dataset.tiltInitialized) return;
                    card.dataset.tiltInitialized = 'true';
                    
                    card.addEventListener('mousemove', (e) => {
                        const rect = card.getBoundingClientRect();
                        const x = e.clientX - rect.left;
                        const y = e.clientY - rect.top;
                        const centerX = rect.width / 2;
                        const centerY = rect.height / 2;
                        
                        const rotateX = ((y - centerY) / centerY) * -10;
                        const rotateY = ((x - centerX) / centerX) * 10;
                        
                        card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale3d(1.02, 1.02, 1.02)`;
                        card.style.transition = 'transform 0.1s ease-out';
                        if(card.classList.contains('menu-card')) {
                            card.style.zIndex = '10';
                        }
                    });
                    
                    card.addEventListener('mouseleave', () => {
                        card.style.transform = `perspective(1000px) rotateX(0deg) rotateY(0deg) scale3d(1, 1, 1)`;
                        card.style.transition = 'transform 0.5s ease-out';
                        if(card.classList.contains('menu-card')) {
                            card.style.zIndex = '1';
                        }
                    });
                });
            };
            initTiltEffect();
            // --- Image Lightbox Modal ---
            const polaroids = document.querySelectorAll('.polaroid');
            const imageModal = document.getElementById('image-modal');
            const modalImage = document.getElementById('modal-image');
            const modalCaption = document.getElementById('modal-caption');
            const modalClose = document.getElementById('modal-close');
            const modalBackdrop = document.getElementById('modal-backdrop');
            
            polaroids.forEach(polaroid => {
                polaroid.style.cursor = 'zoom-in';
                polaroid.addEventListener('click', () => {
                    const img = polaroid.querySelector('img');
                    const caption = polaroid.getAttribute('data-caption');
                    
                    if (img && imageModal) {
                        modalImage.src = img.src;
                        modalCaption.textContent = caption || '';
                        
                        imageModal.classList.remove('hidden');
                        imageModal.classList.add('flex');
                        
                        requestAnimationFrame(() => {
                            imageModal.classList.remove('opacity-0');
                            modalImage.classList.remove('scale-95');
                            modalImage.classList.add('scale-100');
                        });
                        
                        document.body.style.overflow = 'hidden';
                    }
                });
            });
            
            const closeModal = () => {
                if (imageModal && !imageModal.classList.contains('hidden')) {
                    imageModal.classList.add('opacity-0');
                    modalImage.classList.remove('scale-100');
                    modalImage.classList.add('scale-95');
                    
                    setTimeout(() => {
                        imageModal.classList.add('hidden');
                        imageModal.classList.remove('flex');
                        document.body.style.overflow = '';
                    }, 300);
                }
            };
            
            if (modalClose) modalClose.addEventListener('click', closeModal);
            if (modalBackdrop) {
                modalBackdrop.addEventListener('click', (e) => {
                    if (e.target !== modalImage) {
                        closeModal();
                    }
                });
            }
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') closeModal();
            });
        });
    </script>
    
    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            once: false,
            mirror: true,
            offset: 100
        });
    </script>
    @endpush
    
    <!-- Render pushed scripts (since we are not extending a layout in this file directly, we need to output it) -->
    @stack('scripts')
</body>
</html>
