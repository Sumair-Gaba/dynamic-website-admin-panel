<?php
include('../include/db.php');   // gives $connection
include('../include/function.php');

// DEBUG: show errors while we fix
ini_set('display_errors', 1);
error_reporting(E_ALL);

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$gallery_cat = '';
$gallery_title = '';
$gallery_image = '';
$status = '';
$error = '';

// ---------- HANDLE POST (ADD / UPDATE) ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $gallery_cat = mysqli_real_escape_string($connection, $_POST['gallery_cat']);
    $gallery_title = mysqli_real_escape_string($connection, $_POST['gallery_title']);
    $status = mysqli_real_escape_string($connection, $_POST['status']);

    // upload image (optional on edit, required on add if you want)
    if (isset($_FILES['gallery_image']) && $_FILES['gallery_image']['name'] != '') {
        $uploadDir = '../uploads/';
        $fileName = time() . '_' . basename($_FILES['gallery_image']['name']);
        $targetFile = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['gallery_image']['tmp_name'], $targetFile)) {
            $gallery_image = $fileName;
        } else {
            $error = "Failed to upload image.";
        }
    }

    if ($error === '') {

        if ($id > 0) {
            // ---------- UPDATE ----------
            $set = "gallery_cat='$gallery_cat', gallery_title='$gallery_title', status='$status'";

            if ($gallery_image != '') {
                $set .= ", gallery_image='$gallery_image'";
            }

            $sql = "UPDATE gallery SET $set WHERE id=$id";
            if (!mysqli_query($connection, $sql)) {
                $error = "Update error: " . mysqli_error($connection);
            } else {
                header("Location: gallery.php");
                exit;
            }

        } else {
            // ---------- INSERT ----------
            $gallery_image_value = $gallery_image ? "'$gallery_image'" : "NULL";

            $sql = "
                INSERT INTO gallery
                    (gallery_cat, gallery_title, gallery_image, status)
                VALUES
                    ('$gallery_cat', '$gallery_title', $gallery_image_value, '$status')
            ";

            if (!mysqli_query($connection, $sql)) {
                $error = "Insert error: " . mysqli_error($connection);
            } else {
                header("Location: gallery.php");
                exit;
            }
        }
    }
}

// ---------- FETCH DATA FOR EDIT ----------
if ($id > 0 && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    $res = mysqli_query($connection, "SELECT * FROM gallery WHERE id=$id");
    if ($res && mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);
        $gallery_cat = $row['gallery_cat'];
        $gallery_title = $row['gallery_title'];
        $gallery_image = $row['gallery_image'];
        $status = $row['status'];
    }
}

// after all PHP logic, now include header (so redirects still work)
include('include/header.php');
?>

<!-- Start right Content here -->
<div class="content-page">
    <div class="content">
        <?php include('include/topbar.php') ?>
        <div class="page-content-wrapper">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="page-title-box">
                            <div class="btn-group float-right">
                                <ol class="breadcrumb hide-phone p-0 m-0">
                                    <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                                    <li class="breadcrumb-item"><a href="gallery.php">Gallery</a></li>
                                    <li class="breadcrumb-item active">
                                        <?= ($id > 0) ? "Edit Gallery" : "Add Gallery"; ?>
                                    </li>
                                </ol>
                            </div>
                            <h4 class="page-title"><?= ($id > 0) ? "Edit Gallery" : "Add Gallery"; ?></h4>
                        </div>
                    </div>
                </div>

                <?php if ($error != ''): ?>
                    <div class="alert alert-danger"><?= $error; ?></div>
                <?php endif; ?>

                <div class="row">
                    <div class="col-12">
                        <div class="card m-b-30">
                            <div class="card-body">
                                <form method="post" enctype="multipart/form-data">
                                    <input type="hidden" name="id" value="<?= $id; ?>">

                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">Gallery Category</label>
                                        <div class="col-sm-10">
                                            <input class="form-control" type="text" name="gallery_cat"
                                                value="<?= htmlspecialchars($gallery_cat); ?>" required>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">Gallery Title</label>
                                        <div class="col-sm-10">
                                            <input class="form-control" type="text" name="gallery_title"
                                                value="<?= htmlspecialchars($gallery_title); ?>" required>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">Gallery Image</label>
                                        <div class="col-sm-10">
                                            <input type="file" class="dropify" name="gallery_image" <?php
                                                if ($gallery_image) {
                                                    echo ' data-default-file="../uploads/' . $gallery_image . '"';
                                                }
                                            ?> />
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">Status</label>
                                        <div class="col-sm-10">
                                            <select class="form-control" name="status" required>
                                                <option value="active" <?= ($status == 'active') ? 'selected' : ''; ?>>Active</option>
                                                <option value="inactive" <?= ($status == 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                                            </select>
                                        </div>
                                    </div>

                                    <button type="submit" class="btn btn-primary"><?= ($id > 0) ? "Update" : "Add"; ?></button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

            </div><!-- container -->
        </div> <!-- Page content Wrapper -->
    </div> <!-- content -->

    <footer class="footer">
        © 2025
    </footer>
</div><!-- End Right content here -->

<!-- JS -->
<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/popper.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/modernizr.min.js"></script>
<script src="assets/js/detect.js"></script>
<script src="assets/js/fastclick.js"></script>
<script src="assets/js/jquery.slimscroll.js"></script>
<script src="assets/js/jquery.blockUI.js"></script>
<script src="assets/js/waves.js"></script>
<script src="assets/js/jquery.nicescroll.js"></script>
<script src="assets/js/jquery.scrollTo.min.js"></script>

<script src="assets/plugins/dropify/js/dropify.min.js"></script>
<script src="assets/js/app.js"></script>

<script>
    $(document).ready(function () {
        $('.dropify').dropify();
    });
</script>

</body>

</html>
