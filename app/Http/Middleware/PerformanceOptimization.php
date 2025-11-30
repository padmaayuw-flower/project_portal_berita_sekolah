<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\URL;

class PerformanceOptimization
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        // Add security headers
        $this->addSecurityHeaders($response);

        // Add caching headers for static assets
        $this->addCachingHeaders($request, $response);

        // Add compression if enabled
        $this->addCompression($response);

        // Add performance headers
        $this->addPerformanceHeaders($response);

        // Minify HTML if enabled
        if (Config::get('cache_performance.minify.html', true) && 
            $response->headers->get('Content-Type') === 'text/html; charset=UTF-8') {
            $this->minifyHtml($response);
        }

        return $response;
    }

    /**
     * Add security headers to response
     */
    protected function addSecurityHeaders($response)
    {
        $headers = [
            'X-Content-Type-Options' => 'nosniff',
            'X-Frame-Options' => 'SAMEORIGIN',
            'X-XSS-Protection' => '1; mode=block',
            'Referrer-Policy' => 'strict-origin-when-cross-origin',
            'Permissions-Policy' => 'camera=(), microphone=(), geolocation=()',
        ];

        foreach ($headers as $key => $value) {
            $response->headers->set($key, $value);
        }
    }

    /**
     * Add caching headers for static assets
     */
    protected function addCachingHeaders(Request $request, $response)
    {
        if (!Config::get('cache_performance.static_cache.enabled', true)) {
            return;
        }

        $path = $request->path();
        $extensions = Config::get('cache_performance.static_cache.extensions', []);
        
        foreach ($extensions as $ext) {
            if (str_ends_with($path, '.' . $ext)) {
                $headers = Config::get('cache_performance.static_cache.headers', []);
                foreach ($headers as $key => $value) {
                    $response->headers->set($key, $value);
                }
                break;
            }
        }
    }

    /**
     * Add compression headers
     */
    protected function addCompression($response)
    {
        if (!Config::get('cache_performance.compression.enabled', true)) {
            return;
        }

        $contentType = $response->headers->get('Content-Type');
        $compressibleTypes = Config::get('cache_performance.compression.types', []);

        if ($contentType && in_array($contentType, $compressibleTypes)) {
            $response->headers->set('Content-Encoding', 'gzip');
        }
    }

    /**
     * Add performance headers
     */
    protected function addPerformanceHeaders($response)
    {
        // Add preload headers if enabled
        if (Config::get('cache_performance.preload.enabled', true)) {
            $resources = Config::get('cache_performance.preload.resources', []);
            foreach ($resources as $resource) {
                $response->headers->set('Link', '<' . asset($resource) . '>; rel=preload', false);
            }
        }

        // Add DNS prefetch headers if enabled
        if (Config::get('cache_performance.dns_prefetch.enabled', true)) {
            $domains = Config::get('cache_performance.dns_prefetch.domains', []);
            foreach ($domains as $domain) {
                $response->headers->set('Link', '<//' . $domain . '>; rel=dns-prefetch', false);
            }
        }
    }

    /**
     * Minify HTML content
     */
    protected function minifyHtml($response)
    {
        $content = $response->getContent();
        
        if (empty($content)) {
            return;
        }

        // Remove comments
        $content = preg_replace('/<!--(?!\s*(?:\[if [^\]]+]|<!|>))(?:(?!-->).)*-->/s', '', $content);
        
        // Remove whitespace
        $content = preg_replace('/\s+/', ' ', $content);
        
        // Remove whitespace between HTML tags
        $content = preg_replace('/>\s+</', '><', $content);
        
        // Remove whitespace at the beginning and end
        $content = trim($content);

        $response->setContent($content);
    }
}
