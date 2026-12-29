<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier une compétence | SkillSwap</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
    <!-- TODO : intégrer le composant includes/header-admin.html -->
    <main class="mx-auto min-h-[70vh] max-w-6xl px-4 py-9 sm:px-6 sm:py-12 lg:px-8">
        <div class="mx-auto max-w-lg">
            <div class="mb-7 flex flex-wrap items-end justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl">Modifier une compétence
                    </h1>
                </div>
            </div>
            <section class="rounded-2xl border border-slate-200 bg-white shadow-sm p-6">
                <!-- TODO : Relier au traitement PHP de modification de compétence. -->
                <form action="#" method="post" class="space-y-5">
                    <div>
                        <label for="nom" class="block text-sm font-semibold text-slate-800">Nom de la compétence</label>
                        <input id="nom" name="nom" type="text"
                            class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-base text-slate-900 placeholder:text-slate-400 focus:border-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-100"
                            required value="Mécanique vélo" placeholder="Ex. Photographie">
                    </div>
                    <div>
                        <label for="domaine" class="block text-sm font-semibold text-slate-800">Domaine</label>
                        <input id="domaine" name="domaine" type="text"
                            class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-base text-slate-900 placeholder:text-slate-400 focus:border-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-100"
                            required value="Bricolage" placeholder="Ex. Art">
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <button type="submit"
                            class="inline-flex items-center justify-center rounded-xl bg-emerald-700 px-5 py-3 text-sm font-semibold text-white hover:bg-emerald-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700">Enregistrer</button>
                        <a href="competences.html"
                            class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-emerald-700">Annuler</a>
                    </div>
                </form>
            </section>
        </div>
    </main>
    <!-- TODO : intégrer le composant includes/footer.html -->
</body>

</html>