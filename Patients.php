<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please login to view your appointments.'); window.location.href='login.php';</script>";
    exit();
}

if (strtolower(trim($_SESSION['role'] ?? '')) !== 'patient') {
    echo "<script>alert('Access restricted to patients only.'); window.location.href='index.php';</script>";
    exit();
}
?>
<?php include_once('header.php'); ?>
    <section class="hero text-center"><div class="container"><h1 class="display-5 fw-bold">My Appointments</h1><p class="lead">See only the appointments booked by you after login.</p></div></section>
    <main class="container py-5">
        <div class="card shadow border-0">
            <div class="card-header bg-primary text-white"><h4 class="mb-0"><i class="bi bi-calendar-check me-2"></i>Appointment History</h4></div>
            <div class="card-body p-0"><div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead><tr><th>Patient</th><th>Date</th><th>Time</th><th>Doctor</th><th>Department</th><th>Contact</th><th>Reason</th><th>Status</th></tr></thead><tbody id="appointmentsTableBody"></tbody></table></div></div>
        </div>
    </main>
    <?php include_once('footer.php'); ?>
    <script>
        fetch("getappoinment.php")
            .then(function (response) {
                return response.json();
            })
            .then(function (data) {
                const tableBody = document.getElementById("appointmentsTableBody");
                const appointments = data.appointments || [];

                if (!data.success) {
                    tableBody.innerHTML = '<tr><td colspan="8" class="text-center py-4 text-danger">' + (data.message || 'Failed to load appointments.') + '</td></tr>';
                    return;
                }

                if (appointments.length === 0) {
                    tableBody.innerHTML = '<tr><td colspan="8" class="text-center py-4">No appointments booked yet.</td></tr>';
                } else {
                    tableBody.innerHTML = appointments.map(function (appointment) {
                        const statusClass = appointment.status === "Confirmed" ? "bg-success" :
                                           appointment.status === "Pending" ? "bg-warning text-dark" :
                                           appointment.status === "Completed" ? "bg-info text-dark" : "bg-danger";
                        return `
                            <tr>
                                <td>${appointment.name}</td>
                                <td>${appointment.date}</td>
                                <td>${appointment.time}</td>
                                <td>${appointment.doctor}</td>
                                <td>${appointment.department}</td>
                                <td>${appointment.mobile}${appointment.email ? `<br>${appointment.email}` : ""}</td>
                                <td>${appointment.reason}</td>
                                <td><span class="badge ${statusClass}">${appointment.status}</span></td>
                            </tr>`;
                    }).join("");
                }
            })
            .catch(function () {
                const tableBody = document.getElementById("appointmentsTableBody");
                tableBody.innerHTML = '<tr><td colspan="8" class="text-center py-4 text-danger">Failed to load appointments.</td></tr>';
            });
    </script>
