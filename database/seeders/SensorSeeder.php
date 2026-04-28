<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\SensorData;

class SensorSeeder extends Seeder
{
    public function run()
    {
        // Buat 50 data dummy
        for ($i = 0; $i < 100; $i++) {
            SensorData::create([
                'temperature' => rand(250, 320) / 10, // 25.0 - 32.0
                'humidity' => rand(50, 80),
                'soil_moisture' => rand(40, 90),
                'soil_ph' => rand(60, 75) / 10, // 6.0 - 7.5
                'light_intensity' => rand(1000, 5000),
                'created_at' => now()->subMinutes((50 - $i) * 10) // Data mundur per 10 menit
            ]);
        }
    }
}