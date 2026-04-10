<?php
session_start();
include 'db.php';

$school_id=1; // login required

if(isset($_POST['submit'])){

    $msg = $_POST['message'];

    $file = $_FILES['document']['name'];
    move_uploaded_file($_FILES['document']['tmp_name'], "uploads/".$file);

    mysqli_query($conn,"INSERT INTO complaints(school_id,message,image)
                        VALUES('$school_id','$msg','$file')");

    echo "Complaint Sent!";
}
?>
<link rel="stylesheet" href="style.css">
<div class="container" >
<form method="POST" enctype="multipart/form-data">
<textarea name="message" placeholder="Enter complaint"></textarea><br><br>
<input type="file" name="document"><br><br>
<button name="submit">Send</button>
</form>
<a href="school_dashboard.php">Back</a>
</div>
