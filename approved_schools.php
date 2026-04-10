<?php
include 'db.php';

// Fetch only approved schools
$query = "SELECT * FROM schools WHERE status='Approved'";
$result = mysqli_query($conn, $query);
?>

<h2>Approved Schools</h2>

<table border="1" cellpadding="10">
<tr>
<th>ID</th>
<th>School Name</th>
<th>Email</th>
<th>Phone</th>
<th>Address</th>
<th>Username</th>
<th>Status</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['school_name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['phone']; ?></td>
<td><?php echo $row['address']; ?></td>
<td><?php echo $row['username']; ?></td>
<td style="color:green;"><?php echo $row['status']; ?></td>
</tr>
<?php } ?>
<?php echo "Total Approved: " . mysqli_num_rows($result); ?>

</table>