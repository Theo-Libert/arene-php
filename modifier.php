<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/fonctions.php';

// Code de la page
$id = (int) ($_GET["id"] ?? 0);

$perso = recupererPersonnage($id, $pdo);

if (!$perso) {
    header('Location: index.php');
    exit;
}

$nom = trim($_POST["nom"] ?? $perso['nom']);
$classe = trim($_POST['classe'] ?? $perso['classe']);
$attaque = (int) ($_POST['attaque'] ?? $perso['attaque']);
$defense = (int) ($_POST['defense'] ?? $perso['defense']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->query('SELECT nom FROM personnages');
    $personnages = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $erreurs = validerPersonnage($erreurs, $nom, $classe, $attaque, $defense, $personnages, $perso['nom']);

    // Aucune erreur : formulaire valide
    if (empty($erreurs)) {
        $stmt = $pdo->prepare('UPDATE personnages SET nom = :nom, classe = :classe, pv = :pv, attaque = :attaque, defense = :defense WHERE id = :id');
        $stmt->execute(['nom' => $nom, 'classe' => $classe, 'pv' => getClassePv($classe), 'attaque' => $attaque, 'defense' => $defense, 'id' => $id]);
        header('Location: index.php');
        exit;
    }
}

$pageTitle = "Modifier";
require_once __DIR__ . '/includes/header.php';
?>

<main>
    <form action="modifier.php?id=<?= $id ?>" method="post">
        <label for="nom">Nom</label>
        <input type="text" name="nom" id="nom" value="<?= e($nom) ?>" minlength="3" maxlength="20">
        <?= isset($erreurs['nom']) ? "<p class='error'>{$erreurs['nom']}</p>" : "" ?>

        <label for="classe">Classe</label>
        <select name="classe" id="classe">
            <option value="" disabled hidden <?= !in_array($classe, CLASSES) ? "selected" : "" ?>>
                Séléctionnez une option
            </option>

            <?php foreach (CLASSES as $c) {
                $selected = $classe === $c ? "selected" : "";
                echo "<option value='$c' $selected>$c</option>";
            } ?>
        </select>
        <?= isset($erreurs['classe']) ? "<p class='error'>{$erreurs['classe']}</p>" : "" ?>

        <p <?= isset($erreurs['total']) ? "class='error'" : "" ?>>
            Le total de l'attaque et de la défense doit etre égal a 20.
            <?= isset($erreurs['total']) ? "<br>{$erreurs['total']}" : "" ?>
        </p>

        <label for="attaque">Attaque</label>
        <input type="number" name="attaque" id="attaque" min="0" max="20" value="<?= e($attaque) ?>">
        <?= isset($erreurs['attaque']) ? "<p class='error'>{$erreurs['attaque']}</p>" : "" ?>

        <label for="defense">Défense</label>
        <input type="number" name="defense" id="defense" min="0" max="20" value="<?= e($defense) ?>">
        <?= isset($erreurs['defense']) ? "<p class='error'>{$erreurs['defense']}</p>" : "" ?>

        <button type="submit">Valider</button>
    </form>
</main>

<?php
require_once __DIR__ . '/includes/footer.php';
?>