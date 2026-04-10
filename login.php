<?php
session_start();
include 'db.php';

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password']; 
    $role = $_POST['role'];

    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password' AND role='$role'";

    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result) > 0){

        $row = mysqli_fetch_assoc($result);

        $_SESSION['id'] = $row['id'];
        $_SESSION['role'] = $row['role'];
        $_SESSION['school_id'] = $row['school_id'];

        // redirect based on role
        switch($role){
            case "admin":
                header("Location: admin_dashboard.php");
                break;

            case "schools":
                header("Location: school_dashboard.php");
                break;

            case "canteen":
                header("Location: canteen_dashboard.php");
                break;
        }
        exit();

    } else {
        $error = "Invalid Username, Password or Role!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>

        <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background-color: #f4f4f4;
        }
        .navbar {
            background: #2c3e50;
            padding: 15px 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar h1 {
            color: #fff;
        }

        .navbar ul {
            list-style: none;
            display: flex;
        }

        .navbar ul li {
            margin-left: 20px;
        }

        .navbar ul li a {
            color: white;
            text-decoration: none;
            font-size: 18px;
        }

        .navbar ul li a:hover {
            color: #1abc9c;
        }

        /* Hero Section */
        .hero {
            height: 90vh;
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)),
                        url('mid day meal.jpg');
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            text-align: center;
        }

        .hero h2 {
            font-size: 50px;
        }

        .hero p {
            margin: 20px 0;
            font-size: 20px;
        }

        .hero button {
            padding: 10px 20px;
            border: none;
            background: #1abc9c;
            color: white;
            font-size: 18px;
            cursor: pointer;
        }

        .hero button:hover {
            background: #16a085;
        }

        /* About Section */
        .about {
            padding: 50px;
            text-align: center;
            background: white;
        }

        .about h2 {
            margin-bottom: 20px;
        }

        .about p {
            max-width: 600px;
            margin: auto;
            line-height: 1.6;
        }

                       .footer {
    background: #1f2a30;
    color: #cfd8dc;
    padding: 40px 80px;
    font-family: Arial, sans-serif;
}

.footer-container {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
}

/* Left Section */
.footer-about h2 {
    color: #ffcc00;
    margin-bottom: 10px;
}

.footer-about p {
    max-width: 320px;
    font-size: 14px;
    color: #a8dadc;
}

/* Links */
.footer-links h3,
.footer-contact h3 {
    margin-bottom: 15px;
}

.footer-links a {
    display: block;
    color: #a8dadc;
    text-decoration: none;
    margin-bottom: 8px;
}

.footer-links a:hover {
    color: #ffffff;
}

/* Contact */
.footer-contact p {
    margin: 8px 0;
}

.footer-contact i {
    margin-right: 10px;
}

/* Social Icons */
.social-icons i {
    margin-right: 12px;
    font-size: 18px;
    cursor: pointer;
}

.social-icons i:hover {
    color: #ffffff;
}

/* Bottom */
.footer-bottom {
    text-align: center;
    border-top: 1px solid #444;
    margin-top: 30px;
    padding-top: 15px;
    font-size: 14px;
    color: #a8dadc;
}


    </style>
</head>

<body>

    <!-- Navbar -->
    <div class="navbar">
        <h1>Midday Meal</h1>
        <ul>
            <li><a href="dashboard.php">Home</a></li>
            <li><a href="school_register.php">Register</a></li>
            <li><a href="contact.php">Contact</a></li>
        </ul>
    </div>

    <!-- Hero Section -->
    <div class="hero">
        <div class="container">
    <h2>Login</h2>

    <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Username" style="width: 400px;padding:7px" required><br><br>

        <input type="password" name="password" placeholder="Password" style="width:400px ;padding:7px" required><br><br>

        <select name="role" style="width:400px; padding:7px" required>
            <option value="">Select Login Type</option>
            <option value="admin">Admin</option>
            <option value="schools">School</option>
            <option value="canteen">Canteen</option>
        </select><br><br>

        <button name="login">Login</button>
    </form>
</div>
    </div>



    <!-- Footer -->
    <footer class="footer">
    <div class="footer-container">

        <!-- Project Info -->
        <div class="footer-about">
            <h2>Midday Meal Tracking System</h2>
            <p>
                A web-based platform to manage and monitor school midday meals,
                track food stock, handle complaints, and ensure transparency 
                with real-time data and secure access.
            </p>
        </div>

        <!-- Quick Links -->
        <div class="footer-links">
            <h3>Quick Links</h3>
            <a href="dashboard.php">Home</a>
            <a href="about.php">About</a>
            <a href="login.php">Login</a>
            <a href="school_register.php">School Registeration</a>
        </div>

        <!-- Contact -->
        <div class="footer-contact">
            <h3>Contact</h3>
            <p><i class="fas fa-envelope"></i> support@middaymeal.com</p>
            <p><i class="fas fa-phone"></i> +91 5678987657</p>

            <div class="social-icons">
                <i class="fab fa-facebook"></i>
                <i class="fab fa-instagram"></i>
                <i class="fab fa-whatsapp"></i>
            </div>
        </div>

    </div>

    <!-- Bottom -->
    <div class="footer-bottom">
        © 2026 Midday Meal Tracking System | All Rights Reserved
        <br>
        <small>
            Developed for academic purpose | Data maintained by Government Supervisor, School & Canteen Authorities
        </small>
    </div>

</footer>

</body>
</html>