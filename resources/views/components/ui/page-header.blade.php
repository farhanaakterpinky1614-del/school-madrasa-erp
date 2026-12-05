@props([
    'eyebrow' => null,
    'title' => null,
    'description' => null,
])

<div {{ $attributes->class(['sme-page-header flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between']) }}>
    <div class="min-w-0 flex-1">
        @if ($eyebrow)
            <p class="sme-page-eyebrow mb-1.5">{{ $eyebrow }}</p>
        @endif
        @if ($title)
            <h1 class="sme-page-title">{{ $title }}</h1>
        @endif
        @if ($description)
            <p class="sme-page-desc mt-1.5 max-w-2xl">{{ $description }}</p>
        @endif
        @isset($meta)
            <div class="mt-2">{{ $meta }}</div>
        @endisset
    </div>
    @isset($actions)
        <div class="sme-page-actions flex flex-wrap items-center gap-2 sm:justify-end">
            {{ $actions }}
        </div>
    @endisset
</div>
