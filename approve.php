<?php
include 'db.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';


$id = $_GET['id'];

// Generate login
$username = "school".$id;
$password = rand(1000,9999);
$hashed = $password;

// Get school email
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM schools WHERE id='$id'"));
$email = $data['email'];


// insert login into users table with role = school
mysqli_query($conn, "INSERT INTO users(username,password,role)
                     VALUES('$username','$hashed','schools')");

// Update DB
mysqli_query($conn, "UPDATE schools 
SET username='$username', password='$hashed', status='Approved'
WHERE id='$id'");


// ✅ SEND EMAIL
$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;

    $mail->Username = 'nishajmp232@gmail.com';   // 👉 YOUR EMAIL
    $mail->Password = 'odyapzeyorxdrjlf';     // 👉 APP PASSWORD

    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;
    $mail->SMTPDebug = 2;

    $mail->setFrom('nishajmp232@gmail.com', 'complain');
    $mail->addAddress($email);

    $mail->Subject = 'School Login Approved';
    $mail->Body = "Hello,\n\nYour school registration is approved.\n\nUsername: $username\nPassword: $password\n\nThank you.";

    $mail->send();

    echo "✅ Email Sent Successfully!";
} catch (Exception $e) {
    echo "❌ Email Failed: " . $mail->ErrorInfo;
}
?>