
<?php
require "verifier_connexion.php";
require "config/database.php";

$sql = "SELECT * FROM Clients";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$clients = $stmt->fetchAll(PDO::FETCH_ASSOC);

$sql = "SELECT * FROM Users";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$techniciens = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (isset($_POST["ajouter"])) {

    $id_client = $_POST["id_client"];
    $id_user = $_POST["id_user"];
    $titre = $_POST["titre"];
    $description = $_POST["description"];
    $date = $_POST["date_intervention"];
    $statut = $_POST["statut"];

    $sql = "INSERT INTO Interventions
            (id_client, id_user, titre, description,
             date_intervention, statut)
            VALUES
            (:id_client, :id_user, :titre, :description,
             :date_intervention, :statut)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':id_client' => $id_client,
        ':id_user' => $id_user,
        ':titre' => $titre,
        ':description' => $description,
        ':date_intervention' => $date,
        ':statut' => $statut
    ]);

    header("Location: interventions.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une intervention</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="modifier-container">

<h1>Ajouter une intervention</h1>

<form action="ajouter_intervention.php" method="post">

<label>Client :</label>
<select name="id_client" required>
<?php foreach ($clients as $client) { ?>
<option value="<?= $client['id_client'] ?>">
<?= htmlspecialchars($client['nom_client']) ?>
</option>
 <?php } ?>
 </select>

<br><br>

 <label>Technicien :</label>
<select name="id_user" required>
 <?php foreach ($techniciens as $technicien) { ?>
 <option value="<?= $technicien['id_user'] ?>">
 <?= htmlspecialchars($technicien['nom']) ?>
</option>
        <?php } ?>
    </select>

    <br><br>

    <label>Titre :</label>
    <input type="text" name="titre" required>

    <br><br>

    <label>Description :</label>
    <textarea name="description"></textarea>

    <br><br>

    <label>Date :</label>
    <input type="date" name="date_intervention" required>

    <br><br>

    <label>Statut :</label>
    <select name="statut" required>
        <option value="En attente">En attente</option>
        <option value="En cours">En cours</option>
        <option value="Terminée">Terminée</option>
    </select>

    <br><br>

   <button type="submit" name="ajouter" class="btn-enregistrer">Ajouter</button>

</form>

<br>
<a href="interventions.php" class="btn-retour"> Retour à la liste</a>

</body>
</html>
