<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class CacheService
{
    /**
     * Get or set cache with callback
     */
    public function remember(string $key, int $ttl, callable $callback): mixed
    {
        return Cache::remember($key, $ttl, $callback);
    }

    /**
     * Clear cache by pattern
     */
    public function forgetPattern(string $pattern): int
    {
        $keys = Cache::get('cache_keys', []);
        $deleted = 0;

        foreach ($keys as $key) {
            if (preg_match($pattern, $key)) {
                Cache::forget($key);
                $deleted++;
            }
        }

        Log::info("Cleared {$deleted} cache entries matching pattern: {$pattern}");

        return $deleted;
    }

    /**
     * Clear all user-specific cache
     */
    public function clearUserCache(int $userId): void
    {
        $patterns = [
            "/^user_{$userId}_/",
            "/^habits_{$userId}$/",
            "/^goals_{$userId}$/",
            "/^journal_{$userId}$/",
        ];

        foreach ($patterns as $pattern) {
            $this->forgetPattern($pattern);
        }
    }

    /**
     * Warm up cache for user
     */
    public function warmUpUserCache(int $userId): void
    {
        // Pre-load frequently accessed data
        Cache::remember("user_{$userId}_stats", 3600, function () use ($userId) {
            // Load user statistics
            return [];
        });
    }
}
