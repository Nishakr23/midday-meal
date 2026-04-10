<?php
include 'db.php';

if(isset($_POST['submit'])){
    $date = date("Y-m-d");

    $items = $_POST['item'];
    $schools = $_POST['school'];
    $qty= $_POST['qty'];

    foreach($items as $index => $item_name){

        $school = $schools[$index];
        $qty = $qtys[$index];

        if($qty > 0){
            mysqli_query($conn, "INSERT INTO usage_stock(item_name, school_name, quantity_used, used_date)
                                 VALUES('$item_name','$school','$qty','$date')");
        }
    }

     // 🔥 REDIRECT (IMPORTANT)
    header("Location: daily_usage.php?success=1");
    exit();
    echo "Daily Usage Saved!";
}
?>

<h2>Daily Food Usage</h2>

<form method="POST">

<table border="1">
<tr>
<th>Item</th>
<th>School</th>
<th>Used</th>
</tr>

<tr>
<td><input type="text" name="item[]" placeholder="Item Name" required></td>
<td><input type="text" name="school[]" placeholder="School Name" required></td>
<td><input type="number" name="qty[]" value="0"></td>
</tr>

</table>

<button name="submit">Save</button>
</form>