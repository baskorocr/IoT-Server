<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Devices') }}
            </h2>
            <a href="{{ route('devices.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Add Device
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($devices as $device)
                        <div class="bg-white border rounded-lg p-6 shadow-sm">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-lg font-semibold">{{ $device->name }}</h3>
                                <span class="px-2 py-1 text-xs rounded-full {{ $device->status ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $device->status ? 'Online' : 'Offline' }}
                                </span>
                            </div>
                            <p class="text-sm text-gray-600 mb-2">ID: {{ $device->device_id }}</p>
                            <p class="text-sm text-gray-600 mb-2">Type: {{ $device->type }}</p>
                            @if($device->last_seen)
                            <p class="text-sm text-gray-600 mb-4">Last seen: {{ $device->last_seen->diffForHumans() }}</p>
                            @endif
                            
                            @if($device->latestData)
                            <div class="bg-gray-50 p-3 rounded mb-4">
                                <p class="text-sm font-medium mb-1">Latest Data:</p>
                                <pre class="text-xs text-gray-600">{{ json_encode($device->latestData->data, JSON_PRETTY_PRINT) }}</pre>
                            </div>
                            @endif
                            
                            <div class="flex space-x-2">
                                <a href="{{ route('devices.show', $device) }}" class="text-blue-600 hover:text-blue-900 text-sm">View</a>
                                <a href="{{ route('devices.edit', $device) }}" class="text-green-600 hover:text-green-900 text-sm">Edit</a>
                                <form method="POST" action="{{ route('devices.destroy', $device) }}" class="inline" onsubmit="return confirm('Are you sure?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900 text-sm">Delete</button>
                                </form>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
