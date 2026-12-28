<?php
require_once "includes/fonctions.php";

$id = $_GET["id"] ?? "";
$doc = getDocumentById($id);

if (empty($doc)) {
    header("Location: index.php");
    exit;
}

$erreurs = [];                        
$type        = $doc["type"];          
$titre       = $doc["titre"];
$motsCles    = $doc["mots-cles"];
$description = str_replace("\n", " ", $doc["description"]);
$url         = $doc["url"] ?? "";


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $type        = $_POST["type"] ?? "";
    $titre       = trim($_POST["titre"] ?? "");
    $motsCles    = trim($_POST["mots-cles"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $url         = trim($_POST["url"] ?? "");
    $nomFichier = $_FILES["fichier"]["name"] ?? "";
    $ext = strtolower(pathinfo($nomFichier, PATHINFO_EXTENSION));
    if ($type != "document" && $type != "favori") {
        $erreurs[] = "Le type de ressource est invalide.";
    }
    if (empty($titre)) {
        $erreurs[] = "Le titre n'est pas renseigné.";
    }
    if (empty($description)) {
        $erreurs[] = "La description n'est pas renseignée.";
    }
    if (empty($motsCles)) {
        $erreurs[] = "Les mots-clés ne sont pas renseignés.";
    }
    if ($nomFichier != "" && $ext != "pdf") {
        $erreurs[] = "Le fichier doit être un PDF.";
    }
	
    if (empty($erreurs)) {
        modifier($id, [
            "type" => $type,
            "titre" => $titre,
            "description" => $description,
            "mots-cles" => $motsCles,
            "url" => $url
        ]);

        if ($nomFichier != "") {
            $nom = "document_" . $doc["id"] . ".pdf";
            if (move_uploaded_file($_FILES["fichier"]["tmp_name"], "uploads/" . $nom)) {
                modifier($id, ["fichier" => $nom]);
            } else {
                $erreurs[] = "Erreur lors du déplacement du fichier.";
            }
        }

        if (empty($erreurs)) {
            header("Location: index.php");
            exit;
        }
    }
}
?>

<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Modifier</title>
    <link rel="stylesheet" href="style/style.css">
</head>
<body>
<?php
    if (!empty($erreurs)) {
        foreach ($erreurs AS $err) {
            echo $err.'<br>';
        }
    }
?>

        <form method="post" enctype="multipart/form-data">
            <p>Type de Document:
            <input type="radio" name="type" value="document" <?php if ($type == "document") echo "checked"; ?>> Document
            <input type="radio" name="type" value="favori" <?php if ($type == "favori") echo "checked"; ?>> Favori
            <p>Titre: <input type="text" name="titre" value="<?php echo htmlspecialchars($titre); ?>">
            <p>Description: <input type="text" name="description" value="<?php echo htmlspecialchars($description); ?>">
            <p>Mots-clés: <input type="text" name="mots-cles" value="<?php echo htmlspecialchars($motsCles); ?>">
            <p>Lien: <input type="text" name="url" value="<?php echo htmlspecialchars($url); ?>">
            <p>Nouveau fichier (PDF): <input type="file" name="fichier">
            <p><input type="submit" value="Modifier">
        </form>

    <a href="index.php">Annuler</a>
</body>
</html>