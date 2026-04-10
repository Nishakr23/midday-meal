<?php
session_start();
include 'db.php';

$sql = mysqli_query($conn, "SELECT * FROM complaints");
?>

<h2>My Complaints</h2>

<table border="1" cellpadding="10">
<tr>
    <th>Message</th>
    <th>Image</th>
    <th>Status</th>
    <th>Admin Response</th>
</tr>

<?php while($row = mysqli_fetch_assoc($sql)) { ?>
<tr>
    <td><?php echo $row['message']; ?></td>

    <td>
        <a href="uploads/<?php echo $row['image']; ?>" target="_blank">View</a>
    </td>

    <td><?php echo $row['status']; ?></td>

    <td>
        <?php 
        if($row['admin_replay']){
            echo $row['admin_replay'];
        } else {
            echo "No Reply Yet";
        }
        ?>
    </td>
</tr>
<?php } ?>
</table>