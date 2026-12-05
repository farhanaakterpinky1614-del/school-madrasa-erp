@props([
    'label' => null,
    'hint' => null,
    'error' => null,
    'id' => null,
])

@php
    $id = $id ?? 'textarea-'.uniqid();
@endphp

<div {{ $attributes->only('class')->class(['sme-field']) }}>
    @if ($label)
        <label for="{{ $id }}" class="sme-label">{{ $label }}</label>
    @endif

    <textarea
        id="{{ $id }}"
        {{ $attributes->except('class')->merge([
            'class' => 'sme-control sme-textarea'.($error ? ' sme-control-invalid' : ''),
            'rows' => $attributes->get('rows', 3),
        ]) }}
    >{{ $slot }}</textarea>

    @if ($error)
        <p class="sme-field-error" role="alert">{{ $error }}</p>
    @elseif ($hint)
        <p class="sme-field-hint">{{ $hint }}</p>
    @endif
</div>
