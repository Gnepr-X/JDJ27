@extends('layouts.public')

@section('title', 'Ma carte du pèlerin')
@section('heading', 'Ma carte du pèlerin')
@section('subheading', 'Étape 3 sur 3 · Inscription confirmée')

@section('content')
    <div class="overflow-hidden rounded-3xl border border-pine bg-white">
        <div class="bg-pine px-5 py-4">
            <p class="font-display text-2xl font-bold tracking-wide text-gold">JDJ 27 · PÈLERIN</p>
        </div>

        <div class="p-5">
            <div class="flex gap-4">
                <div class="flex h-36 w-28 shrink-0 items-center justify-center overflow-hidden rounded-2xl bg-sand text-sm text-ink/60">
                    @if ($pilgrim->photo_url)
                        <img src="{{ $pilgrim->photo_url }}" alt="Photo de {{ $pilgrim->full_name }}" class="h-full w-full object-cover">
                    @else
                        Photo
                    @endif
                </div>

                <div class="min-w-0">
                    <p class="font-display text-xl font-bold leading-tight">{{ $pilgrim->full_name }}</p>
                    <p class="mt-2">{{ $pilgrim->paroisse->name }}</p>
                    <p>Doyenné {{ $pilgrim->doyenne->name }}</p>

                    @if ($tshirt)
                        <p>
                            T-shirt : {{ $tshirt['size'] }}{{ $tshirt['quantity'] > 1 ? ' × ' . $tshirt['quantity'] : '' }}
                            · {{ $tshirt['paid'] ? 'Payé' : 'Paiement en attente' }}
                        </p>
                    @endif
                </div>
            </div>

            <div class="mt-5 flex items-end justify-between gap-4">
                <div class="h-28 w-28 shrink-0 [&>svg]:h-full [&>svg]:w-full">
                    {!! $qr !!}
                </div>

                <div class="text-right">
                    <p class="text-sm text-ink/70">N° pèlerin</p>
                    <p class="font-display text-2xl font-bold text-pine">{{ $pilgrim->pilgrim_number }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-6 space-y-3">
        <a href="{{ route('card.pdf', $pilgrim) }}"
           class="block rounded-2xl bg-pine px-4 py-4 text-center text-lg font-semibold text-white hover:bg-pine-dark">
            Télécharger en PDF
        </a>

        <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener"
           class="block rounded-2xl border border-pine bg-white px-4 py-4 text-center text-lg font-semibold text-pine hover:bg-pine hover:text-white">
            Envoyer par WhatsApp
        </a>

        @unless ($tshirt)
            <a href="{{ route('shop.show', $pilgrim) }}"
               class="block pt-2 text-center text-sm font-semibold text-pine underline">
                Commander un T-shirt officiel
            </a>
        @endunless
    </div>
@endsection