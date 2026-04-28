<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SensorData; // Pastikan nama model Anda benar

class SensorController extends Controller
{
    public function store(Request $request)
    {
        // Simpan data ke database
        $data = SensorData::create([
            'temperature' => $request->temperature,
            'humidity' => $request->humidity,
            'soil_moisture' => $request->soil_moisture,
            'soil_ph' => $request->soil_ph,
            'light_intensity' => $request->light_intensity,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Data berhasil disimpan',
            'data' => $data
        ], 201);
    }
}