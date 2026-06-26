<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Login - Warkop Titik Kopi</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "surface-container": "#f4eceb",
                        "surface-bright": "#fff8f6",
                        "on-secondary-container": "#2e7238",
                        "secondary": "#286b33",
                        "inverse-surface": "#33302f",
                        "surface-container-lowest": "#ffffff",
                        "error-container": "#ffdad6",
                        "secondary-fixed": "#abf4ac",
                        "on-primary": "#ffffff",
                        "surface-container-highest": "#e8e1df",
                        "tertiary": "#171919",
                        "on-tertiary-fixed-variant": "#464747",
                        "error": "#ba1a1a",
                        "surface-variant": "#e8e1df",
                        "secondary-fixed-dim": "#90d792",
                        "surface-dim": "#e0d8d7",
                        "secondary-container": "#abf4ac",
                        "on-secondary-fixed-variant": "#07521d",
                        "on-secondary-fixed": "#002107",
                        "outline-variant": "#d3c3c0",
                        "on-surface": "#1e1b1a",
                        "primary-fixed": "#ffdad4",
                        "on-secondary": "#ffffff",
                        "on-tertiary-container": "#949494",
                        "primary-fixed-dim": "#e3beb8",
                        "inverse-primary": "#e3beb8",
                        "background": "#fff8f6",
                        "tertiary-container": "#2c2d2d",
                        "primary": "#271310",
                        "on-error": "#ffffff",
                        "on-primary-fixed": "#2b1613",
                        "inverse-on-surface": "#f7efee",
                        "on-error-container": "#93000a",
                        "on-surface-variant": "#504442",
                        "on-primary-container": "#ae8d87",
                        "primary-container": "#3e2723",
                        "on-tertiary": "#ffffff",
                        "tertiary-fixed-dim": "#c7c6c6",
                        "on-tertiary-fixed": "#1a1c1c",
                        "on-background": "#1e1b1a",
                        "surface-container-high": "#eee6e5",
                        "surface-container-low": "#faf2f0",
                        "tertiary-fixed": "#e3e2e2",
                        "outline": "#827472",
                        "on-primary-fixed-variant": "#5b403c",
                        "surface-tint": "#745853",
                        "surface": "#fff8f6"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "xl": "2rem",
                        "xs": "0.25rem",
                        "2xl": "3rem",
                        "margin": "1.5rem",
                        "md": "1rem",
                        "gutter": "1rem",
                        "sm": "0.5rem",
                        "lg": "1.5rem"
                    },
                    "fontFamily": {
                        "h2": ["Plus Jakarta Sans"],
                        "button": ["Plus Jakarta Sans"],
                        "h1": ["Plus Jakarta Sans"],
                        "label-sm": ["Plus Jakarta Sans"],
                        "h3": ["Plus Jakarta Sans"],
                        "caption": ["Plus Jakarta Sans"],
                        "body-md": ["Plus Jakarta Sans"],
                        "body-lg": ["Plus Jakarta Sans"]
                    },
                    "fontSize": {
                        "h2": ["32px", {"lineHeight": "1.3", "letterSpacing": "-0.01em", "fontWeight": "600"}],
                        "button": ["16px", {"lineHeight": "1", "fontWeight": "600"}],
                        "h1": ["40px", {"lineHeight": "1.2", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                        "label-sm": ["14px", {"lineHeight": "1.4", "letterSpacing": "0.02em", "fontWeight": "500"}],
                        "h3": ["24px", {"lineHeight": "1.4", "fontWeight": "600"}],
                        "caption": ["12px", {"lineHeight": "1.4", "fontWeight": "400"}],
                        "body-md": ["16px", {"lineHeight": "1.6", "fontWeight": "400"}],
                        "body-lg": ["18px", {"lineHeight": "1.6", "fontWeight": "400"}]
                    }
                }
            }
        }
    </script>
    <style>
        .shadow-ambient-level-1 {
            box-shadow: 0 1px 2px 0 rgba(62, 39, 35, 0.05);
        }
        .shadow-ambient-level-2 {
            box-shadow: 0 4px 12px 0 rgba(62, 39, 35, 0.06);
        }
        .shadow-ambient-level-3 {
            box-shadow: 0 8px 24px 0 rgba(62, 39, 35, 0.08);
        }
    </style>
</head>
<body class="font-body-md text-on-surface min-h-screen flex flex-col relative">
    <!-- Background Image with Gradient Overlay -->
    <div class="absolute inset-0 z-0 bg-cover bg-center bg-no-repeat" style="background-image: url('{{ asset('images/login_bg.png') }}');">
        <!-- Subtle shadow gradient overlay from top to bottom -->
        <div class="absolute inset-0 bg-gradient-to-b from-black/10 via-black/30 to-black/80"></div>
    </div>

    <main class="flex-grow flex w-full min-h-screen relative z-10">
        <!-- Left Side: Typography -->
        <div class="hidden md:flex flex-1 flex-col justify-center px-12 lg:px-24">
            <h1 class="font-h1 text-5xl lg:text-7xl font-bold text-white mb-4 drop-shadow-lg tracking-tight">Warkop Titik Kopi</h1>
            <p class="font-body-lg text-2xl lg:text-3xl text-white/90 font-medium drop-shadow-md">Sistem Manajemen Kasir Modern</p>
        </div>

        <!-- Right Side: Login Form -->
        <div class="w-full md:w-[480px] lg:w-[560px] flex flex-col items-center justify-center px-8 py-12 bg-white shadow-2xl relative">
            <div class="w-full max-w-md">
                <!-- Logo area -->
                <div class="mb-lg flex flex-col items-center">
                    <div class="w-20 h-20 bg-[#3E2723] rounded-full flex items-center justify-center mb-sm shadow-lg">
                        <span class="material-symbols-outlined text-white text-4xl" style="font-variation-settings: 'FILL' 1;">coffee_maker</span>
                    </div>
                </div>
                
                <!-- Header -->
                <div class="text-center w-full mb-xl">
                    <h2 class="font-h2 text-3xl font-bold text-[#3E2723] mb-2">Selamat Datang</h2>
                    <p class="font-body-md text-stone-500">Masuk ke Sistem Kasir</p>
                </div>
                
                <!-- Login Form -->
                <form action="{{ route('login.submit') }}" method="POST" class="w-full space-y-md">
                    @csrf
                    
                    @if($errors->any())
                        <div class="bg-red-50 text-red-600 px-md py-sm rounded-lg mb-4 text-sm font-medium text-center border border-red-100">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <!-- Email Input -->
                    <div class="flex flex-col gap-xs">
                        <label class="font-label-sm text-sm font-bold text-stone-700 uppercase tracking-wide" for="email">Email</label>
                        <div class="relative flex items-center">
                            <span class="material-symbols-outlined absolute left-4 text-stone-400">mail</span>
                            <input class="w-full pl-12 pr-4 py-3.5 rounded-xl border {{ $errors->has('email') ? 'border-red-400' : 'border-stone-200' }} bg-stone-50 text-stone-800 focus:outline-none focus:border-[#3E2723] focus:ring-1 focus:ring-[#3E2723] transition-colors font-medium" id="email" name="email" value="{{ old('email') }}" placeholder="admin@titikkopi.com" type="email" required autofocus/>
                        </div>
                    </div>
                    
                    <!-- Password Input -->
                    <div class="flex flex-col gap-xs mt-4">
                        <label class="font-label-sm text-sm font-bold text-stone-700 uppercase tracking-wide" for="password">Kata Sandi</label>
                        <div class="relative flex items-center">
                            <span class="material-symbols-outlined absolute left-4 text-stone-400">lock</span>
                            <input class="w-full pl-12 pr-12 py-3.5 rounded-xl border {{ $errors->has('email') ? 'border-red-400' : 'border-stone-200' }} bg-stone-50 text-stone-800 focus:outline-none focus:border-[#3E2723] focus:ring-1 focus:ring-[#3E2723] transition-colors font-medium" id="password" name="password" placeholder="••••••••" type="password" required/>
                            <button aria-label="Toggle password visibility" class="absolute right-4 text-stone-400 hover:text-[#3E2723] transition-colors focus:outline-none" type="button" onclick="document.getElementById('password').type = document.getElementById('password').type === 'password' ? 'text' : 'password'">
                                <span class="material-symbols-outlined">visibility</span>
                            </button>
                        </div>
                    </div>
                    
                    <!-- Remember Me & Forgot Password -->
                    <div class="flex items-center justify-between mt-6 mb-8">
                        <label class="flex items-center gap-2 cursor-pointer group">
                            <input name="remember" class="w-4.5 h-4.5 rounded text-[#3E2723] focus:ring-[#3E2723] border-stone-300 cursor-pointer" type="checkbox"/>
                            <span class="text-sm font-medium text-stone-500 group-hover:text-stone-800 transition-colors">Ingat Saya</span>
                        </label>
                        <a class="text-sm font-bold text-[#3E2723] hover:text-stone-900 transition-colors underline-offset-4 hover:underline" href="#">Lupa Sandi?</a>
                    </div>
                    
                    <!-- Primary Action Button -->
                    <button class="w-full bg-[#3E2723] hover:bg-[#2b1b18] text-white font-bold text-lg py-4 rounded-xl shadow-lg shadow-[#3E2723]/20 active:scale-[0.98] transition-all duration-200 flex items-center justify-center gap-2 mt-4" type="submit">
                        Masuk ke Dashboard
                    </button>
                </form>
                
                <div class="mt-12 w-full text-center">
                    <p class="text-xs text-stone-400">
                        © 2026 Modern Warkop Systems. All rights reserved.
                    </p>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
