<?php
session_start();
include("db.php");

// Get all orders (latest first)
$order_query = "SELECT * FROM orders ORDER BY id DESC";
$order_result = mysqli_query($conn, $order_query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Orders</title>
    <link rel="stylesheet" href="/stylecart/assets/style.css">

    <style>
    .orders-container {
        max-width: 900px;
        margin: 60px auto;
    }

    .orders-container h2 {
        margin-bottom: 30px;
        color: #2563eb;
    }

    .order-card {
        background: #fff;
        border-radius: 15px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0px 6px 18px rgba(0,0,0,0.08);
        border-left: 5px solid #2563eb;
    }

    /* HEADER FIXED */
    .order-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        cursor: pointer;
    }

    .order-left p {
        margin: 3px 0;
    }

    .order-right {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .order-total {
        font-weight: bold;
        color: #2563eb;
        text-align: right;
    }

    .payment {
        font-size: 13px;
        color: gray;
        text-align: right;
    }

    /* ARROW CLEAN */
    .toggle-icon {
        font-size: 16px;
        color: #2563eb;
        transition: transform 0.3s;
    }

    /* ITEMS */
    .order-items {
        display: none;
        margin-top: 15px;
        border-top: 1px solid #eee;
        padding-top: 10px;
    }

    .item {
        display: grid;
        grid-template-columns: 1fr 80px 100px;
        padding: 10px 0;
        border-bottom: 1px solid #f1f1f1;
        align-items: center;
    }

    .item:last-child {
        border-bottom: none;
    }

    .item-name {
        font-weight: 500;
    }

    .item-qty {
        text-align: center;
    }

    .item-price {
        text-align: right;
        color: #2563eb;
        font-weight: bold;
    }
    </style>

</head>

<body>

<?php include("navbar.php"); ?>

<div class="orders-container">

<h2>My Orders 📦</h2>

<?php while($order = mysqli_fetch_assoc($order_result)) { ?>

<div class="order-card">

    <!-- HEADER -->
    <div class="order-header toggle-btn">

        <div class="order-left">
            <p><b>Order ID:</b> #<?php echo $order['id']; ?></p>
            <p><b>Date:</b> <?php echo $order['created_at']; ?></p>
        </div>

        <div class="order-right">

    <div>
        <p class="order-total">₹<?php echo $order['total']; ?></p>
        <p class="payment"><?php echo $order['payment_method']; ?></p>

        <!-- ✅ ADD STATUS HERE -->
        <p class="status <?php echo strtolower($order['status']); ?>">
            <?php echo $order['status']; ?>
        </p>
    </div>

    <span class="toggle-icon">⌄</span>

</div>

    </div>

    <!-- ITEMS -->
    <div class="order-items">

    <?php
    $oid = $order['id'];
    $items_query = "SELECT * FROM order_items WHERE order_id = $oid";
    $items_result = mysqli_query($conn, $items_query);

    while($item = mysqli_fetch_assoc($items_result)) {

        $pid = $item['product_id'];
        $product_query = "SELECT name FROM products WHERE id = $pid";
        $product_result = mysqli_query($conn, $product_query);
        $product = mysqli_fetch_assoc($product_result);
    ?>

        <div class="item">
            <p class="item-name"><?php echo $product['name']; ?></p>
            <p class="item-qty">Qty: <?php echo $item['quantity']; ?></p>
            <p class="item-price">₹<?php echo $item['price']; ?></p>
        </div>

    <?php } ?>

    </div>

</div>

<?php } ?>

</div>

<!-- JS FIXED -->
<script>
document.querySelectorAll(".toggle-btn").forEach(btn => {
    btn.addEventListener("click", () => {
        const items = btn.nextElementSibling;
        const icon = btn.querySelector(".toggle-icon");

        if(items.style.display === "block") {
            items.style.display = "none";
            icon.style.transform = "rotate(0deg)";
        } else {
            items.style.display = "block";
            icon.style.transform = "rotate(180deg)";
        }
    });
});
</script>

</body>
</html>

