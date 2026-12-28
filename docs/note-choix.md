# Note de choix - MPD ChapeauDent

## Choix des identifiants

Les  identifiants des cabinets et des créneaux sont de types VARCHAR(30), car les fichiers CSV utilisent des identifiants alphanumériques (c-lyon-01, s-lyon-01)

L'identifiant d'une demande est de type INT avec AUTO-INCREMENT, car les demandes utilisent des identifiants numériques

## Relations entre les tables

Un cabinet peut posséder plusieurs créneaux, chaque créneau appartient à un seul cabinet

Un créneau peut être associé à une seule demande au maximum. La clé étrangère creneau_id de la table demande est donc UNIQUE

## Contraintes

Les clés étrangères garantissent la cohérence entre les tables

Les contraintes CHECK contrôlent la durée des créneaux, les motifs autorisés et les statuts des demandes

Les champs obligatoires sont définis avec NOT NULL

## Index

Les index facilitent les recherches et les tris utilisés pour retrouver les créneaux disponibles, filtrer les demandes et accéder aux créneaux d'un cabinet