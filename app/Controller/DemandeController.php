<?php
declare(strict_types=1);

class DemandeController
{
    private DemandeDao $demandeDao;
    private DemandeService $demandeService;
    private CreneauDao $creneauDao;
    private CabinetDao $cabinetDao;

    public function __construct(
        DemandeDao $demandeDao,
        DemandeService $demandeService,
        CreneauDao $creneauDao,
        CabinetDao $cabinetDao
    ) {
        $this->demandeDao = $demandeDao;
        $this->demandeService = $demandeService;
        $this->creneauDao = $creneauDao;
        $this->cabinetDao = $cabinetDao;
    }

    public function index(): void{
        $demandes = $this->demandeDao->findAll();

        require __DIR__ . '/../View/demandes/index.php';
    }
}
