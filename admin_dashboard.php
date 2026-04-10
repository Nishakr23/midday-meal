<?php
session_start();
include 'db.php';
// Total Complaints
$schools = mysqli_query($conn, "SELECT COUNT(*) as total FROM schools ");
$schools_count = mysqli_fetch_assoc($schools)['total'];

$canteen = mysqli_query($conn, "SELECT COUNT(*) as total FROM canteen ");
$canteen_count = mysqli_fetch_assoc($canteen)['total'];

$complaint = mysqli_query($conn, "SELECT COUNT(*) as total FROM complaints ");
$complaint_count = mysqli_fetch_assoc($complaint)['total'];

$result = mysqli_query($conn, "SELECT * FROM schools WHERE status='Pending'");

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Icons -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

  <style>
    body {
      background-color: #f5f6fa;
    }
    .sidebar {
      height: 100vh;
      background: #343a40;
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
      background: #495057;
      border-radius: 5px;
    }
    .card {
      border-radius: 10px;
    }
  </style>
</head>

<body>

<div class="container-fluid">
  <div class="row">

    <!-- Sidebar -->
    <div class="col-md-2 sidebar">
      <h4>Admin Panel</h4>

      <a href="#"><i class="fa fa-home"></i> Dashboard</a>

      <h6 class="mt-3">School</h6>
      <a href="admin_schools.php"><i class="fa fa-check"></i> Approve School</a>
      <a href="approved_schools.php"><i class="fa fa-school"></i> Approved Schools</a>

      <h6 class="mt-3">Canteen</h6>
      <a href="add_canteen_master.php"><i class="fa fa-utensils"></i> Canteen Registration</a>
      <a href="canteen_record.php"><i class="fa fa-list"></i> Registered Canteens</a>

      <h6 class="mt-3">Complaints</h6>
      <a href="a_admin_complaints.php"><i class="fa fa-exclamation"></i> Complaints</a>

      <h6 class="mt-3">Daily</h6>
      <a href="view_food.php"><i class="fa fa-chart-line"></i> Meals Served</a>
      <a href="attendance_report.php"><i class="fa fa-users"></i> Student Count</a>

      <h6 class="mt-3">Stock</h6>
      <a href="add_stock.php"><i class="fa fa-box"></i> Stock Given</a>
      <a href="report.php"><i class="fa fa-database"></i> Stock Record</a>

      <hr>
      <a href="logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a>
    </div>

    <!-- Main Content -->
    <div class="col-md-10 p-4">

      <!-- Top Bar -->
      <div class="d-flex justify-content-between mb-4">
        <h3>Dashboard</h3>
      </div>

      <!-- Cards -->
      <div class="row g-3">

        <div class="col-md-3">
          <div class="card bg-primary text-white p-3">
            <h5>Approved Schools</h5>
            <h2><?php echo $schools_count;?></h2>
          </div>
        </div>

        

        <div class="col-md-3">
          <div class="card bg-warning text-white p-3">
            <h5>Canteens</h5>
            <h2><?php echo $canteen_count;?></h2>
          </div>
        </div>

        <div class="col-md-3">
          <div class="card bg-danger text-white p-3">
            <h5>Complaints</h5>
            <h2><?php echo $complaint_count;?></h2>
          </div>
        </div>

      </div>

      <!-- Table Example -->
      <div class="mt-5">
        <h4>Pending School Approvals</h4>

        <table class="table table-bordered mt-3">
          <thead class="table-dark">
            <tr>
              <th>ID</th>
              <th>School Name</th>
              <th>Email</th>
              <th>Action</th>
            </tr>
          </thead>

          <tbody>
            
            <?php while($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
              <td><?php echo $row['school_name']; ?></td>
              <td><?php echo $row['email']; ?></td>
              <td>
                <a href="uploads/<?php echo $row['document']; ?>" target="_blank">View</a>
              </td>
              <td>
              <a href="approve.php?id=<?php echo $row['id']; ?>">
                <button class="btn btn-success btn-sm">Approve</button>
              </a> |
              <a href="reject.php?id=<?php echo $row['id']; ?>">
                <button class="btn btn-danger btn-sm">Reject</button>
              </a>
              </td>
            </tr>
            <?php } ?>
            
          </tbody>
        </table>
      </div>

    </div>

  </div>
</div>

</body>
</html>