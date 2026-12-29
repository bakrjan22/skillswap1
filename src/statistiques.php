<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistiques | SkillSwap</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
    <!-- TODO : intégrer le composant includes/header.html -->
    <main class="mx-auto min-h-[70vh] max-w-6xl px-4 py-9 sm:px-6 sm:py-12 lg:px-8">
        <div class="mb-7 flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl">Statistiques</h1>
                <p class="mt-2 text-slate-600">Découvrez les compétences et les ateliers proposés par la communauté.</p>
            </div>
        </div>
        <!-- TODO : remplacer toutes les valeurs d’exemple par les résultats des requêtes 4, 5 et 6. -->
        <div class="grid gap-6 lg:grid-cols-2">
            <section class="min-w-0">
                <h2 class="mb-4 text-xl font-bold">Ateliers par compétence</h2>
                <div class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-x-auto">
                    <table class="w-full min-w-[390px] text-left text-sm">
                        <thead class="bg-slate-50 text-slate-600">
                            <tr>
                                <th scope="col" class="px-5 py-3.5 font-semibold">Compétence</th>
                                <th scope="col" class="px-5 py-3.5 font-semibold">Domaine</th>
                                <th scope="col" class="px-5 py-3.5 font-semibold">Nombre d’ateliers</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-4 align-middle">Mécanique vélo</td>
                                <td class="px-5 py-4 align-middle">Bricolage</td>
                                <td class="px-5 py-4 align-middle">4</td>
                            </tr>
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-4 align-middle">Photographie</td>
                                <td class="px-5 py-4 align-middle">Art</td>
                                <td class="px-5 py-4 align-middle">3</td>
                            </tr>
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-4 align-middle">Anglais</td>
                                <td class="px-5 py-4 align-middle">Langues</td>
                                <td class="px-5 py-4 align-middle">2</td>
                            </tr>
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-4 align-middle">Potager</td>
                                <td class="px-5 py-4 align-middle">Jardinage</td>
                                <td class="px-5 py-4 align-middle">0</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
            <section class="min-w-0">
                <h2 class="mb-4 text-xl font-bold">Ateliers et prix moyen par domaine</h2>
                <div class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-x-auto">
                    <table class="w-full min-w-[390px] text-left text-sm">
                        <thead class="bg-slate-50 text-slate-600">
                            <tr>
                                <th scope="col" class="px-5 py-3.5 font-semibold">Domaine</th>
                                <th scope="col" class="px-5 py-3.5 font-semibold">Nombre d’ateliers</th>
                                <th scope="col" class="px-5 py-3.5 font-semibold">Prix moyen</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-4 align-middle">Bricolage</td>
                                <td class="px-5 py-4 align-middle">5</td>
                                <td class="px-5 py-4 align-middle">20,00 DH</td>
                            </tr>
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-4 align-middle">Art</td>
                                <td class="px-5 py-4 align-middle">3</td>
                                <td class="px-5 py-4 align-middle">40,00 DH</td>
                            </tr>
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-4 align-middle">Langues</td>
                                <td class="px-5 py-4 align-middle">2</td>
                                <td class="px-5 py-4 align-middle">0,00 DH</td>
                            </tr>
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-4 align-middle">Jardinage</td>
                                <td class="px-5 py-4 align-middle">1</td>
                                <td class="px-5 py-4 align-middle">15,00 DH</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
            <section class="min-w-0 lg:col-span-2">
                <h2 class="mb-4 text-xl font-bold">Compétences associées à au moins 3 ateliers</h2>
                <div class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-x-auto">
                    <table class="w-full min-w-[390px] text-left text-sm">
                        <thead class="bg-slate-50 text-slate-600">
                            <tr>
                                <th scope="col" class="px-5 py-3.5 font-semibold">Compétence</th>
                                <th scope="col" class="px-5 py-3.5 font-semibold">Nombre d’ateliers</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-4 align-middle">Mécanique vélo</td>
                                <td class="px-5 py-4 align-middle">4</td>
                            </tr>
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-4 align-middle">Photographie</td>
                                <td class="px-5 py-4 align-middle">3</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </main>
    <!-- TODO : intégrer le composant includes/footer.html -->
</body>

</html>