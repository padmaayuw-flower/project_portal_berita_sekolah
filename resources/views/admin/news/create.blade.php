@extends('layouts.admin')

@section('title', 'Create New Article')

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

    .form-input {
        width: 100%;
        padding: 1rem 1.25rem;
        border: 1px solid var(--gray-300);
        border-radius: 12px;
        font-size: 0.95rem;
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(10px);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        font-weight: 500;
    }

    .form-input:focus {
        outline: none;
        border-color: var(--primary-500);
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        background: white;
        transform: translateY(-1px);
    }

    .form-textarea {
        resize: vertical;
        min-height: 200px;
        line-height: 1.6;
    }

    .btn-primary {
        background: var(--gradient-primary);
        color: white;
        border: none;
        padding: 0.875rem 2rem;
        border-radius: 12px;
        font-size: 0.95rem;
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
        padding: 0.875rem 2rem;
        border-radius: 12px;
        font-size: 0.95rem;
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

    .char-counter {
        font-size: 0.75rem;
        color: var(--gray-500);
        text-align: right;
        font-weight: 500;
    }

    .char-counter.warning {
        color: var(--warning-600);
    }

    .char-counter.error {
        color: var(--danger-600);
    }

    .form-group {
        position: relative;
    }

    .form-group label {
        display: block;
        font-size: 0.9rem;
        font-weight: 600;
        color: var(--gray-700);
        margin-bottom: 0.75rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .required::after {
        content: '*';
        color: var(--danger-500);
        font-weight: bold;
    }

    .error-message {
        background: var(--danger-50);
        border: 1px solid var(--danger-200);
        color: var(--danger-700);
        padding: 0.875rem;
        border-radius: 8px;
        margin-top: 0.75rem;
        font-size: 0.875rem;
        font-weight: 500;
    }

    .fade-in {
        animation: fadeIn 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .slide-up {
        animation: slideUp 0.5s cubic-bezier(0.4, 0, 0.2, 1);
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

    .text-gradient {
        background: var(--gradient-primary);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        font-weight: 700;
    }

    .btn-primary:focus,
    .btn-secondary:focus {
        outline: 2px solid var(--primary-500);
        outline-offset: 2px;
    }

    /* Header Text Styling */
    .header-title {
        color: black !important;
        text-shadow: none;
    }

    .header-subtitle {
        color: black !important;
        text-shadow: none;
    }

    .header-description {
        color: black !important;
        text-shadow: none;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .content-section {
            margin: 0 1rem 2rem 1rem;
        }

        .section-header {
            padding: 1.5rem;
        }

        .section-title {
            font-size: 1.25rem;
        }

        .btn-primary,
        .btn-secondary {
            padding: 0.75rem 1.5rem;
            font-size: 0.9rem;
        }
    }

    /* Image Upload Zone */
    .image-upload-zone {
        background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
        border: 2px dashed rgba(148, 163, 184, 0.3);
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .image-upload-zone:hover {
        background: linear-gradient(135deg, #e2e8f0 0%, #cbd5e1 100%);
        border-color: #3b82f6;
    }

    /* Form sections */
    .form-section {
        background: var(--glass-bg);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border-radius: 16px;
        padding: 1.5rem;
        box-shadow: var(--glass-shadow);
        border: 1px solid var(--glass-border);
        transition: all 0.3s ease;
    }

    .form-section:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-lg);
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
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                            </div> -->
                            <div>
                                <h1 class="header-title text-5xl lg:text-6xl font-black mb-3 tracking-tight">Create Article</h1>
                                <p class="header-subtitle text-2xl font-medium">Write and publish engaging content for your audience</p>
                            </div>
                        </div>
                        <p class="header-description text-xl max-w-3xl leading-relaxed font-light">
                            Create compelling articles that inform and engage your readers. Craft well-structured content with rich media to maximize impact and reach.
                        </p>
                    </div>

                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 lg:gap-6">
                        <!-- Quick Actions -->
                        <!-- <div class="flex items-center gap-3">
                            <a href="{{ route('admin.news.index') }}" class="group relative w-14 h-14 glass-effect rounded-2xl flex items-center justify-center hover:bg-white/20 transition-all duration-300 border border-white/20 shadow-xl hover:shadow-2xl hover:scale-105" title="Back to Articles">
                                <svg class="w-6 h-6 text-white group-hover:-translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                                </svg>
                            </a>
                        </div> -->
                    </div>
                </div>
            </div>
        </div>
    </header>

        <!-- Main Content -->
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Create Article Form -->
            <section class="mb-16 slide-up">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6 mb-10">
                    <div class="flex-1">
                        <h2 class="text-4xl font-black text-gray-900 mb-3 tracking-tight">Article Details</h2>
                        <p class="text-gray-600 text-lg leading-relaxed font-medium">Create compelling content that engages your audience</p>
                    </div>
                    <div class="flex items-center gap-3 text-sm text-gray-500 glass-effect px-6 py-4 rounded-2xl border border-gray-200 shadow-lg">
                        <svg class="w-5 h-5 text-blue-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        <span class="whitespace-nowrap font-semibold">Create mode active</span>
                    </div>
                </div>
    
                <form action="{{ route('admin.news.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8" id="article-form">
                    @csrf
    
                    <!-- Article Information -->
                    <div class="content-section">
                        <div class="section-header">
                            <h3 class="section-title">Article Information</h3>
                            <p class="section-subtitle">Basic details for your new article</p>
                        </div>
    
                        <div class="p-8">
                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                                <!-- Article Title -->
                                <div class="lg:col-span-2">
                                    <div class="form-group">
                                        <label for="title" class="required">
                                            <svg class="w-4 h-4 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                            </svg>
                                            Article Title
                                        </label>
                                        <input
                                            type="text"
                                            id="title"
                                            name="title"
                                            value="{{ old('title') }}"
                                            required
                                            class="form-input @error('title') border-red-300 @enderror"
                                            placeholder="Enter a compelling article title..."
                                            maxlength="200"
                                        >
                                        <div class="char-counter" id="title-counter">0/200</div>
                                        @error('title')
                                            <div class="error-message">
                                                <svg class="w-4 h-4 inline mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                                </svg>
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
    
                                <!-- Category -->
                                <div class="form-group">
                                    <label for="category_id" class="required">
                                        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                        </svg>
                                        Category
                                    </label>
                                    <select
                                        id="category_id"
                                        name="category_id"
                                        required
                                        class="form-input @error('category_id') border-red-300 @enderror"
                                    >
                                        <option value="">Choose a category for your article</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('category_id')
                                        <div class="error-message">
                                            <svg class="w-4 h-4 inline mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                            </svg>
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
    
                                <!-- Publishing Date -->
                                <div class="form-group">
                                    <label for="published_at">
                                        <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        Publish Date & Time
                                    </label>
                                    <input
                                        type="datetime-local"
                                        id="published_at"
                                        name="published_at"
                                        value="{{ old('published_at', now()->format('Y-m-d\\TH:i')) }}"
                                        class="form-input"
                                    >
                                    <p class="text-xs text-gray-500 mt-2 font-medium">
                                        Leave empty to save as draft. Set future date to schedule publishing.
                                    </p>
                                </div>
    
                                <!-- Article Content -->
                                <div class="lg:col-span-2">
                                    <div class="form-group">
                                        <label for="content" class="required">
                                            <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                            </svg>
                                            Article Content
                                        </label>
                                        <textarea
                                            id="content"
                                            name="content"
                                            required
                                            class="form-input form-textarea @error('content') border-red-300 @enderror"
                                            placeholder="Write your article content here... Use rich formatting for better engagement."
                                        >{{ old('content') }}</textarea>
                                        <div class="flex justify-between items-center mt-2">
                                            <p class="text-xs text-gray-500 font-medium flex items-center gap-2">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                                Rich text editor recommended for production
                                            </p>
                                            <div class="char-counter" id="content-counter">0 characters</div>
                                        </div>
                                        @error('content')
                                            <div class="error-message">
                                                <svg class="w-4 h-4 inline mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                                </svg>
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
            
                            <!-- Featured Image -->
                            <div class="content-section">
                                <div class="section-header">
                                    <h3 class="section-title">Featured Image</h3>
                                    <p class="section-subtitle">Add an eye-catching image for your article</p>
                                </div>
            
                                <div class="p-8">
                                    <div class="form-group">
                                        <label for="image">
                                            <svg class="w-4 h-4 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                            Article Image
                                        </label>
            
                                        <!-- File input - hidden, triggered by label -->
                                        <input id="image" name="image" type="file" accept="image/*" class="hidden">
            
                                        <div class="image-upload-zone w-full h-48 rounded-xl flex flex-col items-center justify-center transition-all duration-300" onclick="triggerFileInput()">
                                            <svg class="w-12 h-12 mx-auto mb-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                            </svg>
                                            <p class="text-sm font-medium text-gray-600 mb-1">
                                                <span class="font-semibold">Click to upload</span> or drag and drop
                                            </p>
                                            <p class="text-xs text-gray-500">
                                                PNG, JPG, WebP, GIF up to 10MB
                                            </p>
                                        </div>
            
                                        <div id="image-preview" class="hidden">
                                            <div class="mb-2">
                                                <span class="text-sm font-medium text-gray-600">Selected Image</span>
                                                <p id="selected-filename" class="text-xs text-gray-500 mt-1"></p>
                                            </div>
                                            <div class="relative">
                                                <div id="preview-loading" class="absolute inset-0 flex items-center justify-center bg-gray-100 rounded-lg">
                                                    <svg class="w-6 h-6 text-gray-400 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                                    </svg>
                                                </div>
                                                <img id="preview-img" src="" alt="Preview" class="w-full h-32 object-cover rounded-lg border border-gray-200">
                                                <div id="preview-error" class="text-xs text-red-600" style="display: none;">
                                                    Failed to load image preview
                                                </div>
                                            </div>
                                            <button type="button" onclick="removeImage()" class="mt-2 text-sm text-red-600 hover:text-red-700 flex items-center gap-1">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                                Remove image
                                            </button>
                                        </div>
            
                                        @error('image')
                                            <div class="error-message">
                                                <svg class="w-4 h-4 inline mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                                </svg>
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
            
                            <!-- SEO Section -->
                            <div class="content-section">
                                <div class="section-header">
                                    <h3 class="section-title">SEO Optimization</h3>
                                    <p class="section-subtitle">Optimize your article for search engines</p>
                                </div>
            
                                <div class="p-8">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div class="form-group">
                                            <label for="meta_title">
                                                <svg class="w-4 h-4 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                                </svg>
                                                Meta Title
                                            </label>
                                            <input
                                                type="text"
                                                id="meta_title"
                                                name="meta_title"
                                                value="{{ old('meta_title') }}"
                                                maxlength="60"
                                                class="form-input"
                                                placeholder="Custom SEO title (optional)"
                                            >
                                            <div class="char-counter" id="meta-title-counter">0/60</div>
                                            <p class="text-xs text-gray-500 mt-2 font-medium">
                                                Leave empty to use article title
                                            </p>
                                        </div>
            
                                        <div class="form-group">
                                            <label for="meta_description">
                                                <svg class="w-4 h-4 text-cyan-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                                                </svg>
                                                Meta Description
                                            </label>
                                            <textarea
                                                id="meta_description"
                                                name="meta_description"
                                                rows="3"
                                                maxlength="160"
                                                class="form-input resize-none"
                                                placeholder="Brief description for search engines (optional)"
                                            >{{ old('meta_description') }}</textarea>
                                            <div class="char-counter" id="meta-description-counter">0/160</div>
                                            <p class="text-xs text-gray-500 mt-2 font-medium">
                                                Leave empty to auto-generate
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
            
                            <!-- Action Buttons -->
                            <div class="flex flex-col sm:flex-row gap-4 justify-end">
                                <a href="{{ route('admin.news.index') }}" class="btn-secondary">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                    Cancel
                                </a>
                                <button type="submit" name="save_draft" value="1" class="btn-secondary">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path>
                                    </svg>
                                    Save as Draft
                                </button>
                                <button type="submit" class="btn-primary">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    Publish Article
                                </button>
                            </div>
                        </form>
                    </section>
                </main>
            </div>

@push('scripts')
<script>
// Simple image upload system
function handleImageUpload(event) {
    const file = event.target.files[0];

    if (!file || !file.type.startsWith('image/')) {
        alert('Please select a valid image file (PNG, JPG, WebP, GIF)');
        event.target.value = '';
        return;
    }

    // Validate file size (10MB limit)
    if (file.size > 10 * 1024 * 1024) {
        alert('File size must be less than 10MB');
        event.target.value = '';
        return;
    }

    // Show preview immediately
    const reader = new FileReader();
    reader.onload = function(e) {
        showImagePreview(e.target.result, file.name);
    };
    reader.readAsDataURL(file);
}

function showImagePreview(imageSrc, filename) {
    const previewImg = document.getElementById('preview-img');
    const imagePreview = document.getElementById('image-preview');
    const uploadSection = document.querySelector('.image-upload-zone');
    const filenameElement = document.getElementById('selected-filename');

    if (previewImg && imagePreview && uploadSection) {
        // Show filename
        if (filenameElement) {
            filenameElement.textContent = filename;
        }

        // Add loading indicator
        previewImg.style.display = 'none';
        const loadingDiv = document.getElementById('preview-loading');
        if (loadingDiv) loadingDiv.style.display = 'flex';

        // Set up onload handler before setting src
        previewImg.onload = function() {
            hidePreviewLoading();
        };

        previewImg.onerror = function() {
            showPreviewError();
        };

        previewImg.src = imageSrc;
        imagePreview.classList.remove('hidden');
        uploadSection.classList.add('hidden');
    }
}

function removeImage() {
    document.getElementById('image').value = '';
    const imagePreview = document.getElementById('image-preview');
    const uploadSection = document.querySelector('.image-upload-zone');
    const filenameElement = document.getElementById('selected-filename');
    const previewImg = document.getElementById('preview-img');
    const loadingDiv = document.getElementById('preview-loading');
    const errorDiv = document.getElementById('preview-error');

    if (imagePreview) imagePreview.classList.add('hidden');
    if (uploadSection) uploadSection.classList.remove('hidden');
    if (filenameElement) filenameElement.textContent = '';
    if (previewImg) {
        previewImg.src = '';
        previewImg.style.display = 'none';
    }
    if (loadingDiv) loadingDiv.style.display = 'none';
    if (errorDiv) errorDiv.style.display = 'none';
}

function hidePreviewLoading() {
    const loadingDiv = document.getElementById('preview-loading');
    const img = document.getElementById('preview-img');

    if (loadingDiv) loadingDiv.style.display = 'none';
    if (img) img.style.display = 'block';
}

function showPreviewError() {
    const loadingDiv = document.getElementById('preview-loading');
    const errorDiv = document.getElementById('preview-error');

    if (loadingDiv) loadingDiv.style.display = 'none';
    if (errorDiv) errorDiv.style.display = 'block';
}

function triggerFileInput() {
    document.getElementById('image').click();
}

// Character counters
document.addEventListener('DOMContentLoaded', function() {
    // Title counter
    const titleInput = document.getElementById('title');
    const titleCounter = document.getElementById('title-counter');

    titleInput.addEventListener('input', function() {
        const count = this.value.length;
        titleCounter.textContent = count + '/200';
        titleCounter.classList.toggle('warning', count > 180);
        titleCounter.classList.toggle('error', count > 200);
    });

    // Content counter
    const contentTextarea = document.getElementById('content');
    const contentCounter = document.getElementById('content-counter');

    contentTextarea.addEventListener('input', function() {
        const count = this.value.length;
        contentCounter.textContent = count + ' characters';
    });

    // Meta title counter
    const metaTitleInput = document.getElementById('meta_title');
    const metaTitleCounter = document.getElementById('meta-title-counter');

    if (metaTitleInput) {
        metaTitleInput.addEventListener('input', function() {
            const count = this.value.length;
            metaTitleCounter.textContent = count + '/60';
            metaTitleCounter.classList.toggle('warning', count > 50);
            metaTitleCounter.classList.toggle('error', count > 60);
        });
    }

    // Meta description counter
    const metaDescTextarea = document.getElementById('meta_description');
    const metaDescCounter = document.getElementById('meta-description-counter');

    if (metaDescTextarea) {
        metaDescTextarea.addEventListener('input', function() {
            const count = this.value.length;
            metaDescCounter.textContent = count + '/160';
            metaDescCounter.classList.toggle('warning', count > 150);
            metaDescCounter.classList.toggle('error', count > 160);
        });
    }

    // Attach file input event listener
    const imageInput = document.getElementById('image');
    if (imageInput) {
        imageInput.addEventListener('change', handleImageUpload);
    }

    // Initialize counters with existing values
    if (titleInput.value) titleInput.dispatchEvent(new Event('input'));
    if (contentTextarea.value) contentTextarea.dispatchEvent(new Event('input'));
    if (metaTitleInput && metaTitleInput.value) metaTitleInput.dispatchEvent(new Event('input'));
    if (metaDescTextarea && metaDescTextarea.value) metaDescTextarea.dispatchEvent(new Event('input'));

    // Auto-generate meta title from article title
    titleInput.addEventListener('input', function() {
        if (!metaTitleInput.value) {
            metaTitleInput.value = this.value.substring(0, 60);
            metaTitleInput.dispatchEvent(new Event('input'));
        }
    });

    // Auto-generate meta description from content
    contentTextarea.addEventListener('input', function() {
        if (!metaDescTextarea.value && this.value.length > 50) {
            const description = this.value.substring(0, 160).replace(/\n/g, ' ');
            metaDescTextarea.value = description;
            metaDescTextarea.dispatchEvent(new Event('input'));
        }
    });

    // Form validation enhancement
    const form = document.getElementById('article-form');
    form.addEventListener('submit', function(e) {
        const submitBtn = this.querySelector('button[type="submit"]:not([name="save_draft"])');
        if (submitBtn) {
            submitBtn.innerHTML = `
                <svg class="w-5 h-5 mr-2 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                </svg>
                Publishing...
            `;
            submitBtn.disabled = true;
        }
    });
});
</script>
@endpush

@endsection
