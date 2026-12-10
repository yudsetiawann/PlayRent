@if (session('success'))
    <div role="status" class="mb-5 rounded-md bg-status-available-bg border border-status-available-border p-4 text-sm text-status-available-fg flex items-start gap-3 pr-enter">
        <x-icon name="check-circle" class="w-5 h-5 shrink-0 mt-0.5" />
        <div class="font-semibold">{{ session('success') }}</div>
    </div>
@endif

@if (session('error'))
    <div role="alert" class="mb-5 rounded-md bg-status-maintenance-bg border border-status-maintenance-border p-4 text-sm text-status-maintenance-fg flex items-start gap-3 pr-enter">
        <x-icon name="x-circle" class="w-5 h-5 shrink-0 mt-0.5" />
        <div class="font-semibold">{{ session('error') }}</div>
    </div>
@endif

@if (session('warning'))
    <div role="alert" class="mb-5 rounded-md bg-status-in-use-bg border border-status-in-use-border p-4 text-sm text-status-in-use-fg flex items-start gap-3 pr-enter">
        <x-icon name="alert" class="w-5 h-5 shrink-0 mt-0.5" />
        <div class="font-semibold">{{ session('warning') }}</div>
    </div>
@endif

@if (session('status'))
    <div role="status" class="mb-5 rounded-md bg-status-booked-bg border border-status-booked-border p-4 text-sm text-status-booked-fg flex items-start gap-3 pr-enter">
        <x-icon name="info" class="w-5 h-5 shrink-0 mt-0.5" />
        <div class="font-semibold">{{ session('status') }}</div>
    </div>
@endif

@if ($errors->any())
    <div role="alert" class="mb-5 rounded-md bg-status-maintenance-bg border border-status-maintenance-border p-4 text-sm text-status-maintenance-fg pr-enter">
        <div class="flex items-center gap-2 font-bold mb-1.5">
            <x-icon name="alert" class="w-5 h-5 shrink-0" />
            <span>Ada beberapa kolom yang perlu dicek lagi:</span>
        </div>
        <ul class="list-disc list-inside space-y-1 text-xs ml-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
