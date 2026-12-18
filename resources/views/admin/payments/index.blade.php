@extends('layouts.admin')

@section('title', 'Paiements')

@section('content')
    @php
        $tabs = [
            'en_attente' => 'À valider',
            'sans_preuve' => 'Sans preuve',
            'valide' => 'Validés',
            'rejete' => 'Rejetés',
            'all' => 'Tous',
        ];
    @endphp

    <h2 class="mb-6 font-display text-2xl font-bold">Paiements</h2>

    <div class="mb-4 flex flex-wrap gap-2">
        @foreach ($tabs as $key => $label)
            <a href="{{ route('admin.payments.index', array_filter(['status' => $key, 'type' => $type, 'q' => $q])) }}"
               class="rounded-full border px-4 py-1.5 text-sm font-semibold {{ $status === $key ? 'border-pine bg-pine text-white' : 'border-pine/30 bg-white text-pine hover:border-pine' }}">
                {{ $label }} <span class="opacity-70">({{ $counts[$key] }})</span>
            </a>
        @endforeach
    </div>

    <form method="GET" action="{{ route('admin.payments.index') }}" class="mb-6 flex flex-wrap gap-2">
        <input type="hidden" name="status" value="{{ $status }}">

        <input type="text" name="q" value="{{ $q }}" placeholder="Nom, prénom, téléphone ou n° pèlerin"
               class="w-full rounded-xl border border-ink/30 bg-white px-4 py-2 text-sm sm:w-80">

        <select name="type" class="rounded-xl border border-ink/30 bg-white px-3 py-2 text-sm">
            <option value="">Tous les types</option>
            <option value="inscription" @selected($type === 'inscription')>Inscription</option>
            <option value="tshirt" @selected($type === 'tshirt')>T-shirt</option>
        </select>

        <button type="submit" class="rounded-xl bg-pine px-4 py-2 text-sm font-semibold text-white hover:bg-pine-dark">
            Filtrer
        </button>
    </form>

    <div class="overflow-x-auto rounded-2xl border border-pine/20 bg-white">
        <table class="w-full text-left text-sm">
            <thead class="bg-sand/60 text-xs uppercase tracking-wide text-ink/70">
                <tr>
                    <th class="px-4 py-3">Date</th>
                    <th class="px-4 py-3">Pèlerin</th>
                    <th class="px-4 py-3">Type</th>
                    <th class="px-4 py-3">Moyen</th>
                    <th class="px-4 py-3">Montant</th>
                    <th class="px-4 py-3">Preuve</th>
                    <th class="px-4 py-3">Statut</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($payments as $payment)
                    <tr class="border-t border-sand">
                        <td class="whitespace-nowrap px-4 py-3">{{ $payment->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-4 py-3">
                            <p class="font-medium">{{ $payment->pilgrim->full_name }}</p>
                            <p class="text-xs text-ink/60">{{ $payment->pilgrim->pilgrim_number ?? 'Pas encore de numéro' }}</p>
                        </td>
                        <td class="px-4 py-3">{{ $payment->type_label }}</td>
                        <td class="px-4 py-3">{{ $payment->method_label }}</td>
                        <td class="whitespace-nowrap px-4 py-3">{{ number_format($payment->amount, 0, ',', ' ') }} FCFA</td>
                        <td class="px-4 py-3">{{ $payment->hasProof() ? 'Oui' : 'Non' }}</td>
                        <td class="px-4 py-3"><x-status-badge :status="$payment->status" /></td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.payments.show', $payment) }}" class="font-semibold text-pine hover:underline">Examiner</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-8 text-center text-ink/60">Aucun paiement dans cette catégorie.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $payments->links() }}
    </div>
@endsection