@extends('layouts.admin')

@section('title', 'Pèlerins')

@section('content')
    <h2 class="mb-6 font-display text-2xl font-bold">Pèlerins <span class="text-base font-medium text-ink/60">({{ $total }})</span></h2>

    <form method="GET" action="{{ route('admin.pilgrims.index') }}" class="mb-6 flex flex-wrap gap-2">
        <input type="text" name="q" value="{{ $q }}" placeholder="Nom, prénom, téléphone ou n° pèlerin"
               class="w-full rounded-xl border border-ink/30 bg-white px-4 py-2 text-sm sm:w-80">

        <select name="status" class="rounded-xl border border-ink/30 bg-white px-3 py-2 text-sm">
            <option value="">Tous les statuts</option>
            <option value="confirme" @selected($status === 'confirme')>Confirmés</option>
            <option value="en_attente" @selected($status === 'en_attente')>En attente</option>
        </select>

        <button type="submit" class="rounded-xl bg-pine px-4 py-2 text-sm font-semibold text-white hover:bg-pine-dark">
            Filtrer
        </button>
    </form>

    <div class="overflow-x-auto rounded-2xl border border-pine/20 bg-white">
        <table class="w-full text-left text-sm">
            <thead class="bg-sand/60 text-xs uppercase tracking-wide text-ink/70">
                <tr>
                    <th class="px-4 py-3">Photo</th>
                    <th class="px-4 py-3">Pèlerin</th>
                    <th class="px-4 py-3">N°</th>
                    <th class="px-4 py-3">Doyenné / Paroisse</th>
                    <th class="px-4 py-3">Téléphone</th>
                    <th class="px-4 py-3">Statut</th>
                    <th class="px-4 py-3">Inscrit le</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pilgrims as $pilgrim)
                    <tr class="border-t border-sand">
                        <td class="px-4 py-3">
                            @if ($pilgrim->photo_url)
                                <img src="{{ $pilgrim->photo_url }}" alt="" class="h-12 w-10 rounded-lg object-cover">
                            @endif
                        </td>
                        <td class="px-4 py-3 font-medium">{{ $pilgrim->full_name }}</td>
                        <td class="whitespace-nowrap px-4 py-3">{{ $pilgrim->pilgrim_number ?? '—' }}</td>
                        <td class="px-4 py-3">
                            <p>{{ $pilgrim->paroisse->name }}</p>
                            <p class="text-xs text-ink/60">{{ $pilgrim->doyenne->name }}</p>
                        </td>
                        <td class="whitespace-nowrap px-4 py-3">{{ $pilgrim->telephone }}</td>
                        <td class="px-4 py-3"><x-status-badge :status="$pilgrim->status" /></td>
                        <td class="whitespace-nowrap px-4 py-3">{{ $pilgrim->created_at->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.pilgrims.show', $pilgrim) }}" class="font-semibold text-pine hover:underline">Voir</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-8 text-center text-ink/60">Aucun pèlerin trouvé.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $pilgrims->links() }}
    </div>
@endsection