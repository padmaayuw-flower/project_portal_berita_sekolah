@extends('layouts.app')

@php
    $title = 'Semua Berita - Padma School';
    $description = 'Jelajahi semua berita terbaru dari Padma School. Temukan informasi tentang prestasi siswa, kegiatan sekolah, dan inovasi pendidikan teknologi.';
    $keywords = 'berita padma school, artikel pendidikan, prestasi siswa, kegiatan sekolah, teknologi informasi, badung';
    $image = asset('images/og-news.jpg');
    $type = 'website';
    
    // Structured data for news listing
    $jsonLd = [
        '@context' => 'https://schema.org',
        '@type' => 'CollectionPage',
        'name' => $title,
        'description' => $description,
        'url' => url()->current(),
        'mainEntity' => [
            '@type' => 'ItemList',
            'numberOfItems' => $news->total(),
            'itemListElement' => $news->map(function($item, $index) {
                return [
                    '@type' => 'Article',
                    'position' => $index + 1,
                    'name' => $item->title,
                    'url' => route('news.show', $item->slug),
                    'datePublished' => $item->created_at ? $item->created_at->format(DATE_ISO8601) : now()->format(DATE_ISO8601)
                ];
            })->toArray()
        ]
    ];
@endphp

@section('content')
<!-- Hero Section -->
<section class="bg-linear-to-br from-blue-50 via-white to-indigo-50 py-16">
    <div class="container mx-auto px-6 text-center">
        <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
            Semua <span class="text-transparent bg-clip-text bg-linear-to-r from-blue-600 to-indigo-600">Berita</span>
        </h1>
        <p class="text-xl text-gray-600 max-w-3xl mx-auto">
            Temukan semua berita terkini tentang pencapaian siswa, program unggulan, dan inovasi pembelajaran di sekolah kami
        </p>
    </div>
</section>

<!-- Search & Filters Section -->
<section class="bg-white border-b border-gray-200 py-8">
    <div class="container mx-auto px-6">
        <!-- Search Bar -->
        <div class="max-w-2xl mx-auto mb-8">
            <form action="{{ route('search') }}" method="GET" class="relative">
                <input type="text"
                       name="q"
                       value="{{ request('q') }}"
                       placeholder="Cari berita..."
                       class="w-full pl-12 pr-4 py-4 border border-gray-300 rounded-xl text-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                <svg class="absolute left-4 top-4 h-6 w-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
                <button type="submit" class="absolute right-3 top-3 px-6 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors duration-200">
                    Cari
                </button>
            </form>
        </div>

        <!-- Category Filters -->
        <div class="flex flex-wrap justify-center gap-3">
            <a href="{{ route('news.index') }}"
               class="px-4 py-2 rounded-full text-sm font-medium transition-colors duration-200 {{ !$categorySlug ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                Semua Kategori
            </a>
            @foreach($categories as $category)
                <a href="{{ route('news.index', ['category' => $category->slug]) }}"
                   class="px-4 py-2 rounded-full text-sm font-medium transition-colors duration-200 {{ $categorySlug == $category->slug ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    {{ $category->name }}
                    <span class="ml-1 text-xs opacity-75">({{ $category->news_count }})</span>
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Stats Bar -->
<section class="bg-gray-50 py-8">
    <div class="container mx-auto px-6">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <div class="text-center">
                <div class="text-3xl font-bold text-blue-600 mb-2" data-counter="{{ \App\Models\News::published()->count() }}">0</div>
                <div class="text-gray-600 font-medium">Total Berita</div>
            </div>
            <div class="text-center">
                <div class="text-3xl font-bold text-indigo-600 mb-2" data-counter="{{ \App\Models\Category::count() }}">0</div>
                <div class="text-gray-600 font-medium">Kategori</div>
            </div>
            <div class="text-center">
                <div class="text-3xl font-bold text-green-600 mb-2" data-counter="{{ \App\Models\News::sum('views_count') }}">0</div>
                <div class="text-gray-600 font-medium">Total Views</div>
            </div>
            <div class="text-center">
                <div class="text-3xl font-bold text-orange-600 mb-2" data-counter="{{ \App\Models\Comment::where('approved', true)->count() }}">0</div>
                <div class="text-gray-600 font-medium">Komentar</div>
            </div>
        </div>
    </div>
</section>

<!-- News Grid -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-6">
        @if($news->count() > 0)
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8" data-loading-container>
                <!-- Skeleton Loading States -->
                <div class="skeleton-card animate-pulse" style="display: none;">
                    <div class="bg-white rounded-xl shadow-md overflow-hidden">
                        <div class="h-48 bg-gray-200"></div>
                        <div class="p-6">
                            <div class="flex items-center mb-3">
                                <div class="h-6 bg-gray-200 rounded-full w-16"></div>
                                <div class="ml-auto h-4 bg-gray-200 rounded w-12"></div>
                            </div>
                            <div class="h-6 bg-gray-200 rounded mb-2"></div>
                            <div class="h-4 bg-gray-200 rounded mb-1"></div>
                            <div class="h-4 bg-gray-200 rounded mb-4 w-3/4"></div>
                            <div class="flex items-center justify-between">
                                <div class="h-4 bg-gray-200 rounded w-16"></div>
                                <div class="h-5 bg-gray-200 rounded w-20"></div>
                            </div>
                        </div>
                    </div>
                </div>
                @foreach($news as $article)
                    <article class="group" data-article-id="{{ $article->id }}">
                        <a href="{{ route('news.show', $article) }}" class="block">
                            <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden">
                                @if($article->image_url)
                                    <div class="h-48 overflow-hidden">
                                        <x-image
                                            src="{{ $article->image_url }}"
                                            alt="{{ $article->title }}"
                                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300 lazy-image"
                                            width="400"
                                            height="240"
                                            loading="lazy"
                                            data-src="{{ $article->image_url }}"
                                        />
                                    </div>
                                @else
                                    <div class="h-48 bg-linear-to-br from-gray-400 to-gray-500 flex items-center justify-center">
                                        <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                                        </svg>
                                    </div>
                                @endif
                                <div class="p-6">
                                    <div class="flex items-center mb-3">
                                        @if($article->category)
                                            <span class="inline-block px-2 py-1 bg-blue-100 text-blue-700 text-xs font-medium rounded-full">
                                                {{ $article->category->name }}
                                            </span>
                                        @endif
                                        <span class="ml-auto text-gray-500 text-xs">
                                            {{ $article->published_at->format('d M Y') }}
                                        </span>
                                    </div>
                                    <h3 class="text-lg font-semibold text-gray-900 mb-2 group-hover:text-blue-600 transition-colors duration-200 line-clamp-2">
                                        {{ $article->title }}
                                    </h3>
                                    <p class="text-gray-600 text-sm line-clamp-3 mb-4">
                                        {{ Str::limit(strip_tags($article->content), 120) }}
                                    </p>
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center text-sm text-gray-500">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                            </svg>
                                            {{ number_format($article->views_count) }}
                                        </div>
                                        <span class="text-blue-600 text-sm font-medium group-hover:text-blue-700">
                                            Baca Selengkapnya →
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </article>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-12 flex justify-center">
                {{ $news->links('pagination::tailwind') }}
            </div>
        @else
            <div class="text-center py-16">
                <div class="bg-gray-100 rounded-2xl p-12 max-w-2xl mx-auto">
                    <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                    </svg>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Tidak Ada Berita</h3>
                    <p class="text-gray-600 mb-6">Tidak ada berita yang ditemukan dengan kriteria pencarian Anda.</p>
                    <a href="{{ route('news.index') }}" class="inline-flex items-center px-6 py-3 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors duration-200">
                        Lihat Semua Berita
                    </a>
                </div>
            </div>
        @endif
    </div>
</section>
@endsection

@push('scripts')
<script>
    // Counter animation
    document.addEventListener('DOMContentLoaded', function() {
        const counters = document.querySelectorAll('[data-counter]');

        counters.forEach(counter => {
            const target = parseInt(counter.getAttribute('data-counter'));
            const duration = 2000;
            const increment = target / (duration / 16);
            let current = 0;

            const updateCounter = () => {
                current += increment;
                if (current < target) {
                    counter.textContent = Math.floor(current).toLocaleString();
                    requestAnimationFrame(updateCounter);
                } else {
                    counter.textContent = target.toLocaleString();
                }
            };

            updateCounter();
        });

        // Skeleton loading management
        const loadingContainer = document.querySelector('[data-loading-container]');
        const skeletonCards = document.querySelectorAll('.skeleton-card');

        if (loadingContainer && skeletonCards.length > 0) {
            // Show skeleton cards initially
            skeletonCards.forEach(card => card.style.display = 'block');

            // Hide skeleton cards after content loads
            setTimeout(() => {
                skeletonCards.forEach(card => {
                    card.style.display = 'none';
                });
            }, 500); // Small delay to ensure content is rendered
        }
    });

    // Enhanced loading states for search
    function showSearchLoading() {
        const searchBtn = document.querySelector('button[type="submit"]');
        if (searchBtn) {
            searchBtn.disabled = true;
            searchBtn.innerHTML = '<svg class="w-4 h-4 mr-2 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="m4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Mencari...';
        }
    }

    function hideSearchLoading() {
        const searchBtn = document.querySelector('button[type="submit"]');
        if (searchBtn) {
            searchBtn.disabled = false;
            searchBtn.innerHTML = 'Cari';
        }
    }

    // Add loading state to search form
    document.addEventListener('DOMContentLoaded', function() {
        const searchForm = document.querySelector('form[action*="search"]');
        if (searchForm) {
            searchForm.addEventListener('submit', function() {
                showSearchLoading();
            });
        }

        // Enhanced lazy loading with Intersection Observer
        const lazyImages = document.querySelectorAll('.lazy-image');

        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        const src = img.dataset.src;

                        if (src) {
                            img.src = src;
                            img.classList.add('loaded');
                            observer.unobserve(img);
                        }
                    }
                });
            }, {
                rootMargin: '50px 0px',
                threshold: 0.01
            });

            lazyImages.forEach(img => imageObserver.observe(img));
        } else {
            // Fallback for browsers without Intersection Observer
            lazyImages.forEach(img => {
                const src = img.dataset.src;
                if (src) {
                    img.src = src;
                    img.classList.add('loaded');
                }
            });
        }
    });
</script>
@endpush

@push('scripts')
<script type="module" src="{{ asset('js/home.js') }}"></script>
@endpush