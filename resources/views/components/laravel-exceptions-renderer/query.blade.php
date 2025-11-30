@props(['queries'])

<div class="bg-blue-50 p-4 rounded-lg">
    <h3 class="text-lg font-semibold mb-3">Database Queries</h3>
    @if($queries && count($queries) > 0)
        <div class="space-y-2">
            @foreach($queries as $query)
                <div class="text-sm font-mono bg-white p-2 rounded border">
                    {{ $query['sql'] ?? $query }}
                </div>
            @endforeach
        </div>
    @else
        <p class="text-gray-500">No queries executed</p>
    @endif
</div>
