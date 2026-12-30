<?php

declare(strict_types=1);

class DemandeDao
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }
    public function findById(int $id): ?array
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('Identifiant Invalide');
        }
        $sql = "SELECT demande.*, creneau.debut, creneau.duree_minutes, creneau.motif, cabinet.nom AS cabinet_nom,  cabinet.ville, cabinet.adresse 
        FROM demande INNER JOIN creneau ON demande.creneau_id = creneau.id 
        INNER JOIN cabinet ON creneau.cabinet_id = cabinet.id WHERE demande.id = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);

        $demande = $stmt->fetch();

        return $demande ?: null;
    }
    public function findAll(): array
    {
        $sql = "SELECT demande.*, creneau.debut, creneau.motif, cabinet.nom AS cabinet_nom FROM demande 
        INNER JOIN creneau ON demande.creneau_id = creneau.id 
        INNER JOIN cabinet ON creneau.cabinet_id = cabinet.id
        ORDER BY demande.cree_le DESC";

        return $this->pdo->query($sql)->fetchAll();
    }
    public function findByStatus(string $statut): array
    {
        if (!in_array($statut, ['en_attente', 'confirme', 'annule'], true)) {
            throw new InvalidArgumentException('Statut invalide');
        }

        $sql = "SELECT * FROM demande WHERE statut = :statut";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['statut' => $statut]);

        return $stmt->fetchAll();
    }
    public function findByCabinet(string $cabinetId): array
    {
        if (trim($cabinetId) === '') {
            throw new InvalidArgumentException('Identifiant du cabinet invalide');
        }
        $sql = "SELECT demande.*, creneau.debut, creneau.motif, cabinet.nom AS cabinet_nom FROM demande
      INNER JOIN creneau ON demande.creneau_id = creneau.id
      INNER JOIN  cabinet ON creneau.cabinet_id = cabinet.id
      WHERE cabinet.id = :cabinet_id ORDER BY demande.cree_le DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['cabinet_id' => $cabinetId]);

        return $stmt->fetchAll();
    }

    public function create(string $creneauId, bool $rappels): int
    {
        if (trim($creneauId) === '') {
            throw new InvalidArgumentException('Identifiant du créneau invalide');
        }
        $sql = "INSERT INTO demande (creneau_id, nom_test, prenom_test, email_test, rappels, statut, cree_le) VALUES (:creneau_id, 'Camille', 'Test', 'camille.test@example.test', :rappels, 'en_attente', NOW())";

        $stmt = $this->pdo->prepare($sql);


        $stmt->execute([
            'creneau_id' => $creneauId,
            'rappels' => $rappels
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function updateStatus(int $id, string $statut): bool
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('Identifiant invalide');
        }

        if (!in_array($statut, ['confirme', 'annule'], true)) {
            throw new InvalidArgumentException('Statut invalide');
        }

        $sql = "UPDATE demande SET statut = :nouveau_statut WHERE id = :id
        AND (
            (statut = 'en_attente' AND :statut_confirme = 'confirme')
            OR
            (statut IN ('en_attente', 'confirme') AND :statut_annule = 'annule')
        )";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'nouveau_statut' => $statut,
            'id' => $id,
            'statut_confirme' => $statut,
            'statut_annule' => $statut
        ]);

        return $stmt->rowCount() === 1;
    }

    public function delete(int $id): bool
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('Identifiant invalide');
        }

        $sql = "DELETE FROM demande WHERE id = :id AND statut = 'annule'";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() === 1;
    }
}
