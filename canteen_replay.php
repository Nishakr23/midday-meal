<?php
include 'db.php';

$id = $_GET['id'];

if(isset($_POST['submit'])){
    $replay = $_POST['replay'];



    // Update database (send reply to admin)
    mysqli_query($conn,"UPDATE complaints 
        SET canteen_replay='$replay',
            status='Verified'
        WHERE id=$id");

    header("Location: canteen_dashboard.php");
}
?>

<form method="POST" enctype="multipart/form-data">
    <h2>Canteen Reply to Admin</h2>

    <textarea name="replay" placeholder="Food checked and verified..." required></textarea><br><br>


    <button name="submit">Send to Admin</button>
</form>