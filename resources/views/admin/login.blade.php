<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion admin · JDJ 27</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-cream font-sans text-ink">

    <div class="mx-auto max-w-md">
        <div class="bg-pine px-6 py-8 text-white">
            <p class="text-sm uppercase tracking-wide text-gold">{{ config('jdj.diocese') }}</p>
            <h1 class="font-display text-3xl font-bold">Administration {{ config('jdj.name') }}</h1>
            <p class="mt-1 text-sm text-gold">Connexion</p>
        </div>

        <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-5 px-6 py-8">
            @csrf

            <div>
                <label for="email" class="mb-1 block text-sm font-semibold text-ink/80">Adresse e-mail</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="w-full rounded-2xl border border-ink/30 bg-white px-4 py-3 font-medium focus:border-pine focus:outline-none focus:ring-2 focus:ring-pine/30">
                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="mb-1 block text-sm font-semibold text-ink/80">Mot de passe</label>
                <input id="password" type="password" name="password" required
                       class="w-full rounded-2xl border border-ink/30 bg-white px-4 py-3 font-medium focus:border-pine focus:outline-none focus:ring-2 focus:ring-pine/30">
                @error('password')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="remember" class="rounded border-ink/30 text-pine focus:ring-pine">
                Rester connecté
            </label>

            <button type="submit"
                    class="w-full rounded-2xl bg-pine px-4 py-3.5 text-lg font-semibold text-white hover:bg-pine-dark">
                Se connecter
            </button>
        </form>
    </div>

</body>
</html>