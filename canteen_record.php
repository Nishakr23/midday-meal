<?php
include 'db.php';

// Delete code
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM canteen WHERE id='$id'");
    echo "❌ Deleted Successfully!";
}

// Fetch data
$result = mysqli_query($conn, "SELECT * FROM canteen");
?>

<h2>All Canteen List</h2>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Password</th>
    <th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['username']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td><?php echo $row['password']; ?></td>
    <td>
        <a href="delete_canteen.php?delete=<?php echo $row['id']; ?>" 
   onclick="return confirm('Are you sure?')">Delete</a>
    </td>
</tr>
<?php } ?>
</table>
