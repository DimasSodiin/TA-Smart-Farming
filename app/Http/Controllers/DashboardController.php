<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SensorData;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon; // Wajib ditambahkan

class DashboardController extends Controller
{
    // Helper untuk memformat data grafik agar DRY (Don't Repeat Yourself)
    private function formatChartData($chartData)
    {
        return [
            'temperatures' => $chartData->pluck('temperature')->map(fn($v) => (float)$v),
            'humidities' => $chartData->pluck('humidity')->map(fn($v) => (float)$v),
            'times' => $chartData->pluck('created_at')->map(fn($t) => $t->format('H:i:s')),
        ];
    }

    // ==========================================
    // 1. HALAMAN UTAMA DASHBOARD
    // ==========================================
    public function index()
    {
        $latest = SensorData::latest()->first();
        
        // Logika Status Offline (60 detik)
        $isOffline = true;
        if ($latest) {
            $isOffline = Carbon::parse($latest->created_at)->diffInSeconds(now()) > 60;
        } else {
            // Dummy data agar Blade tidak error saat database benar-benar kosong
            $latest = (object) [
                'temperature' => 0, 'humidity' => 0, 'soil_moisture' => 0, 
                'soil_ph' => 0, 'light_intensity' => 0, 'created_at' => now()
            ];
        }

        $chartRaw = SensorData::latest()->take(15)->get()->reverse();
        $chart = $this->formatChartData($chartRaw);

        return view('dashboard', [
            'latest' => $latest,
            'temperatures' => $chart['temperatures'],
            'humidities' => $chart['humidities'],
            'times' => $chart['times'],
            'isOffline' => $isOffline
        ]);
    }

    // ==========================================
    // 2. ENDPOINT AJAX UNTUK REAL-TIME GRAFIK
    // ==========================================
    public function data()
    {
        $latest = SensorData::latest()->first();
        
        $isOffline = true;
        if ($latest) {
            $isOffline = Carbon::parse($latest->created_at)->diffInSeconds(now()) > 60;
        }

        $chartRaw = SensorData::latest()->take(15)->get()->reverse();
        $chart = $this->formatChartData($chartRaw);

        return response()->json([
            'latest' => $latest ?? [
                'temperature' => 0, 'humidity' => 0, 'soil_moisture' => 0, 
                'soil_ph' => 0, 'light_intensity' => 0
            ],
            'is_offline' => $isOffline,
            'chart' => $chart
        ]);
    }

    // ==========================================
    // 3. HALAMAN AI SMART ANALYSIS (GEMINI)
    // ==========================================
    public function analytic(Request $request)
    {
        $latest = SensorData::latest()->first();
        $analysis = null;

        if ($latest) {
            $apiKey = env('GEMINI_API_KEY');
            
            if (!empty($apiKey)) {
                if ($request->has('refresh')) {
                    Cache::forget('gemini_smart_analysis');
                }

                $analysis = Cache::remember('gemini_smart_analysis', now()->addMinutes(15), function () use ($latest, $apiKey) {
                    $prompt = "Kamu adalah ahli pertanian cerdas. Analisis data lahan ini: Suhu {$latest->temperature}°C, Kelembaban Udara {$latest->humidity}%, Kelembaban Tanah {$latest->soil_moisture}%, pH Tanah {$latest->soil_ph}, Intensitas Cahaya {$latest->light_intensity} Lux. 
                    Buatlah analisis singkat dalam format JSON persis seperti ini tanpa ada tambahan teks atau backtick markdown:
                    {
                        \"status\": \"OPTIMAL / WARNING / CRITICAL\",
                        \"warna_status\": \"primary / yellow / red\",
                        \"ringkasan\": \"Ringkasan kondisi.\",
                        \"kelembaban_tanah_teks\": \"Analisis tanah.\",
                        \"ph_tanah_teks\": \"Analisis pH.\",
                        \"suhu_udara_teks\": \"Analisis suhu.\",
                        \"cahaya_teks\": \"Analisis cahaya.\",
                        \"rekomendasi_1_judul\": \"Aksi 1\",
                        \"rekomendasi_1_teks\": \"Penjelasan 1\",
                        \"rekomendasi_2_judul\": \"Aksi 2\",
                        \"rekomendasi_2_teks\": \"Penjelasan 2\"
                    }";

                    try {
                        // Menggunakan model flash terbaru
                        $response = Http::withoutVerifying()->post("https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key={$apiKey}", [
                            'contents' => [['parts' => [['text' => $prompt]]]]
                        ]);

                        if ($response->successful()) {
                            $rawText = $response->json('candidates.0.content.parts.0.text');
                            $cleanJson = str_replace(['```json', '```'], '', $rawText); 
                            return json_decode(trim($cleanJson), true);
                        }
                    } catch (\Exception $e) {
                        return null;
                    }
                    return null;
                });
            }
        }

        return view('analytic', compact('analysis', 'latest'));
    }

    // ==========================================
    // 4. HALAMAN LOGS SENSOR (HISTORY)
    // ==========================================
    public function logs(Request $request)
    {
        $query = SensorData::query();

        // Pencarian
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where('temperature', 'like', "%$s%")
                  ->orWhere('humidity', 'like', "%$s%")
                  ->orWhere('soil_moisture', 'like', "%$s%")
                  ->orWhere('soil_ph', 'like', "%$s%");
        }

        // Filter Waktu
        if ($request->filled('filter')) {
            match($request->filter) {
                'today' => $query->whereDate('created_at', today()),
                'yesterday' => $query->whereDate('created_at', today()->subDay()),
                'week' => $query->where('created_at', '>=', now()->subDays(7)),
                'month' => $query->whereMonth('created_at', date('m'))->whereYear('created_at', date('Y')),
                default => null
            };
        }

        $logs = $query->orderBy($request->input('sort_by', 'created_at'), $request->input('sort_direction', 'desc'))
                      ->paginate(10)
                      ->withQueryString();

        return view('logs', compact('logs'));
    }

    // ==========================================
    // 5. FITUR EXPORT DATA KE CSV
    // ==========================================
    public function export(Request $request)
    {
        $logs = SensorData::orderBy('created_at', 'desc')->get();
        $filename = "FieldMonitor_Logs_" . now()->format('Ymd_His') . ".csv";

        $callback = function() use($logs) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Waktu', 'Suhu (C)', 'Kelembaban Udara (%)', 'Kelembaban Tanah (%)', 'pH Tanah', 'Cahaya (Lux)']);

            foreach ($logs as $log) {
                fputcsv($file, [
                    $log->created_at->format('Y-m-d H:i:s'),
                    $log->temperature, $log->humidity, $log->soil_moisture, $log->soil_ph, $log->light_intensity
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename"
        ]);
    }
}