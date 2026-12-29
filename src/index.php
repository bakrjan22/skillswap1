<?php
require_once __DIR__ . '/includes/db.php';

$pdo = getPDO();
echo "succes";

?>


<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catalogue | SkillSwap</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
    <!-- TODO : intégrer le composant includes/header.html -->
    <main class="mx-auto min-h-[70vh] max-w-6xl px-4 py-9 sm:px-6 sm:py-12 lg:px-8">
        <section class="mb-9 rounded-3xl bg-emerald-900 px-6 py-9 text-white sm:px-10 sm:py-12">
            <h1 class="max-w-2xl text-3xl font-bold tracking-tight sm:text-5xl">Apprenez de vos voisins.</h1>
            <p class="mt-4 max-w-xl text-base leading-relaxed text-emerald-100 sm:text-lg">Découvrez les ateliers près
                de chez vous, partagez vos compétences et rencontrez de nouvelles personnes.</p>
        </section>
        <div class="mb-7 flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl">Les ateliers</h1>
                <p class="mt-2 text-slate-600">Trouvez un atelier selon vos centres d’intérêt.</p>
            </div>
        </div>
        <!-- TODO : récupérer les filtres (GET), interroger la base et afficher les résultats. -->
        <form action="index.html" method="get"
            class="rounded-2xl border border-slate-200 bg-white shadow-sm mb-6 grid gap-4 p-5 sm:grid-cols-2 lg:grid-cols-[2fr_1fr_1fr_auto] lg:items-end">
            <div>
                <label for="q" class="block text-sm font-semibold text-slate-800">Rechercher</label>
                <input id="q" name="q" type="text"
                    class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-base text-slate-900 placeholder:text-slate-400 focus:border-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-100"
                    placeholder="Titre de l’atelier">
            </div>
            <div>
                <label for="competence" class="block text-sm font-semibold text-slate-800">Compétence</label>
                <select id="competence" name="competence"
                    class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-base text-slate-900 placeholder:text-slate-400 focus:border-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-100">
                    <option value="" selected>Toutes</option>
                    <option value="1">Mécanique vélo</option>
                    <option value="2">Photographie</option>
                    <option value="3">HTML</option>
                </select>
            </div>
            <div>
                <label for="niveau" class="block text-sm font-semibold text-slate-800">Niveau</label>
                <select id="niveau" name="niveau"
                    class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-base text-slate-900 placeholder:text-slate-400 focus:border-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-100">
                    <option value="" selected>Tous</option>
                    <option value="debutant">Débutant</option>
                    <option value="intermediaire">Intermédiaire</option>
                    <option value="avance">Avancé</option>
                </select>
            </div>
            <button type="submit"
                class="inline-flex items-center justify-center rounded-xl bg-emerald-700 px-5 py-3 text-sm font-semibold text-white hover:bg-emerald-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700">Rechercher</button>
        </form>
        <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
            <p class="text-sm font-medium text-slate-600">6 ateliers</p>
            <a href="index.html"
                class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-emerald-700">Réinitialiser</a>
        </div>
        <!-- Exemples statiques à remplacer par la liste dynamique. -->
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <article class="rounded-2xl border border-slate-200 bg-white shadow-sm flex flex-col p-5">
                <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                    <span
                        class="inline-flex rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-800">Bricolage</span>
                    <span class="text-xs font-medium text-slate-500">Débutant</span>
                </div>
                <h2 class="text-lg font-bold text-slate-900">Réparer son vélo</h2>
                <p class="mt-1 text-sm text-slate-600">Animé par Samira El Amrani</p>
                <dl class="my-4 space-y-1.5 text-sm text-slate-600">
                    <div>
                        <dt class="sr-only">Date</dt>
                        <dd>10 janvier 2027 · 10:00</dd>
                    </div>
                    <div>
                        <dt class="sr-only">Lieu</dt>
                        <dd>Maison de quartier</dd>
                    </div>
                    <div>
                        <dt class="sr-only">Capacité</dt>
                        <dd>8 places</dd>
                    </div>
                </dl>
                <div class="mb-5 flex flex-wrap gap-1.5">
                    <span class="rounded-md border border-slate-200 px-2 py-1 text-xs text-slate-600">Mécanique
                        vélo</span>
                    <span class="rounded-md border border-slate-200 px-2 py-1 text-xs text-slate-600">Entretien</span>
                </div>
                <div class="mt-auto flex items-center justify-between gap-3 border-t border-slate-100 pt-4">
                    <span class="font-bold text-emerald-800">Gratuit</span>
                    <a href="atelier.html"
                        class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-emerald-700">Voir
                        le détail</a>
                </div>
            </article>
            <article class="rounded-2xl border border-slate-200 bg-white shadow-sm flex flex-col p-5">
                <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                    <span
                        class="inline-flex rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-800">Art</span>
                    <span class="text-xs font-medium text-slate-500">Débutant</span>
                </div>
                <h2 class="text-lg font-bold text-slate-900">Initiation à la photographie</h2>
                <p class="mt-1 text-sm text-slate-600">Animé par Youssef Benali</p>
                <dl class="my-4 space-y-1.5 text-sm text-slate-600">
                    <div>
                        <dt class="sr-only">Date</dt>
                        <dd>12 janvier 2027 · 15:00</dd>
                    </div>
                    <div>
                        <dt class="sr-only">Lieu</dt>
                        <dd>Salle polyvalente</dd>
                    </div>
                    <div>
                        <dt class="sr-only">Capacité</dt>
                        <dd>12 places</dd>
                    </div>
                </dl>
                <div class="mb-5 flex flex-wrap gap-1.5">
                    <span
                        class="rounded-md border border-slate-200 px-2 py-1 text-xs text-slate-600">Photographie</span>
                    <span class="rounded-md border border-slate-200 px-2 py-1 text-xs text-slate-600">Composition</span>
                </div>
                <div class="mt-auto flex items-center justify-between gap-3 border-t border-slate-100 pt-4">
                    <span class="font-bold text-emerald-800">40 DH</span>
                    <a href="atelier.html"
                        class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-emerald-700">Voir
                        le détail</a>
                </div>
            </article>
            <article class="rounded-2xl border border-slate-200 bg-white shadow-sm flex flex-col p-5">
                <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                    <span
                        class="inline-flex rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-800">Cuisine</span>
                    <span class="text-xs font-medium text-slate-500">Intermédiaire</span>
                </div>
                <h2 class="text-lg font-bold text-slate-900">Cuisine : pains maison</h2>
                <p class="mt-1 text-sm text-slate-600">Animé par Nadia Idrissi</p>
                <dl class="my-4 space-y-1.5 text-sm text-slate-600">
                    <div>
                        <dt class="sr-only">Date</dt>
                        <dd>14 janvier 2027 · 14:30</dd>
                    </div>
                    <div>
                        <dt class="sr-only">Lieu</dt>
                        <dd>Cuisine associative</dd>
                    </div>
                    <div>
                        <dt class="sr-only">Capacité</dt>
                        <dd>10 places</dd>
                    </div>
                </dl>
                <div class="mb-5 flex flex-wrap gap-1.5">
                    <span class="rounded-md border border-slate-200 px-2 py-1 text-xs text-slate-600">Boulangerie</span>
                    <span class="rounded-md border border-slate-200 px-2 py-1 text-xs text-slate-600">Cuisine</span>
                </div>
                <div class="mt-auto flex items-center justify-between gap-3 border-t border-slate-100 pt-4">
                    <span class="font-bold text-emerald-800">25 DH</span>
                    <a href="atelier.html"
                        class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-emerald-700">Voir
                        le détail</a>
                </div>
            </article>
            <article class="rounded-2xl border border-slate-200 bg-white shadow-sm flex flex-col p-5">
                <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                    <span
                        class="inline-flex rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-800">Numérique</span>
                    <span class="text-xs font-medium text-slate-500">Débutant</span>
                </div>
                <h2 class="text-lg font-bold text-slate-900">Créer son premier site web</h2>
                <p class="mt-1 text-sm text-slate-600">Animé par Omar Fassi</p>
                <dl class="my-4 space-y-1.5 text-sm text-slate-600">
                    <div>
                        <dt class="sr-only">Date</dt>
                        <dd>16 janvier 2027 · 09:30</dd>
                    </div>
                    <div>
                        <dt class="sr-only">Lieu</dt>
                        <dd>Espace numérique</dd>
                    </div>
                    <div>
                        <dt class="sr-only">Capacité</dt>
                        <dd>15 places</dd>
                    </div>
                </dl>
                <div class="mb-5 flex flex-wrap gap-1.5">
                    <span class="rounded-md border border-slate-200 px-2 py-1 text-xs text-slate-600">HTML</span>
                    <span class="rounded-md border border-slate-200 px-2 py-1 text-xs text-slate-600">CSS</span>
                </div>
                <div class="mt-auto flex items-center justify-between gap-3 border-t border-slate-100 pt-4">
                    <span class="font-bold text-emerald-800">Gratuit</span>
                    <a href="atelier.html"
                        class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-emerald-700">Voir
                        le détail</a>
                </div>
            </article>
            <article class="rounded-2xl border border-slate-200 bg-white shadow-sm flex flex-col p-5">
                <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                    <span
                        class="inline-flex rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-800">Jardinage</span>
                    <span class="text-xs font-medium text-slate-500">Débutant</span>
                </div>
                <h2 class="text-lg font-bold text-slate-900">Jardinage en ville</h2>
                <p class="mt-1 text-sm text-slate-600">Animé par Samira El Amrani</p>
                <dl class="my-4 space-y-1.5 text-sm text-slate-600">
                    <div>
                        <dt class="sr-only">Date</dt>
                        <dd>18 janvier 2027 · 11:00</dd>
                    </div>
                    <div>
                        <dt class="sr-only">Lieu</dt>
                        <dd>Jardin partagé</dd>
                    </div>
                    <div>
                        <dt class="sr-only">Capacité</dt>
                        <dd>8 places</dd>
                    </div>
                </dl>
                <div class="mb-5 flex flex-wrap gap-1.5">
                    <span class="rounded-md border border-slate-200 px-2 py-1 text-xs text-slate-600">Potager</span>
                    <span class="rounded-md border border-slate-200 px-2 py-1 text-xs text-slate-600">Compostage</span>
                </div>
                <div class="mt-auto flex items-center justify-between gap-3 border-t border-slate-100 pt-4">
                    <span class="font-bold text-emerald-800">15 DH</span>
                    <a href="atelier.html"
                        class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-emerald-700">Voir
                        le détail</a>
                </div>
            </article>
            <article class="rounded-2xl border border-slate-200 bg-white shadow-sm flex flex-col p-5">
                <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                    <span
                        class="inline-flex rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-800">Langues</span>
                    <span class="text-xs font-medium text-slate-500">Intermédiaire</span>
                </div>
                <h2 class="text-lg font-bold text-slate-900">Conversation en anglais</h2>
                <p class="mt-1 text-sm text-slate-600">Animé par Sara Mansouri</p>
                <dl class="my-4 space-y-1.5 text-sm text-slate-600">
                    <div>
                        <dt class="sr-only">Date</dt>
                        <dd>20 janvier 2027 · 16:00</dd>
                    </div>
                    <div>
                        <dt class="sr-only">Lieu</dt>
                        <dd>Bibliothèque</dd>
                    </div>
                    <div>
                        <dt class="sr-only">Capacité</dt>
                        <dd>10 places</dd>
                    </div>
                </dl>
                <div class="mb-5 flex flex-wrap gap-1.5">
                    <span class="rounded-md border border-slate-200 px-2 py-1 text-xs text-slate-600">Anglais</span>
                    <span class="rounded-md border border-slate-200 px-2 py-1 text-xs text-slate-600">Expression
                        orale</span>
                </div>
                <div class="mt-auto flex items-center justify-between gap-3 border-t border-slate-100 pt-4">
                    <span class="font-bold text-emerald-800">Gratuit</span>
                    <a href="atelier.html"
                        class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-emerald-700">Voir
                        le détail</a>
                </div>
            </article>
        </div>
    </main>
    <!-- TODO : intégrer le composant includes/footer.html -->
</body>

</html>