
<?php
require "verifier_connexion.php";
require "config/database.php";

if (isset($_POST["id"])) {

    $id = $_POST["id"];

    $sql = "SELECT * FROM Clients WHERE id_client = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
    ':id' => $id
    ]);

    $client = $stmt->fetch(PDO::FETCH_ASSOC);

} elseif (isset($_POST["modifier_Enregistrer"])) {

    $id = $_POST["id_client"];
    $nom = $_POST["nom_client"];
    $telephone = $_POST["telephone"];
    $email = $_POST["email"];
    $adresse = $_POST["adresse"];

    $sql = "UPDATE Clients
            SET nom_client = :nom,
                telephone = :telephone,
                email = :email,
                adresse = :adresse
            WHERE id_client = :id";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':nom' => $nom,
        ':telephone' => $telephone,
        ':email' => $email,
        ':adresse' => $adresse,
        ':id' => $id
    ]);

    header("Location: clients.php");
    exit;

} else {
    header("Location: clients.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un client</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="modifier-container">

<h1>Modifier un client</h1>

<?php if ($client) { ?>

<form action="modifier_client.php" method="post">

    <input type="hidden" name="id_client" value="<?= $client['id_client'] ?>">

    <label>Nom du client :</label>
    <input type="text" name="nom_client" value="<?= htmlspecialchars($client['nom_client']) ?>" required>
    <br><br>

    <label>Téléphone :</label>
    <input type="tel" name="telephone"  value="<?= htmlspecialchars($client['telephone'] ?? '') ?>">
    <br><br>

    <label>Email :</label>
    <input type="email" name="email" value="<?= htmlspecialchars($client['email'] ?? '') ?>">
    <br><br>

    <label>Adresse :</label>
    <input type="text" name="adresse" value="<?= htmlspecialchars($client['adresse'] ?? '') ?>">
    <br><br>

<button type="submit" name="modifier_Enregistrer" class="btn-enregistrer"> Enregistrer </button>
  
</form>

<?php } else { ?>

<p>Client introuvable.</p>

<?php } ?>

<br>

<a href="clients.php" class="btn-retour">Retour à la liste</a>
</div>
</body>
</html>
