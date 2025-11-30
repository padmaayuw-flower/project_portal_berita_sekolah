@props(['exception'])

<div class="bg-gray-50 p-4 rounded-lg">
    <h3 class="text-lg font-semibold mb-3">Stack Trace</h3>
    <div class="space-y-2">
        @foreach($exception->getTrace() as $trace)
            <div class="text-sm font-mono bg-white p-2 rounded border">
                @if(isset($trace['file']))
                    {{ $trace['file'] }}:{{ $trace['line'] ?? '?' }}
                @endif
                @if(isset($trace['function']))
                    <span class="text-blue-600">{{ $trace['function'] }}()</span>
                @endif
            </div>
        @endforeach
    </div>
</div>
