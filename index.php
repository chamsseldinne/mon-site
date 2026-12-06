
<?php
require 'verifier_connexion.php';
require "config/database.php";

$sql = "SELECT COUNT(*) FROM Clients";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$clients = $stmt->fetchColumn();

$sql = "SELECT COUNT(*) FROM Interventions";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$interventions = $stmt->fetchColumn();

$sql = "SELECT COUNT(*) FROM Equipements";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$equipements = $stmt->fetchColumn();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SME2D</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<h1 class="dashboard-title">Dashboard - SME2D</h1>

<div class="dashboard-welcome">
    <h2>Bienvenue dans SME2D</h2>
    <p> Application de gestion des interventions techniques.</p>
    <p> Utilisateur : <?= htmlspecialchars($_SESSION["nom"]) ?> </p>
</div>

<h2>Statistiques</h2>
<div class="dashboard-stats">
    <div class="card">
        <p>Nombre de clients</p>
        <h2><?= $clients ?></h2>
    </div>
    <div class="card">
        <p>Nombre d'interventions</p>
        <h2><?= $interventions ?></h2>
    </div>
    <div class="card">
        <p>Nombre d'équipements</p>
        <h2><?= $equipements ?></h2>
    </div>
</div>
<h2>Gestion</h2>

<div class="dashboard-menu">
    <a href="clients.php">Gestion des clients</a>
    <a href="interventions.php">Gestion des interventions</a>
    <a href="equipements.php">Gestion des équipements</a>
</div>

<div class="dashboard-footer">
    SME2D - Gestion des interventions techniques
    <br><br>
    <a href="logout.php" style="color:white;">Se déconnecter</a>
</div>

</body>
</html>
