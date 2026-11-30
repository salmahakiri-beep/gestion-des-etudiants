
<?php
require_once 'database.php';

// Récupérer tous les étudiants
$sql = "SELECT * FROM etudiant";
$stmt = $pdo->query($sql);
$etudiants = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Gestion des étudiants</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <!-- Menu de navigation -->
    <nav>
        <a href="index.php">Accueil</a>
        <a href="ajouter.php">Ajouter</a>
    </nav>

    <h1>Liste des étudiants</h1>

    <!-- Bouton Ajouter -->
    <a href="ajouter.php" class="btn">
        Ajouter un étudiant
    </a>

    <!-- Tableau des étudiants -->
    <table>

        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Note</th>
            <th>Actions</th>
        </tr>

        <?php foreach ($etudiants as $etudiant) { ?>

        <tr>

            <td>
                <?= $etudiant['id'] ?>
            </td>

            <td>
                <?= htmlspecialchars($etudiant['nom']) ?>
            </td>

            <td>
                <?= htmlspecialchars($etudiant['note']) ?>
            </td>

            <td class="actions">

                <!-- Modification -->
                <a href="modifier.php?id=<?= $etudiant['id'] ?>">
                    Modifier
                </a>

                <!-- Suppression -->
                <form action="supprimer.php" method="post"
                      onsubmit="return confirm('Voulez-vous vraiment supprimer cet étudiant ?');">

                    <input type="hidden" name="_method"
                           value="DELETE">

                    <input type="hidden" name="id"
                           value="<?= $etudiant['id'] ?>">

                    <button type="submit" class="delete">
                        Supprimer
                    </button>

                </form>

            </td>

        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>
