<?php
include("../connection.php");
include("adminnavbar.php");

// Initialize variables
$edit_mode = false;
$edit_news_title = '';
$edit_news_date = '';
$edit_description = '';
$edit_image = '';
$edit_status = 'Published';

// Handle Delete Operation
if (isset($_GET['delete_id'])) {
    $delete_id = (int) $_GET['delete_id'];

    // Get the image path before deleting
    $img_query = "SELECT `image` FROM `tblnews` WHERE `id` = '$delete_id'";
    $img_result = mysqli_query($conn, $img_query);
    if ($img_result && mysqli_num_rows($img_result) > 0) {
        $img_row = mysqli_fetch_assoc($img_result);
        if (!empty($img_row['image']) && file_exists($img_row['image'])) {
            unlink($img_row['image']);
        }
    }

    // Delete record
    $delete_query = "DELETE FROM `tblnews` WHERE `id` = '$delete_id'";
    if (mysqli_query($conn, $delete_query)) {
        echo "<script>alert('Record deleted successfully!'); window.location.href='addnews.php';</script>";
    } else {
        echo "<script>alert('Error deleting record: " . mysqli_error($conn) . "');</script>";
    }
}

// Handle Edit Mode - Load Data
if (isset($_GET['edit_id'])) {
    $edit_id = (int) $_GET['edit_id'];
    $edit_query = "SELECT * FROM `tblnews` WHERE `id` = '$edit_id'";
    $edit_result = mysqli_query($conn, $edit_query);

    if ($edit_result && mysqli_num_rows($edit_result) > 0) {
        $edit_row = mysqli_fetch_assoc($edit_result);
        $edit_news_title = $edit_row['news_title'];
        $edit_news_date = $edit_row['news_date'];
        $edit_description = $edit_row['description'];
        $edit_image = $edit_row['image'];
        $edit_status = $edit_row['status'];
        $edit_mode = true;
    }
}

// Handle Form Submission (Create/Update)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Escape all inputs to prevent SQL errors/injection
    $news_title   = mysqli_real_escape_string($conn, trim($_POST['news_title']));
    $news_date    = !empty($_POST['news_date']) ? mysqli_real_escape_string($conn, trim($_POST['news_date'])) : date('Y-m-d');
    $description  = mysqli_real_escape_string($conn, trim($_POST['description']));
    $status       = ($_POST['status'] == 'Draft') ? 'Draft' : 'Published';
    $image = '';

    // Handle file upload
    if ($_FILES['image']['name'] != '') {
        $target_dir = "../assets/newsimages/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0755, true);
        }
        $file_name = basename($_FILES["image"]["name"]);
        $target_file = $target_dir . time() . "_" . $file_name;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allowed_types = array("jpg", "jpeg", "png", "gif", "webp", "avif");

        if (in_array($imageFileType, $allowed_types)) {
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                $image = $target_file;
            } else {
                echo "<script>alert('Error uploading file');</script>";
            }
        } else {
            echo "<script>alert('Only image files are allowed');</script>";
        }
    }

    // Validate form inputs
    if (empty($news_title) || empty($description)) {
        echo "<script>alert('Please fill all required fields');</script>";
    } else {
        // UPDATE Operation
        if (isset($_POST['update_id']) && $_POST['update_id'] != '') {
            $update_id = (int) $_POST['update_id'];

            if ($image != '') {
                // Get old image path to delete it
                $old_img_query = "SELECT `image` FROM `tblnews` WHERE `id` = '$update_id'";
                $old_img_result = mysqli_query($conn, $old_img_query);
                if ($old_img_result && mysqli_num_rows($old_img_result) > 0) {
                    $old_img_row = mysqli_fetch_assoc($old_img_result);
                    if (!empty($old_img_row['image']) && file_exists($old_img_row['image'])) {
                        unlink($old_img_row['image']);
                    }
                }
                $update_query = "UPDATE `tblnews` SET `news_title` = '$news_title', `news_date` = '$news_date', `description` = '$description', `image` = '$image', `status` = '$status', `update_time` = NOW() WHERE `id` = '$update_id'";
            } else {
                $update_query = "UPDATE `tblnews` SET `news_title` = '$news_title', `news_date` = '$news_date', `description` = '$description', `status` = '$status', `update_time` = NOW() WHERE `id` = '$update_id'";
            }

            if (mysqli_query($conn, $update_query)) {
                echo "<script>alert('Record updated successfully!'); window.location.href='addnews.php';</script>";
            } else {
                echo "<script>alert('Error updating record: " . mysqli_error($conn) . "');</script>";
            }
        }
        // INSERT Operation
        else {
            if ($image != '') {
                $insert_query = "INSERT INTO `tblnews`(`news_title`, `news_date`, `description`, `image`, `status`, `insert_time`, `update_time`) VALUES ('$news_title','$news_date','$description','$image','$status',NOW(),NOW())";

                if (mysqli_query($conn, $insert_query)) {
                    echo "<script>alert('Record added successfully!'); window.location.href='addnews.php';</script>";
                } else {
                    echo "<script>alert('Error adding record: " . mysqli_error($conn) . "');</script>";
                }
            } else {
                echo "<script>alert('News image is required for new records');</script>";
            }
        }
    }
}

// Read Operation - Fetch all records
$read_query = "SELECT * FROM `tblnews` ORDER BY `insert_time` DESC";
$read_result = mysqli_query($conn, $read_query);
?>
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <style>
        .photo-preview { max-width: 80px; height: 80px; object-fit: contain; border-radius: 4px; }
    </style>

    <!-- Page Header -->
    <div class="mb-5">
        <h1 class="text-dark fw-bold mb-2"><i class="fas fa-newspaper text-primary"></i> News Management</h1>
        <p class="text-muted">Add, edit and manage hospital news</p>
    </div>

    <!-- Form Section -->
    <div class="card shadow-sm mb-5">
        <div class="card-header bg-light border-bottom">
            <h5 class="mb-0 text-dark fw-semibold">
                <?php echo $edit_mode ? '<i class="fas fa-edit"></i> Edit News' : '<i class="fas fa-plus-circle"></i> Add New News'; ?>
            </h5>
        </div>
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
                <?php if ($edit_mode): ?>
                    <input type="hidden" name="update_id" value="<?php echo htmlspecialchars($edit_id); ?>">
                <?php endif; ?>

                <div class="row">
                    <div class="col-md-8 mb-3">
                        <label for="news_title" class="form-label fw-semibold">News Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="news_title" name="news_title"
                            placeholder="Enter news title" value="<?php echo htmlspecialchars($edit_news_title); ?>" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="news_date" class="form-label fw-semibold">News Date</label>
                        <input type="date" class="form-control" id="news_date" name="news_date"
                            value="<?php echo htmlspecialchars($edit_news_date); ?>">
                    </div>

                    <div class="col-12 mb-3">
                        <label for="description" class="form-label fw-semibold">Description <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="description" name="description"
                            placeholder="Enter news description" rows="4" required><?php echo htmlspecialchars($edit_description); ?></textarea>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="status" class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="Published" <?php echo ($edit_status == 'Published') ? 'selected' : ''; ?>>Published</option>
                            <option value="Draft" <?php echo ($edit_status == 'Draft') ? 'selected' : ''; ?>>Draft</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="image" class="form-label fw-semibold">
                            News Image <?php echo !$edit_mode ? '<span class="text-danger">*</span>' : ''; ?>
                        </label>

                        <?php if ($edit_mode && $edit_image): ?>
                            <div class="mb-3">
                                <p class="text-muted mb-2" style="font-size: 14px;">Current Image:</p>
                                <img src="<?php echo htmlspecialchars($edit_image); ?>" alt="Current Image" class="photo-preview">
                            </div>
                            <p class="text-muted mb-3" style="font-size: 13px;">Upload a new image to replace the current one</p>
                        <?php endif; ?>

                        <div class="mb-2">
                            <input type="file" id="image" name="image" accept="image/*"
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
                        <a href="addnews.php" class="btn btn-secondary fw-semibold">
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
                <i class="fas fa-list"></i> News Records
            </h5>
        </div>

        <?php if ($read_result && mysqli_num_rows($read_result) > 0) { ?>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 5%;">ID</th>
                                <th style="width: 22%;">News Title</th>
                                <th style="width: 10%;">Date</th>
                                <th style="width: 25%;">Description</th>
                                <th style="width: 10%;">Image</th>
                                <th style="width: 10%;">Status</th>
                                <th style="width: 13%;">Insert Time</th>
                                <th style="width: 5%;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($read_result)) { ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($row['id']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($row['news_title']); ?></td>
                                    <td><?php echo date('d-m-Y', strtotime($row['news_date'])); ?></td>
                                    <td><?php echo nl2br(htmlspecialchars($row['description'])); ?></td>
                                    <td>
                                        <?php if (!empty($row['image'])) { ?>
                                            <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="Image" class="photo-preview">
                                        <?php } else { ?>
                                            <span class="text-muted">No image</span>
                                        <?php } ?>
                                    </td>
                                    <td>
                                        <?php $badge = ($row['status'] == 'Published') ? 'success' : 'secondary'; ?>
                                        <span class="badge bg-<?php echo $badge; ?>"><?php echo htmlspecialchars($row['status']); ?></span>
                                    </td>
                                    <td><small><?php echo date('d-m-Y H:i', strtotime($row['insert_time'])); ?></small></td>
                                    <td>
                                        <a href="addnews.php?edit_id=<?php echo htmlspecialchars($row['id']); ?>" class="btn btn-warning btn-sm" title="Edit"><i class="fas fa-edit"></i></a>
                                        <a href="addnews.php?delete_id=<?php echo htmlspecialchars($row['id']); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this record?');" title="Delete"><i class="fas fa-trash"></i></a>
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
                    <p class="text-muted mb-0">No records found. <br><strong>Add your first News information now!</strong></p>
                </div>
            </div>
        <?php } ?>
    </div>
</main>

<?php include("adminfooter.php"); ?>

