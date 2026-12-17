<?php include_once('header.php'); ?>
<?php include_once('connection.php'); ?>
<?php
    function redirectToRoleHome()
    {
        $role = strtolower($_SESSION['role'] ?? '');

        if ($role === 'patient') {
            echo "<script>window.location.href='index.php';</script>";
        } elseif ($role === 'admin' || $role === 'doctor' || $role === 'receptionist' || $role === 'reception') {
            echo "<script>window.location.href='admin/dashboard.php';</script>";
        } else {
            echo "<script>window.location.href='index.php';</script>";
        }
        exit();
    }

    // If user is already logged in, redirect to their correct dashboard
    if (isset($_SESSION['user_id'])) {
        redirectToRoleHome();
    }

    // Ensure there is a pending action (login or register)
    if (!isset($_SESSION['pending_action']) || !isset($_SESSION['pending_username'])) {
        echo "<script>alert('No pending verification found. Please login or register first.');</script>";
        echo "<script>window.location.href='login.php';</script>";
        exit();
    }

    $pendingAction = $_SESSION['pending_action'];
    $pendingUsername = $_SESSION['pending_username'];

    if (isset($_POST['verify_otp'])) {
        $enteredOtp = trim($_POST['otp']);

        if ($pendingAction === 'login') {
            // Verify OTP against tbluser
            $sql = "SELECT id, role, username, email, mobile, otp, otp_expiry FROM tbluser WHERE username = ? LIMIT 1";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "s", $pendingUsername);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);

            if (mysqli_num_rows($result) == 1) {
                $user = mysqli_fetch_assoc($result);

                // Check OTP match
                if ($user['otp'] === $enteredOtp) {
                    // Check expiry
                    if (strtotime($user['otp_expiry']) >= time()) {
                        // OTP valid - log the user in
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['username'] = $user['username'];
                        $_SESSION['role'] = $user['role'];
                        $_SESSION['email'] = $user['email'];
                        $_SESSION['mobile'] = $user['mobile'] ?? '';

                        $clear_sql = "UPDATE tbluser SET otp = NULL, otp_expiry = NULL WHERE id = ?";
                        $clear_stmt = mysqli_prepare($conn, $clear_sql);
                        mysqli_stmt_bind_param($clear_stmt, "i", $user['id']);
                        mysqli_stmt_execute($clear_stmt);
                        mysqli_stmt_close($clear_stmt);

                        // Clear pending session data
                        unset($_SESSION['pending_action'], $_SESSION['pending_username'], $_SESSION['pending_email'], $_SESSION['pending_otp']);

                        echo "<script>alert('OTP Verified Successfully! Welcome, " . addslashes($user['username']) . ".');</script>";
                        if (strtolower(trim($user['role'])) === 'patient') {
                            echo "<script>window.location.href='index.php';</script>";
                        } else {
                            echo "<script>window.location.href='admin/dashboard.php';</script>";
                        }
                        exit();
                    } else {
                        echo "<script>alert('OTP has expired! Please login again to get a new OTP.');</script>";
                        echo "<script>window.location.href='login.php';</script>";
                        exit();
                    }
                } else {
                    echo "<script>alert('Invalid OTP! Please try again.');</script>";
                    echo "<script>window.location.href='check_otp.php';</script>";
                    exit();
                }
            } else {
                echo "<script>alert('User not found! Please login again.');</script>";
                echo "<script>window.location.href='login.php';</script>";
                exit();
            }
        } elseif ($pendingAction === 'register') {
            // Verify OTP against tblregister
            $sql = "SELECT * FROM tblregister WHERE username = ? LIMIT 1";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "s", $pendingUsername);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);

            if (mysqli_num_rows($result) == 1) {
                $reg = mysqli_fetch_assoc($result);

                // Check OTP match
                if ($reg['otp'] === $enteredOtp) {
                    // Check expiry
                    if (strtotime($reg['otp_expiry']) >= time()) {
                        // OTP valid - move registration to tbluser
                        $insert_sql = "INSERT INTO tbluser (role, username, email, mobile, password, otp, otp_expiry, insert_time) 
                                       VALUES (?, ?, ?, ?, ?, NULL, NULL, ?)";
                        $insert_stmt = mysqli_prepare($conn, $insert_sql);
                        mysqli_stmt_bind_param($insert_stmt, "ssssss", $reg['role'], $reg['username'], $reg['email'], $reg['mobile'], $reg['password'], $reg['insert_time']);
                        mysqli_stmt_execute($insert_stmt);
                        mysqli_stmt_close($insert_stmt);

                        // Get the new user id
                        $new_user_id = mysqli_insert_id($conn);

                        // Remove pending registration
                        $delete_sql = "DELETE FROM tblregister WHERE id = ?";
                        $delete_stmt = mysqli_prepare($conn, $delete_sql);
                        mysqli_stmt_bind_param($delete_stmt, "i", $reg['id']);
                        mysqli_stmt_execute($delete_stmt);
                        mysqli_stmt_close($delete_stmt);

                        // Log the user in automatically
                        $_SESSION['user_id'] = $new_user_id;
                        $_SESSION['username'] = $reg['username'];
                        $_SESSION['role'] = $reg['role'];
                        $_SESSION['email'] = $reg['email'];
                        $_SESSION['mobile'] = $reg['mobile'];

                        // Clear pending session data
                        unset($_SESSION['pending_action'], $_SESSION['pending_username'], $_SESSION['pending_email'], $_SESSION['pending_otp']);

                        echo "<script>alert('Registration Successful! Welcome, " . addslashes($reg['username']) . ".');</script>";
                        if (strtolower(trim($reg['role'])) === 'patient') {
                            echo "<script>window.location.href='index.php';</script>";
                        } else {
                            echo "<script>window.location.href='admin/dashboard.php';</script>";
                        }
                        exit();
                    } else {
                        echo "<script>alert('OTP has expired! Please register again to get a new OTP.');</script>";
                        echo "<script>window.location.href='register.php';</script>";
                        exit();
                    }
                } else {
                    echo "<script>alert('Invalid OTP! Please try again.');</script>";
                    echo "<script>window.location.href='check_otp.php';</script>";
                    exit();
                }
            } else {
                echo "<script>alert('Registration not found! Please register again.');</script>";
                echo "<script>window.location.href='register.php';</script>";
                exit();
            }
        }
    }
?>
<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-5 col-md-7">

            <div class="card shadow-lg border-0">

                <div class="card-body p-5">

                    <h2 class="text-center fw-bold mb-3">
                        GLOBAL HOSPITAL OTP VERIFICATION
                    </h2>

                    <hr>

                    <div class="text-center mb-4">

                        <img src="img/img4.jpg" alt="Global Hospital logo" class="auth-logo">

                        <h3 class="text-primary mt-2">
                            Global Hospital
                        </h3>  
                    </div>

                    <form method="POST" action="check_otp.php">

                        <p class="text-center">
                            OTP sent to your registered email: <strong><?php echo htmlspecialchars($_SESSION['pending_email'] ?? ''); ?></strong>
                        </p>

                        <?php if (isset($_SESSION['pending_otp'])): ?>
                            <div class="alert alert-warning text-center py-2">
                                <small>Development mode - Your OTP is: <strong><?php echo htmlspecialchars($_SESSION['pending_otp']); ?></strong></small>
                            </div>
                        <?php endif; ?>

                        <div class="mb-3">
                            <label class="form-label">Enter OTP</label>
                            <input type="text" class="form-control" id="otp" name="otp" placeholder="Enter 6-digit OTP" maxlength="6" required>
                        </div>
 
                        <div class="text-center">

                            <button type="submit" name="verify_otp" class="btn btn-primary px-4">
                                Verify OTP
                            </button>

                            <button type="reset" class="btn btn-warning px-4">
                                Reset
                            </button>

                        </div>
 
                        <hr>

                        <div class="text-center">
                            <a href="logout.php" class="text-decoration-none text-danger">
                                Cancel & Go Back
                            </a>
                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>
 <?php include_once('footer.php'); ?>
