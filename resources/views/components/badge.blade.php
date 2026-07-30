@props(['variant' => 'primary', 'size' => 'sm'])

@php
    $colors = [
        'primary' => 'bg-indigo-50 text-indigo-700 dark:bg-indigo-900/30 dark:text-indigo-300 border-indigo-200/50 dark:border-indigo-800',
        'success' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300 border-emerald-200/50 dark:border-emerald-800',
        'warning' => 'bg-amber-50 text-amber-700 dark:bg-amber-900/30 dark:text-amber-300 border-amber-200/50 dark:border-amber-800',
        'danger' => 'bg-rose-50 text-rose-700 dark:bg-rose-900/30 dark:text-rose-300 border-rose-200/50 dark:border-rose-800',
        'info' => 'bg-sky-50 text-sky-700 dark:bg-sky-900/30 dark:text-sky-300 border-sky-200/50 dark:border-sky-800',
        'gray' => 'bg-gray-100 text-gray-700 dark:bg-gray-700/50 dark:text-gray-300 border-gray-200/50 dark:border-gray-600',
        'purple' => 'bg-purple-50 text-purple-700 dark:bg-purple-900/30 dark:text-purple-300 border-purple-200/50 dark:border-purple-800',
        'pink' => 'bg-pink-50 text-pink-700 dark:bg-pink-900/30 dark:text-pink-300 border-pink-200/50 dark:border-pink-800',
    ];

    $sizes = [
        'xs' => 'text-[10px] px-1.5 py-0.5 font-medium',
        'sm' => 'text-xs px-2.5 py-0.5 font-medium',
        'md' => 'text-sm px-3 py-1 font-semibold',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-full border ' . ($colors[$variant] ?? $colors['primary']) . ' ' . ($sizes[$size] ?? $sizes['sm'])]) }}>
    {{ $slot }}
</span>
