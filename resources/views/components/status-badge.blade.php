@props(['status'])

@php
    $map = [
        'en_attente' => ['En attente', 'bg-gold/30 text-ink'],
        'valide' => ['Validé', 'bg-pine/15 text-pine'],
        'confirme' => ['Confirmé', 'bg-pine/15 text-pine'],
        'rejete' => ['Rejeté', 'bg-red-100 text-red-700'],
    ];

    [$label, $classes] = $map[$status] ?? [$status, 'bg-sand text-ink'];
@endphp

<span {{ $attributes->merge(['class' => "inline-block rounded-full px-3 py-1 text-xs font-semibold {$classes}"]) }}>
    {{ $label }}
</span>