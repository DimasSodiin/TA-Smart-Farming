@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 pb-20">

    <div class="flex flex-col xl:flex-row xl:items-end xl:justify-between mb-8 gap-6">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-white tracking-tight">Sensor History</h1>
            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Rekaman lengkap aktivitas sensor.</p>
        </div>

        <div class="flex flex-col sm:flex-row gap-3 w-full xl:w-auto sm:items-center">
            <form action="{{ route('logs') }}" method="GET" class="w-full sm:w-auto">
                <input type="hidden" name="search" value="{{ request('search') }}">
                <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                <input type="hidden" name="sort_direction" value="{{ request('sort_direction') }}">

                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fa-regular fa-calendar text-gray-400"></i>
                    </div>
                    <select name="filter" onchange="this.form.submit()" 
                        class="h-10 pl-10 w-full sm:w-48 bg-white dark:bg-dark-800 border border-gray-300 dark:border-dark-600 text-gray-700 dark:text-white text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block py-2 cursor-pointer appearance-none shadow-sm hover:border-gray-400 dark:hover:border-gray-500 transition">
                        <option value="" {{ request('filter') == '' ? 'selected' : '' }}>Semua Waktu</option>
                        <option value="today" {{ request('filter') == 'today' ? 'selected' : '' }}>Hari Ini</option>
                        <option value="yesterday" {{ request('filter') == 'yesterday' ? 'selected' : '' }}>Kemarin</option>
                        <option value="week" {{ request('filter') == 'week' ? 'selected' : '' }}>7 Hari Terakhir</option>
                        <option value="month" {{ request('filter') == 'month' ? 'selected' : '' }}>Bulan Ini</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                        <i class="fa-solid fa-chevron-down text-xs text-gray-500"></i>
                    </div>
                </div>
            </form>

            <a href="{{ route('logs.export', request()->query()) }}" 
               class="h-10 bg-primary-600 hover:bg-primary-500 text-white border border-transparent px-5 rounded-lg text-sm font-bold transition flex items-center justify-center gap-2 shadow-md shadow-primary-500/20 whitespace-nowrap text-decoration-none">
                <i class="fa-solid fa-file-csv"></i> Export CSV
            </a>
        </div>
    </div>

    <div class="bg-white dark:bg-dark-800 rounded-xl border border-gray-200 dark:border-dark-700 shadow-xl mb-6 p-4 flex flex-col md:flex-row items-center justify-between gap-4">
        
        <div class="w-full md:w-96">
            <form action="{{ route('logs') }}" method="GET" class="flex items-center w-full bg-gray-50 dark:bg-dark-900 border border-gray-300 dark:border-dark-600 rounded-lg focus-within:ring-2 focus-within:ring-primary-500 focus-within:border-primary-500 overflow-hidden h-10">
                <input type="hidden" name="filter" value="{{ request('filter') }}">
                <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                <input type="hidden" name="sort_direction" value="{{ request('sort_direction') }}">

                <div class="pl-3 pr-2 flex items-center justify-center text-gray-400 dark:text-gray-500 bg-gray-50 dark:bg-dark-900 h-full">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </div>
                <input type="text" name="search" value="{{ request('search') }}"
                    class="w-full bg-gray-50 dark:bg-dark-900 border-none text-gray-900 dark:text-white text-sm focus:ring-0 placeholder-gray-500 h-full pr-3" 
                    placeholder="Cari suhu, kelembaban..."
                    style="box-shadow: none !important;"> 
            </form>
        </div>

        <div class="w-full md:w-auto overflow-x-auto">
            <div class="flex items-center gap-3 text-xs text-gray-500 dark:text-gray-400 bg-gray-50 dark:bg-dark-900 px-4 py-2 rounded-lg border border-gray-200 dark:border-dark-700 whitespace-nowrap min-w-max mx-auto md:mx-0 h-10">
                <div class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-primary-500"></span> Normal</div>
                <div class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-yellow-500"></span> Warning</div>
                <div class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-red-500"></span> Critical</div>
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-dark-800 border border-gray-200 dark:border-dark-700 rounded-xl shadow-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[900px]">
                <thead>
                    <tr class="bg-gray-50 dark:bg-dark-900 text-xs uppercase text-gray-500 dark:text-gray-400 border-b border-gray-200 dark:border-dark-700">
                        
                        @php
                            function sortLink($col, $label) {
                                $direction = request('sort_by') === $col && request('sort_direction') === 'asc' ? 'desc' : 'asc';
                                $icon = 'fa-sort';
                                if (request('sort_by') === $col) {
                                    $icon = request('sort_direction') === 'asc' ? 'fa-sort-up' : 'fa-sort-down';
                                }
                                $url = route('logs', array_merge(request()->query(), ['sort_by' => $col, 'sort_direction' => $direction]));
                                
                                return "<a href='{$url}' class='group flex items-center gap-1 hover:text-gray-900 dark:hover:text-white cursor-pointer select-none'>
                                            {$label} <i class='fa-solid {$icon} group-hover:text-primary-500 transition'></i>
                                        </a>";
                            }
                        @endphp

                        <th class="px-6 py-4 font-semibold tracking-wider">{!! sortLink('created_at', 'Timestamp') !!}</th>
                        <th class="px-6 py-4 font-semibold text-center">Status</th> 
                        <th class="px-6 py-4 font-semibold">{!! sortLink('temperature', 'Suhu') !!}</th>
                        <th class="px-6 py-4 font-semibold">{!! sortLink('humidity', 'Kelembaban') !!}</th>
                        <th class="px-6 py-4 font-semibold">{!! sortLink('soil_moisture', 'Tanah') !!}</th>
                        <th class="px-6 py-4 font-semibold">{!! sortLink('soil_ph', 'pH') !!}</th>
                        <th class="px-6 py-4 font-semibold text-right">{!! sortLink('light_intensity', 'Cahaya') !!}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-dark-700 text-sm">
                    @forelse($logs as $log)
                    <tr class="hover:bg-gray-50 dark:hover:bg-dark-700/50 transition duration-150 group">
                        
                        <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
                            <div class="flex items-center gap-3">
                                <div class="p-2 bg-gray-100 dark:bg-dark-700 rounded text-gray-500 dark:text-gray-400 group-hover:text-primary-600 dark:group-hover:text-white transition">
                                    <i class="fa-regular fa-clock"></i>
                                </div>
                                <div>
                                    <div class="font-bold text-gray-900 dark:text-white">{{ $log->created_at->format('H:i') }}</div>
                                    <div class="text-xs text-gray-500">{{ $log->created_at->format('d M Y') }}</div>
                                </div>
                            </div>
                        </td>
                        
                        <td class="px-6 py-4 text-center">
                            @php
                                $tempWarning  = $settings['temp_warning'] ?? 34;
                                $tempCritical = $settings['temp_critical'] ?? 36;
                                $soilWarning  = $settings['soil_warning'] ?? 40;
                                $soilCritical = $settings['soil_critical'] ?? 25;

                                $isCritical = ($log->soil_moisture <= $soilCritical) || ($log->temperature >= $tempCritical);
                                $isWarning  = ($log->soil_moisture <= $soilWarning) || ($log->temperature >= $tempWarning);
                            @endphp

                            @if($isCritical)
                                <span class="bg-red-100 dark:bg-red-500/10 text-red-600 dark:text-red-400 border border-red-200 dark:border-red-500/20 px-2 py-1 rounded text-xs font-bold uppercase">Critical</span>
                            @elseif($isWarning)
                                <span class="bg-yellow-100 dark:bg-yellow-500/10 text-yellow-600 dark:text-yellow-400 border border-yellow-200 dark:border-yellow-500/20 px-2 py-1 rounded text-xs font-bold uppercase">Warning</span>
                            @else
                                <span class="bg-primary-100 dark:bg-primary-500/10 text-primary-600 dark:text-primary-400 border border-primary-200 dark:border-primary-500/20 px-2 py-1 rounded text-xs font-bold uppercase">Normal</span>
                            @endif
                        </td>

                        <td class="px-6 py-4 font-mono text-gray-900 dark:text-white">{{ $log->temperature }}°C</td>
                        <td class="px-6 py-4 font-mono text-blue-600 dark:text-blue-400">{{ $log->humidity }}%</td>
                        <td class="px-6 py-4 align-middle">
                            <div class="w-32">
                                <div class="flex justify-between text-xs mb-1 text-gray-500 dark:text-gray-400">
                                    <span>{{ $log->soil_moisture }}%</span>
                                </div>
                                <div class="w-full bg-gray-200 dark:bg-dark-900 rounded-full h-1.5 border border-gray-300 dark:border-dark-600">
                                    <div class="bg-primary-500 h-full rounded-full" style="width: {{ $log->soil_moisture }}%"></div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="bg-gray-100 dark:bg-dark-900 text-gray-700 dark:text-gray-300 px-2 py-1 rounded border border-gray-300 dark:border-dark-600 text-xs">{{ $log->soil_ph }}</span>
                        </td>
                        <td class="px-6 py-4 text-right font-mono text-yellow-600 dark:text-yellow-500">{{ number_format($log->light_intensity) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                            <div class="flex flex-col items-center">
                                <i class="fa-solid fa-magnifying-glass text-4xl mb-3 opacity-30"></i>
                                <p class="text-lg font-medium text-gray-900 dark:text-white">Tidak ada data ditemukan</p>
                                <p class="text-sm">Coba kata kunci lain atau ubah filter tanggal.</p>
                                <a href="{{ route('logs') }}" class="mt-4 text-primary-600 dark:text-primary-500 hover:text-primary-500 text-sm font-bold underline">Reset Filter</a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-4 sm:px-6 py-4 border-t border-gray-200 dark:border-dark-700 bg-white dark:bg-dark-800 flex flex-col sm:flex-row items-center justify-between gap-4">
            <p class="text-sm text-gray-500 dark:text-gray-400 text-center sm:text-left">
                Menampilkan <span class="font-medium text-gray-900 dark:text-white">{{ $logs->firstItem() }}</span> - <span class="font-medium text-gray-900 dark:text-white">{{ $logs->lastItem() }}</span> dari <span class="font-medium text-gray-900 dark:text-white">{{ $logs->total() }}</span>
            </p>
            <div class="inline-flex rounded-md shadow-sm">
                @if ($logs->onFirstPage())
                    <span class="px-4 py-2 text-sm font-medium text-gray-400 dark:text-gray-500 bg-gray-100 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 rounded-l-lg cursor-not-allowed">
                        <i class="fa-solid fa-chevron-left mr-1"></i> Prev
                    </span>
                @else
                    <a href="{{ $logs->previousPageUrl() }}" class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-white bg-white dark:bg-dark-800 border border-gray-300 dark:border-dark-600 rounded-l-lg hover:bg-gray-50 dark:hover:bg-dark-700 hover:text-primary-600 dark:hover:text-primary-400 transition">
                        <i class="fa-solid fa-chevron-left mr-1"></i> Prev
                    </a>
                @endif
                @if ($logs->hasMorePages())
                    <a href="{{ $logs->nextPageUrl() }}" class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-white bg-white dark:bg-dark-800 border border-gray-300 dark:border-dark-600 border-l-0 rounded-r-lg hover:bg-gray-50 dark:hover:bg-dark-700 hover:text-primary-600 dark:hover:text-primary-400 transition">
                        Next <i class="fa-solid fa-chevron-right ml-1"></i>
                    </a>
                @else
                    <span class="px-4 py-2 text-sm font-medium text-gray-400 dark:text-gray-500 bg-gray-100 dark:bg-dark-900 border border-gray-200 dark:border-dark-600 border-l-0 rounded-r-lg cursor-not-allowed">
                        Next <i class="fa-solid fa-chevron-right ml-1"></i>
                    </span>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection