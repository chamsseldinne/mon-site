<?php
require 'verifier_connexion.php';
require "config/database.php";

if (isset($_POST["id"])) {

    $id = $_POST["id"];

    $sql = "SELECT * FROM Interventions
            WHERE id_intervention = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);

    $intervention = $stmt->fetch(PDO::FETCH_ASSOC);

    $sql = "SELECT * FROM Clients";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $clients = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $sql = "SELECT * FROM Users";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $techniciens = $stmt->fetchAll(PDO::FETCH_ASSOC);

} elseif (isset($_POST["modifier"])) {

    $id = $_POST["id_intervention"];
    $id_client = $_POST["id_client"];
    $id_user = $_POST["id_user"];
    $titre = $_POST["titre"];
    $description = $_POST["description"];
    $date = $_POST["date_intervention"];
    $statut = $_POST["statut"];

    $sql = "UPDATE Interventions
            SET id_client = :id_client,
                id_user = :id_user,
                titre = :titre,
                description = :description,
                date_intervention = :date,
                statut = :statut
            WHERE id_intervention = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':id_client' => $id_client,
        ':id_user' => $id_user,
        ':titre' => $titre,
        ':description' => $description,
        ':date' => $date,
        ':statut' => $statut,
        ':id' => $id
    ]);

    header("Location: interventions.php");
    exit;

} else {
    header("Location: interventions.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier une intervention</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="modifier-container">

<h1>Modifier une intervention</h1>

<?php if ($intervention) { ?>

<form action="modifier_intervention.php" method="post">

    <input type="hidden" name="id_intervention"
           value="<?= $intervention['id_intervention'] ?>">

    <label>Client :</label>
    <select name="id_client" required>
        <?php foreach ($clients as $client) { ?>
            <option value="<?= $client['id_client'] ?>"
                <?= $client['id_client'] == $intervention['id_client'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($client['nom_client']) ?>
            </option>
        <?php } ?>
    </select>
    <br><br>

    <label>Technicien :</label>
    <select name="id_user" required>
        <?php foreach ($techniciens as $technicien) { ?>
            <option value="<?= $technicien['id_user'] ?>"
                <?= $technicien['id_user'] == $intervention['id_user'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($technicien['nom']) ?>
            </option>
        <?php } ?>
    </select>
    <br><br>

    <label>Titre :</label>
    <input type="text" name="titre"
           value="<?= htmlspecialchars($intervention['titre']) ?>" required>
    <br><br>

    <label>Description :</label>
    <textarea name="description"><?= htmlspecialchars($intervention['description'] ?? '') ?></textarea>
    <br><br>

    <label>Date :</label>
    <input type="date" name="date_intervention"
           value="<?= $intervention['date_intervention'] ?>" required>
    <br><br>

    <label>Statut :</label>
    <select name="statut" required>
        <?php
        $statuts = ['En attente', 'En cours', 'Terminée'];
        foreach ($statuts as $statut) {
        ?>
            <option value="<?= $statut ?>"
                <?= $statut == $intervention['statut'] ? 'selected' : '' ?>>
                <?= $statut ?>
            </option>
        <?php } ?>
    </select>
    <br><br>

   
    <button type="submit" name="modifier" class="btn-enregistrer">
    Enregistrer
      </button>

</form>

<?php } else { ?>

<p>Intervention introuvable.</p>

<?php } ?>

<br>

<a href="interventions.php" class="btn-retour">
    Retour à la liste
</a>
</div>
</body>
</html>
