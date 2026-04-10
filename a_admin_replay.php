<?php
include 'db.php';

$id = $_GET['id'];

if(isset($_POST['replay'])){
    $admin_reply = $_POST['replay'];

    mysqli_query($conn,"UPDATE complaints 
        SET admin_replay='$admin_reply',
            status='Resolved'
        WHERE id=$id");

    header("Location: a_admin_complaints.php");
}
?>

<form method="POST">
    <h2>Reply to Student</h2>

    <textarea name="replay" required></textarea><br><br>

    <button name="submit">Send</button>
</form>