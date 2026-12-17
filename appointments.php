<?php
include_once('header.php');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$isPatient = isset($_SESSION['user_id']) && strtolower($_SESSION['role'] ?? '') === 'patient';
$patientName = $_SESSION['username'] ?? '';
$patientEmail = $_SESSION['email'] ?? '';
$patientMobile = $_SESSION['mobile'] ?? '';
if ($isPatient && $patientMobile === '' && isset($_SESSION['user_id'])) {
    $userId = (int) $_SESSION['user_id'];
    $mobileResult = mysqli_query($conn, "SELECT mobile FROM tbluser WHERE id = $userId LIMIT 1");
    if ($mobileResult && ($mobileRow = mysqli_fetch_assoc($mobileResult))) {
        $patientMobile = $mobileRow['mobile'] ?? '';
        $_SESSION['mobile'] = $patientMobile;
    }
}
?>
<section class="hero text-center">

    <div class="container">

        <h1 class="display-4 fw-bold">
            Appointment Management
        </h1>

        <p class="lead">
            Book and Manage Patient Appointments
        </p>

    </div>

</section>

<div class="container my-5">

    <?php
    $doctor_result = mysqli_query($conn, "SELECT doctor_name, department FROM tbldoctor ORDER BY doctor_name ASC");
    $department_result = mysqli_query($conn, "SELECT department_name FROM tbldepartment WHERE status = 'Active' ORDER BY department_name ASC");
    ?>

    <div class="card shadow">

        <div class="card-header bg-primary text-white">
            <h4><i class="bi bi-calendar-plus"></i> Book Appointment</h4>
        </div>

        <div class="card-body">

            <div id="appointmentMessage" class="alert d-none" role="alert"></div>

                <form id="appointmentForm" data-user-logged-in="<?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>" novalidate>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Patient Name</label>
                        <input type="text" id="appointmentName" name="name" class="form-control"
                            placeholder="Enter Patient Name" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Mobile Number</label>
                        <input type="tel" id="appointmentMobile" class="form-control" placeholder="Enter Mobile Number"
                            inputmode="numeric" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" id="appointmentEmail" class="form-control" placeholder="Enter Email Address"
                            required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Enter Your Address</label>
                        <input type="text" id="appointmentAddress" class="form-control" placeholder="Enter Your Address"
                            required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Select Doctor</label>
                        <select id="appointmentDoctor" class="form-select" required>
                            <option value="">Select Doctor</option>
                            <?php if ($doctor_result): while ($doctor = mysqli_fetch_assoc($doctor_result)): ?>
                            <option value="<?php echo htmlspecialchars($doctor['doctor_name'], ENT_QUOTES, 'UTF-8'); ?>" data-department="<?php echo htmlspecialchars($doctor['department'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($doctor['doctor_name'], ENT_QUOTES, 'UTF-8'); ?></option>
                            <?php endwhile; endif; ?>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Department</label>
                        <select id="appointmentDepartment" class="form-select" required>
                            <option value="">Select Department</option>
                            <?php if ($department_result): while ($department = mysqli_fetch_assoc($department_result)): ?>
                            <option><?php echo htmlspecialchars($department['department_name'], ENT_QUOTES, 'UTF-8'); ?></option>
                            <?php endwhile; endif; ?>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Appointment Date</label>
                        <input type="date" id="appointmentDate" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Appointment Time</label>
                        <input type="time" id="appointmentTime" class="form-control" required>
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label">Reason for Visit</label>
                        <textarea id="appointmentReason" class="form-control" rows="3" required
                            placeholder="Example: chest pain, routine check-up, fever, follow-up consultation"></textarea>
                    </div>

                    <div class="col-12 mb-4">
                        <div class="card bg-light p-4">
                            <h5 class="mb-3">Appointment Summary</h5>
                            <p class="mb-1"><strong>Doctor:</strong> <span id="summaryDoctor">None selected</span></p>
                            <p class="mb-1"><strong>Department:</strong> <span id="summaryDepartment">None selected</span></p>
                            <p class="mb-1"><strong>Date:</strong> <span id="summaryDate">None selected</span></p>
                            <p class="mb-0"><strong>Time:</strong> <span id="summaryTime">None selected</span></p>
                        </div>
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-calendar-check"></i>
                            Book Appointment
                        </button>
                        <button type="reset" class="btn btn-secondary">
                            Reset
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

</div>
<script>
    const patientSession = <?php echo json_encode([
        'isPatient' => $isPatient,
        'name' => $patientName,
        'email' => $patientEmail,
        'mobile' => $patientMobile,
    ]); ?>;

    const appointmentName = document.getElementById('appointmentName');
    const appointmentEmail = document.getElementById('appointmentEmail');
    const appointmentMobile = document.getElementById('appointmentMobile');

    if (patientSession.isPatient) {
        if (appointmentName) {
            appointmentName.value = patientSession.name || '';
            appointmentName.readOnly = true;
        }

        if (appointmentEmail) {
            appointmentEmail.value = patientSession.email || '';
            appointmentEmail.readOnly = true;
        }
        if (appointmentMobile) {
            appointmentMobile.value = patientSession.mobile || '';
            appointmentMobile.readOnly = true;
        }
    }

</script>
