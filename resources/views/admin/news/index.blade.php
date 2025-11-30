@extends('layouts.admin')

@section('title', 'Manage Articles')

@push('styles')
<style>
    /* Modern Professional Design System */
    :root {
        --primary-50: #eff6ff;
        --primary-100: #dbeafe;
        --primary-200: #bfdbfe;
        --primary-300: #93c5fd;
        --primary-400: #60a5fa;
        --primary-500: #3b82f6;
        --primary-600: #2563eb;
        --primary-700: #1d4ed8;
        --primary-800: #1e40af;
        --primary-900: #1e3a8a;

        --gray-50: #f8fafc;
        --gray-100: #f1f5f9;
        --gray-200: #e2e8f0;
        --gray-300: #cbd5e1;
        --gray-400: #94a3b8;
        --gray-500: #64748b;
        --gray-600: #475569;
        --gray-700: #334155;
        --gray-800: #1e293b;
        --gray-900: #0f172a;

        --success-50: #f0fdf4;
        --success-100: #dcfce7;
        --success-500: #22c55e;
        --success-600: #16a34a;
        --success-700: #15803d;

        --warning-50: #fffbeb;
        --warning-100: #fef3c7;
        --warning-500: #f59e0b;
        --warning-600: #d97706;
        --warning-700: #b45309;

        --danger-50: #fef2f2;
        --danger-100: #fee2e2;
        --danger-500: #ef4444;
        --danger-600: #dc2626;
        --danger-700: #b91c1c;

        --shadow-sm: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
        --shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
        --shadow-md: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
        --shadow-lg: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 10px 10px -5px rgb(0 0 0 / 0.04);
        --shadow-xl: 0 25px 50px -12px rgb(0 0 0 / 0.25);

        --glass-bg: rgba(255, 255, 255, 0.25);
        --glass-border: rgba(255, 255, 255, 0.18);
        --glass-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);

        --gradient-primary: linear-gradient(135deg, var(--primary-500), var(--primary-600));
        --gradient-secondary: linear-gradient(135deg, var(--primary-600), var(--primary-700));
        --gradient-surface: linear-gradient(135deg, var(--gray-50), var(--gray-100));
        --gradient-header: linear-gradient(135deg, var(--gray-800), var(--gray-900));
    }

    .dashboard-container {
        background: var(--gradient-surface);
        min-height: 100vh;
        position: relative;
    }

    .dashboard-container::before {
        content: '';
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background:
            radial-gradient(circle at 20% 80%, rgba(120, 119, 198, 0.3) 0%, transparent 50%),
            radial-gradient(circle at 80% 20%, rgba(255, 119, 198, 0.15) 0%, transparent 50%),
            radial-gradient(circle at 40% 40%, rgba(120, 219, 255, 0.1) 0%, transparent 50%);
        pointer-events: none;
        z-index: -1;
    }

    .content-section {
        background: var(--glass-bg);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border-radius: 20px;
        box-shadow: var(--glass-shadow);
        border: 1px solid var(--glass-border);
        overflow: hidden;
        margin-bottom: 2.5rem;
        transition: all 0.3s ease;
    }

    .content-section:hover {
        box-shadow: var(--shadow-xl);
        border-color: rgba(255, 255, 255, 0.25);
    }

    .section-header {
        padding: 2rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.1) 0%, rgba(255, 255, 255, 0.05) 100%);
        backdrop-filter: blur(10px);
    }

    .section-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--gray-900);
        margin: 0;
        letter-spacing: -0.025em;
        background: linear-gradient(135deg, var(--gray-900), var(--gray-700));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .section-subtitle {
        font-size: 0.95rem;
        color: var(--gray-600);
        margin: 0.5rem 0 0 0;
        font-weight: 500;
        opacity: 0.9;
    }

    .stat-card {
        background: var(--glass-bg);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border-radius: 20px;
        padding: 2rem;
        box-shadow: var(--glass-shadow);
        border: 1px solid var(--glass-border);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--gradient-primary);
        border-radius: 20px 20px 0 0;
    }

    .stat-card:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: var(--shadow-2xl);
        border-color: rgba(255, 255, 255, 0.3);
    }

    .stat-card::after {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.03), transparent);
        transform: rotate(45deg);
        transition: all 0.6s ease;
        opacity: 0;
    }

    .stat-card:hover::after {
        opacity: 1;
        animation: shimmer 2s ease-in-out;
    }

    @keyframes shimmer {
        0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
        100% { transform: translateX(100%) translateY(100%) rotate(45deg); }
    }

    .btn-primary {
        background: var(--gradient-primary);
        color: white;
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: 12px;
        font-size: 0.875rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        position: relative;
        overflow: hidden;
        box-shadow: var(--shadow);
        letter-spacing: 0.025em;
    }

    .btn-primary::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.5s ease;
    }

    .btn-primary:hover {
        background: var(--gradient-secondary);
        transform: translateY(-2px);
        box-shadow: var(--shadow-lg);
    }

    .btn-primary:hover::before {
        left: 100%;
    }

    .btn-primary:active {
        transform: translateY(0);
        box-shadow: var(--shadow);
    }

    .btn-secondary {
        background: var(--glass-bg);
        backdrop-filter: blur(10px);
        color: var(--gray-700);
        border: 1px solid var(--glass-border);
        padding: 0.75rem 1.5rem;
        border-radius: 12px;
        font-size: 0.875rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        box-shadow: var(--shadow-sm);
    }

    .btn-secondary:hover {
        background: rgba(255, 255, 255, 0.8);
        border-color: var(--gray-300);
        transform: translateY(-1px);
        box-shadow: var(--shadow-md);
    }

    .btn-danger {
        background: var(--danger-500);
        color: white;
        border: none;
        padding: 0.5rem 1rem;
        border-radius: 10px;
        font-size: 0.8rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        box-shadow: var(--shadow-sm);
        letter-spacing: 0.025em;
    }

    .btn-danger:hover {
        background: var(--danger-600);
        transform: translateY(-1px);
        box-shadow: var(--shadow-md);
    }

    .btn-danger:active {
        transform: translateY(0);
        box-shadow: var(--shadow-sm);
    }

    .badge {
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .badge-success {
        background: var(--success-100);
        color: var(--success-600);
    }

    .badge-warning {
        background: var(--warning-100);
        color: var(--warning-600);
    }

    .badge-danger {
        background: var(--danger-100);
        color: var(--danger-600);
    }

    .fade-in {
        animation: fadeIn 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .slide-up {
        animation: slideUp 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .scale-in {
        animation: scaleIn 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes scaleIn {
        from {
            opacity: 0;
            transform: scale(0.9);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    .stagger-children > * {
        animation: fadeIn 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .stagger-children > *:nth-child(1) { animation-delay: 0.1s; }
    .stagger-children > *:nth-child(2) { animation-delay: 0.2s; }
    .stagger-children > *:nth-child(3) { animation-delay: 0.3s; }
    .stagger-children > *:nth-child(4) { animation-delay: 0.4s; }
    .stagger-children > *:nth-child(5) { animation-delay: 0.5s; }

    .text-gradient {
        background: var(--gradient-primary);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        font-weight: 700;
    }

    .glass-effect {
        background: var(--glass-bg);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid var(--glass-border);
    }

    .btn-primary:focus,
    .btn-secondary:focus,
    .btn-danger:focus {
        outline: 2px solid var(--primary-500);
        outline-offset: 2px;
    }

    @media (prefers-reduced-motion: reduce) {
        *,
        *::before,
        *::after {
            animation-duration: 0.01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: 0.01ms !important;
        }
    }
</style>
@endpush

@section('content')
<div class="dashboard-container">
    <!-- Modern Header Section -->
    <header class="dashboard-header">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-24">
            <div class="header-content">
                <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-10">
                    <div class="flex-1">
                        <div class="flex items-center gap-6 mb-8">
                            <!-- <div class="w-16 h-16 glass-effect rounded-3xl flex items-center justify-center shadow-2xl">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div> -->
                            <div>
                                <h1 class="text-5xl lg:text-6xl font-black text-gray-900 mb-3 tracking-tight">Articles</h1>
                                <p class="text-2xl text-gray-700 font-medium">Manage your news articles</p>
                            </div>
                        </div>
                        <p class="text-gray-600 text-xl max-w-3xl leading-relaxed font-light">
                            Create, edit, and manage all your news articles from one central location.
                            Keep your content organized and up-to-date with powerful editing tools.
                        </p>
                    </div>

                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 lg:gap-6">
                        <!-- Back to Dashboard Button -->
                       

                        <!-- Stats Widget -->
                        <div class="glass-effect rounded-3xl p-8 text-gray-900 border border-gray-200/50 shadow-2xl scale-in">
                            <div class="text-center">
                                <p class="text-sm text-gray-600 font-semibold uppercase tracking-wider mb-2">Total Articles</p>
                                <p class="text-4xl font-black text-gradient">{{ $news->total() }}</p>
                                <div class="flex items-center justify-center gap-4 mt-4 text-sm text-gray-700">
                                    <div class="flex items-center gap-2">
                                        <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                                        <span>{{ \App\Models\News::published()->count() }} published</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <div class="w-2 h-2 bg-yellow-500 rounded-full"></div>
                                        <span>{{ \App\Models\News::whereNull('published_at')->count() }} drafts</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Key Metrics Overview -->
        <section class="mb-16 slide-up">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6 mb-10">
                <div class="flex-1">
                    <h2 class="text-4xl font-black text-gray-900 mb-3 tracking-tight">Article Statistics</h2>
                    <p class="text-gray-600 text-lg leading-relaxed font-medium">Monitor your content performance and publication status</p>
                </div>
                <div class="flex items-center gap-3 text-sm text-gray-500 glass-effect px-6 py-4 rounded-2xl border border-gray-200 shadow-lg">
                    <svg class="w-5 h-5 text-blue-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                    <span class="whitespace-nowrap font-semibold">Real-time article data</span>
                </div>
            </div>

            <!-- Primary Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 stagger-children">
                <!-- Total Articles -->
                <div class="stat-card rounded-2xl p-8 group">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex-1">
                            <p class="text-sm font-semibold text-gray-600 mb-1">Total Articles</p>
                            <h3 class="text-3xl font-bold text-gray-900 mb-2">{{ $news->total() }}</h3>
                            <div class="flex items-center gap-2">
                                <div class="flex items-center gap-1 text-blue-600">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                                    </svg>
                                    <span class="text-sm font-medium">{{ $news->count() }}</span>
                                </div>
                                <span class="text-sm text-gray-500">showing</span>
                            </div>
                        </div>
                        <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center shadow-lg group-hover:shadow-xl transition-shadow duration-300">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-blue-500 h-2 rounded-full transition-all duration-500" style="width: {{ $news->total() > 0 ? min(($news->count() / $news->total()) * 100, 100) : 0 }}%"></div>
                    </div>
                </div>

                <!-- Published -->
                <div class="stat-card rounded-2xl p-8 group">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex-1">
                            <p class="text-sm font-semibold text-gray-600 mb-1">Published</p>
                            <h3 class="text-3xl font-bold text-gray-900 mb-2">{{ \App\Models\News::published()->count() }}</h3>
                            <div class="flex items-center gap-2">
                                <div class="flex items-center gap-1 text-green-600">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <span class="text-sm font-medium">{{ \App\Models\News::published()->count() }}</span>
                                </div>
                                <span class="text-sm text-gray-500">live articles</span>
                            </div>
                        </div>
                        <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl flex items-center justify-center shadow-lg group-hover:shadow-xl transition-shadow duration-300">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="flex items-center gap-1">
                        <span class="text-xs text-gray-500">+{{ \App\Models\News::whereDate('published_at', today())->count() }} published today</span>
                    </div>
                </div>

                <!-- Drafts -->
                <div class="stat-card rounded-2xl p-8 group">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex-1">
                            <p class="text-sm font-semibold text-gray-600 mb-1">Drafts</p>
                            <h3 class="text-3xl font-bold text-gray-900 mb-2">{{ \App\Models\News::whereNull('published_at')->count() }}</h3>
                            <div class="flex items-center gap-2">
                                <div class="flex items-center gap-1 text-yellow-600">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <span class="text-sm font-medium">{{ \App\Models\News::whereNull('published_at')->count() }}</span>
                                </div>
                                <span class="text-sm text-gray-500">work in progress</span>
                            </div>
                        </div>
                        <div class="w-16 h-16 bg-gradient-to-br from-yellow-500 to-amber-600 rounded-2xl flex items-center justify-center shadow-lg group-hover:shadow-xl transition-shadow duration-300">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 text-sm">
                        <div class="w-2 h-2 bg-yellow-500 rounded-full animate-pulse"></div>
                        <span class="text-gray-600">Ready for review</span>
                    </div>
                </div>

                <!-- Total Views -->
                <div class="stat-card rounded-2xl p-8 group">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex-1">
                            <p class="text-sm font-semibold text-gray-600 mb-1">Total Views</p>
                            <h3 class="text-3xl font-bold text-gray-900 mb-2">{{ number_format(\App\Models\News::sum('views_count')) }}</h3>
                            <div class="flex items-center gap-2">
                                <div class="flex items-center gap-1 text-purple-600">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                    <span class="text-sm font-medium">{{ number_format(\App\Models\News::sum('views_count')) }}</span>
                                </div>
                                <span class="text-sm text-gray-500">total engagement</span>
                            </div>
                        </div>
                        <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-violet-600 rounded-2xl flex items-center justify-center shadow-lg group-hover:shadow-xl transition-shadow duration-300">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-purple-500 h-2 rounded-full transition-all duration-500" style="width: {{ \App\Models\News::count() > 0 ? min((\App\Models\News::published()->count() / \App\Models\News::count()) * 100, 100) : 0 }}%"></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Article Management Tools -->
        <div class="mb-16 slide-up">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6 mb-10">
                <div class="flex-1">
                    <h2 class="text-4xl font-black text-gray-900 mb-3 tracking-tight">Article Management</h2>
                    <p class="text-gray-600 text-lg leading-relaxed font-medium">Search, filter, and organize your articles efficiently</p>
                </div>
                <div class="flex items-center gap-3 text-sm text-gray-500 glass-effect px-6 py-4 rounded-2xl border border-gray-200 shadow-lg">
                    <svg class="w-5 h-5 text-indigo-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <span class="whitespace-nowrap font-semibold">Advanced content tools</span>
                </div>
            </div>

            <div class="content-section">
                <div class="section-header">
                    <h3 class="section-title">Search & Filter</h3>
                    <p class="section-subtitle">Find and manage articles with powerful filtering options</p>
                </div>

                <div class="p-8">
                    <form method="GET" action="{{ route('admin.news.index') }}" class="space-y-6">
                        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
                            <!-- Search -->
                            <div class="lg:col-span-2">
                                <label for="search" class="block text-sm font-semibold text-gray-700 mb-2">Search Articles</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                        </svg>
                                    </div>
                                    <input
                                        type="text"
                                        id="search"
                                        name="search"
                                        value="{{ request('search') }}"
                                        placeholder="Search by title, content, or author..."
                                        class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200"
                                    >
                                </div>
                            </div>

                            <!-- Category Filter -->
                            <div>
                                <label for="category" class="block text-sm font-semibold text-gray-700 mb-2">Category</label>
                                <select name="category" id="category" class="w-full px-4 py-3 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white shadow-sm">
                                    <option value="">All Categories</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                                            {{ $cat->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Status Filter -->
                            <div>
                                <label for="status" class="block text-sm font-semibold text-gray-700 mb-2">Status</label>
                                <select name="status" id="status" class="w-full px-4 py-3 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white shadow-sm">
                                    <option value="">All Status</option>
                                    <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Published</option>
                                    <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                                </select>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex flex-col sm:flex-row gap-4 pt-4 border-t border-gray-200">
                            <div class="flex gap-3">
                                <button type="submit" class="btn-primary">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                    Search & Filter
                                </button>

                                @if(request('search') || request('category') || request('status'))
                                    <a href="{{ route('admin.news.index') }}" class="btn-secondary">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                        Clear Filters
                                    </a>
                                @endif
                            </div>

                            <div class="flex items-center gap-3 ml-auto">
                                <a href="{{ route('admin.news.create') }}" class="btn-primary">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                    </svg>
                                    Create New Article
                                </a>
                            </div>
                        </div>

                        <!-- Active Filters Display -->
                        @if(request()->filled('search') || request()->filled('category') || request()->filled('status'))
                            <div class="flex items-center gap-3 p-4 bg-blue-50 border border-blue-200 rounded-xl">
                                <svg class="w-5 h-5 text-blue-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                                </svg>
                                <div class="flex items-center gap-2 text-sm">
                                    <span class="font-semibold text-blue-900">Active filters:</span>
                                    @if(request('search'))
                                        <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full font-medium">Search: "{{ request('search') }}"</span>
                                    @endif
                                    @if(request('category'))
                                        <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full font-medium">Category: {{ \App\Models\Category::find(request('category'))->name ?? 'Unknown' }}</span>
                                    @endif
                                    @if(request('status'))
                                        <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full font-medium">Status: {{ ucfirst(request('status')) }}</span>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </form>
                </div>
            </div>
        </div>

        <!-- Articles List -->
        <div class="content-section">
            <div class="section-header">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="section-title">Articles List</h3>
                        <p class="section-subtitle">Manage and organize your news articles</p>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="flex items-center gap-2 text-sm text-gray-600">
                            <input type="checkbox" id="select-all" class="w-4 h-4 text-blue-600 rounded border-gray-300 focus:ring-blue-500">
                            <label for="select-all" class="font-medium">Select All</label>
                        </div>
                        <div class="text-sm text-gray-500 bg-gray-100 px-3 py-1 rounded-full">
                            {{ $news->count() }} of {{ $news->total() }} articles
                        </div>
                    </div>
                </div>
            </div>

            <!-- Articles Grid/List -->
            <div class="p-8">
                <div class="space-y-6">
                        @forelse($news as $article)
                        <div class="glass-effect rounded-2xl p-6 hover:shadow-xl transition-all duration-300 group border border-gray-200/50">
                            <div class="flex items-start gap-6">
                                <!-- Checkbox -->
                                <div class="pt-2">
                                    <input type="checkbox" class="w-5 h-5 text-blue-600 rounded border-gray-300 focus:ring-blue-500 article-checkbox">
                                </div>

                                <!-- Article Image -->
                                <div class="relative">
                                    @if($article->featured_image)
                                        @php
                                            $imageSrc = str_starts_with($article->featured_image, '/storage/')
                                                ? asset($article->featured_image)
                                                : asset('storage/' . $article->featured_image);
                                        @endphp
                                        <img src="{{ $imageSrc }}" alt="{{ $article->title }}" class="w-20 h-20 rounded-2xl object-cover shadow-lg group-hover:shadow-xl transition-shadow duration-300">
                                    @else
                                        <div class="w-20 h-20 bg-gradient-to-br from-gray-100 to-gray-200 rounded-2xl flex items-center justify-center shadow-lg">
                                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                        </div>
                                    @endif
                                    @if($article->isPublished())
                                        <div class="absolute -top-1 -right-1 w-5 h-5 bg-green-500 rounded-full border-2 border-white shadow-lg"></div>
                                    @else
                                        <div class="absolute -top-1 -right-1 w-5 h-5 bg-yellow-500 rounded-full border-2 border-white shadow-lg"></div>
                                    @endif
                                </div>

                                <!-- Article Content -->
                                <div class="flex-1 min-w-0">
                                    <!-- Header -->
                                    <div class="flex items-start justify-between mb-4">
                                        <div class="min-w-0 flex-1">
                                            <div class="flex items-center gap-3 mb-2">
                                                <h4 class="text-lg font-bold text-gray-900 group-hover:text-blue-700 transition-colors line-clamp-2">{{ $article->title }}</h4>
                                                @if($article->isPublished())
                                                    <span class="badge badge-success">Published</span>
                                                @else
                                                    <span class="badge badge-warning">Draft</span>
                                                @endif
                                            </div>
                                            <div class="flex items-center gap-4 text-sm text-gray-500">
                                                <div class="flex items-center gap-2">
                                                    <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                                    </svg>
                                                    <span>{{ $article->author->name }}</span>
                                                </div>
                                                <div class="flex items-center gap-2">
                                                    <svg class="w-4 h-4 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                                    </svg>
                                                    <span>{{ $article->category->name }}</span>
                                                </div>
                                                <div class="flex items-center gap-2">
                                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                    </svg>
                                                    <span>{{ $article->created_at->diffForHumans() }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Article Excerpt -->
                                    <div class="bg-gray-50 rounded-xl p-4 mb-6 border-l-4 border-blue-500">
                                        <p class="text-gray-700 leading-relaxed line-clamp-2">{{ \Illuminate\Support\Str::limit(strip_tags($article->content), 120) }}</p>
                                    </div>

                                    <!-- Stats and Actions -->
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-6 text-sm text-gray-600">
                                            <div class="flex items-center gap-2">
                                                <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                </svg>
                                                <span class="font-medium">{{ number_format($article->views_count) }} views</span>
                                            </div>
                                            <div class="flex items-center gap-2">
                                                <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                                </svg>
                                                <span class="font-medium">{{ $article->comments_count }} comments</span>
                                            </div>
                                        </div>

                                        <div class="flex items-center gap-3">
                                            <a href="{{ route('news.show', $article) }}" target="_blank" class="btn-secondary text-sm py-2 px-4">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                </svg>
                                                View
                                            </a>

                                            <a href="{{ route('admin.news.edit', $article) }}" class="btn-primary text-sm py-2 px-4">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                </svg>
                                                Edit
                                            </a>

                                            <form action="{{ route('admin.news.destroy', $article) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this article?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-danger text-sm py-2 px-4">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                    </svg>
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-16 scale-in">
                            <div class="w-24 h-24 bg-gradient-to-br from-blue-100 to-indigo-100 rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-lg">
                                <svg class="w-12 h-12 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-gray-700 mb-2">No Articles Found</h3>
                            <p class="text-gray-500 mb-6 max-w-md mx-auto">
                                {{ request('search') || request('category') || request('status') ? 'No articles match your current filters. Try adjusting your search criteria.' : 'Start creating amazing content for your audience.' }}
                            </p>
                            @if(request('search') || request('category') || request('status'))
                                <div class="flex gap-3 justify-center">
                                    <a href="{{ route('admin.news.index') }}" class="btn-secondary">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                        Clear Filters
                                    </a>
                                    <a href="{{ route('admin.news.create') }}" class="btn-primary">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                        </svg>
                                        Create Article
                                    </a>
                                </div>
                            @else
                                <a href="{{ route('admin.news.create') }}" class="btn-primary">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                    </svg>
                                    Create Your First Article
                                </a>
                            @endif
                        </div>
                        @endforelse
                </div>
            </div>

            <!-- Pagination -->
            @if($news->hasPages())
            <div class="px-8 py-6 border-t border-gray-200/50 bg-gradient-to-r from-gray-50/50 to-white/50">
                <div class="flex items-center justify-between">
                    <div class="text-sm text-gray-600">
                        Showing <span class="font-semibold text-gray-900">{{ $news->firstItem() }}</span> to
                        <span class="font-semibold text-gray-900">{{ $news->lastItem() }}</span> of
                        <span class="font-semibold text-gray-900">{{ $news->total() }}</span> articles
                    </div>
                    <div class="flex items-center gap-2">
                        {{ $news->links() }}
                    </div>
                </div>
            </div>
            @endif
        </div>
    </main>
</div>

@push('scripts')
<script>
// Select all functionality
document.getElementById('select-all').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.article-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.checked = this.checked;
    });
});

// Update select all checkbox when individual checkboxes change
document.querySelectorAll('.article-checkbox').forEach(checkbox => {
    checkbox.addEventListener('change', function() {
        const allCheckboxes = document.querySelectorAll('.article-checkbox');
        const selectAll = document.getElementById('select-all');
        
        if (allCheckboxes.length === 0) return;
        
        const checkedCount = document.querySelectorAll('.article-checkbox:checked').length;
        selectAll.checked = checkedCount === allCheckboxes.length;
        selectAll.indeterminate = checkedCount > 0 && checkedCount < allCheckboxes.length;
    });
});
</script>
@endpush
@endsection
