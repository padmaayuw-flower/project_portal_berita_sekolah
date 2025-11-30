@props(['headers'])

<div class="bg-green-50 p-4 rounded-lg">
    <h3 class="text-lg font-semibold mb-3">Request Headers</h3>
    @if($headers && count($headers) > 0)
        <div class="space-y-2">
            @foreach($headers as $key => $value)
                <div class="text-sm">
                    <span class="font-semibold">{{ $key }}:</span> {{ is_array($value) ? implode(', ', $value) : $value }}
                </div>
            @endforeach
        </div>
    @else
        <p class="text-gray-500">No headers available</p>
    @endif
</div>
