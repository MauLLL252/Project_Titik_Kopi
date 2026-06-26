<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Berhasil - Warkop Titik Kopi</title>
    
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
                        success: '#4ADE80',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-background text-primary font-sans min-h-screen flex items-center justify-center p-4">

    <div class="bg-white max-w-md w-full rounded-[2.5rem] shadow-2xl p-8 md:p-12 text-center border border-stone-100">
        <div class="w-24 h-24 bg-green-100 text-green-500 rounded-full flex items-center justify-center mx-auto mb-8 shadow-inner">
            <span class="material-symbols-outlined text-5xl">check_circle</span>
        </div>
        
        <h1 class="text-3xl font-bold mb-2">Pesanan Diterima!</h1>
        <p class="text-primary/60 mb-8">
            Terima kasih! Pesanan Anda sedang disiapkan oleh barista kami. Silakan bersantai di meja Anda.
        </p>

        <div class="bg-stone-50 rounded-2xl p-4 mb-8 text-left border border-stone-200">
            <span class="text-xs font-bold text-primary/50 uppercase tracking-wider block mb-1">Nomor Pesanan</span>
            <span class="text-lg font-bold">{{ request()->query('order', 'WTK-UNKNOWN') }}</span>
        </div>

        <a href="/status?order={{ request()->query('order') }}" class="block w-full bg-[#3E2723] text-white py-4 rounded-xl font-bold hover:bg-primary/90 transition-all shadow-md mb-3">
            Lihat Status Pesanan
        </a>
        <a href="/" class="block w-full bg-stone-100 text-stone-600 py-4 rounded-xl font-bold hover:bg-stone-200 transition-all">
            Kembali ke Beranda
        </a>
    </div>

</body>
</html>
