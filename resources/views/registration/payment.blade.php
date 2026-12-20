@extends('layouts.public')

@php
    $isTshirt = $payment->type === \App\Models\Payment::TYPE_TSHIRT;
    $order = $payment->tshirtOrder;
    $validated = $payment->isValidated();
    $hasProof = $payment->hasProof();
    $rejected = $payment->status === \App\Models\Payment::STATUS_REJECTED;
    $waiting = $hasProof && ! $validated && ! $rejected;
@endphp

@section('title', 'Paiement')
@section('heading', $isTshirt ? 'Paiement du T-shirt' : "Paiement de l'inscription")
@section('subheading', $isTshirt ? 'Étape 2 sur 3 · Paiement du T-shirt' : 'Étape 1 sur 3 · Paiement')

@section('content')

    {{-- Récapitulatif --}}
    <div class="rounded-2xl border border-pine/20 bg-white p-5">
        <div class="flex gap-4">
            @if ($pilgrim->photo_url)
                <img src="{{ $pilgrim->photo_url }}" alt="Photo" class="h-28 w-24 rounded-xl object-cover">
            @endif

            <div>
                <p class="font-display text-lg font-bold">{{ $pilgrim->full_name }}</p>
                <p class="text-sm">{{ $pilgrim->paroisse->name }}</p>
                <p class="text-sm">Doyenné {{ $pilgrim->doyenne->name }}</p>
                <p class="text-sm">{{ $pilgrim->telephone }}</p>
            </div>
        </div>

        @if ($isTshirt && $order)
            <hr class="my-4 border-sand">
            <p class="text-sm">
                T-shirt officiel JDJ 27 · taille <strong>{{ $order->size }}</strong> · quantité <strong>{{ $order->quantity }}</strong>
            </p>
        @endif
    </div>

    {{-- Paiement validé --}}
    @if ($validated)
        <div class="mt-6 rounded-2xl border border-pine/30 bg-pine/10 p-5">
            <p class="font-display text-lg font-bold text-pine">Paiement validé ✓</p>

            @if ($isTshirt)
                <p class="mt-1 text-sm">Votre T-shirt est payé. Merci !</p>

                <a href="{{ route('card.show', $pilgrim) }}"
                   class="mt-4 block rounded-2xl bg-pine px-4 py-3.5 text-center font-semibold text-white hover:bg-pine-dark">
                    Voir ma carte du pèlerin
                </a>
            @else
                <p class="mt-1 text-sm">Votre inscription est confirmée.</p>

                @if ($pilgrim->pilgrim_number)
                    <p class="mt-3 text-sm text-ink/70">N° pèlerin</p>
                    <p class="font-display text-2xl font-bold text-pine">{{ $pilgrim->pilgrim_number }}</p>
                @endif

                <a href="{{ route('shop.show', $pilgrim) }}"
                   class="mt-4 block rounded-2xl bg-pine px-4 py-3.5 text-center font-semibold text-white hover:bg-pine-dark">
                    Commander mon T-shirt
                </a>

                <a href="{{ route('card.show', $pilgrim) }}"
                   class="mt-3 block text-center text-sm font-semibold text-pine underline">
                    Voir ma carte du pèlerin
                </a>
            @endif
        </div>
    @else
        {{-- Instructions de paiement --}}
        <div class="mt-6 rounded-2xl border border-pine/20 bg-white p-5">
            <div class="flex items-center justify-between">
                <span class="text-sm text-ink/70">Moyen de paiement</span>
                <span class="font-semibold">{{ $payment->method_label }}</span>
            </div>
            <div class="mt-2 flex items-center justify-between">
                <span class="text-sm text-ink/70">Montant à envoyer</span>
                <span class="font-display text-xl font-bold text-pine">{{ number_format($payment->amount, 0, ',', ' ') }} FCFA</span>
            </div>

            @if ($number)
                <p class="mt-4 text-sm text-ink/70">Envoyez le montant au numéro :</p>
                <div class="mt-1 flex items-center justify-between rounded-xl bg-sand px-4 py-3">
                    <span id="pay-number" class="font-display text-xl font-bold">{{ $number }}</span>
                    <button type="button" onclick="copyText(document.getElementById('pay-number').textContent.trim(), this)"
                            class="rounded-lg border border-pine px-3 py-1 text-sm font-semibold text-pine hover:bg-pine hover:text-white">
                        Copier
                    </button>
                </div>
            @endif

            <ol class="mt-4 list-decimal space-y-1 pl-5 text-sm">
                <li>Ouvrez votre application {{ $payment->method_label }}.</li>
                <li>Envoyez exactement <strong>{{ number_format($payment->amount, 0, ',', ' ') }} FCFA</strong> au numéro ci-dessus.</li>
                <li>Faites une capture d'écran de la confirmation du paiement.</li>
                <li>Envoyez cette capture ci-dessous.</li>
            </ol>
        </div>

        {{-- État de la preuve --}}
        @if ($waiting)
            <div class="mt-6 rounded-2xl border border-gold bg-gold/20 p-5">
                <p class="font-display text-lg font-bold">Preuve reçue · en attente de validation</p>
                <p class="mt-1 text-sm">Notre équipe vérifie votre paiement. Revenez sur cette page pour suivre l'avancement.</p>
                <a href="{{ route('pilgrim.payments.show', [$pilgrim, $payment]) }}"
                   class="mt-3 inline-block rounded-xl border border-pine px-4 py-2 text-sm font-semibold text-pine hover:bg-pine hover:text-white">
                    Actualiser le statut
                </a>
            </div>
        @elseif ($rejected)
            <div class="mt-6 rounded-2xl border border-red-300 bg-red-50 p-5">
                <p class="font-display text-lg font-bold text-red-700">Paiement non validé</p>
                <p class="mt-1 text-sm text-red-700">Votre paiement n'a pas pu être vérifié. Merci d'envoyer une nouvelle preuve valide.</p>
            </div>
        @endif

        {{-- Formulaire d'envoi de la preuve --}}
        <details class="mt-6 rounded-2xl border border-pine/20 bg-white p-5" @if (! $waiting) open @endif>
            <summary class="cursor-pointer font-display text-lg font-bold">
                {{ $waiting ? 'Envoyer une autre preuve' : 'Envoyer ma preuve de paiement' }}
            </summary>

            <form id="proof-form" method="POST" action="{{ route('pilgrim.payments.proof', [$pilgrim, $payment]) }}"
                  enctype="multipart/form-data" class="mt-4 space-y-4">
                @csrf

                <div>
                    <input type="file" name="proof" accept="image/*"
                           class="block w-full rounded-2xl border border-ink/30 bg-white px-3 py-3 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-sand file:px-3 file:py-2 file:font-semibold">
                    @error('proof') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <button id="proof-btn" type="submit"
                        class="w-full rounded-2xl bg-pine px-4 py-3.5 text-lg font-semibold text-white hover:bg-pine-dark disabled:opacity-60">
                    Envoyer
                </button>
            </form>
        </details>

        {{-- Modifier la commande de T-shirt + accès à la carte --}}
        @if ($isTshirt && $order)
            <form method="POST" action="{{ route('shop.cancel', [$pilgrim, $order]) }}" class="mt-4"
                  onsubmit="return confirm('Annuler cette commande pour en créer une nouvelle ?')">
                @csrf
                <button type="submit"
                        class="w-full rounded-2xl border border-ink/30 px-4 py-3 text-sm font-semibold text-ink/80 hover:bg-sand">
                    Modifier ma commande (taille, quantité, moyen de paiement)
                </button>
            </form>

            <a href="{{ route('card.show', $pilgrim) }}"
               class="mt-4 block text-center text-sm font-semibold text-pine underline">
                Voir ma carte du pèlerin
            </a>
        @endif
    @endif

    {{-- Lien personnel --}}
    <div class="mt-6 rounded-2xl bg-sand px-4 py-3 text-sm">
        <p>Gardez cette page en favori pour suivre votre dossier.</p>
        <button type="button" onclick="copyText(window.location.href, this)"
                class="mt-2 rounded-lg border border-pine px-3 py-1 text-sm font-semibold text-pine hover:bg-pine hover:text-white">
            Copier le lien
        </button>
    </div>

    <script>
        function copyText(text, btn) {
            const done = () => {
                const old = btn.textContent;
                btn.textContent = 'Copié ✓';
                setTimeout(() => btn.textContent = old, 1500);
            };

            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(text).then(done);
            } else {
                const area = document.createElement('textarea');
                area.value = text;
                document.body.appendChild(area);
                area.select();
                document.execCommand('copy');
                area.remove();
                done();
            }
        }

        const proofForm = document.getElementById('proof-form');
        if (proofForm) {
            proofForm.addEventListener('submit', () => {
                const btn = document.getElementById('proof-btn');
                btn.disabled = true;
                btn.textContent = 'Envoi en cours...';
            });
        }
    </script>
@endsection