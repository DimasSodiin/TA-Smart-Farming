@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">

    <div class="mb-8 flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-white tracking-tight">Monitoring Cropfield Water Tank</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Real-time sensor data overview & control.</p>
        </div>
        
        <div id="sensor-status-indicator" class="w-full sm:w-auto bg-white dark:bg-dark-800 border border-gray-200 dark:border-dark-700 text-gray-700 dark:text-white px-4 py-2.5 rounded-lg text-sm shadow-sm flex items-center justify-center gap-2 transition-colors duration-300">
            @if($isOffline)
                <span class="relative flex h-3 w-3">
                  <span class="relative inline-flex rounded-full h-3 w-3 bg-red-500"></span>
                </span>
                <span class="font-bold text-red-500">Sensor Terputus</span>
            @else
                <span class="relative flex h-3 w-3">
                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                  <span class="relative inline-flex rounded-full h-3 w-3 bg-green-500"></span>
                </span>
                <span class="font-bold text-green-600 dark:text-green-400">Sensor Aktif</span>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 mb-6">

        <div class="bg-white dark:bg-dark-800 p-5 rounded-xl border border-gray-200 dark:border-dark-700 lg:col-span-3 shadow-lg relative flex flex-col">
            <div class="flex flex-col sm:flex-row justify-between mb-4 gap-2">
                <div>
                    <h3 class="font-semibold text-gray-800 dark:text-gray-200">Grafik Suhu & Kelembaban Udara</h3>
                    <p class="text-xs text-gray-500">15 Data Terakhir</p>
                </div>
                <div class="flex gap-4 text-xs items-center">
                    <span class="flex items-center gap-2 text-gray-600 dark:text-gray-400"><span class="w-2.5 h-2.5 rounded-full bg-primary-500"></span> Suhu</span>
                    <span class="flex items-center gap-2 text-gray-600 dark:text-gray-400"><span class="w-2.5 h-2.5 rounded-full bg-blue-500"></span> Kelembaban</span>
                </div>
            </div>
            <div id="tempHumChart" class="w-full h-[300px]"></div>
        </div>

        <div class="bg-white dark:bg-dark-800 p-5 rounded-xl border border-gray-200 dark:border-dark-700 lg:col-span-1 shadow-lg flex flex-col justify-between min-h-[350px] lg:min-h-0">
            <div class="mb-2">
                <h3 class="font-semibold text-gray-800 dark:text-gray-200">Kelembaban Tanah</h3>
            </div>
            
            <div class="relative flex-1 flex items-center justify-center">
                <div id="soilChart" class="w-full flex justify-center"></div>
            </div>
            
            <div class="text-center mt-[-10px] pb-2" id="soil-status-container">
                <p class="text-sm text-gray-500 dark:text-gray-400">Status Irigasi</p>
                @if(($latest->soil_moisture ?? 0) < 40)
                    <p class="text-red-500 font-bold text-lg flex items-center justify-center gap-1">
                        <i class="fa-solid fa-droplet-slash"></i> Kritis (Kering)
                    </p>
                @else
                    <p class="text-primary-600 dark:text-primary-500 font-bold text-lg flex items-center justify-center gap-1">
                        <i class="fa-solid fa-circle-check"></i> Optimal
                    </p>
                @endif
            </div>
        </div>

    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

        <div class="bg-white dark:bg-dark-800 p-5 rounded-xl border border-gray-200 dark:border-dark-700 shadow-lg flex items-center justify-between h-[160px] group hover:border-gray-300 dark:hover:border-dark-600 transition">
            <div>
                <p class="text-gray-500 dark:text-gray-400 text-xs uppercase tracking-wider font-semibold">pH Tanah</p>
                <h4 id="text-ph-val" class="text-3xl font-bold text-gray-900 dark:text-white mt-2">{{ number_format($latest->soil_ph ?? 0, 1) }}</h4>
                <p id="text-ph-status" class="text-xs text-yellow-600 dark:text-yellow-500 mt-2 flex items-center gap-1 font-bold">
                    <i class="fa-solid fa-circle text-[8px]"></i> 
                    {{ ($latest->soil_ph ?? 0) < 6 ? 'Asam' : (($latest->soil_ph ?? 0) > 8 ? 'Basa' : 'Netral') }}
                </p>
            </div>
            <div class="relative w-32 h-32 flex items-center justify-center -mr-4">
                 <div id="phChart"></div>
            </div>
        </div>

        <div class="bg-white dark:bg-dark-800 p-5 rounded-xl border border-gray-200 dark:border-dark-700 shadow-lg flex items-center justify-between h-[160px] group hover:border-gray-300 dark:hover:border-dark-600 transition">
            <div>
                <p class="text-gray-500 dark:text-gray-400 text-xs uppercase tracking-wider font-semibold">Intensitas Cahaya</p>
                <h4 id="text-lux-val" class="text-3xl font-bold text-gray-900 dark:text-white mt-2">{{ number_format($latest->light_intensity ?? 0) }} <span class="text-sm font-normal text-gray-500">%</span></h4>
                <p class="text-xs text-green-600 dark:text-green-400 mt-2 flex items-center gap-1">
                    <i class="fa-solid fa-tower-broadcast"></i> Live Data
                </p>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-yellow-100 dark:bg-yellow-500/10 flex items-center justify-center text-yellow-600 dark:text-yellow-500 group-hover:scale-110 transition">
                <i class="fa-regular fa-sun text-3xl"></i>
            </div>
        </div>

        <div class="bg-white dark:bg-dark-800 p-5 rounded-xl border border-gray-200 dark:border-dark-700 shadow-lg flex items-center justify-between h-[160px] group hover:border-gray-300 dark:hover:border-dark-600 transition sm:col-span-2 lg:col-span-1">
            <div>
                <p class="text-gray-500 dark:text-gray-400 text-xs uppercase tracking-wider font-semibold">Suhu Saat Ini</p>
                <h4 id="text-temp-val" class="text-3xl font-bold text-gray-900 dark:text-white mt-2">{{ number_format($latest->temperature ?? 0, 1) }}°C</h4>
                <p id="text-temp-status" class="text-xs mt-2 flex items-center gap-1 {{ ($latest->temperature ?? 0) > 32 ? 'text-red-500' : 'text-blue-500' }}">
                    <i class="fa-solid fa-fire"></i> {{ ($latest->temperature ?? 0) > 32 ? 'Panas' : 'Normal' }}
                </p>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-red-100 dark:bg-red-500/10 flex items-center justify-center text-red-600 dark:text-red-500 group-hover:scale-110 transition">
                <i class="fa-solid fa-temperature-three-quarters text-3xl"></i>
            </div>
        </div>

    </div>

</div>

<script>
    const isDark = document.documentElement.classList.contains('dark');
    const colorText = isDark ? '#9ca3af' : '#4b5563'; 
    const colorGrid = isDark ? '#2d2d2d' : '#e5e7eb'; 
    const colorTrack = isDark ? '#333' : '#f3f4f6';   

    // --- INISIALISASI GRAFIK AWAL ---
    var optionsLine = {
        series: [
            { name: 'Suhu (°C)', data: @json($temperatures ?? []) },
            { name: 'Kelembaban (%)', data: @json($humidities ?? []) }
        ],
        chart: { 
            height: 300, type: 'area', toolbar: { show: false }, background: 'transparent', parentHeightOffset: 0,
            animations: { enabled: true, easing: 'linear', dynamicAnimation: { speed: 1000 } }
        },
        colors: ['#22c55e', '#3b82f6'], dataLabels: { enabled: false }, stroke: { curve: 'smooth', width: 3 },
        markers: {
            size: 5, colors: isDark ? ['#1f2937'] : ['#ffffff'], strokeColors: ['#22c55e', '#3b82f6'], strokeWidth: 2, hover: { size: 7 } 
        },
        fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.4, opacityTo: 0.05, stops: [0, 90, 100] } },
        xaxis: { categories: @json($times ?? []), labels: { style: { colors: colorText } }, axisBorder: { show: false }, axisTicks: { show: false } },
        yaxis: { labels: { style: { colors: colorText } } }, grid: { borderColor: colorGrid, strokeDashArray: 4, show: true },
        theme: { mode: isDark ? 'dark' : 'light' }, tooltip: { theme: isDark ? 'dark' : 'light' }
    };
    var chartLine = new ApexCharts(document.querySelector("#tempHumChart"), optionsLine);
    chartLine.render();

    var optionsSoil = {
        series: [{{ $latest->soil_moisture ?? 0 }}], 
        chart: { type: 'radialBar', height: 280, fontFamily: 'sans-serif' },
        plotOptions: {
            radialBar: {
                startAngle: -135, endAngle: 135, hollow: { margin: 15, size: '60%', background: 'transparent' }, track: { background: colorTrack, strokeWidth: '100%', margin: 15 },
                dataLabels: { show: true, name: { offsetY: -10, show: true, color: colorText, fontSize: '14px' }, value: { offsetY: 5, color: isDark ? '#fff' : '#111827', fontSize: '30px', show: true, fontWeight: 'bold' } }
            }
        },
        fill: { type: 'gradient', gradient: { shade: 'dark', type: 'horizontal', gradientToColors: ['#22c55e'], stops: [0, 100] } },
        stroke: { lineCap: 'round' }, labels: ['Kelembaban'], colors: ['#16a34a']
    };
    var chartSoil = new ApexCharts(document.querySelector("#soilChart"), optionsSoil);
    chartSoil.render();

    const phPercentage = ({{ $latest->soil_ph ?? 0 }} / 14) * 100;
    var optionsPh = {
        series: [phPercentage], 
        chart: { height: 140, width: 120, type: 'radialBar' }, 
        plotOptions: { radialBar: { hollow: { size: '40%', background: 'transparent'}, track: { background: colorTrack, strokeWidth: '10px' }, dataLabels: { show: false } } },
        colors: ['#eab308'], stroke: { lineCap: 'round' }
    };
    var chartPh = new ApexCharts(document.querySelector("#phChart"), optionsPh);
    chartPh.render();


    // --- AJAX POLLING (MENGAMBIL DATA BARU SETIAP 10 DETIK) ---
    function fetchRealtimeData() {
        fetch('{{ route("dashboard.data") }}')
            .then(response => response.json())
            .then(data => {
                const latest = data.latest;
                
                // 1. UPDATE INDIKATOR STATUS SENSOR
                const indicator = document.getElementById('sensor-status-indicator');
                if (data.is_offline) {
                    indicator.innerHTML = `
                        <span class="relative flex h-3 w-3">
                          <span class="relative inline-flex rounded-full h-3 w-3 bg-red-500"></span>
                        </span>
                        <span class="font-bold text-red-500">Sensor Terputus</span>
                    `;
                } else {
                    indicator.innerHTML = `
                        <span class="relative flex h-3 w-3">
                          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                          <span class="relative inline-flex rounded-full h-3 w-3 bg-green-500"></span>
                        </span>
                        <span class="font-bold text-green-600 dark:text-green-400">Sensor Aktif</span>
                    `;
                }

                // 2. UPDATE TEKS & INDIKATOR WIDGET LAINNYA
                document.getElementById('text-ph-val').innerText = parseFloat(latest.soil_ph).toFixed(1);
                let phStatusHtml = '';
                if(latest.soil_ph < 6) phStatusHtml = '<i class="fa-solid fa-circle text-[8px]"></i> Asam';
                else if(latest.soil_ph > 8) phStatusHtml = '<i class="fa-solid fa-circle text-[8px]"></i> Basa';
                else phStatusHtml = '<i class="fa-solid fa-circle text-[8px]"></i> Netral';
                document.getElementById('text-ph-status').innerHTML = phStatusHtml;

                document.getElementById('text-lux-val').innerHTML = parseFloat(latest.light_intensity).toFixed(0) + ' <span class="text-sm font-normal text-gray-500">%</span>';

                document.getElementById('text-temp-val').innerText = parseFloat(latest.temperature).toFixed(1) + '°C';
                const tempStatusEl = document.getElementById('text-temp-status');
                if (latest.temperature > 32) {
                    tempStatusEl.className = 'text-xs mt-2 flex items-center gap-1 text-red-500';
                    tempStatusEl.innerHTML = '<i class="fa-solid fa-fire"></i> Panas';
                } else {
                    tempStatusEl.className = 'text-xs mt-2 flex items-center gap-1 text-blue-500';
                    tempStatusEl.innerHTML = '<i class="fa-solid fa-fire"></i> Normal';
                }

                const soilContainer = document.getElementById('soil-status-container');
                if (latest.soil_moisture < 40) {
                    soilContainer.innerHTML = '<p class="text-sm text-gray-500 dark:text-gray-400">Status Irigasi</p><p class="text-red-500 font-bold text-lg flex items-center justify-center gap-1"><i class="fa-solid fa-droplet-slash"></i> Kritis (Kering)</p>';
                } else {
                    soilContainer.innerHTML = '<p class="text-sm text-gray-500 dark:text-gray-400">Status Irigasi</p><p class="text-primary-600 dark:text-primary-500 font-bold text-lg flex items-center justify-center gap-1"><i class="fa-solid fa-circle-check"></i> Optimal</p>';
                }

                // 3. UPDATE GRAFIK APEXCHARTS
                chartLine.updateOptions({
                    xaxis: { categories: data.chart.times },
                    series: [
                        { name: 'Suhu (°C)', data: data.chart.temperatures },
                        { name: 'Kelembaban (%)', data: data.chart.humidities }
                    ]
                });

                chartSoil.updateSeries([latest.soil_moisture]);
                const newPhPercentage = (latest.soil_ph / 14) * 100;
                chartPh.updateSeries([newPhPercentage]);
            })
            .catch(error => console.error('Gagal mengambil data realtime:', error));
    }

    setInterval(fetchRealtimeData, 10000);
</script>
@endsection