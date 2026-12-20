<div class="navbar">
    <div class="logo"><b>StyleCart</b></div>

    <div class="nav-links">
        <a href="/stylecart/index.php">Home</a>
        <a href="#">Products</a>
        <a href="#">Categories</a>
        <a href="#">Contact</a>
    </div>

    <div class="nav-right">
        <?php
$count = 0;
if(isset($_SESSION['cart'])) {
    foreach($_SESSION['cart'] as $qty) {
        $count += $qty;
    }
}
?>

<a href="cart.php">🛒 (<?php echo $count; ?>)</a>

        <?php if(isset($_SESSION['user_name'])) { ?>
            <div class="dropdown">
                <button class="dropbtn">
                    <?php echo $_SESSION['user_name']; ?> ▼
                </button>
                <div class="dropdown-content">
                    <a href="my_orders.php">My Orders</a>
                    <a href="/stylecart/logout.php">Logout</a>
                </div>
            </div>
        <?php } else { ?>
            <a href="/stylecart/login.php">Login</a>
        <?php } ?>
    </div>
</div>
