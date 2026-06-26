@extends('layouts.cashier')

@push('styles')
<style>
    .editor-pattern {
        background-color: #FCFAF8;
        background-image: radial-gradient(rgba(62, 39, 35, 0.05) 1.5px, transparent 1.5px);
        background-size: 24px 24px;
    }
    
    /* Toggle Switch iOS Style */
    .toggle-checkbox:checked {
        right: 0;
        border-color: #16A34A;
    }
    .toggle-checkbox:checked + .toggle-label {
        background-color: #16A34A;
    }
</style>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endpush

@section('content')
<div class="editor-pattern min-h-full flex flex-col font-sans">
    
    <!-- Header: Back Navigation -->
    <div class="px-8 py-6 border-b border-stone-200 bg-white/50 sticky top-0 z-20">
        <a href="{{ route('cashier.menus.index') }}" class="inline-flex items-center gap-2 text-stone-500 hover:text-[#3E2723] transition-colors font-medium">
            <span class="material-symbols-outlined text-[20px]">arrow_back</span>
            Back to Menu
        </a>
        <h1 class="text-2xl font-bold text-[#3E2723] mt-4">Menu Editor</h1>
    </div>

    <!-- Main Editor Area -->
    <div class="flex-1 p-8 overflow-y-auto">
        <form id="editMenuForm" class="max-w-5xl mx-auto flex flex-col lg:flex-row gap-8 items-start">
            
            <!-- LEFT PANEL: Image Management -->
            <div class="w-full lg:w-[40%] flex flex-col gap-4">
                <div class="bg-white p-6 rounded-2xl border border-stone-200 shadow-sm">
                    <h2 class="text-sm font-bold text-stone-500 uppercase tracking-wider mb-4">Item Image</h2>
                    
                    <!-- Image Preview Area -->
                    <div class="aspect-square bg-stone-100 rounded-xl overflow-hidden relative border border-stone-200 mb-4 group">
                        <img id="imagePreview" 
                             src="{{ $menu->image_path ? Storage::url($menu->image_path) : 'https://placehold.co/800x800/eeeeee/a3a3a3?text=No+Image' }}" 
                             alt="Menu Preview" 
                             class="w-full h-full object-cover transition-opacity duration-300">
                        
                        <!-- Overlay for drag/drop hint (optional) -->
                        <div class="absolute inset-0 bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none">
                            <span class="text-white font-medium flex items-center gap-2">
                                <span class="material-symbols-outlined">photo_camera</span>
                                Update Image
                            </span>
                        </div>
                    </div>
                    
                    <p class="text-xs text-stone-400 mb-6">Recommended size: 800x800px. Max 2MB (JPG, PNG, WEBP).</p>
                    
                    <div class="flex gap-3">
                        <button type="button" onclick="document.getElementById('imageInput').click()" class="flex-1 bg-white border border-stone-300 text-stone-700 py-2.5 rounded-lg font-semibold hover:bg-stone-50 transition-colors flex justify-center items-center gap-2 text-sm">
                            <span class="material-symbols-outlined text-[18px]">upload</span>
                            Ganti Foto
                        </button>
                        <button type="button" onclick="removeImage()" class="px-4 bg-red-50 text-red-600 border border-red-200 rounded-lg hover:bg-red-100 transition-colors flex items-center justify-center" title="Hapus Foto">
                            <span class="material-symbols-outlined text-[18px]">delete</span>
                        </button>
                    </div>
                    
                    <!-- Hidden File Input -->
                    <input type="file" id="imageInput" name="image" accept="image/jpeg, image/png, image/webp" class="hidden">
                    <input type="hidden" id="isImageRemoved" name="remove_image" value="0">
                </div>

                <!-- Availability Widget -->
                <div class="bg-white p-6 rounded-2xl border border-stone-200 shadow-sm flex justify-between items-center">
                    <div>
                        <h2 class="text-sm font-bold text-stone-800">Availability</h2>
                        <p class="text-xs text-stone-500">Visible to customers</p>
                    </div>
                    
                    <!-- Toggle Switch -->
                    <div class="relative inline-block w-12 mr-2 align-middle select-none transition duration-200 ease-in">
                        <input type="checkbox" name="is_available" id="isAvailableToggle" {{ $menu->is_available ? 'checked' : '' }} class="toggle-checkbox absolute block w-6 h-6 rounded-full bg-white border-4 border-stone-300 appearance-none cursor-pointer z-10 top-0 bottom-0 m-auto shadow-sm transition-all duration-300"/>
                        <label for="isAvailableToggle" class="toggle-label block overflow-hidden h-6 rounded-full bg-stone-300 cursor-pointer transition-colors duration-300"></label>
                    </div>
                </div>
            </div>

            <!-- RIGHT PANEL: Form Details -->
            <div class="w-full lg:w-[60%] flex flex-col gap-6">
                <div class="bg-white p-8 rounded-2xl border border-stone-200 shadow-sm">
                    
                    <!-- Item Name -->
                    <div class="mb-6">
                        <label class="block text-sm font-bold text-stone-500 mb-2">Item Name</label>
                        <input type="text" id="menuName" name="name" value="{{ $menu->name }}" required class="w-full px-4 py-3 bg-white border border-stone-300 rounded-lg focus:outline-none focus:border-[#3E2723] focus:ring-1 focus:ring-[#3E2723] text-stone-800 font-medium transition-colors">
                    </div>

                    <!-- Category & Price -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-sm font-bold text-stone-500 mb-2">Category</label>
                            <div class="relative">
                                <select id="menuCategory" name="category_id" required class="w-full px-4 py-3 bg-white border border-stone-300 rounded-lg focus:outline-none focus:border-[#3E2723] focus:ring-1 focus:ring-[#3E2723] text-stone-800 font-medium appearance-none transition-colors bg-none">
                                    <option value="" disabled>Pilih kategori...</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ $menu->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                    @endforeach
                                </select>
                                <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-stone-400 pointer-events-none">expand_more</span>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-stone-500 mb-2">Price (Rp)</label>
                            <input type="number" id="menuPrice" name="price" value="{{ (int) $menu->price }}" min="0" required class="w-full px-4 py-3 bg-white border border-stone-300 rounded-lg focus:outline-none focus:border-[#3E2723] focus:ring-1 focus:ring-[#3E2723] text-stone-800 font-medium transition-colors">
                        </div>
                    </div>

                    <!-- Stock & Discount -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-sm font-bold text-stone-500 mb-2">Stok Tersedia</label>
                            <input type="number" id="menuStock" name="stock" value="{{ $menu->stock ?? 0 }}" min="0" required class="w-full px-4 py-3 bg-white border border-stone-300 rounded-lg focus:outline-none focus:border-[#3E2723] focus:ring-1 focus:ring-[#3E2723] text-stone-800 font-medium transition-colors">
                        </div>
                        @if(auth()->check() && auth()->user()->role === 'admin')
                        <div>
                            <label class="block text-sm font-bold text-stone-500 mb-2">Potongan Harga / Diskon (Rp)</label>
                            <input type="number" id="menuDiscount" name="discount" value="{{ $menu->discount ?? 0 }}" min="0" class="w-full px-4 py-3 bg-white border border-stone-300 rounded-lg focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary text-stone-800 font-medium transition-colors">
                        </div>
                        @endif
                    </div>

                    <!-- Description -->
                    <div>
                        <label class="block text-sm font-bold text-stone-500 mb-2">Description</label>
                        <textarea id="menuDescription" name="description" rows="4" maxlength="200" class="w-full px-4 py-3 bg-white border border-stone-300 rounded-lg focus:outline-none focus:border-[#3E2723] focus:ring-1 focus:ring-[#3E2723] text-stone-800 transition-colors resize-none">{{ $menu->description }}</textarea>
                        <div class="text-right text-xs text-stone-400 mt-1" id="charCounter">0/200 characters</div>
                    </div>

                </div>
            </div>
            
        </form>
    </div>

    <!-- Sticky Footer Actions -->
    <div class="bg-white border-t border-stone-200 p-4 px-8 flex justify-between items-center shadow-[0_-4px_10px_rgba(0,0,0,0.02)] sticky bottom-0 z-20">
        <button type="button" onclick="deleteMenu()" class="px-6 py-2.5 border border-red-500 text-red-500 rounded-lg font-semibold hover:bg-red-50 transition-colors flex items-center gap-2">
            Hapus Menu
        </button>
        
        <div class="flex gap-4">
            <a href="{{ route('cashier.menus.index') }}" class="px-6 py-2.5 bg-white border border-stone-300 text-stone-600 rounded-lg font-semibold hover:bg-stone-50 transition-colors">
                Batal
            </a>
            <button type="button" id="btnSave" onclick="saveMenu()" class="px-8 py-2.5 bg-[#3E2723] text-white rounded-lg font-semibold hover:bg-stone-800 transition-colors flex items-center gap-2 shadow-sm disabled:opacity-50 disabled:cursor-not-allowed">
                Simpan Perubahan
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const menuId = {{ $menu->id }};
    const defaultPlaceholder = 'https://placehold.co/800x800/eeeeee/a3a3a3?text=No+Image';
    const originalImage = '{{ $menu->image_path ? Storage::url($menu->image_path) : "" }}' || defaultPlaceholder;

    // Elements
    const imageInput = document.getElementById('imageInput');
    const imagePreview = document.getElementById('imagePreview');
    const isImageRemovedInput = document.getElementById('isImageRemoved');
    const descInput = document.getElementById('menuDescription');
    const charCounter = document.getElementById('charCounter');
    const stockInput = document.getElementById('menuStock');
    const toggleAvailable = document.getElementById('isAvailableToggle');
    const btnSave = document.getElementById('btnSave');

    // 1. Live Image Preview Logic
    imageInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            // Check size (max 2MB)
            if (file.size > 2 * 1024 * 1024) {
                Swal.fire('Ukuran Terlalu Besar', 'Maksimal ukuran gambar adalah 2MB.', 'warning');
                imageInput.value = '';
                return;
            }

            const reader = new FileReader();
            reader.onload = function(e) {
                imagePreview.src = e.target.result;
                isImageRemovedInput.value = '0';
            }
            reader.readAsDataURL(file);
        }
    });

    function removeImage() {
        imageInput.value = ''; // clear file input
        imagePreview.src = defaultPlaceholder;
        isImageRemovedInput.value = '1'; // flag to tell backend to delete if needed
    }

    // 2. Character Counter
    function updateCounter() {
        const len = descInput.value.length;
        charCounter.innerText = `${len}/200 characters`;
    }
    descInput.addEventListener('input', updateCounter);
    updateCounter(); // init

    // 3. Stock Auto-Toggle Logic
    stockInput.addEventListener('input', function(e) {
        const val = parseInt(e.target.value);
        if (val === 0) {
            toggleAvailable.checked = false;
        }
    });

    // 4. Save Menu (AJAX PUT)
    async function saveMenu() {
        // Basic Validation
        const form = document.getElementById('editMenuForm');
        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        const priceVal = parseInt(document.getElementById('menuPrice').value) || 0;
        const discountEl = document.getElementById('menuDiscount');
        if (discountEl) {
            const discountVal = parseInt(discountEl.value) || 0;
            if (discountVal > priceVal) {
                Swal.fire('Nilai Tidak Valid', 'Potongan harga tidak boleh melebihi harga asli menu!', 'error');
                return;
            }
        }

        // Loading State
        btnSave.disabled = true;
        btnSave.innerHTML = '<span class="material-symbols-outlined animate-spin text-[18px]">refresh</span> Menyimpan...';

        // Prepare FormData
        const formData = new FormData(form);
        formData.append('_method', 'PUT'); // Laravel method spoofing for PUT with files
        
        // Handle checkbox manual (FormData only includes if checked)
        formData.set('is_available', toggleAvailable.checked ? '1' : '0');

        try {
            const response = await fetch(`/api/cashier/menus/${menuId}`, {
                method: 'POST', // must use POST for multipart/form-data with _method=PUT
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: formData
            });

            const data = await response.json();

            if (response.ok && data.status === 'success') {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Data menu berhasil diperbarui.',
                    confirmButtonColor: '#3E2723'
                }).then(() => {
                    window.location.href = "{{ route('cashier.menus.index') }}";
                });
            } else {
                let errorMsg = data.message || 'Terjadi kesalahan validasi.';
                if (data.errors) {
                    errorMsg = Object.values(data.errors).flat().join('\n');
                }
                Swal.fire('Gagal Menyimpan', errorMsg, 'error');
                resetBtnState();
            }
        } catch (error) {
            console.error(error);
            Swal.fire('Error', 'Kesalahan jaringan atau server.', 'error');
            resetBtnState();
        }
    }

    function resetBtnState() {
        btnSave.disabled = false;
        btnSave.innerHTML = 'Simpan Perubahan';
    }

    // 5. Delete Menu
    function deleteMenu() {
        Swal.fire({
            title: 'Hapus Menu?',
            text: "Menu akan dinonaktifkan dan dihapus dari daftar. Anda tidak bisa mengembalikannya secara langsung.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#9ca3af',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then(async (result) => {
            if (result.isConfirmed) {
                try {
                    const response = await fetch(`/api/cashier/menus/${menuId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        }
                    });

                    const data = await response.json();

                    if (response.ok && data.status === 'success') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Terhapus!',
                            text: 'Menu berhasil dihapus.',
                            showConfirmButton: false,
                            timer: 1500
                        }).then(() => {
                            window.location.href = "{{ route('cashier.menus.index') }}";
                        });
                    } else {
                        Swal.fire('Gagal', data.message || 'Gagal menghapus menu', 'error');
                    }
                } catch (error) {
                    console.error(error);
                    Swal.fire('Error', 'Kesalahan jaringan', 'error');
                }
            }
        });
    }
</script>
@endpush
