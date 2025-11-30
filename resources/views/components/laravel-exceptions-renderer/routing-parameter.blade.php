@props(['routeParameters'])

<div class="bg-indigo-50 p-4 rounded-lg">
    <h3 class="text-lg font-semibold mb-3">Route Parameters</h3>
    @if($routeParameters && count($routeParameters) > 0)
        <pre class="text-sm font-mono bg-white p-2 rounded border overflow-auto">{{ json_encode($routeParameters, JSON_PRETTY_PRINT) }}</pre>
    @else
        <p class="text-gray-500">No route parameters</p>
    @endif
</div>
