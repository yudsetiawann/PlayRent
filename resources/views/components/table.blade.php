@props([
    'headers' => [],
])

<div {{ $attributes->merge(['class' => 'bg-surface border border-line rounded-lg shadow-card overflow-hidden']) }}>
    @if (isset($mobile))
        <div class="md:hidden divide-y divide-line">
            {{ $mobile }}
        </div>
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                @if (!empty($headers))
                    <thead class="bg-surface-2 border-b border-line text-xs font-semibold uppercase tracking-wider text-muted">
                        <tr>
                            @foreach ($headers as $header)
                                <th class="px-5 py-3.5">{{ $header }}</th>
                            @endforeach
                        </tr>
                    </thead>
                @elseif (isset($head))
                    <thead class="bg-surface-2 border-b border-line text-xs font-semibold uppercase tracking-wider text-muted">
                        {{ $head }}
                    </thead>
                @endif
                <tbody class="divide-y divide-line">
                    {{ $slot }}
                </tbody>
            </table>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                @if (!empty($headers))
                    <thead class="bg-surface-2 border-b border-line text-xs font-semibold uppercase tracking-wider text-muted">
                        <tr>
                            @foreach ($headers as $header)
                                <th class="px-5 py-3.5">{{ $header }}</th>
                            @endforeach
                        </tr>
                    </thead>
                @elseif (isset($head))
                    <thead class="bg-surface-2 border-b border-line text-xs font-semibold uppercase tracking-wider text-muted">
                        {{ $head }}
                    </thead>
                @endif
                <tbody class="divide-y divide-line">
                    {{ $slot }}
                </tbody>
            </table>
        </div>
    @endif
</div>
