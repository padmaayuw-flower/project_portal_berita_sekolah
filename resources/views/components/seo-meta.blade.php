@props([
    'title' => null,
    'description' => null,
    'keywords' => null,
    'author' => null,
    'image' => null,
    'url' => null,
    'type' => 'website',
    'canonical' => null,
    'noindex' => false,
    'nofollow' => false,
    'jsonLd' => null
])

<!-- Basic Meta Tags -->
<title>{{ $title ?? config('app.name') }}</title>

@if($description)
<meta name="description" content="{{ $description }}">
@endif

@if($keywords)
<meta name="keywords" content="{{ $keywords }}">
@endif

@if($author)
<meta name="author" content="{{ $author }}">
@endif

<!-- Open Graph -->
@if($title)
<meta property="og:title" content="{{ $title }}">
@endif

@if($description)
<meta property="og:description" content="{{ $description }}">
@endif

@if($image)
<meta property="og:image" content="{{ $image }}">
@endif

@if($url)
<meta property="og:url" content="{{ $url }}">
@endif

<meta property="og:type" content="{{ $type }}">

<!-- Twitter Card -->
@if($description)
<meta name="twitter:card" content="summary_large_image">
@endif

@if($title)
<meta name="twitter:title" content="{{ $title }}">
@endif

@if($description)
<meta name="twitter:description" content="{{ $description }}">
@endif

@if($image)
<meta name="twitter:image" content="{{ $image }}">
@endif

<!-- Canonical URL -->
@if($canonical)
<link rel="canonical" href="{{ $canonical }}">
@endif

<!-- Robots -->
@if($noindex || $nofollow)
<meta name="robots" content="{{ $noindex ? 'noindex' : 'index' }},{{ $nofollow ? 'nofollow' : 'follow' }}">
@endif

<!-- JSON-LD Structured Data -->
@if($jsonLd)
<script type="application/ld+json">
@if(is_array($jsonLd))
{!! json_encode($jsonLd) !!}
@else
{{ $jsonLd }}
@endif
</script>
@endif
