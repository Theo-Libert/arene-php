<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/fonctions.php';
$pageTitle = "Accueil";
require_once __DIR__ . '/includes/header.php';


$stmt = $pdo->query('SELECT nom, classe, pv, attaque, defense, victoires, id FROM personnages ORDER BY nom');
$persos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<main>
    <?php if (empty($persos)): ?>
        <p>Aucun personnage n'est actuellement dans la liste</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Classe</th>
                    <th>Pv</th>
                    <th>Attaque</th>
                    <th>Défense</th>
                    <th>Victoires</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                foreach ($persos as $personnage) {
                    echo "<tr>";
                    foreach ($personnage as $key => $value) {
                        if ($key === 'id') {
                            echo "
                            <td class='action'>
                                <a href='modifier.php?id=" . e($value) . "'><button>✏️</button></a>
                                <form action='supprimer.php' method='post'>
                                    <input type='hidden' name='id' value='" . e($value) . "'>
                                    <button type='submit' onclick=\"return confirm('Supprimer ?')\">🗑️</button>
                                </form>
                            </td>
                            ";
                        } else {
                            echo "<td>" . e($value) . "</td>";
                        }
                    }
                    echo "</tr>";
                } ?>
            </tbody>
        </table>
    <?php endif; ?>
</main>

<?php
require_once __DIR__ . '/includes/footer.php';
?>