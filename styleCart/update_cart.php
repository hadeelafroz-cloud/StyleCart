
<?php
session_start();

if(isset($_POST['action'])) {

    $id = $_POST['product_id'];

    // REMOVE ITEM
    if($_POST['action'] == "remove") {
        unset($_SESSION['cart'][$id]);
    }

    // UPDATE QUANTITY
    if($_POST['action'] == "update") {
        $qty = $_POST['quantity'];

        if($qty <= 0) {
            unset($_SESSION['cart'][$id]);
        } else {
            $_SESSION['cart'][$id] = $qty;
        }
    }
}

header("Location: cart.php");
exit();
?>

