<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/fonctions.php';

$p1 = (int) trim($_POST['p1'] ?? '0');
$p2 = (int) trim($_POST['p2'] ?? '0');

$stmt = $pdo->query('SELECT id, nom FROM personnages');
$personnages = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $player1 = recupererPersonnage($p1, $pdo);
    $player2 = recupererPersonnage($p2, $pdo);
    $erreurs = validerCombat($player1, $player2);

    if (empty($erreurs)) {
        $player = [hydrater($player1), hydrater($player2)];

        $tableau = [];
        $tour = 1;
        $win = null;
        $maxTour = 50;
        while (true) {
            $degats = $player[0]->attaquer($player[1]);
            $player[1]->recevoirDegats($degats);
            $critique = $player[0]->estCritique() ? " Coup Critique !" : "";

            $tableau[] = [$tour, $player[0]->getNom(), $degats, $player[1]->getNom(), $player[1]->getPv(), $critique];

            if ($player[0]->estVivant() && $player[1]->estVivant()) {
                $tour++;
                $player = array_reverse($player);
            } else {
                $win = $player[0];
                vainqueur($player[0], $pdo);
                break;
            }

            if ($tour === $maxTour + 1) {
                break;
            }
        }

        $_SESSION['combat'] = [
            'vainqueur' => $win === null ? null : [
                'nom' => $win->getNom(),
                'classe' => $win::class,
                'pv' => $win->getPv(),
            ],
            'tours' => $tour,
            'tableau' => $tableau,
        ];

        header('Location: combat.php');
        exit;
    }
}

$resultat = $_SESSION['combat'] ?? null;
unset($_SESSION['combat']);

$pageTitle = "Combat";
require_once __DIR__ . '/includes/header.php';
?>

<main>
    <?php if ($resultat === null): ?>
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
    <?php else: ?>
        <div>
            <h2>Partie terminée !</h2>
            <a href="index.php">Retour à l'accueil</a>
            <a href="combat.php">Nouvelle partie</a>
            <p><?= is_null($resultat['vainqueur']) ? "Match nul !" : "Vainqueur : <strong>" . e($resultat['vainqueur']['nom']) . "</strong> (" . e($resultat['vainqueur']['classe']) . "), " . e($resultat['vainqueur']['pv']) . " PV restants, en " . e($resultat['tours']) . " tours" ?>
            </p>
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
                    <?php foreach ($resultat['tableau'] as $row) {
                        echo "<tr>";
                        foreach ($row as $valeur) {
                            echo "<td>" . e($valeur) . "</td>";
                        }
                        echo "</tr>";
                    } ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</main>

<?php
require_once __DIR__ . '/includes/footer.php';
?>