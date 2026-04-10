<?php
include 'db.php';

$id = $_GET['id'];

mysqli_query($conn,"UPDATE complaints 
SET forwarded='Yes', status='Sent to Canteen' 
WHERE id=$id");

header("Location: a_admin_complaints.php");
?>