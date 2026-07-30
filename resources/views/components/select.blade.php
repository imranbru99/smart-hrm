@props([
    'disabled' => false,
    'label' => null,
    'error' => null,
    'hint' => null,
    'id' => null,
    'required' => false,
    'options' => [], // Array of key => value or objects
    'placeholder' => 'Select an option',
    'selected' => null,
])

@php
    $id = $id ?? $attributes->get('name', 'select_' . uniqid());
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

    <select {{ $disabled ? 'disabled' : '' }}
            id="{{ $id }}"
            {{ $attributes->merge([
                'class' => 'w-full rounded-lg border text-sm transition-colors duration-150 focus:outline-none focus:ring-2 disabled:bg-gray-100 dark:disabled:bg-gray-800 disabled:cursor-not-allowed py-2 px-3.5 ' .
                ($hasError ? 
                    'border-rose-500 text-rose-900 dark:text-rose-200 focus:border-rose-500 focus:ring-rose-500/20 bg-rose-50/30 dark:bg-rose-900/10' : 
                    'border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white focus:border-indigo-500 focus:ring-indigo-500/20')
            ]) }}>
        @if($placeholder)
            <option value="" disabled {{ is_null($selected) || $selected === '' ? 'selected' : '' }}>{{ $placeholder }}</option>
        @endif

        @if(count($options) > 0)
            @foreach($options as $value => $text)
                <option value="{{ $value }}" {{ (string)$selected === (string)$value ? 'selected' : '' }}>{{ $text }}</option>
            @endforeach
        @else
            {{ $slot }}
        @endif
    </select>

    @if($errorMessage)
        <p class="mt-1 text-xs text-rose-600 dark:text-rose-400 flex items-center gap-1">
            <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-5a.75.75 0 01.75.75v4.5a.75.75 0 01-1.5 0v-4.5A.75.75 0 0110 5zm0 10a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/></svg>
            {{ $errorMessage }}
        </p>
    @elseif($hint)
        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ $hint }}</p>
    @endif
</div>
