<?php
include("../connection.php");
include("adminnavbar.php");

// Initialize variables
$edit_mode = false;
$edit_patient_name = '';
$edit_rating = 5;
$edit_feedback = '';
$edit_patient_image = '';
$edit_status = 'Active';

// Handle Delete Operation
if (isset($_GET['delete_id'])) {
    $delete_id = (int) $_GET['delete_id'];

    // Get the patient image path before deleting
    $img_query = "SELECT `patient_image` FROM `tbltestimonial` WHERE `id` = '$delete_id'";
    $img_result = mysqli_query($conn, $img_query);
    if ($img_result && mysqli_num_rows($img_result) > 0) {
        $img_row = mysqli_fetch_assoc($img_result);
        if (!empty($img_row['patient_image']) && file_exists($img_row['patient_image'])) {
            unlink($img_row['patient_image']);
        }
    }

    // Delete record
    $delete_query = "DELETE FROM `tbltestimonial` WHERE `id` = '$delete_id'";
    if (mysqli_query($conn, $delete_query)) {
        echo "<script>alert('Record deleted successfully!'); window.location.href='addreviews.php';</script>";
    } else {
        echo "<script>alert('Error deleting record: " . mysqli_error($conn) . "');</script>";
    }
}

// Handle Edit Mode - Load Data
if (isset($_GET['edit_id'])) {
    $edit_id = (int) $_GET['edit_id'];
    $edit_query = "SELECT * FROM `tbltestimonial` WHERE `id` = '$edit_id'";
    $edit_result = mysqli_query($conn, $edit_query);

    if ($edit_result && mysqli_num_rows($edit_result) > 0) {
        $edit_row = mysqli_fetch_assoc($edit_result);
        $edit_patient_name = $edit_row['patient_name'];
        $edit_rating = $edit_row['rating'];
        $edit_feedback = $edit_row['feedback'];
        $edit_patient_image = $edit_row['patient_image'];
        $edit_status = $edit_row['status'];
        $edit_mode = true;
    }
}

// Handle Form Submission (Create/Update)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Escape all inputs to prevent SQL errors/injection
    $patient_name = mysqli_real_escape_string($conn, trim($_POST['patient_name']));
    $feedback     = mysqli_real_escape_string($conn, trim($_POST['feedback']));
    $rating       = (int) $_POST['rating'];
    if ($rating < 1 || $rating > 5) { $rating = 5; }
    $status       = ($_POST['status'] == 'Inactive') ? 'Inactive' : 'Active';
    $patient_image = '';

    // Handle file upload
    if ($_FILES['patient_image']['name'] != '') {
        $target_dir = "../assets/reviewimages/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0755, true);
        }
        $file_name = basename($_FILES["patient_image"]["name"]);
        $target_file = $target_dir . time() . "_" . $file_name;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allowed_types = array("jpg", "jpeg", "png", "gif", "webp", "avif");

        if (in_array($imageFileType, $allowed_types)) {
            if (move_uploaded_file($_FILES["patient_image"]["tmp_name"], $target_file)) {
                $patient_image = $target_file;
            } else {
                echo "<script>alert('Error uploading file');</script>";
            }
        } else {
            echo "<script>alert('Only image files are allowed');</script>";
        }
    }

    // Validate form inputs
    if (empty($patient_name) || empty($feedback)) {
        echo "<script>alert('Please fill all required fields');</script>";
    } else {
        // UPDATE Operation
        if (isset($_POST['update_id']) && $_POST['update_id'] != '') {
            $update_id = (int) $_POST['update_id'];

            if ($patient_image != '') {
                // Get old image path to delete it
                $old_img_query = "SELECT `patient_image` FROM `tbltestimonial` WHERE `id` = '$update_id'";
                $old_img_result = mysqli_query($conn, $old_img_query);
                if ($old_img_result && mysqli_num_rows($old_img_result) > 0) {
                    $old_img_row = mysqli_fetch_assoc($old_img_result);
                    if (!empty($old_img_row['patient_image']) && file_exists($old_img_row['patient_image'])) {
                        unlink($old_img_row['patient_image']);
                    }
                }
                $update_query = "UPDATE `tbltestimonial` SET `patient_name` = '$patient_name', `rating` = '$rating', `feedback` = '$feedback', `patient_image` = '$patient_image', `status` = '$status', `update_time` = NOW() WHERE `id` = '$update_id'";
            } else {
                $update_query = "UPDATE `tbltestimonial` SET `patient_name` = '$patient_name', `rating` = '$rating', `feedback` = '$feedback', `status` = '$status', `update_time` = NOW() WHERE `id` = '$update_id'";
            }

            if (mysqli_query($conn, $update_query)) {
                echo "<script>alert('Record updated successfully!'); window.location.href='addreviews.php';</script>";
            } else {
                echo "<script>alert('Error updating record: " . mysqli_error($conn) . "');</script>";
            }
        }
        // INSERT Operation
        else {
            if ($patient_image != '') {
                $insert_query = "INSERT INTO `tbltestimonial`(`patient_name`, `rating`, `feedback`, `patient_image`, `status`, `insert_time`, `update_time`) VALUES ('$patient_name','$rating','$feedback','$patient_image','$status',NOW(),NOW())";

                if (mysqli_query($conn, $insert_query)) {
                    echo "<script>alert('Record added successfully!'); window.location.href='addreviews.php';</script>";
                } else {
                    echo "<script>alert('Error adding record: " . mysqli_error($conn) . "');</script>";
                }
            } else {
                echo "<script>alert('Patient image is required for new records');</script>";
            }
        }
    }
}

// Read Operation - Fetch all records
$read_query = "SELECT * FROM `tbltestimonial` ORDER BY `insert_time` DESC";
$read_result = mysqli_query($conn, $read_query);
?>
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <style>
        .photo-preview { max-width: 60px; height: 60px; object-fit: contain; border-radius: 50%; }
    </style>

    <!-- Page Header -->
    <div class="mb-5">
        <h1 class="text-dark fw-bold mb-2"><i class="fas fa-star text-warning"></i> Reviews Management</h1>
        <p class="text-muted">Add, edit and manage patient reviews (testimonials)</p>
    </div>

    <!-- Form Section -->
    <div class="card shadow-sm mb-5">
        <div class="card-header bg-light border-bottom">
            <h5 class="mb-0 text-dark fw-semibold">
                <?php echo $edit_mode ? '<i class="fas fa-edit"></i> Edit Review' : '<i class="fas fa-plus-circle"></i> Add New Review'; ?>
            </h5>
        </div>
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
                <?php if ($edit_mode): ?>
                    <input type="hidden" name="update_id" value="<?php echo htmlspecialchars($edit_id); ?>">
                <?php endif; ?>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="patient_name" class="form-label fw-semibold">Patient Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="patient_name" name="patient_name"
                            placeholder="Enter patient name" value="<?php echo htmlspecialchars($edit_patient_name); ?>" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="rating" class="form-label fw-semibold">Rating <span class="text-danger">*</span></label>
                        <select class="form-select" id="rating" name="rating" required>
                            <?php for ($i = 1; $i <= 5; $i++) { ?>
                                <option value="<?php echo $i; ?>" <?php echo ($edit_rating == $i) ? 'selected' : ''; ?>>
                                    <?php echo $i; ?> Star<?php echo $i > 1 ? 's' : ''; ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="col-12 mb-3">
                        <label for="feedback" class="form-label fw-semibold">Feedback <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="feedback" name="feedback"
                            placeholder="Enter patient review" rows="4" required><?php echo htmlspecialchars($edit_feedback); ?></textarea>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="status" class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="Active" <?php echo ($edit_status == 'Active') ? 'selected' : ''; ?>>Active</option>
                            <option value="Inactive" <?php echo ($edit_status == 'Inactive') ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="patient_image" class="form-label fw-semibold">
                            Patient Image <?php echo !$edit_mode ? '<span class="text-danger">*</span>' : ''; ?>
                        </label>

                        <?php if ($edit_mode && $edit_patient_image): ?>
                            <div class="mb-3">
                                <p class="text-muted mb-2" style="font-size: 14px;">Current Image:</p>
                                <img src="<?php echo htmlspecialchars($edit_patient_image); ?>" alt="Current Image" class="photo-preview">
                            </div>
                            <p class="text-muted mb-3" style="font-size: 13px;">Upload a new image to replace the current one</p>
                        <?php endif; ?>

                        <div class="mb-2">
                            <input type="file" id="patient_image" name="patient_image" accept="image/*"
                                class="form-control" <?php echo !$edit_mode ? 'required' : ''; ?>>
                        </div>
                        <small class="form-text text-muted d-block">Supported formats: JPG, JPEG, PNG, GIF, WebP, AVIF.</small>
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary fw-semibold">
                        <i class="fas fa-save"></i> <?php echo $edit_mode ? 'Update' : 'Add'; ?> Record
                    </button>
                    <?php if ($edit_mode): ?>
                        <a href="addreviews.php" class="btn btn-secondary fw-semibold">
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
                <i class="fas fa-list"></i> Reviews Records
            </h5>
        </div>

        <?php if ($read_result && mysqli_num_rows($read_result) > 0) { ?>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 5%;">ID</th>
                                <th style="width: 15%;">Patient Name</th>
                                <th style="width: 8%;">Rating</th>
                                <th style="width: 30%;">Feedback</th>
                                <th style="width: 10%;">Image</th>
                                <th style="width: 10%;">Status</th>
                                <th style="width: 12%;">Insert Time</th>
                                <th style="width: 10%;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($read_result)) { ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($row['id']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($row['patient_name']); ?></td>
                                    <td class="text-warning"><?php echo str_repeat('&#9733;', (int) $row['rating']); ?></td>
                                    <td><?php echo nl2br(htmlspecialchars($row['feedback'])); ?></td>
                                    <td>
                                        <?php if (!empty($row['patient_image'])) { ?>
                                            <img src="<?php echo htmlspecialchars($row['patient_image']); ?>" alt="Patient" class="photo-preview">
                                        <?php } else { ?>
                                            <span class="text-muted">No image</span>
                                        <?php } ?>
                                    </td>
                                    <td>
                                        <?php $badge = ($row['status'] == 'Active') ? 'success' : 'secondary'; ?>
                                        <span class="badge bg-<?php echo $badge; ?>"><?php echo htmlspecialchars($row['status']); ?></span>
                                    </td>
                                    <td><small><?php echo date('d-m-Y H:i', strtotime($row['insert_time'])); ?></small></td>
                                    <td>
                                        <a href="addreviews.php?edit_id=<?php echo htmlspecialchars($row['id']); ?>" class="btn btn-warning btn-sm" title="Edit"><i class="fas fa-edit"></i></a>
                                        <a href="addreviews.php?delete_id=<?php echo htmlspecialchars($row['id']); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this record?');" title="Delete"><i class="fas fa-trash"></i></a>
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
                    <p class="text-muted mb-0">No records found. <br><strong>Add your first Review information now!</strong></p>
                </div>
            </div>
        <?php } ?>
    </div>
</main>

<?php include("adminfooter.php"); ?>

