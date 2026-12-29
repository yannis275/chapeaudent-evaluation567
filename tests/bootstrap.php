<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/Database/Connection.php';
require_once __DIR__ . '/../app/DAO/CabinetDao.PHP';
require_once __DIR__ . '/../app/DAO/CreneauDao.php';
require_once __DIR__ . '/../app/DAO/DemandeDao.php';
require_once __DIR__ . '/../app/Service/DemandeService.php';

$config = parse_ini_file(__DIR__ . '/../.env.test');

if ($config === false || ($config['DB_NAME'] ?? '') !== 'chapeaudent_test') {
    throw new RuntimeException("Configuration de test invalide : base chapeaudent_test obligatoire");
}
$pdo = new pdo(
    "mysql:host={$config['DB_HOST']};dbname={$config['DB_NAME']};charset=utf8mb4",
    $config['DB_USER'],
    $config['DB_PASSWORD'],
    [
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]
);
