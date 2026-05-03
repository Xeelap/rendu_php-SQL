<?php
session_start();
require 'connexion.php'; 

if (!isset($_SESSION['user_id'])) {     //verifie que l'utilisateur est connecté
    header("Location: login.php");         // si non il est renvoyé vers le login
    exit();
}
?>

<h1>Bienvenue <?= $_SESSION['prenom']; ?></h1>
<a href="..\index.html">Retourner sur Collecktail</a>
<br><br>
<a href="logout.php">Déconnexion</a>


