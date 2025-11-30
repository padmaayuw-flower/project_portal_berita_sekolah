User-agent: *
Allow: /

# Prioritize important pages
Crawl-delay: 1

# Sitemaps
Sitemap: {{ url('sitemap.xml') }}
Sitemap: {{ url('sitemap-index.xml') }}

# Block admin areas
Disallow: /admin/
Disallow: /admin/login
Disallow: /admin/dashboard
Disallow: /admin/news/
Disallow: /admin/categories/
Disallow: /admin/users/
Disallow: /admin/settings/

# Block auth areas
Disallow: /login
Disallow: /register
Disallow: /password/
Disallow: /forgot-password
Disallow: /reset-password

# Block system files
Disallow: /storage/
Disallow: /vendor/
Disallow: /.env
Disallow: /composer.json
Disallow: /composer.lock

# Block temporary files
Disallow: /tmp/
Disallow: /cache/
Disallow: /.git/

# Allow specific resources
Allow: /images/
Allow: /css/
Allow: /js/
Allow: /storage/app/public/

# Block API endpoints if public
Disallow: /api/
Disallow: /api/v1/

# Block search and filter pages with parameters
Disallow: /*?search=
Disallow: /*?filter=
Disallow: /*?sort=
Disallow: /*?page=1

# Allow pagination starting from page 2
Allow: /*?page=2

# Social media bots
User-agent: FacebookBot
Allow: /

User-agent: Twitterbot
Allow: /

User-agent: LinkedInBot
Allow: /

User-agent: Googlebot-Image
Allow: /images/
Allow: /storage/app/public/

User-agent: Googlebot-News
Allow: /berita/
Allow: /news/
Allow: /berita/*
Allow: /news/*
