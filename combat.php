<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/fonctions.php';
$pageTitle = "Combat";
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/classes/Personnage.php';

$p1 = (int) trim($_POST['p1'] ?? '0');
$p2 = (int) trim($_POST['p2'] ?? '0');

$player = [];

$stmt = $pdo->query('SELECT id, nom FROM personnages');
$personnages = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $erreurs = validerCombat($p1, $p2, $pdo);
    

}
// $guerrier = new Personnage('Conan', 'Guerrier', 120, 18, 8);
// $mage = new Personnage('Merlin', 'Mage', 800, 24, 4);
// $player = [$guerrier, $mage];

// $journal = [];
// $tableau = [];
// $tour = 1;
// $win = null;
// $maxTour = 50;
// while (true) {
//     $degats = $player[0]->attaquer($player[1]);
//     $player[1]->recevoirDegats($degats);
//     $critique = $player[0]->estCritique() ? " Coup Critique !" : "";

//     $journal[] = "{$player[0]->getNom()} inflige $degats dégâts à {$player[1]->getNom()} ({$player[1]->getPv()} PV)$critique";
//     $tableau[] = [$tour, $player[0]->getNom(), $degats, $player[1]->getNom(), $player[1]->getPv(), $critique];


//     if ($guerrier->estVivant() && $mage->estVivant()) {
//         $tour++;
//         $player = array_reverse($player);
//     } else {
//         $win = $player[0];
//         break;
//     }

//     if ($tour === $maxTour + 1) {
//         break;
//     }
// }
?>

<main>
    <form action="combat.php" method="post">
        <label for="p1">Personnage 1</label>
        <select name="p1" id="p1">
            <option value="" disabled hidden <?= empty($p1) ? "selected" : "" ?>>
                Sélectionnez une option
            </option>

            <?php foreach ($personnages as $p) {
                $selected = $p1 === $p['id'] ? "selected" : "";
                echo "<option value='" . e($p['id']) . "' $selected>" . e($p['nom']) . "</option>";
            } ?>
        </select>
        <?= isset($erreurs['p1']) ? "<p class='error'>{$erreurs['p1']}</p>" : "" ?>

        <label for="p2">Personnage 2</label>
        <select name="p2" id="p2">
            <option value="" disabled hidden <?= empty($p2) ? "selected" : "" ?>>
                Sélectionnez une option
            </option>

            <?php foreach ($personnages as $p) {
                $selected = $p2 === $p['id'] ? "selected" : "";
                echo "<option value='" . e($p['id']) . "' $selected>" . e($p['nom']) . "</option>";
            } ?>
        </select>
        <?= isset($erreurs['p2']) ? "<p class='error'>{$erreurs['p2']}</p>" : "" ?>

        <button type="submit">Combattre</button>
    </form>
    <div>
        <p><?= is_null($win) ? "Match null !" : "Vainqueur : <strong>{$win->getNom()}</strong> ({$win->getClasse()}), {$win->getPv()} PV restants, en {$tour} tours" ?>
        </p>
        <ol>
            <?php foreach ($journal as $value) {
                echo "<li>$value</li>";
            } ?>
        </ol>
    </div>
    <div>
        <table>
            <thead>
                <th>Tour</th>
                <th>Attaquant</th>
                <th>Dégats infligés</th>
                <th>Cible</th>
                <th>PV restants</th>
                <th>Critique</th>
            </thead>
            <tbody>
                <?php foreach ($tableau as $row) {
                    echo "<tr>";
                    foreach ($row as $valeur) {
                        echo "<td>" . $valeur . "</td>";
                    }
                    echo "</tr>";
                } ?>
            </tbody>
        </table>
    </div>
</main>

<?php
require_once __DIR__ . '/includes/footer.php';
?>