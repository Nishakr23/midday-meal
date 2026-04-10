<?php
include 'db.php';

$result = mysqli_query($conn, "SELECT * FROM schools WHERE status='Pending'");
?>

<h2>School Registration Requests</h2>

<table border="1">
<tr>
<th>School Name</th>
<th>Email</th>
<th>Document</th>
<th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
<td><?php echo $row['school_name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td>
<a href="uploads/<?php echo $row['document']; ?>" target="_blank">View</a>
</td>
<td>
<a href="approve.php?id=<?php echo $row['id']; ?>">Approve</a> |
<a href="reject.php?id=<?php echo $row['id']; ?>">Reject</a>
</td>
</tr>
<?php } ?>

</table>