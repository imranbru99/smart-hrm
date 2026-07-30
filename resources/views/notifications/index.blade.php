<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-extrabold text-2xl text-gray-900 dark:text-white leading-tight flex items-center gap-2.5">
                    <span class="p-2 rounded-xl bg-blue-600 text-white shadow-md">🔔</span>
                    System Notifications & Alerts
                </h2>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Review leave approvals, payslip releases, and important system updates.</p>
            </div>
            @if(Auth::user()->unreadNotifications->count() > 0)
                <form method="POST" action="{{ route('notifications.readAll') }}">
                    @csrf
                    <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl shadow-sm transition-colors">
                        ✓ Mark All as Read
                    </button>
                </form>
            @endif
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto space-y-3">
        @forelse($notifications as $note)
            <div class="bg-white dark:bg-gray-900 rounded-2xl p-5 border {{ $note->unread() ? 'border-blue-500 dark:border-blue-500 ring-2 ring-blue-500/10 shadow-md bg-blue-50/20 dark:bg-blue-950/20' : 'border-gray-200 dark:border-gray-800 shadow-sm opacity-80' }} flex items-center justify-between transition-all hover:opacity-100">
                <div class="flex items-start space-x-4">
                    <div class="p-3 rounded-xl {{ $note->unread() ? 'bg-blue-600 text-white shadow-md' : 'bg-gray-100 dark:bg-gray-800 text-gray-500' }} text-lg">
                        {{ match($note->data['type'] ?? '') {
                            'leave_request' => '🏖',
                            'leave_status'  => '📋',
                            'payslip_generated' => '💵',
                            default => '🔔'
                        } }}
                    </div>
                    <div>
                        <div class="flex items-center space-x-2">
                            <h4 class="font-extrabold text-sm text-gray-900 dark:text-white">
                                {{ $note->data['title'] ?? 'System Alert' }}
                            </h4>
                            @if($note->unread())
                                <span class="px-2 py-0.5 bg-blue-600 text-white text-[9px] font-black uppercase rounded-full tracking-wider">NEW</span>
                            @endif
                        </div>
                        <p class="text-xs text-gray-600 dark:text-gray-300 mt-1">{{ $note->data['message'] ?? '' }}</p>
                        <span class="text-[11px] text-gray-400 font-mono mt-2 block">{{ $note->created_at->diffForHumans() }}</span>
                    </div>
                </div>

                <div class="flex items-center space-x-2 shrink-0">
                    <a href="{{ route('notifications.read', $note->id) }}" class="px-3.5 py-1.5 bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700 text-gray-800 dark:text-gray-200 text-xs font-bold rounded-xl transition-colors">
                        View &rarr;
                    </a>
                </div>
            </div>
        @empty
            <div class="py-16 text-center text-gray-400 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800">
                <span class="text-4xl block mb-2">🔕</span>
                <span class="font-bold text-base text-gray-600 dark:text-gray-300">No notifications to display</span>
                <p class="text-xs text-gray-400 mt-1">When system activities occur, alerts will show up right here.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-6 max-w-4xl mx-auto">{{ $notifications->links() }}</div>
</x-app-layout>
