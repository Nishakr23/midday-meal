<?php
include 'db.php';

$result = mysqli_query($conn,"SELECT * FROM complaints WHERE forwarded='Yes'");
?>

<h2>Canteen Verification</h2>

<table border="1">
<tr>
<th>School name</th>
<th>Message</th>
<th>Image</th>
<th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>
<tr>
<td><?php echo $row['school_name']; ?></td>
<td><?php echo $row['message']; ?></td>
<td><img src="uploads/<?= $row['image'] ?>" width="100"></td>
<td><a href="canteen_replay.php?id=<?php echo $row['id']; ?>">Verify</a></td>
</tr>
<?php } ?>
</table>
</br>
<a href="canteen_dashboard.php">Back</a>