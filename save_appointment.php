<?php
include_once('connection.php');

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit();
}

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please login first.']);
    exit();
}

$name       = trim($_POST['name'] ?? '');
$mobile     = trim($_POST['mobile'] ?? '');
$email      = trim($_POST['email'] ?? '');
$address    = trim($_POST['address'] ?? '');
$doctor     = trim($_POST['doctor'] ?? '');
$department = trim($_POST['department'] ?? '');
$date       = trim($_POST['date'] ?? '');
$time       = trim($_POST['time'] ?? '');
$reason     = trim($_POST['reason'] ?? '');
$insert_time = date('Y-m-d H:i:s');

// Basic server-side validation
if (empty($name) || empty($mobile) || empty($email) || empty($address) ||
    empty($doctor) || empty($department) || empty($date) || empty($time) || empty($reason)) {
    echo json_encode(['success' => false, 'message' => 'All fields are required.']);
    exit();
}

if (!preg_match('/^[A-Za-z\s]+$/', $name)) {
    echo json_encode(['success' => false, 'message' => 'Patient name should contain only alphabets.']);
    exit();
}

if (!preg_match('/^[0-9]{10}$/', $mobile)) {
    echo json_encode(['success' => false, 'message' => 'Mobile number must be exactly 10 digits.']);
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Please enter a valid email address.']);
    exit();
}

if (strlen($reason) < 5) {
    echo json_encode(['success' => false, 'message' => 'Reason must contain at least 5 characters.']);
    exit();
}

// Check for duplicate booking: same doctor, same date, same time
$check_sql = "SELECT id FROM tblappointment 
              WHERE doctor = ? AND appointment_date = ? AND appointment_time = ? 
              AND status != 'Cancelled' LIMIT 1";
$stmt = mysqli_prepare($conn, $check_sql);
mysqli_stmt_bind_param($stmt, "sss", $doctor, $date, $time);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) > 0) {
    mysqli_stmt_close($stmt);
    echo json_encode(['success' => false, 'message' => 'The selected doctor already has an appointment at this date and time. Please choose another slot.']);
    exit();
}
mysqli_stmt_close($stmt);

// Insert the appointment
$sql = "INSERT INTO tblappointment 
        (name, mobile, email, address, doctor, department, appointment_date, appointment_time, reason, status, insert_time) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending', ?)";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ssssssssss", $name, $mobile, $email, $address, $doctor, $department, $date, $time, $reason, $insert_time);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode(['success' => true, 'message' => 'Appointment booked successfully!']);
} else {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . mysqli_error($conn)]);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);