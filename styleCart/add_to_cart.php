
<?php
session_start();

if(isset($_POST['product_id'])) {

    $id = $_POST['product_id'];
    $qty = $_POST['quantity'];

    // If cart doesn't exist → create it
    if(!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // If product already in cart → increase quantity
    if(isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id] += $qty;
    } else {
        $_SESSION['cart'][$id] = $qty;
    }

    // Redirect back
    header("Location: product.php?id=$id");
    exit();
}
?>

