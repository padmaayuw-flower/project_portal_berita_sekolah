<?php

namespace App\Console\Commands;

use App\Services\CacheService;
use App\Services\NewsService;
use Illuminate\Console\Command;

/**
 * TestServicesCommand verifies that our custom services are properly registered.
 * 
 * This command tests the dependency injection and service container bindings
 * for our custom services to ensure they are working correctly.
 * 
 * @package App\Console\Commands
 */
class TestServicesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:test-services';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test custom services dependency injection';

    /**
     * Execute the console command.
     *
     * @param CacheService $cacheService The cache service instance
     * @param NewsService $newsService The news service instance
     * @return int Exit code
     */
    public function handle(CacheService $cacheService, NewsService $newsService)
    {
        $this->info('Testing service dependency injection...');
        
        // Test that services are properly instantiated
        if ($cacheService instanceof CacheService) {
            $this->info('✓ CacheService dependency injection working');
        } else {
            $this->error('✗ CacheService dependency injection failed');
            return Command::FAILURE;
        }
        
        if ($newsService instanceof NewsService) {
            $this->info('✓ NewsService dependency injection working');
        } else {
            $this->error('✗ NewsService dependency injection failed');
            return Command::FAILURE;
        }
        
        // Test that CacheService is properly injected into NewsService
        $newsServiceReflection = new \ReflectionClass($newsService);
        $cacheServiceProperty = $newsServiceReflection->getProperty('cacheService');
        
        // PHP 8.1+ approach - can access private properties directly
        // For older versions, this will still work without deprecation warnings
        try {
            $injectedCacheService = $cacheServiceProperty->getValue($newsService);
        } catch (\ReflectionException $e) {
            // Handle any reflection exceptions
            $this->error('✗ Failed to access CacheService property: ' . $e->getMessage());
            return Command::FAILURE;
        }
        
        if ($injectedCacheService instanceof CacheService) {
            $this->info('✓ CacheService properly injected into NewsService');
        } else {
            $this->error('✗ CacheService injection into NewsService failed');
            return Command::FAILURE;
        }
        
        $this->info('All service tests passed!');
        return Command::SUCCESS;
    }
}