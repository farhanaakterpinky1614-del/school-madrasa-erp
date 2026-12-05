@props([
    'label' => null,
    'hint' => null,
    'error' => null,
    'id' => null,
])

@php
    $id = $id ?? 'select-'.uniqid();
@endphp

<div {{ $attributes->only('class')->class(['sme-field']) }}>
    @if ($label)
        <label for="{{ $id }}" class="sme-label">{{ $label }}</label>
    @endif

    <select
        id="{{ $id }}"
        {{ $attributes->except('class')->merge([
            'class' => 'sme-control sme-select'.($error ? ' sme-control-invalid' : ''),
        ]) }}
    >
        {{ $slot }}
    </select>

    @if ($error)
        <p class="sme-field-error" role="alert">{{ $error }}</p>
    @elseif ($hint)
        <p class="sme-field-hint">{{ $hint }}</p>
    @endif
</div>
