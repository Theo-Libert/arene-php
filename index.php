<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/fonctions.php';
$pageTitle = "Accueil";
require_once __DIR__ . '/includes/header.php';


$stmt = $pdo->query('SELECT nom, classe, pv, attaque, defense, victoires FROM personnages ORDER BY nom');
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
                    <th>Supprimer</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 0;
                foreach ($persos as $personnage) {
                    echo "<tr>";
                    foreach ($personnage as $key => $value) {
                        echo "<td>" . e($value) . "</td>";
                    }
                    // TODO : Finir le btn de delete a l'exo 4
                    echo "<td>
                    <form action='liste.php' method='post'><button type='submit'>❌</button></form>
                    </td>";
                    echo "</tr>";
                    $i++;
                } ?>
            </tbody>
        </table>
    <?php endif; ?>
</main>

<?php
require_once __DIR__ . '/includes/footer.php';
?>