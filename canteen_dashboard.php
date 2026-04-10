<?php
session_start();
include 'db.php';
// Total Complaints
$complaints = mysqli_query($conn, "SELECT COUNT(*) as total FROM complaints ");
$complaint_count = mysqli_fetch_assoc($complaints)['total'];

// Meals Served
$meals = mysqli_query($conn, "SELECT COUNT(*) as total FROM food_records ");
$meal_count = mysqli_fetch_assoc($meals)['total'];

$query = "SELECT complaints.*, schools.school_name 
          FROM complaints
          LEFT JOIN schools ON schools.id = complaints.school_id";
$result = mysqli_query($conn,$query);

$school_id = 1;
if(isset($_POST['submit'])){
    $date = $_POST['date'];
    $menu = $_POST['menu'];
    $type = $_POST['menu_type'];
    $qty = $_POST['quantity'];

    mysqli_query($conn, "INSERT INTO food_records (school_id, meal_date, food_menu, menu_type, quantity)
                         VALUES ('$school_id','$date','$menu','$type','$qty')");

    echo "Food record sent!";
}

if(isset($_POST['add'])){
    $items = $_POST['item'];
    $qty = $_POST['qty'];
    $date = $_POST['date'];


        mysqli_query($conn, "INSERT INTO usage_stock(school_id, item_name, quantity_used, used_date)
                                 VALUES('$school_id','$items','$qty','$date')");
        echo "Stock record sent!";
        }
    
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
    .sidebar {
      height: 115vh;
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
      <h4>Canteen Panel</h4>

      <a href="#"><i class="fa fa-home"></i> Dashboard</a>

      <h6 class="mt-3">Operations</h6>
      <a href="complaint_record.php"><i class="fa fa-exclamation-circle"></i> All Complaints</a>

      <a href="view_food.php"><i class="fa fa-utensils"></i> Meals Served</a>
      <a href="report.php"><i class="fa fa-box"></i> Daily Stock Usage</a>

      <hr>
      <a href="logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a>
    </div>

    <!-- Main Content -->
    <div class="col-md-10 p-4">

      <!-- Top -->
      <div class="d-flex justify-content-between mb-4">
        <h3>Canteen Dashboard</h3>
      </div>

      <!-- Cards -->
      <div class="row g-3">

        <div class="col-md-4">
          <div class="card bg-danger text-white p-3">
            <h5>Received Complaints</h5>
            <h2><?php echo $complaint_count; ?></h2>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card bg-success text-white p-3">
            <h5>Meals Served</h5>
            <h2><?php echo $meal_count; ?></h2>
          </div>
        </div>


      </div>


      <!-- Complaints Table -->
      <div class="mt-5">
        <h4>Received Complaints</h4>

        <table class="table table-bordered mt-3">
          <thead class="table-dark">
            <tr>
              <th>School name</th>
              <th>Message</th>
              <th>Image</th>
              <th>Action</th>
            </tr>
          </thead>

          <tbody>
              <?php while($row = mysqli_fetch_assoc($result)){ ?>
              <tr>
              <td><?php echo $row['school_name']; ?></td>
              <td><?php echo $row['message']; ?></td>
              <td><a href="uploads/<?php echo $row['image']; ?>" target="_blank">View</a></td>
              <td><a href="canteen_replay.php?id=<?php echo $row['id']; ?>">Verify</a></td>
              </tr>
              <?php } ?>
          </tbody>
        </table>
      </div>

      <!-- Meals Section -->
      <div class="mt-5">
        <h4>Meals Served</h4>

        <form method="POST" class="row g-3">
          <div class="col-md-4">
            <input type="date" name="date" class="form-control" required>
          </div>

          <div class="col-md-4">
            <input type="number" name="quantity" class="form-control" placeholder="Enter Meal Count" required>
          </div>

          <div class="col-md-4">
            <input type="text" name="menu_type" class="form-control" placeholder="Menu Type" required>
          </div>

          <div class="col-md-4">
            <input type="text" name="menu" class="form-control" placeholder="Menu" required>
          </div>

          <div class="col-md-4">
            <button type="submit" name="submit" class="btn btn-success">Submit</button>
          </div>
        </form>
      </div>

      <!-- Stock Usage -->
      <div class="mt-5">
        <h4>Daily Stock Usage</h4>

        <form method="POST" class="row g-3">
          <div class="col-md-3">
            <input type="text" name="item" class="form-control" placeholder="Item Name" required>
          </div>

          <div class="col-md-3">
            <input type="number" name="qty" class="form-control" placeholder="Quantity Used" required>
          </div>

          <div class="col-md-3">
            <input type="date" name="date" class="form-control" required>
          </div>

          <div class="col-md-3">
            <button name="add" type="submit" class="btn btn-warning">Submit</button>
          </div>
        </form>
      </div>

    </div>

  </div>
</div>

</body>
</html>