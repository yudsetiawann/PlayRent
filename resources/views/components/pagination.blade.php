@props(['paginator'])

@if ($paginator && $paginator->hasPages())
    <div {{ $attributes->merge(['class' => 'mt-5 bg-surface border border-line rounded-md px-4 py-3']) }}>
        {{ $paginator->links() }}
    </div>
@endif
