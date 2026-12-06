
<?php
session_start();
require "config/database.php";

$erreur = "";

if (isset($_POST["connexion"])) {

    $login = $_POST["login"];
    $mot_de_passe = $_POST["mot_de_passe"];

    $sql = "SELECT * FROM Users WHERE login = :login";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ":login" => $login
    ]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && $mot_de_passe == $user["mot_de_passe"]) {

        $_SESSION["id_user"] = $user["id_user"];
        $_SESSION["nom"] = $user["nom"];
        $_SESSION["role"] = $user["role"];

        header("Location: index.php");
        exit;

    } else {
        $erreur = "Login ou mot de passe incorrect";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - SME2D</title>
       <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="header">
<h1>⚙ SME2D</h1>   <br>  <br>  
<p>Gestion des interventions techniques</p>
<br> <br>
</header>

<main class="login-container">

<div class="login-card">

<h2>Connexion</h2>

    <p class="subtitle">  Accédez à votre espace de gestion des interventions techniques. </p>

<form method="post" action="">

 <label for="login">Login</label>
<input type="text" id="login"  name="login" placeholder="Entrez votre login" required >
<label for="mot_de_passe">Mot de passe</label>
<input type="password" id="mot_de_passe" name="mot_de_passe" placeholder="Entrez votre mot de passe" required >

<button type="submit" name="connexion">Se connecter </button>
</form>

<p class="erreur"> <?= htmlspecialchars($erreur) ?></p>

 </div>

</main>

<footer class="footer"> SME2D - Application de gestion des interventions techniques </footer>

</body>
</html>

