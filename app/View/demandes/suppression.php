<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Purge d’une demande — ChapeauDent CP5-7</title>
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
    <main id="contenu" class="wrap"><a href="demandes.html">Retour sans supprimer</a>
        <h1>Purger DEMO-3 ?</h1>
        <section class="panel">
            <h2>Suppression définitive d’une donnée fictive</h2>
            <p>Cabinet Démo des Berges · 11 novembre 2026 à 14 h · Statut : <span class="badge cancel">Annulé</span></p>
            <p>Seules les demandes annulées sont supprimables. Le cabinet et le créneau doivent être conservés. Le créneau ne redevient pas disponible.</p>
            <form action="suppression.html" method="get" class="actions"><button type="submit" class="danger">Supprimer définitivement</button><a class="btn secondary" href="demandes.html">Conserver la demande</a></form>
        </section>
        <p class="demo-only">L’ouverture de cette page ne supprime rien. Conversion : POST obligatoire et vérification serveur du statut, de l’identifiant et du jeton CSRF.</p>
    </main>
    <footer>
        <div class="wrap">ChapeauDent · Ressources HTML/CSS à convertir en vues PHP. Accès local d’exercice uniquement ; ce prototype n’est pas un espace patient sécurisé de production.</div>
    </footer>
</body>

</html>