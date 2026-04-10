<?php
include 'db.php';

// DELETE CODE (TOP pe hona chahiye)
if(isset($_GET['delete'])){
    $id = $_GET['delete'];

    $delete = mysqli_query($conn, "DELETE FROM canteen WHERE id='$id'");

    if($delete){
        echo "Deleted Successfully!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>