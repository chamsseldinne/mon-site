<?php
require 'verifier_connexion.php ';
require "config/database.php";

if (isset($_POST["id"])) {

    $id = $_POST["id"];

    $sql = "SELECT * FROM Interventions
            WHERE id_intervention = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);

    $intervention = $stmt->fetch(PDO::FETCH_ASSOC);

} else {
    header("Location: interventions.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Afficher une intervention</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="details-container">

<h1>Détails de l'intervention</h1>

<?php if ($intervention) { ?>

    <p>ID : <?= htmlspecialchars($intervention['id_intervention']) ?></p>
    <p>ID Client : <?= htmlspecialchars($intervention['id_client']) ?></p>
    <p>ID Technicien : <?= htmlspecialchars($intervention['id_user']) ?></p>
    <p>Titre : <?= htmlspecialchars($intervention['titre']) ?></p>
    <p>Description : <?= htmlspecialchars($intervention['description'] ?? '') ?></p>
    <p>Date : <?= htmlspecialchars($intervention['date_intervention']) ?></p>
    <p>Statut : <?= htmlspecialchars($intervention['statut']) ?></p>

<?php } else { ?>

    <p>Intervention introuvable.</p>

<?php } ?>

<br>

<a href="interventions.php" class="btn-retour">Retour à la liste</a>
</div>
</body>
</html>
