
<?php
session_start();
include 'db.php';

// Total Students
$date = date("Y-m-d"); // aaj ki date (2026-03-28 format)

$students = mysqli_query($conn, 
    "SELECT COUNT(*) as total 
     FROM attendance "
);

$student_count = mysqli_fetch_assoc($students)['total'];

// Total Complaints
$complaints = mysqli_query($conn, "SELECT COUNT(*) as total FROM complaints");
$complaint_count = mysqli_fetch_assoc($complaints)['total'];

// Meals Served
$meals = mysqli_query($conn, "SELECT COUNT(*) as total FROM food_records");
$meal_count = mysqli_fetch_assoc($meals)['total'];

// Total Approved Schools
$schools = mysqli_query($conn, "SELECT COUNT(*) as total FROM schools WHERE status='approved'");
$school_count = mysqli_fetch_assoc($schools)['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>

<style>
body {
}


/* Main Content */
.main {
    min-height: 80vh;
    display: flex;
    flex-direction: column;
    justify-content: center;   /* vertical center */
    align-items: center;       /* horizontal center */
    background: #ecf0f1;
    text-align: center;
}

.card {
    background: white;
    padding: 20px;
    margin: 10px;
    display: inline-block;
    width: 300px;
    text-align: center;
    border-radius: 10px;
    box-shadow: 0px 2px 5px rgba(0,0,0,0.2);
}
/* Navbar */
.navbar {
    background: linear-gradient(to right, #2c3e50, #2c3e50);
    color: white;
    padding: 15px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.profile {
    position: relative;
    cursor: pointer;
}

.profile img {
    width: 80px;
    height: 80px;
    border-radius: 50%;
}

.dropdown {
    display: none;
    position: absolute;
    right: 0;
    background: white;
    color: black;
    box-shadow: 0px 2px 10px rgba(0,0,0,0.2);
    border-radius: 5px;
    width: 140px;
}

.dropdown a {
    display: block;
    padding: 10px;
    text-decoration: none;
    color: black;
}

.dropdown a:hover {
    background: #eee;
}

.profile:hover .dropdown {
    display: block;
}

        /* Hero Section */
        .hero {
            height: 90vh;
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)),
                        url('bg.jpg');
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            text-align: center;
        }


        /* Footer */
        .footer {
            background: #2c3e50;
            color: white;
            text-align: center;
            padding: 15px;
        }

</style>
</head>

<body>
   <div class="navbar">
    <h3>Welcome</h3>

    <div class="profile">
        <img src="" alt="profile">
        <div class="dropdown">
            <a href="#"> Profile</a>
            <a href="admin_dashboard.php">Dashboard</a>
            <a href="admin_schools.php">Approve School</a>
            <a href="add_canteen_master.php">Food Attendance</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>
</div>


<div class="main">
    <h1>Admin Dashboard</h1>
<div>
        <a href="approved_schools.php">
        <div class="card">
            Total Schools<br>
            <h2><?php echo $school_count; ?></h2>
        </div>
    </a>

    <a href="attendance_report.php">
        <div class="card">
            Total Students<br>
            <h2><?php echo $student_count; ?></h2>
        </div>
    </a>

    <a href="a_admin_complaints.php">
        <div class="card">
            Complaints<br>
            <h2><?php echo $complaint_count; ?></h2>
        </div>
    </a>

    <a href="view_food.php">
        <div class="card">
            Meals Served<br>
            <h2><?php echo $meal_count; ?></h2>
        </div>
    </a>
</div>

</div>
    <!-- Footer -->
    <div class="footer">
        <p>© 2026 My Website | All Rights Reserved</p>
    </div>

</body>
</html>