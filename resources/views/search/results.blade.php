@extends('layouts.app')

@php
    $title = 'Hasil Pencarian - ' . ($query ?? 'Semua Berita');
    $description = 'Hasil pencarian berita ' . ($query ? 'untuk "' . $query . '"' : '') . ' di Portal Berita Sekolah Padma';
    $keywords = 'pencarian berita, hasil pencarian, portal berita sekolah';
@endphp

@section('content')
<!-- Hero Section -->
<section class="bg-linear-to-br from-blue-50 via-white to-indigo-50 py-16">
    <div class="container mx-auto px-6 text-center">
        <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
            Hasil <span class="text-transparent bg-clip-text bg-linear-to-r from-blue-600 to-indigo-600">Pencarian</span>
        </h1>
        @if($query)
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Menampilkan hasil untuk "<strong>{{ $query }}</strong>"
            </p>
        @endif
    </div>
</section>

<!-- Search & Filters Section -->
<section class="bg-white border-b border-gray-200 py-8">
    <div class="container mx-auto px-6">
        <!-- Advanced Search Form -->
        <div class="max-w-4xl mx-auto">
            <form action="{{ route('search') }}" method="GET" class="bg-gray-50 rounded-xl p-6 mb-6">
                <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-4 mb-4">
                    <!-- Search Query -->
                    <div>
                        <label for="q" class="block text-sm font-medium text-gray-700 mb-2">Kata Kunci</label>
                        <input type="text"
                               id="q"
                               name="q"
                               value="{{ $query }}"
                               placeholder="Cari berita..."
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>

                    <!-- Category Filter -->
                    <div>
                        <label for="category" class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                        <select id="category" name="category" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->slug }}" {{ $category == $cat->slug ? 'selected' : '' }}>
                                    {{ $cat->name }} ({{ $cat->news_count }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Date From -->
                    <div>
                        <label for="date_from" class="block text-sm font-medium text-gray-700 mb-2">Dari Tanggal</label>
                        <input type="date"
                               id="date_from"
                               name="date_from"
                               value="{{ $dateFrom }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>

                    <!-- Date To -->
                    <div>
                        <label for="date_to" class="block text-sm font-medium text-gray-700 mb-2">Sampai Tanggal</label>
                        <input type="date"
                               id="date_to"
                               name="date_to"
                               value="{{ $dateTo }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                </div>

                <!-- Sort Options -->
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <label class="text-sm font-medium text-gray-700">Urutkan:</label>
                        <select name="sort_by" class="px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="relevance" {{ $sortBy == 'relevance' ? 'selected' : '' }}>Relevansi</option>
                            <option value="newest" {{ $sortBy == 'newest' ? 'selected' : '' }}>Terbaru</option>
                            <option value="oldest" {{ $sortBy == 'oldest' ? 'selected' : '' }}>Terlama</option>
                            <option value="popular" {{ $sortBy == 'popular' ? 'selected' : '' }}>Terpopuler</option>
                        </select>
                    </div>

                    <div class="flex gap-2">
                        <button type="submit" class="px-6 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                            🔍 Cari
                        </button>
                        <a href="{{ route('search') }}" class="px-6 py-2 bg-gray-600 text-white font-medium rounded-lg hover:bg-gray-700 transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                            🔄 Reset
                        </a>
                    </div>
                </div>
            </form>

            <!-- Search Summary -->
            @if($query || $category || $dateFrom || $dateTo)
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                    <div class="flex items-center gap-2 text-blue-800">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span class="font-medium">Filter Aktif:</span>
                    </div>
                    <div class="mt-2 flex flex-wrap gap-2">
                        @if($query)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                Kata kunci: "{{ $query }}"
                                <a href="{{ request()->fullUrlWithQuery(['q' => null]) }}" class="ml-1 text-blue-600 hover:text-blue-800">×</a>
                            </span>
                        @endif
                        @if($category)
                            @php $catName = $categories->where('slug', $category)->first()?->name @endphp
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                Kategori: {{ $catName ?? $category }}
                                <a href="{{ request()->fullUrlWithQuery(['category' => null]) }}" class="ml-1 text-green-600 hover:text-green-800">×</a>
                            </span>
                        @endif
                        @if($dateFrom)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                Dari: {{ \Carbon\Carbon::parse($dateFrom)->format('d M Y') }}
                                <a href="{{ request()->fullUrlWithQuery(['date_from' => null]) }}" class="ml-1 text-purple-600 hover:text-purple-800">×</a>
                            </span>
                        @endif
                        @if($dateTo)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                Sampai: {{ \Carbon\Carbon::parse($dateTo)->format('d M Y') }}
                                <a href="{{ request()->fullUrlWithQuery(['date_to' => null]) }}" class="ml-1 text-indigo-600 hover:text-indigo-800">×</a>
                            </span>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>

<!-- Search Results -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-6">
        @if($news->count() > 0)
            <!-- Results Header -->
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-2xl font-bold text-gray-900">
                    Ditemukan {{ $news->total() }} berita
                </h2>
                <div class="text-sm text-gray-600">
                    Halaman {{ $news->currentPage() }} dari {{ $news->lastPage() }}
                </div>
            </div>

            <!-- News Grid -->
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($news as $article)
                    <article class="group">
                        <a href="{{ route('news.show', $article) }}" class="block">
                            <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden">
                                @if($article->image_url)
                                    @php
                                        $imageSrc = str_starts_with($article->image_url, 'http')
                                            ? $article->image_url
                                            : (str_starts_with($article->image_url, '/storage/')
                                                ? asset($article->image_url)
                                                : asset('storage/' . $article->image_url));
                                    @endphp
                                    <div class="h-48 overflow-hidden">
                                        <x-image
                                            src="{{ $imageSrc }}"
                                            alt="{{ $article->title }}"
                                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300 lazy-image"
                                            width="400"
                                            height="240"
                                            loading="lazy"
                                            data-src="{{ $imageSrc }}"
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
                {{ $news->appends(request()->query())->links('pagination::tailwind') }}
            </div>
        @else
            <!-- No Results -->
            <div class="text-center py-16">
                <div class="bg-gray-100 rounded-2xl p-12 max-w-2xl mx-auto">
                    <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.5 9.5l4 4m0-4l-4 4"></path>
                    </svg>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Tidak Ada Hasil</h3>
                    <p class="text-gray-600 mb-6">
                        @if($query)
                            Tidak ditemukan berita yang cocok dengan "<strong>{{ $query }}</strong>".
                        @else
                            Tidak ada berita yang sesuai dengan filter yang dipilih.
                        @endif
                    </p>
                    <div class="flex flex-col sm:flex-row gap-3 justify-center">
                        <a href="{{ route('search') }}" class="inline-flex items-center px-6 py-3 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors duration-200">
                            🔄 Cari Ulang
                        </a>
                        <a href="{{ route('news.index') }}" class="inline-flex items-center px-6 py-3 bg-gray-600 text-white font-medium rounded-lg hover:bg-gray-700 transition-colors duration-200">
                            📄 Lihat Semua Berita
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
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

    // Auto-submit form when filters change (optional enhancement)
    const filterInputs = document.querySelectorAll('select[name="category"], select[name="sort_by"]');
    filterInputs.forEach(input => {
        input.addEventListener('change', function() {
            // Optional: auto-submit on filter change
            // this.closest('form').submit();
        });
    });

    // Clear individual filters
    const filterTags = document.querySelectorAll('.filter-tag a');
    filterTags.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const url = this.href;
            window.location.href = url;
        });
    });
});
</script>
@endpush
