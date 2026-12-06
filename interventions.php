
<?php
require "verifier_connexion.php";
require "config/database.php";

$sql = "SELECT Interventions.*,
 Clients.nom_client,
 Users.nom
FROM Interventions
INNER JOIN Clients
ON Interventions.id_client = Clients.id_client
 INNER JOIN Users
ON Interventions.id_user = Users.id_user";

$stmt = $pdo->prepare($sql);
$stmt->execute();
$interventions = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des interventions - SME2D</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Gestion des interventions</h1>

<div class="menu">
    <a href="index.php">Accueil</a>
    <a href="clients.php">Clients</a>
    <a href="interventions.php">Interventions</a>
    <a href="equipements.php">Equipements</a>
    <a href="logout.php">Déconnexion</a>
</div>

<div class="form-actions">
    <a href="ajouter_intervention.php" class="btn-retour">+ Ajouter une intervention</a>
</div>

<div class="card">
    <table>
<thead>
 <tr>
<th>ID</th>
<th>Client</th>
<th>Technicien</th>
<th>Titre</th>
<th>Date</th>
<th>Statut</th>
<th>Actions</th>
</tr>
</thead>

<tbody>
 <?php foreach ($interventions as $intervention) { ?>
<tr>
<td><?= htmlspecialchars($intervention["id_intervention"]) ?></td>
<td><?= htmlspecialchars($intervention["nom_client"]) ?></td>
<td><?= htmlspecialchars($intervention["nom"]) ?></td>
<td><?= htmlspecialchars($intervention["titre"]) ?></td>
<td><?= htmlspecialchars($intervention["date_intervention"]) ?></td>
<td><?= htmlspecialchars($intervention["statut"]) ?></td>
<td>
<form action="afficher_intervention.php" method="post">
 <input type="hidden" name="id" value="<?= $intervention["id_intervention"] ?>">
<button type="submit" class="btn-afficher">Afficher</button>
</form>

<form action="modifier_intervention.php" method="post">
 <input type="hidden" name="id"  value="<?= $intervention["id_intervention"] ?>">
<button type="submit" class="btn-modifier">Modifier</button>
</form>

<form action="supprimer_intervention.php" method="post"  onsubmit="return confirm('Voulez-vous supprimer cette intervention ?');">
 <input type="hidden" name="id" value="<?= $intervention["id_intervention"] ?>">
<button type="submit">Supprimer</button>
</form>
</td>
</tr>
<?php } ?>
</tbody>
</table>

<?php if (count($interventions) == 0) { ?>
<p>Aucune intervention enregistrée.</p>
 <?php } ?>
</div>

</body>
</html>
