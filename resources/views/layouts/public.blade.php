<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'JDJ 27') · {{ config('jdj.diocese') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-sand/40 font-sans text-ink">

    <div class="mx-auto min-h-screen max-w-md bg-cream shadow-xl">
        <header class="bg-pine px-6 py-8 text-white">
            <p class="text-sm uppercase tracking-wide text-gold">{{ config('jdj.diocese') }}</p>
            <h1 class="font-display text-3xl font-bold">@yield('heading')</h1>
            <p class="mt-1 text-sm text-gold">@yield('subheading')</p>
        </header>

        <main class="px-6 py-6">
            @if (session('success'))
                <div class="mb-5 rounded-xl border border-pine/30 bg-pine/10 px-4 py-3 text-sm font-medium text-pine">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-5 rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-sm font-medium text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>

</body>
</html>