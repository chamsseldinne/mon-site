
<?php
require "verifier_connexion.php";
require "config/database.php";
$sql = "SELECT * FROM Equipements";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des équipements - SME2D</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<h1>Gestion des équipements</h1>

<div class="menu">
    <a href="index.php">Accueil</a>
    <a href="clients.php">Clients</a>
    <a href="interventions.php">Interventions</a>
    <a href="equipements.php">Equipements</a>
    <a href="logout.php">Déconnexion</a>
</div>

<div class="card">

    <h2>Liste des équipements</h2>

    <p>Gérez les équipements de SME2D depuis cette page.</p>

    <a href="ajouter_equipement.php">
        <button type="button">+ Ajouter un équipement</button>
    </a>

<table>
 <tr>
<th>ID</th>
<th>Nom</th>
<th>Description</th>
<th>Quantité</th>
<th>État</th>
<th>Actions</th>
</tr>

<?php foreach ($result as $equipement) { ?>
<tr>
<td><?= htmlspecialchars($equipement['id_equipement']) ?></td>
<td><?= htmlspecialchars($equipement['nom']) ?></td>
<td><?= htmlspecialchars($equipement['description'] ?? '') ?></td>
<td><?= htmlspecialchars($equipement['quantite']) ?></td>
<td><?= htmlspecialchars($equipement['etat']) ?></td>
<td>
<form action="modifier_equipement.php" method="post">
 <input type="hidden" name="id" value="<?= $equipement['id_equipement'] ?>">
<button type="submit">Modifier</button>
</form>

<form action="supprimer_equipement.php" method="post" onsubmit="return confirm('Voulez-vous supprimer cet équipement ?');">
<input type="hidden" name="id" value="<?= $equipement['id_equipement'] ?>">
<button type="submit">Supprimer</button>
</form>
</td>
</tr>
<?php } ?>
</table>

<p>Nombre d'équipements : <?= count($result) ?></p>

</div>
</body>
</html>
