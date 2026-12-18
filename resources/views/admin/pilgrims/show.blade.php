@extends('layouts.admin')

@section('title', $pilgrim->full_name)

@section('content')
    <div class="mb-6 flex items-center justify-between">
        <h2 class="font-display text-2xl font-bold">{{ $pilgrim->full_name }}</h2>
        <a href="{{ route('admin.pilgrims.index') }}" class="text-sm font-semibold text-pine hover:underline">← Retour à la liste</a>
    </div>

    <div class="grid gap-6 md:grid-cols-2">
        <div class="rounded-2xl border border-pine/20 bg-white p-5">
            <div class="flex gap-4">
                @if ($pilgrim->photo_url)
                    <img src="{{ $pilgrim->photo_url }}" alt="Photo" class="h-40 w-32 rounded-xl object-cover">
                @endif

                <div class="text-sm">
                    <x-status-badge :status="$pilgrim->status" />
                    <p class="mt-2 text-ink/70">N° pèlerin</p>
                    <p class="font-display text-xl font-bold text-pine">{{ $pilgrim->pilgrim_number ?? '—' }}</p>
                </div>
            </div>

            <dl class="mt-5 space-y-2 text-sm">
                <div class="flex justify-between"><dt class="text-ink/70">Date de naissance</dt><dd class="font-semibold">{{ $pilgrim->date_naissance->format('d/m/Y') }}</dd></div>
                <div class="flex justify-between"><dt class="text-ink/70">Téléphone</dt><dd class="font-semibold">{{ $pilgrim->telephone }}</dd></div>
                <div class="flex justify-between"><dt class="text-ink/70">Doyenné</dt><dd class="font-semibold">{{ $pilgrim->doyenne->name }}</dd></div>
                <div class="flex justify-between"><dt class="text-ink/70">Paroisse ou groupe</dt><dd class="font-semibold">{{ $pilgrim->paroisse->name }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-ink/70">Maladie ou allergie</dt><dd class="text-right font-semibold">{{ $pilgrim->maladie_allergie ?: '—' }}</dd></div>
                <div class="flex justify-between"><dt class="text-ink/70">Inscrit le</dt><dd>{{ $pilgrim->created_at->format('d/m/Y H:i') }}</dd></div>
            </dl>
        </div>

        <div class="space-y-6">
            <div class="rounded-2xl border border-pine/20 bg-white p-5">
                <h3 class="mb-3 font-display text-lg font-bold">Paiements</h3>

                <div class="space-y-3">
                    @forelse ($pilgrim->payments as $payment)
                        <a href="{{ route('admin.payments.show', $payment) }}"
                           class="flex items-center justify-between rounded-xl border border-sand px-4 py-3 text-sm hover:border-pine">
                            <div>
                                <p class="font-semibold">{{ $payment->type_label }} · {{ $payment->method_label }}</p>
                                <p class="text-ink/60">{{ number_format($payment->amount, 0, ',', ' ') }} FCFA</p>
                            </div>
                            <x-status-badge :status="$payment->status" />
                        </a>
                    @empty
                        <p class="text-sm text-ink/60">Aucun paiement.</p>
                    @endforelse
                </div>
            </div>

            <div class="rounded-2xl border border-pine/20 bg-white p-5">
                <h3 class="mb-3 font-display text-lg font-bold">T-shirts</h3>

                @forelse ($pilgrim->tshirtOrders as $order)
                    <div class="flex items-center justify-between rounded-xl border border-sand px-4 py-3 text-sm">
                        <p class="font-semibold">Taille {{ $order->size }} × {{ $order->quantity }}</p>
                        <p class="text-ink/60">{{ number_format($order->total, 0, ',', ' ') }} FCFA</p>
                    </div>
                @empty
                    <p class="text-sm text-ink/60">Aucune commande de T-shirt.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection