<?php
session_start();
include "db.php";

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Simple check (you can make a users table later)
    if($username == "admin" && $password == "admin123"){
        $_SESSION['username'] = $username;
        header("Location: form.php");
    } else {
        $error = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Modern Education Society Wadia College of Engineering</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Login - MES Wadia College</h2>
    <?php if(isset($error)){ echo "<p class='error'>$error</p>"; } ?>
    <form method="post">
        <input type="text" name="username" placeholder="Username" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit" name="login">Login</button>
    </form>
</div>
</body>
</html>
