<!DOCTYPE html>
<html lang="id">
<head>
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
<body class="font-body-md text-on-surface min-h-screen flex flex-col items-center justify-center bg-[#F9F6F0] bg-[radial-gradient(#d4d4d4_1px,transparent_1px)] [background-size:20px_20px]">
    <main class="flex-grow flex items-center justify-center w-full px-margin py-2xl">
        <div class="bg-white w-full max-w-md rounded-xl p-xl shadow-lg flex flex-col items-center border border-outline-variant/30">
            <!-- Logo area -->
            <div class="mb-lg flex flex-col items-center">
                <div class="w-16 h-16 bg-primary-container rounded-full flex items-center justify-center mb-sm shadow-ambient-level-1">
                    <span class="material-symbols-outlined text-white text-3xl" style="font-variation-settings: 'FILL' 1;">coffee_maker</span>
                </div>
            </div>
            
            <!-- Header -->
            <div class="text-center w-full mb-xl">
                <h1 class="font-h1 text-[32px] font-bold text-primary mb-2">Warkop Titik Kopi</h1>
                <p class="font-body-md text-body-md text-on-surface-variant">Masuk ke Sistem Kasir</p>
            </div>
            
            <!-- Login Form -->
            <form action="{{ route('login.submit') }}" method="POST" class="w-full space-y-md">
                @csrf
                
                @if($errors->any())
                    <div class="bg-error-container text-on-error-container px-md py-sm rounded-lg mb-4 text-sm font-medium text-center">
                        {{ $errors->first() }}
                    </div>
                @endif

                <!-- Email Input -->
                <div class="flex flex-col gap-xs">
                    <label class="font-label-sm text-label-sm text-on-surface" for="email">Email</label>
                    <div class="relative flex items-center">
                        <span class="material-symbols-outlined absolute left-sm text-on-surface-variant">mail</span>
                        <input class="w-full pl-xl pr-sm py-sm rounded-lg border {{ $errors->has('email') ? 'border-error' : 'border-outline-variant' }} bg-surface-container-lowest text-on-surface focus:outline-none focus:border-[#3E2723] focus:ring-1 focus:ring-[#3E2723] transition-colors shadow-ambient-level-1" id="email" name="email" value="{{ old('email') }}" placeholder="admin@titikkopi.com" type="email" required autofocus/>
                    </div>
                </div>
                
                <!-- Password Input -->
                <div class="flex flex-col gap-xs">
                    <label class="font-label-sm text-label-sm text-on-surface" for="password">Kata Sandi</label>
                    <div class="relative flex items-center">
                        <span class="material-symbols-outlined absolute left-sm text-on-surface-variant">lock</span>
                        <input class="w-full pl-xl pr-sm py-sm rounded-lg border {{ $errors->has('email') ? 'border-error' : 'border-outline-variant' }} bg-surface-container-lowest text-on-surface focus:outline-none focus:border-[#3E2723] focus:ring-1 focus:ring-[#3E2723] transition-colors shadow-ambient-level-1" id="password" name="password" placeholder="••••••••" type="password" required/>
                        <button aria-label="Toggle password visibility" class="absolute right-sm text-on-surface-variant hover:text-primary transition-colors focus:outline-none" type="button" onclick="document.getElementById('password').type = document.getElementById('password').type === 'password' ? 'text' : 'password'">
                            <span class="material-symbols-outlined">visibility</span>
                        </button>
                    </div>
                </div>
                
                <!-- Remember Me & Forgot Password -->
                <div class="flex items-center justify-between mt-sm mb-lg">
                    <label class="flex items-center gap-xs cursor-pointer group">
                        <input name="remember" class="w-4 h-4 rounded text-primary-container focus:ring-primary-container border-outline-variant cursor-pointer" type="checkbox"/>
                        <span class="font-body-md text-body-md text-on-surface-variant group-hover:text-on-surface transition-colors">Remember Me</span>
                    </label>
                    <a class="font-label-sm text-label-sm text-primary hover:text-primary-container transition-colors underline-offset-4 hover:underline" href="#">Lupa Sandi?</a>
                </div>
                
                <!-- Primary Action Button -->
                <button class="w-full bg-[#3E2723] hover:bg-[#2b1b18] text-white font-button text-button py-md rounded-lg shadow-ambient-level-1 active:scale-[0.98] transition-all duration-200 flex items-center justify-center gap-sm" type="submit">
                    Masuk
                </button>
            </form>
            
            <div class="mt-lg pt-lg border-t border-outline-variant w-full text-center">
                <p class="font-caption text-caption text-on-surface-variant flex items-center justify-center gap-xs">
                    <span class="material-symbols-outlined text-[16px]">support_agent</span>
                    Butuh bantuan? <a class="text-primary hover:underline font-semibold" href="#">Hubungi Support IT</a>
                </p>
            </div>
        </div>
    </main>

    <!-- Footer Component from JSON -->
    <footer class="w-full py-lg px-margin flex flex-col md:flex-row justify-between items-center gap-md border-t border-outline-variant bg-surface-container-lowest">
        <div class="font-caption text-caption text-on-surface-variant">
            © 2024 Modern Warkop Systems. All rights reserved.
        </div>
        <div class="flex gap-md font-caption text-caption">
            <a class="text-on-surface-variant hover:text-primary transition-colors" href="#">Privacy Policy</a>
            <a class="text-on-surface-variant hover:text-primary transition-colors" href="#">Terms of Service</a>
            <a class="text-on-surface-variant hover:text-primary transition-colors" href="#">Support</a>
        </div>
    </footer>
</body>
</html>
