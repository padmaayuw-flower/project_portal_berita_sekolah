@props(['routing'])

<div class="bg-purple-50 p-4 rounded-lg">
    <h3 class="text-lg font-semibold mb-3">Routing Information</h3>
    @if($routing)
        <pre class="text-sm font-mono bg-white p-2 rounded border overflow-auto">{{ json_encode($routing, JSON_PRETTY_PRINT) }}</pre>
    @else
        <p class="text-gray-500">No routing information available</p>
    @endif
</div>
