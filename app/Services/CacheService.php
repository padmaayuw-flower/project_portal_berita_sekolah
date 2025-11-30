<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;

/**
 * CacheService provides a unified interface for caching operations.
 * 
 * This service offers various caching strategies with different durations
 * and supports both general caching and Redis-tagged caching for more
 * granular cache invalidation.
 * 
 * @package App\Services
 */
class CacheService
{
    /**
     * Cache duration constants in minutes
     */
    const DEFAULT_CACHE_DURATION = 60;     // 1 hour for general data
    const SHORT_CACHE_DURATION = 5;        // 5 minutes for frequently changing data
    const MEDIUM_CACHE_DURATION = 30;      // 30 minutes for moderately changing data
    const LONG_CACHE_DURATION = 1440;      // 24 hours for rarely changing data

    /**
     * Get cached data or execute callback and cache result.
     *
     * This method attempts to retrieve data from cache. If not found,
     * it executes the provided callback, caches the result, and returns it.
     *
     * @param string $key The cache key
     * @param int $minutes Cache duration in minutes
     * @param callable $callback Function to execute if cache miss occurs
     * @return mixed Cached data or result of callback execution
     */
    public function remember(string $key, int $minutes, callable $callback)
    {
        return Cache::remember($key, $minutes * 60, $callback);
    }

    /**
     * Get cached data or execute callback with default duration.
     *
     * This method uses the DEFAULT_CACHE_DURATION constant (60 minutes).
     *
     * @param string $key The cache key
     * @param callable $callback Function to execute if cache miss occurs
     * @return mixed Cached data or result of callback execution
     */
    public function rememberDefault(string $key, callable $callback)
    {
        return $this->remember($key, self::DEFAULT_CACHE_DURATION, $callback);
    }

    /**
     * Get cached data or execute callback with short duration.
     *
     * This method uses the SHORT_CACHE_DURATION constant (5 minutes) for
     * data that changes frequently.
     *
     * @param string $key The cache key
     * @param callable $callback Function to execute if cache miss occurs
     * @return mixed Cached data or result of callback execution
     */
    public function rememberShort(string $key, callable $callback)
    {
        return $this->remember($key, self::SHORT_CACHE_DURATION, $callback);
    }

    /**
     * Get cached data or execute callback with medium duration.
     *
     * This method uses the MEDIUM_CACHE_DURATION constant (30 minutes) for
     * data that changes moderately.
     *
     * @param string $key The cache key
     * @param callable $callback Function to execute if cache miss occurs
     * @return mixed Cached data or result of callback execution
     */
    public function rememberMedium(string $key, callable $callback)
    {
        return $this->remember($key, self::MEDIUM_CACHE_DURATION, $callback);
    }

    /**
     * Get cached data or execute callback with long duration.
     *
     * This method uses the LONG_CACHE_DURATION constant (1440 minutes/24 hours) for
     * data that rarely changes.
     *
     * @param string $key The cache key
     * @param callable $callback Function to execute if cache miss occurs
     * @return mixed Cached data or result of callback execution
     */
    public function rememberLong(string $key, callable $callback)
    {
        return $this->remember($key, self::LONG_CACHE_DURATION, $callback);
    }

    /**
     * Remember data with tags (Redis only).
     *
     * This method provides tagged caching for more granular cache invalidation.
     * Falls back to regular caching if Redis is not available.
     *
     * @param array $tags Cache tags for grouping related cache entries
     * @param string $key The cache key
     * @param int $minutes Cache duration in minutes
     * @param callable $callback Function to execute if cache miss occurs
     * @return mixed Cached data or result of callback execution
     */
    public function rememberWithTag(array $tags, string $key, int $minutes, callable $callback)
    {
        if (config('cache.default') === 'redis') {
            return Cache::tags($tags)->remember($key, $minutes * 60, $callback);
        }
        
        // Fallback to regular caching if Redis is not available
        return $this->remember($key, $minutes, $callback);
    }

    /**
     * Forget cached data by key.
     *
     * This method removes a specific cache entry by its key.
     *
     * @param string $key The cache key to remove
     * @return bool True if removal was successful
     */
    public function forget(string $key)
    {
        return Cache::forget($key);
    }

    /**
     * Forget cached data by tags (Redis only).
     *
     * This method removes all cache entries with the specified tags.
     * Only works with Redis cache driver. For other drivers, it attempts
     * to clear cache keys that match common patterns.
     *
     * @param array $tags Cache tags to flush
     * @return bool True if removal was successful
     */
    public function forgetByTag(array $tags)
    {
        if (config('cache.default') === 'redis') {
            return Cache::tags($tags)->flush();
        }

        // For database/file cache drivers, try to clear common cache patterns
        $cleared = false;
        foreach ($tags as $tag) {
            // Clear cache keys that start with the tag name
            // This is a simple pattern-based clearing for non-Redis drivers
            $prefix = config('cache.prefix', '') . $tag . '_';

            // Since we can't easily query database cache, we'll clear all cache
            // as a fallback for database/file drivers
            $cleared = $this->clear();
            break; // Clear all once is enough
        }

        return $cleared;
    }

    /**
     * Clear user-related cache entries.
     *
     * This method removes all cache entries related to users.
     * Useful when user data is modified and cache needs to be refreshed.
     *
     * @return bool True if cache clearing was successful
     */
    public function clearUserCache()
    {
        // For database/file cache, we need to clear all since we can't selectively clear
        // For Redis, we could clear by pattern, but for simplicity we'll clear all
        return Cache::flush();
    }

    /**
     * Clear all cache.
     *
     * This method removes all cache entries regardless of keys or tags.
     *
     * @return bool True if cache clearing was successful
     */
    public function clear()
    {
        return Cache::flush();
    }
}