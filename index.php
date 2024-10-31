<?php
    $drinks = [
    "Red Bull" => 450,
    "Sting" => 100,
    "7 up" => 120,
    "Power Horse" => 110,
    "Marinda" => 140
    ];

    $pastries = [
    "Alaska Brownie",
    "Chocolate Lava",
    "Strawberry Delight",
    "Creamy PineApple",
    "Cheesy Pastry"
    ];

    $foods = [
        "Mughlai Tikka",
        "Turkish Kabab",
        "Chicken Karahi"
    ];
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Repetitive Cafe</title>
    </head>
    <body>
        <h1>Welcome to the Repetitive Cafe</h1>

        <h3>Drinks!</h3>
        <ul>
            <?php foreach($drinks as $drink => $price): ?>
                <li><?= "$drink - Rs. $price"; ?></li>
            <?php endforeach;?> 
        </ul>
        
        <h3>Pastries! ($2 each)</h3>
        <ul>
            <?php for($i = 0 ; $i < count($pastries) ; $i++): ?>
                <li><?= $pastries[$i];?></li>
            <?php endfor;?>
        </ul>
        <h3>Foods</h3>
        <ul>
            <?php 
                $i = 0;
                while($i < count($foods)) :
            ?>
                    <li><?= $foods[$i];?></li>
            <?php
                $i++;
                endwhile;
            ?>
        </ul>
    </body>
</html>