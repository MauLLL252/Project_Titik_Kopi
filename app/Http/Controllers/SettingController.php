<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;
use App\Models\Printer;
use App\Models\User;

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
}
