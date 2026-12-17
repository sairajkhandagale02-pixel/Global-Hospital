<?php
    include_once('connection.php');
    if (!isset($_SESSION['user_id'])) {
        echo "<script>alert('Please Login First'); window.location.href='login.php?role=user';</script>";
        exit();
    }
    if(isset($_POST['saveinquiry'])){
        
        $full_name = mysqli_real_escape_string($conn, trim($_POST['full_name']));
        $email = mysqli_real_escape_string($conn, trim($_POST['email']));
        $mobile = mysqli_real_escape_string($conn, trim($_POST['mobile']));
        $subject = mysqli_real_escape_string($conn, trim($_POST['subject']));
        $message = mysqli_real_escape_string($conn, trim($_POST['message']));
        $insert_time = date('Y-m-d H:i:s');
        
        $sql = "INSERT INTO tblcontact (full_name, email, mobile, subject, message, insert_time) VALUES ('$full_name', '$email', '$mobile', '$subject', '$message', '$insert_time')";

        if(mysqli_query($conn, $sql)){
            echo "<script>alert('Enquiry Save Successfully!');</script>";
            echo "<script>window.location.href='contact.php';</script>";
        } else {
            echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
            echo "<script>window.location.href='contact.php';</script>";
        }

        mysqli_close($conn);
    }
?>
