@props([
    'title' => null,
    'description' => null,
    'icon' => 'inbox',
])

<div {{ $attributes->class(['sme-empty']) }}>
    <div class="sme-empty-icon" aria-hidden="true">
        @svg('lucide-'.$icon, 'h-6 w-6')
    </div>
    @if ($title)
        <p class="sme-empty-title">{{ $title }}</p>
    @endif
    @if ($description)
        <p class="sme-empty-desc">{{ $description }}</p>
    @endif
    @isset($action)
        <div class="mt-4">{{ $action }}</div>
    @endisset
    {{ $slot }}
</div>
