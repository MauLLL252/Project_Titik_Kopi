<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;
use App\Models\Printer;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class SettingController extends Controller
{
    public function index()
    {
        $settingsData = Setting::all();
        $settings = [];
        foreach ($settingsData as $setting) {
            $settings[$setting->key] = $setting->value;
        }

        $printers = Printer::all();
        $users = User::whereIn('role', ['admin', 'cashier'])->get();

        return view('settings.index', compact('settings', 'printers', 'users'));
    }

    public function update(Request $request)
    {
        // Handle auto-print toggle via AJAX
        if ($request->has('auto_print_takeaway')) {
            Setting::updateOrCreate(
                ['key' => 'auto_print_takeaway'],
                ['value' => $request->auto_print_takeaway]
            );
            if ($request->wantsJson()) {
                return response()->json(['success' => true]);
            }
            return redirect()->route('cashier.settings')->with('success', 'Pengaturan auto-print diperbarui!');
        }

        $request->validate([
            'store_name' => 'required|string|max:255',
            'store_phone' => 'required|string|max:50',
            'store_address' => 'required|string',
        ]);

        Setting::updateOrCreate(['key' => 'store_name'], ['value' => $request->store_name]);
        Setting::updateOrCreate(['key' => 'store_phone'], ['value' => $request->store_phone]);
        Setting::updateOrCreate(['key' => 'store_address'], ['value' => $request->store_address]);

        return redirect()->route('cashier.settings')->with('success', 'Pengaturan profil toko berhasil diperbarui!');
    }

    // === Jam Operasional ===
    public function updateSchedule(Request $request)
    {
        $request->validate([
            'schedule' => 'required|array',
            'schedule.*.label' => 'required|string',
            'schedule.*.open' => 'required|string',
            'schedule.*.close' => 'required|string',
        ]);

        Setting::updateOrCreate(
            ['key' => 'operating_hours'],
            ['value' => json_encode($request->schedule)]
        );

        return redirect()->route('cashier.settings')->with('success', 'Jam operasional berhasil diperbarui!');
    }

    // === Perangkat Cetak ===
    public function storePrinter(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'connection_type' => 'required|string|in:USB,Bluetooth,WiFi,LAN',
        ]);

        Printer::create([
            'name' => $request->name,
            'connection_type' => $request->connection_type,
            'is_active' => true,
        ]);

        return redirect()->route('cashier.settings')->with('success', 'Perangkat cetak berhasil ditambahkan!');
    }

    public function deletePrinter($id)
    {
        $printer = Printer::findOrFail($id);
        $printer->delete();

        return redirect()->route('cashier.settings')->with('success', 'Perangkat cetak berhasil dihapus!');
    }

    public function testPrint($id)
    {
        $printer = Printer::findOrFail($id);
        $storeName = Setting::where('key', 'store_name')->first()->value ?? 'Warkop Titik Kopi';
        $storeAddress = Setting::where('key', 'store_address')->first()->value ?? '-';
        $storePhone = Setting::where('key', 'store_phone')->first()->value ?? '-';

        $content = "================================\n";
        $content .= "     TEST PRINT\n";
        $content .= "================================\n";
        $content .= "Toko     : {$storeName}\n";
        $content .= "Alamat   : {$storeAddress}\n";
        $content .= "Telepon  : {$storePhone}\n";
        $content .= "Printer  : {$printer->name}\n";
        $content .= "Koneksi  : {$printer->connection_type}\n";
        $content .= "Waktu    : " . now()->format('d/m/Y H:i:s') . "\n";
        $content .= "================================\n";
        $content .= "   Printer berfungsi normal!\n";
        $content .= "================================\n";

        $filename = 'test_print_' . now()->format('Ymd_His') . '.txt';

        return response($content)
            ->header('Content-Type', 'text/plain')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    // === Pengguna ===
    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:admin,cashier',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return redirect()->route('cashier.settings')->with('success', 'Pengguna baru berhasil ditambahkan!');
    }

    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,cashier',
            'password' => 'nullable|string|min:6',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('cashier.settings')->with('success', 'Data pengguna berhasil diperbarui!');
    }

    public function deleteUser($id)
    {
        $user = User::findOrFail($id);

        if ($user->id === auth()->id()) {
            return redirect()->route('cashier.settings')->with('error', 'Tidak dapat menghapus akun sendiri!');
        }

        $user->delete();

        return redirect()->route('cashier.settings')->with('success', 'Pengguna berhasil dihapus!');
    }
}
