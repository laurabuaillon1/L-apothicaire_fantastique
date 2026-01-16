<?php

require 'Item.php';


//INSTANCIER
$potion = new Potion ("Potion de soin",20,"./image/Potion_Soin.webp","Potion qui permet de gagné en vie.");
$epee = new Epee ("Epée Rouillée",15,"./image/Epee_rouillee.webp","Epée en mauvaise etat");
$bouclier = new Bouclier ("Bouclier de chêne",10,"./image/bouclier_bois.jpeg","Bouclier en chêne robuste");


$catalogue = [$potion,$epee,$bouclier];





?>


<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>L'apothicaire fantastique</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container text-center">
    <?php foreach ($catalogue as $item):?>
        <div class="row">
            <div class="col">
                <img src="<?= $item->getImage() ?>" alt="<?= $item->getNom()?>" width="200">
                <h1 class="card-title"><?php echo $item->getNom(); ?></h1>
                <h2 class="card-title"><?php echo $item->getPrix(); ?></h2>
                <p class="card-title"><?php echo $item->getDescription(); ?></p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>