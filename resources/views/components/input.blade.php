@props([
    'disabled' => false,
    'label' => null,
    'error' => null,
    'hint' => null,
    'id' => null,
    'type' => 'text',
    'required' => false,
])

@php
    $id = $id ?? $attributes->get('name', 'input_' . uniqid());
    $hasError = $error || ($attributes->get('name') && $errors->has($attributes->get('name')));
    $errorMessage = $error ?? ($attributes->get('name') ? $errors->first($attributes->get('name')) : null);
@endphp

<div class="w-full">
    @if($label)
        <label for="{{ $id }}" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
            {{ $label }}
            @if($required)
                <span class="text-rose-500">*</span>
            @endif
        </label>
    @endif

    <div class="relative rounded-lg shadow-sm">
        @if(isset($prefix))
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400 dark:text-gray-500 text-sm">
                {{ $prefix }}
            </div>
        @endif

        <input {{ $disabled ? 'disabled' : '' }}
               type="{{ $type }}"
               id="{{ $id }}"
               {{ $attributes->merge([
                   'class' => 'w-full rounded-lg border text-sm transition-colors duration-150 focus:outline-none focus:ring-2 disabled:bg-gray-100 dark:disabled:bg-gray-800 disabled:cursor-not-allowed ' .
                   (isset($prefix) ? 'pl-10 ' : 'pl-3.5 ') .
                   (isset($suffix) ? 'pr-10 ' : 'pr-3.5 ') .
                   'py-2 ' .
                   ($hasError ? 
                       'border-rose-500 text-rose-900 dark:text-rose-200 placeholder-rose-300 dark:placeholder-rose-500 focus:border-rose-500 focus:ring-rose-500/20 bg-rose-50/30 dark:bg-rose-900/10' : 
                       'border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 focus:border-indigo-500 focus:ring-indigo-500/20')
               ]) }}>

        @if(isset($suffix))
            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-400 dark:text-gray-500 text-sm">
                {{ $suffix }}
            </div>
        @endif
    </div>

    @if($errorMessage)
        <p class="mt-1 text-xs text-rose-600 dark:text-rose-400 flex items-center gap-1">
            <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-5a.75.75 0 01.75.75v4.5a.75.75 0 01-1.5 0v-4.5A.75.75 0 0110 5zm0 10a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/></svg>
            {{ $errorMessage }}
        </p>
    @elseif($hint)
        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ $hint }}</p>
    @endif
</div>
