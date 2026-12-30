<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>États de référence — ChapeauDent CP5-7</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>
    <a class="skip" href="#contenu">Aller au contenu principal</a>
    <header>
        <div class="wrap top"><a class="brand" href="index.html">ChapeauDent<span class="tag">Atelier de gestion · CP5 / CP6 / CP7</span></a>
            <nav aria-label="Navigation principale"><a href="index.html">Tableau de bord</a><a href="demandes.html">Demandes</a><a href="nouvelle-demande.html">Nouvelle demande</a></nav>
        </div>
    </header>
    <div class="notice">
        <div class="wrap">
            <p>Démonstration locale — données fictives uniquement. Aucun rendez-vous médical, e-mail ou SMS réel.</p>
        </div>
    </div>
    <main id="contenu" class="wrap">
        <h1>États à restituer côté serveur</h1>
        <section class="panel success" role="status">
            <h2>Succès</h2>
            <p>Demande enregistrée en attente. Aucun message réel envoyé.</p>
        </section>
        <section class="panel">
            <h2>Aucun résultat</h2>
            <p>Aucune demande pour ces filtres.</p><a href="demandes.html">Réinitialiser les filtres</a>
        </section>
        <section class="panel error" role="alert">
            <h2>Vérifiez votre formulaire</h2>
            <ul>
                <li><a href="nouvelle-demande.html#creneau">Choisir un créneau valide et disponible.</a></li>
            </ul>
        </section>
        <section class="panel error">
            <h2>Conflit — 409</h2>
            <p>Ce créneau n’est plus disponible. Rechargez les choix.</p>
        </section>
        <section class="panel error">
            <h2>Accès refusé — 403</h2>
            <p>La requête n’a pas pu être vérifiée. Rechargez le formulaire.</p>
        </section>
        <section class="panel">
            <h2>Introuvable — 404</h2>
            <p>Cette demande n’existe pas ou a été purgée.</p>
        </section>
        <section class="panel error">
            <h2>Service indisponible — 503</h2>
            <p>Impossible d’accéder aux données. Réessayez plus tard.</p>
        </section>
        <p class="demo-only">HTTP : 422 pour saisie invalide, 405 pour méthode non autorisée. Ces états sont des références visuelles ; ne pas créer une page publique permettant de déclencher des pannes arbitraires.</p>
    </main>
    <footer>
        <div class="wrap">ChapeauDent · Ressources HTML/CSS à convertir en vues PHP. Accès local d’exercice uniquement ; ce prototype n’est pas un espace patient sécurisé de production.</div>
    </footer>
</body>

</html>