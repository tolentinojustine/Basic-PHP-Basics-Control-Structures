<?php 

$name ="Justine";

$greeting = "Hello";

$discounted = "Iced Coffee Discounts";

if ($name) {
    $greeting = "Hello, " . $name;
}

$product = "Iced Coffee";

$cost = 10;

$totals = [];
for ($i = 1; $i <= 15; $i++) {

    $subtotal = $cost * $i;

    $discount = ($cost / 100) * ($i * 4);

    $totals[$i] = $subtotal - $discount;
}
?>

<!DOCTYPE html>
<html>
    <head>
        <title><?php echo $product; ?></title>
    </head>
    <body>
        <?php require "includes/header.php"; ?>

        <h1><?php echo $greeting; ?></h1>
        <h2><?php echo $discounted; ?></h2>

        <table border = "1" cellpadding="8">
            <tr> 
                <th>Quantity</th>
                <th>Price with Discount</th>
            </tr>

            <?php
            foreach ($totals as $quantity => $price) {
            ?>
            <tr>
                <td>
                    <?php
                    echo $quantity . " pack" . ($quantity == 1 ? "" : "s");
                    ?>
                </td>
                <td><?php echo $price; ?></td>
            </tr>
            <?php } ?>
        </table>

        <?php include "includes/footer.php"; ?>

    </body>
</html>