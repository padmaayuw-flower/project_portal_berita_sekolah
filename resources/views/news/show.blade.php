@extends('layouts.app', [
    'title' => $news->meta_title ?? $news->title . ' - Padma School',
    'description' => $news->meta_description ?? Str::limit(strip_tags($news->content), 160),
    'keywords' => $news->meta_keywords ?? ($news->category->name ?? 'berita') . ', smk tibadung, pendidikan',
    'image' => $news->image_url ? (str_starts_with($news->image_url, 'http') ? $news->image_url : asset('storage/' . $news->image_url)) : asset('images/og-news.jpg'),
    'type' => 'article',
    'canonical' => route('news.show', $news->slug),
    'jsonLd' => [
        '@context' => 'https://schema.org',
        '@type' => 'NewsArticle',
        'headline' => $news->title,
        'description' => $news->meta_description ?? Str::limit(strip_tags($news->content), 160),
        'image' => $news->image_url ? (str_starts_with($news->image_url, 'http') ? $news->image_url : asset('storage/' . $news->image_url)) : asset('images/og-news.jpg'),
        'datePublished' => $news->created_at->format(DATE_ISO8601),
        'dateModified' => $news->updated_at->format(DATE_ISO8601),
        'author' => [
            '@type' => 'Organization',
            'name' => 'Padma School'
        ],
        'publisher' => [
            '@type' => 'Organization',
            'name' => 'Padma School',
            'logo' => [
                '@type' => 'ImageObject',
                'url' => asset('images/logo.png')
            ]
        ],
        'mainEntityOfPage' => [
            '@type' => 'WebPage',
            '@id' => route('news.show', $news->slug)
        ],
        'about' => $news->category ? [
            '@type' => 'Thing',
            'name' => $news->category->name
        ] : null
    ]
])

@section('title', $title ?? 'News')

@section('content')
<!-- Breadcrumbs -->
<section class="bg-gray-50 border-b border-gray-200 py-4">
    <!-- <div class="container mx-auto px-6">
        <nav class="flex items-center text-sm" aria-label="Breadcrumb">
            <ol class="inline-flex items-center gap-2">
                <li class="inline-flex items-center">
                    <a href="{{ route('home') }}" class="text-gray-500 hover:text-blue-600 transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500 rounded p-1" aria-label="Home">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                            <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
                        </svg>
                    </a>
                </li>
                <li aria-hidden="true">
                    <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg>
                </li>
                <li>
                    <a href="{{ route('categories.show', $news->category) }}" class="text-gray-500 hover:text-blue-600 transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500 rounded p-1">
                        {{ $news->category->name }}
                    </a>
                </li>
                <li aria-hidden="true">
                    <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg>
                </li>
                <li class="text-gray-900 font-medium truncate max-w-xs" aria-current="page">
                    {{ $news->title }}
                </li>
            </ol>
        </nav>
    </div> -->
</div>

<!-- Article Content -->
<article class="container mx-auto px-6 py-8 max-w-4xl">
    <!-- Article Header -->
    <header class="mb-8">
        <div class="flex items-center gap-3 mb-4">
            <a href="{{ route('categories.show', $news->category) }}" class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-medium bg-blue-100 text-blue-700 hover:bg-blue-200 transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500">
                {{ $news->category->name }}
            </a>
            <span class="text-sm text-gray-500">{{ $news->published_at->format('d M Y') }}</span>
        </div>
        
        <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6 leading-tight">
            {{ $news->title }}
        </h1>
        
        <div class="flex items-center justify-between flex-wrap gap-4 pb-6 border-b border-gray-200">
            <div class="flex items-center gap-3">
                <div class="flex items-center gap-3">
                    @if($news->author->avatar)
                        <x-image 
                            src="{{ Storage::url($news->author->avatar) }}" 
                            alt="{{ $news->author->name }}" 
                            class="w-12 h-12 rounded-full object-cover"
                            width="48"
                            height="48"
                            loading="lazy"
                        />
                    @else
                        <div class="w-12 h-12 rounded-full bg-gray-100 border border-gray-300 flex items-center justify-center text-gray-700 font-bold text-base">
                            {{ substr($news->author->name, 0, 1) }}
                        </div>
                    @endif
                    <div>
                        <p class="font-semibold text-gray-900">{{ $news->author->name }}</p>
                        <p class="text-xs text-gray-500">Penulis</p>
                    </div>
                </div>
            </div>
            
            <div class="flex items-center gap-5 text-xs text-gray-500">
                <span class="flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                    <span data-views-count>{{ number_format($news->views_count) }}</span> views
                </span>
                <span class="flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path>
                    </svg>
                    <span data-comments-count>{{ $news->comments->count() }}</span> komentar
                </span>
            </div>
        </div>
    </header>

    <!-- Featured Image -->
    @if($news->image_url)
        @php
            $imageSrc = str_starts_with($news->image_url, 'http')
                ? $news->image_url
                : (str_starts_with($news->image_url, '/storage/')
                    ? asset($news->image_url)
                    : asset('storage/' . $news->image_url));
        @endphp
        <div class="mb-8 rounded-xl overflow-hidden shadow-lg">
            <x-image
                src="{{ $imageSrc }}"
                alt="{{ $news->title }}"
                class="w-full h-auto object-cover"
                width="1200"
                height="600"
                loading="eager"
            />
        </div>
    @endif

    <!-- Article Body -->
    <div class="prose prose-lg max-w-none mb-10 prose-headings:text-gray-900 prose-p:text-gray-700 prose-strong:text-gray-900 prose-a:text-blue-600 hover:prose-a:text-blue-700">
        {!! nl2br(e($news->content)) !!}
    </div>

    <!-- Article Sharing -->
    <div class="py-6 border-y border-gray-200 mb-10">
        <div class="flex items-center justify-center gap-3">
            <span class="text-gray-900 font-medium">Bagikan Artikel:</span>
            <div class="flex items-center gap-2">
                <button onclick="shareToFacebook()" class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-blue-600 hover:bg-blue-700 text-white transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500 hover:scale-110" aria-label="Share on Facebook" data-share-platform="facebook">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                </button>
                <button onclick="shareToTwitter()" class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-sky-500 hover:bg-sky-600 text-white transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-sky-500 hover:scale-110" aria-label="Share on Twitter" data-share-platform="twitter">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
                </button>
                <button onclick="shareToWhatsApp()" class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-green-600 hover:bg-green-700 text-white transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-green-500 hover:scale-110" aria-label="Share on WhatsApp" data-share-platform="whatsapp">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.890-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                </button>
                <button onclick="shareToLinkedIn()" class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-blue-700 hover:bg-blue-800 text-white transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500 hover:scale-110" aria-label="Share on LinkedIn" data-share-platform="linkedin">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                </button>
                <button onclick="copyToClipboard()" data-copy-url="{{ route('news.show', $news) }}" class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-gray-600 hover:bg-gray-700 text-white transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-gray-500 hover:scale-110" aria-label="Copy link" data-share-platform="copy">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Comments Section -->
    <section id="comments" class="mb-12">
        <h3 class="text-2xl font-bold text-gray-900 mb-5">
            Komentar ({{ $news->comments->count() }})
        </h3>

        @auth
            <!-- Comment Form -->
            <div class="bg-white rounded-xl border border-gray-200 p-6 mb-7">
                <form action="{{ route('comments.store', $news) }}" method="POST">
                    @csrf
                    <textarea name="content" rows="4"
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white text-gray-900 placeholder-gray-500 resize-none"
                              placeholder="Tulis komentar Anda..." required aria-label="Tulis komentar Anda"></textarea>
                    <div class="flex justify-end mt-4">
                        <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                            Kirim Komentar
                        </button>
                    </div>
                </form>
            </div>
        @else
            <div class="bg-gray-50 border border-gray-200 rounded-xl p-6 text-center mb-7">
                <p class="text-gray-600 mb-4">Silakan login untuk meninggalkan komentar</p>
                <a href="{{ route('login') }}" class="inline-flex items-center px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors duration-200">
                    Login untuk Komentar
                </a>
            </div>
        @endauth

        <!-- Comments List -->
        <div class="space-y-5">
            @forelse($comments as $comment)
                <div class="bg-white rounded-xl border border-gray-200 p-6">
                    <div class="flex items-start gap-4">
                        @if($comment->user->avatar)
                            <img src="{{ Storage::url($comment->user->avatar) }}" alt="{{ $comment->user->name }}" class="w-12 h-12 rounded-full object-cover">
                        @else
                        <div class="w-12 h-12 rounded-full bg-gray-100 border border-gray-300 flex items-center justify-center text-gray-700 font-bold text-sm">
                                {{ substr($comment->user->name, 0, 1) }}
                            </div>
                        @endif
                        <div class="flex-1">
                            <div class="flex items-center justify-between mb-2">
                                <div>
                                    <h4 class="font-semibold text-gray-900">{{ $comment->user->name }}</h4>
                                    <p class="text-xs text-gray-500">{{ $comment->created_at->diffForHumans() }}</p>
                                </div>
                                @auth
                                    @if(auth()->id() === $comment->user_id)
                                    <form action="{{ route('comments.destroy', $comment) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus komentar ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs text-red-600 hover:text-red-700 font-medium focus:outline-none focus:ring-2 focus:ring-red-500 rounded px-2 py-1">
                                            Hapus
                                        </button>
                                    </form>
                                    @endif
                                @endauth
                            </div>
                            <p class="text-gray-700">{{ $comment->content }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-10 bg-gray-50 rounded-xl border border-gray-200">
                    <svg class="w-14 h-14 mx-auto text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path>
                    </svg>
                    <p class="text-gray-600">Belum ada komentar. Jadilah yang pertama berkomentar!</p>
                </div>
            @endforelse
        </div>
    </section>

    <!-- Related Articles -->
    @if($relatedNews->count() > 0)
    <section class="mb-10">
        <h3 class="text-2xl font-bold text-gray-900 mb-5">Artikel Terkait</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($relatedNews as $related)
                <a href="{{ route('news.show', $related) }}" class="group block bg-white rounded-xl border border-gray-200 overflow-hidden hover:shadow-lg transition-shadow duration-200" aria-label="Baca artikel terkait: {{ $related->title }}">
                    @if($related->image_url)
                        @php
                            $imageSrc = str_starts_with($related->image_url, 'http')
                                ? $related->image_url
                                : (str_starts_with($related->image_url, '/storage/')
                                    ? asset($related->image_url)
                                    : asset('storage/' . $related->image_url));
                        @endphp
                        <img src="{{ $imageSrc }}" alt="{{ $related->title }}" class="w-full h-44 object-cover" loading="lazy">
                    @else
                        <div class="w-full h-44 bg-gray-100 border-b border-gray-200 flex items-center justify-center">
                            <svg class="w-12 h-12 text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                    @endif
                    <div class="p-4">
                        <h4 class="font-semibold text-gray-900 mb-2 line-clamp-2 group-hover:text-blue-600 transition-colors duration-200">
                            {{ $related->title }}
                        </h4>
                        <p class="text-xs text-gray-500">{{ $related->published_at->format('d M Y') }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </section>
    @endif
</article>

@push('styles')
<style>
/* Count change animation */
.count-changed {
    animation: countPulse 1s ease-in-out;
    color: #3b82f6 !important;
}

@keyframes countPulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.1); color: #3b82f6; }
    100% { transform: scale(1); }
}

/* Enhanced reaction button animations */
[data-reaction-btn].active {
    transform: scale(1.05);
    box-shadow: 0 0 10px rgba(59, 130, 246, 0.3);
}

</style>
@endpush

@push('scripts')
<!-- User Engagement Module -->
<script src="{{ asset('js/user-engagement.js') }}" defer></script>

<!-- Real-time Comment Updates -->
<div id="comment-data" data-comment-count="{{ $news->comments->count() }}" style="display: none;"></div>
<div id="share-data" data-url="{{ route('news.show', $news) }}" data-title="{{ addslashes($news->title) }}" style="display: none;"></div>
<div id="reading-data" data-article-id="{{ $news->id }}" data-article-slug="{{ $news->slug }}" data-article-title="{{ addslashes($news->title) }}" data-user-authenticated="{{ auth()->check() ? 'true' : 'false' }}" style="display: none;"></div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    let commentPollingInterval;
    const commentData = document.getElementById('comment-data');
    let lastCommentCount = parseInt(commentData.dataset.commentCount) || 0;

    // Function to refresh comments
    function refreshComments() {
        fetch(window.location.href, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8'
            }
        })
        .then(response => response.text())
        .then(html => {
            // Parse the HTML and extract comments section
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            const newCommentsSection = doc.querySelector('#comments');

            if (newCommentsSection) {
                const currentCommentsSection = document.querySelector('#comments');
                const newCommentCount = parseInt(newCommentsSection.querySelector('h3')?.textContent?.match(/(\d+)/)?.[1] || 0);

                // Only update if comment count changed
                if (newCommentCount !== lastCommentCount) {
                    // Add visual indicator for new comments
                    const commentContainer = currentCommentsSection.querySelector('.space-y-5');
                    if (commentContainer) {
                        // Add a subtle animation to indicate update
                        commentContainer.style.opacity = '0.7';
                        setTimeout(() => {
                            commentContainer.style.opacity = '1';
                        }, 300);
                    }

                    lastCommentCount = newCommentCount;

                    // Show notification for new comments
                    showCommentNotification(newCommentCount - lastCommentCount);
                }
            }
        })
        .catch(error => {
            console.log('Comment refresh failed:', error);
        });
    }

    // Show notification for new comments
    function showCommentNotification(newCount) {
        if (newCount <= 0) return;

        // Create notification element
        const notification = document.createElement('div');
        notification.className = 'fixed top-4 right-4 bg-green-500 text-white px-4 py-2 rounded-lg shadow-lg z-50 animate-slide-in-right';
        notification.innerHTML = `
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path>
                </svg>
                <span>${newCount} komentar baru</span>
                <button onclick="this.parentElement.parentElement.remove()" class="ml-2 text-green-200 hover:text-white">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        `;

        document.body.appendChild(notification);

        // Auto remove after 5 seconds
        setTimeout(() => {
            if (notification.parentElement) {
                notification.remove();
            }
        }, 5000);
    }

    // Start polling for comment updates (every 30 seconds)
    function startCommentPolling() {
        commentPollingInterval = setInterval(refreshComments, 30000);
    }

    // Stop polling
    function stopCommentPolling() {
        if (commentPollingInterval) {
            clearInterval(commentPollingInterval);
        }
    }

    // Start polling when page is visible
    document.addEventListener('visibilitychange', function() {
        if (document.hidden) {
            stopCommentPolling();
        } else {
            startCommentPolling();
        }
    });

    // Initialize polling
    startCommentPolling();

    // Also refresh comments when user submits a comment
    const commentForm = document.querySelector('form[action*="comments.store"]');
    if (commentForm) {
        commentForm.addEventListener('submit', function() {
            // Refresh comments after 2 seconds to allow for processing
            setTimeout(refreshComments, 2000);
        });
    }
});
</script>

<!-- Engagement Data via Data Attributes -->
@php
    $engagementData = [
        'success' => true,
        'user_reaction' => isset($userReaction) && $userReaction ? json_decode($userReaction->toJson(), true) : null,
        'reaction_counts' => is_array($reactionCounts) ? $reactionCounts : json_decode($reactionCounts ?? '[]', true),
        'views_count' => $news->views_count,
        'comments_count' => $news->comments()->count()
    ];
@endphp

<div id="engagement-data" 
     data-news-id="{{ $news->id }}"
     data-engagement="{{ json_encode($engagementData) }}"
     style="display: none;">
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const engagementElement = document.getElementById('engagement-data');
    if (engagementElement) {
        const newsId = engagementElement.dataset.newsId;
        const engagementData = JSON.parse(engagementElement.dataset.engagement);
        
        window.engagementData = window.engagementData || {};
        window.engagementData[newsId] = engagementData;
    }
});
</script>
@endpush

<script>
// Copy to clipboard functionality
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        // Show a temporary success message
        const button = event.target.closest('button');
        const originalText = button.innerHTML;
        button.innerHTML = '<svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>';
        setTimeout(() => {
            button.innerHTML = originalText;
        }, 2000);
    });
}

// Initialize additional event listeners
document.addEventListener('DOMContentLoaded', function() {
    // Copy button functionality
    const copyBtn = document.querySelector('[data-copy-url]');
    if (copyBtn) {
        copyBtn.addEventListener('click', function() {
            const url = this.dataset.copyUrl;
            copyToClipboard(url);
        });
    }

    // Comment form enhancement
    const commentForm = document.querySelector('form[action*="comments.store"]');
    if (commentForm) {
        const textarea = commentForm.querySelector('textarea[name="content"]');
        const submitBtn = commentForm.querySelector('button[type="submit"]');
        
        if (textarea && submitBtn) {
            // Add loading state on submit
            commentForm.addEventListener('submit', function() {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<svg class="w-4 h-4 mr-2 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="m4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>Mengirim...';
            });
        }
    }

    // Initialize user engagement (will be handled by user-engagement.js)
    if (typeof UserEngagement !== 'undefined') {
        // Additional page-specific initialization can go here
        console.log('UserEngagement module loaded successfully');
    }

    // Reading Progress Tracking
    class ReadingProgressTracker {
        constructor() {
            const readingData = document.getElementById('reading-data');
            this.articleId = parseInt(readingData.dataset.articleId);
            this.articleSlug = readingData.dataset.articleSlug;
            this.articleTitle = readingData.dataset.articleTitle;
            this.startTime = Date.now();
            this.lastProgress = 0;
            this.isReading = false;
            this.readingStartTime = null;
            this.totalReadingTime = 0;
            this.scrollDepths = new Set();

            this.init();
        }

        init() {
            // Track when user starts reading
            this.trackReadingStart();

            // Track scroll progress
            this.trackScrollProgress();

            // Track reading time
            this.trackReadingTime();

            // Save progress before page unload
            this.saveProgressOnUnload();

            // Send progress updates periodically
            this.periodicProgressUpdate();
        }

        trackReadingStart() {
            // Consider user started reading after 5 seconds or first scroll
            let started = false;

            const markAsStarted = () => {
                if (!started) {
                    started = true;
                    this.isReading = true;
                    this.readingStartTime = Date.now();
                    this.sendProgress(0, 'start');
                }
            };

            // Start reading after 5 seconds of page visibility
            setTimeout(markAsStarted, 5000);

            // Or when user scrolls
            const handleFirstScroll = () => {
                markAsStarted();
                window.removeEventListener('scroll', handleFirstScroll);
            };
            window.addEventListener('scroll', handleFirstScroll, { passive: true });
        }

        trackScrollProgress() {
            const articleContent = document.querySelector('.article-content') || document.querySelector('main');
            if (!articleContent) return;

            const updateProgress = () => {
                const rect = articleContent.getBoundingClientRect();
                const windowHeight = window.innerHeight;
                const contentHeight = rect.height;
                const scrollTop = window.scrollY - rect.top;

                if (contentHeight > 0) {
                    const progress = Math.min(100, Math.max(0, (scrollTop / (contentHeight - windowHeight)) * 100));
                    const roundedProgress = Math.round(progress);

                    // Track scroll depths for engagement metrics
                    if (roundedProgress >= 25 && !this.scrollDepths.has(25)) this.scrollDepths.add(25);
                    if (roundedProgress >= 50 && !this.scrollDepths.has(50)) this.scrollDepths.add(50);
                    if (roundedProgress >= 75 && !this.scrollDepths.has(75)) this.scrollDepths.add(75);
                    if (roundedProgress >= 90 && !this.scrollDepths.has(90)) this.scrollDepths.add(90);

                    // Send progress update if significant change
                    if (Math.abs(roundedProgress - this.lastProgress) >= 5) {
                        this.lastProgress = roundedProgress;
                        this.sendProgress(roundedProgress, 'scroll');
                    }

                    // Mark as completed if reached 90%
                    if (roundedProgress >= 90 && this.lastProgress < 90) {
                        this.sendProgress(100, 'complete');
                    }
                }
            };

            // Throttle scroll events
            let ticking = false;
            const handleScroll = () => {
                if (!ticking) {
                    requestAnimationFrame(() => {
                        updateProgress();
                        ticking = false;
                    });
                    ticking = true;
                }
            };

            window.addEventListener('scroll', handleScroll, { passive: true });
        }

        trackReadingTime() {
            let lastTime = Date.now();

            const trackTime = () => {
                if (this.isReading && document.visibilityState === 'visible') {
                    const now = Date.now();
                    this.totalReadingTime += (now - lastTime);
                    lastTime = now;
                } else {
                    lastTime = Date.now();
                }
            };

            // Track time every second
            setInterval(trackTime, 1000);

            // Handle visibility changes
            document.addEventListener('visibilitychange', () => {
                if (document.visibilityState === 'visible') {
                    lastTime = Date.now();
                }
            });
        }

        sendProgress(progress, action) {
            const data = {
                article_id: this.articleId,
                progress: progress,
                action: action,
                reading_time: Math.round(this.totalReadingTime / 1000), // in seconds
                scroll_depths: Array.from(this.scrollDepths),
                timestamp: Date.now()
            };

            // Send via fetch API
            fetch('/api/news/{{ $news->id }}/reading-progress', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                },
                body: JSON.stringify(data)
            }).catch(error => {
                console.log('Progress tracking failed:', error);
            });
        }

        periodicProgressUpdate() {
            // Send progress update every 30 seconds if user is active
            setInterval(() => {
                if (this.isReading && this.lastProgress > 0) {
                    this.sendProgress(this.lastProgress, 'periodic');
                }
            }, 30000);
        }

        saveProgressOnUnload() {
            window.addEventListener('beforeunload', () => {
                if (this.isReading && this.lastProgress > 0) {
                    // Send final progress update
                    navigator.sendBeacon('/api/news/{{ $news->id }}/reading-progress', JSON.stringify({
                        article_id: this.articleId,
                        progress: this.lastProgress,
                        action: 'unload',
                        reading_time: Math.round(this.totalReadingTime / 1000),
                        scroll_depths: Array.from(this.scrollDepths),
                        timestamp: Date.now()
                    }));
                }
            });
        }
    }

    // Initialize reading progress tracker
    const readingData = document.getElementById('reading-data');
    if (readingData && readingData.dataset.userAuthenticated === 'true') {
        new ReadingProgressTracker();
    }

    // Enhanced Social Sharing with Analytics
    window.shareAnalytics = {
        trackShare: function(platform) {
            // Track share event (can be integrated with Google Analytics, etc.)
            console.log('Share tracked:', platform);

            // Send to analytics if available
            if (typeof gtag !== 'undefined') {
                gtag('event', 'share', {
                    method: platform,
                    content_type: 'article',
                    item_id: '{{ $news->id }}'
                });
            }

            // You can add more analytics tracking here
            // Example: Facebook Pixel, Mixpanel, etc.
        }
    };

    // Social sharing functions
    window.shareToFacebook = function() {
        const shareData = document.getElementById('share-data');
        const url = shareData.dataset.url;
        const shareUrl = `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(url)}`;
        window.open(shareUrl, 'facebook-share', 'width=600,height=400');
        window.shareAnalytics.trackShare('facebook');
    };

    window.shareToTwitter = function() {
        const shareData = document.getElementById('share-data');
        const url = shareData.dataset.url;
        const text = shareData.dataset.title;
        const shareUrl = `https://twitter.com/intent/tweet?url=${encodeURIComponent(url)}&text=${encodeURIComponent(text)}`;
        window.open(shareUrl, 'twitter-share', 'width=600,height=400');
        window.shareAnalytics.trackShare('twitter');
    };

    window.shareToWhatsApp = function() {
        const shareData = document.getElementById('share-data');
        const url = shareData.dataset.url;
        const text = shareData.dataset.title + ' - ' + url;
        const shareUrl = `https://wa.me/?text=${encodeURIComponent(text)}`;
        window.open(shareUrl, 'whatsapp-share', 'width=600,height=400');
        window.shareAnalytics.trackShare('whatsapp');
    };

    window.shareToLinkedIn = function() {
        const shareData = document.getElementById('share-data');
        const url = shareData.dataset.url;
        const shareUrl = `https://www.linkedin.com/sharing/share-offsite/?url=${encodeURIComponent(url)}`;
        window.open(shareUrl, 'linkedin-share', 'width=600,height=400');
        window.shareAnalytics.trackShare('linkedin');
    };

    window.copyToClipboard = function() {
        const shareData = document.getElementById('share-data');
        const url = shareData.dataset.url;
        navigator.clipboard.writeText(url).then(() => {
            // Show success feedback
            const button = event.target.closest('button');
            const originalHtml = button.innerHTML;
            button.innerHTML = '<svg class="w-4 h-4 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>';
            button.classList.add('bg-green-600', 'hover:bg-green-700');
            button.classList.remove('bg-gray-600', 'hover:bg-gray-700');

            setTimeout(() => {
                button.innerHTML = originalHtml;
                button.classList.remove('bg-green-600', 'hover:bg-green-700');
                button.classList.add('bg-gray-600', 'hover:bg-gray-700');
            }, 2000);

            window.shareAnalytics.trackShare('copy');
        }).catch(err => {
            console.error('Failed to copy: ', err);
        });
    };
});
</script>
@endsection