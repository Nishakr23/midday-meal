<!DOCTYPE html>
<html>
<head>
    <title>Contact Page</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
        }

        .container {
            width: 100%;
            border: 1px solid #2c3e50;
            background-color: #fff;

        }

        .header {
            background-color: #2c3e50;
            color: white;
            padding: 10px;
            padding-left:50px;
            font-weight: bold;
        }

        .content {
            padding: 50px;
        }

        .row {
            display: flex;
            justify-content: space-between;
        }

        .col {
            width: 48%;
        }

        h3 {
            text-decoration: underline;
            font-size: 16px;
        }

        p {
            margin: 5px 0;
            font-size: 14px;
        }

        .section {
            margin-top: 20px;
        }
        
        .navbar {
            background: #2c3e50;
            padding: 5px 50px;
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
        .meal_pic{
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)),
                        url('mid day meal.jpg');
                        height:400px;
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
            <li><a href="about.php">About</a></li>
            <li><a href="contact.php">Contact</a></li>
        </ul>
    </div>

<div class="meal_pic">
</div>

<div class="container">
    
    <div class="header">Contact</div>

    <div class="content">

        <div class="row">
            
            <div class="col">
                <h3>Directorate (Nodal Officer - PM POSHAN)</h3>
                <p><b>Postal Address:</b> Delhi, India-171001</p>
                <p><b>Phone No:</b> 01772806044, 01772811044</p>
                <p><b>Email Address:</b> govindia@gmail.com</p>
            </div>

            <!-- <div class="col">
                <h3>National Informatics Centre</h3>
                <p><b>Postal Address:</b> Armsdale Building, Himachal Pradesh Secretariat-171002</p>
                <p><b>Phone No:</b> 01772659939</p>
                <p><b>Email Address:</b> support-mdm-hp@supportgov.in</p>
            </div> -->

        </div>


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