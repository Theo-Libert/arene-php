<?php
declare(strict_types=1);

require_once __DIR__ . "/../config.php";
require_once __DIR__ . "/../classes/Database.php";
require_once __DIR__ . "/../classes/Personnage.php";
require_once __DIR__ . "/../classes/Guerrier.php";
require_once __DIR__ . "/../classes/Mage.php";

// Différentes classes possibles
const CLASSES = ['Guerrier', 'Mage'];

// BDD
try {
    $pdo = Database::getConnexion();
} catch (PDOException $e) {
    // Message pour le développeur (journal)
    error_log($e->getMessage());
    // Message neutre pour l'utilisateur
    exit('Base de données indisponible.');
}

session_start();

$erreurs = [];

function e(string|int $texte): string
{
    return htmlspecialchars((string) $texte, ENT_QUOTES, 'UTF-8');
}

function validerPersonnage(array $erreurs, $nom, string $classe, int $attaque, int $defense, array $personnage, string $oldNom = ''): array
{
    // Validation de chaque champ
    if (mb_strlen($nom) < 3 || mb_strlen($nom) > 20) {
        $erreurs['nom'] = "Le nom doit faire entre 3 et 20 caractères.";
    }

    foreach ($personnage as $key) {
        $key['nom'] = mb_strtolower($key['nom']);
        if (mb_strtolower($nom) === mb_strtolower($oldNom)) {
            break;
        } elseif (in_array(mb_strtolower($nom), $key, true)) {
            $erreurs['nom'] = "Le nom est déjà présent dans la liste.";
            break;
        }
    }

    if (!in_array($classe, CLASSES, true)) {
        $erreurs['classe'] = "Choisissez une classe dans la liste.";
    }

    if ($attaque < 0 || $attaque > 20) {
        $erreurs['attaque'] = "L'attaque doit être comprise entre 0 et 20.";
    }

    if ($defense < 0 || $defense > 20) {
        $erreurs['defense'] = "La defense doit être comprise entre 0 et 20.";
    }

    $total = $attaque + $defense;
    $cible = 20 - $total;
    if ($total !== 20) {
        $erreurs["total"] = "Total actuel : $total, " . ($cible > 0 ? "Ajoutez $cible" : "Retirez " . abs($cible));
    }

    return $erreurs;
}

function getClassePv(string $classe): int
{
    return match ($classe) {
        'Guerrier' => 120,
        'Mage' => 80,
        default => 100,
    };
}

function recupererPersonnage(int $id, PDO $pdo): array|false
{
    $stmt = $pdo->prepare('SELECT * FROM personnages WHERE id = :id');
    $stmt->execute(['id' => $id]);
    return $stmt->fetch();
}

function validerCombat(array|false $player1, array|false $player2): array
{
    $erreurs = [];

    if ($player1 === false) {
        $erreurs['p1'] = 'Veuillez choisir un joueur valide';
    }

    if ($player2 === false) {
        $erreurs['p2'] = 'Veuillez choisir un joueur valide';
    } elseif ($player1 === $player2) {
        $erreurs['p2'] = 'Veuillez séléctionnez un joueur différent du premier';
    }

    return $erreurs;
}

// Fonction du cours
function hydrater(array $l): Personnage
{
    $args = [
        $l['id'],
        $l['nom'],
        $l['pv'],
        $l['attaque'],
        $l['defense'],
        $l['victoires']
    ];
    return match ($l['classe']) {
        'Guerrier' => new Guerrier(...$args),
        'Mage' => new Mage(...$args),
        default => throw new ValueError('Classe inconnue'),
    };
}

function vainqueur(Personnage $gagnant, PDO $pdo): void
{
    $stmt = $pdo->prepare(
        'UPDATE personnages SET victoires = victoires + 1 WHERE id = :id'
    );
    $stmt->execute(['id' => $gagnant->getId()]);
}