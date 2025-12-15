<?php
include('../include/db.php');   // gives $connection
include('../include/function.php');

// DEBUG: show errors while we fix
ini_set('display_errors', 1);
error_reporting(E_ALL);

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$events_title = '';
$banner_title = '';
$events_description = '';
$event_date_and_time = '';
$event_date_and_end_time = '';
$event_location = '';
$events_image = '';
$organizer_name = '';
$organizer_contact = '';
$organizer_website = '';
$event_map = '';
$events_status = '';
$error = '';

// ---------- HANDLE POST (ADD / UPDATE) ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $events_title = mysqli_real_escape_string($connection, $_POST['events_title']);
    $banner_title = mysqli_real_escape_string($connection, $_POST['banner_title']);
    $events_description = mysqli_real_escape_string($connection, $_POST['events_description']);
    $event_date_and_time = mysqli_real_escape_string($connection, $_POST['event_date_and_time']);
    $event_date_and_end_time = mysqli_real_escape_string($connection, $_POST['event_date_and_end_time']);
    $event_location = mysqli_real_escape_string($connection, $_POST['event_location']);
    $organizer_name = mysqli_real_escape_string($connection, $_POST['organizer_name']);
    $organizer_contact = mysqli_real_escape_string($connection, $_POST['organizer_contact']);
    $organizer_website = mysqli_real_escape_string($connection, $_POST['organizer_website']);
    $event_map = mysqli_real_escape_string($connection, $_POST['event_map']);
    $events_status = mysqli_real_escape_string($connection, $_POST['events_status']);

    // upload image (optional on edit, required on add if you want)
    if (isset($_FILES['events_image']) && $_FILES['events_image']['name'] != '') {
        $uploadDir = '../uploads/';
        $fileName = time() . '_' . basename($_FILES['events_image']['name']);
        $targetFile = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['events_image']['tmp_name'], $targetFile)) {
            $events_image = $fileName;
        } else {
            $error = "Failed to upload image.";
        }
    }

    if ($error === '') {

        if ($id > 0) {
            // ---------- UPDATE ----------
            $set = "events_title='$events_title', banner_title='$banner_title', events_description='$events_description', event_date_and_time='$event_date_and_time', event_date_and_end_time='$event_date_and_end_time', event_location='$event_location', organizer_name='$organizer_name', organizer_contact='$organizer_contact', organizer_website='$organizer_website', event_map='$event_map', events_status='$events_status'";

            if ($events_image != '') {
                $set .= ", events_image='$events_image'";
            }

            $sql = "UPDATE recent_events SET $set WHERE id=$id";
            if (!mysqli_query($connection, $sql)) {
                $error = "Update error: " . mysqli_error($connection);
            } else {
                header("Location: events.php");
                exit;
            }

        } else {
            // ---------- INSERT ----------
            $events_image_value = $events_image ? "'$events_image'" : "NULL";

            $sql = "
                INSERT INTO recent_events
                    (events_title, banner_title, events_description, event_date_and_time, event_date_and_end_time, event_location, events_image, organizer_name, organizer_contact, organizer_website, event_map, events_status, created_at)
                VALUES
                    ('$events_title', '$banner_title', '$events_description', '$event_date_and_time', '$event_date_and_end_time', '$event_location', $events_image_value, '$organizer_name', '$organizer_contact', '$organizer_website', '$event_map', '$events_status', NOW())
            ";

            if (!mysqli_query($connection, $sql)) {
                $error = "Insert error: " . mysqli_error($connection);
            } else {
                header("Location: events.php");
                exit;
            }
        }
    }
}

// ---------- FETCH DATA FOR EDIT ----------
if ($id > 0 && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    $res = mysqli_query($connection, "SELECT * FROM recent_events WHERE id=$id");
    if ($res && mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);
        $events_title = $row['events_title'];
        $banner_title = $row['banner_title'];
        $events_description = $row['events_description'];
        $event_date_and_time = $row['event_date_and_time'];
        $event_date_and_end_time = $row['event_date_and_end_time'];
        $event_location = $row['event_location'];
        $events_image = $row['events_image'];
        $organizer_name = $row['organizer_name'];
        $organizer_contact = $row['organizer_contact'];
        $organizer_website = $row['organizer_website'];
        $event_map = $row['event_map'];
        $events_status = $row['events_status'];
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
                                    <li class="breadcrumb-item"><a href="events.php">Recent events</a></li>
                                    <li class="breadcrumb-item active">
                                        <?= ($id > 0) ? "Edit event" : "Add event"; ?>
                                    </li>
                                </ol>
                            </div>
                            <h4 class="page-title"><?= ($id > 0) ? "Edit event" : "Add event"; ?></h4>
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
                                        <label class="col-sm-2 col-form-label">Event Title</label>
                                        <div class="col-sm-10">
                                            <input class="form-control" type="text" name="events_title"
                                                value="<?= htmlspecialchars($events_title); ?>" required>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">Banner Title</label>
                                        <div class="col-sm-10">
                                            <input class="form-control" type="text" name="banner_title"
                                                value="<?= htmlspecialchars($banner_title); ?>" required>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">Event Description</label>
                                        <div class="col-sm-10">
                                            <textarea name="events_description" class="form-control"><?= htmlspecialchars($events_description); ?></textarea>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">Event Date and Time</label>
                                        <div class="col-sm-10">
                                            <input class="form-control" type="datetime-local" name="event_date_and_time"
                                                value="<?= htmlspecialchars($event_date_and_time); ?>" required>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">Event End Time</label>
                                        <div class="col-sm-10">
                                            <input class="form-control" type="datetime-local" name="event_date_and_end_time"
                                                value="<?= htmlspecialchars($event_date_and_end_time); ?>" required>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">Event Location</label>
                                        <div class="col-sm-10">
                                            <input class="form-control" type="text" name="event_location"
                                                value="<?= htmlspecialchars($event_location); ?>" required>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">Organizer Name</label>
                                        <div class="col-sm-10">
                                            <input class="form-control" type="text" name="organizer_name"
                                                value="<?= htmlspecialchars($organizer_name); ?>" required>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">Organizer Contact</label>
                                        <div class="col-sm-10">
                                            <input class="form-control" type="text" name="organizer_contact"
                                                value="<?= htmlspecialchars($organizer_contact); ?>" required>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">Organizer Website</label>
                                        <div class="col-sm-10">
                                            <input class="form-control" type="text" name="organizer_website"
                                                value="<?= htmlspecialchars($organizer_website); ?>" required>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">Event Map</label>
                                        <div class="col-sm-10">
                                            <input class="form-control" type="text" name="event_map"
                                                value="<?= htmlspecialchars($event_map); ?>" required>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">Event Image</label>
                                        <div class="col-sm-10">
                                            <input type="file" class="dropify" name="events_image" <?php
                                                if ($events_image) {
                                                    echo ' data-default-file="../uploads/' . $events_image . '"';
                                                }
                                            ?> />
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">Status</label>
                                        <div class="col-sm-10">
                                            <select class="form-control" name="events_status" required>
                                                <option value="active" <?= ($events_status == 'active') ? 'selected' : ''; ?>>Active</option>
                                                <option value="non-active" <?= ($events_status == 'non-active') ? 'selected' : ''; ?>>Non Active</option>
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
