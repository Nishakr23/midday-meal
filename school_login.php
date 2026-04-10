<?php
session_start();
include 'db.php';

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM schools WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result) > 0){
        $row = mysqli_fetch_assoc($result);

        $_SESSION['school'] = $row['school_name'];

        header("Location: schooldashboard.php");
    } else {
        $error = "Invalid Admin Login!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div>
<img class="bg" src="bg.jpg">
<div class="meal">
<br><br><h1>School</h1>
</div>
<div class="container" >
    <h2>School Login</h2>


    <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Username" style="width: 378px" required>
        <input type="password" name="password" placeholder="Password" style="width: 378px" required>
        <button name="login" >Login</button>
        <a href="student_login.php">Student Login</a>
    </form>
</div>
</div>

</body>
</html>