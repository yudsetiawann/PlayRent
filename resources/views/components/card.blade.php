@props([
    'variant' => 'plain',
    'padding' => 'md',
])

@php
$variants = [
    'plain' => 'pr-surface',
    'raised' => 'pr-surface-raised',
    'glow' => 'pr-surface-glow',
];

$paddings = [
    'none' => '',
    'sm' => 'p-4',
    'md' => 'p-5 sm:p-6',
    'lg' => 'p-6 sm:p-8',
];
@endphp

<div {{ $attributes->merge(['class' => ($variants[$variant] ?? $variants['plain']) . ' ' . ($paddings[$padding] ?? $paddings['md'])]) }}>
    {{ $slot }}
</div>
