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
        .modal-backdrop { background: rgba(0,0,0,0.45); backdrop-filter: blur(4px); }
        .modal-content { animation: modalIn 0.2s ease-out; }
        @keyframes modalIn { from { opacity:0; transform:scale(0.95) translateY(10px); } to { opacity:1; transform:scale(1) translateY(0); } }
    </style>
@endpush

@section('content')    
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
            @if(session('error'))
            <div class="bg-error-container text-on-error-container px-md py-sm rounded-lg flex items-center gap-sm">
                <span class="material-symbols-outlined">error</span>
                {{ session('error') }}
            </div>
            @endif
            @if($errors->any())
            <div class="bg-error-container text-on-error-container px-md py-sm rounded-lg">
                <ul class="list-disc pl-md text-sm">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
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
                                <button type="button" onclick="document.getElementById('modal-printer').classList.remove('hidden')" class="text-primary hover:text-primary-fixed-dim transition-colors flex items-center gap-xs font-label-sm text-label-sm">
                                    <span class="material-symbols-outlined text-[18px]">add_circle</span> Tambah
                                </button>
                            </div>
                            <div class="space-y-md">
                                @forelse($printers as $printer)
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between p-md {{ $printer->is_active ? 'bg-surface-container-low border-primary/20' : 'bg-surface-container-lowest border-outline-variant/20 opacity-70' }} rounded-lg border gap-md">
                                    <div class="flex items-start gap-md">
                                        <div class="p-sm bg-surface rounded-md border border-outline-variant/30 shadow-sm">
                                            <span class="material-symbols-outlined {{ $printer->is_active ? 'text-primary' : 'text-on-surface-variant' }}">{{ $printer->is_active ? 'receipt' : 'print_disabled' }}</span>
                                        </div>
                                        <div>
                                            <div class="font-label-sm text-label-sm text-on-surface flex items-center gap-sm">
                                                {{ $printer->name }}
                                                @if($printer->is_active)
                                                <span class="bg-secondary-container text-on-secondary-container px-xs py-[2px] rounded-full font-caption text-caption text-[10px]">Aktif</span>
                                                @endif
                                            </div>
                                            <div class="font-caption text-caption text-on-surface-variant">Koneksi: {{ $printer->connection_type }}{{ !$printer->is_active ? ' (Offline)' : '' }}</div>
                                        </div>
                                    </div>
                                    <div class="flex gap-sm">
                                        <button type="button" onclick="testPrint('{{ addslashes($printer->name) }}', '{{ $printer->connection_type }}')" class="px-md py-sm border border-outline-variant text-on-surface rounded-lg font-button text-button hover:bg-surface-variant transition-colors whitespace-nowrap text-center flex items-center gap-xs">
                                            <span class="material-symbols-outlined text-[16px]">print</span> Test Print
                                        </button>
                                        <form action="{{ route('cashier.settings.printers.delete', $printer->id) }}" method="POST" onsubmit="return confirm('Hapus perangkat ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="px-sm py-sm border border-error/30 text-error rounded-lg hover:bg-error/5 transition-colors">
                                                <span class="material-symbols-outlined text-[18px]">delete</span>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                                @empty
                                    <div class="text-on-surface-variant text-sm text-center py-lg">Belum ada perangkat cetak terhubung.</div>
                                @endforelse
                            </div>

                            <!-- Auto Print Toggle -->
                            <div class="mt-lg pt-md border-t border-outline-variant/20">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <div class="font-label-sm text-label-sm text-on-surface flex items-center gap-xs">
                                            <span class="material-symbols-outlined text-[18px] text-primary">receipt_long</span>
                                            Auto-Print Takeaway
                                        </div>
                                        <p class="font-caption text-caption text-on-surface-variant mt-xs">Cetak struk otomatis saat pesanan takeaway berhasil diproses</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" class="sr-only peer" id="toggle-autoprint" {{ ($settings['auto_print_takeaway'] ?? '0') === '1' ? 'checked' : '' }} onchange="toggleAutoPrint(this.checked)">
                                        <div class="w-11 h-6 bg-outline-variant/40 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
                                    </label>
                                </div>
                            </div>
                        </section>
                    </div>

                    <!-- Right Column -->
                    <div class="lg:col-span-4 space-y-lg">
                        <!-- Jam Operasional -->
                        @php
                            $scheduleRaw = $settings['operating_hours'] ?? null;
                            $schedule = $scheduleRaw ? json_decode($scheduleRaw, true) : [
                                ['label' => 'Senin - Jumat', 'open' => '08:00', 'close' => '22:00'],
                                ['label' => 'Sabtu', 'open' => '07:00', 'close' => '23:00'],
                                ['label' => 'Minggu', 'open' => '07:00', 'close' => '21:00'],
                            ];
                        @endphp
                        <section class="bg-surface border border-outline-variant/30 rounded-xl p-md md:p-lg shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
                            <h2 class="font-h3 text-h3 text-on-surface mb-md flex items-center gap-sm border-b border-outline-variant/20 pb-sm">
                                <span class="material-symbols-outlined text-primary">schedule</span>
                                Jam Operasional
                            </h2>
                            <ul class="space-y-sm" id="schedule-display">
                                @foreach($schedule as $s)
                                <li class="flex justify-between items-center py-sm border-b border-surface-container-highest last:border-0">
                                    <span class="font-body-md text-body-md text-on-surface">{{ $s['label'] }}</span>
                                    <span class="font-label-sm text-label-sm text-on-surface-variant bg-surface-container-low px-sm py-xs rounded-md">{{ $s['open'] }} - {{ $s['close'] }}</span>
                                </li>
                                @endforeach
                            </ul>
                            <button type="button" onclick="document.getElementById('modal-schedule').classList.remove('hidden')" class="w-full mt-md py-sm text-primary font-button text-button text-center hover:bg-primary/5 rounded-lg transition-colors border border-transparent hover:border-primary/20">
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
                                        <div class="font-caption text-caption text-on-surface-variant">{{ $user->role === 'admin' ? 'Manager' : 'Staff' }} &bull; {{ $user->email }}</div>
                                    </div>
                                    <button type="button" onclick="openEditUser({{ $user->id }}, '{{ addslashes($user->name) }}', '{{ $user->email }}', '{{ $user->role }}')" class="text-on-surface-variant hover:text-primary transition-colors">
                                        <span class="material-symbols-outlined text-[20px]">edit</span>
                                    </button>
                                </div>
                                @endforeach
                            </div>
                            <button type="button" onclick="document.getElementById('modal-user-add').classList.remove('hidden')" class="w-full mt-md py-sm border-2 border-dashed border-outline-variant text-on-surface-variant rounded-lg font-button text-button flex justify-center items-center gap-xs hover:bg-surface-container hover:text-primary hover:border-primary/50 transition-all">
                                <span class="material-symbols-outlined text-[18px]">add</span> Tambah Akses
                            </button>
                        </section>
                    </div>
                </div>

                <!-- Sticky Bottom Action Area -->
                <div class="mt-xl pt-lg border-t border-outline-variant/20 flex flex-col sm:flex-row justify-end gap-md">
                    <button type="button" onclick="window.location.reload()" class="px-xl py-md rounded-lg font-button text-button text-on-surface border border-outline-variant hover:bg-surface-variant transition-colors order-2 sm:order-1">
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

{{-- ========== MODAL: Ubah Jadwal ========== --}}
<div id="modal-schedule" class="hidden fixed inset-0 z-[100] flex items-center justify-center modal-backdrop">
    <div class="modal-content bg-surface rounded-2xl shadow-2xl w-full max-w-lg mx-4 overflow-hidden">
        <div class="flex items-center justify-between p-lg border-b border-outline-variant/20">
            <h3 class="font-h3 text-h3 text-on-surface flex items-center gap-sm"><span class="material-symbols-outlined text-primary">schedule</span> Ubah Jam Operasional</h3>
            <button type="button" onclick="document.getElementById('modal-schedule').classList.add('hidden')" class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-surface-variant text-on-surface-variant"><span class="material-symbols-outlined">close</span></button>
        </div>
        <form action="{{ route('cashier.settings.schedule') }}" method="POST">
            @csrf
            <div class="p-lg space-y-md" id="schedule-rows">
                @foreach($schedule as $i => $s)
                <div class="flex items-center gap-sm schedule-row">
                    <input type="text" name="schedule[{{ $i }}][label]" value="{{ $s['label'] }}" class="flex-1 bg-surface-container-lowest border border-primary/20 rounded-lg px-md py-sm text-sm font-semibold text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none" placeholder="Hari"/>
                    <input type="time" name="schedule[{{ $i }}][open]" value="{{ $s['open'] }}" class="w-28 bg-surface-container-lowest border border-primary/20 rounded-lg px-sm py-sm text-sm text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none"/>
                    <span class="text-on-surface-variant text-sm">-</span>
                    <input type="time" name="schedule[{{ $i }}][close]" value="{{ $s['close'] }}" class="w-28 bg-surface-container-lowest border border-primary/20 rounded-lg px-sm py-sm text-sm text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none"/>
                </div>
                @endforeach
            </div>
            <div class="px-lg pb-sm">
                <button type="button" onclick="addScheduleRow()" class="text-primary text-sm font-semibold flex items-center gap-xs hover:underline"><span class="material-symbols-outlined text-[16px]">add</span> Tambah Baris</button>
            </div>
            <div class="flex justify-end gap-sm p-lg border-t border-outline-variant/20">
                <button type="button" onclick="document.getElementById('modal-schedule').classList.add('hidden')" class="px-lg py-sm rounded-lg border border-outline-variant text-on-surface font-button text-button hover:bg-surface-variant transition-colors">Batal</button>
                <button type="submit" class="px-lg py-sm rounded-lg bg-primary text-on-primary font-button text-button hover:opacity-90 transition-opacity flex items-center gap-xs"><span class="material-symbols-outlined text-[18px]">check</span> Simpan Jadwal</button>
            </div>
        </form>
    </div>
</div>

{{-- ========== MODAL: Tambah Printer ========== --}}
<div id="modal-printer" class="hidden fixed inset-0 z-[100] flex items-center justify-center modal-backdrop">
    <div class="modal-content bg-surface rounded-2xl shadow-2xl w-full max-w-md mx-4 overflow-hidden">
        <div class="flex items-center justify-between p-lg border-b border-outline-variant/20">
            <h3 class="font-h3 text-h3 text-on-surface flex items-center gap-sm"><span class="material-symbols-outlined text-primary">print</span> Tambah Perangkat</h3>
            <button type="button" onclick="document.getElementById('modal-printer').classList.add('hidden')" class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-surface-variant text-on-surface-variant"><span class="material-symbols-outlined">close</span></button>
        </div>
        <form action="{{ route('cashier.settings.printers.store') }}" method="POST">
            @csrf
            <div class="p-lg space-y-md">
                <div class="space-y-xs">
                    <label class="block font-label-sm text-label-sm text-on-surface">Nama Perangkat</label>
                    <input type="text" name="name" class="w-full bg-surface-container-lowest border border-primary/20 rounded-lg px-md py-sm text-sm text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none" placeholder="Contoh: Printer Kasir Utama" required/>
                </div>
                <div class="space-y-xs">
                    <label class="block font-label-sm text-label-sm text-on-surface">Tipe Koneksi</label>
                    <select name="connection_type" class="w-full bg-surface-container-lowest border border-primary/20 rounded-lg px-md py-sm text-sm text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none" required>
                        <option value="USB">USB</option>
                        <option value="Bluetooth">Bluetooth</option>
                        <option value="WiFi">WiFi</option>
                        <option value="LAN">LAN</option>
                    </select>
                </div>
            </div>
            <div class="flex justify-end gap-sm p-lg border-t border-outline-variant/20">
                <button type="button" onclick="document.getElementById('modal-printer').classList.add('hidden')" class="px-lg py-sm rounded-lg border border-outline-variant text-on-surface font-button text-button hover:bg-surface-variant transition-colors">Batal</button>
                <button type="submit" class="px-lg py-sm rounded-lg bg-primary text-on-primary font-button text-button hover:opacity-90 transition-opacity flex items-center gap-xs"><span class="material-symbols-outlined text-[18px]">add</span> Tambah</button>
            </div>
        </form>
    </div>
</div>

{{-- ========== MODAL: Tambah Pengguna ========== --}}
<div id="modal-user-add" class="hidden fixed inset-0 z-[100] flex items-center justify-center modal-backdrop">
    <div class="modal-content bg-surface rounded-2xl shadow-2xl w-full max-w-md mx-4 overflow-hidden">
        <div class="flex items-center justify-between p-lg border-b border-outline-variant/20">
            <h3 class="font-h3 text-h3 text-on-surface flex items-center gap-sm"><span class="material-symbols-outlined text-primary">person_add</span> Tambah Pengguna</h3>
            <button type="button" onclick="document.getElementById('modal-user-add').classList.add('hidden')" class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-surface-variant text-on-surface-variant"><span class="material-symbols-outlined">close</span></button>
        </div>
        <form action="{{ route('cashier.settings.users.store') }}" method="POST">
            @csrf
            <div class="p-lg space-y-md">
                <div class="space-y-xs">
                    <label class="block font-label-sm text-label-sm text-on-surface">Nama Lengkap</label>
                    <input type="text" name="name" class="w-full bg-surface-container-lowest border border-primary/20 rounded-lg px-md py-sm text-sm text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none" placeholder="Nama pengguna" required/>
                </div>
                <div class="space-y-xs">
                    <label class="block font-label-sm text-label-sm text-on-surface">Email</label>
                    <input type="email" name="email" class="w-full bg-surface-container-lowest border border-primary/20 rounded-lg px-md py-sm text-sm text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none" placeholder="email@contoh.com" required/>
                </div>
                <div class="space-y-xs">
                    <label class="block font-label-sm text-label-sm text-on-surface">Password</label>
                    <input type="password" name="password" class="w-full bg-surface-container-lowest border border-primary/20 rounded-lg px-md py-sm text-sm text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none" placeholder="Minimal 6 karakter" required minlength="6"/>
                </div>
                <div class="space-y-xs">
                    <label class="block font-label-sm text-label-sm text-on-surface">Peran Akses</label>
                    <div class="grid grid-cols-2 gap-sm">
                        <label class="flex items-center gap-sm p-sm bg-surface-container-lowest border border-primary/20 rounded-lg cursor-pointer hover:bg-surface-container-low transition-colors has-[:checked]:border-primary has-[:checked]:bg-primary/5">
                            <input type="radio" name="role" value="cashier" class="accent-primary" checked/>
                            <div>
                                <div class="text-sm font-semibold text-on-surface">Staff</div>
                                <div class="text-[11px] text-on-surface-variant">Kasir biasa</div>
                            </div>
                        </label>
                        <label class="flex items-center gap-sm p-sm bg-surface-container-lowest border border-primary/20 rounded-lg cursor-pointer hover:bg-surface-container-low transition-colors has-[:checked]:border-primary has-[:checked]:bg-primary/5">
                            <input type="radio" name="role" value="admin" class="accent-primary"/>
                            <div>
                                <div class="text-sm font-semibold text-on-surface">Manager</div>
                                <div class="text-[11px] text-on-surface-variant">Akses penuh</div>
                            </div>
                        </label>
                    </div>
                </div>
            </div>
            <div class="flex justify-end gap-sm p-lg border-t border-outline-variant/20">
                <button type="button" onclick="document.getElementById('modal-user-add').classList.add('hidden')" class="px-lg py-sm rounded-lg border border-outline-variant text-on-surface font-button text-button hover:bg-surface-variant transition-colors">Batal</button>
                <button type="submit" class="px-lg py-sm rounded-lg bg-primary text-on-primary font-button text-button hover:opacity-90 transition-opacity flex items-center gap-xs"><span class="material-symbols-outlined text-[18px]">person_add</span> Tambah</button>
            </div>
        </form>
    </div>
</div>

{{-- ========== MODAL: Edit Pengguna ========== --}}
<div id="modal-user-edit" class="hidden fixed inset-0 z-[100] flex items-center justify-center modal-backdrop">
    <div class="modal-content bg-surface rounded-2xl shadow-2xl w-full max-w-md mx-4 overflow-hidden">
        <div class="flex items-center justify-between p-lg border-b border-outline-variant/20">
            <h3 class="font-h3 text-h3 text-on-surface flex items-center gap-sm"><span class="material-symbols-outlined text-primary">edit</span> Edit Pengguna</h3>
            <button type="button" onclick="document.getElementById('modal-user-edit').classList.add('hidden')" class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-surface-variant text-on-surface-variant"><span class="material-symbols-outlined">close</span></button>
        </div>
        <form id="form-user-edit" action="" method="POST">
            @csrf
            @method('PUT')
            <div class="p-lg space-y-md">
                <div class="space-y-xs">
                    <label class="block font-label-sm text-label-sm text-on-surface">Nama Lengkap</label>
                    <input type="text" id="edit-user-name" name="name" class="w-full bg-surface-container-lowest border border-primary/20 rounded-lg px-md py-sm text-sm text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none" required/>
                </div>
                <div class="space-y-xs">
                    <label class="block font-label-sm text-label-sm text-on-surface">Email</label>
                    <input type="email" id="edit-user-email" name="email" class="w-full bg-surface-container-lowest border border-primary/20 rounded-lg px-md py-sm text-sm text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none" required/>
                </div>
                <div class="space-y-xs">
                    <label class="block font-label-sm text-label-sm text-on-surface">Password Baru <span class="text-on-surface-variant">(Kosongkan jika tidak diubah)</span></label>
                    <input type="password" name="password" class="w-full bg-surface-container-lowest border border-primary/20 rounded-lg px-md py-sm text-sm text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none" placeholder="Isi jika ingin ganti password" minlength="6"/>
                </div>
                <div class="space-y-xs">
                    <label class="block font-label-sm text-label-sm text-on-surface">Peran Akses</label>
                    <div class="grid grid-cols-2 gap-sm">
                        <label class="flex items-center gap-sm p-sm bg-surface-container-lowest border border-primary/20 rounded-lg cursor-pointer hover:bg-surface-container-low transition-colors has-[:checked]:border-primary has-[:checked]:bg-primary/5">
                            <input type="radio" id="edit-role-cashier" name="role" value="cashier" class="accent-primary"/>
                            <div>
                                <div class="text-sm font-semibold text-on-surface">Staff</div>
                                <div class="text-[11px] text-on-surface-variant">Kasir biasa</div>
                            </div>
                        </label>
                        <label class="flex items-center gap-sm p-sm bg-surface-container-lowest border border-primary/20 rounded-lg cursor-pointer hover:bg-surface-container-low transition-colors has-[:checked]:border-primary has-[:checked]:bg-primary/5">
                            <input type="radio" id="edit-role-admin" name="role" value="admin" class="accent-primary"/>
                            <div>
                                <div class="text-sm font-semibold text-on-surface">Manager</div>
                                <div class="text-[11px] text-on-surface-variant">Akses penuh</div>
                            </div>
                        </label>
                    </div>
                </div>
            </div>
            <div class="flex justify-between p-lg border-t border-outline-variant/20">
                <button type="button" id="btn-delete-user" onclick="deleteUser()" class="px-md py-sm rounded-lg border border-error/30 text-error font-button text-button hover:bg-error/5 transition-colors flex items-center gap-xs">
                    <span class="material-symbols-outlined text-[18px]">delete</span> Hapus
                </button>
                <div class="flex gap-sm">
                    <button type="button" onclick="document.getElementById('modal-user-edit').classList.add('hidden')" class="px-lg py-sm rounded-lg border border-outline-variant text-on-surface font-button text-button hover:bg-surface-variant transition-colors">Batal</button>
                    <button type="submit" class="px-lg py-sm rounded-lg bg-primary text-on-primary font-button text-button hover:opacity-90 transition-opacity flex items-center gap-xs"><span class="material-symbols-outlined text-[18px]">check</span> Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Hidden form for delete user --}}
<form id="form-user-delete" action="" method="POST" class="hidden">
    @csrf @method('DELETE')
</form>

@endsection

@push('scripts')
<script>
    // --- Schedule ---
    let scheduleIndex = {{ count($schedule) }};

    function addScheduleRow() {
        const container = document.getElementById('schedule-rows');
        const row = document.createElement('div');
        row.className = 'flex items-center gap-sm schedule-row';
        row.innerHTML = `
            <input type="text" name="schedule[${scheduleIndex}][label]" class="flex-1 bg-surface-container-lowest border border-primary/20 rounded-lg px-md py-sm text-sm font-semibold text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none" placeholder="Contoh: Hari Libur"/>
            <input type="time" name="schedule[${scheduleIndex}][open]" value="08:00" class="w-28 bg-surface-container-lowest border border-primary/20 rounded-lg px-sm py-sm text-sm text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none"/>
            <span class="text-on-surface-variant text-sm">-</span>
            <input type="time" name="schedule[${scheduleIndex}][close]" value="22:00" class="w-28 bg-surface-container-lowest border border-primary/20 rounded-lg px-sm py-sm text-sm text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none"/>
            <button type="button" onclick="this.parentElement.remove()" class="text-error hover:text-error/70 transition-colors"><span class="material-symbols-outlined text-[18px]">close</span></button>
        `;
        container.appendChild(row);
        scheduleIndex++;
    }

    // --- Edit User ---
    let currentEditUserId = null;

    function openEditUser(id, name, email, role) {
        currentEditUserId = id;
        document.getElementById('edit-user-name').value = name;
        document.getElementById('edit-user-email').value = email;
        if (role === 'admin') {
            document.getElementById('edit-role-admin').checked = true;
        } else {
            document.getElementById('edit-role-cashier').checked = true;
        }
        document.getElementById('form-user-edit').action = `/cashier/settings/users/${id}`;
        document.getElementById('modal-user-edit').classList.remove('hidden');
    }

    function deleteUser() {
        if (!currentEditUserId) return;
        if (!confirm('Apakah Anda yakin ingin menghapus pengguna ini?')) return;
        const form = document.getElementById('form-user-delete');
        form.action = `/cashier/settings/users/${currentEditUserId}`;
        form.submit();
    }

    // Close modals on backdrop click
    document.querySelectorAll('.modal-backdrop').forEach(modal => {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) modal.classList.add('hidden');
        });
    });

    // --- Auto Print Toggle ---
    async function toggleAutoPrint(isChecked) {
        try {
            const response = await fetch('/cashier/settings', {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ auto_print_takeaway: isChecked ? '1' : '0' })
            });
        } catch(e) { console.error(e); }
    }

    // --- Test Print ---
    function testPrint(printerName, connectionType) {
        const testData = {
            store_name: '{{ addslashes($settings["store_name"] ?? "Warkop Titik Kopi") }}',
            store_address: '{{ addslashes($settings["store_address"] ?? "-") }}',
            store_phone: '{{ addslashes($settings["store_phone"] ?? "-") }}',
            order_number: 'TEST-' + Date.now().toString().slice(-6),
            date: new Date().toLocaleString('id-ID'),
            cashier: '{{ auth()->user()->name ?? "Kasir" }}',
            customer_name: 'Test Customer',
            order_type: 'takeaway',
            payment_method: 'TEST',
            items: [
                { name: 'Kopi Susu Aren', qty: 2, price: 22000 },
                { name: 'Matcha Latte', qty: 1, price: 28000 },
            ],
            subtotal: 72000,
            tax: 7200,
            total: 79200,
            auto_print: true,
        };
        sessionStorage.setItem('receipt_data', JSON.stringify(testData));
        window.open('/receipt', '_blank', 'width=350,height=600,scrollbars=yes');
    }
</script>
@endpush