@extends('layouts.admin')

@section('title', 'Edit Category')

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
        min-height: 120px;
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

    .stats-card {
        background: var(--glass-bg);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border-radius: 16px;
        padding: 1.5rem;
        box-shadow: var(--glass-shadow);
        border: 1px solid var(--glass-border);
        transition: all 0.3s ease;
    }

    .stats-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-lg);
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

    @media (prefers-reduced-motion: reduce) {
        *,
        *::before,
        *::after {
            animation-duration: 0.01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: 0.01ms !important;
        }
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

        .stats-card {
            padding: 1.25rem;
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
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                            </div> -->
                            <div>
                                <h1 class="header-title text-5xl lg:text-6xl font-black mb-3 tracking-tight">Edit Category</h1>
                                <p class="header-subtitle text-2xl font-medium">Update category information and settings</p>
                            </div>
                        </div>
                        <p class="header-description text-xl max-w-3xl leading-relaxed font-light">
                            Modify the category details below. Changes will be reflected across all associated articles.
                            Make sure to provide clear, descriptive information for better organization.
                        </p>
                    </div>

                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 lg:gap-6">
                        <!-- Quick Actions -->
                        <!-- <div class="flex items-center gap-3">
                            <a href="{{ route('admin.categories.index') }}" class="group relative w-14 h-14 glass-effect rounded-2xl flex items-center justify-center hover:bg-white/20 transition-all duration-300 border border-white/20 shadow-xl hover:shadow-2xl hover:scale-105" title="Back to Categories">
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
        <!-- Edit Category Form -->
        <section class="mb-16 slide-up">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6 mb-10">
                <div class="flex-1">
                    <h2 class="text-4xl font-black text-gray-900 mb-3 tracking-tight">Category Details</h2>
                    <p class="text-gray-600 text-lg leading-relaxed font-medium">Modify the category information and settings</p>
                </div>
                <div class="flex items-center gap-3 text-sm text-gray-500 glass-effect px-6 py-4 rounded-2xl border border-gray-200 shadow-lg">
                    <svg class="w-5 h-5 text-orange-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                    <span class="whitespace-nowrap font-semibold">Edit mode active</span>
                </div>
            </div>

            <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="space-y-8" id="category-form">
                @csrf
                @method('PUT')

                <!-- Category Information -->
                <div class="content-section">
                    <div class="section-header">
                        <h3 class="section-title">Category Information</h3>
                        <p class="section-subtitle">Update the basic details for this category</p>
                    </div>

                    <div class="p-8">
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                            <!-- Category Name -->
                            <div class="lg:col-span-2">
                                <div class="form-group">
                                    <label for="name" class="required">
                                        <svg class="w-4 h-4 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                        </svg>
                                        Category Name
                                    </label>
                                    <input
                                        type="text"
                                        id="name"
                                        name="name"
                                        value="{{ old('name', $category->name) }}"
                                        required
                                        class="form-input @error('name') border-red-300 @enderror"
                                        placeholder="Enter a descriptive category name..."
                                        maxlength="100"
                                    >
                                    <div class="char-counter" id="name-counter">0/100</div>
                                    @error('name')
                                        <div class="error-message">
                                            <svg class="w-4 h-4 inline mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                            </svg>
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Category Description -->
                            <div class="lg:col-span-2">
                                <div class="form-group">
                                    <label for="description">
                                        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                                        </svg>
                                        Description (Optional)
                                    </label>
                                    <textarea
                                        id="description"
                                        name="description"
                                        class="form-input form-textarea @error('description') border-red-300 @enderror"
                                        placeholder="Provide a brief description of what this category contains..."
                                        maxlength="500"
                                    >{{ old('description', $category->description) }}</textarea>
                                    <div class="char-counter" id="description-counter">0/500</div>
                                    <p class="text-xs text-gray-500 mt-2 font-medium">
                                        Help users understand what type of content belongs in this category
                                    </p>
                                    @error('description')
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
                    </div>
                </div>

                <!-- Category Statistics -->
                <div class="stats-card">
                    <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                        Category Statistics
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="text-center">
                            <div class="text-3xl font-black text-gradient mb-1">{{ $category->news_count }}</div>
                            <div class="text-sm text-gray-600 font-medium">{{ Str::plural('Article', $category->news_count) }}</div>
                            <div class="text-xs text-gray-500 mt-1">Total content</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-black text-gradient mb-1">{{ $category->created_at->format('M d') }}</div>
                            <div class="text-sm text-gray-600 font-medium">{{ $category->created_at->format('Y') }}</div>
                            <div class="text-xs text-gray-500 mt-1">Created on</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-black text-gradient mb-1">{{ $category->updated_at->diffForHumans() }}</div>
                            <div class="text-sm text-gray-600 font-medium">Last updated</div>
                            <div class="text-xs text-gray-500 mt-1">Activity</div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 justify-end">
                    <a href="{{ route('admin.categories.index') }}" class="btn-secondary">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        Cancel
                    </a>
                    <button type="submit" class="btn-primary">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Update Category
                    </button>
                </div>
            </form>
        </section>
    </main>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Name counter
    const nameInput = document.getElementById('name');
    const nameCounter = document.getElementById('name-counter');

    nameInput.addEventListener('input', function() {
        const count = this.value.length;
        nameCounter.textContent = count + '/100';
        nameCounter.classList.toggle('warning', count > 80);
        nameCounter.classList.toggle('error', count > 100);
    });

    // Description counter
    const descriptionTextarea = document.getElementById('description');
    const descriptionCounter = document.getElementById('description-counter');

    descriptionTextarea.addEventListener('input', function() {
        const count = this.value.length;
        descriptionCounter.textContent = count + '/500';
        descriptionCounter.classList.toggle('warning', count > 400);
        descriptionCounter.classList.toggle('error', count > 500);
    });

    // Initialize counters with existing values
    if (nameInput.value) nameInput.dispatchEvent(new Event('input'));
    if (descriptionTextarea.value) descriptionTextarea.dispatchEvent(new Event('input'));

    // Form validation enhancement
    const form = document.getElementById('category-form');
    form.addEventListener('submit', function(e) {
        const submitBtn = this.querySelector('button[type="submit"]');
        if (submitBtn) {
            submitBtn.innerHTML = `
                <svg class="w-5 h-5 mr-2 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                </svg>
                Updating...
            `;
            submitBtn.disabled = true;
        }
    });
});
</script>
@endpush

@endsection