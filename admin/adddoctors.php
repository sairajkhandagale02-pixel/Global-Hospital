<?php include("../connection.php"); include("adminnavbar.php");

// Initialize variables
$edit_mode = false;
$edit_doctor_name = '';
$edit_specialization = '';
$edit_department = '';
$edit_experience = '';
$edit_availability = '';
$edit_image = '';

// Handle Delete Operation
if (isset($_GET['delete_id'])) {
    $delete_id = (int) $_GET['delete_id'];
    $img_query = "SELECT `doctor_image` FROM `tbldoctor` WHERE `id` = '$delete_id'";
    $img_result = mysqli_query($conn, $img_query);
    if ($img_result && mysqli_num_rows($img_result) > 0) {
        $img_row = mysqli_fetch_assoc($img_result);
        if (!empty($img_row['doctor_image']) && file_exists($img_row['doctor_image'])) { unlink($img_row['doctor_image']); }
    }
    $delete_query = "DELETE FROM `tbldoctor` WHERE `id` = '$delete_id'";
    if (mysqli_query($conn, $delete_query)) {
        echo "<script>alert('Record deleted successfully!'); window.location.href='adddoctors.php';</script>";
    } else {
        echo "<script>alert('Error deleting record: " . mysqli_error($conn) . "');</script>";
    }
}

// Handle Edit Mode
if (isset($_GET['edit_id'])) {
    $edit_id = (int) $_GET['edit_id'];
    $edit_query = "SELECT * FROM `tbldoctor` WHERE `id` = '$edit_id'";
    $edit_result = mysqli_query($conn, $edit_query);
    if ($edit_result && mysqli_num_rows($edit_result) > 0) {
        $edit_row = mysqli_fetch_assoc($edit_result);
        $edit_doctor_name = $edit_row['doctor_name'];
        $edit_specialization = $edit_row['specialization'];
        $edit_department = $edit_row['department'];
        $edit_experience = $edit_row['experience'];
        $edit_availability = $edit_row['availability'];
        $edit_image = $edit_row['doctor_image'];
        $edit_mode = true;
    }
}

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $doctor_name = mysqli_real_escape_string($conn, trim($_POST['doctor_name']));
    $specialization = mysqli_real_escape_string($conn, trim($_POST['specialization']));
    $department = mysqli_real_escape_string($conn, trim($_POST['department']));
    $experience = (int) trim($_POST['experience']);
    $availability = mysqli_real_escape_string($conn, trim($_POST['availability']));
    $image = '';
    if ($_FILES['image']['name'] != '') {
        $target_dir = "../assets/doctorimages/";
        if (!is_dir($target_dir)) { mkdir($target_dir, 0755, true); }
        $file_name = basename($_FILES["image"]["name"]);
        $target_file = $target_dir . time() . "_" . $file_name;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allowed_types = array("jpg", "jpeg", "png", "gif", "webp", "avif");
        if (in_array($imageFileType, $allowed_types)) {
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) { $image = $target_file; }
            else { echo "<script>alert('Error uploading file');</script>"; }
        } else {
            echo "<script>alert('Only image files are allowed');</script>";
        }
    }
    if (empty($doctor_name) || empty($specialization) || empty($department) || empty($availability)) {
        echo "<script>alert('Please fill all required fields');</script>";
    } else {
        if (isset($_POST['update_id']) && $_POST['update_id'] != '') {
            $update_id = (int) $_POST['update_id'];
            if ($image != '') {
                $update_query = "UPDATE `tbldoctor` SET `doctor_name`='$doctor_name', `specialization`='$specialization', `department`='$department', `experience`=$experience, `availability`='$availability', `doctor_image`='$image', `update_time`=NOW() WHERE `id`='$update_id'";
            } else {
                $update_query = "UPDATE `tbldoctor` SET `doctor_name`='$doctor_name', `specialization`='$specialization', `department`='$department', `experience`=$experience, `availability`='$availability', `update_time`=NOW() WHERE `id`='$update_id'";
            }
            if (mysqli_query($conn, $update_query)) { echo "<script>alert('Record updated!'); window.location.href='adddoctors.php';</script>"; }
            else { echo "<script>alert('Error updating record: " . mysqli_error($conn) . "');</script>"; }
        } else {
            $insert_query = "INSERT INTO `tbldoctor`(`doctor_name`,`specialization`,`department`,`experience`,`availability`,`doctor_image`,`insert_time`) VALUES ('$doctor_name','$specialization','$department',$experience,'$availability','$image',NOW())";
            if (mysqli_query($conn, $insert_query)) { echo "<script>alert('Record added!'); window.location.href='adddoctors.php';</script>"; }
            else { echo "<script>alert('Error adding record: " . mysqli_error($conn) . "');</script>"; }
        }
    }
}
?>
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
<?php
function doctorImgSrc($path) {
    if (empty($path)) { return ''; }
    // Full URL or a path that already contains a directory -> use as-is
    if (strpos($path, '://') !== false || strpos($path, '/') !== false) { return $path; }
    // Bare filename (e.g. doctor1.jpg) -> served from the public img/ folder
    return '../img/' . $path;
}
$read_result = mysqli_query($conn, "SELECT * FROM `tbldoctor` ORDER BY `insert_time` DESC");
?>
    <div class="mb-5">
        <h1 class="text-dark fw-bold mb-2"><i class="fas fa-user-md text-primary"></i> Doctors</h1>
        <a href="adddoctors.php" class="btn btn-primary"><i class="fas fa-plus me-2"></i> Add New Doctor</a>
    </div>
<?php if ($read_result && mysqli_num_rows($read_result) > 0): ?>
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header bg-light border-bottom">
                        <h5 class="mb-0"><i class="fas fa-user-md"></i> Doctor Form</h5>
                    </div>
                    <div class="card-body">
                        <form method="post" enctype="multipart/form-data">
                            <div class="mb-3"><label class="form-label">Doctor Name *</label>
                                <input type="text" class="form-control" name="doctor_name" value="<?php echo htmlspecialchars($edit_doctor_name); ?>" required></div>
                            <div class="mb-3"><label class="form-label">Specialization *</label>
                                <input type="text" class="form-control" name="specialization" value="<?php echo htmlspecialchars($edit_specialization); ?>" required></div>
                            <div class="mb-3"><label class="form-label">Department *</label>
                                <input type="text" class="form-control" name="department" value="<?php echo htmlspecialchars($edit_department); ?>" required></div>
                            <div class="mb-3"><label class="form-label">Experience (Years) *</label>
                                <input type="number" class="form-control" name="experience" min="0" max="99" value="<?php echo htmlspecialchars($edit_experience); ?>" required></div>
                            <div class="mb-3"><label class="form-label">Availability *</label>
                                <input type="text" class="form-control" name="availability" placeholder="e.g. Mon - Sat : 9:00 AM - 5:00 PM" value="<?php echo htmlspecialchars($edit_availability); ?>" required></div>
                            <div class="mb-3"><label class="form-label">Image</label>
                                <input type="file" class="form-control" name="image" accept="image/*">
                                <?php if (!empty($edit_image)): ?>
                                <img src="<?php echo htmlspecialchars(doctorImgSrc($edit_image)); ?>" alt="Image" style="max-width:150px;margin-top:10px;">
                                <?php endif; ?></div>
                            <?php if ($edit_mode): ?><input type="hidden" name="update_id" value="<?php echo $edit_id; ?>"><?php endif; ?>
                                                        <button type="submit" class="btn btn-primary w-100 mt-3">Save Doctor</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header bg-light border-bottom">
                        <h5 class="mb-0"><i class="fas fa-list"></i> Doctors List</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr><th>ID</th><th>Doctor Name</th><th>Specialization</th><th>Department</th><th>Experience</th><th>Availability</th><th>Image</th><th>Actions</th></tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = mysqli_fetch_assoc($read_result)): ?>
                                        <tr>
                                            <td><strong><?php echo htmlspecialchars($row['id']); ?></strong></td>
                                            <td><?php echo htmlspecialchars($row['doctor_name']); ?></td>
                                            <td><?php echo htmlspecialchars($row['specialization']); ?></td>
                                            <td><?php echo htmlspecialchars($row['department']); ?></td>
                                            <td><?php echo (int)$row['experience']; ?> yrs</td>
                                            <td><?php echo htmlspecialchars($row['availability']); ?></td>
                                            <td>
                                                <?php if (!empty($row['doctor_image'])): ?>
                                                <img src="<?php echo htmlspecialchars(doctorImgSrc($row['doctor_image'])); ?>" alt="Doctor" style="max-width:60px;height:50px;object-fit:cover;">
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <a href="adddoctors.php?edit_id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                                                <a href="adddoctors.php?delete_id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete?');"><i class="fas fa-trash"></i></a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="text-center py-5">
            <i class="fas fa-inbox text-secondary" style="font-size:48px;"></i>
            <p class="text-muted">No doctors found. Add your first doctor now!</p>
        </div>
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header bg-light border-bottom">
                        <h5 class="mb-0"><i class="fas fa-user-md"></i> Doctor Form</h5>
                    </div>
                    <div class="card-body">
                        <form method="post" enctype="multipart/form-data">
                            <div class="mb-3"><label class="form-label">Doctor Name *</label>
                                <input type="text" class="form-control" name="doctor_name" required></div>
                            <div class="mb-3"><label class="form-label">Specialization *</label>
                                <input type="text" class="form-control" name="specialization" required></div>
                            <div class="mb-3"><label class="form-label">Department *</label>
                                <input type="text" class="form-control" name="department" required></div>
                            <div class="mb-3"><label class="form-label">Experience (Years) *</label>
                                <input type="number" class="form-control" name="experience" min="0" max="99" required></div>
                            <div class="mb-3"><label class="form-label">Availability *</label>
                                <input type="text" class="form-control" name="availability" placeholder="e.g. Mon - Sat : 9:00 AM - 5:00 PM" required></div>
                            <div class="mb-3"><label class="form-label">Image</label>
                                <input type="file" class="form-control" name="image" accept="image/*"></div>
                            <button type="submit" class="btn btn-primary w-100 mt-3">Save Doctor</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</main>

<?php include("adminfooter.php"); ?>