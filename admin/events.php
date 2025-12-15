<?php
include('../include/db.php');
include('../include/function.php');

// SOFT DELETE: mark as deleted
if (isset($_GET['delete'])) {
    $deleteId = intval($_GET['delete']);
    if ($deleteId > 0) {
        // use your helper or direct query
        update("recent_events", "status='deleted'", "id=$deleteId");
        // or: mysqli_query($connection, "UPDATE recent_events SET status='deleted' WHERE id=$deleteId");
    }
    header("Location: events.php");
    exit;
}

// FETCH ALL events EXCEPT DELETED (handle NULL also)
$events = read_where(
    "recent_events",
    "*",
    "(events_status IS NULL OR events_status <> 'deleted')"
);

// AFTER all logic, include header (HTML starts)
include('include/header.php');
?>

<div class="content-page">
    <div class="content">
        <?php include('include/topbar.php'); ?>
        <div class="page-content-wrapper ">
            <div class="container-fluid">

                <div class="row">
                    <div class="col-sm-12">
                        <div class="page-title-box">
                            <div class="btn-group float-right">
                                <ol class="breadcrumb hide-phone p-0 m-0">
                                    <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                                    <li class="breadcrumb-item active">Recent events</li>
                                </ol>
                            </div>
                            <h4 class="page-title">Recent events</h4>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-12">
                        <div class="card m-b-30">
                            <div class="card-body">

                                <div class="mb-3 text-right">
                                    <a href="add-events.php" class="btn btn-primary btn-sm">+ Add New Events</a>
                                </div>

                                <table class="table">
                                    <thead class="thead-default">
                                        <tr>
                                            <th>#</th>
                                            <th>Event Image</th>
                                            <th>Event Date</th>
                                            <th>Event Title</th>
                                            <th>Event Description</th>
                                            <th>Event Time</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($row = mysqli_fetch_assoc($events)) { ?>
                                            <tr
                                                class="wrapper-items <?= $row['events_status'] == 'non-active' ? 'text-muted' : '' ?>">
                                                <th scope="row"><?= $row['id']; ?></th>
                                                <td class="thumb-image">
                                                    <img src="../uploads/<?= $row['events_image']; ?>" alt="">
                                                </td>
                                                <!-- Event Date -->
                                                <td class="event-date">
                                                    <?php
                                                    // Check if event_date_and_time is available
                                                    if (!empty($row['event_date_and_time'])) {
                                                        // Display only the date (F j, Y)
                                                        echo date("F j, Y", strtotime($row['event_date_and_time']));
                                                    } else {
                                                        echo "N/A";  // or display a default value if the date is not available
                                                    }
                                                    ?>
                                                </td>
                                                <td class="title-events"><?= $row['events_title']; ?></td>
                                                <td class="description-events">
                                                    <?= substr($row['events_description'], 0, 120); ?>
                                                </td>
                                                <!-- Event Time -->
                                                <td class="time-events">
                                                    <?php
                                                    // Check if event_date_and_time is available
                                                    if (!empty($row['event_date_and_time'])) {
                                                        // Display the start time (g:i a) and end time (h:i A)
                                                        echo date("g:i a", strtotime($row['event_date_and_time'])) . ' - ' . date('g:i A', strtotime($row['event_date_and_end_time']));
                                                    } else {
                                                        echo "N/A";  // or display a default value if the time is not available
                                                    }
                                                    ?>
                                                </td>

                                                <td class="status-events"><?= $row['events_status']; ?></td>
                                                <td>
                                                    <div class="btn-group btn-group-sm" style="float: none;">
                                                        <a href="add-events.php?id=<?= $row['id']; ?>">
                                                            <button type="button"
                                                                class="tabledit-edit-button btn btn-sm btn-info"
                                                                style="float: none; margin: 5px;">
                                                                <span class="ti-pencil"></span>
                                                            </button>
                                                        </a>

                                                        <a href="events.php?delete=<?= $row['id']; ?>"
                                                            onclick="return confirm('Are you sure you want to delete this event?');">
                                                            <button type="button"
                                                                class="tabledit-delete-button btn btn-sm btn-danger"
                                                                style="float: none; margin: 5px;">
                                                                <span class="ti-trash"></span>
                                                            </button>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <footer class="footer">
        © 2025
    </footer>
</div>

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
<script src="assets/js/app.js"></script>
</body>

</html>