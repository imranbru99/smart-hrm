<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-extrabold text-2xl text-gray-900 dark:text-white leading-tight flex items-center gap-2.5">
                    <span class="p-2 rounded-xl bg-amber-500 text-white shadow-md">📢</span>
                    Company Notice Board & Announcements
                </h2>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Stay updated with organizational policies, upcoming holidays, events, and urgent alerts.</p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('assets.index') }}" class="inline-flex items-center px-3 py-1.5 border border-gray-300 dark:border-gray-600 rounded-lg text-xs font-semibold text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 transition-colors shadow-sm">
                    💻 Company Assets &rarr;
                </a>
                @if(Auth::user()->hasRole(['Super Admin', 'HR Admin']))
                    <x-button @click="$dispatch('open-modal', 'create-announcement-modal')" variant="primary" size="sm" class="bg-amber-600 hover:bg-amber-700 font-bold px-4 py-2">
                        + Publish Announcement
                    </x-button>
                @endif
            </div>
        </div>
    </x-slot>

    <!-- Filter Bar -->
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <form method="GET" action="{{ route('announcements.index') }}" class="flex items-center gap-2">
            <select name="type" onchange="this.form.submit()" class="bg-white dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-xl text-xs font-bold px-3 py-2 text-gray-900 dark:text-white">
                <option value="">All Notice Types</option>
                @foreach(['General', 'Event', 'Policy', 'Holiday', 'Urgent'] as $t)
                    <option value="{{ $t }}" {{ request('type') === $t ? 'selected' : '' }}>{{ $t }}</option>
                @endforeach
            </select>
            @if(request('type'))
                <a href="{{ route('announcements.index') }}" class="text-xs text-gray-400 hover:underline">Reset Filter</a>
            @endif
        </form>
        <span class="text-xs text-gray-400 font-mono">Showing active announcements</span>
    </div>

    <!-- Notice Board Cards Feed -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($announcements as $notice)
            <div class="bg-white dark:bg-gray-900 rounded-2xl p-6 border {{ $notice->is_pinned ? 'border-amber-400/80 dark:border-amber-600 ring-2 ring-amber-400/20 shadow-lg' : 'border-gray-200/80 dark:border-gray-800 shadow-sm' }} flex flex-col justify-between relative overflow-hidden group hover:shadow-md transition-all">
                @if($notice->is_pinned)
                    <div class="absolute top-0 right-0 bg-amber-500 text-white font-black text-[9px] uppercase px-3 py-1 rounded-bl-xl shadow-sm tracking-widest flex items-center gap-1">
                        <span>📌 PINNED NOTICE</span>
                    </div>
                @endif

                <div class="space-y-3">
                    <div class="flex items-center space-x-2">
                        <x-badge :variant="match($notice->type) {
                            'Urgent'  => 'danger',
                            'Holiday' => 'success',
                            'Policy'  => 'info',
                            'Event'   => 'warning',
                            default   => 'gray'
                        }" size="xs">
                            {{ $notice->type }}
                        </x-badge>
                        <span class="text-[11px] text-gray-400 font-mono">{{ $notice->created_at->format('M d, Y') }}</span>
                    </div>

                    <h3 class="font-extrabold text-base text-gray-900 dark:text-white group-hover:text-amber-600 transition-colors leading-snug">
                        {{ $notice->title }}
                    </h3>

                    <div class="text-xs text-gray-600 dark:text-gray-300 whitespace-pre-wrap leading-relaxed border-t border-gray-100 dark:border-gray-800 pt-3">
                        {{ $notice->content }}
                    </div>
                </div>

                <div class="mt-6 pt-3 border-t border-gray-100 dark:border-gray-800 flex items-center justify-between text-[11px] text-gray-400 font-mono">
                    <span>Posted by: <strong class="text-gray-700 dark:text-gray-300">{{ $notice->creator->name ?? 'HR Admin' }}</strong></span>
                    <div class="flex items-center space-x-2">
                        @if($notice->expires_at)
                            <span class="text-rose-500 font-semibold" title="Valid until">⏳ Exp: {{ $notice->expires_at->format('M d') }}</span>
                        @endif

                        @if(Auth::user()->hasRole(['Super Admin', 'HR Admin']))
                            <button @click="$dispatch('open-modal', 'edit-notice-modal-{{ $notice->id }}')" class="text-indigo-600 hover:underline font-sans font-bold">Edit</button>
                            <form method="POST" action="{{ route('announcements.destroy', $notice) }}" class="inline-block" onsubmit="return confirm('Delete this announcement?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:underline font-sans font-bold ml-1">Del</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Edit Modal -->
            @if(Auth::user()->hasRole(['Super Admin', 'HR Admin']))
                <x-modal name="edit-notice-modal-{{ $notice->id }}" maxWidth="md">
                    <form method="POST" action="{{ route('announcements.update', $notice) }}" class="p-6 text-left">
                        @csrf
                        @method('PUT')
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Edit Announcement</h3>

                        <div class="space-y-4">
                            <x-input label="Notice Title *" name="title" value="{{ old('title', $notice->title) }}" required />

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Category Type *</label>
                                    <select name="type" required class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white">
                                        @foreach(['General', 'Event', 'Policy', 'Holiday', 'Urgent'] as $t)
                                            <option value="{{ $t }}" {{ $notice->type === $t ? 'selected' : '' }}>{{ $t }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <x-input label="Expiry Date (Optional)" type="date" name="expires_at" value="{{ old('expires_at', $notice->expires_at?->format('Y-m-d')) }}" />
                            </div>

                            <div class="flex items-center space-x-2 pt-1">
                                <input type="checkbox" id="pin-{{ $notice->id }}" name="is_pinned" value="1" {{ $notice->is_pinned ? 'checked' : '' }} class="rounded border-gray-300 text-amber-600 focus:ring-amber-500">
                                <label for="pin-{{ $notice->id }}" class="text-sm font-bold text-gray-700 dark:text-gray-300">📌 Pin this announcement to top of Notice Board</label>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Announcement Content *</label>
                                <textarea name="content" rows="4" required class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-xl text-sm px-4 py-3 text-gray-900 dark:text-white">{{ old('content', $notice->content) }}</textarea>
                            </div>
                        </div>

                        <div class="mt-6 flex justify-end space-x-3">
                            <x-button type="button" variant="ghost" @click="$dispatch('close')">Cancel</x-button>
                            <x-button type="submit" variant="primary" class="bg-amber-600 hover:bg-amber-700 font-bold px-6">Save Changes</x-button>
                        </div>
                    </form>
                </x-modal>
            @endif
        @empty
            <div class="col-span-full py-16 text-center text-gray-400 bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800">
                <span class="text-4xl block mb-2">📢</span>
                <span class="font-bold text-base text-gray-600 dark:text-gray-300">Notice Board is currently empty!</span>
                <p class="text-xs text-gray-400 mt-1">When HR or Management publishes news, holidays, or alerts, they will appear here.</p>
            </div>
        @endforelse
    </div>
    <div class="mt-6">{{ $announcements->links() }}</div>

    <!-- Create Announcement Modal -->
    @if(Auth::user()->hasRole(['Super Admin', 'HR Admin']))
        <x-modal name="create-announcement-modal" maxWidth="md">
            <form method="POST" action="{{ route('announcements.store') }}" class="p-6">
                @csrf
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Publish Notice Board Announcement</h3>

                <div class="space-y-4">
                    <x-input label="Notice Title *" name="title" value="{{ old('title') }}" required placeholder="e.g. Annual Townhall Meeting, Independence Day Holiday" />

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Category Type *</label>
                            <select name="type" required class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg text-sm px-3 py-2 text-gray-900 dark:text-white">
                                <option value="General">General Notice</option>
                                <option value="Event">Event / Celebration</option>
                                <option value="Policy">Policy Update</option>
                                <option value="Holiday">Holiday Announcement</option>
                                <option value="Urgent">Urgent Alert</option>
                            </select>
                        </div>
                        <x-input label="Expiry Date (Optional)" type="date" name="expires_at" value="{{ old('expires_at') }}" />
                    </div>

                    <div class="flex items-center space-x-2 pt-1">
                        <input type="checkbox" id="pin-new" name="is_pinned" value="1" {{ old('is_pinned') ? 'checked' : '' }} class="rounded border-gray-300 text-amber-600 focus:ring-amber-500">
                        <label for="pin-new" class="text-sm font-bold text-gray-700 dark:text-gray-300">📌 Pin this announcement to top of Notice Board</label>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Announcement Content *</label>
                        <textarea name="content" rows="4" required class="w-full bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-xl text-sm px-4 py-3 text-gray-900 dark:text-white" placeholder="Type full details of the notice, schedule, and guidelines...">{{ old('content') }}</textarea>
                    </div>
                </div>

                <div class="mt-6 flex justify-end space-x-3">
                    <x-button type="button" variant="ghost" @click="$dispatch('close')">Cancel</x-button>
                    <x-button type="submit" variant="primary" class="bg-amber-600 hover:bg-amber-700 font-bold px-6">Publish Now</x-button>
                </div>
            </form>
        </x-modal>
    @endif
</x-app-layout>
