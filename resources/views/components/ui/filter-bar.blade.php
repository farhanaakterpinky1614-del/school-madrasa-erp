@props([
    'method' => 'GET',
    'action' => null,
])

<form
    method="{{ $method }}"
    @if ($action) action="{{ $action }}" @endif
    {{ $attributes->class(['sme-filter-bar']) }}
>
    <div class="sme-filter-fields">
        {{ $slot }}
    </div>
    @isset($actions)
        <div class="sme-filter-actions">
            {{ $actions }}
        </div>
    @endisset
</form>
