<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\MenuRequest;
use App\Http\Resources\MenuResource;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuManagementController extends Controller
{
    /**
     * Endpoint GET /api/cashier/menus
     * List & Filter Menus
     */
    public function index(Request $request)
    {
        $query = Menu::with('category');

        // 1. Search Filter (nama / deskripsi)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // 2. Category Filter
        if ($request->filled('category')) {
            $categorySlug = strtolower($request->category);
            if ($categorySlug !== 'semua') {
                $query->whereHas('category', function ($q) use ($categorySlug) {
                    $q->where('slug', $categorySlug);
                });
            }
        }

        // Order by latest and paginate
        $menus = $query->orderBy('created_at', 'desc')->paginate(12);

        return MenuResource::collection($menus);
    }

    /**
     * Endpoint POST /api/cashier/menus
     * Tambah Menu Baru
     */
    public function store(MenuRequest $request)
    {
        $data = $request->validated();
        
        // Hanya admin yang boleh set diskon
        if (auth()->check() && auth()->user()->role !== 'admin') {
            unset($data['discount']);
        }
        
        try {
            // 1. Proses Upload Gambar (Jika ada)
            if ($request->hasFile('image')) {
                // Upload to storage/app/public/menus
                $path = $request->file('image')->store('menus', 'public');
                $data['image_path'] = $path;
            }

            // 2. Tangkap Status Ketersediaan dari Form Toggle
            // Form akan mengirim 'is_available' jika toggle menyala (checked).
            // filter_var digunakan agar nilai seperti "1", "true", atau "on" terbaca sebagai true.
            if ($request->has('is_available')) {
                $data['is_available'] = filter_var($request->is_available, FILTER_VALIDATE_BOOLEAN);
            } else {
                // Jika toggle mati (tidak dicentang), nilainya false
                $data['is_available'] = false;
            }

            // 3. Simpan ke Database
            $menu = Menu::create($data);

            // 4. Kembalikan Response JSON agar dibaca oleh frontend
            return response()->json([
                'status' => 'success',
                'message' => 'Menu berhasil ditambahkan',
                'data' => new MenuResource($menu->load('category'))
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Endpoint PUT /api/cashier/menus/{id}
     * Edit Detail Menu
     */
    public function update(MenuRequest $request, $id)
    {
        $menu = Menu::findOrFail($id);
        $data = $request->validated();

        // Hanya admin yang boleh set diskon
        if (auth()->check() && auth()->user()->role !== 'admin') {
            unset($data['discount']);
        }

        try {
            if ($request->hasFile('image')) {
                // Delete old image if exists
                if ($menu->image_path && Storage::disk('public')->exists($menu->image_path)) {
                    Storage::disk('public')->delete($menu->image_path);
                }
                
                // Store new image
                $path = $request->file('image')->store('menus', 'public');
                $data['image_path'] = $path;
            } elseif ($request->input('remove_image') == '1') {
                if ($menu->image_path && Storage::disk('public')->exists($menu->image_path)) {
                    Storage::disk('public')->delete($menu->image_path);
                }
                $data['image_path'] = null;
            }

            $menu->update($data);

            return response()->json([
                'status' => 'success',
                'message' => 'Menu berhasil diperbarui',
                'data' => new MenuResource($menu->load('category'))
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat memperbarui data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Endpoint Khusus PATCH /api/cashier/menus/{id}/toggle-availability
     * Toggle Switch Ketersediaan (Cepat & Ringan)
     */
    public function toggleAvailability(Request $request, $id)
    {
        $request->validate([
            'is_available' => 'required|boolean'
        ]);

        try {
            $menu = Menu::findOrFail($id);
            // Hanya update 1 kolom untuk performa UI toggle yang instan
            $menu->is_available = $request->is_available;
            $menu->save();

            return response()->json([
                'status' => 'success',
                'message' => 'Status ketersediaan berhasil diubah',
                'is_available' => $menu->is_available
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal mengubah status ketersediaan'
            ], 500);
        }
    }

    /**
     * Endpoint Khusus PATCH /api/cashier/menus/{id}/stock
     * Update jumlah stok manual (Cepat & Ringan)
     */
    public function updateStock(Request $request, $id)
    {
        $request->validate([
            'stock' => 'required|integer|min:0'
        ]);

        try {
            $menu = Menu::findOrFail($id);
            $menu->stock = $request->stock;
            $menu->save();

            return response()->json([
                'status' => 'success',
                'message' => 'Stok menu berhasil diperbarui',
                'stock' => $menu->stock,
                'is_available' => $menu->is_available
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal mengubah stok menu'
            ], 500);
        }
    }

    /**
     * Endpoint DELETE /api/cashier/menus/{id}
     * Hapus Menu (Soft Delete)
     */
    public function destroy($id)
    {
        try {
            $menu = Menu::findOrFail($id);
            $menu->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Menu berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menghapus menu: ' . $e->getMessage()
            ], 500);
        }
    }
}
