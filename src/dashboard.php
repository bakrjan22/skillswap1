<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes ateliers | SkillSwap</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
    <!-- TODO : intégrer le composant includes/header-member.html -->
    <main class="mx-auto min-h-[70vh] max-w-6xl px-4 py-9 sm:px-6 sm:py-12 lg:px-8">
        <div class="mb-7 flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl">Mes ateliers</h1>
                <p class="mt-2 text-slate-600">Gérez les ateliers que vous animez.</p>
            </div>
            <a href="ateliers/create.html"
                class="inline-flex items-center justify-center rounded-xl bg-emerald-700 px-5 py-3 text-sm font-semibold text-white hover:bg-emerald-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700">+
                Créer un atelier</a>
        </div>
        <!-- TODO : protéger cette page et afficher uniquement les ateliers du membre connecté. -->
        <!-- Prévoir ici les messages de confirmation ou d’erreur. -->
        <div class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-x-auto">
            <table class="w-full min-w-[600px] text-left text-sm">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th scope="col" class="px-5 py-3.5 font-semibold">Atelier</th>
                        <th scope="col" class="px-5 py-3.5 font-semibold">Date</th>
                        <th scope="col" class="px-5 py-3.5 font-semibold">Capacité</th>
                        <th scope="col" class="px-5 py-3.5 font-semibold">Prix</th>
                        <th scope="col" class="px-5 py-3.5 font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-4 align-middle">
                            <span class="font-semibold">Réparer son vélo</span>
                        </td>
                        <td class="px-5 py-4 align-middle">10 janvier 2027 · 10:00</td>
                        <td class="px-5 py-4 align-middle">8 places</td>
                        <td class="px-5 py-4 align-middle">Gratuit</td>
                        <td class="px-5 py-4 align-middle">
                            <div class="flex flex-wrap gap-2">
                                <a href="ateliers/edit.html"
                                    class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-emerald-700">Modifier</a>
                                <form action="#" method="post">
                                    <!-- TODO : identifiant de l’atelier et jeton CSRF -->
                                    <button type="submit"
                                        class="inline-flex items-center justify-center rounded-xl border border-rose-200 bg-white px-3.5 py-2 text-sm font-semibold text-rose-700 hover:bg-rose-50">Supprimer</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-4 align-middle">
                            <span class="font-semibold">Jardinage en ville</span>
                        </td>
                        <td class="px-5 py-4 align-middle">18 janvier 2027 · 11:00</td>
                        <td class="px-5 py-4 align-middle">8 places</td>
                        <td class="px-5 py-4 align-middle">15 DH</td>
                        <td class="px-5 py-4 align-middle">
                            <div class="flex flex-wrap gap-2">
                                <a href="ateliers/edit.html"
                                    class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-emerald-700">Modifier</a>
                                <form action="#" method="post">
                                    <!-- TODO : identifiant de l’atelier et jeton CSRF -->
                                    <button type="submit"
                                        class="inline-flex items-center justify-center rounded-xl border border-rose-200 bg-white px-3.5 py-2 text-sm font-semibold text-rose-700 hover:bg-rose-50">Supprimer</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </main>
    <!-- TODO : intégrer le composant includes/footer.html -->
</body>

</html>