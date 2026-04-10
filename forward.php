<?php
include 'db.php';

$id = $_GET['id'];

mysqli_query($conn,"UPDATE feedback 
SET forwarded='Yes', status='Sent to Canteen' 
WHERE id=$id");

header("Location: view_feedback.php");
?>