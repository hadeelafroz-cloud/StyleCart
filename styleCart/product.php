
<?php
session_start();
include("db.php");

// Check if ID exists
if(!isset($_GET['id'])){
    echo "No product selected!";
    exit();
}

$id = $_GET['id'];

// Secure query (prepared statement)
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$product = $result->fetch_assoc();

if(!$product){
    echo "Product not found!";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo htmlspecialchars($product['name']); ?></title>
    <link rel="stylesheet" href="/stylecart/assets/style.css">
</head>

<body>

<!-- Navbar -->
<?php include("navbar.php"); ?>

<!-- Product Page -->
<div class="product-page">

    <!-- Left -->
    <div class="product-left">
        <img src="<?php echo htmlspecialchars($product['image']); ?>">
    </div>

    <!-- Right -->
    <div class="product-right">

        <a href="/stylecart/index.php" class="back-link">← Back to Shop</a>

        <p class="category">
            <?php echo htmlspecialchars($product['category']); ?>
        </p>

        <h1>
            <?php echo htmlspecialchars($product['name']); ?>
        </h1>

        <p class="price">
            ₹<?php echo htmlspecialchars($product['price']); ?>
        </p>

        <div class="rating">
            ⭐⭐⭐⭐☆ <span>(120 reviews)</span>
        </div>

        <p class="desc">
            <?php echo htmlspecialchars($product['description']); ?>
        </p>

        <form method="POST" action="add_to_cart.php">
    
    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">

    <div class="qty">
        <label>Quantity:</label>
        <input type="number" name="quantity" value="1" min="1">
    </div>

    <button type="submit" class="add-cart-btn">
        Add to Cart
    </button>

</form>

        <p class="stock">In Stock</p>

    </div>

</div>

</body>
</html>

