
<?php 
require "verifier_connexion.php";
require "config/database.php";
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
if (isset($_POST["nom"]) && isset($_POST["description"]) && isset($_POST["quantite"]) && isset($_POST["etat"])) {

$nom = $_POST["nom"];
$description = $_POST["description"];
$quantite = $_POST["quantite"];
$etat = $_POST["etat"];

$sql = "INSERT INTO equipements (nom, description, quantite, etat)
VALUES (:nom, :description, :quantite, :etat)";
$stmt = $pdo->prepare($sql);
$stmt->execute([
 ':nom' => $nom,
 ':description' => $description,
 ':quantite' => $quantite,
 ':etat' => $etat
]);

header("Location: equipements.php");
exit;
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un équipement</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="modifier-container">

    <h1>Ajouter un équipement</h1>

    <form action="ajouter_equipement.php" method="post">

        <label>Nom :</label>
        <input type="text" name="nom" required>
        <br><br>

        <label>Description :</label>
        <textarea name="description"></textarea>
        <br><br>

        <label>Quantité :</label>
        <input type="number" name="quantite" min="0" required>
        <br><br>

 <label>État :</label>
 <select name="etat" required>
 <option value="Disponible">Disponible</option>
 <option value="En panne">En panne</option>
 <option value="En maintenance">En maintenance</option>
</select>
 <br><br>

<button type="submit" class="btn-enregistrer">Ajouter </button>
    </form>

<br>
    <a href="equipements.php" class="btn-retour"> Retour à la liste</a>
</div>

</body>
</html>
