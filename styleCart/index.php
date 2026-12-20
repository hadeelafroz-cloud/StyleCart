<?php
session_start();
include("db.php");

$query = "SELECT * FROM products LIMIT 4";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>StyleCart</title>
    <link rel="stylesheet" href="/stylecart/assets/style.css?v=8">
    <link rel="stylesheet" href="/stylecart/assets/footer.css?v=1">
</head>

<body>

<!-- Navbar -->
<?php include("navbar.php"); ?>

<!-- HERO -->
<div class="hero">
    <div class="hero-content">
        <h1>Style That Defines You</h1>
        <p>Discover the latest trends in fashion</p>
        <a href="#" class="shop-btn">Shop Now</a>
    </div>
</div>

<!-- CATEGORIES -->
<div class="categories-section">
    <h2>Shop by Category</h2>

    <div class="category-container">
        <a href="#" class="category-card" style="background-image: url('/stylecart/includes/men.jpg');">
            <span>Men</span>
        </a>

        <a href="#" class="category-card" style="background-image: url('/stylecart/includes/women.jpg');">
            <span>Women</span>
        </a>

        <a href="#" class="category-card" style="background-image: url('/stylecart/includes/kids.jpg');">
            <span>Kids</span>
        </a>

        <a href="#" class="category-card" style="background-image: url('/stylecart/includes/accessories.jpg');">
            <span>Accessories</span>
        </a>
    </div>
</div>

<!-- FEATURED -->
<div class="section-header">
    <h2>Featured Products</h2>
</div>

<div class="products-container">
<?php while($row = mysqli_fetch_assoc($result)) { ?>

    <a href="product.php?id=<?php echo $row['id']; ?>" class="product-link">
        <div class="product-card">

            <div class="product-img">
                <img src="<?php echo $row['image']; ?>">

                <!-- Overlay -->
                <div class="product-overlay">
                    <span>View</span>
                </div>
            </div>

            <div class="product-info">
                <p class="category"><?php echo ucfirst($row['category']); ?></p>
                <h3><?php echo $row['name']; ?></h3>
                <p class="price">₹<?php echo $row['price']; ?></p>
            </div>

        </div>
    </a>

<?php } ?>
</div>

<!-- FOOTER -->
<?php include("footer.php"); ?>

</body>
</html>

