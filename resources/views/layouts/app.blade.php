<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- SEO Meta Component - Only include if variables are defined -->
    @if(isset($title) || isset($description) || isset($keywords))
    <x-seo-meta
        :title="$title ?? null"
        :description="$description ?? null"
        :keywords="$keywords ?? null"
        :author="$author ?? null"
        :image="$image ?? null"
        :url="$url ?? null"
        :type="$type ?? 'website'"
        :canonical="$canonical ?? null"
        :noindex="$noindex ?? false"
        :nofollow="$nofollow ?? false"
        :json-ld="$jsonLd ?? null"
    />
    @endif
    <meta name="robots" content="index, follow">
    
    <!-- Additional meta tags can be added in individual pages -->
    @yield('meta-tags')
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/favicon-16x16.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/apple-touch-icon.png') }}">
    
    <!-- Preconnect to external domains -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    
    <title>@yield('title', 'Home') - {{ config('app.name', 'SMK TI BADUNG') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Styles -->
    @vite(['resources/css/app.css'])
    @stack('styles')

    <!-- Alpine.js Cloak Styles -->
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="font-sans antialiased bg-gray-900 text-gray-900 min-h-screen flex flex-col scroll-smooth">
    <!-- Skip to content link for accessibility -->
    <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:top-4 focus:left-4 focus:z-50 focus:bg-white focus:text-blue-600 focus:px-4 focus:py-2 focus:rounded-lg">
        Skip to main content
    </a>

    <!-- Navigation -->
    @include('layouts.partials.navigation')

    <!-- Flash Messages -->
    @include('layouts.partials.flash-messages')

    <!-- Main Content -->
    <main id="main-content" class="grow">
        @yield('content')
    </main>

    <!-- Footer -->
    @include('layouts.partials.footer')

    <!-- Scripts -->
    @vite(['resources/js/app.js'])
    <script src="{{ asset('js/dark-mode.js') }}" defer></script>
    <script src="{{ asset('js/footer-enhancements.js') }}" defer></script>
        @stack('scripts')
</body>
</html>
