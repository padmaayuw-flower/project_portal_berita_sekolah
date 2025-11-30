@props(['exception'])

<div class="bg-white p-6 rounded-lg shadow">
    <h2 class="text-2xl font-bold text-gray-900 mb-4">
        {{ get_class($exception) }}
    </h2>
    <p class="text-gray-600">
        {{ $exception->getMessage() }}
    </p>
    @if($exception->getFile())
        <p class="text-sm text-gray-500 mt-2">
            in {{ $exception->getFile() }}:{{ $exception->getLine() }}
        </p>
    @endif
</div>
