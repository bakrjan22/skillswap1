<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription | SkillSwap</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
    <!-- TODO : intégrer le composant includes/header.html -->
    <main class="mx-auto min-h-[70vh] max-w-6xl px-4 py-9 sm:px-6 sm:py-12 lg:px-8">
        <div class="mx-auto max-w-md">
            <div class="mb-7 text-center">
                <h1 class="text-3xl font-bold tracking-tight">Créer un compte</h1>
                <p class="mt-2 text-slate-600">Partagez vos savoir-faire avec le quartier.</p>
            </div>
            <section class="rounded-2xl border border-slate-200 bg-white shadow-sm p-6 sm:p-8">
                <!-- Prévoir ici les messages de validation et d’erreur du serveur. -->
                <!-- TODO : Relier le formulaire au traitement PHP d’inscription. Le rôle ne doit pas être choisi par le visiteur. -->
                <form action="#" method="post" class="space-y-5">
                    <div>
                        <label for="nom" class="block text-sm font-semibold text-slate-800">Nom affiché</label>
                        <input id="nom" name="nom" type="text"
                            class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-base text-slate-900 placeholder:text-slate-400 focus:border-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-100"
                            required placeholder="Votre nom" autocomplete="name">
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-semibold text-slate-800">Adresse e-mail</label>
                        <input id="email" name="email" type="email"
                            class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-base text-slate-900 placeholder:text-slate-400 focus:border-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-100"
                            required placeholder="exemple@email.com" autocomplete="email">
                    </div>
                    <div>
                        <label for="password" class="block text-sm font-semibold text-slate-800">Mot de passe</label>
                        <input id="password" name="password" type="password"
                            class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-base text-slate-900 placeholder:text-slate-400 focus:border-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-100"
                            required minlength="8" autocomplete="new-password">
                    </div>
                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold text-slate-800">Confirmer
                            le mot de passe</label>
                        <input id="password_confirmation" name="password_confirmation" type="password"
                            class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-base text-slate-900 placeholder:text-slate-400 focus:border-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-100"
                            required minlength="8" autocomplete="new-password">
                    </div>
                    <div class="pt-1">
                        <button type="submit"
                            class="inline-flex items-center justify-center rounded-xl bg-emerald-700 px-5 py-3 text-sm font-semibold text-white hover:bg-emerald-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700 w-full">S’inscrire</button>
                    </div>
                </form>
                <p class="mt-6 text-center text-sm text-slate-600">Déjà membre ? <a href="login.html"
                        class="font-semibold text-emerald-800 underline">Se connecter</a>
                </p>
            </section>
        </div>
    </main>
    <!-- TODO : intégrer le composant includes/footer.html -->
</body>

</html>