<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Demandes — ChapeauDent CP5-7</title>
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
        <h1>Demandes du bac à sable</h1>
        <p>Filtrer les données, puis consulter une demande pour agir.</p>
        <form class="panel filter" action="demandes.html" method="get">
            <div class="field"><label for="statut">Statut</label><select id="statut" name="statut">
                    <option value="">Tous les statuts</option value="en_attente">En attente</option>
                    <option value="confirme">Confirmé</option>
                    <option value="annule">Annulé</option>
                </select></div>
            <div class="field"><label for="cabinet">Cabinet</label><select id="cabinet" name="cabinet">
                    <option value="">Tous les cabinets</option>
                    <option value="c-lyon-01">Démo des Tilleuls</option>
                    <option value="c-villeurbanne-01">Démo du Parc</option>
                    <option value="c-lyon-02">Démo des Berges</option>
                </select></div><button type="submit">Filtrer</button>
        </form>
        <section class="panel">
            <div class="table-wrap">
                <table>
                    <caption>3 demandes — valeurs d’illustration</caption>
                    <thead>
                        <tr>
                            <th scope="col">Référence</th>
                            <th scope="col">Cabinet et créneau</th>
                            <th scope="col">Patient fictif</th>
                            <th scope="col">Statut</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>DEMO-1</td>
                            <td>Démo des Tilleuls<br>09/11/2026 · 09 h 00</td>
                            <td>Camille Test</td>
                            <td><span class="badge wait">En attente</span></td>
                            <td><a href="demande-detail.html">Voir DEMO-1</a></td>
                        </tr>
                        <tr>
                            <td>DEMO-2</td>
                            <td>Démo du Parc<br>10/11/2026 · 11 h 00</td>
                            <td>Camille Test</td>
                            <td><span class="badge ok">Confirmé</span></td>
                            <td><a href="demande-detail.html">Voir DEMO-2</a></td>
                        </tr>
                        <tr>
                            <td>DEMO-3</td>
                            <td>Démo des Berges<br>11/11/2026 · 14 h 00</td>
                            <td>Camille Test</td>
                            <td><span class="badge cancel">Annulé</span></td>
                            <td><a href="suppression.html">Purger DEMO-3</a></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section><a class="btn" href="nouvelle-demande.html">Nouvelle demande fictive</a>
        <p class="demo-only">Maquette : filtres et liens de lignes non dynamiques. En PHP, chaque lien reçoit le véritable identifiant et seuls les boutons autorisés pour le statut sont proposés.</p>
    </main>
    <footer>
        <div class="wrap">ChapeauDent · Ressources HTML/CSS à convertir en vues PHP. Accès local d’exercice uniquement ; ce prototype n’est pas un espace patient sécurisé de production.</div>
    </footer>
</body>

</html>