@extends('layouts.app')

@section('title', '403 - Akses Ditolak')

@section('content')
<section class="min-h-screen bg-linear-to-br from-red-50 to-orange-100 flex items-center justify-center px-4 py-12 sm:px-6 lg:px-8">
    <div class="max-w-4xl w-full">
        <div class="text-center">
            <!-- 403 Hero Section -->
            <div class="mb-12">
                <div class="relative inline-block">
                    <div class="absolute inset-0 bg-linear-to-r from-red-600 to-orange-500 rounded-full blur-3xl opacity-20 animate-pulse"></div>
                    <h1 class="relative text-8xl sm:text-9xl md:text-[12rem] font-black text-transparent bg-clip-text bg-linear-to-r from-red-600 to-orange-500 leading-none">
                        403
                    </h1>
                </div>
            </div>

            <!-- Illustration -->
            <div class="mb-12">
                <div class="relative inline-block">
                    <div class="absolute inset-0 bg-red-100 rounded-full blur-2xl opacity-50"></div>
                    <svg class="relative w-48 h-48 sm:w-64 sm:h-64 mx-auto text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                </div>
            </div>

            <!-- Title & Description -->
            <div class="mb-12">
                <h2 class="text-3xl sm:text-4xl md:text-5xl font-bold text-gray-900 mb-6">
                    Akses Ditolak
                </h2>
                <p class="text-lg sm:text-xl text-gray-600 mb-8 max-w-2xl mx-auto leading-relaxed">
                    Anda tidak memiliki izin untuk mengakses halaman ini. 
                    Area ini dibatasi hanya untuk pengguna yang berwenang.
                </p>
            </div>

            <!-- Message Box -->
            <div class="max-w-md mx-auto mb-12 bg-red-50 border-2 border-red-200 rounded-2xl p-6 shadow-lg">
                <div class="flex items-start gap-3">
                    <svg class="w-6 h-6 text-red-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                    <div class="text-left">
                        <h3 class="font-semibold text-red-900 mb-1">Otorisasi Diperlukan</h3>
                        <p class="text-sm text-red-700">
                            Jika Anda yakin seharusnya memiliki akses ke halaman ini, 
                            silakan hubungi administrator atau login dengan akun yang berwenang.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('home') }}" class="inline-flex items-center justify-center px-8 py-4 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-2xl transition-all duration-300 shadow-lg hover:shadow-xl hover:scale-105 group">
                    <svg class="w-5 h-5 mr-2 group-hover:rotate-12 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    Kembali ke Beranda
                </a>
                @guest
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-8 py-4 bg-white hover:bg-gray-50 text-gray-700 font-semibold rounded-2xl border-2 border-gray-200 transition-all duration-300 shadow-lg hover:shadow-xl hover:scale-105">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                        </svg>
                        Login
                    </a>
                @endguest
                <a href="{{ route('pages.contact') }}" class="inline-flex items-center justify-center px-8 py-4 bg-white hover:bg-gray-50 text-gray-700 font-semibold rounded-2xl border-2 border-gray-200 transition-all duration-300 shadow-lg hover:shadow-xl hover:scale-105">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    Hubungi Admin
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
