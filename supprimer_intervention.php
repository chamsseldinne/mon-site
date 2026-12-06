<?php
require 'verifier_connexion.php';
require "config/database.php";

if (isset($_POST["id"])) {

    $id = $_POST["id"];

    $sql = "DELETE FROM Interventions
            WHERE id_intervention = :id";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':id' => $id
        ]);

    header("Location: interventions.php");
    exit;
}

header("Location: interventions.php");
exit;
?>
