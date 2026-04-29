<?php

require 'data.php';

$nom = $_POST["nom"];
$produit = $_POST["produit"];
$number = $_POST["number"];

function getprix($catalogue,$nomProduit){
    foreach ($catalogue as $prod) {
        if ($prod['nom'] == $nomProduit ) {
            return $prod['prix'];
        }
    }
    return "produit non trouvée";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="cadre1">
        <div class="cadre2">
            <p>Malunjikayi<span>Market</span></p>
            <div class="ligne"></div>
            <div class="gros">
                <div class="produit">
                    <p id="cin">produit</p>
                    <p ><?=$produit?></p>
                </div>
                <div class="prix">
                    <p id="cin">prix</p>
                    <p >
                        <?php
                        
                        echo getprix($catalogue,$produit),"$";
                        
                        ?>
                    </p>
                </div>
            </div>
            <h2>A nous revoir <?=$nom?> </h2>
            <img src="./barre.png" width="100">
        </div>
    </div>
</body>
</html>