<?php
// index.php (importé d'un autre cours)
declare(strict_types=1);

require_once __DIR__ . '/classes/Personnage.php';

$guerrier = new Personnage('Conan', 'Guerrier', 120, 18, 8);
$mage = new Personnage('Merlin', 'Mage', 800, 24, 4);
$player = [$guerrier, $mage];

$journal = [];
$tableau = [];
$tour = 1;
$win = null;
$maxTour = 50;
while (true) {
    $degats = $player[0]->attaquer($player[1]);
    $player[1]->recevoirDegats($degats);
    $critique = $player[0]->estCritique() ? " Coup Critique !" : "";

    $journal[] = "{$player[0]->getNom()} inflige $degats dégâts à {$player[1]->getNom()} ({$player[1]->getPv()} PV)$critique";
    $tableau[] = [$tour, $player[0]->getNom(), $degats, $player[1]->getNom(), $player[1]->getPv(), $critique];


    if ($guerrier->estVivant() && $mage->estVivant()) {
        $tour++;
        $player = array_reverse($player);
    } else {
        $win = $player[0];
        break;
    }

    if ($tour === $maxTour + 1) {
        break;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Combat</title>
</head>

<body>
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
</body>

</html>