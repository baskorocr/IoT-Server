<?php

namespace App\Http\Controllers;

use App\Models\Device;
use Illuminate\Http\Request;

class DeviceController extends Controller
{
    public function index()
    {
        $devices = Device::with('latestData')->get();
        return view('devices.index', compact('devices'));
    }

    public function create()
    {
        return view('devices.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'device_id' => 'required|string|unique:devices',
            'type' => 'required|string'
        ]);

        Device::create($request->all());

        return redirect()->route('devices.index')->with('success', 'Device created successfully');
    }

    public function show(Device $device)
    {
        $sensorData = $device->sensorData()
            ->orderBy('received_at', 'desc')
            ->limit(100)
            ->get();
            
        return view('devices.show', compact('device', 'sensorData'));
    }

    public function edit(Device $device)
    {
        return view('devices.edit', compact('device'));
    }

    public function update(Request $request, Device $device)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string'
        ]);

        $device->update($request->only(['name', 'type']));

        return redirect()->route('devices.show', $device)->with('success', 'Device updated successfully');
    }

    public function destroy(Device $device)
    {
        $device->delete();
        return redirect()->route('devices.index')->with('success', 'Device deleted successfully');
    }

    public function regenerateApiKey(Device $device)
    {
        $apiKey = $device->regenerateApiKey();
        
        return response()->json([
            'success' => true,
            'api_key' => $apiKey
        ]);
    }

    public function monitor()
    {
        $devices = Device::with('latestData')->where('status', true)->get();
        return view('devices.monitor', compact('devices'));
    }
}
