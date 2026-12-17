
<?php
include("../connection.php");
include("adminnavbar.php");

// Initialize variables
$edit_mode = false;
$edit_title = '';
$edit_subtitle = '';
$edit_image = '';
$edit_description1 = '';
$edit_description2 = '';

// Handle Delete Operation
if (isset($_GET['delete_id'])) {
    $delete_id = (int) $_GET['delete_id'];

    // Get the image path before deleting
    $img_query = "SELECT `image` FROM `tblabout` WHERE `id` = '$delete_id'";
    $img_result = mysqli_query($conn, $img_query);

    if ($img_result && mysqli_num_rows($img_result) > 0) {
        $img_row = mysqli_fetch_assoc($img_result);
        if (!empty($img_row['image']) && file_exists($img_row['image'])) {
            unlink($img_row['image']);
        }
    }

    // Delete record
    $delete_query = "DELETE FROM `tblabout` WHERE `id` = '$delete_id'";
    if (mysqli_query($conn, $delete_query)) {
        echo "<script>alert('Record deleted successfully!'); window.location.href='addabout.php';</script>";
    } else {
        echo "<script>alert('Error deleting record: " . mysqli_error($conn) . "');</script>";
    }
}

// Handle Edit Mode - Load Data
if (isset($_GET['edit_id'])) {
    $edit_id = (int) $_GET['edit_id'];

    $edit_query = "SELECT * FROM `tblabout` WHERE `id` = '$edit_id'";
    $edit_result = mysqli_query($conn, $edit_query);

    if ($edit_result && mysqli_num_rows($edit_result) > 0) {
        $edit_row = mysqli_fetch_assoc($edit_result);
        $edit_title = $edit_row['title'];
        $edit_subtitle = $edit_row['subtitle'];
        $edit_image = $edit_row['image'];
        $edit_description1 = $edit_row['description1'];
        $edit_description2 = $edit_row['description2'];
        $edit_mode = true;
    }
}

// Handle Form Submission (Create/Update)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Escape all inputs to prevent SQL errors/injection
    $title        = mysqli_real_escape_string($conn, trim($_POST['title']));
    $subtitle     = mysqli_real_escape_string($conn, trim($_POST['subtitle']));
    $description1 = mysqli_real_escape_string($conn, trim($_POST['description1']));
    $description2 = mysqli_real_escape_string($conn, trim($_POST['description2']));
    $image = '';

    // Handle file upload
    if ($_FILES['image']['name'] != '') {
        $target_dir = "../assets/aboutimages/";

        // Create directory if it doesn't exist
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0755, true);
        }

        $file_name = basename($_FILES["image"]["name"]);
        $target_file = $target_dir . time() . "_" . $file_name;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Validate file type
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
    if (empty($title) || empty($description1)) {
        echo "<script>alert('Please fill all required fields');</script>";
    } else {
        // UPDATE Operation
        if (isset($_POST['update_id']) && $_POST['update_id'] != '') {
            $update_id = (int) $_POST['update_id'];

            if ($image != '') {
                // Get old image path to delete it
                $old_img_query = "SELECT `image` FROM `tblabout` WHERE `id` = '$update_id'";
                $old_img_result = mysqli_query($conn, $old_img_query);

                if ($old_img_result && mysqli_num_rows($old_img_result) > 0) {
                    $old_img_row = mysqli_fetch_assoc($old_img_result);
                    if (!empty($old_img_row['image']) && file_exists($old_img_row['image'])) {
                        unlink($old_img_row['image']);
                    }
                }

                // Update with image
                $update_query = "UPDATE `tblabout` SET `title` = '$title', `subtitle` = '$subtitle', `image` = '$image', `description1` = '$description1', `description2` = '$description2', `update_time` = NOW() WHERE `id` = '$update_id'";
            } else {
                // Update without image
                $update_query = "UPDATE `tblabout` SET `title` = '$title', `subtitle` = '$subtitle', `description1` = '$description1', `description2` = '$description2', `update_time` = NOW() WHERE `id` = '$update_id'";
            }

            if (mysqli_query($conn, $update_query)) {
                echo "<script>alert('Record updated successfully!'); window.location.href='addabout.php';</script>";
            } else {
                echo "<script>alert('Error updating record: " . mysqli_error($conn) . "');</script>";
            }
        }
        // INSERT Operation
        else {
            if ($image != '') {
                $insert_query = "INSERT INTO `tblabout`(`title`, `subtitle`, `image`, `description1`, `description2`, `insert_time`, `update_time`) VALUES ('$title','$subtitle','$image','$description1','$description2',NOW(),NOW())";

                if (mysqli_query($conn, $insert_query)) {
                    echo "<script>alert('Record added successfully!'); window.location.href='addabout.php';</script>";
                } else {
                    echo "<script>alert('Error adding record: " . mysqli_error($conn) . "');</script>";
                }
            } else {
                echo "<script>alert('About image is required for new records');</script>";
            }
        }
    }
}

// Read Operation - Fetch all records
$read_query = "SELECT * FROM `tblabout` ORDER BY `insert_time` DESC";
$read_result = mysqli_query($conn, $read_query);
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <style>
        .photo-preview { max-width: 80px; height: 80px; object-fit: contain; border-radius: 4px; }
    </style>

    <!-- Page Header -->
    <div class="mb-5">
        <h1 class="text-dark fw-bold mb-2"><i class="fas fa-info-circle text-primary"></i> About Us Management</h1>
        <p class="text-muted">Add, edit and manage hospital information</p>
    </div>

    <!-- Form Section -->
    <div class="card shadow-sm mb-5">
        <div class="card-header bg-light border-bottom">
            <h5 class="mb-0 text-dark fw-semibold">
                <?php echo $edit_mode ? '<i class="fas fa-edit"></i> Edit About Us' : '<i class="fas fa-plus-circle"></i> Add New About Us'; ?>
            </h5>
        </div>
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
                <?php if ($edit_mode): ?>
                    <input type="hidden" name="update_id" value="<?php echo htmlspecialchars($edit_id); ?>">
                <?php endif; ?>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="title" class="form-label fw-semibold">Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="title" name="title"
                            placeholder="Enter title (e.g. Global Hospital)" value="<?php echo htmlspecialchars($edit_title); ?>" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="subtitle" class="form-label fw-semibold">Subtitle</label>
                        <input type="text" class="form-control" id="subtitle" name="subtitle"
                            placeholder="Enter subtitle (e.g. Providing Quality Healthcare)" value="<?php echo htmlspecialchars($edit_subtitle); ?>">
                    </div>

                    <div class="col-12 mb-3">
                        <label for="description1" class="form-label fw-semibold">Description 1 <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="description1" name="description1"
                            placeholder="Enter first paragraph" rows="4" required><?php echo htmlspecialchars($edit_description1); ?></textarea>
                    </div>

                    <div class="col-12 mb-3">
                        <label for="description2" class="form-label fw-semibold">Description 2</label>
                        <textarea class="form-control" id="description2" name="description2"
                            placeholder="Enter second paragraph" rows="4"><?php echo htmlspecialchars($edit_description2); ?></textarea>
                    </div>

                    <div class="col-12 mb-3">
                        <label for="image" class="form-label fw-semibold">
                            Image <?php echo !$edit_mode ? '<span class="text-danger">*</span>' : ''; ?>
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
                        <small class="form-text text-muted d-block">
                            Supported formats: JPG, JPEG, PNG, GIF, WebP, AVIF.
                        </small>
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary fw-semibold">
                        <i class="fas fa-save"></i> <?php echo $edit_mode ? 'Update' : 'Add'; ?> Record
                    </button>
                    <?php if ($edit_mode): ?>
                        <a href="addabout.php" class="btn btn-secondary fw-semibold">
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
                <i class="fas fa-list"></i> About Us Records
            </h5>
        </div>

        <?php if ($read_result && mysqli_num_rows($read_result) > 0) { ?>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 4%;">ID</th>
                                <th style="width: 15%;">Title</th>
                                <th style="width: 15%;">Subtitle</th>
                                <th style="width: 10%;">Image</th>
                                <th style="width: 20%;">Description 1</th>
                                <th style="width: 18%;">Description 2</th>
                                <th style="width: 9%;">Insert Time</th>
                                <th style="width: 5%;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($read_result)) { ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($row['id']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                                    <td><?php echo htmlspecialchars($row['subtitle']); ?></td>
                                    <td>
                                        <?php if (!empty($row['image'])) { ?>
                                            <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="Image" class="photo-preview">
                                        <?php } else { ?>
                                            <span class="text-muted">No image</span>
                                        <?php } ?>
                                    </td>
                                    <td><?php echo nl2br(htmlspecialchars($row['description1'])); ?></td>
                                    <td><?php echo nl2br(htmlspecialchars($row['description2'])); ?></td>
                                    <td><small><?php echo date('d-m-Y H:i', strtotime($row['insert_time'])); ?></small></td>
                                    <td>
                                        <a href="addabout.php?edit_id=<?php echo htmlspecialchars($row['id']); ?>" class="btn btn-warning btn-sm" title="Edit"><i class="fas fa-edit"></i></a>
                                        <a href="addabout.php?delete_id=<?php echo htmlspecialchars($row['id']); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this record?');" title="Delete"><i class="fas fa-trash"></i></a>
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
                    <p class="text-muted mb-0">No records found. <br><strong>Add your first About Us information now!</strong></p>
                </div>
            </div>
        <?php } ?>
    </div>
</main>

<?php include("adminfooter.php"); ?>

