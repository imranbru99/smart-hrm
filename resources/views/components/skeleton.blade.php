@props(['type' => 'line', 'lines' => 1])

<div class="animate-pulse space-y-3 w-full">
    @if($type === 'line')
        @for($i = 0; $i < $lines; $i++)
            <div class="h-4 bg-gray-200 dark:bg-gray-700 rounded-md {{ $i === $lines - 1 && $lines > 1 ? 'w-2/3' : 'w-full' }}"></div>
        @endfor
    @elseif($type === 'card')
        <div class="p-6 rounded-xl bg-white dark:bg-gray-800 border border-gray-100 dark:border-gray-700 space-y-4">
            <div class="h-5 bg-gray-200 dark:bg-gray-700 rounded-md w-1/3"></div>
            <div class="space-y-2">
                <div class="h-4 bg-gray-200 dark:bg-gray-700 rounded-md w-full"></div>
                <div class="h-4 bg-gray-200 dark:bg-gray-700 rounded-md w-4/5"></div>
            </div>
        </div>
    @elseif($type === 'table')
        <div class="space-y-2">
            <div class="h-10 bg-gray-200 dark:bg-gray-700 rounded-lg w-full"></div>
            @for($i = 0; $i < ($lines ?: 5); $i++)
                <div class="h-12 bg-gray-100 dark:bg-gray-800 rounded-lg w-full"></div>
            @endfor
        </div>
    @elseif($type === 'avatar')
        <div class="h-10 w-10 rounded-full bg-gray-200 dark:bg-gray-700"></div>
    @endif
</div>
