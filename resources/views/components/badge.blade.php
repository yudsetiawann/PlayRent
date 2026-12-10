@props([
    'status' => null,
    'type' => 'auto',
    'label' => null,
    'overdue' => false,
    'refund' => false,
    'size' => 'md',
])

@php
// Single source of truth for all Unit, Rental, and Payment statuses
$map = [
    // Unit statuses
    'available' => [
        'label' => 'Tersedia',
        'icon' => 'check-circle',
        'classes' => 'bg-status-available-bg text-status-available-fg border-status-available-border',
    ],
    'in_use' => [
        'label' => 'Dipakai',
        'icon' => 'play',
        'classes' => 'bg-status-in-use-bg text-status-in-use-fg border-status-in-use-border',
    ],
    'maintenance' => [
        'label' => 'Maintenance',
        'icon' => 'wrench',
        'classes' => 'bg-status-maintenance-bg text-status-maintenance-fg border-status-maintenance-border',
    ],

    // Rental statuses
    'booked' => [
        'label' => 'Booked',
        'icon' => 'calendar',
        'classes' => 'bg-status-booked-bg text-status-booked-fg border-status-booked-border',
    ],
    'in_progress' => [
        'label' => 'Sedang Main',
        'icon' => 'play',
        'classes' => 'bg-status-in-use-bg text-status-in-use-fg border-status-in-use-border',
    ],
    'completed' => [
        'label' => 'Selesai',
        'icon' => 'check-circle',
        'classes' => 'bg-status-available-bg text-status-available-fg border-status-available-border',
    ],
    'cancelled' => [
        'label' => 'Dibatalkan',
        'icon' => 'x-circle',
        'classes' => 'bg-surface-2 text-muted border-line',
    ],

    // Payment statuses
    'unpaid' => [
        'label' => 'Belum Lunas',
        'icon' => 'clock',
        'classes' => 'bg-status-maintenance-bg text-status-maintenance-fg border-status-maintenance-border',
    ],
    'partially_paid' => [
        'label' => 'Sebagian',
        'icon' => 'wallet',
        'classes' => 'bg-status-in-use-bg text-status-in-use-fg border-status-in-use-border',
    ],
    'paid' => [
        'label' => 'Lunas',
        'icon' => 'check-circle',
        'classes' => 'bg-status-available-bg text-status-available-fg border-status-available-border',
    ],
    'refunded' => [
        'label' => 'Refund',
        'icon' => 'refresh',
        'classes' => 'bg-status-booked-bg text-status-booked-fg border-status-booked-border',
    ],

    // Special flags
    'overdue' => [
        'label' => 'Telat/Overdue',
        'icon' => 'alert',
        'classes' => 'bg-status-overdue-bg text-status-overdue-fg border-status-overdue-border font-bold',
    ],
    'refund' => [
        'label' => 'Perlu Refund',
        'icon' => 'refresh',
        'classes' => 'bg-status-overdue-bg text-status-overdue-fg border-status-overdue-border font-bold',
    ],
];

$key = $overdue ? 'overdue' : ($refund ? 'refund' : (string) $status);
$meta = $map[$key] ?? [
    'label' => $label ?? ucfirst(str_replace('_', ' ', $key)),
    'icon' => 'info',
    'classes' => 'bg-surface-2 text-muted border-line',
];

$displayLabel = $label ?? $meta['label'];
$sizeClasses = $size === 'sm' ? 'px-2 py-0.5 text-[11px] gap-1' : 'px-2.5 py-1 text-xs gap-1.5';
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center font-semibold rounded-full border whitespace-nowrap {$sizeClasses} {$meta['classes']}"]) }}>
    <x-icon :name="$meta['icon']" class="{{ $size === 'sm' ? 'w-3 h-3' : 'w-3.5 h-3.5' }} shrink-0" />
    <span>{{ $displayLabel }}</span>
</span>
