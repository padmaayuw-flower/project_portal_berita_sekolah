@extends('layouts.app')

@php
    $title = 'Padma School - Portal Berita Resmi';
    $description = 'Portal berita resmi Padma School. Dapatkan informasi terkini tentang pendidikan teknologi, prestasi siswa, kegiatan sekolah, dan inovasi pembelajaran.';
    $keywords = 'Padma School, berita sekolah, pendidikan teknologi, prestasi siswa, kegiatan sekolah, badung, bali, teknologi informasi';
    $image = asset('images/og-home.jpg');
    $type = 'website';
    
    // Structured data for homepage
    $jsonLd = [
        '@context' => 'https://schema.org',
        '@type' => 'EducationalOrganization',
        'name' => 'Padma School',
        'url' => config('app.url'),
        'description' => $description,
        'logo' => asset('images/logo.png'),
        'address' => [
            '@type' => 'PostalAddress',
            'addressLocality' => 'Badung',
            'addressRegion' => 'Bali',
            'addressCountry' => 'ID'
        ],
        'sameAs' => [
            // Add social media URLs if available
        ]
    ];
@endphp

@push('styles')
<!-- Loading states removed -->
@endpush

@section('content')
<!-- News Notification Component -->
<x-news-notification />

<!-- Hero Section Modern -->
<section class="relative min-h-[600px] bg-linear-to-br from-gray-900 via-gray-800 to-gray-900 flex items-center">
    <!-- Background Pattern -->
    <div class="absolute inset-0 opacity-5">
        <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23000000" fill-opacity="0.1"%3E%3Ccircle cx="30" cy="30" r="2"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')]"></div>
    </div>

    <div class="relative w-full">
        <div class="container mx-auto px-6 py-20">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <!-- Content -->
            <div class="text-center lg:text-left">
                <!-- Badge -->
                <div class="inline-flex items-center px-4 py-2 rounded-full bg-blue-900/50 text-blue-200 text-sm font-medium mb-6">
                    <span class="w-2 h-2 bg-blue-500 rounded-full mr-2 animate-pulse"></span>
                    Portal Berita Resmi Padma School
                </div>
                
                <!-- Headline -->
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6">
                    <span class="block mb-2">Wujudkan Masa Depan</span>
                    <span class="block text-transparent bg-clip-text bg-linear-to-r from-blue-600 to-indigo-600">Digital Indonesia</span>
                </h1>
                
                <!-- Description -->
                <p class="text-xl text-gray-300 mb-8 max-w-2xl">
                    Portal berita resmi yang menginspirasi pencapaian siswa, inovasi pembelajaran, dan kolaborasi industri teknologi terkini
                </p>
                
                <!-- CTA Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                    <a href="{{ route('news.index') }}" class="inline-flex items-center px-8 py-4 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition-colors duration-200 shadow-lg hover:shadow-xl">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                        </svg>
                        Baca Berita Terbaru
                    </a>
                    <a href="#featured" class="inline-flex items-center px-8 py-4 border-2 border-gray-600 text-gray-300 font-semibold rounded-lg hover:border-gray-500 hover:text-white transition-colors duration-200">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                        Lihat Highlight
                    </a>
                </div>
            </div>
            
            <!-- Visual -->
            <div class="relative">
                <div class="relative bg-gray-800 rounded-2xl shadow-2xl p-8">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-linear-to-br from-blue-500 to-blue-600 rounded-xl p-6 text-white">
                            <div class="text-3xl font-bold mb-2">150+</div>
                            <div class="text-blue-100">Berita Terkini</div>
                        </div>
                        <div class="bg-linear-to-br from-indigo-500 to-indigo-600 rounded-xl p-6 text-white">
                            <div class="text-3xl font-bold mb-2">50+</div>
                            <div class="text-indigo-100">Prestasi Siswa</div>
                        </div>
                        <div class="bg-linear-to-br from-purple-500 to-purple-600 rounded-xl p-6 text-white">
                            <div class="text-3xl font-bold mb-2">25+</div>
                            <div class="text-purple-100">Program Kerja</div>
                        </div>
                        <div class="bg-linear-to-br from-pink-500 to-pink-600 rounded-xl p-6 text-white">
                            <div class="text-3xl font-bold mb-2">100%</div>
                            <div class="text-pink-100">Akreditasi</div>
                        </div>
                    </div>
                </div>
                <!-- Floating elements -->
                <div class="absolute -top-4 -right-4 w-20 h-20 bg-blue-100 rounded-full opacity-50"></div>
                <div class="absolute -bottom-4 -left-4 w-32 h-32 bg-indigo-100 rounded-full opacity-50"></div>
            </div>
        </div>
    </div>
</section>

<!-- Latest News Banner (Real-time Updates) -->
<section id="latest-news-banner" class="py-4 bg-gradient-to-r from-blue-600 to-indigo-600 text-white hidden">
    <div class="container mx-auto px-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-medium">Artikel Baru Tersedia!</p>
                    <p id="latest-news-title" class="text-xs opacity-90">Memuat...</p>
                </div>
            </div>
            <a id="latest-news-link" href="#" class="px-4 py-2 bg-white/20 hover:bg-white/30 rounded-lg text-sm font-medium transition-colors">
                Baca Sekarang
            </a>
        </div>
    </div>
</section>

<!-- Statistics Section -->
<section class="py-20 bg-gray-900">
    <div class="w-full">
        <div class="container mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Statistik Portal Berita</h2>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto">Kami menyajikan informasi terkini dan komprehensif tentang kegiatan sekolah</p>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
            <div class="text-center group">
                <div class="bg-gray-800 rounded-2xl p-6 shadow-lg hover:shadow-xl transition-shadow duration-300">
                    <div class="text-4xl font-bold text-blue-600 mb-2 group-hover:scale-110 transition-transform duration-300" data-counter="{{ \App\Models\News::count() }}">0</div>
                    <div class="text-gray-300 font-medium">Artikel Terbit</div>
                </div>
            </div>
            <div class="text-center group">
                <div class="bg-gray-800 rounded-2xl p-6 shadow-lg hover:shadow-xl transition-shadow duration-300">
                    <div class="text-4xl font-bold text-indigo-600 mb-2 group-hover:scale-110 transition-transform duration-300" data-counter="{{ \App\Models\Category::count() }}">0</div>
                    <div class="text-gray-300 font-medium">Kategori Berita</div>
                </div>
            </div>
            <div class="text-center group">
                <div class="bg-gray-800 rounded-2xl p-6 shadow-lg hover:shadow-xl transition-shadow duration-300">
                    <div class="text-4xl font-bold text-green-600 mb-2 group-hover:scale-110 transition-transform duration-300" data-counter="{{ \App\Models\News::sum('views_count') }}">0</div>
                    <div class="text-gray-300 font-medium">Total Pembaca</div>
                </div>
            </div>
            <div class="text-center group">
                <div class="bg-gray-800 rounded-2xl p-6 shadow-lg hover:shadow-xl transition-shadow duration-300">
                    <div class="text-4xl font-bold text-orange-600 mb-2 group-hover:scale-110 transition-transform duration-300" data-counter="{{ \App\Models\Comment::where('approved', true)->count() }}">0</div>
                    <div class="text-gray-300 font-medium">Komentar Aktif</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured News Section -->
<section class="py-20 bg-gray-800" id="featured">
    <div class="w-full">
        <div class="container mx-auto px-6">
        <!-- Section Header -->
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">
                Berita <span class="text-transparent bg-clip-text bg-linear-to-r from-blue-600 to-indigo-600">Unggulan</span>
            </h2>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto">
                Temukan informasi terkini tentang pencapaian siswa, program unggulan, dan inovasi pembelajaran di sekolah kami
            </p>
        </div>

        @php
            $featuredNews = \Illuminate\Support\Facades\Cache::remember('homepage_featured_news', now()->addMinutes(10), function () {
                return \App\Models\News::with(['category', 'author'])
                    ->published()
                    ->latest('published_at')
                    ->take(6)
                    ->get();
            });
        @endphp

        @if($featuredNews->count() > 0)
            <!-- Main Featured Article -->
            @php $mainFeatured = $featuredNews->first(); @endphp
            <article class="mb-12" data-loading-container>
                <a href="{{ route('news.show', $mainFeatured) }}" class="group block">
                    <div class="bg-gray-700 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden">
                        <div class="md:flex">
                            <div class="md:w-1/2">
                                @if($mainFeatured->image_url)
                                    @php
                                        $imageSrc = str_starts_with($mainFeatured->image_url, 'http')
                                            ? $mainFeatured->image_url
                                            : (str_starts_with($mainFeatured->image_url, '/storage/')
                                                ? asset($mainFeatured->image_url)
                                                : asset('storage/' . $mainFeatured->image_url));
                                    @endphp
                                    <img
                                        src="{!! $imageSrc !!}"
                                        alt="{{ $mainFeatured->title }}"
                                        class="w-full h-64 md:h-full object-cover group-hover:scale-105 transition-transform duration-300"
                                        width="800"
                                        height="400"
                                        loading="eager"
                                    />
                                @else
                                    <div class="w-full h-64 md:h-full bg-linear-to-br from-blue-500 to-indigo-600 flex items-center justify-center">
                                        <div class="text-white text-center">
                                            <svg class="w-16 h-16 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                                            </svg>
                                            <p class="text-lg font-medium">Berita Utama</p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                            <div class="md:w-1/2 p-8">
                                <div class="flex items-center mb-4">
                                    @if($mainFeatured->category)
                                        <span class="inline-block px-3 py-1 bg-blue-900/50 text-blue-200 text-sm font-medium rounded-full">
                                            {{ $mainFeatured->category->name }}
                                        </span>
                                    @endif
                                    <span class="ml-auto text-gray-400 text-sm">
                                        {{ $mainFeatured->published_at->format('d M Y') }}
                                    </span>
                                </div>
                                <h3 class="text-2xl font-bold text-white mb-4 group-hover:text-blue-600 transition-colors duration-200">
                                    {{ $mainFeatured->title }}
                                </h3>
                                <p class="text-gray-300 mb-6 line-clamp-3">
                                    {{ Str::limit(strip_tags($mainFeatured->content), 200) }}
                                </p>
                                <div class="flex items-center">
                                    @if($mainFeatured->author)
                                        <div class="flex items-center">
                                            <div class="w-8 h-8 bg-gray-600 rounded-full mr-3"></div>
                                            <span class="text-gray-300 text-sm">{{ $mainFeatured->author->name }}</span>
                                        </div>
                                    @endif
                                    <span class="ml-auto text-blue-600 font-medium group-hover:text-blue-700">
                                        Baca Selengkapnya →
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </article>

            <!-- Secondary Featured Articles -->
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8" data-loading-container>
                @php $secondaryNews = $featuredNews->slice(1, 5); @endphp
                @foreach($secondaryNews as $news)
                    <article class="group" data-article-id="{{ $news->id }}">
                        <a href="{{ route('news.show', $news) }}" class="block">
                            <div class="bg-gray-700 rounded-xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden">
                                @if($news->image_url)
                                    @php
                                        $imageSrc = str_starts_with($news->image_url, 'http')
                                            ? $news->image_url
                                            : (str_starts_with($news->image_url, '/storage/')
                                                ? asset($news->image_url)
                                                : asset('storage/' . $news->image_url));
                                    @endphp
                                    <div class="h-48 overflow-hidden">
                                        <x-image
                                            src="{{ $imageSrc }}"
                                            alt="{{ $news->title }}"
                                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                                            width="400"
                                            height="240"
                                            loading="lazy"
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
                                        @if($news->category)
                                            <span class="inline-block px-2 py-1 bg-gray-600 text-gray-200 text-xs font-medium rounded-full">
                                                {{ $news->category->name }}
                                            </span>
                                        @endif
                                        <span class="ml-auto text-gray-400 text-xs">
                                            {{ $news->published_at->format('d M Y') }}
                                        </span>
                                    </div>
                                    <h3 class="text-lg font-semibold text-white mb-2 group-hover:text-blue-600 transition-colors duration-200 line-clamp-2">
                                        {{ $news->title }}
                                    </h3>
                                    <p class="text-gray-300 text-sm line-clamp-2">
                                        {{ Str::limit(strip_tags($news->content), 100) }}
                                    </p>
                                </div>
                            </div>
                        </a>
                    </article>
                @endforeach
            </div>
        @else
            <div class="text-center py-16">
                <div class="bg-gray-100 rounded-2xl p-12">
                    <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                    </svg>
                    <h3 class="text-xl font-semibold text-white mb-2">Belum Ada Berita</h3>
                    <p class="text-gray-300">Belum ada berita yang dipublikasikan. Silakan kembali lagi nanti.</p>
                </div>
            </div>
        @endif
    </div>
</section>

<!-- Call to Action Section -->
<section class="py-20 bg-linear-to-r from-blue-600 to-indigo-600">
    <div class="w-full">
        <div class="container mx-auto px-6">
        <div class="text-center max-w-4xl mx-auto">
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">
                Tetap Terhubung dengan <span class="text-yellow-300">SMK TI Bali Global</span>
            </h2>
            <p class="text-xl text-blue-100 mb-8">
                Dapatkan informasi terbaru tentang prestasi siswa, program unggulan, dan kegiatan sekolah langsung di inbox Anda
            </p>
            
            <form class="flex flex-col sm:flex-row gap-4 max-w-md mx-auto" action="#" method="POST">
                @csrf
                <input type="email" 
                       name="email" 
                       placeholder="Email Anda" 
                       required
                       class="flex-1 px-6 py-3 rounded-lg border-2 border-white/30 bg-white/10 backdrop-blur-sm text-white placeholder-blue-200 focus:outline-none focus:ring-2 focus:ring-white/50 focus:border-transparent">
                <button type="submit" class="px-8 py-3 bg-white text-blue-600 font-semibold rounded-lg hover:bg-blue-50 transition-colors duration-200 shadow-lg hover:shadow-xl">
                    Berlangganan
                </button>
            </form>
            
            <p class="text-blue-200 mt-6 text-sm">
                Kami menghargai privasi Anda. Berhenti berlangganan kapan saja.
            </p>
        </div>
    </div>
</section>

<!-- Quick Links Section -->
<section class="py-16 bg-surface border-y border-default">
    <div class="w-full">
        <div class="container-boxed">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-heading mb-4">Jelajahi Lebih Lanjut</h2>
            <p class="text-lg text-muted">Temukan informasi penting tentang sekolah dan program kami</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <a href="{{ \App\Models\Category::count() ? route('categories.show', \App\Models\Category::first()) : '#' }}" class="group bg-card rounded-xl border border-default p-6 hover:shadow-lg transition-all duration-300">
                <div class="w-12 h-12 bg-primary/10 rounded-lg flex items-center justify-center mb-4 group-hover:bg-primary/20 transition-colors duration-300">
                    <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-heading mb-2 group-hover:text-primary transition-colors duration-300">Kategori Berita</h3>
                <p class="text-muted text-sm">Jelajahi berita berdasarkan kategori yang tersedia</p>
            </a>
            
            <a href="{{ route('pages.about') }}" class="group bg-card rounded-xl border border-default p-6 hover:shadow-lg transition-all duration-300">
                <div class="w-12 h-12 bg-accent/10 rounded-lg flex items-center justify-center mb-4 group-hover:bg-accent/20 transition-colors duration-300">
                    <svg class="w-6 h-6 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-heading mb-2 group-hover:text-accent transition-colors duration-300">Tentang Sekolah</h3>
                <p class="text-muted text-sm">Kenali lebih dekat Padma School</p>
            </a>
            
            <a href="{{ route('pages.contact') }}" class="group bg-card rounded-xl border border-default p-6 hover:shadow-lg transition-all duration-300">
                <div class="w-12 h-12 bg-success/10 rounded-lg flex items-center justify-center mb-4 group-hover:bg-success/20 transition-colors duration-300">
                    <svg class="w-6 h-6 text-success" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-heading mb-2 group-hover:text-success transition-colors duration-300">Hubungi Kami</h3>
                <p class="text-muted text-sm">Dapatkan informasi lebih lanjut melalui kontak kami</p>
            </a>
        </div>
    </div>
</section>

<!-- Newsletter Section -->
<section class="py-16 relative overflow-hidden bg-linear-to-br from-blue-600 to-indigo-700">
    <div class="absolute inset-0 bg-pattern-dots"></div>

    <div class="relative w-full">
        <div class="container-boxed text-center">
        <div class="max-w-2xl mx-auto">
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">
                Tetap Terhubung dengan Kami
            </h2>
            <p class="text-lg text-white/90 mb-8">
                Dapatkan berita terkini, pengumuman penting, dan informasi eksklusif langsung di inbox Anda
            </p>
            
            <form action="{{ route('subscribe') }}" method="POST" class="flex flex-col sm:flex-row gap-3 max-w-md mx-auto">
                @csrf
                <div class="flex-1">
                    <input type="email" name="email" placeholder="Masukkan email Anda" required
                           class="w-full px-4 py-3 rounded-lg bg-white/10 backdrop-blur-sm border border-white/20 text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-white/30 focus:border-transparent">
                </div>
                <button type="submit" class="px-6 py-3 bg-white text-primary font-semibold rounded-lg hover:bg-gray-100 transition-all duration-300 transform hover:scale-105">
                    Berlangganan
                </button>
            </form>
            
            <p class="text-sm text-white/70 mt-4">
                Kami menghargai privasi Anda. Berhenti berlangganan kapan saja.
            </p>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const latestNewsBanner = document.getElementById('latest-news-banner');
    const latestNewsTitle = document.getElementById('latest-news-title');
    const latestNewsLink = document.getElementById('latest-news-link');

    let lastCheck = Date.now();
    let checkInterval;
    // Get featured news IDs from a data attribute to avoid Blade syntax issues
    let lastFeaturedNewsIds = JSON.parse(document.getElementById('featured-news-data').dataset.featuredIds || '[]');

    function checkForNewNews() {
        fetch('/api/news/recent-published?since=' + lastCheck)
            .then(response => response.json())
            .then(data => {
                if (data.news && data.news.length > 0) {
                    // Show the latest news banner
                    const latestNews = data.news[0];
                    latestNewsTitle.textContent = latestNews.title;
                    latestNewsLink.href = latestNews.url;

                    // Show banner with animation
                    latestNewsBanner.classList.remove('hidden');
                    latestNewsBanner.classList.add('animate-in', 'slide-in-from-top');

                    // Auto-hide after 30 seconds
                    setTimeout(() => {
                        latestNewsBanner.classList.add('hidden');
                    }, 30000);

                    // Check if we need to update featured news
                    updateFeaturedNewsIfNeeded(data.news);

                    lastCheck = Date.now();
                }
            })
            .catch(error => {
                console.log('Error checking for new news:', error);
            });
    }

    function updateFeaturedNewsIfNeeded(newNews) {
        // Check if any of the new news should be in the featured section
        const newFeaturedNews = newNews.filter(news => !lastFeaturedNewsIds.includes(news.id));

        if (newFeaturedNews.length > 0) {
            // Refresh the page to show updated featured news
            // Or we could implement AJAX update, but page refresh is simpler and ensures consistency
            setTimeout(() => {
                window.location.reload();
            }, 2000); // Small delay to let user see the banner first
        }
    }

    // Check for new news every 30 seconds (more frequent for featured news updates)
    checkInterval = setInterval(checkForNewNews, 30000);

    // Initial check after 5 seconds
    setTimeout(checkForNewNews, 5000);

    // Clean up on page unload
    window.addEventListener('beforeunload', function() {
        clearInterval(checkInterval);
    });
});
</script>

<!-- Hidden element to store featured news data -->
<div id="featured-news-data" data-featured-ids="@json($featuredNews->pluck('id')->toArray())" style="display: none;"></div>
@vite(['resources/js/home.js'])
@endpush
