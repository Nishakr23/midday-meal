<?php
session_start();
include 'db.php';

$query = "SELECT complaints.*, schools.school_name 
          FROM complaints
          LEFT JOIN schools ON schools.id = complaints.school_id";
$result = mysqli_query($conn,$query);
?>

<h2>All Complains</h2>

<table border="1">
<tr>
<th>School</th>
<th>Message</th>
<th>School Image</th>
<th>Status</th>
<th>Action</th>
<th>Canteen Reply</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>
<tr>
<td><?php echo $row['school_name']; ?></td>
<td><?php echo $row['message']; ?></td>

<td>
    <a href="uploads/<?php echo $row['image']; ?>" target="_blank">View</a>
</td>

<td><?php echo $row['status']; ?></td>

<td>
<?php if($row['forwarded']=="No"){ ?>
<a href="a_forward.php?id=<?php echo $row['id']; ?>">Forward</a>
<?php } elseif($row['status']=="Verified"){ ?>
<a href="a_admin_replay.php?id=<?php echo $row['id']; ?>">Respond</a>
<?php } else { echo $row['status']; } ?>
</td>

<td><?php echo $row['canteen_replay']; ?></td>


</tr>
<?php } ?>
</table>