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

@section('content')
<!-- News Notification Component -->
<x-news-notification />

<!-- Hero Section -->
<section class="relative bg-linear-to-br from-blue-50 via-white to-indigo-50 py-20 overflow-hidden -mt-px">
    <!-- Background Pattern -->
    <div class="absolute inset-0 opacity-30">
        <div class="absolute top-10 left-10 w-20 h-20 bg-blue-200 rounded-full blur-xl"></div>
        <div class="absolute top-40 right-20 w-32 h-32 bg-indigo-200 rounded-full blur-xl"></div>
        <div class="absolute bottom-20 left-1/4 w-24 h-24 bg-purple-200 rounded-full blur-xl"></div>
    </div>

    <div class="relative container mx-auto px-6">
        <div class="text-center max-w-5xl mx-auto">
            <!-- Badge -->
            <div class="inline-flex items-center px-4 py-2 rounded-full bg-blue-100 text-blue-700 text-sm font-medium mb-6 animate-fade-in">
                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                Portal Berita Resmi Padma School
            </div>

            <!-- Main Headline -->
            <h1 class="text-5xl md:text-6xl lg:text-7xl font-bold text-gray-900 mb-6 leading-tight">
                <span class="block mb-2">Wujudkan</span>
                <span class="block text-transparent bg-clip-text bg-linear-to-r from-blue-600 via-indigo-600 to-purple-600 animate-gradient">
                    Masa Depan Digital
                </span>
                <span class="block text-2xl md:text-3xl lg:text-4xl font-normal text-gray-600 mt-4">
                    Indonesia
                </span>
            </h1>

            <!-- Subheading -->
            <p class="text-xl md:text-2xl text-gray-600 mb-8 max-w-3xl mx-auto leading-relaxed">
                Portal berita resmi yang menginspirasi <span class="font-semibold text-blue-600">pencapaian siswa</span>,
                <span class="font-semibold text-indigo-600">inovasi pembelajaran</span>, dan
                <span class="font-semibold text-purple-600">kolaborasi industri teknologi</span> terkini
            </p>

            <!-- Feature Highlights -->
            <div class="flex flex-wrap justify-center gap-6 mb-10">
                <div class="flex items-center gap-2 bg-white/80 backdrop-blur-sm px-4 py-2 rounded-full shadow-sm">
                    <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
                    <span class="text-sm font-medium text-gray-700">Berita Terkini</span>
                </div>
                <div class="flex items-center gap-2 bg-white/80 backdrop-blur-sm px-4 py-2 rounded-full shadow-sm">
                    <div class="w-2 h-2 bg-blue-500 rounded-full animate-pulse"></div>
                    <span class="text-sm font-medium text-gray-700">Prestasi Siswa</span>
                </div>
                <div class="flex items-center gap-2 bg-white/80 backdrop-blur-sm px-4 py-2 rounded-full shadow-sm">
                    <div class="w-2 h-2 bg-purple-500 rounded-full animate-pulse"></div>
                    <span class="text-sm font-medium text-gray-700">Inovasi Teknologi</span>
                </div>
            </div>

            <!-- CTA Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                <a href="{{ route('news.index') }}" class="group inline-flex items-center px-8 py-4 bg-linear-to-r from-blue-600 to-indigo-600 text-white font-semibold rounded-xl hover:from-blue-700 hover:to-indigo-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105">
                    <svg class="w-5 h-5 mr-3 group-hover:animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                    </svg>
                    Jelajahi Berita
                    <svg class="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>

                <a href="#featured" class="group inline-flex items-center px-8 py-4 border-2 border-gray-300 text-gray-700 font-semibold rounded-xl hover:border-blue-500 hover:text-blue-600 hover:bg-blue-50 transition-all duration-300 shadow-md hover:shadow-lg">
                    <svg class="w-5 h-5 mr-3 group-hover:animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                    Lihat Highlight
                    <svg class="w-4 h-4 ml-2 group-hover:translate-y-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                    </svg>
                </a>
            </div>

            <!-- Stats Preview -->
            <div class="mt-16 grid grid-cols-3 gap-8 max-w-2xl mx-auto">
                <div class="text-center">
                    <div class="text-2xl md:text-3xl font-bold text-blue-600 mb-1">{{ \App\Models\News::count() }}+</div>
                    <div class="text-sm text-gray-500">Artikel</div>
                </div>
                <div class="text-center">
                    <div class="text-2xl md:text-3xl font-bold text-indigo-600 mb-1">{{ \App\Models\Category::count() }}+</div>
                    <div class="text-sm text-gray-500">Kategori</div>
                </div>
                <div class="text-center">
                    <div class="text-2xl md:text-3xl font-bold text-purple-600 mb-1">{{ number_format(\App\Models\News::sum('views_count'), 0) }}</div>
                    <div class="text-sm text-gray-500">Pembaca</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scroll Indicator -->
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
        </svg>
    </div>
</section>

<style>
@keyframes gradient {
    0%, 100% { background-size: 200% 200%; background-position: left center; }
    50% { background-size: 200% 200%; background-position: right center; }
}
.animate-gradient {
    animation: gradient 3s ease infinite;
    background-size: 200% 200%;
}
.animate-fade-in {
    animation: fadeIn 1s ease-out;
}
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>

<!-- Stats Section -->
<section class="bg-white py-16">
    <div class="container mx-auto px-6">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Statistik Portal</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Kami menyajikan informasi terkini dan komprehensif tentang kegiatan sekolah</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <div class="text-center">
                <div class="bg-white rounded-xl p-6 shadow-md border border-gray-100">
                    <div class="text-3xl font-bold text-blue-600 mb-2" data-counter="{{ \App\Models\News::count() }}">0</div>
                    <div class="text-gray-600 font-medium">Artikel Terbit</div>
                </div>
            </div>
            <div class="text-center">
                <div class="bg-white rounded-xl p-6 shadow-md border border-gray-100">
                    <div class="text-3xl font-bold text-indigo-600 mb-2" data-counter="{{ \App\Models\Category::count() }}">0</div>
                    <div class="text-gray-600 font-medium">Kategori Berita</div>
                </div>
            </div>
            <div class="text-center">
                <div class="bg-white rounded-xl p-6 shadow-md border border-gray-100">
                    <div class="text-3xl font-bold text-green-600 mb-2" data-counter="{{ \App\Models\News::sum('views_count') }}">0</div>
                    <div class="text-gray-600 font-medium">Total Pembaca</div>
                </div>
            </div>
            <div class="text-center">
                <div class="bg-white rounded-xl p-6 shadow-md border border-gray-100">
                    <div class="text-3xl font-bold text-orange-600 mb-2" data-counter="{{ \App\Models\Comment::where('approved', true)->count() }}">0</div>
                    <div class="text-gray-600 font-medium">Komentar Aktif</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured News Section -->
<section class="py-16 bg-gray-50" id="featured">
    <div class="container mx-auto px-6">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">
                Berita <span class="text-transparent bg-clip-text bg-linear-to-r from-blue-600 to-indigo-600">Unggulan</span>
            </h2>
            <p class="text-gray-600 max-w-2xl mx-auto">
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
            <article class="mb-12">
                <a href="{{ route('news.show', $mainFeatured) }}" class="group block">
                    <div class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 overflow-hidden">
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
                                    <div class="h-64 md:h-full overflow-hidden">
                                        <x-image
                                            src="{{ $imageSrc }}"
                                            alt="{{ $mainFeatured->title }}"
                                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                                            width="600"
                                            height="400"
                                            loading="eager"
                                        />
                                    </div>
                                @else
                                    <div class="h-64 md:h-full bg-linear-to-br from-blue-100 to-indigo-100 flex items-center justify-center">
                                        <div class="text-center text-blue-600">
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
                                        <span class="inline-block px-3 py-1 bg-blue-100 text-blue-700 text-sm font-medium rounded-full">
                                            {{ $mainFeatured->category->name }}
                                        </span>
                                    @endif
                                    <span class="ml-auto text-gray-500 text-sm">
                                        {{ $mainFeatured->published_at->format('d M Y') }}
                                    </span>
                                </div>
                                <h3 class="text-2xl font-bold text-gray-900 mb-4 group-hover:text-blue-600 transition-colors duration-200">
                                    {{ $mainFeatured->title }}
                                </h3>
                                <p class="text-gray-600 mb-6 line-clamp-3">
                                    {{ Str::limit(strip_tags($mainFeatured->content), 200) }}
                                </p>
                                <div class="flex items-center">
                                    @if($mainFeatured->author)
                                        <div class="flex items-center">
                                            <div class="w-8 h-8 bg-gray-200 rounded-full mr-3"></div>
                                            <span class="text-gray-600 text-sm">{{ $mainFeatured->author->name }}</span>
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
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @php $secondaryNews = $featuredNews->slice(1, 5); @endphp
                @foreach($secondaryNews as $news)
                    <article class="group">
                        <a href="{{ route('news.show', $news) }}" class="block">
                            <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden">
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
                                    <div class="h-48 bg-linear-to-br from-gray-200 to-gray-300 flex items-center justify-center">
                                        <svg class="w-12 h-12 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                                        </svg>
                                    </div>
                                @endif
                                <div class="p-6">
                                    <div class="flex items-center mb-3">
                                        @if($news->category)
                                            <span class="inline-block px-2 py-1 bg-gray-100 text-gray-700 text-xs font-medium rounded-full">
                                                {{ $news->category->name }}
                                            </span>
                                        @endif
                                        <span class="ml-auto text-gray-500 text-xs">
                                            {{ $news->published_at->format('d M Y') }}
                                        </span>
                                    </div>
                                    <h3 class="text-lg font-semibold text-gray-900 mb-2 group-hover:text-blue-600 transition-colors duration-200 line-clamp-2">
                                        {{ $news->title }}
                                    </h3>
                                    <p class="text-gray-600 text-sm line-clamp-2">
                                        {{ Str::limit(strip_tags($news->content), 100) }}
                                    </p>
                                </div>
                            </div>
                        </a>
                    </article>
                @endforeach
            </div>

            <!-- View All News Button -->
            <div class="text-center mt-12">
                <a href="{{ route('news.index') }}" class="inline-flex items-center px-8 py-4 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition-colors duration-200 shadow-lg hover:shadow-xl">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                    </svg>
                    Lihat Semua Berita
                </a>
            </div>
        @else
            <div class="text-center py-16">
                <div class="bg-white rounded-xl p-12 max-w-2xl mx-auto shadow-md">
                    <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                    </svg>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Belum Ada Berita</h3>
                    <p class="text-gray-600">Belum ada berita yang dipublikasikan. Silakan kembali lagi nanti.</p>
                </div>
            </div>
        @endif
    </div>
</section>

<!-- Quick Links Section -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-6">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Jelajahi Lebih Lanjut</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Temukan informasi penting tentang sekolah dan program kami</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <a href="{{ \App\Models\Category::count() ? route('categories.show', \App\Models\Category::first()) : '#' }}" class="group bg-white rounded-xl border border-gray-200 p-6 hover:shadow-lg transition-all duration-300 hover:border-blue-200">
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4 group-hover:bg-blue-200 transition-colors duration-300">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2 group-hover:text-blue-600 transition-colors duration-300">Kategori Berita</h3>
                <p class="text-gray-600 text-sm">Jelajahi berita berdasarkan kategori yang tersedia</p>
            </a>

            <a href="{{ route('pages.about') }}" class="group bg-white rounded-xl border border-gray-200 p-6 hover:shadow-lg transition-all duration-300 hover:border-indigo-200">
                <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center mb-4 group-hover:bg-indigo-200 transition-colors duration-300">
                    <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2 group-hover:text-indigo-600 transition-colors duration-300">Tentang Sekolah</h3>
                <p class="text-gray-600 text-sm">Kenali lebih dekat SMK TI Bali Global Badung</p>
            </a>

            <a href="{{ route('pages.contact') }}" class="group bg-white rounded-xl border border-gray-200 p-6 hover:shadow-lg transition-all duration-300 hover:border-green-200">
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mb-4 group-hover:bg-green-200 transition-colors duration-300">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2 group-hover:text-green-600 transition-colors duration-300">Hubungi Kami</h3>
                <p class="text-gray-600 text-sm">Dapatkan informasi lebih lanjut melalui kontak kami</p>
            </a>
        </div>
    </div>
</section>

<!-- Newsletter Section -->
<section class="py-16 bg-linear-to-r from-blue-600 to-indigo-600">
    <div class="container mx-auto px-6">
        <div class="text-center max-w-2xl mx-auto">
            <h2 class="text-3xl font-bold text-white mb-4">
                Tetap Terhubung dengan Kami
            </h2>
            <p class="text-blue-100 mb-8">
                Dapatkan berita terkini, pengumuman penting, dan informasi eksklusif langsung di inbox Anda
            </p>

            <form action="{{ route('subscribe') }}" method="POST" class="flex flex-col sm:flex-row gap-3 max-w-md mx-auto">
                @csrf
                <div class="flex-1">
                    <input type="email" name="email" placeholder="Masukkan email Anda" required
                           class="w-full px-4 py-3 rounded-lg bg-white/10 backdrop-blur-sm border border-white/20 text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-white/30 focus:border-transparent">
                </div>
                <button type="submit" class="px-6 py-3 bg-white text-blue-600 font-semibold rounded-lg hover:bg-gray-100 transition-all duration-300 transform hover:scale-105">
                    Berlangganan
                </button>
            </form>

            <p class="text-blue-200 mt-4 text-sm">
                Kami menghargai privasi Anda. Berhenti berlangganan kapan saja.
            </p>
        </div>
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
});
</script>

<!-- Hidden element to store featured news data -->
<div id="featured-news-data" data-featured-ids="@json($featuredNews->pluck('id')->toArray())" style="display: none;"></div>
@endpush
