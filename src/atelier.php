<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détail d’un atelier | SkillSwap</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
    <!-- TODO : intégrer le composant includes/header.html -->
    <main class="mx-auto min-h-[70vh] max-w-6xl px-4 py-9 sm:px-6 sm:py-12 lg:px-8">
        <div class="mb-5">
            <a href="index.html"
                class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-emerald-700">←
                Retour au catalogue</a>
        </div>
        <div class="grid gap-6 lg:grid-cols-[1.7fr_1fr]">
            <article class="rounded-2xl border border-slate-200 bg-white shadow-sm p-6 sm:p-8">
                <span
                    class="inline-flex rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-800">Bricolage</span>
                <span class="ml-2 text-sm text-slate-500">Débutant</span>
                <h1 class="mt-4 text-3xl font-bold tracking-tight sm:text-4xl">Réparer son vélo</h1>
                <p class="mt-2 text-slate-600">Animé par Samira El Amrani</p>
                <h2 class="mt-8 text-lg font-semibold">À propos de cet atelier</h2>
                <p class="mt-3 leading-relaxed text-slate-700">Apprenez à régler vos freins, vérifier vos pneus et
                    effectuer les réparations de base de votre vélo. L’atelier est ouvert aux débutants.</p>
                <h2 class="mt-8 text-lg font-semibold">Compétences mobilisées</h2>
                <div class="mt-3 flex flex-wrap gap-2">
                    <span
                        class="inline-flex rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-800">Mécanique
                        vélo</span>
                    <span
                        class="inline-flex rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-800">Entretien</span>
                </div>
            </article>
            <aside class="rounded-2xl border border-slate-200 bg-white shadow-sm self-start p-6">
                <h2 class="text-xl font-bold">Informations pratiques</h2>
                <dl class="mt-5 divide-y divide-slate-100">
                    <div class="flex justify-between gap-5 py-3">
                        <dt class="text-slate-600">Date</dt>
                        <dd class="text-right font-semibold">10 janvier 2027</dd>
                    </div>
                    <div class="flex justify-between gap-5 py-3">
                        <dt class="text-slate-600">Heure</dt>
                        <dd class="text-right font-semibold">10:00</dd>
                    </div>
                    <div class="flex justify-between gap-5 py-3">
                        <dt class="text-slate-600">Lieu</dt>
                        <dd class="text-right font-semibold">Maison de quartier</dd>
                    </div>
                    <div class="flex justify-between gap-5 py-3">
                        <dt class="text-slate-600">Capacité</dt>
                        <dd class="text-right font-semibold">8 places</dd>
                    </div>
                    <div class="flex justify-between gap-5 py-3">
                        <dt class="text-slate-600">Prix</dt>
                        <dd class="text-right font-semibold">Gratuit</dd>
                    </div>
                </dl>
            </aside>
        </div>
        <!-- TODO : charger le détail selon l’identifiant et gérer les ateliers introuvables. -->
    </main>
    <!-- TODO : intégrer le composant includes/footer.html -->
</body>

</html>