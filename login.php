<?php include_once('header.php'); ?>
<?php
    $selectedRole = strtolower($_GET['role'] ?? 'user');
    $isAdminLogin = $selectedRole === 'admin';

    // If already logged in, redirect to their correct dashboard
    if (isset($_SESSION['user_id'])) {
        $role = strtolower(trim($_SESSION['role'] ?? ''));
        if ($role === 'patient') {
            echo "<script>window.location.href='index.php';</script>";
        } elseif ($role === 'admin' || $role === 'doctor' || $role === 'receptionist' || $role === 'reception') {
            echo "<script>window.location.href='admin/dashboard.php';</script>";
        } else {
            echo "<script>window.location.href='index.php';</script>";
        }
        exit();
    }
?>
<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-5 col-md-7">

            <div class="card shadow-lg border-0">

                <div class="card-body p-5">

                    <h2 class="text-center fw-bold mb-3">
                        <?php echo $isAdminLogin ? 'ADMIN LOGIN' : 'USER LOGIN'; ?>
                    </h2>

                    <hr>

                    <div class="text-center mb-4">

                        <img src="img/img4.jpg" alt="Global Hospital logo" class="auth-logo">

                        <h3 class="text-primary mt-2">
                            Global Hospital
                        </h3>  
                    </div>

                    <form method="POST" action="verify_login.php" onsubmit="return loginValidation()">
                        <input type="hidden" name="login_role" value="<?php echo htmlspecialchars($isAdminLogin ? 'admin' : 'user', ENT_QUOTES, 'UTF-8'); ?>">

                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" class="form-control" id="username" name="username" placeholder="Enter Username"
                                autofocus required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" placeholder="Enter Password">
                        </div>


                        <div class="form-check mb-3">

                            <input class="form-check-input" type="checkbox" id="remember" checked>

                            <label class="form-check-label">
                                Remember Me
                            </label>
                            <hr>

                        </div>


                        <div class="text-center">

                            <button type="submit" name="verify_login" class="btn btn-primary px-4">
                                Login
                            </button>

                            <button type="reset" class="btn btn-warning px-4">
                                Reset
                            </button>

                        </div>

                        <hr>

                        <div class="text-center mt-3">
                            <?php if ($isAdminLogin): ?>
                                <a href="login.php?role=user" class="text-decoration-none">
                                    User Login
                                </a>
                            <?php else: ?>
                                <a href="register.php" class="text-decoration-none">
                                    Register Here.
                                </a>
                            <?php endif; ?>
                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>
 <?php include_once('footer.php'); ?>