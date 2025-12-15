<?php
include('../include/db.php');   // gives $connection
include('../include/function.php');

// DEBUG: show errors while we fix
ini_set('display_errors', 1);
error_reporting(E_ALL);

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$banner_title = '';
$blog_title   = '';
$blog_category = '';
$blog_content = '';
$status = '';
$blog_image = '';
$blog_date = '';
$error = '';

// ---------- HANDLE POST (ADD / UPDATE) ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id            = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $banner_title  = mysqli_real_escape_string($connection, $_POST['banner_title'] ?? '');
    $blog_title    = mysqli_real_escape_string($connection, $_POST['blog_title'] ?? '');
    $blog_category = mysqli_real_escape_string($connection, $_POST['blog_category'] ?? '');
    $blog_content  = mysqli_real_escape_string($connection, $_POST['blog_content'] ?? '');
    $status        = mysqli_real_escape_string($connection, $_POST['status'] ?? '');
    $blog_date     = mysqli_real_escape_string($connection, $_POST['blog_date'] ?? '');
    $blog_image    = ''; // set from upload below

    // upload blog_image (optional on edit, required on add if desired)
    if (!empty($_FILES['blog_image']['name'])) {
        $uploadDir  = '../uploads/';
        $fileName   = time() . '_' . basename($_FILES['blog_image']['name']);
        $targetFile = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['blog_image']['tmp_name'], $targetFile)) {
            $blog_image = $fileName;
        } else {
            $error = "Failed to upload image.";
        }
    }

    if ($error === '') {

        if ($id > 0) {
            // ---------- UPDATE ----------
            $set = "banner_title='$banner_title', blog_title='$blog_title', blog_category='$blog_category', blog_content='$blog_content', status='$status', blog_date='$blog_date'";
            if ($blog_image !== '') {
                $set .= ", blog_image='$blog_image'";
            }

            $sql = "UPDATE recent_blogs SET $set WHERE id=$id";
            if (!mysqli_query($connection, $sql)) {
                $error = "Update error: " . mysqli_error($connection);
            } else {
                header("Location: blogs.php");
                exit;
            }

        } else {
            // ---------- INSERT ----------
            $thumbValue = $blog_image ? "'$blog_image'" : "NULL";

            $sql = "
                INSERT INTO recent_blogs
                    (banner_title, blog_title, blog_category, blog_content, blog_image, status, blog_date)
                VALUES
                    ('$banner_title', '$blog_title', '$blog_category', '$blog_content', $thumbValue, '$status', '$blog_date')
            ";

            if (!mysqli_query($connection, $sql)) {
                $error = "Insert error: " . mysqli_error($connection);
            } else {
                header("Location: blogs.php");
                exit;
            }
        }
    }
}

// ---------- FETCH DATA FOR EDIT ----------
if ($id > 0 && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    $res = mysqli_query($connection, "SELECT * FROM recent_blogs WHERE id=$id");
    if ($res && mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);
        $banner_title = $row['banner_title'];
        $blog_title = $row['blog_title'];
        $blog_category = $row['blog_category'];
        $blog_content = $row['blog_content'];
        $status = $row['status'];
        $blog_image = $row['blog_image'];
        $blog_date = $row['blog_date'];
    }
}

// after all PHP logic, now include header (so redirects still work)
include('include/header.php');
?>

<!-- Start right Content here -->
<div class="content-page">
    <div class="content">
        <?php include('include/topbar.php') ?>
        <div class="page-content-wrapper ">
            <div class="container-fluid">

                <div class="row">
                    <div class="col-sm-12">
                        <div class="page-title-box">
                            <div class="btn-group float-right">
                                <ol class="breadcrumb hide-phone p-0 m-0">
                                    <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                                    <li class="breadcrumb-item"><a href="blogs.php">Recent blogs</a></li>
                                    <li class="breadcrumb-item active">
                                        <?= ($id > 0) ? "Edit Blog" : "Add Blog"; ?>
                                    </li>
                                </ol>
                            </div>
                            <h4 class="page-title"><?= ($id > 0) ? "Edit Blog" : "Add Blog"; ?></h4>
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
                                        <label class="col-sm-2 col-form-label">Banner Title</label>
                                        <div class="col-sm-10">
                                            <input class="form-control" type="text" name="banner_title"
                                                value="<?= htmlspecialchars($banner_title); ?> " required>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">Title</label>
                                        <div class="col-sm-10">
                                            <input class="form-control" type="text" name="blog_title"
                                                value="<?= htmlspecialchars($blog_title); ?> " required>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">Category</label>
                                        <div class="col-sm-10">
                                            <input class="form-control" type="text" name="blog_category"
                                                value="<?= htmlspecialchars($blog_category); ?>" required>
                                        </div>
                                    </div>

                                    <div class="form-group row">
    <label class="col-sm-2 col-form-label">Date</label>
    <div class="col-sm-10">
        <input class="form-control" type="date" name="blog_date"
               value="<?= htmlspecialchars($blog_date ?: date('Y-m-d')); ?>" required>
    </div>
</div>

                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">Content</label>
                                        <div class="col-sm-10">
                                            <textarea id="elm1" name="blog_content"><?= $blog_content; ?></textarea>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">blog_image Image</label>
                                        <div class="col-sm-10">
                                            <input type="file" id="input-file-now" class="dropify" name="blog_image"
                                                <?php
                                                if ($blog_image) {
                                                    echo ' data-default-file="../uploads/' . $blog_image . '"';
                                                }
                                                ?> />
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">Status</label>
                                        <div class="col-sm-10">
                                            <select class="form-control" name="status" required>
                                                <option value="">Select</option>
                                                <option value="active" <?= ($status == 'active') ? 'selected' : ''; ?>
                                                    required>
                                                    Active</option>
                                                <option value="non-active" <?= ($status == 'non-active') ? 'selected' : ''; ?>>Non Active</option>
                                            </select>
                                        </div>
                                    </div>

                                    <button type="submit" class="btn btn-primary">
                                        <?= ($id > 0) ? "Update" : "Add"; ?>
                                    </button>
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

<script src="assets/plugins/tinymce/tinymce.min.js"></script>
<script src="assets/plugins/dropzone/dist/dropzone.js"></script>
<script src="assets/plugins/dropify/js/dropify.min.js"></script>
<script src="assets/js/app.js"></script>

<script>
    $(document).ready(function () {
        $('.dropify').dropify();

        if ($("#elm1").length > 0) {
            tinymce.init({
                selector: "textarea#elm1",
                theme: "modern",
                height: 300,
                plugins: [
                    "advlist autolink link image lists charmap print preview hr anchor pagebreak spellchecker",
                    "searchreplace wordcount visualblocks visualchars code fullscreen insertdatetime media nonbreaking",
                    "save table contextmenu directionality emoticons template paste textcolor"
                ],
                toolbar: "insertfile undo redo | styleselect | bold italic | " +
                    "alignleft aligncenter alignright alignjustify | " +
                    "bullist numlist outdent indent | link image | " +
                    "print preview media fullpage | forecolor backcolor emoticons"
            });
        }

        // REQUIRED VALIDATION FIX FOR TINYMCE
        $('form').on('submit', function (e) {
            var content = tinymce.get('elm1').getContent({ format: 'text' }).trim();

            if (content.length === 0) {
                alert("Content is required!");
                e.preventDefault();
                return false;
            }
        });
    });
</script>

</body>

</html>