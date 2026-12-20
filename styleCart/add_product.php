
<?php
session_start();
include("db.php");

if(isset($_POST['add'])) {

    $name = $_POST['name'];
    $price = $_POST['price'];
    $image = $_POST['image'];
    $desc = $_POST['description'];
    $category = $_POST['category'];

    $query = "INSERT INTO products (name, price, image, description, category)
              VALUES ('$name', '$price', '$image', '$desc', '$category')";

    mysqli_query($conn, $query);

    header("Location: admin.php?success=1");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
    <link rel="stylesheet" href="/stylecart/assets/style.css?v=9">
</head>

<body>

<?php include("navbar.php"); ?>

<div class="add-container">

    <h2>Add New Product 📦</h2>

    <form method="POST">

        <input type="text" name="name" placeholder="Product Name" required>

        <input type="number" name="price" placeholder="Price" required>

        <input type="text" name="image" placeholder="Image Path (/stylecart/includes/img.jpg)" required>

        <select name="category" required>
            <option value="">Select Category</option>
            <option value="men">Men</option>
            <option value="women">Women</option>
            <option value="kids">Kids</option>
            <option value="accessories">Accessories</option>
        </select>

        <textarea name="description" placeholder="Description"></textarea>

        <button type="submit" name="add" class="add-btn">
            ➕ Add Product
        </button>

    </form>

</div>

</body>
</html>

