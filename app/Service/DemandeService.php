<?php

declare(strict_types=1);

class DemandeService
{
    private PDO $pdo;
    private CreneauDao $creneauDao;
    private DemandeDao $demandeDao;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;

        $this->creneauDao = new CreneauDao($pdo);

        $this->demandeDao = new DemandeDao($pdo);
    }
    public function creerDemande(string $creneauId, bool $rappels): int
    {
        $this->pdo->beginTransaction();
        try {
            if (!$this->creneauDao->reserveIfAvailable($creneauId)) {
                throw new RuntimeException("Ce créneau n'est plus disponible");
            }
            $demandeId = $this->demandeDao->create($creneauId, $rappels);

            $this->pdo->commit();

            return $demandeId;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }
}
