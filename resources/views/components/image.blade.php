@props([
    'src' => null,
    'alt' => '',
    'class' => '',
    'width' => null,
    'height' => null,
    'loading' => 'lazy',
    'default' => '/images/default-image.jpg'
])

@php
    $imageSrc = $src ?: $default;
    $imageClass = $class ?: 'rounded-lg object-cover';
@endphp

@if($imageSrc)
    <img 
        src="{{ $imageSrc }}" 
        alt="{{ $alt }}"
        class="{{ $imageClass }}"
        @if($width) width="{{ $width }}" @endif
        @if($height) height="{{ $height }}" @endif
        loading="{{ $loading }}"
        {{ $attributes }}
    >
@else
    <div class="{{ $imageClass }} bg-gray-200 flex items-center justify-center">
        <svg class="w-8 h-8 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd" />
        </svg>
    </div>
@endif
