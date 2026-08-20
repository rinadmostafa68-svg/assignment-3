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

    <button type="submit" name="submit">Calculate</button>
</form>

<?php
if (isset($_POST['submit'])) {

    $price = $_POST['price'];
    $quantity = $_POST['quantity'];

    if ($price == "" || $quantity == "") {
        echo "<p>Please enter all values</p>";

    } elseif (!is_numeric($price) || !is_numeric($quantity)) {
        echo "<p>You must enter numbers only</p>";

    } elseif ($price < 0 || $quantity < 0) {
        echo "<p>Negative numbers are not allowed</p>";

    } else {
        $total = $price * $quantity;

        if ($total < 1000) {
            $discountRate = 10;
        } else {
            $discountRate = 15;
        }

        $discount = $total * ($discountRate / 100);
        $finalPrice = $total - $discount;

        echo "<hr>";
        echo "Total before discount: " . $total . "<br>";
        echo "Discount rate: " . $discountRate . "%<br>";
        echo "Discount value: " . $discount . "<br>";
        echo "Total after discount: " . $finalPrice;
    }
}
?>

</body>
</html>