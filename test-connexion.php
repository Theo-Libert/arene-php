<?php
declare(strict_types=1);

require_once __DIR__ . "/config.php";
require_once __DIR__ . "/classes/Database.php";

try {
    $pdo = Database::getConnexion();
} catch (PDOException $e) {
    // Message pour le développeur (journal)
    error_log($e->getMessage());
    // Message neutre pour l'utilisateur
    exit('Base de données indisponible.');
}
echo 'Connecté à la base arene !';

