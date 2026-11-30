
<?php
require_once 'database.php';

$erreur = "";

if ($_SERVER['REQUEST_METHOD'] == 'GET') {

    $id = $_GET['id'] ?? '';

    if (!ctype_digit((string)$id)) {
        die("ID invalide.");
    }

    $sql = "SELECT * FROM etudiant WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);

    $etudiant = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$etudiant) {
        die("Étudiant introuvable.");
    }

}


elseif ($_SERVER['REQUEST_METHOD'] == 'POST'
        && ($_POST['_method'] ?? '') == 'PUT') {

    $id = $_POST['id'] ?? '';
    $nom = trim($_POST['nom'] ?? '');
    $note = $_POST['note'] ?? '';

    if (!ctype_digit((string)$id) ||
        $nom == "" ||
        $note === "" ||
        !is_numeric($note) ||
        $note < 0 || $note > 20) {

        $erreur = "Données invalides.";

    } else {

        $sql = "UPDATE etudiant
                SET nom = ?, note = ?
                WHERE id = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nom, $note, $id]);

        header("Location: index.php");
        exit;
    }

    
    $etudiant = [
        'id' => $id,
        'nom' => $nom,
        'note' => $note
    ];

}
else {
    die("Requête invalide.");
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier étudiant</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <nav>
        <a href="index.php">Accueil</a>
        <a href="ajouter.php">Ajouter</a>
    </nav>

    <h1>Modifier un étudiant</h1>

    <?php if ($erreur != "") { ?>
        <p class="erreur"><?= htmlspecialchars($erreur) ?></p>
    <?php } ?>

    <form action="modifier.php" method="post" class="formulaire">

        <input type="hidden" name="_method" value="PUT">

        <input type="hidden" name="id"
               value="<?= htmlspecialchars($etudiant['id']) ?>">

        <label>Nom :</label>
        <input type="text" name="nom"
               value="<?= htmlspecialchars($etudiant['nom']) ?>" required>

        <label>Note :</label>
        <input type="number" name="note"
               min="0" max="20" step="any"
               value="<?= htmlspecialchars($etudiant['note']) ?>" required>

        <button type="submit" class="btn">Enregistrer</button>

    </form>

</div>

</body>
</html>
