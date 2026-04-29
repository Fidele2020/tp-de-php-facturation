<?php

require 'data.php';

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div id="yo">
            <img src="./konoha.png" alt="konaha">
            <h1>Malunjikayi<span>Market</span></h1>
        </div>
        
        
        <img src="./spiral.gif" width="200px" height="200px">
    </header>
    <div class="bienvenu">
        <h1>Bienvenue na Malunjikayi<span>Market</span></h1>
    </div>
    <main>
        <div class="catalogue">
            <h1>catalogue</h1>
            <div class="produit">
                <ol class="gaga">
                    <?php foreach($catalogue as $produit):?>
                    <li><?= $produit["nom"]?> (<?=$produit["prix"]?>$) </li>
                    <?php endforeach ?>
                </ol>


            </div>
        </div>
        <div class="infos">
            <h2>veuillez remplir les informations ci-dessous</h2>
            <form action="./index2.php" method="post">
                <div>
                    <label for="nom">nom</label>
                    <input type="text" id="nom" name="nom" placeholder="votre nom" required>
                </div>
                <div>
                    <label for="produit">produit</label>
                    <input type="text"  name="produit" placeholder="votre produit" required>
                </div>
                <div>
                    <label for="num">numéro</label>
                    <input type="number" name="number" id="number" placeholder="number" required>
                </div>
                <input type="submit" id="soumet" value="soumets">
            </form>
        </div>
    </main>
    
</body>
</html>