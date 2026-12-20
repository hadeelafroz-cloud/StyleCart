<?php
session_start();
include("db.php");

if(!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo "Cart is empty!";
    exit();
}

// Get form data
$name = $_POST['name'];
$phone = $_POST['phone'];
$address = $_POST['address'];
$city = $_POST['city'];
$pincode = $_POST['pincode'];
$payment = $_POST['payment'];

$total = 0;

// Calculate total
foreach($_SESSION['cart'] as $id => $qty) {
    $query = "SELECT * FROM products WHERE id = $id";
    $result = mysqli_query($conn, $query);
    $product = mysqli_fetch_assoc($result);

    $total += $product['price'] * $qty;
}

// Insert into orders table
$order_query = "INSERT INTO orders (user_name, phone, address, city, pincode, payment_method, total)
VALUES ('$name', '$phone', '$address', '$city', '$pincode', '$payment', '$total')";

mysqli_query($conn, $order_query);

// Get order ID
$order_id = mysqli_insert_id($conn);

// Insert each item
foreach($_SESSION['cart'] as $id => $qty) {

    $query = "SELECT * FROM products WHERE id = $id";
    $result = mysqli_query($conn, $query);
    $product = mysqli_fetch_assoc($result);

    $price = $product['price'];

    $item_query = "INSERT INTO order_items (order_id, product_id, quantity, price)
    VALUES ('$order_id', '$id', '$qty', '$price')";

    mysqli_query($conn, $item_query);
}

// Clear cart
unset($_SESSION['cart']);

// Redirect
header("Location: order_success.php?id=$order_id");
exit();
?>

