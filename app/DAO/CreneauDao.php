<?php

declare(strict_types=1);

class CreneauDao
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }
    public function findAvailable(): array
    {
        $sql = "SELECT * FROM creneau WHERE disponible = 1 ORDER BY debut";

        return $this->pdo->query($sql)->fetchAll();
    }

    public function findAvailableByCabinet(string $cabinetId): array
    {
        if (trim($cabinetId) === '') {
            throw new InvalidArgumentException("L'identifiant du cabinet est obligatoire");
        }
        $sql = "SELECT * FROM creneau WHERE cabinet_id = :cabinet_id AND disponible = 1 ORDER BY debut";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['cabinet_id' => $cabinetId]);

        return $stmt->fetchAll();
    }
    public function reserveIfAvailable(string $id): bool
    {
        if (trim($id) === '') {
            throw new InvalidArgumentException('Identifiant du créneau invalide');
        }
        $sql = "UPDATE creneau SET disponible = 0 WHERE id = :id AND disponible = 1";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() === 1;
    }

    public function findById(string $id): ?array
    {
        if (trim($id) === '') {
            throw new InvalidArgumentException('Identifiant du créneau invalide');
        }
        $sql = "SELECT * FROM creneau WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);

        $creneau = $stmt->fetch();

        return $creneau ?: null;
    }
}
