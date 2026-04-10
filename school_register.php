<?php
include 'db.php';

if(isset($_POST['register'])){
    $name = $_POST['school_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    // File Upload
    $file = $_FILES['document']['name'];
    move_uploaded_file($_FILES['document']['tmp_name'], "uploads/".$file);

    $query = "INSERT INTO schools (school_name, email, phone, address, document)
              VALUES ('$name','$email','$phone','$address','$file')";

    if(mysqli_query($conn, $query)){
        echo "Registration Sent!";
    } else {
        echo mysqli_error($conn);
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
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)),
                        url('mid day meal.jpg');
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
<link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Navbar -->
    <div class="navbar">
        <h1>Midday Meal</h1>
        <ul>
            <li><a href="dashboard.php">Home</a></li>
            <li><a href="school_register.php">Register</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="contact.php">Contact</a></li>
        </ul>
    </div>
<div class="container" >
<h2>School Registration</h2>
<br>
<form  method="POST" enctype="multipart/form-data">
School Name: <input type="text" name="school_name" placeholder="Enter Your School Name" required><br><br>
Email: <input type="email" name="email" placeholder="Enter School Email" required><br><br>
Phone: <input type="text" name="phone" placeholder="Enter School Phone No." required><br><br>
Address: <textarea name="address"></textarea><br><br>
Upload Document: <input type="file" name="document"><br><br>

<button name="register">Register</button>
</form>
<a href="dashboard.php">Back</a>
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