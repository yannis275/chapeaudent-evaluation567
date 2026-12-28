# Harnais minimal fourni, pas de tests métier corrigés

Créer `bootstrap.php` pour charger vos classes et la configuration TEST uniquement. Vérifier dans ce bootstrap que le nom de base vaut `chapeaudent_test`, et refuser toute autre base pour les tests d’intégration destructifs. Les tests unitaires peuvent ne pas se connecter à la base.

Créer `test_metier.php` et `test_dao.php` (ou noms équivalents). Déclarer les cas avec `test('description', function (): void { ... });`, employer expectSame, expectTrue et expectThrows. Le harnais échoue si aucun test candidat n’est enregistré, si le bootstrap est absent ou si une assertion échoue. Aucun test de démonstration qui passerait sans code n’est livré.

Le service doit être isolable avec une doublure pour les unitaires. Les tests DAO emploient réellement MariaDB et ne sont donc pas des unitaires purs. Nettoyer/réinitialiser entre les cas et ne jamais utiliser une transaction externe masquant le fonctionnement transactionnel du service.

Le code des assertions est fourni et ne compte pas comme un composant écrit par le candidat. Ne pas lui appliquer les exigences de conception métier de la CP7.
