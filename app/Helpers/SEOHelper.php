<?php

namespace App\Helpers;

use Illuminate\Support\Str;
use Carbon\Carbon;

class SEOHelper
{
    /**
     * Generate meta tags for a page
     */
    public static function generateMetaTags(array $data): string
    {
        $defaults = [
            'title' => config('app.name'),
            'description' => config('app.description', 'Padma School - Portal Berita Sekolah'),
            'keywords' => 'Padma School, Bali, Badung, berita, sekolah, pendidikan, teknologi informasi',
            'author' => config('app.name'),
            'image' => asset('images/og-image.jpg'),
            'url' => request()->url(),
            'type' => 'website',
            'locale' => 'id_ID',
            'site_name' => config('app.name'),
            'canonical' => request()->url(),
            'robots' => 'index, follow',
            'published_time' => null,
            'modified_time' => null,
            'section' => null,
            'tags' => [],
        ];

        $data = array_merge($defaults, $data);

        $metaTags = collect([
            // Basic Meta Tags
            ['title', $data['title']],
            ['description', $data['description']],
            ['keywords', $data['keywords']],
            ['author', $data['author']],
            ['robots', $data['robots']],
            ['canonical', $data['canonical'], 'rel'],

            // Open Graph
            ['og:title', $data['title']],
            ['og:description', $data['description']],
            ['og:image', $data['image']],
            ['og:url', $data['url']],
            ['og:type', $data['type']],
            ['og:locale', $data['locale']],
            ['og:site_name', $data['site_name']],

            // Twitter Card
            ['twitter:card', 'summary_large_image'],
            ['twitter:title', $data['title']],
            ['twitter:description', $data['description']],
            ['twitter:image', $data['image']],
            ['twitter:site', '@smktibadung'],

            // Article specific tags
            ['article:published_time', $data['published_time']],
            ['article:modified_time', $data['modified_time']],
            ['article:section', $data['section']],
        ])->map(function ($tag) {
            if (empty($tag[1])) {
                return '';
            }

            $attribute = $tag[2] ?? 'name';
            $content = htmlspecialchars($tag[1], ENT_QUOTES, 'UTF-8');
            
            return "<meta {$attribute}=\"{$tag[0]}\" content=\"{$content}\">";
        })->filter()->implode("\n");

        // Add tags
        if (!empty($data['tags'])) {
            foreach ($data['tags'] as $tag) {
                $metaTags .= "\n<meta name=\"article:tag\" content=\"" . htmlspecialchars($tag, ENT_QUOTES, 'UTF-8') . "\">";
            }
        }

        return $metaTags;
    }

    /**
     * Generate structured data (JSON-LD)
     */
    public static function generateStructuredData(array $data): string
    {
        $type = $data['type'] ?? 'WebPage';
        
        $structuredData = match ($type) {
            'NewsArticle' => self::generateNewsArticleData($data),
            'Organization' => self::generateOrganizationData($data),
            'BreadcrumbList' => self::generateBreadcrumbData($data),
            'WebSite' => self::generateWebSiteData($data),
            default => self::generateWebPageData($data),
        };

        return '<script type="application/ld+json">' . json_encode($structuredData, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . '</script>';
    }

    /**
     * Generate news article structured data
     */
    protected static function generateNewsArticleData(array $data): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'NewsArticle',
            'headline' => $data['title'],
            'description' => $data['description'],
            'image' => $data['image'] ?? asset('images/og-image.jpg'),
            'datePublished' => $data['published_time'],
            'dateModified' => $data['modified_time'] ?? $data['published_time'],
            'author' => [
                '@type' => 'Person',
                'name' => $data['author_name'] ?? config('app.name'),
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => config('app.name'),
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => asset('images/logo.png'),
                ],
            ],
            'mainEntityOfPage' => [
                '@type' => 'WebPage',
                '@id' => $data['url'],
            ],
            'articleSection' => $data['section'] ?? 'Berita',
            'keywords' => implode(', ', $data['tags'] ?? []),
        ];
    }

    /**
     * Generate organization structured data
     */
    protected static function generateOrganizationData(array $data): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => config('app.name'),
            'url' => config('app.url'),
            'logo' => asset('images/logo.png'),
            'description' => $data['description'] ?? config('app.description'),
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Jl. Raya Badung No. 123',
                'addressLocality' => 'Badung',
                'addressRegion' => 'Bali',
                'postalCode' => '80351',
                'addressCountry' => 'ID',
            ],
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'telephone' => '+62-361-123456',
                'contactType' => 'customer service',
                'availableLanguage' => 'Indonesian',
            ],
            'sameAs' => [
                'https://www.facebook.com/smktibadung',
                'https://www.instagram.com/smktibadung',
                'https://www.youtube.com/channel/smktibadung',
            ],
        ];
    }

    /**
     * Generate breadcrumb structured data
     */
    protected static function generateBreadcrumbData(array $data): array
    {
        $breadcrumbs = [];
        $position = 1;

        foreach ($data['breadcrumbs'] as $breadcrumb) {
            $breadcrumbs[] = [
                '@type' => 'ListItem',
                'position' => $position++,
                'name' => $breadcrumb['name'],
                'item' => $breadcrumb['url'],
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $breadcrumbs,
        ];
    }

    /**
     * Generate website structured data
     */
    protected static function generateWebSiteData(array $data): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => config('app.name'),
            'url' => config('app.url'),
            'description' => $data['description'] ?? config('app.description'),
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => config('app.url') . '/search?q={search_term_string}',
                'query-input' => 'required name=search_term_string',
            ],
        ];
    }

    /**
     * Generate webpage structured data
     */
    protected static function generateWebPageData(array $data): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'WebPage',
            'name' => $data['title'],
            'description' => $data['description'],
            'url' => $data['url'],
            'lastReviewed' => now()->toISOString(),
            'reviewedBy' => [
                '@type' => 'Organization',
                'name' => config('app.name'),
            ],
        ];
    }

    /**
     * Generate sitemap URL
     */
    public static function generateSitemapUrl($url, $lastModified = null, $changeFreq = 'weekly', $priority = '0.8'): array
    {
        return [
            'loc' => $url,
            'lastmod' => $lastModified ? Carbon::parse($lastModified)->toISOString() : now()->toISOString(),
            'changefreq' => $changeFreq,
            'priority' => $priority,
        ];
    }

    /**
     * Generate robots.txt content
     */
    public static function generateRobotsTxt(): string
    {
        $content = "User-agent: *\n";
        $content .= "Allow: /\n";
        $content .= "Disallow: /admin/\n";
        $content .= "Disallow: /login\n";
        $content .= "Disallow: /register\n";
        $content .= "Disallow: /api/\n";
        $content .= "Disallow: /_debugbar/\n";
        $content .= "\n";
        $content .= "Sitemap: " . config('app.url') . "/sitemap.xml\n";
        
        return $content;
    }

    /**
     * Generate slug from text
     */
    public static function generateSlug($text): string
    {
        return Str::slug($text, '-', 'id');
    }

    /**
     * Generate reading time estimate
     */
    public static function generateReadingTime($content): string
    {
        $wordCount = str_word_count(strip_tags($content));
        $readingTime = ceil($wordCount / 200); // Average reading speed: 200 words per minute
        
        return $readingTime . ' menit';
    }

    /**
     * Generate excerpt
     */
    public static function generateExcerpt($content, $length = 160): string
    {
        $content = strip_tags($content);
        $content = preg_replace('/\s+/', ' ', $content);
        
        return Str::limit($content, $length);
    }
}
