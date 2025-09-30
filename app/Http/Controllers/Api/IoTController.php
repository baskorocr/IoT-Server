<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\SensorData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Pusher\Pusher;

class IoTController extends Controller
{
    private function authenticateDevice(Request $request)
    {
        $apiKey = $request->bearerToken() ?? $request->input('api_key');
        
        if (!$apiKey) {
            return response()->json(['error' => 'API key required'], 401);
        }

        $device = Device::where('api_key', $apiKey)->first();
        
        if (!$device) {
            return response()->json(['error' => 'Invalid API key'], 401);
        }

        return $device;
    }

    public function receiveData(Request $request)
    {
        $device = $this->authenticateDevice($request);
        if ($device instanceof \Illuminate\Http\JsonResponse) {
            return $device;
        }

        $request->validate([
            'data' => 'required|array'
        ]);

        $sensorData = SensorData::create([
            'device_id' => $device->id,
            'data' => $request->data,
            'received_at' => now()
        ]);

        // Update device last seen
        $device->update(['last_seen' => now()]);

        // Cache latest data
        Cache::put("device:{$device->id}:latest", $request->data, 3600);
        
        // Store in Redis with timestamp
        $redisKey = "device:{$device->id}:data:" . now()->timestamp;
        Cache::put($redisKey, [
            'device_id' => $device->id,
            'data' => $request->data,
            'timestamp' => now()->toISOString()
        ], 86400); // 24 hours
        
        // Add to device data list
        $listKey = "device:{$device->id}:history";
        Cache::forever($listKey, collect(Cache::get($listKey, []))
            ->push($redisKey)
            ->take(-100) // Keep last 100 entries
            ->values()
            ->toArray()
        );

        // Broadcast real-time update
        $pusher = new Pusher(
            config('broadcasting.connections.pusher.key'),
            config('broadcasting.connections.pusher.secret'),
            config('broadcasting.connections.pusher.app_id'),
            config('broadcasting.connections.pusher.options')
        );

        $pusher->trigger('iot-channel', 'sensor-data', [
            'device_id' => $device->id,
            'device_name' => $device->name,
            'data' => $request->data,
            'timestamp' => now()->toISOString()
        ]);

        return response()->json(['status' => 'success', 'id' => $sensorData->id]);
    }

    public function getData(Request $request)
    {
        $device = $this->authenticateDevice($request);
        if ($device instanceof \Illuminate\Http\JsonResponse) {
            return $device;
        }

        $query = SensorData::where('device_id', $device->id)
            ->orderBy('received_at', 'desc');

        if ($request->has('limit')) {
            $query->limit($request->input('limit', 100));
        }

        if ($request->has('from')) {
            $query->where('received_at', '>=', $request->input('from'));
        }

        $data = $query->get();

        return response()->json([
            'device' => $device->only(['name', 'device_id', 'type']),
            'data' => $data
        ]);
    }
}
