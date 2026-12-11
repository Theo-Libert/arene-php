<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/fonctions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? '0');
    $stmt = $pdo->prepare('DELETE FROM personnages WHERE id = :id');
    $stmt->execute(['id' => $id]);
}

header('Location: index.php');
exit;