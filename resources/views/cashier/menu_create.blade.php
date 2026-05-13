@extends('layouts.cashier')

@push('styles')
<style>
    /* Custom Toggle Switch Styles */
    .toggle-checkbox:checked {
        right: 0;
        border-color: #286b33; /* secondary green */
    }
    .toggle-checkbox:checked + .toggle-label {
        background-color: #286b33;
    }
    
    /* Input Prefix Styles */
    .input-prefix-container:focus-within {
        border-color: #3e2723; /* primary-container */
        box-shadow: 0 0 0 1px #3e2723;
    }
</style>
@endpush

@section('content')
<div class="flex flex-col h-full bg-background overflow-y-auto">
    
    <!-- 1. Top Bar -->
    <header class="px-xl py-md flex justify-between items-center border-b border-outline-variant/30 bg-surface/90 backdrop-blur-md sticky top-0 z-30">
        <div class="font-h3 text-h3 font-semibold text-primary">
            Menu Editor
        </div>
    </header>

    <!-- Main Content Wrapper -->
    <div class="flex-1 p-gutter md:p-xl w-full max-w-7xl mx-auto">
        
        <!-- 2. Page Title Area -->
        <div class="mb-xl">
            <a href="/cashier/menu" class="inline-flex items-center gap-xs text-on-surface-variant hover:text-primary font-label-sm text-sm transition-colors mb-md">
                <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                Back to Menu List
            </a>
            <h1 class="font-h1 text-[36px] font-bold text-primary leading-tight">Add New Item</h1>
            <p class="font-body-md text-on-surface-variant mt-xs">Expand your warkop offerings with a new artisanal creation.</p>
        </div>

        <form action="#" method="POST" enctype="multipart/form-data">
            @csrf
            <!-- Layout Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-lg mb-2xl">
                
                <!-- Kolom Kiri: Basic Information -->
                <div class="lg:col-span-8">
                    <div class="bg-surface-container-lowest border border-outline-variant/30 rounded-xl p-lg shadow-[0_2px_8px_rgba(62,39,35,0.03)]">
                        <h2 class="font-h3 text-xl font-semibold text-primary mb-lg">Basic Information</h2>
                        
                        <div class="space-y-md">
                            <!-- Item Name -->
                            <div class="space-y-xs">
                                <label class="block font-label-sm text-on-surface">Item Name</label>
                                <input type="text" name="name" class="w-full bg-surface-container-lowest border border-outline-variant/50 rounded-lg px-md py-sm font-body-md text-on-surface focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors placeholder:text-on-surface-variant/50" placeholder="e.g., Kopi Susu Aren" required>
                            </div>

                            <!-- Category & Price Grid -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
                                <!-- Category -->
                                <div class="space-y-xs">
                                    <label class="block font-label-sm text-on-surface">Category</label>
                                    <div class="relative">
                                        <select name="category" class="w-full bg-surface-container-lowest border border-outline-variant/50 rounded-lg pl-md pr-xl py-sm font-body-md text-on-surface focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors appearance-none cursor-pointer">
                                            <option value="" disabled selected>Select category...</option>
                                            <option value="minuman">Minuman</option>
                                            <option value="makanan">Makanan</option>
                                            <option value="cemilan">Cemilan</option>
                                        </select>
                                        <span class="material-symbols-outlined absolute right-md top-1/2 -translate-y-1/2 text-on-surface-variant pointer-events-none">expand_more</span>
                                    </div>
                                </div>
                                
                                <!-- Price -->
                                <div class="space-y-xs">
                                    <label class="block font-label-sm text-on-surface">Price</label>
                                    <div class="input-prefix-container flex items-center bg-surface-container-lowest border border-outline-variant/50 rounded-lg overflow-hidden transition-colors">
                                        <span class="bg-surface-variant/30 text-on-surface-variant px-md py-sm border-r border-outline-variant/50 font-body-md select-none">Rp</span>
                                        <input type="number" name="price" class="w-full bg-transparent border-none px-md py-sm font-body-md text-on-surface focus:outline-none focus:ring-0 placeholder:text-on-surface-variant/50" placeholder="0" min="0" step="500" required>
                                    </div>
                                </div>
                            </div>

                            <!-- Description -->
                            <div class="space-y-xs pt-xs">
                                <label class="block font-label-sm text-on-surface">Description</label>
                                <textarea name="description" rows="4" class="w-full bg-surface-container-lowest border border-outline-variant/50 rounded-lg px-md py-sm font-body-md text-on-surface focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors placeholder:text-on-surface-variant/50 resize-none" placeholder="Describe the flavor profile, ingredients, and preparation method..."></textarea>
                                <p class="text-[13px] text-on-surface-variant font-caption mt-1">Keep it inviting and descriptive. Maximum 300 characters.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan: Image & Availability -->
                <div class="lg:col-span-4 space-y-lg">
                    
                    <!-- Card 2: Menu Image -->
                    <div class="bg-surface-container-lowest border border-outline-variant/30 rounded-xl p-lg shadow-[0_2px_8px_rgba(62,39,35,0.03)]">
                        <h2 class="font-h3 text-xl font-semibold text-primary mb-md">Menu Image</h2>
                        
                        <div class="border-2 border-dashed border-outline-variant/50 rounded-xl bg-surface-variant/20 hover:bg-surface-variant/40 transition-colors p-xl flex flex-col items-center justify-center text-center cursor-pointer group min-h-[220px]">
                            <div class="w-14 h-14 bg-surface-container rounded-full flex items-center justify-center text-on-surface-variant group-hover:text-primary transition-colors mb-sm shadow-sm">
                                <span class="material-symbols-outlined text-[28px]">add_photo_alternate</span>
                            </div>
                            <p class="font-label-sm text-on-surface mb-1 group-hover:text-primary transition-colors">Click to upload or drag & drop</p>
                            <p class="font-caption text-xs text-on-surface-variant">SVG, PNG, JPG or GIF (max. 800x400px)</p>
                            <input type="file" class="hidden" accept="image/*">
                        </div>
                    </div>

                    <!-- Card 3: Availability -->
                    <div class="bg-surface-container-lowest border border-outline-variant/30 rounded-xl p-lg shadow-[0_2px_8px_rgba(62,39,35,0.03)]">
                        <h2 class="font-h3 text-xl font-semibold text-primary mb-md">Availability</h2>
                        
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="font-label-sm text-base text-on-surface">Tersedia (Available)</h3>
                                <p class="font-caption text-sm text-on-surface-variant mt-1">Show this item on the customer menu.</p>
                            </div>
                            
                            <!-- Toggle Switch -->
                            <div class="relative inline-block w-12 h-6 align-middle select-none transition duration-200 ease-in mt-1">
                                <input type="checkbox" name="is_available" id="toggle" class="toggle-checkbox absolute block w-6 h-6 rounded-full bg-white border-4 border-outline-variant appearance-none cursor-pointer transition-all duration-300 z-10" checked/>
                                <label for="toggle" class="toggle-label block overflow-hidden h-6 rounded-full bg-outline-variant cursor-pointer transition-colors duration-300"></label>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>

            <!-- 6. Bottom Action Buttons -->
            <div class="border-t border-outline-variant/30 py-lg flex justify-end gap-md">
                <a href="/cashier/menu" class="px-xl py-sm rounded-lg font-button text-on-surface border border-outline-variant hover:bg-surface-variant/50 transition-colors focus:outline-none focus:ring-2 focus:ring-outline-variant">
                    Batal
                </a>
                <button type="submit" class="px-xl py-sm rounded-lg font-button text-on-primary bg-primary-container shadow-md hover:opacity-90 transition-all active:scale-[0.98] focus:outline-none focus:ring-2 focus:ring-primary-container">
                    Simpan Menu
                </button>
            </div>
            
        </form>
    </div>
</div>
@endsection
