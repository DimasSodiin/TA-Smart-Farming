<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SensorData extends Model
{
    use HasFactory;

    protected $table = 'sensor_data';

    // Izinkan kolom-kolom ini diisi
    protected $fillable = [
        'temperature',
        'humidity',
        'soil_moisture',
        'soil_ph',
        'light_intensity'
    ];
}