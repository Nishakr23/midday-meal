<?php
session_start();
include 'db.php';

$date = date("Y-m-d");

// Total Students
$students = mysqli_query($conn, "SELECT COUNT(*) as total FROM students ");
$student_count = mysqli_fetch_assoc($students)['total'];

// Total Complaints
$complaints = mysqli_query($conn, "SELECT COUNT(*) as total FROM complaints ");
$complaint_count = mysqli_fetch_assoc($complaints)['total'];

// Meals Served
$meals = mysqli_query($conn, "SELECT COUNT(*) as total FROM food_records ");
$meal_count = mysqli_fetch_assoc($meals)['total'];

// Attendance
$attendance = mysqli_query($conn, 
    "SELECT COUNT(*) as total 
     FROM attendance 
     WHERE date='$date' AND status='Present'"
);
$attendance_count = mysqli_fetch_assoc($attendance)['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>School Dashboard</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Icons -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

<style>
body {
    background-color: #f5f6fa;
}

.sidebar {
    height: 100vh;
    background: #2c3e50;
    color: white;
    padding: 20px;
}

.sidebar a {
    color: white;
    text-decoration: none;
    display: block;
    padding: 10px;
    margin-bottom: 5px;
}

.sidebar a:hover {
    background: #1abc9c;
    border-radius: 5px;
}

.card-box {
    border-radius: 10px;
    padding: 20px;
    color: white;
}
</style>
</head>

<body>

<div class="container-fluid">
  <div class="row">

    <!-- Sidebar -->
    <div class="col-md-2 sidebar">
        <h4 class="text-center">School</h4>

        <a href="school_dashboard.php"><i class="fa fa-home"></i> Dashboard</a>

        <h6 class="mt-3">Students</h6>
        <a href="add_student.php"><i class="fa fa-user-plus"></i> Add Students</a>
        <a href="view_students.php"><i class="fa fa-check"></i> Registered Students</a>

        <h6 class="mt-3">Canteen</h6>
        <a href="attendance.php"><i class="fa fa-user-plus"></i>Food Attendance</a>
        <a href="attendance_report.php"><i class="fa fa-clipboard-check"></i>Food Attendance Records</a>
        <a href="view_food.php"><i class="fa fa-utensils"></i> View Meals</a>
        
        <h6 class="mt-3">Complaints</h6>
        <a href="a_school_complain.php"><i class="fa fa-exclamation-circle"></i>Add Complaint</a>
        <a href="school_view_complaints.php"><i class="fa fa-exclamation-circle"></i>View All Complaint</a>
        <hr>
        <a href="logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a>
    </div>

    <!-- Main Content -->
    <div class="col-md-10 p-4">

        <!-- Top -->
        <div class="d-flex justify-content-between mb-4">
            <h2>School Dashboard</h2>
        </div>

        <!-- Cards -->
        <div class="row g-4">

            <!-- Students -->
            <div class="col-md-3">
                <a href="view_students.php" style="text-decoration:none;">
                    <div class="card-box bg-primary text-center">
                        <h5>Total Students</h5>
                        <h2><?php echo $student_count; ?></h2>
                    </div>
                </a>
            </div>

            <!-- Complaints -->
            <div class="col-md-3">
                <a href="school_view_complaints.php" style="text-decoration:none;">
                    <div class="card-box bg-danger text-center">
                        <h5>Complaints</h5>
                        <h2><?php echo $complaint_count; ?></h2>
                    </div>
                </a>
            </div>

            <!-- Meals -->
            <div class="col-md-3">
                <a href="view_food.php" style="text-decoration:none;">
                    <div class="card-box bg-success text-center">
                        <h5>Meals Served</h5>
                        <h2><?php echo $meal_count; ?></h2>
                    </div>
                </a>
            </div>

            <!-- Attendance -->
            <div class="col-md-3">
                <a href="attendance_report.php" style="text-decoration:none;">
                    <div class="card-box bg-warning text-center">
                        <h5>Today's Attendance</h5>
                        <h2><?php echo $attendance_count; ?></h2>
                    </div>
                </a>
            </div>

        </div>

       

    </div>

  </div>
</div>

</body>
</html>