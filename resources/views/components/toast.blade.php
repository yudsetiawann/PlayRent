<div
    x-data="{
        toasts: [],
        add(detail) {
            const id = Date.now() + Math.random();
            this.toasts.push({ id, message: detail.message || detail, type: detail.type || 'info' });
            setTimeout(() => this.remove(id), 4000);
        },
        remove(id) {
            this.toasts = this.toasts.filter(t => t.id !== id);
        }
    }"
    x-on:toast.window="add($event.detail)"
    class="fixed bottom-4 right-4 z-50 flex flex-col gap-2 max-w-sm w-full pointer-events-none px-4 sm:px-0"
    aria-live="polite"
>
    <template x-for="toast in toasts" :key="toast.id">
        <div
            x-transition:enter="ease-out duration-200"
            x-transition:enter-start="opacity-0 translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="pointer-events-auto flex items-center justify-between gap-3 rounded-md border border-line bg-surface px-4 py-3 text-sm font-medium text-ink shadow-elevated"
        >
            <span x-text="toast.message"></span>
            <button type="button" @click="remove(toast.id)" class="text-muted hover:text-ink" aria-label="Tutup notifikasi">
                <x-icon name="x" class="w-4 h-4" />
            </button>
        </div>
    </template>
</div>
