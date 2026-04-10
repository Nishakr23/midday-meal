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

        /* Footer */
        .footer {
            background: #2c3e50;
            color: white;
            text-align: center;
            padding: 15px;
        }
        .meal_pic{
        background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)),
                        url('mid day meal.jpg');
                        height:300px;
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
    <div class="footer">
        <p>© 2026 My Website | All Rights Reserved</p>
    </div>

</body>
</html>