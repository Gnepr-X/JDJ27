@extends('layouts.admin')

@section('title', 'Paiement #' . $payment->id)

@section('content')
    @php $pilgrim = $payment->pilgrim; @endphp

    <div class="mb-6 flex items-center justify-between">
        <h2 class="font-display text-2xl font-bold">Paiement #{{ $payment->id }}</h2>
        <a href="{{ route('admin.payments.index') }}" class="text-sm font-semibold text-pine hover:underline">← Retour à la liste</a>
    </div>

    <div class="grid gap-6 md:grid-cols-2">
        {{-- Infos --}}
        <div class="space-y-6">
            <div class="rounded-2xl border border-pine/20 bg-white p-5">
                <h3 class="mb-3 font-display text-lg font-bold">Pèlerin</h3>
                <div class="flex gap-4">
                    @if ($pilgrim->photo_url)
                        <img src="{{ $pilgrim->photo_url }}" alt="Photo" class="h-28 w-24 rounded-xl object-cover">
                    @endif
                    <div class="text-sm">
                        <p class="font-display text-lg font-bold">{{ $pilgrim->full_name }}</p>
                        <p>{{ $pilgrim->pilgrim_number ?? 'Pas encore de numéro' }}</p>
                        <p>{{ $pilgrim->paroisse->name }} · {{ $pilgrim->doyenne->name }}</p>
                        <p>{{ $pilgrim->telephone }}</p>
                        <a href="{{ route('admin.pilgrims.show', $pilgrim) }}" class="mt-2 inline-block font-semibold text-pine hover:underline">
                            Voir la fiche
                        </a>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-pine/20 bg-white p-5">
                <h3 class="mb-3 font-display text-lg font-bold">Paiement</h3>
                <dl class="space-y-2 text-sm">
                    <div class="flex justify-between"><dt class="text-ink/70">Type</dt><dd class="font-semibold">{{ $payment->type_label }}</dd></div>
                    @if ($payment->tshirtOrder)
                        <div class="flex justify-between">
                            <dt class="text-ink/70">Commande</dt>
                            <dd class="font-semibold">T-shirt {{ $payment->tshirtOrder->size }} × {{ $payment->tshirtOrder->quantity }}</dd>
                        </div>
                    @endif
                    <div class="flex justify-between"><dt class="text-ink/70">Moyen</dt><dd class="font-semibold">{{ $payment->method_label }}</dd></div>
                    <div class="flex justify-between"><dt class="text-ink/70">Montant</dt><dd class="font-semibold">{{ number_format($payment->amount, 0, ',', ' ') }} FCFA</dd></div>
                    <div class="flex justify-between"><dt class="text-ink/70">Créé le</dt><dd>{{ $payment->created_at->format('d/m/Y H:i') }}</dd></div>
                    <div class="flex justify-between"><dt class="text-ink/70">Preuve envoyée le</dt><dd>{{ $payment->hasProof() ? $payment->updated_at->format('d/m/Y H:i') : '—' }}</dd></div>
                    @if ($payment->validated_at)
                        <div class="flex justify-between"><dt class="text-ink/70">Validé le</dt><dd>{{ $payment->validated_at->format('d/m/Y H:i') }}</dd></div>
                    @endif
                    <div class="flex items-center justify-between"><dt class="text-ink/70">Statut</dt><dd><x-status-badge :status="$payment->status" /></dd></div>
                </dl>
            </div>

            @if ($payment->canBeReviewed())
                <div class="flex gap-3">
                    <form method="POST" action="{{ route('admin.payments.approve', $payment) }}" class="flex-1"
                          onsubmit="return confirm('Valider ce paiement ?')">
                        @csrf
                        <button type="submit" class="w-full rounded-2xl bg-pine px-4 py-3.5 font-semibold text-white hover:bg-pine-dark">
                            Valider
                        </button>
                    </form>

                    <form method="POST" action="{{ route('admin.payments.reject', $payment) }}" class="flex-1"
                          onsubmit="return confirm('Rejeter ce paiement ? Le pèlerin pourra renvoyer une preuve.')">
                        @csrf
                        <button type="submit" class="w-full rounded-2xl border border-red-400 px-4 py-3.5 font-semibold text-red-700 hover:bg-red-50">
                            Rejeter
                        </button>
                    </form>
                </div>
            @elseif (! $payment->hasProof() && $payment->status === 'en_attente')
                <p class="rounded-xl bg-sand px-4 py-3 text-sm">Le pèlerin n'a pas encore envoyé de preuve de paiement.</p>
            @endif
        </div>

        {{-- Preuve --}}
        <div class="rounded-2xl border border-pine/20 bg-white p-5">
            <h3 class="mb-3 font-display text-lg font-bold">Preuve de paiement</h3>

            @if ($payment->hasProof())
                <a href="{{ route('admin.payments.proof', $payment) }}" target="_blank">
                    <img src="{{ route('admin.payments.proof', $payment) }}" alt="Preuve de paiement"
                         class="max-h-[32rem] w-full rounded-xl border border-sand object-contain">
                </a>
                <p class="mt-2 text-xs text-ink/60">Cliquez sur l'image pour l'ouvrir en grand.</p>
            @else
                <p class="text-sm text-ink/60">Aucune preuve envoyée.</p>
            @endif
        </div>
    </div>
@endsection