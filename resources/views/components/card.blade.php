@props(['title' => null, 'subtitle' => null, 'footer' => null, 'noPadding' => false])

<div {{ $attributes->merge(['class' => 'bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700/60 transition-all duration-200 overflow-hidden']) }}>
    @if($title || $subtitle || isset($header))
        <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-700/60 flex items-center justify-between">
            <div>
                @if($title)
                    <h3 class="text-base font-semibold text-gray-900 dark:text-white">{{ $title }}</h3>
                @endif
                @if($subtitle)
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">{{ $subtitle }}</p>
                @endif
            </div>
            @if(isset($header))
                <div class="flex items-center space-x-2">
                    {{ $header }}
                </div>
            @endif
        </div>
    @endif

    <div class="{{ $noPadding ? '' : 'p-6' }}">
        {{ $slot }}
    </div>

    @if($footer || isset($footerSlot))
        <div class="px-6 py-3 bg-gray-50/50 dark:bg-gray-700/30 border-t border-gray-100 dark:border-gray-700/60 flex items-center justify-end space-x-3">
            {{ $footer ?? $footerSlot }}
        </div>
    @endif
</div>
