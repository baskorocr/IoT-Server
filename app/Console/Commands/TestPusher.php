<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Pusher\Pusher;

class TestPusher extends Command
{
    protected $signature = 'pusher:test';
    protected $description = 'Test Pusher connection and send a test message';

    public function handle()
    {
        try {
            $pusher = new Pusher(
                config('broadcasting.connections.pusher.key'),
                config('broadcasting.connections.pusher.secret'),
                config('broadcasting.connections.pusher.app_id'),
                [
                    'cluster' => config('broadcasting.connections.pusher.options.cluster'),
                    'useTLS' => true
                ]
            );

            $result = $pusher->trigger('test-channel', 'test-event', [
                'message' => 'Hello from Laravel!',
                'timestamp' => now()->toISOString()
            ]);

            $this->info('✅ Pusher test successful!');
            $this->line('Response: ' . json_encode($result, JSON_PRETTY_PRINT));
            
        } catch (\Exception $e) {
            $this->error('❌ Pusher test failed: ' . $e->getMessage());
            
            $this->line('');
            $this->line('Current Pusher config:');
            $this->line('App ID: ' . config('broadcasting.connections.pusher.app_id'));
            $this->line('Key: ' . config('broadcasting.connections.pusher.key'));
            $this->line('Secret: ' . (config('broadcasting.connections.pusher.secret') ? '***hidden***' : 'NOT SET'));
            $this->line('Cluster: ' . config('broadcasting.connections.pusher.options.cluster'));
        }
    }
}
