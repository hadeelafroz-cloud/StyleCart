<?php
include("db.php");

if(isset($_POST['register'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "INSERT INTO users (name, email, password) 
              VALUES ('$name', '$email', '$password')";

    mysqli_query($conn, $query);

    echo "Registered Successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title> StyleCart </title>
    <link rel="stylesheet" href="/stylecart/assets/forms.css?v=1">
</head>

<body>

<div class="form-container">
    <h2>Register</h2>

    <form method="POST">
        <input type="text" name="name" placeholder="Enter Name" required>
        <input type="email" name="email" placeholder="Enter Email" required>
        <input type="password" name="password" placeholder="Enter Password" required>

        <button type="submit" name="register">Register</button>
    </form>

    <p>Already have an account? <a href="login.php">Login</a></p>
</div>

</body>
</html>

