<?php include_once('header.php'); ?>
<?php
    // If already logged in, redirect to the correct dashboard
    if (isset($_SESSION['user_id'])) {
        $role = strtolower($_SESSION['role'] ?? '');
        if ($role === 'patient') {
            echo "<script>window.location.href='Patients.php';</script>";
        } elseif ($role === 'admin' || $role === 'doctor' || $role === 'receptionist' || $role === 'reception') {
            echo "<script>window.location.href='admin/dashboard.php';</script>";
        } else {
            echo "<script>window.location.href='index.php';</script>";
        }
        exit();
    }
?>

<section class="hero text-center">

    <div class="container">

        <h1 class="display-4 fw-bold">
            Create New Account
        </h1>

        <p class="lead">
            Please fill in the form below to create a new account.
        </p>

    </div>

</section>

<div class="container py-5">

    <div class="card register-card shadow">

        <div class="card-body p-5">

            <div class="text-center">

                <img src="img/img4.jpg" alt="Global Hospital logo" class="auth-logo">

                <h2 class="mt-3 mb-4">
                    User Registration
                </h2>

            </div>

            <form id="registerForm" method="POST" action="verify_register.php" onsubmit="return registerValidation(event)">

                <div class="row">

                        <!-- First Name -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            First Name
                        </label>

                        <input type="text" class="form-control" id="fname" name="fname" placeholder="Enter First Name">

                    </div>


                    <!-- Last Name -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Last Name
                        </label>

                        <input type="text" class="form-control" id="lname" name="lname" placeholder="Enter Last Name">

                    </div>


                    <!-- Email -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Email
                        </label>

                        <input type="email" class="form-control" id="email" name="email" placeholder="Enter Email">

                    </div>


                    <!-- Mobile -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Mobile Number
                        </label>

                        <input type="text" class="form-control" id="mobile" name="mobile"
                            placeholder="Enter Mobile Number">

                    </div>


                    <!-- Username -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Username
                        </label>

                        <input type="text" class="form-control" id="username" name="username"
                            placeholder="Enter Username">

                    </div>


                    <!-- Role -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Role
                        </label>

                        <select class="form-select" id="role" name="role">

                            <option value="">
                                Select Role
                            </option>

                            <option value="Patient">
                                Patient
                            </option>

                        </select>

                    </div>


                    <!-- Password -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Password
                        </label>

                        <input type="password" class="form-control" id="password" name="password"
                            placeholder="Enter Password">

                    </div>


                    <!-- Confirm Password -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Confirm Password
                        </label>

                        <input type="password" class="form-control" id="confirm" name="confirm"
                            placeholder="Confirm Password">

                    </div>


                    <!-- Terms -->

                    <div class="col-12 mb-3">

                        <div class="form-check">

                            <input class="form-check-input" type="checkbox" id="terms" name="terms" value="1">

                            <label class="form-check-label" for="terms">

                                I agree to the Terms & Conditions

                            </label>

                        </div>

                    </div>


                    <!-- Register Button -->

                    <div class="col-12">

                        <div class="d-grid">

                            <button type="submit" name="verify_register" class="btn btn-primary btn-lg">

                                <i class="bi bi-person-check-fill"></i>

                                Register

                            </button>

                        </div>

                    </div>

                </div>

            </form>
        </div>

    </div>

</div>

<?php include_once('footer.php'); ?>