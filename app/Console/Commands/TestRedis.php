<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Redis;

class TestRedis extends Command
{
    protected $signature = 'redis:test';
    protected $description = 'Test Redis connection';

    public function handle()
    {
        try {
            $this->info('Testing Redis connection...');
            
            // Test connection
            Redis::ping();
            $this->info('✅ Redis connection successful!');
            
            // Set test data
            Redis::set('test_key', 'Hello Redis!');
            $value = Redis::get('test_key');
            $this->info("✅ Set/Get test: $value");
            
            // Show Redis info
            $this->info('Redis config:');
            $this->line('Host: ' . config('database.redis.default.host'));
            $this->line('Port: ' . config('database.redis.default.port'));
            $this->line('Database: ' . config('database.redis.default.database'));
            
            // Clean up
            Redis::del('test_key');
            
        } catch (\Exception $e) {
            $this->error('❌ Redis test failed: ' . $e->getMessage());
        }
    }
}
