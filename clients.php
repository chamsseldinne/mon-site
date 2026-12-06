
<?php
require "verifier_connexion.php";
require "config/database.php";

$sql = "SELECT * FROM Clients";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>


<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des clients - SME2D</title>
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

    <div class="card">

 <h2>Liste des clients</h2>
<p>Gérez les informations de vos clients depuis cette page.</p>
<a href="ajouter_client.php">
<button type="button">+ Ajouter un client</button>
</a>
<table>
 <tr>
<th>ID</th>
<th>Nom</th>
<th>Téléphone</th>
<th>Email</th>
<th>Adresse</th>
<th>Actions</th>
</tr>

<?php foreach ($result as $client) { ?>
<tr>
 <td><?= htmlspecialchars($client['id_client']) ?></td>
 <td><?= htmlspecialchars($client['nom_client']) ?></td>
 <td><?= htmlspecialchars($client['telephone'] ?? '') ?></td>
 <td><?= htmlspecialchars($client['email'] ?? '') ?></td>
 <td><?= htmlspecialchars($client['adresse'] ?? '') ?></td>

<td>
<form action="modifier_client.php" method="post">
<input type="hidden" name="id" value="<?= $client['id_client'] ?>">
<button type="submit">Modifier</button>
</form>

<form action="supprimer_client.php" method="post" onsubmit=" return confirm('Voulez-vous supprimer ce client ?');">
<input type="hidden" name="id" value="<?= $client['id_client'] ?>">
<button type="submit">Supprimer</button>
</form>
</td>
</tr>
<?php } ?>

</table>

<p> Nombre de clients :<?= count($result) ?></p>

</div>

</body>
</html>
