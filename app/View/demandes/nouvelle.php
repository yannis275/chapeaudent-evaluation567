<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Nouvelle demande — ChapeauDent CP5-7</title>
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
        <h1>Créer une demande fictive</h1>
        <div class="two">
            <form class="panel" action="nouvelle-demande.html" method="get">
                <div class="field"><label for="creneau">Créneau disponible (obligatoire)</label><select id="creneau" name="creneau_id" required>
                        <option value="">Choisir un créneau</option value="s-lyon-01">Démo des Tilleuls · 16/11/2026 · 09 h · Bilan dentaire</option>
                        <option value="s-lyon-02">Démo des Tilleuls · 16/11/2026 · 10 h · Détartrage</option>
                        <option value="s-villeurbanne-01">Démo du Parc · 16/11/2026 · 09 h 30 · Bilan dentaire</option>
                    </select>
                    <p class="help">La version PHP doit proposer les six créneaux disponibles initiaux, pas uniquement ces exemples.</p>
                </div>
                <div class="fields">
                    <div class="field"><label for="prenom">Prénom de test</label><input id="prenom" value="Camille" readonly aria-describedby="fictif"></div>
                    <div class="field"><label for="nom">Nom de test</label><input id="nom" value="Test" readonly></div>
                </div>
                <div class="field"><label for="email">E-mail de test</label><input id="email" type="email" value="camille.test@example.test" readonly></div>
                <p id="fictif" class="help">Identité d’exercice imposée. Aucune saisie personnelle ou médicale réelle.</p>
                <div class="checkbox"><input id="rappels" type="checkbox"><label for="rappels">Préférence de rappel fictive — aucun envoi</label></div>
                <p>Une demande commence en attente de confirmation.</p>
                <div class="actions"><button type="submit">Enregistrer la demande</button><a class="btn secondary" href="demandes.html">Annuler</a></div>
                <p class="demo-only">Maquette sans traitement. Conversion : POST, protection CSRF et validation serveur ; aucune coordonnée dans l’URL. Les attributs readonly ne remplacent pas le contrôle serveur.</p>
            </form>
            <aside class="panel">
                <h2>Avant de poursuivre</h2>
                <p>Dates figées : ne pas comparer le jeu d’exercice à l’horloge actuelle.</p>
                <p>Une opération refusée ne doit modifier ni la demande ni le créneau.</p>
                <p>Le conflit de réservation doit être géré même si deux utilisateurs ont vu le même créneau disponible.</p>
            </aside>
        </div>
    </main>
    <footer>
        <div class="wrap">ChapeauDent · Ressources HTML/CSS à convertir en vues PHP. Accès local d’exercice uniquement ; ce prototype n’est pas un espace patient sécurisé de production.</div>
    </footer>
</body>

</html