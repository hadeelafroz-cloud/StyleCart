
<?php
session_start();
include("db.php");

if(!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo "Cart is empty!";
    exit();
}

$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
    <link rel="stylesheet" href="/stylecart/assets/style.css">
    <link rel="stylesheet" href="/stylecart/assets/checkout.css">
</head>

<body>

<?php include("navbar.php"); ?>

<div class="checkout-container">

    <!-- LEFT: FORM -->
    <div class="checkout-form">
        <h2>Shipping Details</h2>

        <form action="place_order.php" method="POST">

            <input type="text" name="name" placeholder="Full Name" required>
            <input type="text" name="phone" placeholder="Phone Number" required>
            <input type="text" name="address" placeholder="Address" required>
            <input type="text" name="city" placeholder="City" required>
            <input type="text" name="pincode" placeholder="Pincode" required>

<h3>Payment Method</h3>

<div class="payment-options">
    <label>
        <input type="radio" name="payment" value="COD" required>
        Cash on Delivery
    </label>

    <label>
        <input type="radio" name="payment" value="UPI">
        UPI
    </label>

    <label>
        <input type="radio" name="payment" value="Card">
        Debit / Credit Card
    </label>
</div>

<button type="submit" class="place-order-btn">
    Place Order
</button>

        </form>
    </div>

    <!-- RIGHT: SUMMARY -->
    <div class="checkout-summary">

        <h2>Order Summary</h2>

        <?php
        foreach($_SESSION['cart'] as $id => $qty) {

            $query = "SELECT * FROM products WHERE id = $id";
            $result = mysqli_query($conn, $query);
            $product = mysqli_fetch_assoc($result);

            $subtotal = $product['price'] * $qty;
            $total += $subtotal;
        ?>

        <div class="summary-item">
            <p><?php echo $product['name']; ?> x <?php echo $qty; ?></p>
            <p>₹<?php echo $subtotal; ?></p>
        </div>

        <?php } ?>

        <hr>

        <h3>Total: ₹<?php echo $total; ?></h3>

    </div>

</div>

</body>
</html>

