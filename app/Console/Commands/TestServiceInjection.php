<?php

namespace App\Console\Commands;

use App\Services\SearchService;
use App\Services\ProfileService;
use Illuminate\Console\Command;

class TestServiceInjection extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:test-service-injection';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test service injection for Phase 8 project organization improvements';

    /**
     * @var SearchService The search service instance
     */
    protected $searchService;

    /**
     * @var ProfileService The profile service instance
     */
    protected $profileService;

    /**
     * Create a new command instance.
     *
     * @param SearchService $searchService The search service
     * @param ProfileService $profileService The profile service
     */
    public function __construct(SearchService $searchService, ProfileService $profileService)
    {
        parent::__construct();
        
        $this->searchService = $searchService;
        $this->profileService = $profileService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Test that services are properly injected
        if ($this->searchService && $this->profileService) {
            $this->info('✓ All services are properly injected');
            $this->info('✓ SearchService: ' . get_class($this->searchService));
            $this->info('✓ ProfileService: ' . get_class($this->profileService));
        } else {
            $this->error('✗ Service injection failed');
        }
        
        return 0;
    }
}