@extends('layouts.admin')

@section('title', 'Edit User - ' . $user->name)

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

    /* User Avatar Styling */
    .user-avatar {
        background: var(--gradient-primary);
        box-shadow: var(--shadow-lg);
    }

    /* Role Selection Styling */
    .role-option {
        background: var(--glass-bg);
        backdrop-filter: blur(10px);
        border: 1px solid var(--glass-border);
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .role-option:hover {
        background: rgba(255, 255, 255, 0.8);
        border-color: var(--gray-300);
        transform: translateY(-1px);
        box-shadow: var(--shadow-md);
    }

    .role-option.selected {
        background: var(--gradient-primary);
        border-color: var(--primary-500);
        color: white;
    }

    .role-option.selected .role-title {
        color: white;
    }

    .role-option.selected .role-description {
        color: rgba(255, 255, 255, 0.9);
    }

    /* Image Upload Zone Enhancements */
    .image-upload-zone {
        position: relative;
        cursor: pointer;
        transition: all 0.3s ease;
        border: 2px dashed rgba(148, 163, 184, 0.3);
    }

    .image-upload-zone:hover {
        border-color: var(--primary-400);
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.05), rgba(147, 197, 253, 0.05));
    }

    .image-upload-zone.dragover {
        border-color: var(--primary-500);
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.1), rgba(147, 197, 253, 0.1));
        transform: scale(1.02);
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
                            <!-- <div class="w-16 h-16 user-avatar rounded-3xl flex items-center justify-center shadow-2xl">
                                <span class="text-white font-black text-3xl">{{ substr($user->name, 0, 1) }}</span>
                            </div> -->
                            <div>
                                <h1 class="header-title text-5xl lg:text-6xl font-black mb-3 tracking-tight">Edit User</h1>
                                <p class="header-subtitle text-2xl font-medium">Update user information and permissions</p>
                            </div>
                        </div>
                        <p class="header-description text-xl max-w-3xl leading-relaxed font-light">
                            Modify user details, manage roles and permissions, and update account settings.
                            Changes will take effect immediately across the system.
                        </p>
                    </div>

                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 lg:gap-6">
                        <!-- Quick Actions -->
                        <!-- <div class="flex items-center gap-3">
                            <a href="{{ route('admin.users.index') }}" class="group relative w-14 h-14 glass-effect rounded-2xl flex items-center justify-center hover:bg-white/20 transition-all duration-300 border border-white/20 shadow-xl hover:shadow-2xl hover:scale-105" title="Back to Users">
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
        <!-- User Statistics -->
        <section class="mb-16 slide-up">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6 mb-10">
                <div class="flex-1">
                    <h2 class="text-4xl font-black text-gray-900 mb-3 tracking-tight">User Overview</h2>
                    <p class="text-gray-600 text-lg leading-relaxed font-medium">Account information and activity summary</p>
                </div>
            </div>

            <div class="content-section">
                <div class="p-8">
                    <div class="flex items-center gap-8">
                        <div class="w-20 h-20 user-avatar rounded-2xl flex items-center justify-center shrink-0">
                            <span class="text-white font-black text-4xl">{{ substr($user->name, 0, 1) }}</span>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-3xl font-bold text-gray-900 mb-2">{{ $user->name }}</h3>
                            <p class="text-gray-600 text-lg mb-3">{{ $user->email }}</p>
                            <div class="flex items-center gap-6 text-sm text-gray-500">
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    <span>Joined {{ $user->created_at->format('M d, Y') }}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                    <span>{{ number_format($user->news_count) }} articles</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                    </svg>
                                    <span>{{ number_format($user->comments_count) }} comments</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    <!-- Edit User Form -->
    <section class="mb-16 slide-up">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6 mb-10">
            <div class="flex-1">
                <h2 class="text-4xl font-black text-gray-900 mb-3 tracking-tight">User Details</h2>
                <p class="text-gray-600 text-lg leading-relaxed font-medium">Modify user information and manage permissions</p>
            </div>
            <div class="flex items-center gap-3 text-sm text-gray-500 glass-effect px-6 py-4 rounded-2xl border border-gray-200 shadow-lg">
                <svg class="w-5 h-5 text-blue-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                <span class="whitespace-nowrap font-semibold">Edit mode active</span>
            </div>
        </div>

        <form action="{{ route('admin.users.update', $user) }}" method="POST" class="space-y-8" id="user-form">
        @csrf
        @method('PUT')

            <!-- Basic Information -->
            <div class="content-section">
                <div class="section-header">
                    <h3 class="section-title">Basic Information</h3>
                    <p class="section-subtitle">Update the user's personal details</p>
                </div>

                <div class="p-8">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <!-- Name -->
                        <div class="form-group">
                            <label for="name" class="required">
                                <svg class="w-4 h-4 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                Full Name
                            </label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name', $user->name) }}"
                                required
                                class="form-input @error('name') border-red-300 @enderror"
                                placeholder="Enter user's full name"
                            >
                            @error('name')
                                <div class="error-message">
                                    <svg class="w-4 h-4 inline mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                    </svg>
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="form-group">
                            <label for="email" class="required">
                                <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                                Email Address
                            </label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email', $user->email) }}"
                                required
                                class="form-input @error('email') border-red-300 @enderror"
                                placeholder="Enter email address"
                            >
                            @error('email')
                                <div class="error-message">
                                    <svg class="w-4 h-4 inline mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                    </svg>
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Profile Photo -->
                        <div class="form-group">
                            <label for="profile_photo">
                                <svg class="w-4 h-4 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                Profile Photo
                            </label>
                            <input id="profile_photo" name="profile_photo" type="file" accept="image/*" class="hidden">
                            <div class="image-upload-zone w-full h-32 rounded-xl flex flex-col items-center justify-center transition-all duration-300" onclick="triggerFileInput()">
                                @if($user->profile_photo)
                                    <img src="{{ asset('storage/' . $user->profile_photo) }}" alt="Current profile photo" class="w-full h-full object-cover rounded-xl">
                                    <div class="absolute inset-0 bg-black bg-opacity-50 rounded-xl flex items-center justify-center opacity-0 hover:opacity-100 transition-opacity">
                                        <span class="text-white text-sm font-medium">Click to change</span>
                                    </div>
                                @else
                                    <svg class="w-8 h-8 mx-auto mb-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                    </svg>
                                    <p class="text-sm font-medium text-gray-600 mb-1">
                                        <span class="font-semibold">Click to upload</span> or drag and drop
                                    </p>
                                    <p class="text-xs text-gray-500">
                                        PNG, JPG, WebP, GIF up to 10MB
                                    </p>
                                @endif
                            </div>
                            <p class="text-xs text-gray-500 mt-2 font-medium">
                                Upload a profile photo for this user (optional)
                            </p>
                        </div>

                        <!-- Bio -->
                        <div class="lg:col-span-2">
                            <div class="form-group">
                                <label for="bio">
                                    <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                                    </svg>
                                    Bio (Optional)
                                </label>
                                <textarea
                                    id="bio"
                                    name="bio"
                                    rows="4"
                                    class="form-input form-textarea"
                                    placeholder="Tell us about this user..."
                                >{{ old('bio', $user->bio) }}</textarea>
                                <p class="text-xs text-gray-500 mt-2 font-medium">
                                    A brief description about the user (optional)
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Role & Permissions -->
            <div class="content-section">
                <div class="section-header">
                    <h3 class="section-title">Role & Permissions</h3>
                    <p class="section-subtitle">Manage user access and privileges</p>
                </div>

                <div class="p-8">
                    <div class="form-group">
                        <label class="required">
                            <svg class="w-4 h-4 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                            </svg>
                            User Role
                        </label>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <label class="role-option p-6 rounded-xl {{ old('role', $user->role) == 'user' ? 'selected' : '' }}">
                                <input
                                    type="radio"
                                    name="role"
                                    value="user"
                                    {{ old('role', $user->role) == 'user' ? 'checked' : '' }}
                                    class="hidden"
                                >
                                <div class="flex items-start gap-4">
                                    <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
                                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="role-title font-bold text-lg mb-1">Regular User</div>
                                        <div class="role-description text-sm opacity-80">Can read articles, post comments, and bookmark content</div>
                                    </div>
                                </div>
                            </label>

                            <label class="role-option p-6 rounded-xl {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}">
                                <input
                                    type="radio"
                                    name="role"
                                    value="admin"
                                    {{ old('role', $user->role) == 'admin' ? 'checked' : '' }}
                                    class="hidden"
                                >
                                <div class="flex items-start gap-4">
                                    <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center flex-shrink-0">
                                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="role-title font-bold text-lg mb-1">Administrator</div>
                                        <div class="role-description text-sm opacity-80">Full access to manage articles, categories, comments, and users</div>
                                    </div>
                                </div>
                            </label>
                        </div>
                        @error('role')
                            <div class="error-message">
                                <svg class="w-4 h-4 inline mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                </svg>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Warning for role change -->
                    @if($user->role == 'admin')
                    <div class="mt-6 bg-yellow-50 border border-yellow-200 rounded-lg p-6">
                        <div class="flex items-start gap-3">
                            <svg class="w-6 h-6 text-yellow-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                            </svg>
                            <div>
                                <h4 class="font-semibold text-yellow-800 mb-2">Changing Admin Role</h4>
                                <p class="text-yellow-700 text-sm">This user is currently an administrator. Removing admin privileges will revoke their access to the admin panel and all management features.</p>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Password Reset -->
            <div class="content-section">
                <div class="section-header">
                    <h3 class="section-title">Password Reset</h3>
                    <p class="section-subtitle">Change user password (optional)</p>
                </div>

                <div class="p-8">
                    <div class="mb-4">
                        <p class="text-sm text-gray-600 font-medium">Leave empty to keep current password</p>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <!-- New Password -->
                        <div class="form-group">
                            <label for="password">
                                <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                </svg>
                                New Password
                            </label>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-input @error('password') border-red-300 @enderror"
                                placeholder="Enter new password"
                            >
                            @error('password')
                                <div class="error-message">
                                    <svg class="w-4 h-4 inline mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                    </svg>
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Confirm Password -->
                        <div class="form-group">
                            <label for="password_confirmation">
                                <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                </svg>
                                Confirm Password
                            </label>
                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                class="form-input"
                                placeholder="Confirm new password"
                            >
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-end">
                <a href="{{ route('admin.users.index') }}" class="btn-secondary">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                    Cancel
                </a>
                <button type="submit" class="btn-primary">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    Update User
                </button>
            </div>
    </form>
</section>
</main>
</div>

@push('scripts')
<script>
// Profile photo upload functionality
function handleProfilePhotoUpload(event) {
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
    showProfilePhotoPreview(e.target.result);
};
reader.readAsDataURL(file);
}

function showProfilePhotoPreview(imageSrc) {
    const uploadZone = document.querySelector('.image-upload-zone');
    const existingImg = uploadZone.querySelector('img');

    // Add loading indicator
    uploadZone.innerHTML = `
        <div class="flex flex-col items-center justify-center w-full h-full">
            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-500 mb-2"></div>
            <p class="text-sm text-gray-600">Loading preview...</p>
        </div>
    `;

    // Create new image element to preload
    const img = new Image();
    img.onload = function() {
        // Replace loading with actual image
        uploadZone.innerHTML = `
            <img src="${imageSrc}" alt="Profile photo preview" class="w-full h-full object-cover rounded-xl transition-opacity duration-300">
            <div class="absolute inset-0 bg-black bg-opacity-50 rounded-xl flex items-center justify-center opacity-0 hover:opacity-100 transition-opacity">
                <span class="text-white text-sm font-medium">Click to change</span>
            </div>
        `;
        uploadZone.classList.add('relative');

        // Add fade-in effect
        const newImg = uploadZone.querySelector('img');
        newImg.style.opacity = '0';
        setTimeout(() => {
            newImg.style.opacity = '1';
        }, 50);
    };

    img.onerror = function() {
        uploadZone.innerHTML = `
            <div class="flex flex-col items-center justify-center w-full h-full text-red-500">
                <svg class="w-8 h-8 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
                <p class="text-sm">Failed to load preview</p>
            </div>
        `;
    };

    img.src = imageSrc;
}

function triggerFileInput() {
document.getElementById('profile_photo').click();
}

// Attach event listener when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    const profilePhotoInput = document.getElementById('profile_photo');
    const uploadZone = document.querySelector('.image-upload-zone');

    if (profilePhotoInput) {
        profilePhotoInput.addEventListener('change', handleProfilePhotoUpload);
    }

    // Add drag and drop functionality
    if (uploadZone) {
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            uploadZone.addEventListener(eventName, preventDefaults, false);
        });

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        ['dragenter', 'dragover'].forEach(eventName => {
            uploadZone.addEventListener(eventName, highlight, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            uploadZone.addEventListener(eventName, unhighlight, false);
        });

        function highlight(e) {
            uploadZone.classList.add('dragover');
        }

        function unhighlight(e) {
            uploadZone.classList.remove('dragover');
        }

        uploadZone.addEventListener('drop', handleDrop, false);

        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;

            if (files.length > 0) {
                // Set the file to the input
                profilePhotoInput.files = files;

                // Trigger the change event
                const event = new Event('change', { bubbles: true });
                profilePhotoInput.dispatchEvent(event);
            }
        }
    }
});
</script>
@endpush
@endsection
