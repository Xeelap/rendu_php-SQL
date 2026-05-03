<?php
try {
    $pdo = new PDO("mysql:host=localhost;dbname=projet_final", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // à noté que cette ligne ne vient pas de moi je l'ai trouvé sur un site, c'est pour mieux voir les erreurs.
} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
}
?>