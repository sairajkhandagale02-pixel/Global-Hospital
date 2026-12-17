<?php
    include_once('connection.php');

    if(isset($_POST['verify_login'])) {

        $username = trim($_POST['username']);
        $password = trim($_POST['password']);
        $loginRole = strtolower(trim($_POST['login_role'] ?? 'user'));

        if ($loginRole === 'admin') {
            $adminRole1 = 'admin';
            $adminRole2 = 'doctor';
            $adminRole3 = 'receptionist';
            $adminRole4 = 'reception';

            $sql = "SELECT id, role, username, email, mobile, password FROM tbluser WHERE username = ? AND role IN (?, ?, ?, ?) LIMIT 1";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "sssss", $username, $adminRole1, $adminRole2, $adminRole3, $adminRole4);
        } else {
            $patientRole = 'patient';
            $sql = "SELECT id, role, username, email, mobile, password FROM tbluser WHERE username = ? AND role = ? LIMIT 1";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "ss", $username, $patientRole);
        }

        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) == 1) {
            $user = mysqli_fetch_assoc($result);

            // Verify password against the stored hash
            if (password_verify($password, $user['password'])) {

                // Generate OTP and expiry (5 minutes)
                $otp = generateOtp();
                $otp_expiry = date('Y-m-d H:i:s', strtotime('+5 minutes'));

                // Store OTP in database
                $update_sql = "UPDATE tbluser SET otp = ?, otp_expiry = ? WHERE id = ?";
                $update_stmt = mysqli_prepare($conn, $update_sql);
                mysqli_stmt_bind_param($update_stmt, "ssi", $otp, $otp_expiry, $user['id']);
                mysqli_stmt_execute($update_stmt);
                mysqli_stmt_close($update_stmt);

                // Store pending login state in session
                $_SESSION['pending_action'] = 'login';
                $_SESSION['pending_username'] = $user['username'];
                $_SESSION['pending_email'] = $user['email'];
                $_SESSION['pending_otp'] = $otp; // fallback for local dev if mail fails

                // Send OTP via email
                $mailSent = sendOtpEmail($user['email'], $otp);

                if ($mailSent) {
                    echo "<script>alert('Login OTP sent to your email! Please verify.');</script>";
                    echo "<script>window.location.href='check_otp.php';</script>";
                } else {
                    // Mail not configured - show OTP on screen for development
                    echo "<script>alert('OTP: " . $otp . " (Email not configured - use this OTP)');</script>";
                    echo "<script>window.location.href='check_otp.php';</script>";
                }
            } else {
                echo "<script>alert('Invalid Username or Password!');</script>";
                echo "<script>window.location.href='login.php';</script>";
            }
        } else {
            echo "<script>alert('Invalid Username or Password!');</script>";
            echo "<script>window.location.href='login.php';</script>";
        }

        mysqli_stmt_close($stmt);
        mysqli_close($conn);
    }
?>
