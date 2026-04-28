<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    protected $fillable = ['license_plate', 'model', 'driver_name', 'device_token', 'mobile_number'];

    public function locationHistory()
    {
        return $this->hasMany(LocationHistory::class);
    }
    
    public function latestLocation()
    {
        return $this->hasOne(LocationHistory::class)->latestOfMany();
    }
}
