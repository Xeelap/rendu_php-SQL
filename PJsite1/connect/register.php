<?php
require 'connexion.php';

$message = ""; //une vcariable où on met les messages à afficher

if (isset($_POST['submit'])) { // verifie que le formulaire est soumis 
    if (!empty($_POST['email']) && !empty($_POST['password']) && !empty($_POST['prenom'])) { // verifie que tous les champs sont bien remplis
        $email = htmlspecialchars($_POST['email']);
        $password = htmlspecialchars($_POST['password']);    // j'ai utilisé htmlspecialchars pour plus de sécurité (trouvé sur intenet)
        $prenom = htmlspecialchars($_POST['prenom']);
        $hash = password_hash($password, PASSWORD_DEFAULT); // mdp haché
        $stmt = $pdo->prepare("INSERT INTO utilisateurs (email, mot_de_passe, prenom) VALUES (?, ?, ?)");
        $stmt->execute([$email, $hash, $prenom]);
        $message = "Compte créé";
    } else {
        $message = "Tous les champs sont obligatoires";
    }
}
?>

<form method="POST">
    <input type="text" name="prenom" placeholder="Prénom">
    <input type="email" name="email" placeholder="Email">
    <input type="password" name="password" placeholder="Mot de passe">
    <button type="submit" name="submit">S'inscrire</button>
</form>
<a href="login.php">Se connecter</a>
<p><?= $message ?></p>