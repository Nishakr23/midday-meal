<?php
include 'db.php';

$result = mysqli_query($conn,"SELECT * FROM complaints WHERE status='Forwarded'");

if(isset($_POST['replay'])){

    $id = $_POST['id'];
    $reply = $_POST['canteen_replay'];

    $img = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    move_uploaded_file($tmp, "uploads/".$img);

    mysqli_query($conn,"UPDATE complaints 
        SET canteen_replay='$replay',
            status='Replied'
        WHERE id='$id'");
}
?>

<h2>Canteen Panel</h2>

<?php while($row = mysqli_fetch_assoc($result)){ ?>
<td><?= $row['school_name'] ?></td>
<p><?= $row['message'] ?></p>
<img src="uploads/<?= $row['image'] ?>" width="100">

<form method="POST" enctype="multipart/form-data">
<input type="hidden" name="id" value="<?= $row['id'] ?>">
<textarea name="canteen_replay"></textarea><br>
<button name="replay">Send Reply</button>
</form>

<hr>

<?php } ?>