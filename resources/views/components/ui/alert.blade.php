@props([
    'tone' => 'success',
    'dismissible' => true,
])

@php
    $tones = [
        'success' => 'sme-alert-success',
        'warning' => 'sme-alert-warning',
        'danger' => 'sme-alert-danger',
        'info' => 'sme-alert-info',
    ];
@endphp

<div
    x-data="{ show: true }"
    x-show="show"
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="translate-y-2 opacity-0"
    x-transition:enter-end="translate-y-0 opacity-100"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    {{ $attributes->class(['sme-alert', $tones[$tone] ?? $tones['info']]) }}
    role="status"
>
    <div class="min-w-0 flex-1 text-sm leading-relaxed">{{ $slot }}</div>
    @if ($dismissible)
        <button type="button" class="sme-alert-dismiss" @click="show = false" aria-label="{{ __('ui.dismiss') }}">
            <x-lucide-x class="h-4 w-4" />
        </button>
    @endif
</div>
