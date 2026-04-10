<?php
include 'db.php';

$query = "SELECT food_records.*, schools.school_name 
          FROM food_records
          LEFT JOIN schools ON schools.id = food_records.school_id
          ORDER BY meal_date DESC";

$result = mysqli_query($conn, $query);
?>

<h2>Daily Food Records</h2>

<table border="1" cellpadding="10">
<tr>
<th>School</th>
<th>Date</th>
<th>Food Menu</th>
<th>Menu Type</th>
<th>Quantity</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
<td><?php echo $row['school_name']; ?></td>
<td><?php echo $row['meal_date']; ?></td>
<td><?php echo $row['food_menu']; ?></td>
<td><?php echo $row['menu_type']; ?></td>
<td><?php echo $row['quantity']; ?></td>
</tr>
<?php } ?>

</table>
