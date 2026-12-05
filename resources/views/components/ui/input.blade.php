@props([
    'label' => null,
    'hint' => null,
    'error' => null,
    'id' => null,
])

@php
    $id = $id ?? 'input-'.uniqid();
    $type = $attributes->get('type', 'text');
@endphp

<div {{ $attributes->only('class')->class(['sme-field']) }}>
    @if ($label)
        <label for="{{ $id }}" class="sme-label">
            {{ $label }}
        </label>
    @endif

    <input
        id="{{ $id }}"
        {{ $attributes->except('class')->merge([
            'type' => $type,
            'class' => 'sme-control'.($error ? ' sme-control-invalid' : ''),
        ]) }}
    />

    @if ($error)
        <p class="sme-field-error" role="alert">{{ $error }}</p>
    @elseif ($hint)
        <p class="sme-field-hint">{{ $hint }}</p>
    @endif
</div>
