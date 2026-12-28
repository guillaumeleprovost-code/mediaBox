<?php
require_once "includes/fonctions.php";

$id = $_GET["id"] ?? "";
$doc = getDocumentById($id);

if (empty($doc)) {
    header("Location: index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    supprimer($id);
    header("Location: index.php");
    exit;
}
?>

<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Supprimer</title>
    <link rel="stylesheet" href="style/style.css">
</head>
<body>
    <p>Voulez vous vraiment supprimer <?php echo htmlspecialchars($doc["titre"]); ?></p>

        <form method="post">
            <input type="submit" value="Oui">
        </form>

    <a href="index.php">Annuler</a>
</body>
</html>