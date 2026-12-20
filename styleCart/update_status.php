
<?php
include("db.php");

$order_id = $_POST['order_id'];
$status = $_POST['status'];

$query = "UPDATE orders SET status='$status' WHERE id=$order_id";
mysqli_query($conn, $query);

header("Location: admin.php");
?>

