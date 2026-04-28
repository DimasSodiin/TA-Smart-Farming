@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 pb-20">

    <div class="mb-8">
        <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-white tracking-tight">Pengaturan Sistem</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Kelola profil, keamanan akun, dan konfigurasi sensor IoT.</p>
    </div>

    @if(session('success'))
    <div class="mb-6 bg-green-50 dark:bg-green-500/10 border border-green-200 dark:border-green-500/20 text-green-600 dark:text-green-400 px-4 py-3 rounded-lg flex items-center gap-3 animate-fade-in-down">
        <i class="fa-solid fa-circle-check text-xl"></i>
        <div>
            <span class="font-bold block">Berhasil!</span>
            <span class="text-sm">{{ session('success') }}</span>
        </div>
    </div>
    @endif

    @if ($errors->any())
    <div class="mb-6 bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/20 text-red-600 dark:text-red-400 px-4 py-3 rounded-lg">
        <ul class="list-disc list-inside text-sm">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('settings.update') }}" method="POST">
        @csrf
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <div class="space-y-6">
                
                <div class="bg-white dark:bg-dark-800 border border-gray-200 dark:border-dark-700 rounded-xl shadow-lg p-6">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-16 h-16 rounded-full bg-gray-100 dark:bg-dark-700 border-2 border-primary-500 flex items-center justify-center relative">
                            <i class="fa-solid fa-user text-2xl text-gray-400 dark:text-white"></i>
                            <div class="absolute bottom-0 right-0 w-4 h-4 bg-green-500 border-2 border-white dark:border-dark-800 rounded-full" title="Online"></div>
                        </div>
                        <div>
                            <h3 class="text-gray-900 dark:text-white font-bold text-lg">{{ Auth::user()->name }}</h3>
                            <p class="text-gray-500 dark:text-gray-400 text-sm">Super Admin</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase mb-2">Nama Lengkap</label>
                            <input type="text" name="name" value="{{ old('name', Auth::user()->name) }}" class="w-full bg-gray-50 dark:bg-dark-900 border border-gray-300 dark:border-dark-600 rounded-lg py-2 px-3 text-gray-900 dark:text-white focus:ring-primary-500 focus:border-primary-500 transition">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase mb-2">Email Address</label>
                            <input type="email" name="email" value="{{ old('email', Auth::user()->email) }}" class="w-full bg-gray-50 dark:bg-dark-900 border border-gray-300 dark:border-dark-600 rounded-lg py-2 px-3 text-gray-900 dark:text-white focus:ring-primary-500 focus:border-primary-500 transition">
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-dark-800 border border-gray-200 dark:border-dark-700 rounded-xl shadow-lg p-6">
                    <h3 class="text-gray-900 dark:text-white font-bold mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-lock text-primary-500"></i> Keamanan Akun
                    </h3>
                    <div class="p-3 bg-yellow-50 dark:bg-yellow-500/10 border border-yellow-200 dark:border-yellow-500/20 rounded-lg mb-4">
                        <p class="text-xs text-yellow-600 dark:text-yellow-500 flex items-start gap-2">
                            <i class="fa-solid fa-circle-info mt-0.5"></i>
                            Kosongkan jika tidak ingin mengganti password.
                        </p>
                    </div>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Password Baru</label>
                            <input type="password" name="new_password" placeholder="••••••••" class="w-full bg-gray-50 dark:bg-dark-900 border border-gray-300 dark:border-dark-600 rounded-lg py-2 px-3 text-gray-900 dark:text-white focus:ring-primary-500 focus:border-primary-500 transition">
                        </div>
                        <div>
                            <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Konfirmasi Password</label>
                            <input type="password" name="confirm_password" placeholder="••••••••" class="w-full bg-gray-50 dark:bg-dark-900 border border-gray-300 dark:border-dark-600 rounded-lg py-2 px-3 text-gray-900 dark:text-white focus:ring-primary-500 focus:border-primary-500 transition">
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-2 space-y-6">

                <div class="bg-white dark:bg-dark-800 border border-gray-200 dark:border-dark-700 rounded-xl shadow-lg p-6 relative overflow-hidden">
                    
                    <div class="mb-6">
                        <h3 class="text-gray-900 dark:text-white font-bold flex items-center gap-2 text-lg">
                            <i class="fa-solid fa-sliders text-primary-500"></i> Konfigurasi Alarm Sensor
                        </h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Sistem akan mengirim notifikasi jika nilai sensor melewati batas ini.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        
                        <div class="bg-gray-50 dark:bg-dark-900/50 p-5 rounded-xl border border-gray-200 dark:border-dark-600 hover:border-red-300 dark:hover:border-red-500/30 transition duration-300">
                            <div class="flex items-center justify-between mb-4 border-b border-gray-200 dark:border-dark-700 pb-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded bg-red-100 dark:bg-red-500/20 flex items-center justify-center text-red-500">
                                        <i class="fa-solid fa-temperature-high"></i>
                                    </div>
                                    <div>
                                        <h4 class="text-gray-800 dark:text-gray-200 font-bold text-sm">Suhu Udara</h4>
                                        <p class="text-[10px] text-gray-500">Logika: Lebih Dari (>)</p>
                                    </div>
                                </div>
                                <span class="text-xs font-mono text-gray-500">Satuan: °C</span>
                            </div>

                            <div class="space-y-3">
                                <div class="flex items-center justify-between bg-white dark:bg-dark-800 p-3 rounded-lg border border-gray-200 dark:border-dark-700 group focus-within:border-yellow-500/50 transition">
                                    <div class="flex flex-col">
                                        <label class="text-[10px] font-bold text-yellow-600 dark:text-yellow-500 uppercase tracking-wider">Batas Warning</label>
                                        <span class="text-[10px] text-gray-500">Waspada jika panas > angka ini</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <input type="number" name="temp_warning" value="{{ $settings['temp_warning'] ?? 32 }}" 
                                            class="w-16 bg-transparent text-right font-mono font-bold text-gray-900 dark:text-white text-lg focus:ring-0 border-none p-0" placeholder="0">
                                        <span class="text-gray-500 text-sm">°C</span>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between bg-white dark:bg-dark-800 p-3 rounded-lg border border-gray-200 dark:border-dark-700 group focus-within:border-red-500/50 transition">
                                    <div class="flex flex-col">
                                        <label class="text-[10px] font-bold text-red-600 dark:text-red-500 uppercase tracking-wider">Batas Critical</label>
                                        <span class="text-[10px] text-gray-500">Bahaya jika panas > angka ini</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <input type="number" name="temp_critical" value="{{ $settings['temp_critical'] ?? 35 }}" 
                                            class="w-16 bg-transparent text-right font-mono font-bold text-gray-900 dark:text-white text-lg focus:ring-0 border-none p-0" placeholder="0">
                                        <span class="text-gray-500 text-sm">°C</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gray-50 dark:bg-dark-900/50 p-5 rounded-xl border border-gray-200 dark:border-dark-600 hover:border-green-300 dark:hover:border-green-500/30 transition duration-300">
                            <div class="flex items-center justify-between mb-4 border-b border-gray-200 dark:border-dark-700 pb-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded bg-green-100 dark:bg-green-500/20 flex items-center justify-center text-green-500">
                                        <i class="fa-solid fa-water"></i>
                                    </div>
                                    <div>
                                        <h4 class="text-gray-800 dark:text-gray-200 font-bold text-sm">Kadar Air Tanah</h4>
                                        <p class="text-[10px] text-gray-500">Logika: Kurang Dari (<)</p>
                                    </div>
                                </div>
                                <span class="text-xs font-mono text-gray-500">Satuan: %</span>
                            </div>

                            <div class="space-y-3">
                                <div class="flex items-center justify-between bg-white dark:bg-dark-800 p-3 rounded-lg border border-gray-200 dark:border-dark-700 group focus-within:border-yellow-500/50 transition">
                                    <div class="flex flex-col">
                                        <label class="text-[10px] font-bold text-yellow-600 dark:text-yellow-500 uppercase tracking-wider">Batas Warning</label>
                                        <span class="text-[10px] text-gray-500">Waspada jika kering < angka ini</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <input type="number" name="soil_warning" value="{{ $settings['soil_warning'] ?? 50 }}" 
                                            class="w-16 bg-transparent text-right font-mono font-bold text-gray-900 dark:text-white text-lg focus:ring-0 border-none p-0" placeholder="0">
                                        <span class="text-gray-500 text-sm">%</span>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between bg-white dark:bg-dark-800 p-3 rounded-lg border border-gray-200 dark:border-dark-700 group focus-within:border-red-500/50 transition">
                                    <div class="flex flex-col">
                                        <label class="text-[10px] font-bold text-red-600 dark:text-red-500 uppercase tracking-wider">Batas Critical</label>
                                        <span class="text-[10px] text-gray-500">Bahaya jika kering < angka ini</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <input type="number" name="soil_critical" value="{{ $settings['soil_critical'] ?? 30 }}" 
                                            class="w-16 bg-transparent text-right font-mono font-bold text-gray-900 dark:text-white text-lg focus:ring-0 border-none p-0" placeholder="0">
                                        <span class="text-gray-500 text-sm">%</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="bg-white dark:bg-dark-800 border border-gray-200 dark:border-dark-700 rounded-xl shadow-lg p-6">
                    <h3 class="text-gray-900 dark:text-white font-bold mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-server text-primary-500"></i> Sistem & Notifikasi
                    </h3>
                    
                    <div class="space-y-4">
                        <div class="flex items-center justify-between p-3 rounded-lg hover:bg-gray-50 dark:hover:bg-dark-700/50 transition cursor-pointer" onclick="document.getElementById('check_email').click()">
                            <div>
                                <p class="text-sm text-gray-800 dark:text-gray-200 font-bold">Notifikasi Email</p>
                                <p class="text-xs text-gray-500">Kirim email otomatis saat status "Critical".</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" id="check_email" name="email_notify" class="sr-only peer" {{ ($settings['email_notify'] ?? '0') == '1' ? 'checked' : '' }}>
                                <div class="w-11 h-6 bg-gray-200 dark:bg-dark-600 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary-600 transition-colors"></div>
                            </label>
                        </div>

                        <div class="flex items-center justify-between p-3 rounded-lg hover:bg-gray-50 dark:hover:bg-dark-700/50 transition cursor-pointer border border-red-500/10 bg-red-500/5" onclick="document.getElementById('check_maint').click()">
                            <div>
                                <p class="text-sm font-bold text-red-500 dark:text-red-400">Mode Perawatan (Maintenance)</p>
                                <p class="text-xs text-red-500/70 dark:text-red-400/70">Matikan input sensor ESP32 sementara.</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" id="check_maint" name="maintenance_mode" class="sr-only peer" {{ ($settings['maintenance_mode'] ?? '0') == '1' ? 'checked' : '' }}>
                                <div class="w-11 h-6 bg-gray-200 dark:bg-dark-600 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-red-600 transition-colors"></div>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-6 mt-4 border-t border-gray-200 dark:border-dark-700">
                    <a href="{{ route('dashboard') }}" class="px-6 py-2.5 rounded-lg border border-gray-300 dark:border-dark-600 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-dark-700 hover:text-gray-900 dark:hover:text-white transition text-center text-sm font-bold">Batal</a>
                    <button type="submit" class="px-6 py-2.5 rounded-lg bg-primary-600 hover:bg-primary-500 text-white text-sm font-bold shadow-lg shadow-primary-500/20 transition flex items-center gap-2">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan
                    </button>
                </div>

            </div>
        </div>
    </form>
</div>
@endsection