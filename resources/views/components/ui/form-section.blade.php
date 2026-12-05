@props([
    'title' => null,
    'description' => null,
])

<section {{ $attributes->class(['sme-panel overflow-hidden rounded-2xl sme-surface']) }}>
    @if ($title || $description)
        <header class="sme-panel-header px-4 py-4 sm:px-5">
            @if ($title)
                <h2 class="text-base font-semibold tracking-tight text-[color:var(--sme-text)]">{{ $title }}</h2>
            @endif
            @if ($description)
                <p class="mt-1 text-sm leading-relaxed text-muted">{{ $description }}</p>
            @endif
        </header>
    @endif
    <div class="sme-panel-body px-4 py-5 sm:px-5">
        {{ $slot }}
    </div>
</section>
