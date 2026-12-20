
<?php
include("db.php");

$order_id = $_GET['id'];

// Get order
$order_query = "SELECT * FROM orders WHERE id = $order_id";
$order_result = mysqli_query($conn, $order_query);
$order = mysqli_fetch_assoc($order_result);

// Get items
$items_query = "SELECT * FROM order_items WHERE order_id = $order_id";
$items_result = mysqli_query($conn, $items_query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Success</title>
    <link rel="stylesheet" href="/stylecart/assets/style.css">
    <link rel="stylesheet" href="/stylecart/assets/checkout.css">
</head>

<body>

<!-- Navbar -->
<?php include("navbar.php"); ?>

<div class="success-container">

    <h1>🎉 Order Placed Successfully!</h1>
    <p class="order-id">Order ID: #<?php echo $order_id; ?></p>

    <!-- Details -->
    <div class="order-details">
        <p><b>Name:</b> <?php echo $order['user_name']; ?></p>
        <p><b>Phone:</b> <?php echo $order['phone']; ?></p>
        <p><b>Address:</b> <?php echo $order['address']; ?>, <?php echo $order['city']; ?> - <?php echo $order['pincode']; ?></p>
        <p><b>Payment:</b> <?php echo $order['payment_method']; ?></p>
    </div>

    <!-- Items -->
    <div class="order-items">
        <h3>Items Ordered</h3>

        <?php while($item = mysqli_fetch_assoc($items_result)) { 

    $pid = $item['product_id'];
    $product_query = "SELECT name, image FROM products WHERE id = $pid";
    $product_result = mysqli_query($conn, $product_query);
    $product = mysqli_fetch_assoc($product_result);
?>

<div class="item">
    <div class="item-info">
        <p class="item-name"><?php echo $product['name']; ?></p>
        <p>Qty: <?php echo $item['quantity']; ?></p>
    </div>

    <p class="item-price">₹<?php echo $item['price']; ?></p>
</div>

<?php } ?>

    </div>

    <h2>Total Paid: ₹<?php echo $order['total']; ?></h2>

    <a href="index.php">
        <button class="checkout-btn">Continue Shopping</button>
    </a>

</div>

</body>
</html>

