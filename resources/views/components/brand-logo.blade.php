@props([
    'compact' => false,
])

<span {{ $attributes->class(['inline-flex items-center gap-3']) }}>
    <span @class([
        'grid shrink-0 place-items-center rounded-2xl bg-teal-deep text-white shadow-lg shadow-teal-900/15',
        'size-9' => $compact,
        'size-10' => ! $compact,
    ])>
        <x-heroicon-o-share @class([
            'size-4' => $compact,
            'size-5' => ! $compact,
        ]) />
    </span>
    <span @class([
        'font-bold tracking-[-0.045em] text-ink',
        'text-base' => $compact,
        'text-xl' => ! $compact,
    ])>
        Camp<span class="text-teal-700">Connect</span>
    </span>
</span>
