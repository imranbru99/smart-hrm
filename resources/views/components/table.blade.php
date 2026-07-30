@props(['headers' => [], 'emptyMessage' => 'No records found.', 'pagination' => null])

<div class="overflow-x-auto">
    <table class="w-full text-left border-collapse">
        @if(count($headers) > 0 || isset($thead))
            <thead>
                <tr class="bg-gray-50/75 dark:bg-gray-700/50 border-y border-gray-100 dark:border-gray-700/60 text-xs uppercase tracking-wider font-semibold text-gray-500 dark:text-gray-400">
                    @if(isset($thead))
                        {{ $thead }}
                    @else
                        @foreach($headers as $header)
                            <th scope="col" class="px-6 py-3.5">{{ $header }}</th>
                        @endforeach
                    @endif
                </tr>
            </thead>
        @endif
        <tbody class="divide-y divide-gray-100 dark:divide-gray-700/60 text-sm text-gray-700 dark:text-gray-300">
            {{ $slot }}
        </tbody>
    </table>
</div>

@if($pagination)
    <div class="px-6 py-4 border-t border-gray-100 dark:border-gray-700/60">
        {{ $pagination }}
    </div>
@endif
