<?php
include("../connection.php");
include("adminnavbar.php");

// Handle status update
if (isset($_POST['update_status'])) {
    $appt_id = (int) $_POST['appt_id'];
    $status  = trim($_POST['status']);
    $allowed = array('Pending', 'Confirmed', 'Completed', 'Cancelled');
    if (in_array($status, $allowed)) {
        $sql = "UPDATE tblappointment SET status = '$status' WHERE id = '$appt_id'";
        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('Appointment status updated!'); window.location.href='appointments.php';</script>";
        } else {
            echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
        }
    }
}

// Handle reason update
if (isset($_POST['update_reason'])) {
    $appt_id = (int) $_POST['appt_id'];
    $reason = trim($_POST['reason'] ?? '');
    if ($reason !== '') {
        $reason_safe = mysqli_real_escape_string($conn, $reason);
        $sql = "UPDATE tblappointment SET reason = '$reason_safe' WHERE id = '$appt_id'";
        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('Appointment reason updated!'); window.location.href='appointments.php';</script>";
        } else {
            echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
        }
    }
}

// Handle delete
if (isset($_GET['delete_id'])) {
    $del_id = (int) $_GET['delete_id'];
    $sql = "DELETE FROM tblappointment WHERE id = '$del_id'";
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Appointment deleted!'); window.location.href='appointments.php';</script>";
    } else {
        echo "<script>alert('Error deleting: " . mysqli_error($conn) . "');</script>";
    }
}

// Fetch all appointments
$sql = "SELECT * FROM tblappointment ORDER BY appointment_date DESC, appointment_time DESC";
$result = mysqli_query($conn, $sql);
?>

      <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
        <div
          class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
          <h1 class="h2">Appointments</h1>
          <span class="text-muted">All patient appointments</span>
        </div>

        <div class="card shadow-sm">
          <div class="card-header bg-light border-bottom">
            <h5 class="mb-0 text-dark fw-semibold">
              <i class="fas fa-calendar-check text-success me-2"></i>Appointment Records
            </h5>
          </div>

          <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                  <thead class="table-light">
                    <tr>
                      <th style="width: 5%;">Sr No</th>
                      <th style="width: 12%;">Patient</th>
                      <th style="width: 10%;">Mobile</th>
                      <th style="width: 10%;">Email</th>
                      <th style="width: 12%;">Doctor</th>
                      <th style="width: 10%;">Department</th>
                      <th style="width: 15%;">Reason for Visit</th>
                      <th style="width: 11%;">Date &amp; Time</th>
                      <th style="width: 10%;">Status</th>
                      <th style="width: 8%;">Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php if ($result && mysqli_num_rows($result) > 0) { ?>
                    <?php $i = 1; while ($row = mysqli_fetch_assoc($result)) { ?>
                      <tr>
                        <td><strong><?php echo $i++; ?></strong></td>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['mobile']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo htmlspecialchars($row['doctor']); ?></td>
                        <td><?php echo htmlspecialchars($row['department']); ?></td>
                        <td><?php echo nl2br(htmlspecialchars($row['reason'] ?? 'Not provided')); ?></td>
                        <td><?php echo date('d M Y, h:i A', strtotime($row['appointment_date'] . ' ' . $row['appointment_time'])); ?></td>
                        <td>
                          <form method="POST" class="d-flex align-items-center gap-2">
                            <input type="hidden" name="appt_id" value="<?php echo htmlspecialchars($row['id']); ?>">
                            <select name="status" class="form-select form-select-sm" style="min-width: 110px;">
                              <?php foreach (array('Pending', 'Confirmed', 'Completed', 'Cancelled') as $s) { ?>
                                <option value="<?php echo $s; ?>" <?php echo ($row['status'] == $s) ? 'selected' : ''; ?>>
                                  <?php echo $s; ?>
                                </option>
                              <?php } ?>
                            </select>
                            <button type="submit" name="update_status" class="btn btn-sm btn-outline-success" title="Update Status">
                              <i class="fas fa-check"></i>
                            </button>
                          </form>
                        </td>
                        <td>
                          <a href="appointments.php?delete_id=<?php echo htmlspecialchars($row['id']); ?>"
                            class="btn btn-danger btn-sm" title="Delete"
                            onclick="return confirm('Are you sure you want to delete this appointment?');">
                            <i class="fas fa-trash"></i>
                          </a>
                        </td>
                      </tr>
                    <?php } } else { ?>
                      <tr>
                        <td colspan="10" class="text-center text-muted py-5">
                          <i class="fas fa-calendar-check text-secondary d-block mb-3" style="font-size: 48px;"></i>
                          No appointments found yet.
                        </td>
                      </tr>
                    <?php } ?>
                  </tbody>
                </table>
            </div>
          </div>
        </div>
      </main>

<?php include("adminfooter.php"); ?>
