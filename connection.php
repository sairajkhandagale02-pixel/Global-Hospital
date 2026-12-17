<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
error_reporting(E_ALL);
ini_set('display_errors', 1);
date_default_timezone_set('Asia/Kolkata');
$conn = mysqli_connect("localhost", "root", "", "global_hospital_db");
// $conn = mysqli_connect("hostname", "username", "password", "dbname");

if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}else{
    // echo "Connected successfully";
}
mysqli_query($conn, "ALTER TABLE tbluser ADD COLUMN mobile VARCHAR(15) DEFAULT NULL AFTER email");

/**
 * Generate a random 6-digit OTP
 */
function generateOtp() {
    return str_pad((string)rand(0, 999999), 6, '0', STR_PAD_LEFT);
}

/**
 * Send OTP via email using PHP mail()
 * Returns true if mail was accepted by the mail server, false otherwise.
 */
function sendOtpEmail($toEmail, $otp) {
    $subject = "Global Hospital - OTP Verification";
    $message = "
        <html>
        <head><title>OTP Verification</title></head>
        <body style='font-family: Arial, sans-serif;'>
            <h2 style='color:#0d6efd;'>Global Hospital</h2>
            <p>Hello,</p>
            <p>Your One-Time Password (OTP) for verification is:</p>
            <h1 style='color:#0d6efd; letter-spacing:5px;'>$otp</h1>
            <p>This OTP is valid for <strong>5 minutes</strong>. Do not share it with anyone.</p>
            <p>If you did not request this, please ignore this email.</p>
            <br>
            <p>Regards,<br>Global Hospital Team</p>
        </body>
        </html>
    ";

    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: Global Hospital <no-reply@globalhospital.com>" . "\r\n";

    return @mail($toEmail, $subject, $message, $headers);
}

/**
 * Redirect with a JavaScript alert message
 */
function alertAndRedirect($message, $location)
{
    echo "<script>
            alert('" . addslashes($message) . "');
            window.location.href='$location';
          </script>";
    exit();
}
?>
