
<?php
require_once 'database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST'
    && ($_POST['_method'] ?? '') == 'DELETE') {

    $id = $_POST['id'] ?? '';

    if (!ctype_digit((string)$id)) {
        die("ID invalide.");
    }

    $sql = "DELETE FROM etudiant WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);

    header('Location: index.php');
    exit;
}
else {
    die("Requête invalide.");
}
?>
