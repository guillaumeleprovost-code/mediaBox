<?php
// 1. Initialisation
require_once "includes/fonctions.php";

$erreurs = [];          // messages d'erreur à afficher
$type = "document";     // valeurs par défaut du formulaire
$titre = "";
$motsCles = "";
$description = "";
$url = "";


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 2. Récupérer les saisies du formulaire
    //    (pour pouvoir les réafficher en cas d'erreur)
    $type        = $_POST["type"] ?? "";
    $titre       = trim($_POST["titre"] ?? "");
    $motsCles    = trim($_POST["mots-cles"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $url         = trim($_POST["url"] ?? "");

    // 3. Vérifier les saisies
    //    - champs obligatoires selon le type de ressource
    //    - extension du fichier (si document)
    //    Chaque problème ajoute un message au tableau des erreurs.
    if ($type != "document" && $type != "favori") {
        $erreurs[] = "Le type de ressource est invalide.";
    }
	if (empty($titre)) {
		$erreurs[] = "Le titre n'est pas renseigné.";
	}
	if (empty($description)) {
		$erreurs[] = "La description n'est pas renseigné.";
	}
	if (empty($motsCles)) {
		$erreurs[] = "Les mots-clés n'est pas renseigné.";
	}
	if (empty($url)) {
		$erreurs[] = "L'url n'est pas renseigné.";
	}

    // 4. S'il n'y a aucune erreur :
    //    - téléverser le fichier (si document)
    //    - enregistrer la ressource
    //    - rediriger vers la liste
    //    Sinon : on continue, la page se réaffiche avec les erreurs.
	
	
    if (empty($erreurs)) {
		$id=ajouter($_POST);
		if ($type=="document") {
			$ext= strtolower(pathinfo($_FILES['fichier']['name'], PATHINFO_EXTENSION));
			$destination = 'uploads/document_'.$id.'.'.$ext ;
			if (move_uploaded_file($_FILES['fichier']['tmp_name'], $destination)) {
				modifier($id, ["fichier"=>'document_'.$id.'.'.$ext]);
				echo "Fichier uploadé et déplacé avec succès !";
			} else {
				echo "Erreur lors du déplacement du fichier.";
			}
		}
        header("Location: index.php");
        exit;
    }
}
?>

<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Ajouter</title>
    <link rel="stylesheet" href="style/style.css">
</head>
<body>
    <!-- Afficher les erreurs s'il y en a (une liste, par exemple) -->
<?php
	if (!empty($erreurs)) {
		foreach($erreurs AS $err){
			echo $err.'<br>';
		}
	}
?>
	


    <!-- Le formulaire :
         - un seul formulaire pour les deux types
         - valeurs saisies réaffichées
         - attention à l'attribut enctype pour l'envoi de fichier -->
		<form action="ajouter.php" method="post" enctype="multipart/form-data">
			<p>Type de Document: 
			<input type="radio" name="type" value="document" > Document  
			<input type="radio" name="type" value="favori" > Favori
			<p>Titre: <input type="text" name="titre">
			<p>Description: <input type="text" name="description">
			<p>mots-Cles: <input type="text" name="mots-cles">
			<p>Lien: <input type="text" name="url">
			<p>Fichier: <input type="file" name="fichier">
			<input type="submit" value="Ajouter">
		</form>


    <!-- Script de bascule : afficher le champ fichier ou le champ URL selon le type
         (penser à l'état du formulaire au chargement de la page) -->
</body>
</html>