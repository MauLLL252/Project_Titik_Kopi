<!DOCTYPE html>
<html class="light" lang="id">
<head>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Warkop Titik Kopi</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet"/>
    
    <!-- Material Symbols -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    
    <!-- Chart.js (Loaded globally for reports if needed, or can be moved to stack) -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Tailwind Theme Configuration -->
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "error-container": "#ffdad6",
                        "on-tertiary-fixed": "#1a1c1c",
                        "on-tertiary": "#ffffff",
                        "on-secondary-fixed": "#002107",
                        "surface-dim": "#e0d8d7",
                        "on-error": "#ffffff",
                        "on-surface-variant": "#504442",
                        "surface-variant": "#e8e1df",
                        "surface-container-lowest": "#ffffff",
                        "surface-tint": "#745853",
                        "on-background": "#1e1b1a",
                        "outline-variant": "#d3c3c0",
                        "on-secondary": "#ffffff",
                        "surface": "#fff8f6",
                        "surface-bright": "#fff8f6",
                        "background": "#fff8f6",
                        "on-primary-fixed": "#2b1613",
                        "secondary": "#286b33",
                        "tertiary-fixed": "#e3e2e2",
                        "primary-fixed-dim": "#e3beb8",
                        "secondary-fixed": "#abf4ac",
                        "tertiary-fixed-dim": "#c7c6c6",
                        "surface-container-highest": "#e8e1df",
                        "outline": "#827472",
                        "on-tertiary-container": "#949494",
                        "on-secondary-fixed-variant": "#07521d",
                        "primary-container": "#3e2723",
                        "on-primary-container": "#ae8d87",
                        "surface-container-low": "#faf2f0",
                        "on-error-container": "#93000a",
                        "on-surface": "#1e1b1a",
                        "surface-container": "#f4eceb",
                        "primary": "#271310",
                        "inverse-surface": "#33302f",
                        "secondary-container": "#abf4ac",
                        "on-secondary-container": "#2e7238",
                        "on-primary-fixed-variant": "#5b403c",
                        "tertiary": "#171919",
                        "error": "#ba1a1a",
                        "primary-fixed": "#ffdad4",
                        "on-primary": "#ffffff",
                        "inverse-primary": "#e3beb8",
                        "inverse-on-surface": "#f7efee",
                        "on-tertiary-fixed-variant": "#464747",
                        "surface-container-high": "#eee6e5",
                        "tertiary-container": "#2c2d2d",
                        "secondary-fixed-dim": "#90d792"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "xl": "2rem",
                        "sm": "0.5rem",
                        "xs": "0.25rem",
                        "md": "1rem",
                        "lg": "1.5rem",
                        "margin": "1.5rem",
                        "gutter": "1rem",
                        "2xl": "3rem"
                    },
                    "fontFamily": {
                        "h1": ["Plus Jakarta Sans"],
                        "h3": ["Plus Jakarta Sans"],
                        "body-md": ["Plus Jakarta Sans"],
                        "body-lg": ["Plus Jakarta Sans"],
                        "label-sm": ["Plus Jakarta Sans"],
                        "button": ["Plus Jakarta Sans"],
                        "caption": ["Plus Jakarta Sans"],
                        "h2": ["Plus Jakarta Sans"]
                    },
                    "fontSize": {
                        "h1": ["40px", { "lineHeight": "1.2", "letterSpacing": "-0.02em", "fontWeight": "700" }],
                        "h3": ["24px", { "lineHeight": "1.4", "fontWeight": "600" }],
                        "body-md": ["16px", { "lineHeight": "1.6", "fontWeight": "400" }],
                        "body-lg": ["18px", { "lineHeight": "1.6", "fontWeight": "400" }],
                        "label-sm": ["14px", { "lineHeight": "1.4", "letterSpacing": "0.02em", "fontWeight": "500" }],
                        "button": ["16px", { "lineHeight": "1", "fontWeight": "600" }],
                        "caption": ["12px", { "lineHeight": "1.4", "fontWeight": "400" }],
                        "h2": ["32px", { "lineHeight": "1.3", "letterSpacing": "-0.01em", "fontWeight": "600" }]
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 1, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
    </style>
    @stack('styles')
</head>
<body class="bg-background text-on-background font-body-md text-body-md antialiased overflow-hidden selection:bg-primary-container selection:text-on-primary-container">

<div class="flex h-screen w-full flex-col md:flex-row">
    <!-- Mobile Header -->
    <header class="md:hidden bg-surface/90 backdrop-blur-md w-full z-50 flex justify-between items-center px-gutter py-sm border-b border-outline-variant/30 sticky top-0 flex-shrink-0">
        <div class="font-h3 text-h3 font-bold text-primary">Warkop Titik Kopi</div>
        <button class="material-symbols-outlined text-on-surface-variant">menu</button>
    </header>

    <!-- SideNavBar (Desktop Only) -->
    <aside class="hidden md:flex flex-col h-full border-r border-outline-variant/20 bg-surface-container dark:bg-tertiary-container docked left-0 w-64 shadow-sm z-40 flex-shrink-0 relative">
        
        <!-- Brand (Sticky Top) -->
        <div class="font-h3 text-h3 font-bold text-primary dark:text-primary-fixed-dim px-md py-lg flex-shrink-0 sticky top-0 bg-surface-container z-10">
            Warkop Titik Kopi
        </div>
        
        <!-- User Profile (Dynamic) -->
        <div class="flex items-center gap-md px-md pb-md mb-md border-b border-outline-variant/20 mx-md flex-shrink-0">
            @auth
            <!-- 1. Perbesar lingkaran avatar (w-12 h-12) dan ukuran huruf inisialnya (text-h3) -->
            <div class="w-12 h-12 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center font-bold text-h3">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div class="flex flex-col overflow-hidden">
                <span class="font-body-md text-body-md text-on-surface font-bold truncate">{{ auth()->user()->name }}</span>
                <span class="font-label-sm text-label-sm text-on-surface-variant">{{ ucfirst(auth()->user()->role) }}</span>
            </div>
            @endauth
        </div>

        <!-- Navigation Links -->
        <nav class="flex-1 px-sm py-xs flex flex-col gap-sm overflow-y-auto font-body-md text-body-md">
            @php
                $navLinks = [
                    ['route' => 'cashier.dashboard', 'icon' => 'dashboard', 'label' => 'Dashboard'],
                    ['route' => 'cashier.pos', 'icon' => 'point_of_sale', 'label' => 'POS Terminal'],
                    ['route' => 'cashier.orders.index', 'icon' => 'receipt_long', 'label' => 'Pesanan'],
                    ['route' => 'cashier.tables', 'icon' => 'table_restaurant', 'label' => 'Meja'],
                    ['route' => 'cashier.menus.index', 'icon' => 'coffee_maker', 'label' => 'Menu'],
                ];
                
                if (auth()->check() && auth()->user()->role === 'admin') {
                    $navLinks[] = ['route' => 'cashier.reports.index', 'icon' => 'analytics', 'label' => 'Laporan'];
                    $navLinks[] = ['route' => 'cashier.settings', 'icon' => 'settings', 'label' => 'Pengaturan'];
                }
            @endphp

            @foreach ($navLinks as $link)
                @php
                    $isActive = request()->routeIs($link['route']);
                    $activeClass = $isActive 
                        ? 'bg-primary text-on-primary shadow-[0_4px_12px_rgba(62,39,35,0.06)]' 
                        : 'text-on-surface-variant hover:bg-surface-variant/50 hover:text-primary';
                @endphp
                <a href="{{ route($link['route']) }}" class="flex items-center gap-md px-md py-3 rounded-lg transition-all duration-200 hover:scale-[1.02] active:scale-95 cursor-pointer {{ $activeClass }}">
                    <span class="material-symbols-outlined text-[24px] transition-transform duration-200 group-hover:scale-110" {!! $isActive ? 'style="font-variation-settings: \'FILL\' 1;"' : 'style="font-variation-settings: \'FILL\' 0;"' !!}>{{ $link['icon'] }}</span>
                    <span class="font-semibold">{{ $link['label'] }}</span>
                </a>
            @endforeach
        </nav>

        <!-- Bottom Action: Logout Form -->
        <div class="p-md mt-auto border-t border-outline-variant/20 flex-shrink-0 sticky bottom-0 bg-surface-container z-10">
            <form action="{{ route('logout') }}" method="POST" class="w-full">
                @csrf
                <button type="submit" class="w-full flex justify-center items-center py-sm px-md gap-sm text-error bg-error-container/30 hover:bg-error-container/80 font-button text-button rounded-lg border border-error/20 transition-colors">
                    <span class="material-symbols-outlined text-[20px]">logout</span>
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area -->
    <main class="flex-1 h-full overflow-y-auto relative pb-24 md:pb-0">
        @yield('content')
    </main>

    <!-- Mobile Bottom Navigation -->
    <nav class="md:hidden fixed bottom-0 left-0 w-full bg-surface/95 backdrop-blur-md border-t border-outline-variant/20 flex justify-around items-center px-sm py-xs z-50 shadow-[0_-4px_16px_rgba(0,0,0,0.05)]">
        @foreach (array_slice($navLinks, 0, 4) as $link)
            @php $isActive = request()->routeIs($link['route']); @endphp
            <a href="{{ route($link['route']) }}" class="flex flex-col items-center gap-xs p-sm {{ $isActive ? 'text-primary' : 'text-on-surface-variant hover:text-primary' }} transition-colors">
                <span class="material-symbols-outlined text-[24px]" {!! $isActive ? 'class="bg-primary-container/20 rounded-full w-12 h-8 flex items-center justify-center"' : '' !!}>{{ $link['icon'] }}</span>
                <span class="font-caption text-[10px] {{ $isActive ? 'font-semibold mt-1' : '' }}">{{ $link['label'] }}</span>
            </a>
        @endforeach
    </nav>
</div>

@stack('scripts')
</body>
</html>
