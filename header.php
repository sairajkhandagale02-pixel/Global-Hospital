<?php
    // Start session so we can check login state in the header
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    include_once 'connection.php';
    $current_page = basename($_SERVER['PHP_SELF']);
    $login_role = strtolower($_GET['role'] ?? 'user');
    $user_login_active = $login_role !== 'admin';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Global Hospital</title>
    <link rel="icon" href="img/img4.jpg" type="image/png">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <link rel="stylesheet" href="css/style.css">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        .emergency-strip { background: #fff1f1; border-left: 5px solid #dc3545; }
        .news-card, .testimonial-card, .service-card { border: 0; border-radius: 15px; box-shadow: 0 5px 18px rgba(0,0,0,.08); height: 100%; }
        .news-date { color: #0d6efd; font-size: .85rem; font-weight: 700; }
    </style>
    <script src="js/script.js"></script>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                <img src="img/img4.jpg" alt="Global Hospital logo" class="navbar-logo"> Global Hospital
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbar">
                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page === 'index.php' ? 'active' : ''; ?>" href="index.php">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page === 'about.php' ? 'active' : ''; ?>" href="about.php">About</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page === 'doctors.php' ? 'active' : ''; ?>" href="doctors.php">Doctors</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page === 'departments.php' ? 'active' : ''; ?>" href="departments.php">Departments</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page === 'Gallery.php' ? 'active' : ''; ?>" href="Gallery.php">Gallery</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page === 'appointments.php' ? 'active' : ''; ?>" href="appointments.php">Appointments</a>
                    </li>
                    <?php if (isset($_SESSION['user_id']) && strtolower($_SESSION['role'] ?? '') === 'patient'): ?>
                        <li class="nav-item">
                            <a class="nav-link <?php echo $current_page === 'Patients.php' ? 'active' : ''; ?>" href="Patients.php">My Appointments</a>
                        </li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page === 'contact.php' ? 'active' : ''; ?>" href="contact.php">Contact</a>
                    </li>

                    <?php if (isset($_SESSION['user_id'])): ?>
                        <!-- Logged in: show user info + logout -->
                        <li class="nav-item ms-2 dropdown profile-dropdown">
                                     <button type="button" class="btn btn-light text-primary fw-bold dropdown-toggle"
                                         data-bs-toggle="dropdown" aria-expanded="false" id="profileMenuButton">
                                <i class="bi bi-person-circle"></i>
                                <?php echo htmlspecialchars($_SESSION['username'] ?? 'User', ENT_QUOTES, 'UTF-8'); ?>
                                     </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <span class="dropdown-item-text text-muted">
                                        <i class="bi bi-person-badge"></i> Role: <?php echo htmlspecialchars($_SESSION['role'] ?? 'User', ENT_QUOTES, 'UTF-8'); ?>
                                    </span>
                                </li>
                                <?php if (strtolower(trim($_SESSION['role'] ?? '')) === 'patient'): ?>
                                    <li><a class="dropdown-item" href="Patients.php">
                                        <i class="bi bi-calendar-check"></i> My Appointments
                                    </a></li>
                                <?php else: ?>
                                    <li><a class="dropdown-item" href="admin/dashboard.php">
                                        <i class="bi bi-speedometer2"></i> Dashboard
                                    </a></li>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item text-danger" href="logout.php">
                                        <i class="bi bi-box-arrow-right"></i> Logout
                                    </a>
                                </li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <!-- Not logged in: show separate login links -->
                        <li class="nav-item ms-2">
                            <a class="btn btn-light text-primary fw-bold user-login-btn" href="login.php?role=user">
                                User Login
                            </a>
                        </li>
                        <li class="nav-item ms-2">
                            <a class="btn btn-light text-primary fw-bold admin-login-btn" href="login.php?role=admin">
                                Admin Login
                            </a>
                        </li>
                    <?php endif; ?>

                </ul>
            </div>
        </div>
    </nav>

