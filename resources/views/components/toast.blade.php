<div x-data="{
        notifications: [],
        add(e) {
            const id = Date.now();
            this.notifications.push({
                id: id,
                type: e.type || 'info',
                message: e.message || 'Notification',
                title: e.title || null
            });
            setTimeout(() => this.remove(id), 5000);
        },
        remove(id) {
            this.notifications = this.notifications.filter(n => n.id !== id);
        }
    }"
    @notify.window="add($event.detail)"
    x-init="
        @if(session('success'))
            add({ type: 'success', title: 'Success', message: '{{ addslashes(session('success')) }}' });
        @endif
        @if(session('error'))
            add({ type: 'error', title: 'Error', message: '{{ addslashes(session('error')) }}' });
        @endif
        @if(session('warning'))
            add({ type: 'warning', title: 'Warning', message: '{{ addslashes(session('warning')) }}' });
        @endif
        @if(session('info'))
            add({ type: 'info', title: 'Info', message: '{{ addslashes(session('info')) }}' });
        @endif
    "
    class="fixed bottom-5 right-5 z-50 flex flex-col space-y-3 max-w-sm w-full pointer-events-none px-4">

    <template x-for="note in notifications" :key="note.id">
        <div x-show="true"
             x-transition:enter="transform ease-out duration-300 transition"
             x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
             x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0"
             x-transition:leave="transition ease-in duration-100"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="pointer-events-auto w-full overflow-hidden rounded-xl bg-white dark:bg-gray-800 shadow-lg border border-gray-100 dark:border-gray-700 p-4 ring-1 ring-black/5 dark:ring-white/5">
            <div class="flex items-start">
                <div class="shrink-0">
                    <template x-if="note.type === 'success'">
                        <div class="h-8 w-8 rounded-full bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 flex items-center justify-center">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                        </div>
                    </template>
                    <template x-if="note.type === 'error'">
                        <div class="h-8 w-8 rounded-full bg-rose-50 dark:bg-rose-900/30 text-rose-600 dark:text-rose-400 flex items-center justify-center">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                        </div>
                    </template>
                    <template x-if="note.type === 'warning'">
                        <div class="h-8 w-8 rounded-full bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 flex items-center justify-center">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" /></svg>
                        </div>
                    </template>
                    <template x-if="note.type === 'info'">
                        <div class="h-8 w-8 rounded-full bg-sky-50 dark:bg-sky-900/30 text-sky-600 dark:text-sky-400 flex items-center justify-center">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" /></svg>
                        </div>
                    </template>
                </div>
                <div class="ml-3 w-0 flex-1 pt-0.5">
                    <template x-if="note.title">
                        <p class="text-sm font-semibold text-gray-900 dark:text-white" x-text="note.title"></p>
                    </template>
                    <p class="text-xs text-gray-600 dark:text-gray-300" :class="{'mt-1': note.title}" x-text="note.message"></p>
                </div>
                <div class="ml-4 flex shrink-0">
                    <button @click="remove(note.id)" class="inline-flex rounded-md text-gray-400 hover:text-gray-500 focus:outline-none">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>
            </div>
        </div>
    </template>
</div>
