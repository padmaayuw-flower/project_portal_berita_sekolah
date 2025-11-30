@extends('layouts.app')

@php
    $title = isset($isAdminLogin) && $isAdminLogin ? 'Admin Login - Padma School' : 'Login - Padma School';
    $description = isset($isAdminLogin) && $isAdminLogin ? 'Masuk ke panel admin portal berita Padma School' : 'Masuk ke akun Anda di portal berita Padma School';
    $keywords = 'login, masuk, autentikasi, Padma School, portal berita sekolah';
@endphp

@section('content')
<section class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100 relative overflow-hidden">
    <!-- Animated Background Elements -->
    <div class="absolute inset-0">
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-blue-400/10 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-indigo-400/10 rounded-full blur-3xl animate-pulse delay-1000"></div>
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-64 h-64 bg-purple-400/5 rounded-full blur-2xl animate-pulse delay-500"></div>
    </div>

    <div class="relative min-h-screen flex items-center justify-center px-4 py-12 sm:px-6 lg:px-8">
        <div class="w-full max-w-md">
            <!-- Main Card -->
            <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-2xl border border-white/30 p-8 sm:p-10 relative overflow-hidden">
                <!-- Subtle inner glow -->
                <div class="absolute inset-0 bg-gradient-to-br from-blue-50/50 to-indigo-50/50 rounded-3xl"></div>

                <div class="relative">
                    <!-- Header Section -->
                    <div class="text-center mb-10">
                        <!-- Logo/Icon -->
                        <div class="mx-auto w-20 h-20 bg-gradient-to-br from-blue-600 via-blue-700 to-indigo-700 rounded-2xl flex items-center justify-center mb-6 shadow-xl transform hover:scale-105 transition-transform duration-300">
                            <svg class="w-10 h-10 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>

                        <!-- Title -->
                        <h1 class="text-3xl font-bold text-gray-900 mb-3 tracking-tight">
                            {{ (isset($isAdminLogin) && $isAdminLogin) ? 'Admin Portal' : 'Selamat Datang' }}
                        </h1>

                        <!-- Subtitle -->
                        <p class="text-gray-600 text-lg leading-relaxed">
                            {{ (isset($isAdminLogin) && $isAdminLogin) ? 'Akses panel administrasi' : 'Masuk ke akun Anda' }}
                        </p>

                        <!-- Role Switcher -->
                        <div class="mt-6">
                            @if(isset($isAdminLogin) && $isAdminLogin)
                                <a href="{{ route('login') }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-blue-600 hover:text-blue-700 bg-blue-50 hover:bg-blue-100 rounded-full transition-all duration-200 hover:shadow-md">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                                    </svg>
                                    Masuk sebagai Siswa
                                </a>
                            @else
                                <a href="{{ route('admin.login') }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-indigo-600 hover:text-indigo-700 bg-indigo-50 hover:bg-indigo-100 rounded-full transition-all duration-200 hover:shadow-md">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                    </svg>
                                    Masuk sebagai Admin
                                </a>
                            @endif
                        </div>
                    </div>

                    <!-- Success Message -->
                    @if(session('status'))
                        <div class="mb-8 p-4 bg-gradient-to-r from-green-50 to-emerald-50 border border-green-200 rounded-2xl shadow-sm">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <p class="text-sm text-green-800 font-medium">{{ session('status') }}</p>
                            </div>
                        </div>
                    @endif

                    <!-- Login Form -->
                    <form method="POST" action="{{ (isset($isAdminLogin) && $isAdminLogin) ? route('admin.login') : route('login') }}" class="space-y-6">
                        @csrf

                        <!-- Email Field -->
                        <div class="space-y-2">
                            <label for="email" class="block text-sm font-semibold text-gray-700 tracking-wide">Email Address</label>
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400 group-focus-within:text-blue-500 transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                                    class="w-full pl-12 pr-4 py-4 border-2 border-gray-200 rounded-2xl bg-white/70 backdrop-blur-sm text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 transition-all duration-300 hover:border-gray-300 hover:bg-white/90 shadow-sm hover:shadow-md"
                                    placeholder="your@email.com">
                            </div>
                            @error('email')
                                <div class="flex items-center gap-2 text-sm text-red-600 bg-red-50 px-3 py-2 rounded-lg border border-red-200">
                                    <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                    </svg>
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Password Field -->
                        <div class="space-y-2">
                            <label for="password" class="block text-sm font-semibold text-gray-700 tracking-wide">Password</label>
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400 group-focus-within:text-blue-500 transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                    </svg>
                                </div>
                                <input type="password" name="password" id="password" required
                                    class="w-full pl-12 pr-4 py-4 border-2 border-gray-200 rounded-2xl bg-white/70 backdrop-blur-sm text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 transition-all duration-300 hover:border-gray-300 hover:bg-white/90 shadow-sm hover:shadow-md"
                                    placeholder="••••••••">
                            </div>
                            @error('password')
                                <div class="flex items-center gap-2 text-sm text-red-600 bg-red-50 px-3 py-2 rounded-lg border border-red-200">
                                    <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                    </svg>
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Remember Me & Forgot Password -->
                        <div class="flex items-center justify-between py-2">
                            <div class="flex items-center">
                                <input id="remember" name="remember" type="checkbox"
                                    class="h-4 w-4 text-blue-600 rounded-lg focus:ring-2 focus:ring-blue-500 border-gray-300 bg-white/70 hover:bg-white transition-colors duration-200">
                                <label for="remember" class="ml-3 block text-sm text-gray-700 font-medium cursor-pointer">
                                    Ingat saya
                                </label>
                            </div>
                            <div class="text-sm">
                                <a href="{{ route('password.request') }}" class="font-medium text-blue-600 hover:text-blue-700 transition-colors duration-200 hover:underline">
                                    Lupa password?
                                </a>
                            </div>
                        </div>

                        <!-- Demo Credentials Card -->
                        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200/50 rounded-2xl p-5 shadow-sm">
                            <div class="flex items-center gap-3 mb-4">
                                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-blue-900">Demo Account</p>
                                    <p class="text-xs text-blue-700">Coba fitur dengan akun demo</p>
                                </div>
                            </div>
                            <div class="flex flex-col sm:flex-row gap-3">
                                <button type="button" id="fill-demo"
                                    class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm bg-white hover:bg-blue-50 text-blue-700 font-medium rounded-xl transition-all duration-200 border border-blue-200 hover:border-blue-300 hover:shadow-md">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                    Isi Form
                                </button>
                                <button type="button" id="fill-submit-demo"
                                    class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-medium rounded-xl transition-all duration-200 shadow-md hover:shadow-lg">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                                    </svg>
                                    Login Langsung
                                </button>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="pt-2">
                            <button type="submit"
                                class="w-full flex justify-center items-center py-4 px-6 bg-gradient-to-r from-blue-600 via-blue-700 to-indigo-700 hover:from-blue-700 hover:via-blue-800 hover:to-indigo-800 text-white font-semibold rounded-2xl transition-all duration-300 shadow-lg hover:shadow-xl hover:scale-[1.02] focus:outline-none focus:ring-4 focus:ring-blue-500/30 transform hover:-translate-y-0.5"
                                data-loading-text="Sedang masuk...">
                                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                                </svg>
                                <span class="button-text text-base">Masuk ke Akun</span>
                            </button>
                        </div>
                    </form>

                    <!-- Register Link -->
                    <div class="mt-8 text-center">
                        <div class="relative">
                            <div class="absolute inset-0 flex items-center">
                                <div class="w-full border-t border-gray-300"></div>
                            </div>
                            <div class="relative flex justify-center text-sm">
                                <span class="px-4 bg-white text-gray-500 font-medium">Belum punya akun?</span>
                            </div>
                        </div>
                        <div class="mt-4">
                            <a href="{{ route('register') }}"
                                class="inline-flex items-center justify-center w-full px-6 py-3 border-2 border-gray-200 hover:border-blue-300 bg-white hover:bg-blue-50 text-gray-700 hover:text-blue-700 font-semibold rounded-2xl transition-all duration-300 hover:shadow-md">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                                </svg>
                                Buat Akun Baru
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Demo configuration data -->
<script id="demo-config" type="application/json">
{
    "isAdminLogin": @json(isset($isAdminLogin) && $isAdminLogin),
    "email": @json(isset($isAdminLogin) && $isAdminLogin ? env('DEMO_ADMIN_EMAIL', 'admin@smktibadung.sch.id') : env('DEMO_USER_EMAIL', 'user@smktibadung.sch.id')),
    "password": @json(isset($isAdminLogin) && $isAdminLogin ? env('DEMO_ADMIN_PASSWORD', 'password') : env('DEMO_USER_PASSWORD', 'password')),
    "formAction": @json((isset($isAdminLogin) && $isAdminLogin) ? route('admin.login') : route('login'))
}
</script>

@push('scripts')
<script>
  // Demo credentials can be configured via env with sensible defaults
  // Bedakan kredensial demo berdasarkan halaman login
  
  // Configuration passed from server via data attribute
  document.addEventListener('DOMContentLoaded', function() {
    // Parse demo configuration from data attribute
    const demoConfigElement = document.getElementById('demo-config');
    if (demoConfigElement) {
      const configData = demoConfigElement.textContent;
      window.AdminConfig = window.AdminConfig || {};
      window.AdminConfig.demo = JSON.parse(configData);
    }
    const btn = document.getElementById('fill-demo');
    const btnFillSubmit = document.getElementById('fill-submit-demo');
    if (!btn) return;
    
    btn.addEventListener('click', function() {
      const emailEl = document.getElementById('email');
      const passEl = document.getElementById('password');
      if (emailEl) emailEl.value = window.AdminConfig.demo.email;
      if (passEl) passEl.value = window.AdminConfig.demo.password;
      // Focus the submit button
      const submitBtn = document.querySelector('form button[type="submit"]');
      if (submitBtn) submitBtn.focus();
    });

    if (btnFillSubmit) {
      btnFillSubmit.addEventListener('click', function() {
        const emailEl = document.getElementById('email');
        const passEl = document.getElementById('password');
        if (emailEl) emailEl.value = window.AdminConfig.demo.email;
        if (passEl) passEl.value = window.AdminConfig.demo.password;
        // Submit the form
        const form = document.querySelector('form');
        if (form) form.submit();
      });
    }

    // Form loading states
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
      form.addEventListener('submit', function(e) {
        const submitBtn = form.querySelector('button[type="submit"]');
        if (!submitBtn || submitBtn.dataset.noLoading) return;

        // Show loading state
        const loadingText = submitBtn.dataset.loadingText || 'Loading...';
        const buttonText = submitBtn.querySelector('.button-text');
        const originalText = buttonText ? buttonText.textContent : submitBtn.textContent;
        
        // Disable button and show loading
        submitBtn.disabled = true;
        submitBtn.classList.add('opacity-75', 'cursor-not-allowed');
        
        if (buttonText) {
          buttonText.textContent = loadingText;
        } else {
          submitBtn.textContent = loadingText;
        }

        // Reset on error (after 10 seconds fallback)
        setTimeout(() => {
          if (submitBtn.disabled) {
            submitBtn.disabled = false;
            submitBtn.classList.remove('opacity-75', 'cursor-not-allowed');
            if (buttonText) {
              buttonText.textContent = originalText;
            } else {
              submitBtn.textContent = originalText;
            }
          }
        }, 10000);
      });
    });
  });
</script>
@endpush
@endsection