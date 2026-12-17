<?php include_once('adminnavbar.php'); ?>

<?php
// ==================== Dashboard Data Helpers ====================
function tableExists($conn, $table)
{
    $res = @mysqli_query($conn, "SHOW TABLES LIKE '" . mysqli_real_escape_string($conn, $table) . "'");
    return $res && mysqli_num_rows($res) > 0;
}
function countRows($conn, $table)
{
    if (!tableExists($conn, $table))
        return 0;
    $res = mysqli_query($conn, "SELECT COUNT(*) AS c FROM `$table`");
    $row = mysqli_fetch_assoc($res);
    return (int) $row['c'];
}
function latestRows($conn, $table, $limit = 5)
{
    if (!tableExists($conn, $table))
        return [];
    $res = mysqli_query($conn, "SELECT * FROM `$table` ORDER BY insert_time DESC LIMIT $limit");
    if (!$res)
        return [];
    $rows = [];
    while ($r = mysqli_fetch_assoc($res))
        $rows[] = $r;
    return $rows;
}
function allRows($conn, $table)
{
    if (!tableExists($conn, $table))
        return [];
    $res = mysqli_query($conn, "SELECT * FROM `$table` ORDER BY insert_time DESC");
    if (!$res)
        return [];
    $rows = [];
    while ($r = mysqli_fetch_assoc($res))
        $rows[] = $r;
    return $rows;
}

// Module counts
$countAbout = countRows($conn, 'tblabout');
$countServices = countRows($conn, 'tblservice');
$countContact = countRows($conn, 'tblcontact');
$countNews = countRows($conn, 'tblnews');
$countReviews = countRows($conn, 'tbltestimonial');
$countAppts = countRows($conn, 'tblappointment');
$countDoctors = countRows($conn, 'tbldoctor');
$countDepartments = countRows($conn, 'tbldepartment');
$countGallery = countRows($conn, 'tblgallery');
$countUsers = countRows($conn, 'tbluser');
$countRegs = countRows($conn, 'tblregister');

// Recent records
$recentContacts = latestRows($conn, 'tblcontact');
$recentAppts = latestRows($conn, 'tblappointment');
$recentNews = latestRows($conn, 'tblnews');
$recentReviews = latestRows($conn, 'tbltestimonial');

// Full lists (all records) for the dashboard
$allContacts = allRows($conn, 'tblcontact');
$allAppts = allRows($conn, 'tblappointment');

// Last 7 days appointment chart
$chartLabels = [];
$chartCounts = [];
if (tableExists($conn, 'tblappointment')) {
    for ($i = 6; $i >= 0; $i--) {
        $d = date('Y-m-d', strtotime("-$i days"));
        $chartLabels[] = date('d M', strtotime($d));
        $res = mysqli_query($conn, "SELECT COUNT(*) AS c FROM tblappointment WHERE appointment_date = '$d'");
        $row = mysqli_fetch_assoc($res);
        $chartCounts[] = (int) $row['c'];
    }
}
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div
        class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Dashboard</h1>
        <span class="text-muted"><?php echo date('l, d M Y'); ?></span>
    </div>

    <!-- Stat Cards Section -->
    <div class="row mb-4 mt-4">
        <div class="col-md-6 col-lg-3 mb-4">
            <a href="addabout.php" class="text-decoration-none">
                <div class="stat-card card-orange">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="card-title">About Us</h6>
                                <p class="card-value"><?php echo $countAbout; ?></p>
                            </div>
                            <div class="card-icon"><i class="fas fa-user"></i></div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-6 col-lg-3 mb-4">
            <a href="adddoctors.php" class="text-decoration-none">
                <div class="stat-card card-blue">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="card-title">Doctors</h6>
                                <p class="card-value"><?php echo $countDoctors; ?></p>
                            </div>
                            <div class="card-icon"><i class="fas fa-user-md"></i></div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-6 col-lg-3 mb-4">
            <a href="adddepartment.php" class="text-decoration-none">
                <div class="stat-card card-purple">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="card-title">Departments</h6>
                                <p class="card-value"><?php echo $countDepartments; ?></p>
                            </div>
                            <div class="card-icon"><i class="fas fa-procedures"></i></div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-6 col-lg-3 mb-4">
            <a href="addgallery.php" class="text-decoration-none">
                <div class="stat-card card-red">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="card-title">Gallery</h6>
                                <p class="card-value"><?php echo $countGallery; ?></p>
                            </div>
                            <div class="card-icon"><i class="fas fa-image"></i></div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-lg-3 mb-4">
            <a href="addservices.php" class="text-decoration-none">
                <div class="stat-card card-green">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="card-title">Services</h6>
                                <p class="card-value"><?php echo $countServices; ?></p>
                            </div>
                            <div class="card-icon"><i class="fas fa-concierge-bell"></i></div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-lg-3 mb-4">
            <a href="contactlist.php" class="text-decoration-none">
                <div class="stat-card card-blue">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="card-title">Enquiry List</h6>
                                <p class="card-value"><?php echo $countContact; ?></p>
                            </div>
                            <div class="card-icon"><i class="fas fa-envelope"></i></div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-lg-3 mb-4">
            <a href="appointments.php" class="text-decoration-none">
                <div class="stat-card card-red">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="card-title">Appointments</h6>
                                <p class="card-value"><?php echo $countAppts; ?></p>
                            </div>
                            <div class="card-icon"><i class="fas fa-calendar-check"></i></div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-lg-3 mb-4">
            <a href="addnews.php" class="text-decoration-none">
                <div class="stat-card card-purple">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="card-title">News</h6>
                                <p class="card-value"><?php echo $countNews; ?></p>
                            </div>
                            <div class="card-icon"><i class="fas fa-newspaper"></i></div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-lg-3 mb-4">
            <a href="addreviews.php" class="text-decoration-none">
                <div class="stat-card card-teal">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="card-title">Reviews</h6>
                                <p class="card-value"><?php echo $countReviews; ?></p>
                            </div>
                            <div class="card-icon"><i class="fas fa-star"></i></div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-lg-3 mb-4">
            <a href="#" class="text-decoration-none">
                <div class="stat-card card-slate">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="card-title">Registered Users</h6>
                                <p class="card-value"><?php echo $countRegs; ?></p>
                            </div>
                            <div class="card-icon"><i class="fas fa-user-plus"></i></div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-lg-3 mb-4">
            <a href="#" class="text-decoration-none">
                <div class="stat-card card-green">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="card-title">Staff Users</h6>
                                <p class="card-value"><?php echo $countUsers; ?></p>
                            </div>
                            <div class="card-icon"><i class="fas fa-user-md"></i></div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- Appointments Chart -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-light">
            <h6 class="mb-0 text-dark"><i class="fas fa-chart-bar text-primary me-2"></i>Appointments (Last 7 Days)</h6>
        </div>
        <div class="card-body">
            <canvas id="appointmentsChart" height="110"></canvas>
        </div>
    </div>


    <!-- Recent Records -->
    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 text-dark"><i class="fas fa-envelope text-primary me-2"></i>Enquiry List</h6>
                    <a href="contactlist.php" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                <div class="card-body p-0" style="max-height: 420px; overflow-y: auto;">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Mobile</th>
                                <th>Subject</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($allContacts) {
                                foreach ($allContacts as $c) { ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($c['full_name']); ?></td>
                                        <td><?php echo htmlspecialchars($c['email']); ?></td>
                                        <td><?php echo htmlspecialchars($c['mobile']); ?></td>
                                        <td><?php echo htmlspecialchars($c['subject']); ?></td>
                                        <td><?php echo date('d M Y', strtotime($c['insert_time'])); ?></td>
                                    </tr>
                                <?php }
                            } else { ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted">No enquiries yet</td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 text-dark"><i class="fas fa-calendar-check text-success me-2"></i>Appointment List
                    </h6>
                    <a href="appointments.php" class="btn btn-sm btn-outline-success">View All</a>
                </div>
                <div class="card-body p-0" style="max-height: 420px; overflow-y: auto;">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Patient</th>
                                <th>Mobile</th>
                                <th>Doctor</th>
                                <th>Department</th>
                                <th>Date &amp; Time</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($allAppts) {
                                foreach ($allAppts as $a) { ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($a['name']); ?></td>
                                        <td><?php echo htmlspecialchars($a['mobile']); ?></td>
                                        <td><?php echo htmlspecialchars($a['doctor']); ?></td>
                                        <td><?php echo htmlspecialchars($a['department']); ?></td>
                                        <td><?php echo date('d M Y, h:i A', strtotime($a['appointment_date'] . ' ' . $a['appointment_time'])); ?>
                                        </td>
                                        <td><span
                                                class="badge bg-<?php echo ($a['status'] == 'Confirmed' ? 'success' : ($a['status'] == 'Pending' ? 'warning' : ($a['status'] == 'Cancelled' ? 'danger' : 'secondary'))); ?>"><?php echo htmlspecialchars($a['status']); ?></span>
                                        </td>
                                    </tr>
                                <?php }
                            } else { ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted">No appointments yet</td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>


        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-light">
                    <h6 class="mb-0 text-dark"><i class="fas fa-newspaper text-warning me-2"></i>Latest News</h6>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Title</th>
                                <th>Added On</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($recentNews) {
                                foreach ($recentNews as $n) { ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($n['news_title']); ?></td>
                                        <td><?php echo date('d M Y H:i', strtotime($n['insert_time'])); ?></td>
                                    </tr>
                                <?php }
                            } else { ?>
                                <tr>
                                    <td colspan="2" class="text-center text-muted">No news yet</td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-light">
                    <h6 class="mb-0 text-dark"><i class="fas fa-star text-info me-2"></i>Latest Reviews</h6>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Patient</th>
                                <th>Rating</th>
                                <th>Review</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($recentReviews) {
                                foreach ($recentReviews as $r) { ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($r['patient_name']); ?></td>
                                        <td class="text-warning"><?php echo str_repeat('&#9733;', (int) $r['rating']); ?></td>
                                        <td class="text-truncate" style="max-width: 180px;">
                                            <?php echo htmlspecialchars($r['feedback']); ?></td>
                                    </tr>
                                <?php }
                            } else { ?>
                                <tr>
                                    <td colspan="3" class="text-center text-muted">No reviews yet</td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</main>

<style>
    a {
        text-decoration: none;
    }

    .stat-card {
        border: none;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        overflow: hidden;
    }

    .stat-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    }

    .stat-card .card-body {
        padding: 25px;
        color: white;
    }

    .stat-card .card-title {
        font-size: 0.9rem;
        font-weight: 600;
        margin-bottom: 10px;
        opacity: 0.9;
        letter-spacing: 0.5px;
    }

    .stat-card .card-value {
        font-size: 1.8rem;
        font-weight: 700;
        margin: 0;
    }

    .stat-card .card-icon {
        font-size: 2.5rem;
        opacity: 0.7;
    }

    .card-orange {
        background: linear-gradient(135deg, #FF9A56 0%, #FF7E3F 100%);
    }

    .card-green {
        background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
    }

    .card-red {
        background: linear-gradient(135deg, #EF5350 0%, #E53935 100%);
    }

    .card-blue {
        background: linear-gradient(135deg, #2196F3 0%, #1976D2 100%);
    }

    .card-purple {
        background: linear-gradient(135deg, #9C27B0 0%, #7B1FA2 100%);
    }

    .card-teal {
        background: linear-gradient(135deg, #26A69A 0%, #00695C 100%);
    }

    .card-slate {
        background: linear-gradient(135deg, #78909C 0%, #455A64 100%);
    }

    @media (max-width: 768px) {
        .stat-card .card-value {
            font-size: 1.5rem;
        }

        .stat-card .card-icon {
            font-size: 2rem;
        }
    }
</style>


<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
    const chartLabels = <?php echo json_encode($chartLabels); ?>;
    const chartCounts = <?php echo json_encode($chartCounts); ?>;
    const chartCtx = document.getElementById('appointmentsChart');
    if (chartCtx) {
        new Chart(chartCtx, {
            type: 'bar',
            data: {
                labels: chartLabels,
                datasets: [{
                    label: 'Appointments',
                    data: chartCounts,
                    backgroundColor: '#2196F3',
                    borderRadius: 6
                }]
            },
            options: {
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } },
                plugins: { legend: { display: false } }
            }
        });
    }
</script>

<?php include_once('adminfooter.php'); ?>
