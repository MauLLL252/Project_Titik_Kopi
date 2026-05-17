<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Meja - Warkop Titik Kopi</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    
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
                        background: '#FCFAF8',
                        primary: '#3E2723',
                        secondary: '#D4A373',
                        success: '#4ADE80',
                        occupied: '#E5E7EB',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-background text-primary font-sans antialiased min-h-screen pb-32 lg:pb-0">

    <!-- Navbar -->
    <nav class="sticky top-0 z-50 bg-[#FCFAF8]/80 backdrop-blur-md border-b border-stone-200 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16 md:h-20">
                <a href="/" class="text-xl md:text-2xl font-bold tracking-tighter flex items-center gap-2">
                    <span class="material-symbols-outlined text-secondary" style="font-variation-settings: 'FILL' 1;">coffee</span>
                    Warkop Titik Kopi
                </a>
                
                <div class="hidden lg:flex items-center gap-8 text-sm font-semibold text-primary/80">
                    <a href="/pilih-meja" class="relative text-primary font-bold after:content-[''] after:absolute after:left-0 after:-bottom-2 after:w-full after:h-[3px] after:bg-primary after:rounded-full">Meja</a>
                    <a href="#" class="hover:text-secondary transition-colors">Menu</a>
                    <a href="#" class="hover:text-secondary transition-colors">Keranjang</a>
                    <a href="#" class="hover:text-secondary transition-colors">Status</a>
                </div>

                <div class="flex items-center gap-4">
                    <a href="#" class="hidden md:flex bg-primary text-white px-6 py-2.5 rounded-full text-sm font-bold hover:bg-primary/90 transition-all shadow-md items-center gap-2">
                        Pesan Sekarang
                    </a>
                    <button class="lg:hidden w-10 h-10 flex items-center justify-center rounded-full bg-stone-100 text-primary">
                        <span class="material-symbols-outlined">menu</span>
                    </button>
                    <!-- User Icon -->
                    <div class="hidden lg:flex w-10 h-10 rounded-full bg-stone-100 items-center justify-center cursor-pointer border border-stone-200">
                        <span class="material-symbols-outlined text-primary">person</span>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12">
        <!-- Header & Legend -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10">
            <div>
                <h1 class="text-3xl md:text-4xl font-bold mb-2">Pilih Meja</h1>
                <p class="text-primary/60 text-lg">Silakan pilih meja yang tersedia untuk pesanan Anda.</p>
            </div>
            
            <div class="flex items-center gap-4 bg-white px-6 py-3 rounded-full border border-stone-200 shadow-sm text-sm font-medium">
                <div class="flex items-center gap-2">
                    <div class="w-3 h-3 rounded-full bg-success"></div>
                    <span class="text-primary/70">Tersedia</span>
                </div>
                <div class="flex items-center gap-2">
                    <div class="w-3 h-3 rounded-full bg-stone-300"></div>
                    <span class="text-primary/70">Terisi</span>
                </div>
                <div class="flex items-center gap-2">
                    <div class="w-3 h-3 rounded-full bg-[#3e2723]"></div>
                    <span class="text-primary/70">Dipilih</span>
                </div>
            </div>
        </div>

        <div class="flex flex-col lg:flex-row gap-8 items-start">
            
            <!-- Left: Grid Meja (70%) -->
            <div class="w-full lg:w-[70%] bg-white p-6 md:p-8 rounded-[2rem] border border-stone-200 shadow-sm">
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4 md:gap-6">
                    @foreach($tables as $table)
                        @if($table->status === 'occupied')
                            <!-- Meja Terisi -->
                            <div class="relative bg-stone-200/60 opacity-70 p-6 rounded-2xl border border-stone-300 flex flex-col items-center justify-center cursor-not-allowed min-h-[140px]">
                                <span class="material-symbols-outlined text-4xl text-stone-400 mb-2">table_restaurant</span>
                                <span class="font-bold text-stone-500 text-lg">{{ $table->table_number }}</span>
                                <span class="text-xs text-stone-400 mt-1">{{ $table->capacity }} Orang</span>
                            </div>
                        @else
                            <!-- Meja Tersedia -->
                            <div data-id="{{ $table->id }}" data-name="{{ $table->table_number }}" data-capacity="{{ $table->capacity }}" class="table-card relative bg-white hover:bg-stone-50 p-6 rounded-2xl border border-stone-200 shadow-sm flex flex-col items-center justify-center cursor-pointer transition-all min-h-[140px] group">
                                <div class="absolute top-3 right-3 w-2.5 h-2.5 rounded-full bg-success"></div>
                                
                                @if($table->is_window_seat)
                                    <div class="absolute top-0 right-0 bg-green-200/50 text-green-700 text-[10px] font-bold px-2 py-1 rounded-tr-2xl rounded-bl-lg flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[12px]">wb_sunny</span>
                                        Jendela
                                    </div>
                                @endif

                                <span class="material-symbols-outlined text-4xl text-primary mb-2 group-hover:-translate-y-1 transition-transform">table_restaurant</span>
                                <span class="font-bold text-primary text-lg">{{ $table->table_number }}</span>
                                <span class="text-xs text-primary/60 mt-1">{{ $table->capacity }} Orang</span>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>

            <!-- Right: Sidebar Ringkasan (30%) -->
            <div class="w-full lg:w-[30%] lg:sticky lg:top-28 z-40 fixed bottom-0 left-0 right-0 bg-white lg:bg-white/50 lg:backdrop-blur-none p-6 md:p-8 lg:rounded-[2rem] rounded-t-3xl border-t lg:border border-stone-200 shadow-[0_-10px_40px_rgba(0,0,0,0.05)] lg:shadow-sm transition-all">
                
                <!-- Puller for mobile (aesthetic) -->
                <div class="w-12 h-1.5 bg-stone-200 rounded-full mx-auto mb-6 lg:hidden"></div>

                <h2 class="text-2xl font-bold mb-6 hidden lg:block">Ringkasan</h2>
                
                <div class="space-y-4 mb-6">
                    <div class="flex justify-between items-center bg-stone-100 p-4 rounded-xl">
                        <span class="text-primary/70 font-medium">Meja Terpilih</span>
                        <span id="summary-table" class="font-bold text-primary">-</span>
                    </div>
                    <div class="flex justify-between items-center px-2">
                        <span class="text-primary/70 font-medium">Kapasitas</span>
                        <span id="summary-capacity" class="font-bold text-primary flex items-center gap-1">
                            <span class="material-symbols-outlined text-sm">group</span> -
                        </span>
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-bold text-primary/80 mb-2">Catatan Tambahan (Opsional)</label>
                    <textarea id="notes" class="w-full bg-white border border-stone-200 rounded-xl p-4 text-sm focus:ring-2 focus:ring-secondary focus:border-secondary outline-none transition-all resize-none h-24" placeholder="Misal: Tolong bersihkan dulu..."></textarea>
                </div>

                <form id="table-form" action="/pilih-meja" method="POST">
                    @csrf
                    <input type="hidden" name="table_id" id="selected_table_id">
                    <input type="hidden" name="notes" id="selected_notes">
                    <button type="button" id="btn-confirm" class="w-full bg-[#3e2723] text-white py-4 rounded-2xl font-bold text-lg hover:bg-primary/90 hover:shadow-xl transition-all flex justify-center items-center gap-2 opacity-50 cursor-not-allowed" disabled>
                        Konfirmasi Meja
                        <span class="material-symbols-outlined">arrow_forward</span>
                    </button>
                </form>

            </div>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const tableCards = document.querySelectorAll('.table-card');
            const summaryTable = document.getElementById('summary-table');
            const summaryCapacity = document.getElementById('summary-capacity');
            const inputTableId = document.getElementById('selected_table_id');
            const inputNotes = document.getElementById('selected_notes');
            const textareaNotes = document.getElementById('notes');
            const btnConfirm = document.getElementById('btn-confirm');
            
            let selectedId = null;

            tableCards.forEach(card => {
                card.addEventListener('click', () => {
                    const id = card.getAttribute('data-id');
                    const name = card.getAttribute('data-name');
                    const capacity = card.getAttribute('data-capacity');

                    // Deselect previous
                    if (selectedId) {
                        const prevCard = document.querySelector(`.table-card[data-id="${selectedId}"]`);
                        if (prevCard) {
                            // Revert to Available State
                            prevCard.className = 'table-card relative bg-white hover:bg-stone-50 p-6 rounded-2xl border border-stone-200 shadow-sm flex flex-col items-center justify-center cursor-pointer transition-all min-h-[140px] group';
                            prevCard.innerHTML = prevCard.innerHTML.replace('check_circle', 'table_restaurant');
                            
                            // Restore green dot
                            const dot = prevCard.querySelector('.w-2\\.5.h-2\\.5.rounded-full');
                            if(dot) dot.className = 'absolute top-3 right-3 w-2.5 h-2.5 rounded-full bg-success';
                            
                            // Restore text color
                            const texts = prevCard.querySelectorAll('span');
                            texts.forEach(t => {
                                if(t.classList.contains('text-white')) t.classList.replace('text-white', 'text-primary');
                                if(t.classList.contains('text-white/80')) t.classList.replace('text-white/80', 'text-primary/60');
                            });
                        }
                    }

                    // Select new
                    selectedId = id;
                    
                    // Apply Selected State
                    card.className = 'table-card relative bg-[#3e2723] p-6 rounded-2xl border border-[#3e2723] shadow-lg flex flex-col items-center justify-center cursor-pointer transition-all min-h-[140px] transform scale-[1.02]';
                    
                    // Change icon to check
                    card.innerHTML = card.innerHTML.replace('table_restaurant', 'check_circle');
                    
                    // Hide green dot, or change to white
                    const dot = card.querySelector('.w-2\\.5.h-2\\.5.rounded-full');
                    if(dot) dot.className = 'absolute top-3 right-3 w-2.5 h-2.5 rounded-full bg-white hidden';

                    // Change text to white
                    const texts = card.querySelectorAll('span');
                    texts.forEach(t => {
                        if(t.classList.contains('text-primary')) t.classList.replace('text-primary', 'text-white');
                        if(t.classList.contains('text-primary/60')) t.classList.replace('text-primary/60', 'text-white/80');
                    });

                    // Update Summary
                    summaryTable.textContent = name;
                    summaryCapacity.innerHTML = `<span class="material-symbols-outlined text-sm">group</span> ${capacity} Orang`;
                    
                    // Enable Button
                    inputTableId.value = id;
                    btnConfirm.disabled = false;
                    btnConfirm.classList.remove('opacity-50', 'cursor-not-allowed');
                    btnConfirm.classList.add('hover:-translate-y-1');
                });
            });

            // Handle Confirm
            btnConfirm.addEventListener('click', () => {
                if(!selectedId) return;
                
                inputNotes.value = textareaNotes.value;
                
                // Show loading state
                btnConfirm.innerHTML = `<span class="material-symbols-outlined animate-spin">progress_activity</span> Memproses...`;
                btnConfirm.disabled = true;
                
                // Submit form
                document.getElementById('table-form').submit();
            });
        });
    </script>
</body>
</html>
