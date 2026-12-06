
<?php
require "verifier_connexion.php";
require "config/database.php";

if (isset($_POST["id"])) {
    $id = $_POST["id"];

    $sql = "SELECT * FROM Equipements
            WHERE id_equipement = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);
    $equipement = $stmt->fetch(PDO::FETCH_ASSOC);
} elseif (isset($_POST["nom"])) {
    $id = $_POST["id_equipement"];
    $nom = $_POST["nom"];
    $description = $_POST["description"];
    $quantite = $_POST["quantite"];
    $etat = $_POST["etat"];

    $sql = "UPDATE equipements
            SET nom = :nom,
                description = :description,
                quantite = :quantite,
                etat = :etat
            WHERE id_equipement = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nom' => $nom,
        ':description' => $description,
        ':quantite' => $quantite,
        ':etat' => $etat,
        ':id' => $id
    ]);

    header("Location: equipements.php");
    exit;
} else {
    header("Location: equipements.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un équipement</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="modifier-container">

<h1>Modifier un équipement</h1>

<?php if ($equipement) { ?>

<form action="modifier_equipement.php" method="post">

    <input type="hidden" name="id_equipement"
           value="<?= $equipement['id_equipement'] ?>">

    <label>Nom :</label>
    <input type="text" name="nom"
           value="<?= htmlspecialchars($equipement['nom']) ?>" required>
    <br><br>

    <label>Description :</label>
    <textarea name="description"><?= htmlspecialchars($equipement['description'] ?? '') ?></textarea>
    <br><br>

    <label>Quantité :</label>
    <input type="number" name="quantite" min="0"
           value="<?= $equipement['quantite'] ?>" required>
    <br><br>

    <label>État :</label>
    <select name="etat" required>
        <option value="Disponible"
            <?= $equipement['etat'] == 'Disponible' ? 'selected' : '' ?>>
            Disponible
        </option>

        <option value="En panne"
            <?= $equipement['etat'] == 'En panne' ? 'selected' : '' ?>>
            En panne
        </option>

        <option value="En maintenance"
            <?= $equipement['etat'] == 'En maintenance' ? 'selected' : '' ?>>
            En maintenance
        </option>
    </select>
    <br><br>
<button type="submit" name="modifier" class="btn-enregistrer">
    Enregistrer
</button>

</form>

<?php } else { ?>

<p>Équipement introuvable.</p>

<?php } ?>

<br>

<a href="equipements.php" class="btn-retour">
    Retour à la liste
</a>
</div>
</body>
</html>