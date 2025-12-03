<?php

$username = "Justine";
$greeting = "Hello, " . $username;
$offer = [
    "Iced Coffee",
    5,
    20,
    15
];

$usual_price = $offer[1] * $offer[2];

$offer_price = $offer[1] * $offer[3];

$saving = $usual_price - $offer_price;
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Home</title>
    </head>
    <body>
        <?php include "includes/header.php"; ?>
        <h1><?php echo $greeting; ?></h1>
        
        <div class ="saving-circle">
            <?php echo $saving ?>
        </div>

        <h2>
            Buy <?php echo $offer[1]; ?> packs of <?php echo $offer[0]; ?>
            and enjoy a big discount!
        </h2>

        <p>
            Discounted Price: <?php echo $offer_price; ?><br>
            Normal Price: <?php echo $usual_price; ?>
        </p>

        <?php include "includes/footer.php" ?>

    </body>
</html>