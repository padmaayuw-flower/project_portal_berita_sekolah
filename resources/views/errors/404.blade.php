@extends('layouts.app')

@section('title', '404 - Halaman Tidak Ditemukan')

@section('content')
<section class="min-h-screen bg-linear-to-br from-blue-50 to-indigo-100 flex items-center justify-center px-4 py-12 sm:px-6 lg:px-8">
    <div class="max-w-4xl w-full">
        <div class="text-center">
            <!-- 404 Hero Section -->
            <div class="mb-12">
                <div class="relative inline-block">
                    <div class="absolute inset-0 bg-linear-to-r from-blue-600 to-indigo-600 rounded-full blur-3xl opacity-20 animate-pulse"></div>
                    <h1 class="relative text-8xl sm:text-9xl md:text-[12rem] font-black text-transparent bg-clip-text bg-linear-to-r from-blue-600 to-indigo-600 leading-none">
                        404
                    </h1>
                </div>
            </div>

            <!-- Illustration -->
            <div class="mb-12">
                <div class="relative inline-block">
                    <div class="absolute inset-0 bg-blue-100 rounded-full blur-2xl opacity-50"></div>
                    <svg class="relative w-48 h-48 sm:w-64 sm:h-64 mx-auto text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>

            <!-- Title & Description -->
            <div class="mb-12">
                <h2 class="text-3xl sm:text-4xl md:text-5xl font-bold text-gray-900 mb-6">
                    Oops! Halaman Tidak Ditemukan
                </h2>
                <p class="text-lg sm:text-xl text-gray-600 mb-8 max-w-2xl mx-auto leading-relaxed">
                    Halaman yang Anda cari tidak ada atau telah dipindahkan. 
                    Tenang, Anda masih bisa menemukan banyak konten menarik lainnya di website kami.
                </p>
            </div>

            <!-- Search Box -->
            <div class="max-w-md mx-auto mb-12">
                <form action="{{ route('search') }}" method="GET" class="relative group">
                    <input 
                        type="text" 
                        name="q" 
                        placeholder="Cari berita..." 
                        class="w-full px-6 py-4 pr-12 rounded-2xl border-2 border-gray-200 bg-white text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 transition-all duration-300 shadow-lg hover:shadow-xl"
                    >
                    <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 p-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition-all duration-300 group-hover:scale-105">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </button>
                </form>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center mb-16">
                <a href="{{ route('home') }}" class="inline-flex items-center justify-center px-8 py-4 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-2xl transition-all duration-300 shadow-lg hover:shadow-xl hover:scale-105 group">
                    <svg class="w-5 h-5 mr-2 group-hover:rotate-12 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    Kembali ke Beranda
                </a>
                <a href="{{ route('pages.contact') }}" class="inline-flex items-center justify-center px-8 py-4 bg-white hover:bg-gray-50 text-gray-700 font-semibold rounded-2xl border-2 border-gray-200 transition-all duration-300 shadow-lg hover:shadow-xl hover:scale-105">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    Hubungi Kami
                </a>
            </div>

            <!-- Quick Links -->
            <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-8 shadow-xl border border-white/20">
                <p class="text-gray-600 mb-6 text-lg font-medium">Mungkin Anda tertarik dengan:</p>
                <div class="flex flex-wrap gap-3 justify-center">
                    @php
                        $categories = \App\Models\Category::withCount(['news' => function($query) {
                            $query->published();
                        }])->orderBy('name')->take(6)->get();
                    @endphp
                    @foreach($categories as $category)
                        <a href="{{ route('categories.show', $category) }}" class="px-6 py-3 bg-linear-to-r from-blue-50 to-indigo-50 hover:from-blue-100 hover:to-indigo-100 text-blue-700 hover:text-blue-800 rounded-full text-sm font-semibold transition-all duration-300 border border-blue-200 hover:border-blue-300 hover:scale-105 shadow-sm hover:shadow-md">
                            {{ $category->name }}
                            <span class="ml-2 text-xs bg-blue-600 text-white px-2 py-1 rounded-full">{{ $category->news_count }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
