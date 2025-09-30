<?php

use App\Http\Controllers\Api\IoTController;
use App\Models\Device;
use Illuminate\Support\Facades\Route;

Route::prefix('iot')->group(function () {
    Route::post('/data', [IoTController::class, 'receiveData']);
    Route::get('/data', [IoTController::class, 'getData']);
});

Route::get('/devices/latest-data', function () {
    $devices = Device::with('latestData')->get();
    return $devices->map(function ($device) {
        return [
            'id' => $device->id,
            'latest_data' => $device->latestData
        ];
    });
});
