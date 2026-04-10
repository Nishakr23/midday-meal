<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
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
            <li><a href="about.php">About</a></li>
            <li><a href="contact.php">Contact</a></li>
        </ul>
    </div>

    <!-- Hero Section -->
    <div class="hero">
        <div>
            <h2>Welcome to Midday Meal Website</h2>
            <p></p>
            <a href="login.php"><button>Login</button></a>
        </div>
    </div>

    <!-- About Section -->
    <div class="about">
        <h2>About Us</h2>
        <p>
            The "Midday Meal Scheme" in India is one of the largest school feeding programs in the world. It was launched to improve the nutritional status of children and to encourage school attendance among students from economically weaker sections.

This scheme provides free, cooked meals to children studying in government and government-aided schools, usually from classes 1 to 8. The main aim is to reduce hunger, support healthy growth, and increase enrollment, attendance, and retention rates in schools.

The meals typically include essential nutrients such as rice, pulses, vegetables, and sometimes milk or eggs, depending on the state. The menu is designed to meet a significant portion of a child’s daily nutritional requirements, helping to combat malnutrition.

Apart from health benefits, the scheme also promotes social equality. Children from different backgrounds sit together and share meals, which helps reduce caste and social discrimination.

Overall, the Midday Meal Scheme plays an important role in improving education, health, and social harmony in India, making it a vital initiative for the country’s development.

        </p>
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

<!-- code is completed -->
</body>
</html>