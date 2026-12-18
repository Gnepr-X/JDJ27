@extends('layouts.admin')

@section('title', 'Tableau de bord')

@section('content')
    <h2 class="mb-6 font-display text-2xl font-bold">Tableau de bord</h2>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <a href="{{ route('admin.pilgrims.index') }}" class="rounded-2xl border border-pine/20 bg-white p-5 hover:border-pine">
            <p class="text-sm text-ink/70">Pèlerins inscrits</p>
            <p class="mt-1 font-display text-3xl font-bold text-pine">{{ $totalPilgrims }}</p>
        </a>

        <a href="{{ route('admin.pilgrims.index', ['status' => 'confirme']) }}" class="rounded-2xl border border-pine/20 bg-white p-5 hover:border-pine">
            <p class="text-sm text-ink/70">Inscriptions confirmées</p>
            <p class="mt-1 font-display text-3xl font-bold text-pine">{{ $confirmedPilgrims }}</p>
        </a>

        <a href="{{ route('admin.payments.index', ['status' => 'en_attente']) }}" class="rounded-2xl border border-gold bg-gold/15 p-5 hover:border-pine">
            <p class="text-sm text-ink/70">Paiements à valider</p>
            <p class="mt-1 font-display text-3xl font-bold text-pine">{{ $pendingPayments }}</p>
        </a>

        <a href="{{ route('admin.payments.index', ['status' => 'valide']) }}" class="rounded-2xl border border-pine/20 bg-white p-5 hover:border-pine">
            <p class="text-sm text-ink/70">Paiements validés</p>
            <p class="mt-1 font-display text-3xl font-bold text-pine">{{ $validatedPayments }}</p>
        </a>
    </div>

    <h3 class="mb-3 mt-10 font-display text-xl font-bold">Derniers paiements à valider</h3>

    <div class="overflow-x-auto rounded-2xl border border-pine/20 bg-white">
        <table class="w-full text-left text-sm">
            <thead class="bg-sand/60 text-xs uppercase tracking-wide text-ink/70">
                <tr>
                    <th class="px-4 py-3">Pèlerin</th>
                    <th class="px-4 py-3">Type</th>
                    <th class="px-4 py-3">Montant</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($latestPending as $payment)
                    <tr class="border-t border-sand">
                        <td class="px-4 py-3 font-medium">{{ $payment->pilgrim->full_name }}</td>
                        <td class="px-4 py-3">{{ $payment->type_label }}</td>
                        <td class="px-4 py-3">{{ number_format($payment->amount, 0, ',', ' ') }} FCFA</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.payments.show', $payment) }}" class="font-semibold text-pine hover:underline">Examiner</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-6 text-center text-ink/60">Aucun paiement en attente de validation.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection