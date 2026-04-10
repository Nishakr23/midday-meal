<?php
include 'db.php';

if(isset($_POST['add'])){
    $item_name = $_POST['item_name'];
    $school = $_POST['school_name'];
    $qty = $_POST['quantity'];
    $date = $_POST['date'];

    mysqli_query($conn, "INSERT INTO stock(item_name, school_name, quantity, added_date)
                         VALUES('$item_name','$school','$qty','$date')");

    echo "Stock Added!";
}
?>

<link rel="stylesheet" href="style.css">
<div class="container" >
<h2>Add Daily Stock</h2>

<form method="POST">

<!-- ITEM NAME -->
<input type="text" name="item_name" placeholder="Enter Item Name" required>

<!-- SCHOOL NAME -->
<input type="text" name="school_name" placeholder="Enter School Name" required>

<input type="number" name="quantity" placeholder="Quantity" required>
<input type="date" name="date" required>

<button name="add">Add Stock</button>
<a href="admin_dashboard.php">Back</a>
</form>
</div>