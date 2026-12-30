# ChapeauDent PHP — README candidat

Remplacer les champs ci-dessous ; ce n’est pas un rapport déjà exécuté.

## Environnement et lancement

- Versions réellement utilisées : PHP 8.5.10 ; Composer 2.10.3 ; MariaDB 13.0.2.
- Commandes d’installation, d’import et de lancement : …
- Emplacement des variables et compte applicatif : variables de connexion dans '.env' (non versionné) ; compte applicatif MariaDB 'chapeaudent_app'
- Jeu local et adresse de consultation : base locale 'chapeaudent_eval', hébergée sur le serveur MariaDB Docker existant ;  (à définir) 

## Modèle

- Lien MPD : docs/mpd.png
- Nommage, clés, contraintes, index : 3 tables ('cabinet', 'creneau', 'demande'), avec clés primaires, clés étrangères, contraintes NOT NULL, CHECK et UNIQUE, ainsi que des index pour les recherches 
- Identité fictive, dates figées et historique matérialisé : données de démonstration avec l'identité fictive Camille Test, des dates fixes en novembre 2026 et des créneaux historiques matérialisés
- Scripts SQL dans leur ordre d’exécution : 'database/01_schema.sql', puis 'database/02_jeu_essai.sql', puis 'database/03_droits.sql'
- Sauvegarde/restauration et preuve : export SQL de 'chapeaudent_eval', restauration dans 'chapeaudent_restore', vérification des trois tables, des 16 enregistrements et des contraintes

## Architecture

- Flux requête → contrôleur → service → DAO → base → vue : "DemandeService" appelle les DAO pour réserver un créneau et créer une demande. Le parcours complet depuis une requête web jusqu'à une vue n'est pas encore implémenté
- Rôle et responsabilités des classes : "CabinetDao", "CreneauDao" et "DemandeDao" regroupent les opérations de lecture et d'écriture en base. "DemandeService" coordonne les opérations nécessaires pour créer une demande et réserver un créneau 
- Stratégie de concurrence/rollback et même connexion PDO : réservation conditionnelle du créneau avec 'disponible = 1', dans une transaction. Validation par le nombre de lignes modifiées. En cas d'erreur, rollback annule la transaction et revient à l'état initial de la base de données. Le service et les DAO doivent utiliser la même instance PDO
- Transitions de statut : les statuts autorisés sont 'en_attente', 'confirme' et 'annule'. La méthode 'updateStatus()' permet de modifier le statut après validation de cette liste.
- Écarts nécessaires entre HTML statique et formulaires PHP : J’ai repris les pages HTML statiques pour les intégrer dans les vues PHP, les formulaires doivent encore être reliés aux contrôleurs pour traiter les données saisies et effectuer les actions correspondantes

## Qualité et tests

- Commande de syntaxe : Vérification de la syntaxe PHP avec la commande 'php -l' sur les fichiers concernés
- Commande des unitaires et intégration : Commande éxécutée : '& "C:\tools\php85\php.exe" tests/run.php'. Résultat : 20 tests exécutés, 0 échec.
- Base d’intégration distincte et nettoyage : Les tests DAO utilisent une base dédiée nommée 'chapeaudent_test', configurée dans '.env.test' (non versionné). Les tests réinitialisent uniquement les données des créneaux de test et préservent les demandes historiques
- Résultats réels et recette : Les 20 tests d'intégration DAO sont passés avec succès. Une capture du résultat est disponible dans 'docs/preuves/tests-dao.png' et 'docs/preuves/tests-complets.png' 
- Incident, diagnostic et retest : J'ai rencontré une erreur de droits d'accès à la base 'chapeaudent_test' avec le compte 'chapeaudent_app'. J'ai vérifié le compte administrateur utilisé, accordé les droits nécessaires sur la base de test, puis relancé les tests. Le résultat final était de 20 tests réussis et 0 échec

## Sécurité et limites

- Aucun accès public ; pas d’authentification utilisateur implémentée : …
- CSRF, HTTP, sorties et erreurs : …
- Droits DB, secrets et traces : Les identifiants de connexion sont stockés dans '.env' qui est exclu de Git. Le fichier '.env.example' sert de modèle. Le compte 'chapeaudent_app' possède les droits SELECT,INSERT,UPDATE et DELETE sur la base. Un compte 'chapeaudent_lecture' dispose uniquement du droit SELECT
- Cookies techniques et conservation locale : …
- Ce qui manque pour une vraie application médicale : …

## Suivi et veille

- Jalons et commits : J'ai organisé mon travail en plusieurs commits pour suivre les étapes du projet : initialisation de la structure et de la base de données, validation des contraintes SQL, sauvegarde et restauration, création des DAO et des services, ajout des tests d'intégration et métier, documentation des tests, sécurisation des transitions de statut et de la suppression des demandes, puis ajout des vues PHP et du contrôleur
- Source SQL officielle, date et décision : …
- Source NoSQL officielle ou éditeur, date et comparaison : …
- Méthode de suivi et fréquence : …

## English technical summary

Rédiger 5 à 8 phrases originales décrivant votre architecture réelle, la transaction et les limites du démonstrateur. Ajouter deux commentaires utiles en anglais dans le code ; ne pas recopier une solution inventée.