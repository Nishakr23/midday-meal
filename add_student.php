<?php
session_start();
include 'db.php';


if(isset($_POST['add'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];
    $password = md5($_POST['password']);

    $sql = "INSERT INTO students(name,email,password,course)
            VALUES('$name','$email','$password','$course')";

    if(mysqli_query($conn,$sql)){
        echo "Student Added!";
    } else {
        echo "Error!";
    }
}
?>

<link rel="stylesheet" href="style.css">

<div class="container">
    <h2>Add Student</h2>

    <form method="POST">
        <input type="text" name="name" placeholder="Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="course" placeholder="Course" required>
        <input type="password" name="password" placeholder="Password" required>
        <button name="add">Add</button>
    </form>
    <br>
    <a href="school_dashboard.php">Back</a>
</div>