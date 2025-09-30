<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-2xl text-gray-800">
                <i class="fas fa-chart-line mr-2"></i>IoT Monitoring Dashboard
            </h2>
            <div class="flex items-center space-x-2">
                <div class="w-3 h-3 bg-green-500 rounded-full animate-pulse"></div>
                <span class="text-sm text-gray-600">Live</span>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div id="devices-grid" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                @foreach($devices as $device)
                <div id="device-{{ $device->id }}" class="bg-gradient-to-br from-white to-gray-50 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 border border-gray-100">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-blue-500 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-microchip text-white"></i>
                                </div>
                                <div>
                                    <h3 class="text-lg font-bold text-gray-800">{{ $device->name }}</h3>
                                    <p class="text-xs text-gray-500">{{ $device->device_id }}</p>
                                </div>
                            </div>
                            <span class="status-indicator px-3 py-1 text-xs font-medium rounded-full bg-green-100 text-green-700 border border-green-200">
                                <i class="fas fa-circle text-green-500 mr-1"></i>Online
                            </span>
                        </div>

                        <div class="bg-white rounded-lg p-4 border border-gray-100">
                            <div class="flex items-center mb-3">
                                <i class="fas fa-database text-blue-500 mr-2"></i>
                                <span class="text-sm font-semibold text-gray-700">Latest Readings</span>
                            </div>
                            
                            <div id="data-{{ $device->id }}">
                                @if($device->latestData)
                                    <div class="grid grid-cols-1 gap-3">
                                        @foreach($device->latestData->data as $key => $value)
                                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                            <div class="flex items-center space-x-2">
                                                @if(str_contains($key, 'temperature'))
                                                    <i class="fas fa-thermometer-half text-red-500"></i>
                                                @elseif(str_contains($key, 'humidity'))
                                                    <i class="fas fa-tint text-blue-500"></i>
                                                @else
                                                    <i class="fas fa-info-circle text-gray-500"></i>
                                                @endif
                                                <span class="text-sm font-medium text-gray-700 capitalize">{{ str_replace('_', ' ', $key) }}</span>
                                            </div>
                                            <span class="text-sm font-bold text-gray-900">{{ $value }}</span>
                                        </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="text-center py-8">
                                        <i class="fas fa-exclamation-triangle text-gray-400 text-2xl mb-2"></i>
                                        <p class="text-gray-500 text-sm">No data available</p>
                                    </div>
                                @endif
                            </div>
                            
                            <div class="mt-4 pt-3 border-t border-gray-200">
                                <div class="flex items-center justify-between text-xs text-gray-500">
                                    <span class="flex items-center">
                                        <i class="far fa-clock mr-1"></i>Last update
                                    </span>
                                    <span id="timestamp-{{ $device->id }}" class="font-medium">
                                        @if($device->latestData)
                                            {{ $device->latestData->received_at->format('H:i:s') }}
                                        @else
                                            --:--:--
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
    <script>
        const pusher = new Pusher('813c44f200784d26b78c', {
            cluster: 'ap1'
        });

        const channel = pusher.subscribe('iot-channel');
        
        channel.bind('sensor-data', function(data) {
            const deviceElement = document.getElementById('device-' + data.device_id);
            if (deviceElement) {
                const dataElement = document.getElementById('data-' + data.device_id);
                const timestampElement = document.getElementById('timestamp-' + data.device_id);
                
                if (dataElement) {
                    let html = '<div class="grid grid-cols-1 gap-3">';
                    for (const [key, value] of Object.entries(data.data)) {
                        let icon = 'fas fa-info-circle text-gray-500';
                        if (key.includes('temperature')) icon = 'fas fa-thermometer-half text-red-500';
                        else if (key.includes('humidity')) icon = 'fas fa-tint text-blue-500';
                        
                        const displayKey = key.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
                        html += `
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div class="flex items-center space-x-2">
                                    <i class="${icon}"></i>
                                    <span class="text-sm font-medium text-gray-700">${displayKey}</span>
                                </div>
                                <span class="text-sm font-bold text-gray-900">${value}</span>
                            </div>
                        `;
                    }
                    html += '</div>';
                    dataElement.innerHTML = html;
                }
                
                if (timestampElement) {
                    timestampElement.textContent = new Date(data.timestamp).toLocaleTimeString();
                }
                
                deviceElement.classList.add('ring-2', 'ring-blue-300', 'ring-opacity-50');
                setTimeout(() => {
                    deviceElement.classList.remove('ring-2', 'ring-blue-300', 'ring-opacity-50');
                }, 2000);
            }
        });
    </script>
</x-app-layout>
