<?php
session_start();
require "verifier_connexion.php";
require "config/database.php";
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$message = "";

if (isset($_POST["ajouter"])) {
    $nom_client = trim($_POST["nom_client"]);
    $telephone = trim($_POST["telephone"]);
    $email = trim($_POST["email"]);
    $adresse = trim($_POST["adresse"]);

    if ($nom_client != "") {

        $sql = "INSERT INTO Clients
                (nom_client, telephone, email, adresse)
                VALUES
                (:nom_client, :telephone, :email, :adresse)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ":nom_client" => $nom_client,
            ":telephone" => $telephone,
            ":email" => $email,
            ":adresse" => $adresse
        ]);

        header("Location: clients.php");
        exit;

    } else {
        $message = "Le nom du client est obligatoire.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un client - SME2D</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<h1>Gestion des clients</h1>

<div class="menu">
    <a href="index.php">Accueil</a>
    <a href="clients.php">Clients</a>
    <a href="interventions.php">Interventions</a>
    <a href="equipements.php">Equipements</a>
    <a href="logout.php">Déconnexion</a>
</div>

<div class="form-card">

    <h2>Ajouter un client</h2>

    <p>Remplissez les informations du nouveau client.</p>

    <form method="post" action="">

        <div class="form-group">
            <label for="nom_client">Nom du client :</label>
            <input
                type="text"
                id="nom_client"
                name="nom_client"
                required
            >
        </div>

        <div class="form-group">
            <label for="telephone">Téléphone :</label>
            <input type="text" id="telephone" name="telephone" >
        </div>

        <div class="form-group">
            <label for="email">Email :</label>
            <input type="email" id="email" name="email" >
        </div>

        <div class="form-group">
            <label for="adresse">Adresse :</label>
            <textarea id="adresse" name="adresse"></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" name="ajouter">Ajouter le client</button>
            <a href="clients.php" class="btn-retour"> Retour </a>
        </div>

    </form>

    <p class="erreur">
        <?= htmlspecialchars($message) ?>
    </p>

</div>

</body>
</html>
