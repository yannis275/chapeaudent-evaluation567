<?php

declare(strict_types=1);

class CabinetDao
{
    private PDO $pdo;
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }
    public function findAll(): array
    {
        $sql = "SELECT * FROM cabinet";
        return $this->pdo->query($sql)->fetchAll();
    }
    public function findById(string $id): ?array
    {
        if (trim($id) === '') {
            throw new InvalidArgumentException("L'identifiant du cabinet est obligatoire");
        }
        $sql = "SELECT * FROM cabinet WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);

        $cabinet = $stmt->fetch();

        return $cabinet ?: null;
    }
    public function findByCity(string $ville): array
    {
        if (trim($ville) === '') {
            throw new InvalidArgumentException('La ville est obligatoire');
        }

        $sql = "SELECT * FROM cabinet WHERE ville = :ville";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['ville' => $ville]);

        return $stmt->fetchAll();
    }
}
