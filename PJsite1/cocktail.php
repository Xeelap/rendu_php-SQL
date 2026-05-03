<?php
require 'vendor/autoload.php';

use GuzzleHttp\Client;

$cocktails = []; // Tableau pour les résultats 

if (isset($_GET['search'])) {
    $recherche = $_GET['search'];   

    $client = new Client();   
    $url = "https://www.thecocktaildb.com/api/json/v1/1/search.php?s=" . $recherche;    
    //Requête API 
    $response = $client->request('GET', $url);   
    //JSON en tableau
    $data = json_decode($response->getBody(), true);
    $cocktails = $data['drinks'];
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Cocktail - API</title>
    <link rel="icon" href="img/favicon.svg" />
    <style>
        body {
            font-family: sans-serif;
            background-color: #ad3a3a;
            color: #242424;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            align-items: center; 
        }

        nav {
            width: 100%;
            background: #ad3a3a;
            padding: 15px 0;
            text-align: center;
            border-bottom: 1px solid #f1f1f1;
            margin-bottom: 30px;
        }

        nav a {
            margin: 0 15px;
            text-decoration: none;
            color: #242424;
            font-weight: bold;
        }

        .container {
            width: 90%;
            max-width: 800px;
            text-align: center;
        }

        form {
            margin-bottom: 40px;
        }

        input[type="text"] {
            padding: 10px;
            width: 60%;
            border: 1px solid #f1f1f1;
            border-radius: 4px;
        }

        button {
            padding: 10px 20px;
            background-color: #242424;
            color: #f1f1f1;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        /* Affichage des résultats en grille simple */
        .results-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .card {
            background: #e7cdcd;
            border: 1px solid #f6f6f6;
            border-radius: 8px;
            padding: 15px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }

        .card img {
            width: 100%;
            border-radius: 4px;
            margin-bottom: 10px;
        }

        .card h3 {
            font-size: 1.1rem;
            margin: 5px 0;
        }
    </style>
</head>
<body>
    <h1>Rechercher un Cocktail</h1>
    
    <form method="GET">
        <input type="text" name="search" placeholder="Ex: Mojito" required>
        <button type="submit">Rechercher</button>
    </form>

    <div style="display: flex; flex-wrap: wrap; margin-top: 20px;">
        <?php if (!empty($cocktails)): ?> <!-- Verifie si y a quelque chose dans la liste-->
            <?php foreach ($cocktails as $unCocktail): ?>  <!--Boucle pour chaque cocktail-->
                <div style="border: 1px solid #000; margin: 10px; padding: 10px; width: 200px;">
                    <h3><?php echo $unCocktail['strDrink']; ?></h3> <!--Affiche le nom du cocktail-->
                    <img src="<?php echo $unCocktail['strDrinkThumb']; ?>" style="width: 100%;"><!--Affiche l'image du cocktail-->
                    <p>Catégorie : <?php echo $unCocktail['strCategory']; ?></p> <!--Affiche la catégorie du cocktail-->
                </div>
            <?php endforeach; ?> <!--Fin de la boucle-->
        <?php elseif (isset($_GET['search'])): ?>
            <p>Désolé, aucun résultat pour "<?php echo $_GET['search']; ?>"</p>
        <?php endif; ?>
    </div>
</body>
</html>