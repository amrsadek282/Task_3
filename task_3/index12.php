<!DOCTYPE html>
<html>
<head>
    <title>Product Calculator</title>
</head>

<body>

<form method="POST">

    <label>Product Price:</label>
    <input type="text" name="price">

    <br><br>

    <label>Quantity:</label>
    <input type="text" name="quantity">

    <br><br>

    <button type="submit">Calculate</button>

</form>

<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $price = $_POST["price"];
    $quantity = $_POST["quantity"];

    if (!is_numeric($price) || !is_numeric($quantity)) {

        echo "You must enter numbers.";

    } elseif ($price < 0 || $quantity < 0) {

        echo "Negative numbers are not allowed.";

    } else {

        $total = $price * $quantity;

        if ($total < 1000) {
            $discount = 10;
        } else {
            $discount = 15;
        }

        $discountValue = $total * ($discount / 100);

        $finalPrice = $total - $discountValue;

        echo "Total Before Discount: " . $total . " EGP<br>";
        echo "Discount: " . $discount . "%<br>";
        echo "Discount Value: " . $discountValue . " EGP<br>";
        echo "Total After Discount: " . $finalPrice . " EGP";
    }
}

?>

</body>
</html>