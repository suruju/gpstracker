<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    protected $fillable = ['license_plate', 'model', 'driver_name', 'device_token', 'mobile_number', 'user_id'];

    public function locationHistory()
    {
        return $this->hasMany(LocationHistory::class);
    }
    
    public function latestLocation()
    {
        return $this->hasOne(LocationHistory::class)->latestOfMany();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the mobile number - prefer driver's mobile number if vehicle has a driver
     */
    public function getMobileNumberAttribute($value)
    {
        // If we have a user_id, get the current driver's mobile number
        if ($this->user_id) {
            // Force fresh load of user relationship to avoid cached data
            $this->unsetRelation('user');
            $this->load('user');
            
            if ($this->user && $this->user->mobile_number) {
                return $this->user->mobile_number;
            }
        }
        return $value;
    }

    /**
     * Get the driver name - prefer driver's name if vehicle has a driver
     */
    public function getDriverNameAttribute($value)
    {
        // If we have a user_id, get the current driver's name
        if ($this->user_id) {
            // Force fresh load of user relationship to avoid cached data
            $this->unsetRelation('user');
            $this->load('user');
            
            if ($this->user && $this->user->name) {
                return $this->user->name;
            }
        }
        return $value;
    }

    /**
     * Automatically set driver_name and mobile_number when user_id is assigned
     */
    public function setUserIdAttribute($value)
    {
        $this->attributes['user_id'] = $value;
        
        if ($value) {
            $driver = User::find($value);
            if ($driver) {
                // Update driver_name and mobile_number from driver
                $this->attributes['driver_name'] = $driver->name;
                $this->attributes['mobile_number'] = $driver->mobile_number;
            }
        }
    }
}
