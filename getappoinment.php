<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once('connection.php');

header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || !isset($_SESSION['email'])) {
    echo json_encode(['success' => false, 'message' => 'Please login to view your appointments.']);
    exit();
}

if (strtolower($_SESSION['role'] ?? '') !== 'patient') {
    echo json_encode(['success' => false, 'message' => 'Access restricted to patients only.']);
    exit();
}

$userEmail = trim($_SESSION['email']);

$sql = "SELECT id, name, mobile, email, address, doctor, department,
               appointment_date, appointment_time, reason, status, insert_time
        FROM tblappointment
        WHERE email = ?
        ORDER BY appointment_date DESC, appointment_time DESC";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $userEmail);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$appointments = [];

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $appointments[] = [
            'id'         => $row['id'],
            'name'       => $row['name'],
            'mobile'     => $row['mobile'],
            'email'      => $row['email'],
            'address'    => $row['address'],
            'doctor'     => $row['doctor'],
            'department' => $row['department'],
            'date'       => $row['appointment_date'],
            'time'       => $row['appointment_time'],
            'reason'     => $row['reason'],
            'status'     => $row['status'],
            'insert_time'=> $row['insert_time']
        ];
    }
}

echo json_encode(['success' => true, 'appointments' => $appointments]);

mysqli_stmt_close($stmt);
mysqli_close($conn);