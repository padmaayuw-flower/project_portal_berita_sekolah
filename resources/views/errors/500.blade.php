@extends('layouts.app')

@section('title', '500 - Kesalahan Server')

@section('content')
<section class="min-h-screen bg-linear-to-br from-purple-50 to-pink-100 flex items-center justify-center px-4 py-12 sm:px-6 lg:px-8">
    <div class="max-w-4xl w-full">
        <div class="text-center">
            <!-- 500 Hero Section -->
            <div class="mb-12">
                <div class="relative inline-block">
                    <div class="absolute inset-0 bg-linear-to-r from-purple-600 to-pink-500 rounded-full blur-3xl opacity-20 animate-pulse"></div>
                    <h1 class="relative text-8xl sm:text-9xl md:text-[12rem] font-black text-transparent bg-clip-text bg-linear-to-r from-purple-600 to-pink-500 leading-none">
                        500
                    </h1>
                </div>
            </div>

            <!-- Illustration -->
            <div class="mb-12">
                <div class="relative inline-block">
                    <div class="absolute inset-0 bg-purple-100 rounded-full blur-2xl opacity-50"></div>
                    <svg class="relative w-48 h-48 sm:w-64 sm:h-64 mx-auto text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"></path>
                    </svg>
                </div>
            </div>

            <!-- Title & Description -->
            <div class="mb-12">
                <h2 class="text-3xl sm:text-4xl md:text-5xl font-bold text-gray-900 mb-6">
                    Kesalahan Server Internal
                </h2>
                <p class="text-lg sm:text-xl text-gray-600 mb-8 max-w-2xl mx-auto leading-relaxed">
                    Oops! Terjadi kesalahan di sisi kami. 
                    Kami sedang bekerja untuk memperbaiki masalah ini. Silakan coba lagi nanti.
                </p>
            </div>

            <!-- Error Info Box -->
            <div class="max-w-md mx-auto mb-12 bg-purple-50 border-2 border-purple-200 rounded-2xl p-6 shadow-lg">
                <div class="flex items-start gap-3">
                    <svg class="w-6 h-6 text-purple-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <div class="text-left">
                        <h3 class="font-semibold text-purple-900 mb-1">Apa yang terjadi?</h3>
                        <p class="text-sm text-purple-700">
                            Server mengalami kondisi yang tidak terduga yang mencegah pemenuhan permintaan Anda. 
                            Tim teknis kami telah diberitahu dan sedang berusaha memecahkan masalah ini.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Suggestions -->
            <div class="max-w-lg mx-auto mb-12">
                <h3 class="text-lg font-semibold text-gray-900 mb-6">Apa yang bisa Anda lakukan?</h3>
                <div class="grid sm:grid-cols-2 gap-4 text-left">
                    <div class="flex items-start gap-3 p-4 bg-white rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow duration-300">
                        <svg class="w-5 h-5 text-blue-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                        <div>
                            <h4 class="font-medium text-gray-900 mb-1">Refresh Halaman</h4>
                            <p class="text-sm text-gray-600">Coba muat ulang halaman</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3 p-4 bg-white rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow duration-300">
                        <svg class="w-5 h-5 text-blue-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div>
                            <h4 class="font-medium text-gray-900 mb-1">Tunggu Sebentar</h4>
                            <p class="text-sm text-gray-600">Kembali lagi dalam beberapa menit</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3 p-4 bg-white rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow duration-300">
                        <svg class="w-5 h-5 text-blue-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                        <div>
                            <h4 class="font-medium text-gray-900 mb-1">Pulang ke Beranda</h4>
                            <p class="text-sm text-gray-600">Kunjungi homepage kami</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3 p-4 bg-white rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow duration-300">
                        <svg class="w-5 h-5 text-blue-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                        <div>
                            <h4 class="font-medium text-gray-900 mb-1">Hubungi Kami</h4>
                            <p class="text-sm text-gray-600">Laporkan masalahnya</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center mb-16">
                <button onclick="window.location.reload()" class="inline-flex items-center justify-center px-8 py-4 bg-purple-600 hover:bg-purple-700 text-white font-semibold rounded-2xl transition-all duration-300 shadow-lg hover:shadow-xl hover:scale-105 group">
                    <svg class="w-5 h-5 mr-2 group-hover:rotate-180 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                    Refresh Halaman
                </button>
                <a href="{{ route('home') }}" class="inline-flex items-center justify-center px-8 py-4 bg-white hover:bg-gray-50 text-gray-700 font-semibold rounded-2xl border-2 border-gray-200 transition-all duration-300 shadow-lg hover:shadow-xl hover:scale-105">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    Kembali ke Beranda
                </a>
                <a href="{{ route('pages.contact') }}" class="inline-flex items-center justify-center px-8 py-4 bg-white hover:bg-gray-50 text-gray-700 font-semibold rounded-2xl border-2 border-gray-200 transition-all duration-300 shadow-lg hover:shadow-xl hover:scale-105">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    Hubungi Support
                </a>
            </div>

            <!-- Error Code (for developers) -->
            @if(config('app.debug') && isset($exception))
                <div class="bg-red-50 border-2 border-red-200 rounded-2xl p-6 text-left shadow-lg">
                    <h4 class="font-mono text-sm font-bold text-red-900 mb-2">Informasi Debug:</h4>
                    <pre class="text-xs text-red-700 overflow-x-auto bg-white p-3 rounded-lg">{{ $exception->getMessage() }}</pre>
                </div>
            @endif
        </div>
    </div>
</section>
@endsection
