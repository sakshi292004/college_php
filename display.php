<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: login.php");
}

include "db.php";

$result = $conn->query("SELECT * FROM students");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Students List - MES Wadia College</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Students List - MES Wadia College</h2>
    <a href="form.php">Add New Student</a>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Course</th>
            <th>Image</th>
        </tr>
        <?php while($row = $result->fetch_assoc()){ ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td><?php echo $row['phone']; ?></td>
            <td><?php echo $row['course']; ?></td>
            <td><img src="uploads/<?php echo $row['image']; ?>" width="100"></td>
        </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>
