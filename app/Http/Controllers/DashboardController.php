<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SensorData;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class DashboardController extends Controller
{
    private function checkOfflineStatus($latest)
    {
        if (!$latest || !isset($latest->created_at)) return true;
        return Carbon::parse($latest->created_at)->diffInSeconds(now()) > 60;
    }

    private function formatChartData($chartData)
    {
        return [
            'temperatures' => $chartData->pluck('temperature')->map(fn($v) => (float)$v),
            'humidities' => $chartData->pluck('humidity')->map(fn($v) => (float)$v),
            'times' => $chartData->pluck('created_at')->map(fn($t) => $t->format('H:i:s')),
        ];
    }

    public function index()
    {
        $latest = SensorData::latest()->first() ?? (object) [
            'temperature' => 0, 'humidity' => 0, 'soil_moisture' => 0, 
            'soil_ph' => 0, 'light_intensity' => 0, 'created_at' => now()
        ];
        
        $isOffline = $this->checkOfflineStatus($latest);
        $chartRaw = SensorData::latest()->take(15)->get()->reverse();
        $chart = $this->formatChartData($chartRaw);

        return view('dashboard', [
            'latest' => $latest,
            'isOffline' => $isOffline,
            'temperatures' => $chart['temperatures'],
            'humidities' => $chart['humidities'],
            'times' => $chart['times'],
        ]);
    }

    public function data()
    {
        $latest = SensorData::latest()->first();
        $chartRaw = SensorData::latest()->take(15)->get()->reverse();

        return response()->json([
            'latest' => $latest ?? [
                'temperature' => 0, 'humidity' => 0, 'soil_moisture' => 0, 
                'soil_ph' => 0, 'light_intensity' => 0
            ],
            'is_offline' => $this->checkOfflineStatus($latest),
            'chart' => $this->formatChartData($chartRaw)
        ]);
    }

    public function analytic(Request $request)
    {
        $latest = SensorData::latest()->first();
        $analysis = null;

        if ($latest) {
            $apiKey = env('GEMINI_API_KEY');
            $baseUrl = env('GEMINI_PROXY_URL', 'https://generativelanguage.googleapis.com');
            $cacheKey = 'gemini_smart_analysis_final';

            if ($request->has('refresh')) {
                Cache::forget($cacheKey);
            }

            $analysis = Cache::remember($cacheKey, now()->addMinutes(30), function () use ($latest, $apiKey, $baseUrl) {
                if (empty($apiKey)) return ['error' => 'API Key belum diatur.'];

                // Gunakan v1beta untuk Gemini 2.5 Flash
                $url = "{$baseUrl}/v1beta/models/gemini-1.5-flash:generateContent?key={$apiKey}";

                $prompt = "Analisis data sensor pertanian cabai rawit: Suhu {$latest->temperature}°C, Kelembaban Udara {$latest->humidity}%, Kelembaban Tanah {$latest->soil_moisture}%, pH Tanah {$latest->soil_ph}, Cahaya {$latest->light_intensity} Lux.";

                try {
                    $response = Http::withoutVerifying()->post($url, [
                        'contents' => [
                            ['parts' => [['text' => $prompt]]]
                        ],
                        'generationConfig' => [
                            'response_mime_type' => 'application/json',
                            'response_schema' => [
                                'type' => 'object',
                                'properties' => [
                                    'status' => ['type' => 'string'],
                                    'warna_status' => ['type' => 'string'],
                                    'ringkasan' => ['type' => 'string'],
                                    'kelembaban_tanah_teks' => ['type' => 'string'],
                                    'ph_tanah_teks' => ['type' => 'string'],
                                    'suhu_udara_teks' => ['type' => 'string'],
                                    'cahaya_teks' => ['type' => 'string'],
                                    'rekomendasi_1_judul' => ['type' => 'string'],
                                    'rekomendasi_1_teks' => ['type' => 'string'],
                                    'rekomendasi_2_judul' => ['type' => 'string'],
                                    'rekomendasi_2_teks' => ['type' => 'string'],
                                ]
                            ]
                        ]
                    ]);

                    if ($response->successful()) {
                        $rawText = $response->json('candidates.0.content.parts.0.text');
                        return json_decode($rawText, true);
                    }

                    return ['error' => 'Gagal memuat analisis.'];
                } catch (\Exception $e) {
                    return ['error' => $e->getMessage()];
                }
            });
        }

        return view('analytic', compact('analysis', 'latest'));
    }

    public function logs(Request $request)
    {
        $query = SensorData::query();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function($q) use ($s) {
                $q->where('temperature', 'like', "%$s%")
                  ->orWhere('humidity', 'like', "%$s%")
                  ->orWhere('soil_moisture', 'like', "%$s%")
                  ->orWhere('soil_ph', 'like', "%$s%");
            });
        }

        if ($request->filled('filter')) {
            match($request->filter) {
                'today' => $query->whereDate('created_at', today()),
                'yesterday' => $query->whereDate('created_at', today()->subDay()),
                'week' => $query->where('created_at', '>=', now()->subDays(7)),
                'month' => $query->whereMonth('created_at', date('m'))->whereYear('created_at', date('Y')),
                default => null
            };
        }

        $logs = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();
        return view('logs', compact('logs'));
    }

    public function export()
    {
        $logs = SensorData::orderBy('created_at', 'desc')->get();
        $filename = "Monitoring_Lahan_" . now()->format('Ymd_His') . ".csv";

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
