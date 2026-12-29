<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Compétences | SkillSwap</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
    <!-- TODO : intégrer le composant includes/header-admin.html -->
    <main class="mx-auto min-h-[70vh] max-w-6xl px-4 py-9 sm:px-6 sm:py-12 lg:px-8">
        <div class="mb-7 flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl">Gestion des compétences</h1>
                <p class="mt-2 text-slate-600">Ajoutez, modifiez ou supprimez les compétences du catalogue.</p>
            </div>
        </div>
        <!-- TODO : réserver cet espace au rôle administrateur. -->
        <div class="grid gap-6 lg:grid-cols-[1fr_2fr]">
            <section class="rounded-2xl border border-slate-200 bg-white shadow-sm self-start p-6">
                <h2 class="mb-5 text-xl font-bold">Nouvelle compétence</h2>
                <!-- TODO : Relier au traitement PHP d’ajout de compétence. -->
                <form action="#" method="post" class="space-y-5">
                    <div>
                        <label for="nom" class="block text-sm font-semibold text-slate-800">Nom de la compétence</label>
                        <input id="nom" name="nom" type="text"
                            class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-base text-slate-900 placeholder:text-slate-400 focus:border-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-100"
                            required placeholder="Ex. Photographie">
                    </div>
                    <div>
                        <label for="domaine" class="block text-sm font-semibold text-slate-800">Domaine</label>
                        <input id="domaine" name="domaine" type="text"
                            class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-base text-slate-900 placeholder:text-slate-400 focus:border-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-100"
                            required placeholder="Ex. Art">
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <button type="submit"
                            class="inline-flex items-center justify-center rounded-xl bg-emerald-700 px-5 py-3 text-sm font-semibold text-white hover:bg-emerald-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700">Ajouter
                            la compétence</button>
                    </div>
                </form>
            </section>
            <section class="min-w-0">
                <h2 class="mb-4 text-xl font-bold">Liste des compétences</h2>
                <div class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-x-auto">
                    <table class="w-full min-w-[440px] text-left text-sm">
                        <thead class="bg-slate-50 text-slate-600">
                            <tr>
                                <th scope="col" class="px-5 py-3.5 font-semibold">Nom</th>
                                <th scope="col" class="px-5 py-3.5 font-semibold">Domaine</th>
                                <th scope="col" class="px-5 py-3.5 font-semibold">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-4 align-middle">
                                    <span class="font-semibold">Mécanique vélo</span>
                                </td>
                                <td class="px-5 py-4 align-middle">Bricolage</td>
                                <td class="px-5 py-4 align-middle">
                                    <div class="flex flex-wrap gap-2">
                                        <a href="competence-edit.html"
                                            class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-emerald-700">Modifier</a>
                                        <form action="#" method="post">
                                            <!-- TODO : identifiant et jeton CSRF -->
                                            <button type="submit"
                                                class="inline-flex items-center justify-center rounded-xl border border-rose-200 bg-white px-3.5 py-2 text-sm font-semibold text-rose-700 hover:bg-rose-50">Supprimer</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-4 align-middle">
                                    <span class="font-semibold">Entretien</span>
                                </td>
                                <td class="px-5 py-4 align-middle">Bricolage</td>
                                <td class="px-5 py-4 align-middle">
                                    <div class="flex flex-wrap gap-2">
                                        <a href="competence-edit.html"
                                            class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-emerald-700">Modifier</a>
                                        <form action="#" method="post">
                                            <!-- TODO : identifiant et jeton CSRF -->
                                            <button type="submit"
                                                class="inline-flex items-center justify-center rounded-xl border border-rose-200 bg-white px-3.5 py-2 text-sm font-semibold text-rose-700 hover:bg-rose-50">Supprimer</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-4 align-middle">
                                    <span class="font-semibold">Photographie</span>
                                </td>
                                <td class="px-5 py-4 align-middle">Art</td>
                                <td class="px-5 py-4 align-middle">
                                    <div class="flex flex-wrap gap-2">
                                        <a href="competence-edit.html"
                                            class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-emerald-700">Modifier</a>
                                        <form action="#" method="post">
                                            <!-- TODO : identifiant et jeton CSRF -->
                                            <button type="submit"
                                                class="inline-flex items-center justify-center rounded-xl border border-rose-200 bg-white px-3.5 py-2 text-sm font-semibold text-rose-700 hover:bg-rose-50">Supprimer</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-4 align-middle">
                                    <span class="font-semibold">HTML</span>
                                </td>
                                <td class="px-5 py-4 align-middle">Numérique</td>
                                <td class="px-5 py-4 align-middle">
                                    <div class="flex flex-wrap gap-2">
                                        <a href="competence-edit.html"
                                            class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-emerald-700">Modifier</a>
                                        <form action="#" method="post">
                                            <!-- TODO : identifiant et jeton CSRF -->
                                            <button type="submit"
                                                class="inline-flex items-center justify-center rounded-xl border border-rose-200 bg-white px-3.5 py-2 text-sm font-semibold text-rose-700 hover:bg-rose-50">Supprimer</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-4 align-middle">
                                    <span class="font-semibold">Cuisine</span>
                                </td>
                                <td class="px-5 py-4 align-middle">Cuisine</td>
                                <td class="px-5 py-4 align-middle">
                                    <div class="flex flex-wrap gap-2">
                                        <a href="competence-edit.html"
                                            class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-emerald-700">Modifier</a>
                                        <form action="#" method="post">
                                            <!-- TODO : identifiant et jeton CSRF -->
                                            <button type="submit"
                                                class="inline-flex items-center justify-center rounded-xl border border-rose-200 bg-white px-3.5 py-2 text-sm font-semibold text-rose-700 hover:bg-rose-50">Supprimer</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-4 align-middle">
                                    <span class="font-semibold">Anglais</span>
                                </td>
                                <td class="px-5 py-4 align-middle">Langues</td>
                                <td class="px-5 py-4 align-middle">
                                    <div class="flex flex-wrap gap-2">
                                        <a href="competence-edit.html"
                                            class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-emerald-700">Modifier</a>
                                        <form action="#" method="post">
                                            <!-- TODO : identifiant et jeton CSRF -->
                                            <button type="submit"
                                                class="inline-flex items-center justify-center rounded-xl border border-rose-200 bg-white px-3.5 py-2 text-sm font-semibold text-rose-700 hover:bg-rose-50">Supprimer</button>
                                        </form>
                                    </div>
                                </td>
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