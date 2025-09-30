<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Device extends Model
{
    protected $fillable = [
        'name',
        'device_id',
        'type',
        'api_key',
        'status',
        'config',
        'last_seen'
    ];

    protected $casts = [
        'status' => 'boolean',
        'config' => 'array',
        'last_seen' => 'datetime'
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($device) {
            if (!$device->api_key) {
                $device->api_key = Str::random(64);
            }
        });
    }

    public function regenerateApiKey()
    {
        $this->api_key = Str::random(64);
        $this->save();
        return $this->api_key;
    }

    public function sensorData()
    {
        return $this->hasMany(SensorData::class);
    }

    public function latestData()
    {
        return $this->hasOne(SensorData::class)->latestOfMany('received_at');
    }
}
