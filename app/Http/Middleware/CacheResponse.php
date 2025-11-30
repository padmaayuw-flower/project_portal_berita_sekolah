<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class CacheResponse
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $ttl = 600): Response // 10 minutes default
    {
        // Skip caching for authenticated requests or POST requests
        if ($request->isMethod('POST') || $request->user()) {
            return $next($request);
        }

        // Create a cache key based on the request
        $key = 'response_' . md5($request->fullUrl());

        // Return cached response if available
        if (Cache::has($key)) {
            $cachedData = Cache::get($key);
            // Reconstruct the response from cached data
            $response = new Response($cachedData['content'], $cachedData['status'], $cachedData['headers']);
            return $response;
        }

        // Get the response and cache it
        $response = $next($request);
        
        // Only cache successful responses
        if ($response->getStatusCode() === 200) {
            // Cache only the essential response data to avoid serialization issues
            $responseData = [
                'content' => $response->getContent(),
                'status' => $response->getStatusCode(),
                'headers' => $response->headers->all()
            ];
            Cache::put($key, $responseData, $ttl);
        }

        return $response;
    }
}