
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>JDJ DIVO 2027 | Bienvenue</title>

    <meta name="description" content="Bienvenue sur la plateforme officielle de la Journée Diocésaine des Jeunes, DIVO 2027.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gradient-to-br from-cream via-white to-sand font-sans text-ink">

    <main class="relative flex min-h-screen items-center justify-center overflow-hidden px-5 py-12">

        <!-- Décoration d'arrière-plan -->
        <div class="pointer-events-none absolute -left-32 -top-32 h-80 w-80 rounded-full bg-gold/20 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-32 -right-32 h-96 w-96 rounded-full bg-pine/10 blur-3xl"></div>

        <div class="relative z-10 mx-auto w-full max-w-3xl text-center">

            <!-- Identité de l'événement -->
            <div class="mb-8 inline-flex items-center gap-2 rounded-full border border-gold/50 bg-white/80 px-5 py-2 shadow-sm">
                <span class="h-2 w-2 rounded-full bg-pine"></span>
                <span class="text-xs font-bold uppercase tracking-[0.18em] text-pine">
                    Archidiocèse de Gagnoa
                </span>
            </div>

            <!-- Logo officiel -->
            <div class="mx-auto mb-8 w-full max-w-[280px] rounded-3xl bg-white p-3 shadow-xl shadow-pine/10 sm:max-w-[340px]">
                <img
                    src="{{ asset('images/logo-jdj-2027.jpeg') }}"
                    alt="Logo officiel de la Journée Diocésaine des Jeunes DIVO 2027"
                    class="h-auto w-full rounded-2xl object-contain"
                >
            </div>

            <!-- Présentation -->
            <p class="mb-3 text-sm font-bold uppercase tracking-[0.25em] text-pine">
                Bienvenue sur la plateforme officielle
            </p>

            <h1 class="font-display text-4xl font-bold leading-tight text-pine sm:text-5xl md:text-6xl">
                JDJ DIVO <span class="text-amber-500">2027</span>
            </h1>

            <p class="mx-auto mt-5 max-w-xl text-base leading-8 text-ink/70 sm:text-lg">
                Ensemble, disciples-missionnaires !
                <br>
                Préparons-nous à vivre un moment exceptionnel de foi,
                de fraternité et de communion.
            </p>

            <!-- Bouton d'inscription -->
            <div class="mt-10">
                <a
                    href="{{ route('registration.create') }}"
                    class="inline-flex w-full max-w-xs items-center justify-center gap-3 rounded-2xl bg-pine px-8 py-5 text-base font-bold text-white shadow-lg shadow-pine/25 transition duration-300 hover:-translate-y-1 hover:bg-pine-dark hover:shadow-xl focus:outline-none focus:ring-4 focus:ring-pine/20"
                >
                    Je m'inscris
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-5 w-5"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="2">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </a>
            </div>

            <!-- Connexion administrateur -->
            <div class="mt-8">
                <a
                    href="{{ route('admin.login') }}"
                    class="text-sm font-medium text-pine/70 underline-offset-4 transition hover:text-pine hover:underline"
                >
                    Accès administrateur
                </a>
            </div>

            <!-- Pied de page -->
            <footer class="mt-16 border-t border-pine/10 pt-6">
                <p class="text-xs font-medium text-ink/50">
                    © {{ date('Y') }} · JDJ DIVO 2027
                </p>
                <p class="mt-1 text-xs text-ink/40">
                    Archidiocèse de Gagnoa
                </p>
            </footer>

        </div>
    </main>

</body>
</html>
