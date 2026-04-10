<?php
include 'db.php';

// assume canteen/school logged in
$school_id = 1; // replace with session later

if(isset($_POST['submit'])){
    $date = $_POST['date'];
    $menu = $_POST['menu'];
    $type = $_POST['menu_type'];
    $qty = $_POST['quantity'];

    mysqli_query($conn, "INSERT INTO food_records (school_id, meal_date, food_menu, menu_type, quantity)
                         VALUES ('$school_id','$date','$menu','$type','$qty')");

    echo "Food record sent!";
}
?>
<link rel="stylesheet" href="style.css">
<div class="container" >
<h2>Daily Food Entry</h2>

<form method="POST">
Date: <input type="date" name="date" required><br><br>
Food Menu: <input type="text" name="menu" required><br><br>
Menu Type: <input type="text" name="menu_type" required><br><br>
Students count: <input type="number" name="quantity" required><br><br>

<button name="submit">Submit</button>
</form>
<a href="canteen_dashboard.php">Back</a>
</div>
