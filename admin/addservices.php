<?php
include("../connection.php");
include("adminnavbar.php");

// Initialize variables
$edit_mode = false;
$edit_service_name = '';
$edit_description = '';
$edit_icon = '';
$edit_status = 'Active';

// Handle Delete Operation
if (isset($_GET['delete_id'])) {
    $delete_id = (int) $_GET['delete_id'];

    $delete_query = "DELETE FROM `tblservice` WHERE `id` = '$delete_id'";
    if (mysqli_query($conn, $delete_query)) {
        echo "<script>alert('Record deleted successfully!'); window.location.href='addservices.php';</script>";
    } else {
        echo "<script>alert('Error deleting record: " . mysqli_error($conn) . "');</script>";
    }
}

// Handle Edit Mode - Load Data
if (isset($_GET['edit_id'])) {
    $edit_id = (int) $_GET['edit_id'];

    $edit_query = "SELECT * FROM `tblservice` WHERE `id` = '$edit_id'";
    $edit_result = mysqli_query($conn, $edit_query);

    if ($edit_result && mysqli_num_rows($edit_result) > 0) {
        $edit_row = mysqli_fetch_assoc($edit_result);
        $edit_service_name = $edit_row['service_name'];
        $edit_description = $edit_row['description'];
        $edit_icon = $edit_row['icon'];
        $edit_status = $edit_row['status'];
        $edit_mode = true;
    }
}

// Handle Form Submission (Create/Update)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Escape all inputs to prevent SQL errors/injection
    $service_name = mysqli_real_escape_string($conn, trim($_POST['service_name']));
    $description  = mysqli_real_escape_string($conn, trim($_POST['description']));
    $icon         = mysqli_real_escape_string($conn, trim($_POST['icon']));
    $status       = ($_POST['status'] == 'Inactive') ? 'Inactive' : 'Active';

    // Validate form inputs
    if (empty($service_name) || empty($description)) {
        echo "<script>alert('Please fill all required fields');</script>";
    } else {
        // UPDATE Operation
        if (isset($_POST['update_id']) && $_POST['update_id'] != '') {
            $update_id = (int) $_POST['update_id'];
            $update_query = "UPDATE `tblservice` SET `service_name` = '$service_name', `description` = '$description', `icon` = '$icon', `status` = '$status', `update_time` = NOW() WHERE `id` = '$update_id'";

            if (mysqli_query($conn, $update_query)) {
                echo "<script>alert('Record updated successfully!'); window.location.href='addservices.php';</script>";
            } else {
                echo "<script>alert('Error updating record: " . mysqli_error($conn) . "');</script>";
            }
        }
        // INSERT Operation
        else {
            $insert_query = "INSERT INTO `tblservice`(`service_name`, `description`, `icon`, `status`, `insert_time`, `update_time`) VALUES ('$service_name','$description','$icon','$status',NOW(),NOW())";

            if (mysqli_query($conn, $insert_query)) {
                echo "<script>alert('Record added successfully!'); window.location.href='addservices.php';</script>";
            } else {
                echo "<script>alert('Error adding record: " . mysqli_error($conn) . "');</script>";
            }
        }
    }
}

// Read Operation - Fetch all records
$read_query = "SELECT * FROM `tblservice` ORDER BY `insert_time` DESC";
$read_result = mysqli_query($conn, $read_query);
?>
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <!-- Page Header -->
    <div class="mb-5">
        <h1 class="text-dark fw-bold mb-2"><i class="fas fa-concierge-bell text-primary"></i> Services Management</h1>
        <p class="text-muted">Add, edit and manage hospital services</p>
    </div>

    <!-- Form Section -->
    <div class="card shadow-sm mb-5">
        <div class="card-header bg-light border-bottom">
            <h5 class="mb-0 text-dark fw-semibold">
                <?php echo $edit_mode ? '<i class="fas fa-edit"></i> Edit Service' : '<i class="fas fa-plus-circle"></i> Add New Service'; ?>
            </h5>
        </div>
        <div class="card-body">
            <form method="POST">
                <?php if ($edit_mode): ?>
                    <input type="hidden" name="update_id" value="<?php echo htmlspecialchars($edit_id); ?>">
                <?php endif; ?>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="service_name" class="form-label fw-semibold">Service Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="service_name" name="service_name"
                            placeholder="Enter service name (e.g. Emergency Care)" value="<?php echo htmlspecialchars($edit_service_name); ?>" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="icon" class="form-label fw-semibold">Icon Class</label>
                        <input type="text" class="form-control" id="icon" name="icon"
                            placeholder="Bootstrap icon class (e.g. bi-heart-pulse)" value="<?php echo htmlspecialchars($edit_icon); ?>">
                    </div>

                    <div class="col-12 mb-3">
                        <label for="description" class="form-label fw-semibold">Description <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="description" name="description"
                            placeholder="Enter service description" rows="4" required><?php echo htmlspecialchars($edit_description); ?></textarea>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="status" class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="Active" <?php echo ($edit_status == 'Active') ? 'selected' : ''; ?>>Active</option>
                            <option value="Inactive" <?php echo ($edit_status == 'Inactive') ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary fw-semibold">
                        <i class="fas fa-save"></i> <?php echo $edit_mode ? 'Update' : 'Add'; ?> Record
                    </button>
                    <?php if ($edit_mode): ?>
                        <a href="addservices.php" class="btn btn-secondary fw-semibold">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    <?php else: ?>
                        <button type="reset" class="btn btn-secondary fw-semibold">
                            <i class="fas fa-redo"></i> Clear Form
                        </button>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>


    <!-- Table Section -->
    <div class="card shadow-sm">
        <div class="card-header bg-light border-bottom">
            <h5 class="mb-0 text-dark fw-semibold">
                <i class="fas fa-list"></i> Services Records
            </h5>
        </div>

        <?php if ($read_result && mysqli_num_rows($read_result) > 0) { ?>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 5%;">ID</th>
                                <th style="width: 20%;">Service Name</th>
                                <th style="width: 15%;">Icon</th>
                                <th style="width: 30%;">Description</th>
                                <th style="width: 10%;">Status</th>
                                <th style="width: 13%;">Insert Time</th>
                                <th style="width: 7%;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($read_result)) { ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($row['id']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($row['service_name']); ?></td>
                                    <td>
                                        <?php if (!empty($row['icon'])) { ?>
                                            <i class="<?php echo htmlspecialchars($row['icon']); ?>" style="font-size: 1.4rem; color: #0d6efd;"></i>
                                        <?php } else { ?>
                                            <span class="text-muted">—</span>
                                        <?php } ?>
                                    </td>
                                    <td><?php echo nl2br(htmlspecialchars($row['description'])); ?></td>
                                    <td>
                                        <?php
                                        $badge = ($row['status'] == 'Active') ? 'success' : 'secondary';
                                        ?>
                                        <span class="badge bg-<?php echo $badge; ?>"><?php echo htmlspecialchars($row['status']); ?></span>
                                    </td>
                                    <td><small><?php echo date('d-m-Y H:i', strtotime($row['insert_time'])); ?></small></td>
                                    <td>
                                        <a href="addservices.php?edit_id=<?php echo htmlspecialchars($row['id']); ?>" class="btn btn-warning btn-sm" title="Edit"><i class="fas fa-edit"></i></a>
                                        <a href="addservices.php?delete_id=<?php echo htmlspecialchars($row['id']); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this record?');" title="Delete"><i class="fas fa-trash"></i></a>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php } else { ?>
            <div class="card-body">
                <div class="text-center py-5">
                    <i class="fas fa-inbox text-secondary" style="font-size: 48px; margin-bottom: 20px; display: block;"></i>
                    <p class="text-muted mb-0">No records found. <br><strong>Add your first Service information now!</strong></p>
                </div>
            </div>
        <?php } ?>
    </div>
</main>

<?php include("adminfooter.php"); ?>

