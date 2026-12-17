<?php
include_once('../connection.php');

if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

$current_page = basename($_SERVER['PHP_SELF']);

if (!isset($_SESSION['user_id']) || strtolower($_SESSION['role'] ?? '') !== 'admin') {
  echo "<script>alert('Access restricted to admin only.'); window.location.href='../index.php';</script>";
  exit();
}
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="">
  <meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors">
  <meta name="generator" content="Hugo 0.72.0">
  <title>Global Hospital - Admin Panel</title>
  <link rel="icon" href="../img/img4.jpg" type="image/png">

  <link rel="canonical" href="https://v5.getbootstrap.com/docs/5.0/examples/dashboard/">



  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
    crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">



  <style>
    .bd-placeholder-img {
      font-size: 1.125rem;
      text-anchor: middle;
      -webkit-user-select: none;
      -moz-user-select: none;
      -ms-user-select: none;
      user-select: none;
    }

    @media (min-width: 768px) {
      .bd-placeholder-img-lg {
        font-size: 3.5rem;
      }
    }

    body {
      font-size: .875rem;
    }

    .feather {
      width: 16px;
      height: 16px;
      vertical-align: text-bottom;
    }

    /* Sidebar*/

    .sidebar {
      position: fixed;
      top: 0;
      bottom: 0;
      left: 0;
      z-index: 100;
      /* Behind the navbar */
      padding: 48px 0 0;
      /* Height of navbar */
      box-shadow: inset -1px 0 0 rgba(0, 0, 0, .1);
    }

    @media (max-width: 767.98px) {
      .sidebar {
        top: 5rem;
      }
    }

    .sidebar-sticky {
      position: relative;
      top: 0;
      height: calc(100vh - 48px);
      padding-top: .5rem;
      overflow-x: hidden;
      overflow-y: auto;
      /* Scrollable contents if viewport is shorter than content. */
    }

    .sidebar .nav-link {
      font-weight: 500;
      color: #333;
    }

    .sidebar .nav-link .feather {
      margin-right: 4px;
      color: #727272;
    }

    .sidebar .nav-link.active {
      color: #007bff;
    }

    .sidebar .nav-link:hover .feather,
    .sidebar .nav-link.active .feather {
      color: inherit;
    }

    .sidebar-heading {
      font-size: .75rem;
      text-transform: uppercase;
    }

    /*Navbar*/
    .navbar-brand {
      padding-top: .75rem;
      padding-bottom: .75rem;
      font-size: 1rem;
      background-color: rgba(0, 0, 0, .25);
      box-shadow: inset -1px 0 0 rgba(0, 0, 0, .25);
    }

    .navbar .navbar-toggler {
      top: .25rem;
      right: 1rem;
    }

    .navbar .form-control {
      padding: .75rem 1rem;
      border-width: 0;
      border-radius: 0;
    }

    .form-control-dark {
      color: #fff;
      background-color: rgba(255, 255, 255, .1);
      border-color: rgba(255, 255, 255, .1);
    }

    .form-control-dark:focus {
      border-color: transparent;
      box-shadow: 0 0 0 3px rgba(255, 255, 255, .25);
    }

    /* Enhanced Navbar Styling */
    .navbar {
      background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%) !important;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
    }

    .navbar-brand {
      font-size: 1.5rem !important;
      font-weight: 700;
      color: #ffc107 !important;
      text-transform: uppercase;
      letter-spacing: 1px;
      background: linear-gradient(135deg, #ffc107, #ff6b6b);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      white-space: nowrap;
      display: inline-flex;
      align-items: center;
      max-width: 100%;
    }

    @media (max-width: 767.98px) {
      .navbar-brand {
        font-size: 0.95rem !important;
        letter-spacing: 0.5px;
      }
    }

    /* Sidebar Enhancement */
    .sidebar {
      background: linear-gradient(180deg, #f8f9fa 0%, #e9ecef 100%);
      /* border-right: 3px solid #667eea; */
    }

    .sidebar .nav-link {
      font-weight: 500;
      color: #333;
      border-left: 3px solid transparent;
      transition: all 0.3s ease;
      margin: 5px 0;
      padding: 12px 15px !important;
    }

    .sidebar .nav-link:hover {
      background-color: rgba(102, 126, 234, 0.1);
      color: #667eea;
      border-left-color: #667eea;
      transform: translateX(5px);
    }

    .sidebar .nav-link.active {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: #fff !important;
      border-left-color: #fff;
      box-shadow: 0 4px 10px rgba(102, 126, 234, 0.3);
    }

    .sidebar .nav-link i {
      margin-right: 10px;
      width: 20px;
      text-align: center;
      font-size: 1.1rem;
    }

    .sidebar-heading {
      font-size: .75rem;
      text-transform: uppercase;
      font-weight: 700;
      color: #667eea;
      margin-top: 15px;
      padding-left: 15px;
      letter-spacing: 1px;
    }

    /* Logout Button */
    .navbar-nav .nav-link {
      color: #fff !important;
      font-weight: 600;
      padding: 8px 16px !important;
      border-radius: 5px;
      transition: all 0.3s ease;
    }

    .navbar-nav .nav-link:hover {
      background-color: rgba(255, 193, 7, 0.2);
      color: #ffc107 !important;
      text-shadow: 0 0 8px rgba(255, 193, 7, 0.5);
    }
  </style>
</head>

<body>

  <nav class="navbar navbar-dark sticky-top bg-dark flex-md-nowrap p-0 shadow">
    <a class="navbar-brand me-0 px-4" href="dashboard.php">
      <i class="fas fa-hospital me-2"></i> Global Hospital
    </a>
    <button class="navbar-toggler position-absolute d-md-none collapsed" type="button" data-bs-toggle="collapse"
      data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <ul class="navbar-nav px-3">
      <li class="nav-item text-nowrap">
        <a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>
      </li>
    </ul>
  </nav>

  <div class="container-fluid">
    <div class="row">
      <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
        <div class="position-sticky sidebar-sticky pt-3">
          <ul class="nav flex-column">
            <li class="nav-item">
              <a class="nav-link <?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>"
                href="dashboard.php">
                <i class="fas fa-chart-line"></i> Dashboard
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="../index.php">
                <i class="fas fa-globe"></i> View Site
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?php echo ($current_page == 'addabout.php') ? 'active' : ''; ?>" href="addabout.php">
                <i class="fas fa-info-circle"></i> Add About Us
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?php echo ($current_page == 'addservices.php') ? 'active' : ''; ?>"
                href="addservices.php">
                <i class="fas fa-concierge-bell"></i> Add Services
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?php echo ($current_page == 'adddoctors.php') ? 'active' : ''; ?>"
                href="adddoctors.php">
                <i class="fas fa-user-md"></i> Add Doctors
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?php echo ($current_page == 'adddepartment.php') ? 'active' : ''; ?>"
                href="adddepartment.php">
                <i class="fas fa-procedures"></i> Add Department
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?php echo ($current_page == 'addgallery.php') ? 'active' : ''; ?>"
                href="addgallery.php">
                <i class="fas fa-image"></i> Add Gallery
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?php echo ($current_page == 'contactlist.php') ? 'active' : ''; ?>"
                href="contactlist.php">
                <i class="fas fa-envelope"></i> Enquiry List
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?php echo ($current_page == 'addnews.php') ? 'active' : ''; ?>" href="addnews.php">
                <i class="fas fa-newspaper"></i> Add News
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?php echo ($current_page == 'addreviews.php') ? 'active' : ''; ?>"
                href="addreviews.php">
                <i class="fas fa-star"></i> Add Reviews
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?php echo ($current_page == 'appointments.php') ? 'active' : ''; ?>"
                href="appointments.php">
                <i class="fas fa-calendar-check"></i> Appointments
              </a>
            </li>

            <li class="nav-item">
              <a class="nav-link" href="logout.php">
                <i class="fas fa-sign-out-alt"></i> Logout
              </a>
            </li>
          </ul>



        </div>
      </nav>
