<?php
include 'db.php';

if(isset($_POST['submit'])){

    $name = $_SESSION['school'];
    $message = $_POST['message'];

    // Image upload
    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    move_uploaded_file($tmp, "uploads/".$image);

    mysqli_query($conn, "INSERT INTO complain(school_name, message, image)
                         VALUES('$name','$message','$image')");

    echo "Complain Sent!";
}
?>

<h2>Send Complain</h2>

<form method="POST" enctype="multipart/form-data">
    <textarea name="message" placeholder="Enter feedback" required></textarea><br><br>

    <input type="file" name="image" required><br><br>

    <button type="submit" name="submit">Send</button>
</form>