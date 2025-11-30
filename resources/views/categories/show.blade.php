@extends('layouts.app')

@php
    $title = $category->name . ' - Kategori Berita';
    $description = 'Jelajahi semua berita dalam kategori ' . $category->name . '. ' . ($category->description ?? 'Temukan artikel terkini tentang topik ini.');
    $keywords = $category->name . ', berita, artikel, ' . $category->name . ', Padma School';
    $image = asset('images/og-category.jpg');
    $type = 'website';

    // Structured data for category page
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
    <div class="container mx-auto px-6">
        <div class="text-center max-w-4xl mx-auto">
            <!-- Category Icon -->
            <div class="inline-flex items-center justify-center w-20 h-20 bg-blue-100 rounded-2xl mb-6">
                <svg class="w-10 h-10 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                </svg>
            </div>

            <!-- Category Title -->
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
                Kategori <span class="text-transparent bg-clip-text bg-linear-to-r from-blue-600 to-indigo-600">{{ $category->name }}</span>
            </h1>

            <!-- Category Description -->
            @if($category->description)
                <p class="text-xl text-gray-600 mb-6 max-w-2xl mx-auto">
                    {{ $category->description }}
                </p>
            @endif

            <!-- Stats -->
            <div class="flex items-center justify-center gap-8 mb-8">
                <div class="text-center">
                    <div class="text-3xl font-bold text-blue-600 mb-1">{{ $news->total() }}</div>
                    <div class="text-sm text-gray-500">Artikel</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-bold text-indigo-600 mb-1">{{ $news->sum('views_count') }}</div>
                    <div class="text-sm text-gray-500">Total Views</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-bold text-purple-600 mb-1">{{ $news->sum('comments_count') }}</div>
                    <div class="text-sm text-gray-500">Komentar</div>
                </div>
            </div>

            <!-- Back to Categories -->
            <div class="flex justify-center">
                <a href="{{ route('news.index') }}" class="inline-flex items-center px-6 py-3 border-2 border-gray-300 text-gray-700 font-semibold rounded-lg hover:border-blue-500 hover:text-blue-600 transition-colors duration-200">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Lihat Semua Kategori
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Breadcrumbs
<section class="bg-white border-b border-gray-200 py-4">
    <div class="container mx-auto px-6">
        <nav class="flex items-center text-sm" aria-label="Breadcrumb">
            <ol class="inline-flex items-center gap-2">
                <li>
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-gray-500 hover:text-blue-600 transition-colors duration-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                        Beranda
                    </a>
                </li>
                <li aria-hidden="true">
                    <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                    </svg>
                </li>
                <li>
                    <a href="{{ route('news.index') }}" class="text-gray-500 hover:text-blue-600 transition-colors duration-200">
                        Berita
                    </a>
                </li>
                <li aria-hidden="true">
                    <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                    </svg>
                </li>
                <li class="text-gray-900 font-medium" aria-current="page">
                    {{ $category->name }}
                </li>
            </ol>
        </nav>
    </div>
</section> -->

<!-- Articles Section -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-6 max-w-7xl">
        @if($news->count() > 0)
            <!-- Section Header -->
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">
                    Artikel dalam <span class="text-transparent bg-clip-text bg-linear-to-r from-blue-600 to-indigo-600">{{ $category->name }}</span>
                </h2>
                <p class="text-gray-600 max-w-2xl mx-auto">
                    Temukan semua artikel terkini dalam kategori ini
                </p>
            </div>

            <!-- Articles Grid -->
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($news as $article)
                    <article class="group bg-white rounded-xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden">
                        <a href="{{ route('news.show', $article) }}" class="block">
                            <!-- Article Image -->
                            <div class="relative overflow-hidden aspect-video">
                                @if($article->image_url)
                                    @php
                                        $imageSrc = str_starts_with($article->image_url, 'http')
                                            ? $article->image_url
                                            : (str_starts_with($article->image_url, '/storage/')
                                                ? asset($article->image_url)
                                                : asset('storage/' . $article->image_url));
                                    @endphp
                                    <x-image
                                        src="{{ $imageSrc }}"
                                        alt="{{ $article->title }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                        width="400"
                                        height="240"
                                        loading="lazy"
                                    />
                                @else
                                    <div class="w-full h-full bg-linear-to-br from-gray-100 to-gray-200 flex items-center justify-center">
                                        <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                                        </svg>
                                    </div>
                                @endif

                                <!-- Category Badge -->
                                <div class="absolute top-4 left-4">
                                    <span class="inline-block px-3 py-1 bg-blue-600 text-white text-xs font-medium rounded-full">
                                        {{ $category->name }}
                                    </span>
                                </div>
                            </div>

                            <!-- Article Content -->
                            <div class="p-6">
                                <!-- Meta Info -->
                                <div class="flex items-center gap-4 text-sm text-gray-500 mb-3">
                                    <div class="flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                        <span>{{ $article->published_at->format('d M Y') }}</span>
                                    </div>
                                </div>

                                <!-- Title -->
                                <h3 class="text-lg font-semibold text-gray-900 mb-3 line-clamp-2 group-hover:text-blue-600 transition-colors duration-200">
                                    {{ $article->title }}
                                </h3>

                                <!-- Excerpt -->
                                <p class="text-gray-600 text-sm line-clamp-3 mb-4">
                                    {{ $article->excerpt ?? Str::limit(strip_tags($article->content), 120) }}
                                </p>

                                <!-- Footer -->
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        @if($article->author)
                                            <div class="w-6 h-6 bg-gray-200 rounded-full flex items-center justify-center">
                                                <span class="text-xs font-medium text-gray-600">
                                                    {{ substr($article->author->name, 0, 1) }}
                                                </span>
                                            </div>
                                            <span class="text-sm text-gray-500">{{ $article->author->name }}</span>
                                        @endif
                                    </div>

                                    <div class="flex items-center gap-3 text-sm text-gray-500">
                                        @if($article->views_count)
                                            <div class="flex items-center gap-1">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                </svg>
                                                <span>{{ number_format($article->views_count) }}</span>
                                            </div>
                                        @endif
                                        @if($article->comments_count)
                                            <div class="flex items-center gap-1">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                                </svg>
                                                <span>{{ $article->comments_count }}</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </a>
                    </article>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-16 flex justify-center">
                {{ $news->links('pagination::tailwind') }}
            </div>
        @else
            <!-- Empty State -->
            <div class="text-center py-20">
                <div class="bg-white rounded-2xl p-16 max-w-2xl mx-auto shadow-lg">
                    <div class="w-24 h-24 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-12 h-12 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Belum Ada Artikel</h3>
                    <p class="text-gray-600 text-lg mb-8 max-w-md mx-auto">
                        Kategori ini belum memiliki artikel. Kami sedang menyiapkan konten menarik untuk kategori {{ $category->name }}.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <a href="{{ route('news.index') }}" class="inline-flex items-center px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition-colors duration-200">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                            </svg>
                            Jelajahi Berita Lain
                        </a>
                        <a href="{{ route('home') }}" class="inline-flex items-center px-6 py-3 border-2 border-gray-300 text-gray-700 font-semibold rounded-lg hover:border-blue-500 hover:text-blue-600 transition-colors duration-200">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                            </svg>
                            Kembali ke Beranda
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>

<!-- Related Categories -->
@if($news->count() > 0)
<section class="py-16 bg-white">
    <div class="container mx-auto px-6 max-w-6xl">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Kategori Lainnya</h2>
            <p class="text-gray-600">Jelajahi kategori berita lainnya</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @php
                $otherCategories = \App\Models\Category::where('id', '!=', $category->id)
                    ->withCount(['news' => function($query) {
                        $query->published();
                    }])
                    ->orderBy('news_count', 'desc')
                    ->take(4)
                    ->get();
            @endphp

            @foreach($otherCategories as $otherCategory)
                <a href="{{ route('categories.show', $otherCategory) }}" class="group bg-gray-50 rounded-xl p-6 hover:bg-blue-50 hover:shadow-lg transition-all duration-300 text-center">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mx-auto mb-4 group-hover:bg-blue-200 transition-colors duration-300">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-2 group-hover:text-blue-600 transition-colors duration-200">
                        {{ $otherCategory->name }}
                    </h3>
                    <p class="text-sm text-gray-500">
                        {{ $otherCategory->news_count }} artikel
                    </p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection