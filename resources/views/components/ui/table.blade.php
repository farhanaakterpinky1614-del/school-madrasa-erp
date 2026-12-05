@props([
    'headers' => [],
    'mobileCards' => false,
])

<div {{ $attributes->class([
    'sme-table-shell rounded-2xl sme-surface',
    'overflow-hidden' => ! $mobileCards,
]) }}>
    <div @class([
        'sme-table-scroll overscroll-x-contain',
        'overflow-x-auto' => ! $mobileCards,
        'sm:overflow-x-auto' => $mobileCards,
    ])>
        <table class="sme-table min-w-full text-sm {{ $mobileCards ? 'sme-table-responsive' : '' }}">
            @if (count($headers))
                <thead class="sme-panel-header">
                    <tr>
                        @foreach ($headers as $header)
                            <th scope="col" class="sme-th sticky top-0">
                                {{ $header }}
                            </th>
                        @endforeach
                    </tr>
                </thead>
            @endif
            <tbody class="sme-tbody">
                {{ $slot }}
            </tbody>
        </table>
    </div>
</div>
