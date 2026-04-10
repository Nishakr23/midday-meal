<?php
session_start();
include 'db.php';

// Total Complaints
$complaints = mysqli_query($conn, "SELECT COUNT(*) as total FROM complaints ");
$complaint_count = mysqli_fetch_assoc($complaints)['total'];

// Meals Served
$meals = mysqli_query($conn, "SELECT COUNT(*) as total FROM food_records ");
$meal_count = mysqli_fetch_assoc($meals)['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Canteen Dashboard</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Icons -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

<style>
body {
    background-color: #f5f6fa;
}

/* Sidebar */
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

/* Cards */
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
        <h4 class="text-center">Canteen</h4>

        <a href="canteen_dashboard.php"><i class="fa fa-home"></i> Dashboard</a>
        <a href="add_food.php"><i class="fa fa-utensils"></i> Daily Food Entry</a>
        <a href="school_view_complaints.php"><i class="fa fa-exclamation-circle"></i> Complaints</a>
        <a href="logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a>
    </div>

    <!-- Main Content -->
    <div class="col-md-10 p-4">

        <!-- Top Bar -->
        <div class="d-flex justify-content-between mb-4">
            <h2>Canteen Dashboard</h2>
            <a href="logout.php" class="btn btn-danger">Logout</a>
        </div>

        <!-- Cards -->
        <div class="row g-4">

            <!-- Complaints -->
            <div class="col-md-4">
                <a href="school_view_complaints.php" style="text-decoration:none;">
                    <div class="card-box bg-danger text-center">
                        <h5>Received Complaints</h5>
                        <h2><?php echo $complaint_count; ?></h2>
                    </div>
                </a>
            </div>

            <!-- Meals -->
            <div class="col-md-4">
                <a href="view_food.php" style="text-decoration:none;">
                    <div class="card-box bg-success text-center">
                        <h5>Meals Served</h5>
                        <h2><?php echo $meal_count; ?></h2>
                    </div>
                </a>
            </div>

            <!-- Stock (Static for now) -->
            <div class="col-md-4">
                <a href="#" style="text-decoration:none;">
                    <div class="card-box bg-warning text-center">
                        <h5>Stock Used</h5>
                        <h2>--</h2>
                    </div>
                </a>
            </div>

        </div>

        <!-- Optional Table Section -->
        <div class="mt-5">
            <h4>Recent Activity</h4>

            <table class="table table-bordered mt-3">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Type</th>
                        <th>Details</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Meal</td>
                        <td>200 meals served today</td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>Complaint</td>
                        <td>Food quality issue reported</td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>

  </div>
</div>

</body>
</html>