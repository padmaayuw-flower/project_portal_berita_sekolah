@props(['class' => ''])

<hr {{ $attributes->merge(['class' => 'border-gray-200 ' . $class]) }}>
