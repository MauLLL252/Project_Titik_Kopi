@extends('layouts.cashier')

@push('styles')
    <style>
        .material-symbols-outlined {
            font-family: 'Material Symbols Outlined';
            font-weight: normal;
            font-style: normal;
            font-size: 24px;
            line-height: 1;
            letter-spacing: normal;
            text-transform: none;
            display: inline-block;
            white-space: nowrap;
            word-wrap: normal;
            direction: ltr;
            -webkit-font-feature-settings: 'liga';
            -webkit-font-smoothing: antialiased;
        }
    </style>
    @endpush

    @section('content')    
<!-- Main Content Area -->
<main class="flex-1 flex flex-col h-screen overflow-hidden relative">
    <header class="md:hidden flex items-center justify-between p-gutter border-b border-outline-variant/20 bg-surface">
        <div class="font-h3 text-h3 font-bold text-primary">Pengaturan</div>
        <button class="text-on-surface-variant p-sm">
            <span class="material-symbols-outlined">menu</span>
        </button>
    </header>

    <div class="flex-1 overflow-y-auto p-gutter md:p-xl bg-background">
        <div class="max-w-5xl mx-auto space-y-xl pb-2xl">
            <!-- Page Title -->
            <div>
                <h1 class="font-h2 text-h2 text-on-surface mb-xs">Pengaturan Sistem</h1>
                <p class="font-body-md text-body-md text-on-surface-variant">Kelola profil toko, perangkat, dan konfigurasi kasir Warkop Titik Kopi.</p>
            </div>

            @if(session('success'))
            <div class="bg-secondary-container text-on-secondary-container px-md py-sm rounded-lg flex items-center gap-sm">
                <span class="material-symbols-outlined">check_circle</span>
                {{ session('success') }}
            </div>
            @endif

            <form action="{{ route('cashier.settings.update') }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-lg items-start">
                    <!-- Left Column -->
                    <div class="lg:col-span-8 space-y-lg">
                        <!-- Profil Toko -->
                        <section class="bg-surface border border-outline-variant/30 rounded-xl p-md md:p-lg shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
                            <h2 class="font-h3 text-h3 text-on-surface mb-lg flex items-center gap-sm border-b border-outline-variant/20 pb-sm">
                                <span class="material-symbols-outlined text-primary">storefront</span>
                                Profil Toko
                            </h2>
                            <div class="space-y-md">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
                                    <div class="space-y-xs">
                                        <label class="block font-label-sm text-label-sm text-on-surface">Nama Toko</label>
                                        <input name="store_name" class="w-full bg-surface-container-lowest border border-primary/20 rounded-lg px-md py-sm font-body-md text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-colors" type="text" value="{{ old('store_name', $settings['store_name'] ?? 'Warkop Titik Kopi') }}" required/>
                                    </div>
                                    <div class="space-y-xs">
                                        <label class="block font-label-sm text-label-sm text-on-surface">Nomor Telepon</label>
                                        <input name="store_phone" class="w-full bg-surface-container-lowest border border-primary/20 rounded-lg px-md py-sm font-body-md text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-colors" type="tel" value="{{ old('store_phone', $settings['store_phone'] ?? '0812-3456-7890') }}" required/>
                                    </div>
                                </div>
                                <div class="space-y-xs">
                                    <label class="block font-label-sm text-label-sm text-on-surface">Alamat Lengkap</label>
                                    <textarea name="store_address" class="w-full bg-surface-container-lowest border border-primary/20 rounded-lg px-md py-sm font-body-md text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-colors resize-none" rows="3" required>{{ old('store_address', $settings['store_address'] ?? 'Jl. Senopati Dalam No. 8A, Jakarta Selatan') }}</textarea>
                                </div>
                            </div>
                        </section>

                        <!-- Perangkat Cetak -->
                        <section class="bg-surface border border-outline-variant/30 rounded-xl p-md md:p-lg shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
                            <div class="flex justify-between items-center mb-lg border-b border-outline-variant/20 pb-sm">
                                <h2 class="font-h3 text-h3 text-on-surface flex items-center gap-sm">
                                    <span class="material-symbols-outlined text-primary">print</span>
                                    Perangkat Cetak
                                </h2>
                                <button type="button" class="text-primary hover:text-primary-fixed-dim transition-colors flex items-center gap-xs font-label-sm text-label-sm">
                                    <span class="material-symbols-outlined text-[18px]">add_circle</span> Tambah
                                </button>
                            </div>
                            <div class="space-y-md">
                                @forelse($printers as $printer)
                                    @if($printer->is_active)
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between p-md bg-surface-container-low rounded-lg border border-primary/20 gap-md">
                                        <div class="flex items-start gap-md">
                                            <div class="p-sm bg-surface rounded-md border border-outline-variant/30 shadow-sm">
                                                <span class="material-symbols-outlined text-primary">receipt</span>
                                            </div>
                                            <div>
                                                <div class="font-label-sm text-label-sm text-on-surface flex items-center gap-sm">
                                                    {{ $printer->name }}
                                                    <span class="bg-secondary-container text-on-secondary-container px-xs py-[2px] rounded-full font-caption text-caption text-[10px]">Aktif</span>
                                                </div>
                                                <div class="font-caption text-caption text-on-surface-variant">Koneksi: {{ $printer->connection_type }}</div>
                                            </div>
                                        </div>
                                        <button type="button" class="w-full sm:w-auto px-md py-sm border border-outline-variant text-on-surface rounded-lg font-button text-button hover:bg-surface-variant transition-colors whitespace-nowrap">
                                            Test Print
                                        </button>
                                    </div>
                                    @else
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between p-md bg-surface-container-lowest rounded-lg border border-outline-variant/20 gap-md opacity-70">
                                        <div class="flex items-start gap-md">
                                            <div class="p-sm bg-surface-container rounded-md">
                                                <span class="material-symbols-outlined text-on-surface-variant">print_disabled</span>
                                            </div>
                                            <div>
                                                <div class="font-label-sm text-label-sm text-on-surface-variant">{{ $printer->name }}</div>
                                                <div class="font-caption text-caption text-on-surface-variant">Koneksi: {{ $printer->connection_type }} (Offline)</div>
                                            </div>
                                        </div>
                                        <button type="button" class="w-full sm:w-auto px-md py-sm border border-outline-variant text-on-surface-variant rounded-lg font-button text-button hover:bg-surface-variant transition-colors whitespace-nowrap">
                                            Hubungkan
                                        </button>
                                    </div>
                                    @endif
                                @empty
                                    <div class="text-on-surface-variant text-sm">Belum ada perangkat cetak terhubung.</div>
                                @endforelse
                            </div>
                        </section>
                    </div>

                    <!-- Right Column -->
                    <div class="lg:col-span-4 space-y-lg">
                        <!-- Jam Operasional -->
                        <section class="bg-surface border border-outline-variant/30 rounded-xl p-md md:p-lg shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
                            <h2 class="font-h3 text-h3 text-on-surface mb-md flex items-center gap-sm border-b border-outline-variant/20 pb-sm">
                                <span class="material-symbols-outlined text-primary">schedule</span>
                                Jam Operasional
                            </h2>
                            <ul class="space-y-sm">
                                <li class="flex justify-between items-center py-sm border-b border-surface-container-highest last:border-0">
                                    <span class="font-body-md text-body-md text-on-surface">Senin - Jumat</span>
                                    <span class="font-label-sm text-label-sm text-on-surface-variant bg-surface-container-low px-sm py-xs rounded-md">08:00 - 22:00</span>
                                </li>
                                <li class="flex justify-between items-center py-sm border-b border-surface-container-highest last:border-0">
                                    <span class="font-body-md text-body-md text-on-surface">Sabtu</span>
                                    <span class="font-label-sm text-label-sm text-on-surface-variant bg-surface-container-low px-sm py-xs rounded-md">07:00 - 23:00</span>
                                </li>
                                <li class="flex justify-between items-center py-sm border-b border-surface-container-highest last:border-0">
                                    <span class="font-body-md text-body-md text-on-surface">Minggu</span>
                                    <span class="font-label-sm text-label-sm text-on-surface-variant bg-surface-container-low px-sm py-xs rounded-md">07:00 - 21:00</span>
                                </li>
                            </ul>
                            <button type="button" class="w-full mt-md py-sm text-primary font-button text-button text-center hover:bg-primary/5 rounded-lg transition-colors border border-transparent hover:border-primary/20">
                                Ubah Jadwal
                            </button>
                        </section>

                        <!-- Manajemen Pengguna -->
                        <section class="bg-surface border border-outline-variant/30 rounded-xl p-md md:p-lg shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
                            <h2 class="font-h3 text-h3 text-on-surface mb-md flex items-center gap-sm border-b border-outline-variant/20 pb-sm">
                                <span class="material-symbols-outlined text-primary">group</span>
                                Pengguna
                            </h2>
                            <div class="space-y-md">
                                @foreach($users as $user)
                                <div class="flex items-center gap-md">
                                    <div class="w-10 h-10 rounded-full {{ $user->role === 'admin' ? 'bg-primary-container text-on-primary-container' : 'bg-surface-container-high text-on-surface' }} flex items-center justify-center font-bold text-label-sm">
                                        {{ strtoupper(substr($user->name, 0, 2)) }}
                                    </div>
                                    <div class="flex-1">
                                        <div class="font-label-sm text-label-sm text-on-surface">{{ $user->name }}</div>
                                        <div class="font-caption text-caption text-on-surface-variant">{{ $user->role === 'admin' ? 'Manager' : 'Staff' }}</div>
                                    </div>
                                    <button type="button" class="text-on-surface-variant hover:text-primary transition-colors">
                                        <span class="material-symbols-outlined text-[20px]">edit</span>
                                    </button>
                                </div>
                                @endforeach
                            </div>
                            <button type="button" class="w-full mt-md py-sm border-2 border-dashed border-outline-variant text-on-surface-variant rounded-lg font-button text-button flex justify-center items-center gap-xs hover:bg-surface-container hover:text-primary hover:border-primary/50 transition-all">
                                <span class="material-symbols-outlined text-[18px]">add</span> Tambah Akses
                            </button>
                        </section>
                    </div>
                </div>

                <!-- Sticky Bottom Action Area -->
                <div class="mt-xl pt-lg border-t border-outline-variant/20 flex flex-col sm:flex-row justify-end gap-md">
                    <button type="button" class="px-xl py-md rounded-lg font-button text-button text-on-surface border border-outline-variant hover:bg-surface-variant transition-colors order-2 sm:order-1">
                        Batal
                    </button>
                    <button type="submit" class="px-xl py-md rounded-lg font-button text-button bg-primary text-on-primary shadow-[0_4px_12px_rgba(39,19,16,0.12)] hover:opacity-90 transition-opacity order-1 sm:order-2 flex items-center justify-center gap-sm">
                        <span class="material-symbols-outlined text-[20px]">save</span>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</main>
@endsection