<?php
require "verifier_connexion.php";
require "config/database.php";

if (isset($_POST["id"])) {

    $id = $_POST["id"];

    $sql = "DELETE FROM Clients
            WHERE id_client = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);

    header("Location: clients.php");
    exit;
}

header("Location: clients.php");
exit;
?>

