@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    
    <div class="mb-8 flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-white tracking-tight">
                AI Smart Analysis
            </h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Laporan cerdas kondisi lahan berbasis data sensor realtime.</p>
        </div>
        
        <button onclick="window.location.href='?refresh=true'" class="w-full sm:w-auto bg-white dark:bg-dark-800 border border-gray-200 dark:border-dark-700 hover:bg-gray-50 dark:hover:bg-dark-700 text-gray-700 dark:text-white px-4 py-2.5 rounded-lg text-sm transition shadow-sm flex items-center justify-center gap-2 cursor-pointer">
            <i class="fa-solid fa-rotate-right"></i> Refresh Analisis
        </button>
    </div>

    @if(!$analysis)
        <div class="bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/20 p-6 rounded-xl text-center">
            <i class="fa-solid fa-robot text-4xl text-red-400 mb-3"></i>
            <h3 class="text-lg font-bold text-red-600 dark:text-red-400">Gagal Memuat Analisis AI</h3>
            <p class="text-sm text-red-500 mt-1">Pastikan GEMINI_API_KEY sudah diatur di file .env dan laptop terkoneksi internet.</p>
        </div>
    @else
        <div class="flex flex-col gap-6">

            <div class="bg-white dark:bg-dark-800 rounded-xl border border-gray-200 dark:border-dark-700 shadow-lg overflow-hidden">
                <div class="p-6"> 
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-4 gap-3">
                        <h2 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                            <i class="fa-solid fa-wand-magic-sparkles text-primary-500"></i> Ringkasan Eksekutif
                        </h2>
                        
                        <span class="bg-{{ $analysis['warna_status'] ?? 'primary' }}-500/10 text-{{ $analysis['warna_status'] ?? 'primary' }}-600 dark:text-{{ $analysis['warna_status'] ?? 'primary' }}-500 text-xs font-bold px-3 py-1 rounded border border-{{ $analysis['warna_status'] ?? 'primary' }}-500/20 self-start sm:self-auto">
                            STATUS: {{ $analysis['status'] ?? 'TIDAK DIKETAHUI' }}
                        </span>
                    </div>
                    
                    <p class="text-gray-600 dark:text-gray-300 leading-relaxed text-sm text-justify sm:text-left">
                        {{ $analysis['ringkasan'] ?? 'Menunggu analisis...' }}
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <div class="bg-white dark:bg-dark-800 rounded-xl border border-gray-200 dark:border-dark-700 shadow-lg p-6 hover:border-gray-300 dark:hover:border-dark-600 transition duration-300">
                    <div class="mb-4 pb-3 border-b border-gray-100 dark:border-dark-700">
                        <h3 class="font-bold text-gray-800 dark:text-gray-200 text-sm uppercase tracking-wide">Kondisi Tanah</h3>
                    </div>
                    <div class="space-y-4">
                        <div class="bg-gray-50 dark:bg-dark-900/50 p-3 rounded-lg border border-gray-100 dark:border-dark-700/50">
                            <strong class="text-gray-900 dark:text-white block text-sm mb-1"><i class="fa-solid fa-droplet text-blue-500 mr-2"></i>Tingkat Kelembaban ({{ $latest->soil_moisture }}%)</strong>
                            <p class="text-xs text-gray-600 dark:text-gray-400 leading-relaxed">{{ $analysis['kelembaban_tanah_teks'] ?? '-' }}</p>
                        </div>
                        <div class="bg-gray-50 dark:bg-dark-900/50 p-3 rounded-lg border border-gray-100 dark:border-dark-700/50">
                            <strong class="text-gray-900 dark:text-white block text-sm mb-1"><i class="fa-solid fa-flask text-green-500 mr-2"></i>Kadar pH ({{ number_format($latest->soil_ph, 1) }})</strong>
                            <p class="text-xs text-gray-600 dark:text-gray-400 leading-relaxed">{{ $analysis['ph_tanah_teks'] ?? '-' }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-dark-800 rounded-xl border border-gray-200 dark:border-dark-700 shadow-lg p-6 hover:border-gray-300 dark:hover:border-dark-600 transition duration-300">
                    <div class="mb-4 pb-3 border-b border-gray-100 dark:border-dark-700">
                        <h3 class="font-bold text-gray-800 dark:text-gray-200 text-sm uppercase tracking-wide">Mikroklimat</h3>
                    </div>
                    <div class="space-y-4">
                        <div class="bg-gray-50 dark:bg-dark-900/50 p-3 rounded-lg border border-gray-100 dark:border-dark-700/50">
                            <strong class="text-gray-900 dark:text-white block text-sm mb-1"><i class="fa-solid fa-temperature-half text-red-500 mr-2"></i>Suhu & Kelembaban ({{ number_format($latest->temperature, 1) }}°C / {{ $latest->humidity }}%)</strong>
                            <p class="text-xs text-gray-600 dark:text-gray-400 leading-relaxed">{{ $analysis['suhu_udara_teks'] ?? '-' }}</p>
                        </div>
                        <div class="bg-gray-50 dark:bg-dark-900/50 p-3 rounded-lg border border-gray-100 dark:border-dark-700/50">
                            <strong class="text-gray-900 dark:text-white block text-sm mb-1"><i class="fa-regular fa-sun text-yellow-500 dark:text-yellow-400 mr-2"></i>Intensitas Cahaya ({{ number_format($latest->light_intensity) }} Lux)</strong>
                            <p class="text-xs text-gray-600 dark:text-gray-400 leading-relaxed">{{ $analysis['cahaya_teks'] ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-dark-800 rounded-xl border border-gray-200 dark:border-dark-700 shadow-lg p-6">
                <h3 class="text-gray-900 dark:text-white font-bold mb-4 flex items-center gap-2">
                    <i class="fa-regular fa-lightbulb text-yellow-500"></i> Rekomendasi Sistem AI
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="flex items-start gap-4 bg-gray-50 dark:bg-dark-900 p-4 rounded-lg border border-gray-200 dark:border-dark-700 hover:border-primary-500/50 transition">
                        <i class="fa-solid fa-circle-arrow-right text-primary-500 mt-1 text-lg"></i>
                        <div>
                            <h4 class="text-gray-800 dark:text-gray-200 text-sm font-bold">{{ $analysis['rekomendasi_1_judul'] ?? 'Menunggu data...' }}</h4>
                            <p class="text-xs text-gray-600 dark:text-gray-500 mt-1 leading-relaxed">{{ $analysis['rekomendasi_1_teks'] ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 bg-gray-50 dark:bg-dark-900 p-4 rounded-lg border border-gray-200 dark:border-dark-700 hover:border-primary-500/50 transition">
                        <i class="fa-solid fa-circle-arrow-right text-primary-500 mt-1 text-lg"></i>
                        <div>
                            <h4 class="text-gray-800 dark:text-gray-200 text-sm font-bold">{{ $analysis['rekomendasi_2_judul'] ?? 'Menunggu data...' }}</h4>
                            <p class="text-xs text-gray-600 dark:text-gray-500 mt-1 leading-relaxed">{{ $analysis['rekomendasi_2_teks'] ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-4 pb-10">
                 <p class="text-xs text-gray-500 dark:text-gray-600">
                    Analysis generated by Gemini 1.5 Flash AI Model • Last update: {{ now()->format('H:i:s') }}
                </p>
            </div>

        </div>
    @endif
</div>
@endsection