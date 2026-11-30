
<?php
require_once 'database.php';

$erreur = "";
$nom = "";
$note = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nom = trim($_POST['nom'] ?? '');
    $note = $_POST['note'] ?? '';

    if ($nom == "" || $note === "") {
        $erreur = "Tous les champs sont obligatoires.";
    }
    elseif (!is_numeric($note) || $note < 0 || $note > 20) {
        $erreur = "La note doit être entre 0 et 20.";
    }
    else {

        $sql = "INSERT INTO etudiant (nom, note)
                VALUES (?, ?)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nom, $note]);

        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter étudiant</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <nav>
        <a href="index.php">Accueil</a>
        <a href="ajouter.php">Ajouter</a>
    </nav>

    <h1>Ajouter un étudiant</h1>

    <?php if ($erreur != "") { ?>
        <p class="erreur"><?= htmlspecialchars($erreur) ?></p>
    <?php } ?>

    <form action="ajouter.php" method="post" class="formulaire">

        <label>Nom :</label>
        <input type="text" name="nom"
               value="<?= htmlspecialchars($nom) ?>" required>

        <label>Note :</label>
        <input type="number" name="note"
               min="0" max="20" step="any"
               value="<?= htmlspecialchars($note) ?>" required>

        <button type="submit" class="btn">Ajouter</button>

    </form>

</div>

</body>
</html>
