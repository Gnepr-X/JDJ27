<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Administration') · JDJ 27</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-cream font-sans text-ink">

    <header class="bg-pine text-white">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4">
            <div>
                <p class="text-xs uppercase tracking-wide text-gold">{{ config('jdj.diocese') }}</p>
                <h1 class="font-display text-xl font-bold">Administration {{ config('jdj.name') }}</h1>
            </div>

            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit"
                        class="rounded-xl border border-white/40 px-4 py-2 text-sm font-semibold hover:bg-white/10">
                    Déconnexion
                </button>
            </form>
        </div>

        <nav class="border-t border-white/10">
            <div class="mx-auto flex max-w-6xl gap-1 overflow-x-auto px-4 py-2 text-sm">
                <a href="{{ route('admin.dashboard') }}"
                   class="whitespace-nowrap rounded-lg px-3 py-1.5 font-medium {{ request()->routeIs('admin.dashboard') ? 'bg-white/15 text-gold' : 'hover:bg-white/10' }}">
                    Tableau de bord
                </a>
                <a href="{{ route('admin.payments.index') }}"
                   class="whitespace-nowrap rounded-lg px-3 py-1.5 font-medium {{ request()->routeIs('admin.payments.*') ? 'bg-white/15 text-gold' : 'hover:bg-white/10' }}">
                    Paiements
                </a>
                <a href="{{ route('admin.pilgrims.index') }}"
                   class="whitespace-nowrap rounded-lg px-3 py-1.5 font-medium {{ request()->routeIs('admin.pilgrims.*') ? 'bg-white/15 text-gold' : 'hover:bg-white/10' }}">
                    Pèlerins
                </a>
            </div>
        </nav>
    </header>

    <main class="mx-auto max-w-6xl px-4 py-8">
        @if (session('success'))
            <div class="mb-6 rounded-xl border border-pine/30 bg-pine/10 px-4 py-3 text-sm font-medium text-pine">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-sm font-medium text-red-700">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

</body>
</html>