<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Setting;
use App\Models\User;

class SettingsController extends Controller
{
    public function index()
    {
        // Ambil semua settingan dari database untuk ditampilkan di Form
        // pluck('value', 'key') mengubahnya jadi array: ['temp_warning' => 32, ...]
        $settings = Setting::pluck('value', 'key')->toArray();

        return view('settings', compact('settings'));
    }

    public function update(Request $request)
    {
        $user = User::find(Auth::id());

        // 1. UPDATE PROFIL (Nama & Email)
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,'.$user->id,
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        // 2. UPDATE PASSWORD (Jika diisi)
        if ($request->filled('new_password')) {
            $request->validate([
                'new_password' => 'min:6',
                'confirm_password' => 'same:new_password',
            ]);
            $user->password = Hash::make($request->new_password);
        }

        $user->save();

        // 3. UPDATE CONFIG IOT (Thresholds)
        // Kita loop inputan khusus config dan simpan ke tabel settings
        $configs = [
            'temp_warning', 'temp_critical',
            'soil_warning', 'soil_critical',
            'email_notify', 'maintenance_mode'
        ];

        foreach ($configs as $key) {
            // Jika checkbox tidak dicentang, nilainya null/false, jadi kita set '0'
            $value = $request->input($key, '0');
            
            // Khusus checkbox maintenance/notify, pastikan nilainya 1 atau 0
            if(in_array($key, ['email_notify', 'maintenance_mode'])) {
                $value = $request->has($key) ? '1' : '0';
            }

            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        return back()->with('success', 'Pengaturan sistem & profil berhasil diperbarui!');
    }
}