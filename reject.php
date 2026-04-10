<?php
include 'db.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$id = $_GET['id'];

// Get school data
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM schools WHERE id='$id'"));
$email = $data['email'];
$name = $data['school_name'];

// Update DB
mysqli_query($conn, "UPDATE schools SET status='Rejected' WHERE id='$id'");

// Send Email
$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;

    $mail->Username = 'nishajmp232@gmail.com';
    $mail->Password = 'odyapzeyorxdrjlf';

    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;
     $mail->SMTPDebug = 2;

    $mail->setFrom('nishajmp232@gmail.com', 'complain');
    $mail->addAddress($email);

    $mail->isHTML(true);

    $mail->Subject = 'School Registration Rejected';

    $mail->Body = "
    <h2>Registration Rejected ❌</h2>
    <p>Dear $name,</p>
    <p>Your school registration has been <b style='color:red;'>rejected</b>.</p>
    <p>Please re-apply with correct details.</p>
    ";

    $mail->AltBody = "Your school registration has been rejected.";

    $mail->send();

    echo "❌ Rejected & Email Sent!";
} catch (Exception $e) {
    echo "❌ Email Failed: " . $mail->ErrorInfo;
}
?>