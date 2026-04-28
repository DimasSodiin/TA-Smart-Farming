<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    public function run()
    {
        $defaults = [
            // Config Suhu
            'temp_warning' => '32',
            'temp_critical' => '35',
            // Config Tanah
            'soil_warning' => '50',
            'soil_critical' => '30',
            // Config System
            'email_notify' => '1',
            'maintenance_mode' => '0',
        ];

        foreach ($defaults as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}