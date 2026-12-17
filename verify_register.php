<?php
include_once('connection.php');

if (isset($_POST['verify_register'])) {

    $fname = trim($_POST['fname']);
    $lname = trim($_POST['lname']);
    $email = trim($_POST['email']);
    $mobile = trim($_POST['mobile']);
    $username = trim($_POST['username']);
    $role = trim($_POST['role']);
    $password = trim($_POST['password']);
    $confirm = trim($_POST['confirm']);

    $insert_time = date('Y-m-d H:i:s');

    // Basic validation
    if (empty($fname) || empty($lname) || empty($email) || empty($username) || empty($password) || empty($role)) {
        alertAndRedirect('All required fields must be filled!', 'register.php');
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        alertAndRedirect('Please enter a valid email address!', 'register.php');
    }

    if (!preg_match('/^[0-9]{10}$/', $mobile)) {
        alertAndRedirect('Please enter a valid 10-digit mobile number!', 'register.php');
    }

    if ($password !== $confirm) {
        alertAndRedirect('Passwords do not match!', 'register.php');
    }

    if (strlen($password) < 6) {
        alertAndRedirect('Password must be at least 6 characters long!', 'register.php');
    }

    // Check duplicates in tbluser
    $check_sql = "SELECT username, email FROM tbluser WHERE username = ? OR email = ? LIMIT 1";
    $stmt = mysqli_prepare($conn, $check_sql);
    mysqli_stmt_bind_param($stmt, "ss", $username, $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        mysqli_stmt_close($stmt);
        alertAndRedirect('Username or Email already registered!', 'register.php');
    }
    mysqli_stmt_close($stmt);

    // Check duplicates in pending registrations table
    $check_sql2 = "SELECT username, email FROM tblregister WHERE username = ? OR email = ? LIMIT 1";
    $stmt2 = mysqli_prepare($conn, $check_sql2);
    mysqli_stmt_bind_param($stmt2, "ss", $username, $email);
    mysqli_stmt_execute($stmt2);
    $result2 = mysqli_stmt_get_result($stmt2);

    if (mysqli_num_rows($result2) > 0) {
        mysqli_stmt_close($stmt2);
        alertAndRedirect('Username or Email already registered!', 'register.php');
    }
    mysqli_stmt_close($stmt2);

    // Hash the password securely
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Generate OTP and expiry (5 minutes)
    $otp = generateOtp();
    $otp_expiry = date('Y-m-d H:i:s', strtotime('+5 minutes'));

    // Store pending registration with OTP
    $sql1 = "INSERT INTO tblregister (fname, lname, email, mobile, username, role, password, otp, otp_expiry, insert_time) 
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt1 = mysqli_prepare($conn, $sql1);
    mysqli_stmt_bind_param($stmt1, "ssssssssss", $fname, $lname, $email, $mobile, $username, $role, $hashed_password, $otp, $otp_expiry, $insert_time);

    if (mysqli_stmt_execute($stmt1)) {
        mysqli_stmt_close($stmt1);

        // Store pending registration state in session
        $_SESSION['pending_action'] = 'register';
        $_SESSION['pending_username'] = $username;
        $_SESSION['pending_email'] = $email;
        $_SESSION['pending_otp'] = $otp; // fallback for local dev if mail fails

        // Send OTP via email
        $mailSent = sendOtpEmail($email, $otp);

        if ($mailSent) {
            alertAndRedirect('Registration OTP sent to your email! Please verify.', 'check_otp.php');
        } else {
            // Mail not configured - show OTP on screen for development
            alertAndRedirect('OTP: ' . $otp . ' (Email not configured - use this OTP)', 'check_otp.php');
        }
    } else {
        mysqli_stmt_close($stmt1);
        alertAndRedirect('Registration failed. Please try again later.', 'register.php');
    }

    mysqli_close($conn);
}
?>