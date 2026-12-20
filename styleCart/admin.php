
<?php
session_start();
include("db.php");

// (Optional later) check admin login

$order_query = "SELECT * FROM orders ORDER BY id DESC";
$order_result = mysqli_query($conn, $order_query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    <link rel="stylesheet" href="/stylecart/assets/style.css">

    <style>
    .admin-container {
        max-width: 1000px;
        margin: 60px auto;
    }

    h2 {
        margin-bottom: 30px;
        color: #2563eb;
    }

    .admin-card {
        background: #fff;
        padding: 20px;
        border-radius: 12px;
        margin-bottom: 20px;
        box-shadow: 0px 5px 15px rgba(0,0,0,0.08);
        border-left: 5px solid #2563eb;
    }

    .admin-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .status {
        padding: 5px 10px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 500;
    }

    .pending {
        background: #facc15;
        color: #000;
    }

    .delivered {
        background: #22c55e;
        color: #fff;
    }

    select {
        padding: 5px;
        margin-top: 10px;
    }

    button {
        padding: 6px 12px;
        background: #2563eb;
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }

    button:hover {
        background: #1e40af;
    }
    </style>

</head>

<body>

<?php include("navbar.php"); ?>

<div class="admin-container">

<h2>Admin Panel ⚙️</h2>

<a href="add_product.php" style="color:#2563eb; font-weight:bold;">
    ➕ Add Product
</a>

<?php while($order = mysqli_fetch_assoc($order_result)) { ?>

<div class="admin-card">

    <div class="admin-header">
        <div>
            <p><b>Order ID:</b> #<?php echo $order['id']; ?></p>
            <p><b>Total:</b> ₹<?php echo $order['total']; ?></p>
        </div>

        <div>
            <span class="status <?php echo strtolower($order['status']); ?>">
                <?php echo $order['status']; ?>
            </span>
        </div>
    </div>

    <!-- Change Status -->
    <form action="update_status.php" method="POST">
        <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">

        <select name="status">
            <option value="Pending">Pending</option>
            <option value="Delivered">Delivered</option>
        </select>

        <button type="submit">Update</button>
    </form>

</div>

<?php } ?>

</div>

</body>
</html>

