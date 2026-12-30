<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Détail d’une demande — ChapeauDent CP5-7</title>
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
    <main id="contenu" class="wrap"><a href="demandes.html">Retour aux demandes</a>
        <h1>Demande DEMO-1</h1>
        <div class="two">
            <section class="panel">
                <h2>Récapitulatif</h2>
                <dl>
                    <dt>Cabinet</dt>
                    <dd>Cabinet Démo des Tilleuls</dd>
                    <dt>Adresse</dt>
                    <dd>10 voie fictive des Tilleuls, Lyon</dd>
                    <dt>Créneau</dt>
                    <dd>9 novembre 2026 à 09 h 00</dd>
                    <dt>Motif</dt>
                    <dd>Bilan dentaire</dd>
                    <dt>Identité fictive</dt>
                    <dd>Camille Test</dd>
                    <dt>E-mail fictif</dt>
                    <dd>camille.test@example.test</dd>
                    <dt>Statut</dt>
                    <dd><span class="badge wait">En attente</span></dd>
                    <dt>Rappels</dt>
                    <dd>Non</dd>
                </dl>
            </section>
            <aside class="panel">
                <h2>Faire évoluer le statut</h2>
                <p>Seules les transitions autorisées doivent être proposées.</p>
                <form action="demande-detail.html" method="get" class="actions"><button type="submit">Confirmer</button><button type="submit" class="secondary">Annuler la demande</button></form>
                <p class="help">Ici : état « en attente ». La purge n’apparaît que pour une demande déjà annulée.</p>
                <p class="demo-only">Conversion : chaque changement utilise POST et vérifie l’état réel dans la base. Confirmer signifie uniquement changer un statut pédagogique.</p>
            </aside>
        </div>
    </main>
    <footer>
        <div class="wrap">ChapeauDent · Ressources HTML/CSS à convertir en vues PHP. Accès local d’exercice uniquement ; ce prototype n’est pas un espace patient sécurisé de production.</div>
    </footer>
</body>

</html>