<?php include("../connection.php"); include("adminnavbar.php");

// Initialize variables
$edit_mode = false;
$edit_department_name = '';
$edit_department_icon = '';
$edit_department_description = '';
$edit_services = '';
$edit_doctor_name = '';
$edit_opening_hours = '';
$edit_status = 'Active';

// Handle Delete Operation
if (isset($_GET['delete_id'])) {
    $delete_id = (int) $_GET['delete_id'];
    $delete_query = "DELETE FROM `tbldepartment` WHERE `department_id` = '$delete_id'";
    if (mysqli_query($conn, $delete_query)) {
        echo "<script>alert('Record deleted successfully!'); window.location.href='adddepartment.php';</script>";
    } else { echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>"; }
}

// Handle Edit Mode
if (isset($_GET['edit_id'])) {
    $edit_id = (int) $_GET['edit_id'];
    $edit_query = "SELECT * FROM `tbldepartment` WHERE `department_id` = '$edit_id'";
    $edit_result = mysqli_query($conn, $edit_query);
    if ($edit_result && mysqli_num_rows($edit_result) > 0) {
        $edit_row = mysqli_fetch_assoc($edit_result);
        $edit_department_name = $edit_row['department_name'];
        $edit_department_icon = $edit_row['department_icon'];
        $edit_department_description = $edit_row['department_description'];
        $edit_services = $edit_row['services'];
        $edit_doctor_name = $edit_row['doctor_name'];
        $edit_opening_hours = $edit_row['opening_hours'];
        $edit_status = $edit_row['status'];
        $edit_mode = true;
    }
}

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $department_name = mysqli_real_escape_string($conn, trim($_POST['department_name']));
    $department_icon = mysqli_real_escape_string($conn, trim($_POST['department_icon']));
    $department_description = mysqli_real_escape_string($conn, trim($_POST['department_description']));
    $services = mysqli_real_escape_string($conn, trim($_POST['services']));
    $doctor_name = mysqli_real_escape_string($conn, trim($_POST['doctor_name']));
    $opening_hours = mysqli_real_escape_string($conn, trim($_POST['opening_hours']));
    $status = ($_POST['status'] == 'Inactive') ? 'Inactive' : 'Active';
    if (empty($department_name) || empty($department_description)) { echo "<script>alert('Please fill all required fields');</script>"; }
    else {
        if (isset($_POST['update_id']) && $_POST['update_id'] != '') {
            $update_id = (int) $_POST['update_id'];
            $update_query = "UPDATE `tbldepartment` SET `department_name`='$department_name', `department_icon`='$department_icon', `department_description`='$department_description', `services`='$services', `doctor_name`='$doctor_name', `opening_hours`='$opening_hours', `status`='$status', `update_time`=NOW() WHERE `department_id`='$update_id'";
            if (mysqli_query($conn, $update_query)) { echo "<script>alert('Record updated!'); window.location.href='adddepartment.php';</script>"; }
            else { echo "<script>alert('Error updating record: " . mysqli_error($conn) . "');</script>"; }
        } else {
            $insert_query = "INSERT INTO `tbldepartment`(`department_name`,`department_icon`,`department_description`,`services`,`doctor_name`,`opening_hours`,`status`,`insert_time`) VALUES ('$department_name','$department_icon','$department_description','$services','$doctor_name','$opening_hours','$status',NOW())";
            if (mysqli_query($conn, $insert_query)) { echo "<script>alert('Record added!'); window.location.href='adddepartment.php';</script>"; }
            else { echo "<script>alert('Error adding record: " . mysqli_error($conn) . "');</script>"; }
        }
    }
}
?>
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="mb-5">
        <h1 class="text-dark fw-bold mb-2"><i class="fas fa-folder text-primary"></i> Departments</h1>
        <a href="adddepartment.php" class="btn btn-primary"><i class="fas fa-plus me-2"></i> Add New Department</a>
    </div>
<?php
$read_result = mysqli_query($conn, "SELECT * FROM `tbldepartment` ORDER BY `insert_time` DESC");
?>
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header bg-light border-bottom">
                    <h5 class="mb-0"><i class="fas fa-folder"></i> Department Form</h5>
                </div>
                <div class="card-body">
                    <form method="post">
                        <div class="mb-3"><label class="form-label">Department Name *</label>
                            <input type="text" class="form-control" name="department_name" value="<?php echo htmlspecialchars($edit_department_name); ?>" required></div>
                        <div class="mb-3"><label class="form-label">Icon (Bootstrap class) *</label>
                            <input type="text" class="form-control" name="department_icon" value="<?php echo htmlspecialchars($edit_department_icon); ?>" placeholder="e.g. bi bi-heart-pulse-fill" required></div>
                        <div class="mb-3"><label class="form-label">Description *</label>
                            <textarea class="form-control" name="department_description" rows="3" required><?php echo htmlspecialchars($edit_department_description); ?></textarea></div>
                        <div class="mb-3"><label class="form-label">Services</label>
                            <textarea class="form-control" name="services" rows="2" placeholder="Comma separated, e.g. ECG, Heart Consultation, Angiography"><?php echo htmlspecialchars($edit_services); ?></textarea></div>
                        <div class="mb-3"><label class="form-label">Lead Doctor</label>
                            <input type="text" class="form-control" name="doctor_name" value="<?php echo htmlspecialchars($edit_doctor_name); ?>"></div>
                        <div class="mb-3"><label class="form-label">Opening Hours</label>
                            <input type="text" class="form-control" name="opening_hours" value="<?php echo htmlspecialchars($edit_opening_hours); ?>" placeholder="e.g. Mon - Sat : 8:00 AM - 6:00 PM"></div>
                        <div class="mb-3"><label class="form-label">Status</label>
                            <select class="form-select" name="status">
                                <option value="Active" <?php echo ($edit_status == 'Active' || !$edit_mode) ? 'selected' : ''; ?>>Active</option>
                                <option value="Inactive" <?php echo ($edit_status == 'Inactive' && $edit_mode) ? 'selected' : ''; ?>>Inactive</option>
                            </select></div>
                        <?php if ($edit_mode): ?><input type="hidden" name="update_id" value="<?php echo $edit_id; ?>"><?php endif; ?>
                        <button type="submit" class="btn btn-primary w-100 mt-3">Save Department</button>
                        </form>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header bg-light border-bottom">
                    <h5 class="mb-0"><i class="fas fa-list"></i> Departments List</h5>
                </div>
                <div class="card-body">
                    <?php if ($read_result && mysqli_num_rows($read_result) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr><th>ID</th><th>Icon</th><th>Name</th><th>Description</th><th>Status</th><th>Actions</th></tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = mysqli_fetch_assoc($read_result)): ?>
                                        <tr>
                                            <td><strong><?php echo htmlspecialchars($row['department_id']); ?></strong></td>
                                            <td><i class="<?php echo htmlspecialchars($row['department_icon']); ?>" style="font-size:24px;"></i></td>
                                            <td><?php echo htmlspecialchars($row['department_name']); ?></td>
                                            <td><?php echo nl2br(htmlspecialchars($row['department_description'])); ?></td>
                                            <td><span class="badge bg-<?php echo ($row['status']=='Active')?'success':'secondary'; ?>"><?php echo htmlspecialchars($row['status']); ?></span></td>
                                            <td>
                                                <a href="adddepartment.php?edit_id=<?php echo $row['department_id']; ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                                                <a href="adddepartment.php?delete_id=<?php echo $row['department_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete?');"><i class="fas fa-trash"></i></a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="fas fa-folder-open text-secondary" style="font-size:48px;"></i>
                            <p class="text-muted">No departments found.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</main>
<?php include("adminfooter.php"); ?>