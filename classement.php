<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/fonctions.php';
$pageTitle = "Classement";
require_once __DIR__ . '/includes/header.php';


$stmt = $pdo->query('SELECT nom, classe, victoires FROM personnages ORDER BY victoires DESC');
$persos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<main>
    <?php if (empty($persos)): ?>
        <p>Aucun personnage n'est actuellement dans la liste</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Rang</th>
                    <th>Nom</th>
                    <th>Classe</th>
                    <th>Victoires</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $i = 1;
                foreach ($persos as $personnage) {
                    echo "<tr";
                    echo $i <= 3 ? ' class="evidence"' : '';
                    echo ">";
                    echo "<td>$i</td>";
                    foreach ($personnage as $key => $value) {
                        echo "<td>" . e($value) . "</td>";
                    }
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