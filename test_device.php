<?php

require_once 'vendor/autoload.php';

use App\Models\Device;
use App\Models\SensorData;
use Illuminate\Support\Facades\Cache;

// Load Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Simulate device sending data
$device = Device::where('api_key', 'test-api-key-1')->first();

if (!$device) {
    echo "Device not found\n";
    exit;
}

$data = [
    'temperature' => 25.5,
    'humidity' => 60,
    'timestamp' => now()->toISOString()
];

// Save to database
$sensorData = SensorData::create([
    'device_id' => $device->id,
    'data' => $data,
    'received_at' => now()
]);

// Save to Redis
Cache::put("device:{$device->id}:latest", $data, 3600);

$redisKey = "device:{$device->id}:data:" . now()->timestamp;
Cache::put($redisKey, [
    'device_id' => $device->id,
    'data' => $data,
    'timestamp' => now()->toISOString()
], 86400);

echo "✅ Data saved to Redis!\n";
echo "Latest data key: device:{$device->id}:latest\n";
echo "Timestamped key: $redisKey\n";
echo "Data: " . json_encode($data) . "\n";
