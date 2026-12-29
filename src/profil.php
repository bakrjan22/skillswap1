<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon profil | SkillSwap</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
    <!-- TODO : intégrer le composant includes/header-member.html -->
    <main class="mx-auto min-h-[70vh] max-w-6xl px-4 py-9 sm:px-6 sm:py-12 lg:px-8">
        <div class="mx-auto max-w-3xl">
            <div class="mb-7 flex flex-wrap items-end justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl">Mon profil</h1>
                    <p class="mt-2 text-slate-600">Consultez ou modifiez vos informations personnelles.</p>
                </div>
            </div>
            <section class="rounded-2xl border border-slate-200 bg-white shadow-sm p-6 sm:p-8">
                <div class="mb-6 flex items-center gap-4">
                    <span
                        class="grid h-14 w-14 place-items-center rounded-full bg-emerald-100 text-xl font-bold text-emerald-800">SA</span>
                    <div>
                        <p class="font-bold">Samira El Amrani</p>
                        <p class="text-sm text-slate-600">Membre depuis le 28/12/2026</p>
                    </div>
                </div>
                <!-- TODO : Relier au traitement PHP de modification du profil. -->
                <form action="#" method="post" class="space-y-5">
                    <div>
                        <label for="nom" class="block text-sm font-semibold text-slate-800">Nom affiché</label>
                        <input id="nom" name="nom" type="text"
                            class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-base text-slate-900 placeholder:text-slate-400 focus:border-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-100"
                            required value="Samira El Amrani">
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-semibold text-slate-800">Adresse e-mail</label>
                        <input id="email" name="email" type="email"
                            class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-base text-slate-900 placeholder:text-slate-400 focus:border-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-100"
                            required value="samira@example.test">
                    </div>
                    <button type="submit"
                        class="inline-flex items-center justify-center rounded-xl bg-emerald-700 px-5 py-3 text-sm font-semibold text-white hover:bg-emerald-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700">Enregistrer
                        les modifications</button>
                </form>
            </section>
            <!-- Si la suppression du compte est retenue : gérer au préalable les ateliers associés. -->
            <section class="mt-6 rounded-2xl border border-rose-200 bg-white p-6">
                <h2 class="font-bold text-rose-800">Supprimer le compte</h2>
                <p class="my-3 text-sm text-slate-600">La suppression du compte est définitive.</p>
                <form action="#" method="post">
                    <!-- TODO : traitement et confirmation de suppression -->
                    <button type="submit"
                        class="inline-flex items-center justify-center rounded-xl border border-rose-200 bg-white px-3.5 py-2 text-sm font-semibold text-rose-700 hover:bg-rose-50">Supprimer
                        mon compte</button>
                </form>
            </section>
        </div>
    </main>
    <!-- TODO : intégrer le composant includes/footer.html -->
</body>

</html>