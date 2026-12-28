INSERT INTO
    cabinet (id, nom, ville, adresse, pmr)
VALUES (
        'c-lyon-01',
        'Cabinet Démo des Tilleuls',
        'Lyon',
        '10 voie fictive des Tilleuls, Lyon — adresse de démonstration',
        1
    ),
    (
        'c-villeurbanne-01',
        'Cabinet Démo du Parc',
        'Villeurbanne',
        '20 voie fictive du Parc, Villeurbanne — adresse de démonstration',
        0
    ),
    (
        'c-lyon-02',
        'Cabinet Démo des Berges',
        'Lyon',
        '30 voie fictive des Berges, Lyon — adresse de démonstration',
        1
    );

INSERT INTO
    creneau (
        id,
        cabinet_id,
        debut,
        duree_minutes,
        motif,
        disponible
    )
VALUES (
        's-lyon-01',
        'c-lyon-01',
        '2026-11-16 09:00:00',
        30,
        'bilan',
        1
    ),
    (
        's-lyon-02',
        'c-lyon-01',
        '2026-11-16 10:00:00',
        30,
        'detartrage',
        1
    ),
    (
        's-lyon-03',
        'c-lyon-01',
        '2026-11-17 14:00:00',
        30,
        'consultation',
        1
    ),
    (
        's-villeurbanne-01',
        'c-villeurbanne-01',
        '2026-11-16 09:30:00',
        30,
        'bilan',
        1
    ),
    (
        's-villeurbanne-02',
        'c-villeurbanne-01',
        '2026-11-17 11:00:00',
        30,
        'detartrage',
        1
    ),
    (
        's-berges-01',
        'c-lyon-02',
        '2026-11-18 15:00:00',
        30,
        'consultation',
        1
    ),
    (
        's-berges-02',
        'c-lyon-02',
        '2026-11-18 16:00:00',
        30,
        'bilan',
        0
    ),
    (
        'historique-01',
        'c-lyon-01',
        '2026-11-09 09:00:00',
        30,
        'bilan',
        0
    ),
    (
        'historique-02',
        'c-villeurbanne-01',
        '2026-11-10 11:00:00',
        30,
        'detartrage',
        0
    ),
    (
        'historique-03',
        'c-lyon-02',
        '2026-11-11 14:00:00',
        30,
        'consultation',
        0
    );

INSERT INTO
    demande (
        id,
        creneau_id,
        nom_test,
        prenom_test,
        email_test,
        rappels,
        statut,
        cree_le
    )
VALUES (
        1,
        'historique-01',
        'Test',
        'Camille',
        'camille.test@example.test',
        0,
        'en_attente',
        '2026-11-01 13:00:00'
    ),
    (
        2,
        'historique-02',
        'Test',
        'Camille',
        'camille.test@example.test',
        1,
        'confirme',
        '2026-11-01 14:00:00'
    ),
    (
        3,
        'historique-03',
        'Test',
        'Camille',
        'camille.test@example.test',
        0,
        'annule',
        '2026-11-01 15:00:00'
    );