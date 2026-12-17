<?php include("../connection.php"); include("adminnavbar.php");

// Initialize variables
$edit_mode = false;
$edit_title = '';
$edit_description = '';
$edit_category = '';
$edit_media_type = 'Photo';
$edit_image = '';
$edit_status = 'Active';

// Handle Delete Operation
if (isset($_GET['delete_id'])) {
    $delete_id = (int) $_GET['delete_id'];
    $img_query = "SELECT `image` FROM `tblgallery` WHERE `id` = '$delete_id'";
    $img_result = mysqli_query($conn, $img_query);
    if ($img_result && mysqli_num_rows($img_result) > 0) {
        $img_row = mysqli_fetch_assoc($img_result);
        if (!empty($img_row['image']) && file_exists($img_row['image'])) { unlink($img_row['image']); }
    }
    $delete_query = "DELETE FROM `tblgallery` WHERE `id` = '$delete_id'";
    if (mysqli_query($conn, $delete_query)) {
        echo "<script>alert('Record deleted successfully!'); window.location.href='addgallery.php';</script>";
    } else { echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>"; }
}

// Handle Edit Mode
if (isset($_GET['edit_id'])) {
    $edit_id = (int) $_GET['edit_id'];
    $edit_query = "SELECT * FROM `tblgallery` WHERE `id` = '$edit_id'";
    $edit_result = mysqli_query($conn, $edit_query);
    if ($edit_result && mysqli_num_rows($edit_result) > 0) {
        $edit_row = mysqli_fetch_assoc($edit_result);
        $edit_title = $edit_row['title'];
        $edit_description = $edit_row['description'];
        $edit_category = $edit_row['category'];
        $edit_media_type = $edit_row['media_type'];
        $edit_image = $edit_row['image'];
        $edit_status = $edit_row['status'];
        $edit_mode = true;
    }
}

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = mysqli_real_escape_string($conn, trim($_POST['title']));
    $description = mysqli_real_escape_string($conn, trim($_POST['description']));
    $category = mysqli_real_escape_string($conn, trim($_POST['category']));
    $media_type = ($_POST['media_type'] == 'Video') ? 'Video' : 'Photo';
    $status = ($_POST['status'] == 'Inactive') ? 'Inactive' : 'Active';
    $image = '';
    if ($_FILES['image']['name'] != '') {
        $target_dir = "../assets/galleryimages/";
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
    if (empty($title) || empty($category)) {
        echo "<script>alert('Please fill all required fields');</script>";
    } else {
        if (isset($_POST['update_id']) && $_POST['update_id'] != '') {
            $update_id = (int) $_POST['update_id'];
            if ($image == '') {
                // Keep the existing image if no new file was uploaded
                $old_img_query = "SELECT `image` FROM `tblgallery` WHERE `id` = '$update_id'";
                $old_img_result = mysqli_query($conn, $old_img_query);
                if ($old_img_result && mysqli_num_rows($old_img_result) > 0) {
                    $old_img_row = mysqli_fetch_assoc($old_img_result);
                    $image = $old_img_row['image'];
                }
            }
            $update_query = "UPDATE `tblgallery` SET `title`='$title', `description`='$description', `category`='$category', `media_type`='$media_type', `image`='$image', `status`='$status', `update_time`=NOW() WHERE `id`='$update_id'";
            if (mysqli_query($conn, $update_query)) { echo "<script>alert('Record updated!'); window.location.href='addgallery.php';</script>"; }
            else { echo "<script>alert('Error updating record: " . mysqli_error($conn) . "');</script>"; }
        } else {
            $insert_query = "INSERT INTO `tblgallery`(`title`,`description`,`category`,`media_type`,`image`,`status`,`insert_time`) VALUES ('$title','$description','$category','$media_type','$image','$status',NOW())";
            if (mysqli_query($conn, $insert_query)) { echo "<script>alert('Record added!'); window.location.href='addgallery.php';</script>"; }
            else { echo "<script>alert('Error adding record: " . mysqli_error($conn) . "');</script>"; }
        }
    }
}
?>
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="mb-5">
        <h1 class="text-dark fw-bold mb-2"><i class="fas fa-image text-primary"></i> Gallery</h1>
        <a href="addgallery.php" class="btn btn-primary"><i class="fas fa-plus me-2"></i> Add New Gallery Image</a>
    </div>
<?php $read_result = mysqli_query($conn, "SELECT * FROM `tblgallery` ORDER BY `insert_time` DESC"); ?>
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header bg-light border-bottom">
                    <h5 class="mb-0"><i class="fas fa-image"></i> Gallery Form</h5>
                </div>
                <div class="card-body">
                    <form method="post" enctype="multipart/form-data">
                        <div class="mb-3"><label class="form-label">Title *</label>
                            <input type="text" class="form-control" name="title" value="<?php echo htmlspecialchars($edit_title); ?>" required></div>
                        <div class="mb-3"><label class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="3"><?php echo htmlspecialchars($edit_description); ?></textarea></div>
                        <div class="mb-3"><label class="form-label">Category *</label>
                            <input type="text" class="form-control" name="category" value="<?php echo htmlspecialchars($edit_category); ?>" placeholder="e.g. ICU, Operation Theatre, Rooms, Laboratory, Reception" required></div>
                        <div class="mb-3"><label class="form-label">Media Type</label>
                            <select class="form-select" name="media_type">
                                <option value="Photo" <?php echo ($edit_media_type != 'Video' || !$edit_mode) ? 'selected' : ''; ?>>Photo</option>
                                <option value="Video" <?php echo ($edit_media_type == 'Video' && $edit_mode) ? 'selected' : ''; ?>>Video</option>
                            </select></div>
                        <div class="mb-3"><label class="form-label">Image</label>
                            <input type="file" class="form-control" name="image" accept="image/*">
                            <?php if (!empty($edit_image)): ?>
                            <img src="<?php echo htmlspecialchars($edit_image); ?>" alt="Image" style="max-width:150px;margin-top:10px;">
                            <?php endif; ?></div>
                        <div class="mb-3"><label class="form-label">Status</label>
                            <select class="form-select" name="status">
                                <option value="Active" <?php echo ($edit_status == 'Active' || !$edit_mode) ? 'selected' : ''; ?>>Active</option>
                                <option value="Inactive" <?php echo ($edit_status == 'Inactive' && $edit_mode) ? 'selected' : ''; ?>>Inactive</option>
                            </select></div>
                        <?php if ($edit_mode): ?><input type="hidden" name="update_id" value="<?php echo $edit_id; ?>"><?php endif; ?>
                        <button type="submit" class="btn btn-primary w-100 mt-3">Save Gallery</button>
                        </form>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header bg-light border-bottom">
                    <h5 class="mb-0"><i class="fas fa-list"></i> Gallery List</h5>
                </div>
                <div class="card-body">
                    <?php if ($read_result && mysqli_num_rows($read_result) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr><th>ID</th><th>Title</th><th>Category</th><th>Media Type</th><th>Image</th><th>Status</th><th>Actions</th></tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = mysqli_fetch_assoc($read_result)): ?>
                                        <tr>
                                            <td><strong><?php echo htmlspecialchars($row['id']); ?></strong></td>
                                            <td><?php echo htmlspecialchars($row['title']); ?></td>
                                            <td><?php echo htmlspecialchars($row['category']); ?></td>
                                            <td><?php echo htmlspecialchars($row['media_type']); ?></td>
                                            <td>
                                                <?php if (!empty($row['image'])): ?>
                                                <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="Image" style="max-width:80px;height:50px;object-fit:cover;">
                                                <?php endif; ?>
                                            </td>
                                            <td><span class="badge bg-<?php echo ($row['status']=='Active')?'success':'secondary'; ?>"><?php echo htmlspecialchars($row['status']); ?></span></td>
                                            <td>
                                                <a href="addgallery.php?edit_id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                                                <a href="addgallery.php?delete_id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete?');"><i class="fas fa-trash"></i></a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="fas fa-folder-open text-secondary" style="font-size:48px;"></i>
                            <p class="text-muted">No gallery images found.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</main>
<?php include("adminfooter.php"); ?>