<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: login.php");
}

include "db.php";

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $course = $_POST['course'];

    // Handle image upload
    $image = $_FILES['image']['name'];
    $target = "uploads/".basename($image);

    if(move_uploaded_file($_FILES['image']['tmp_name'], $target)){
        $sql = "INSERT INTO students (name,email,phone,course,image) VALUES ('$name','$email','$phone','$course','$image')";
        $conn->query($sql);
        $msg = "Student record added successfully!";
    } else {
        $error = "Failed to upload image.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Form - MES Wadia College</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Student Registration Form</h2>
    <?php if(isset($msg)){ echo "<p class='success'>$msg</p>"; } ?>
    <?php if(isset($error)){ echo "<p class='error'>$error</p>"; } ?>
    <form method="post" enctype="multipart/form-data">
        <input type="text" name="name" placeholder="Student Name" required><br>
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="text" name="phone" placeholder="Phone" required><br>
        <input type="text" name="course" placeholder="Course" required><br>
        <input type="file" name="image" required><br>
        <button type="submit" name="submit">Submit</button>
    </form>
    <a href="display.php">View All Students</a>
</div>
</body>
</html>
