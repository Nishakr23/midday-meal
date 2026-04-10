<?php
session_start();
include 'db.php';

if(isset($_POST['add'])){
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

        // Insert into canteen table
        $sql = "INSERT INTO canteen(username,email,password)
                VALUES('$username','$email','$password')";

        if(mysqli_query($conn,$sql)){

            echo "✅ Added Successfully!";
        } else {
            echo "❌ Error!";
        }
    }
?>

<link rel="stylesheet" href="style.css">

<div class="container">
    <h2>Add Canteen Master</h2>

    <form method="POST">
        <input type="text" name="username" placeholder="Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button name="add">Add</button>
    </form>
    <a href="admin_dashboard.php">Back</a>
</div>