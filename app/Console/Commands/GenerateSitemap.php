<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\News;
use App\Models\Category;
use App\Models\Page;
use Carbon\Carbon;
use App\Helpers\SEOHelper;

class GenerateSitemap extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sitemap:generate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate XML sitemap for the website';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Generating sitemap...');

        $sitemap = $this->generateSitemapContent();

        // Save sitemap to public directory
        file_put_contents(public_path('sitemap.xml'), $sitemap);

        $this->info('Sitemap generated successfully!');
        $this->info('Sitemap saved to: public/sitemap.xml');

        return self::SUCCESS;
    }

    /**
     * Generate sitemap XML content
     */
    protected function generateSitemapContent(): string
    {
        $urls = $this->collectUrls();
        
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach ($urls as $url) {
            $xml .= "  <url>\n";
            $xml .= "    <loc>" . htmlspecialchars($url['loc']) . "</loc>\n";
            $xml .= "    <lastmod>" . $url['lastmod'] . "</lastmod>\n";
            $xml .= "    <changefreq>" . $url['changefreq'] . "</changefreq>\n";
            $xml .= "    <priority>" . $url['priority'] . "</priority>\n";
            $xml .= "  </url>\n";
        }

        $xml .= '</urlset>';

        return $xml;
    }

    /**
     * Collect all URLs for sitemap
     */
    protected function collectUrls(): array
    {
        $urls = [];

        // Static pages
        $urls[] = SEOHelper::generateSitemapUrl(
            route('home'),
            now(),
            'daily',
            '1.0'
        );

        $urls[] = SEOHelper::generateSitemapUrl(
            route('news.index'),
            now(),
            'daily',
            '0.9'
        );

        $urls[] = SEOHelper::generateSitemapUrl(
            route('pages.about'),
            now(),
            'monthly',
            '0.8'
        );

        $urls[] = SEOHelper::generateSitemapUrl(
            route('contact'),
            now(),
            'monthly',
            '0.7'
        );

        // Category pages
        Category::chunk(50, function ($categories) use (&$urls) {
            foreach ($categories as $category) {
                $urls[] = SEOHelper::generateSitemapUrl(
                    route('categories.show', $category->slug),
                    $category->updated_at ?? now(),
                    'weekly',
                    '0.8'
                );
            }
        });

        // News articles
        News::published()->chunk(100, function ($news) use (&$urls) {
            foreach ($news as $article) {
                $urls[] = SEOHelper::generateSitemapUrl(
                    route('news.show', $article->slug),
                    $article->updated_at ?? $article->published_at,
                    'weekly',
                    '0.9'
                );
            }
        });

        // Additional pages (if any)
        if (class_exists('App\\Models\\Page')) {
            $pageClass = 'App\\Models\\Page';
            $pageClass::where('is_active', true)->chunk(50, function ($pages) use (&$urls) {
                foreach ($pages as $page) {
                    $urls[] = SEOHelper::generateSitemapUrl(
                        route('pages.show', $page->slug),
                        $page->updated_at ?? now(),
                        'monthly',
                        '0.7'
                    );
                }
            });
        }

        return $urls;
    }
}
