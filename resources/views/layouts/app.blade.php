@if (auth()->check() && auth()->user()->hasAnyRole(['admin', 'kasir']))
    @include('layouts.staff', ['header' => $header ?? null, 'slot' => $slot])
@else
    @include('layouts.customer', ['header' => $header ?? null, 'slot' => $slot])
@endif
