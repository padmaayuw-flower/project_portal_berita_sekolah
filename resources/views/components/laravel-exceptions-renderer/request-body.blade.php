@props(['body'])

<div class="bg-yellow-50 p-4 rounded-lg">
    <h3 class="text-lg font-semibold mb-3">Request Body</h3>
    @if($body)
        <pre class="text-sm font-mono bg-white p-2 rounded border overflow-auto">{{ json_encode($body, JSON_PRETTY_PRINT) }}</pre>
    @else
        <p class="text-gray-500">No request body</p>
    @endif
</div>
