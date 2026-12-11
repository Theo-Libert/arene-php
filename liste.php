<?php
require_once __DIR__ . '/includes/fonctions.php';
$pageTitle = "Liste";
require_once __DIR__ . '/includes/header.php';
?>


<main>
    <?php if (empty($_SESSION['personnages'])): ?>
        <p>Aucun personnage n'est actuellement dans la liste</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Classe</th>
                    <th>Attaque</th>
                    <th>Défense</th>
                    <th>Supprimer</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 0;
                foreach ($_SESSION['personnages'] as $personnage) {
                    echo "<tr>";
                    foreach ($personnage as $key => $value) {
                        echo "<td>$value</td>";
                    }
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