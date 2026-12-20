
<?php
session_start();
include("db.php");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Your Cart</title>
    <link rel="stylesheet" href="/stylecart/assets/cart.css">
    <link rel="stylesheet" href="/stylecart/assets/style.css?v=7">
</head>

<body>

<!-- Navbar -->
<?php include("navbar.php"); ?>

<div class="cart-container">

    <h2>Your Shopping Cart 🛒</h2>

<?php
if(!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo "<p class='empty-cart'>Your cart is empty 😢</p>";
    exit();
}

$total = 0;
?>

<div class="cart-items">

<?php
foreach($_SESSION['cart'] as $id => $qty) {

    $query = "SELECT * FROM products WHERE id = $id";
    $result = mysqli_query($conn, $query);
    $product = mysqli_fetch_assoc($result);

    $subtotal = $product['price'] * $qty;
    $total += $subtotal;
?>

<div class="cart-card">

    <img src="<?php echo $product['image']; ?>">

    <div class="cart-info">
        <h3><?php echo $product['name']; ?></h3>
        <p>₹<?php echo $product['price']; ?></p>

        <!-- UPDATE + REMOVE FORM -->
        <form method="POST" action="update_cart.php" class="cart-actions">
            
            <input type="hidden" name="product_id" value="<?php echo $id; ?>">

            <div class="qty-box">
    <button type="button" class="qty-btn minus">-</button>

    <input type="number" name="quantity" value="<?php echo $qty; ?>" min="1" class="qty-input">

    <button type="button" class="qty-btn plus">+</button>
</div>

            <button type="submit" name="action" value="update" class="update-btn">
                Update
            </button>

            <button type="submit" name="action" value="remove" class="remove-btn">
                Remove
            </button>

        </form>

        <p class="subtotal">Subtotal: ₹<?php echo $subtotal; ?></p>
    </div>

</div>

<?php } ?>

</div>

<!-- Total Section -->
<div class="cart-summary">
    <h3>Total: ₹<?php echo $total; ?></h3>
    <a href="checkout.php">
    <button class="checkout-btn">Proceed to Checkout</button>
</a>
</div>

</div>

<script>
document.querySelectorAll(".cart-card").forEach(card => {
    const input = card.querySelector(".qty-input");
    const plus = card.querySelector(".plus");
    const minus = card.querySelector(".minus");

    plus.addEventListener("click", () => {
        input.value = parseInt(input.value) + 1;
    });

    minus.addEventListener("click", () => {
        if(input.value > 1){
            input.value = parseInt(input.value) - 1;
        }
    });
});
</script>

</body>
</html>

