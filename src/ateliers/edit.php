<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un atelier | SkillSwap</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
    <!-- TODO : intégrer le composant includes/header-member.html -->
    <main class="mx-auto min-h-[70vh] max-w-6xl px-4 py-9 sm:px-6 sm:py-12 lg:px-8">
        <div class="mx-auto max-w-3xl">
            <a href="../dashboard.html"
                class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-emerald-700">←
                Mes ateliers</a>
            <div class="mt-6">
                <div class="mb-7 flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <h1 class="text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl">Modifier un atelier
                        </h1>
                        <p class="mt-2 text-slate-600">Renseignez les informations de votre atelier.</p>
                    </div>
                </div>
            </div>
            <section class="rounded-2xl border border-slate-200 bg-white shadow-sm p-6 sm:p-8">
                <!-- TODO : Relier au traitement PHP de modification. -->
                <form action="#" method="post" class="space-y-5">
                    <!-- TODO : récupérer l’identifiant de l’atelier en cours et vérifier le propriétaire. -->
                    <div>
                        <label for="titre" class="block text-sm font-semibold text-slate-800">Titre</label>
                        <input id="titre" name="titre" type="text"
                            class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-base text-slate-900 placeholder:text-slate-400 focus:border-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-100"
                            required value="Réparer son vélo" placeholder="Ex. Initiation à la photographie">
                    </div>
                    <div>
                        <label for="description" class="block text-sm font-semibold text-slate-800">Description</label>
                        <textarea id="description" name="description" rows="5" required
                            class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-base text-slate-900 placeholder:text-slate-400 focus:border-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-100"
                            placeholder="Décrivez votre atelier">Apprenez à effectuer les réparations de base de votre vélo.</textarea>
                    </div>
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="date_atelier" class="block text-sm font-semibold text-slate-800">Date et
                                heure</label>
                            <input id="date_atelier" name="date_atelier" type="datetime-local"
                                class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-base text-slate-900 placeholder:text-slate-400 focus:border-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-100"
                                required value="2027-01-10T10:00">
                        </div>
                        <div>
                            <label for="lieu" class="block text-sm font-semibold text-slate-800">Lieu</label>
                            <input id="lieu" name="lieu" type="text"
                                class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-base text-slate-900 placeholder:text-slate-400 focus:border-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-100"
                                required value="Maison de quartier" placeholder="Ex. Salle polyvalente">
                        </div>
                    </div>
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="places" class="block text-sm font-semibold text-slate-800">Nombre de
                                places</label>
                            <input id="places" name="places" type="number"
                                class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-base text-slate-900 placeholder:text-slate-400 focus:border-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-100"
                                required value="8" min="1" step="1">
                        </div>
                        <div>
                            <label for="prix" class="block text-sm font-semibold text-slate-800">Prix (DH)</label>
                            <input id="prix" name="prix" type="number"
                                class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-base text-slate-900 placeholder:text-slate-400 focus:border-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-100"
                                required value="0" min="0" step="0.01">
                        </div>
                    </div>
                    <div>
                        <label for="niveau" class="block text-sm font-semibold text-slate-800">Niveau</label>
                        <select id="niveau" name="niveau"
                            class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-base text-slate-900 placeholder:text-slate-400 focus:border-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-100"
                            required>
                            <option value="">Choisir un niveau</option>
                            <option value="debutant" selected>Débutant</option>
                            <option value="intermediaire">Intermédiaire</option>
                            <option value="avance">Avancé</option>
                        </select>
                    </div>
                    <fieldset>
                        <legend class="text-sm font-semibold text-slate-800">Compétences</legend>
                        <p class="mt-1 text-xs text-slate-500">Sélectionnez au moins une compétence.</p>
                        <div class="mt-3 grid gap-2.5 sm:grid-cols-2">
                            <label
                                class="flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 px-3 py-3 text-sm hover:border-emerald-500">
                                <input type="checkbox" name="competences[]" value="1" class="h-4 w-4 accent-emerald-700"
                                    checked>Mécanique vélo</label>
                            <label
                                class="flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 px-3 py-3 text-sm hover:border-emerald-500">
                                <input type="checkbox" name="competences[]" value="2" class="h-4 w-4 accent-emerald-700"
                                    checked>Entretien</label>
                            <label
                                class="flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 px-3 py-3 text-sm hover:border-emerald-500">
                                <input type="checkbox" name="competences[]" value="3"
                                    class="h-4 w-4 accent-emerald-700">Photographie</label>
                            <label
                                class="flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 px-3 py-3 text-sm hover:border-emerald-500">
                                <input type="checkbox" name="competences[]" value="4"
                                    class="h-4 w-4 accent-emerald-700">HTML</label>
                            <label
                                class="flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 px-3 py-3 text-sm hover:border-emerald-500">
                                <input type="checkbox" name="competences[]" value="5"
                                    class="h-4 w-4 accent-emerald-700">Cuisine</label>
                            <label
                                class="flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 px-3 py-3 text-sm hover:border-emerald-500">
                                <input type="checkbox" name="competences[]" value="6"
                                    class="h-4 w-4 accent-emerald-700">Anglais</label>
                        </div>
                    </fieldset>
                    <div class="flex flex-wrap items-center justify-end gap-3 border-t border-slate-100 pt-5">
                        <a href="../dashboard.html"
                            class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-emerald-700">Annuler</a>
                        <button type="submit"
                            class="inline-flex items-center justify-center rounded-xl bg-emerald-700 px-5 py-3 text-sm font-semibold text-white hover:bg-emerald-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700">Enregistrer
                            les modifications</button>
                    </div>
                </form>
            </section>
        </div>
    </main>
    <!-- TODO : intégrer le composant includes/footer.html -->
</body>

</html>