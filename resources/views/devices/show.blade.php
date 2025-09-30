<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Device Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Device Name</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $device->name }}</p>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Device ID</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $device->device_id }}</p>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Device Type</label>
                        <p class="mt-1 text-sm text-gray-900 capitalize">{{ $device->type }}</p>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">API Key/Token</label>
                        <div class="mt-1 flex items-center space-x-2">
                            <input type="text" value="{{ $device->api_key }}" readonly 
                                   class="flex-1 text-sm bg-gray-50 border border-gray-300 rounded px-3 py-2 font-mono">
                            <button onclick="copyToClipboard('{{ $device->api_key }}')" 
                                    class="bg-gray-500 hover:bg-gray-700 text-white px-3 py-2 rounded text-sm">
                                Copy
                            </button>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Status</label>
                        <p class="mt-1 text-sm {{ $device->status ? 'text-green-600' : 'text-red-600' }}">
                            {{ $device->status ? 'Active' : 'Inactive' }}
                        </p>
                    </div>

                    <div class="flex items-center justify-end space-x-4">
                        <a href="{{ route('devices.index') }}" class="text-gray-600 hover:text-gray-900">Back</a>
                        <a href="{{ route('devices.edit', $device) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Edit Device
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(function() {
                alert('Token copied to clipboard!');
            });
        }
    </script>
</x-app-layout>
