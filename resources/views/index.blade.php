<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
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
            background-color: #FAF7F2;
            background-image: radial-gradient(rgba(62, 39, 35, 0.15) 1.5px, transparent 1.5px);
            background-size: 24px 24px;
        }
    </style>
</head>
<body class="bg-background text-primary font-sans antialiased dot-pattern">

    <!-- Spotlight Glow Follower -->
    <div id="spotlight-glow" class="fixed top-0 left-0 w-96 h-96 rounded-full bg-[#D4A373] blur-[100px] opacity-30 pointer-events-none z-0 will-change-transform"></div>

    <!-- Sticky Navbar -->
    <nav class="fixed w-full z-50 top-4 px-4 transition-all duration-300">
        <div class="glass max-w-5xl mx-auto px-6 py-4 rounded-full flex justify-between items-center shadow-[0_4px_30px_rgba(0,0,0,0.05)]">
            <a href="#" class="text-xl font-bold tracking-tighter flex items-center gap-2">
                <span class="material-symbols-outlined text-secondary" style="font-variation-settings: 'FILL' 1;">coffee</span>
                Titik Kopi.
            </a>
            <div class="hidden md:flex items-center gap-8 text-sm font-semibold text-primary/80">
                <a href="#beranda" class="hover:text-secondary transition-colors">Beranda</a>
                <a href="#menu" class="hover:text-secondary transition-colors">Menu</a>
                <a href="#galeri" class="hover:text-secondary transition-colors">Galeri</a>
                <a href="#tentang" class="hover:text-secondary transition-colors">Tentang Kami</a>
            </div>
            <a href="/login" class="bg-primary text-white px-6 py-2.5 rounded-full text-sm font-bold hover:bg-primary/90 hover:scale-105 active:scale-95 transition-all shadow-lg flex items-center gap-2">
                Pesan Sekarang
            </a>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="beranda" class="relative min-h-screen flex items-center justify-center pt-20 overflow-hidden">
        <!-- Hero Background removed as requested -->
        
        <!-- Hero Content -->
        <div class="relative z-10 w-full max-w-4xl mx-auto px-4 mt-12" data-aos="fade-up">
            <div class="tilt-effect bg-white p-8 md:p-16 rounded-[2.5rem] text-center shadow-2xl relative overflow-hidden group">
                <!-- Decorative Blur -->
                <div class="absolute -top-24 -right-24 w-48 h-48 bg-secondary/30 rounded-full blur-3xl group-hover:bg-secondary/40 transition-colors duration-700"></div>
                <div class="absolute -bottom-24 -left-24 w-48 h-48 bg-primary/20 rounded-full blur-3xl group-hover:bg-primary/30 transition-colors duration-700"></div>
                
                <h1 class="text-4xl md:text-6xl lg:text-7xl font-bold mb-6 tracking-tight leading-[1.1] relative z-10 text-primary">
                    Menyeduh Cerita <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-secondary">dalam Setiap Cangkir</span>
                </h1>
                <p class="text-base md:text-lg text-primary/70 mb-10 max-w-xl mx-auto leading-relaxed relative z-10 font-medium">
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
                        <span class="font-bold text-lg">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                        <button class="w-10 h-10 rounded-full bg-primary text-white flex items-center justify-center hover:bg-secondary transition-colors shadow-md group-hover:scale-110" aria-label="Add to cart">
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

        <div class="relative w-full max-w-4xl mx-auto h-[450px] md:h-[550px]">
            <!-- Pill 1: Seduhan Asli, Cerita Abadi -->
            <div class="absolute top-[0%] left-[0%] md:left-[10%] bg-white/70 backdrop-blur-xl border border-white shadow-[0_8px_30px_rgb(0,0,0,0.04)] rounded-full px-4 py-2 md:px-5 md:py-3 flex items-center gap-3 md:gap-4 hover:scale-105 transition-transform z-10" data-aos="fade-right" data-aos-delay="100">
                <div class="w-8 h-8 md:w-10 md:h-10 rounded-full bg-[#E07A5F] text-white flex items-center justify-center shrink-0 shadow-inner">
                    <span class="material-symbols-outlined text-[16px] md:text-[18px]">local_cafe</span>
                </div>
                <span class="font-medium text-xs md:text-base italic text-primary/80 font-serif">Seduhan Asli, Cerita Abadi</span>
            </div>

            <!-- Pill 2: Harmoni Rasa, Damai di Hati -->
            <div class="absolute top-[16%] right-[0%] md:right-[10%] bg-white/70 backdrop-blur-xl border border-white shadow-[0_8px_30px_rgb(0,0,0,0.04)] rounded-full px-4 py-2 md:px-5 md:py-3 flex items-center gap-3 md:gap-4 hover:scale-105 transition-transform z-10" data-aos="fade-left" data-aos-delay="200">
                <div class="w-8 h-8 md:w-10 md:h-10 rounded-full bg-[#5D8BF4] text-white flex items-center justify-center shrink-0 shadow-inner">
                    <span class="material-symbols-outlined text-[16px] md:text-[18px]">favorite</span>
                </div>
                <span class="font-medium text-xs md:text-base italic text-primary/80 font-serif">Harmoni Rasa, Damai di Hati</span>
            </div>

            <!-- Pill 3: Kopi Hitam, Inspirasi Jernih -->
            <div class="absolute top-[33%] left-[5%] md:left-[5%] bg-white/70 backdrop-blur-xl border border-white shadow-[0_8px_30px_rgb(0,0,0,0.04)] rounded-full px-4 py-2 md:px-5 md:py-3 flex items-center gap-3 md:gap-4 hover:scale-105 transition-transform z-10" data-aos="fade-right" data-aos-delay="300">
                <div class="w-8 h-8 md:w-10 md:h-10 rounded-full bg-[#2B2D42] text-white flex items-center justify-center shrink-0 shadow-inner">
                    <span class="material-symbols-outlined text-[16px] md:text-[18px]">lightbulb</span>
                </div>
                <span class="font-medium text-xs md:text-base italic text-primary/80 font-serif">Kopi Hitam, Inspirasi Jernih</span>
            </div>

            <!-- Pill 4: Sentuhan Susu, Manisnya Koneksi -->
            <div class="absolute top-[50%] right-[5%] md:right-[5%] bg-white/70 backdrop-blur-xl border border-white shadow-[0_8px_30px_rgb(0,0,0,0.04)] rounded-full px-4 py-2 md:px-5 md:py-3 flex items-center gap-3 md:gap-4 hover:scale-105 transition-transform z-10" data-aos="fade-left" data-aos-delay="400">
                <div class="w-8 h-8 md:w-10 md:h-10 rounded-full bg-[#F4D35E] text-white flex items-center justify-center shrink-0 shadow-inner">
                    <span class="material-symbols-outlined text-[16px] md:text-[18px]">link</span>
                </div>
                <span class="font-medium text-xs md:text-base italic text-primary/80 font-serif">Sentuhan Susu, Manisnya Koneksi</span>
            </div>

            <!-- Pill 5: Koneksi dalam Komunitas -->
            <div class="absolute top-[66%] left-[0%] md:left-[15%] bg-white/70 backdrop-blur-xl border border-white shadow-[0_8px_30px_rgb(0,0,0,0.04)] rounded-full px-4 py-2 md:px-5 md:py-3 flex items-center gap-3 md:gap-4 hover:scale-105 transition-transform z-10" data-aos="fade-right" data-aos-delay="500">
                <div class="w-8 h-8 md:w-10 md:h-10 rounded-full bg-[#D25492] text-white flex items-center justify-center shrink-0 shadow-inner">
                    <span class="material-symbols-outlined text-[16px] md:text-[18px]">groups</span>
                </div>
                <span class="font-medium text-xs md:text-base italic text-primary/80 font-serif">Koneksi dalam Komunitas</span>
            </div>

            <!-- Pill 6: Aroma Kopi, Solusi Hari -->
            <div class="absolute top-[83%] right-[0%] md:right-[20%] bg-white/70 backdrop-blur-xl border border-white shadow-[0_8px_30px_rgb(0,0,0,0.04)] rounded-full px-4 py-2 md:px-5 md:py-3 flex items-center gap-3 md:gap-4 hover:scale-105 transition-transform z-10" data-aos="fade-left" data-aos-delay="600">
                <div class="w-8 h-8 md:w-10 md:h-10 rounded-full bg-[#69D66D] text-white flex items-center justify-center shrink-0 shadow-inner">
                    <span class="material-symbols-outlined text-[16px] md:text-[18px]">check_circle</span>
                </div>
                <span class="font-medium text-xs md:text-base italic text-primary/80 font-serif">Aroma Kopi, Solusi Hari</span>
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
                    <div class="w-12 h-12 bg-primary text-white rounded-full flex items-center justify-center font-bold text-lg">SR</div>
                    <div>
                        <h4 class="font-bold">Siti Rahmawati</h4>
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
                    <div class="w-12 h-12 bg-secondary text-white rounded-full flex items-center justify-center font-bold text-lg">AP</div>
                    <div>
                        <h4 class="font-bold">Andi Pratama</h4>
                        <span class="text-sm text-primary/60">Mahasiswa</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-secondary text-white py-12 px-4 mt-12 relative z-10">
        <div class="max-w-6xl mx-auto flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="flex items-center gap-2 text-xl font-bold">
                <span class="material-symbols-outlined text-white" style="font-variation-settings: 'FILL' 1;">coffee</span>
                Titik Kopi.
            </div>
            <div class="flex gap-6 text-sm font-medium text-white/80">
                <a href="#" class="hover:text-white transition-colors">Beranda</a>
                <a href="#menu" class="hover:text-white transition-colors">Menu</a>
                <a href="#" class="hover:text-white transition-colors">Instagram</a>
                <a href="#" class="hover:text-white transition-colors">WhatsApp</a>
            </div>
            <div class="text-sm text-white/70 text-center md:text-right">
                &copy; {{ date('Y') }} Warkop Titik Kopi. Menyeduh dengan hati.
            </div>
        </div>
    </footer>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // --- Navbar Scroll Effect ---
            const navbar = document.getElementById('navbar');
            window.addEventListener('scroll', () => {
                if (window.scrollY > 50) {
                    navbar.classList.add('py-2');
                    navbar.classList.remove('py-4');
                } else {
                    navbar.classList.add('py-4');
                    navbar.classList.remove('py-2');
                }
            });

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
