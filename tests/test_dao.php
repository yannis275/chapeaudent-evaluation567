<?php

declare(strict_types=1);


$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

function resetTestData(PDO $pdo): void
{
    $pdo->exec("DELETE FROM demande WHERE creneau_id LIKE 'test-%'");

    $pdo->exec("UPDATE creneau SET disponible = 1 WHERE id LIKE 'test-%'");
}

function prepareTestSlot(PDO $pdo, string $id): void
{
    $sql = " INSERT INTO creneau (id, cabinet_id, debut, duree_minutes, motif, disponible) 
    VALUES (:id, 'c-lyon-01', '2030-01-01 09:00:00', 30, 'bilan', 1)
    ON DUPLICATE KEY UPDATE disponible = 1";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);
}


test('Récupérer tous les cabinets', function () use ($pdo): void {
    $dao = new CabinetDao($pdo);

    $cabinets = $dao->findAll();

    expectTrue(count($cabinets) > 0);
});

test('Récupérer un cabinet par son identifiant', function () use ($pdo): void {
    $dao = new CabinetDao($pdo);

    $cabinets = $dao->findAll();
    $cabinet = $dao->findById($cabinets[0]['id']);

    expectSame($cabinets[0]['id'], $cabinet['id']);
});

test('Récupérer les cabinets par ville', function () use ($pdo): void {
    $dao = new CabinetDao($pdo);

    $cabinets = $dao->findAll();
    $ville = $cabinets[0]['ville'];

    $resultats = $dao->findByCity($ville);

    expectTrue(count($resultats) > 0);
});

test('Récupérer les créneaux disponibles', function () use ($pdo): void {
    $dao = new CreneauDao($pdo);

    $creneaux = $dao->findAvailable();

    expectTrue(count($creneaux) > 0);
});

test('Récupérer un créneau par son identifiant', function () use ($pdo): void {
    $dao = new  CreneauDao($pdo);

    $creneaux = $dao->findAvailable();
    $creneau = $dao->findById($creneaux[0]['id']);

    expectSame($creneaux[0]['id'], $creneau['id']);
});

test("Récupérer les créneaux disponibles d'un cabinet", function () use ($pdo): void {
    $dao = new CreneauDao($pdo);

    $creneaux = $dao->findAvailable();
    $cabinetId = $creneaux[0]['cabinet_id'];

    $resultats = $dao->findAvailableByCabinet($cabinetId);

    expectTrue(count($resultats) > 0);
});

test('Récupérer toutes les demandes', function () use ($pdo): void {
    $dao = new DemandeDao($pdo);

    $demandes = $dao->findAll();

    expectTrue(count($demandes) > 0);
});

test('Récupérer une demande par son identifiant', function () use ($pdo): void {
    $dao = new DemandeDao($pdo);

    $demandes = $dao->findAll();

    $demande = $dao->findById((int) $demandes[0]['id']);

    expectSame((int) $demandes[0]['id'], (int) $demande['id']);
});

test('Récupérer une demande par statut', function () use ($pdo): void {
    $dao = new DemandeDao($pdo);

    $demandes = $dao->findAll();
    $statut = $demandes[0]['statut'];

    $resultats = $dao->findByStatus($statut);
    expectTrue(count($resultats) > 0);
});

test('Récupérer les demandes par cabinet', function () use ($pdo): void {
    $dao = new DemandeDao($pdo);
    $creneauDao = new CreneauDao($pdo);

    $demandes = $dao->findAll();
    $creneau = $creneauDao->findById($demandes[0]['creneau_id']);

    $resultats = $dao->findByCabinet($creneau['cabinet_id']);

    expectTrue(count($resultats) > 0);
});

test('Réserver un créneau disponible', function () use ($pdo): void {
    resetTestData($pdo);
    prepareTestSlot($pdo, 'test-reserve');

    $dao = new CreneauDao($pdo);
    $resultat = $dao->reserveIfAvailable('test-reserve');

    expectTrue($resultat);

    resetTestData($pdo);
});

test('Créer une demande', function () use ($pdo): void {
    resetTestData($pdo);
    prepareTestSlot($pdo, 'test-create');

    $dao = new DemandeDao($pdo);
    $demandeId = $dao->create('test-create', true);

    expectTrue($demandeId > 0);

    resetTestData($pdo);
});
test("Modifier le statut d'une demande", function () use ($pdo): void {
    resetTestData($pdo);
    prepareTestSlot($pdo, 'test-update');

    $demandeDao = new DemandeDao($pdo);
    $demandeId = $demandeDao->create('test-update', true);

    $resultat = $demandeDao->updateStatus($demandeId, 'confirme');

    expectTrue($resultat);

    resetTestData($pdo);
});

test('Refuser une transition depuis une demande annulée', function () use ($pdo): void {
    resetTestData($pdo);
    prepareTestSlot($pdo, 'test-update-refuse');

    $demandeDao = new DemandeDao($pdo);
    $demandeId = $demandeDao->create('test-update-refuse', true);

    $demandeDao->updateStatus($demandeId, 'annule');

    $resultat = $demandeDao->updateStatus($demandeId, 'confirme');

    expectSame(false, $resultat);

    resetTestData($pdo);
});

test('Supprimer une demande', function () use ($pdo): void {
    resetTestData($pdo);
    prepareTestSlot($pdo, 'test-delete');

    $demandeDao = new DemandeDao($pdo);
    $demandeId = $demandeDao->create('test-delete', true);

    $demandeDao->updateStatus($demandeId, 'annule');

    $resultat = $demandeDao->delete($demandeId);

    expectTrue($resultat);

    resetTestData($pdo);
});

test("Refuser la suppression d'une demande non annulée", function () use ($pdo): void {
    resetTestData($pdo);
    prepareTestSlot($pdo, 'test-delete-refuse');

    $demandeDao = new DemandeDao($pdo);
    $demandeId = $demandeDao->create('test-delete-refuse', true);

    $resultat = $demandeDao->delete($demandeId);

    expectSame(false, $resultat);

    resetTestData($pdo);
});
