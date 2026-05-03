<?php
session_start();
require 'connexion.php';

$message = ""; //une vcariable où on met les messages à afficher

if (isset($_POST['submit'])) {
    if (!empty($_POST['email']) && !empty($_POST['password'])) { // même verifications que dans le register
        $email = htmlspecialchars($_POST['email']);
        $password = htmlspecialchars($_POST['password']);
        $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user && password_verify($password, $user['mot_de_passe'])) { // verifie que l'utilisateur existe et que le mot de passe est bon
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['prenom'] = $user['prenom'];
            header("Location: accueil.php"); // redirige vers la page d'accueil
            exit();
        } else {
            $message = "Erreur login";
        }
    } else {
        $message = "Champs obligatoires";
    }
}
?>

<form method="POST">
    <input type="email" name="email" placeholder="Email">
    <input type="password" name="password" placeholder="Mot de passe">
    <button type="submit" name="submit">Connexion</button>
</form>
<a href="register.php">S'enregister avec un nouveau compte</a>
<p><?= $message ?></p>