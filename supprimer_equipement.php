
<?php
require "verifier_connexion.php";
require "config/database.php";

if (isset($_POST["id"])) {

    $id = $_POST["id"];

    $sql = "DELETE FROM Equipements
            WHERE id_equipement = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);

    header("Location: equipements.php");
    exit;
}
header("Location: equipements.php");
exit;
?>
