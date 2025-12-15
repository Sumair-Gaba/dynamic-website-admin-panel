<?php include('include/header.php') ?>


<!-- Page Breadcrumbs Start -->
<section class="breadcrumbs-page-wrap">
    <div class="bg-fixed pos-rel breadcrumbs-page">
        <div class="container">
            <h1>Our Events</h1>
            <nav aria-label="breadcrumb" class="breadcrumb-wrap">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Our Events</li>
                </ol>
            </nav>
        </div>
    </div>
</section>
<!-- Page Breadcrumbs End -->

<!-- Main Body Content Start -->
<main id="body-content">

    <!-- Event Alternate Style Start -->
    <section class="wide-tb-100">
    <div class="container">
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-sm-1">

            <?php
            // Define number of events per page
            $events_per_page = 6;

            // Get the current page number, default to 1 if not set
            $page = isset($_GET['page']) ? intval($_GET['page']) : 1;

            // Calculate the offset
            $offset = ($page - 1) * $events_per_page;

            // Fetch the total number of active events from the database
            $total_events_query = "SELECT COUNT(*) as total FROM recent_events WHERE events_status='active'";
            $total_events_result = mysqli_query($connection, $total_events_query);
            $total_events = mysqli_fetch_assoc($total_events_result)['total'];

            // Fetch events with 'active' status from the database with LIMIT and OFFSET for pagination
            $events_query = "SELECT * FROM recent_events WHERE events_status='active' LIMIT $events_per_page OFFSET $offset";
            $events = mysqli_query($connection, $events_query);

            // Check if events exist
            if (mysqli_num_rows($events) > 0) {
                // Loop through the events
                while ($row = mysqli_fetch_assoc($events)) {
                    ?>

                    <div class="col mb-5">
                        <div class="event-wrap-alternate">
                            <!-- Event Wrap -->
                            <div class="date-box">
                                <?= date('d', strtotime($row['event_date_and_time'])); ?>
                                <span><?= date('M', strtotime($row['event_date_and_end_time'])); ?></span>
                            </div>
                            <div class="img-wrap">
                                <a href="events-single.php?id=<?= $row['id']; ?>">
                                    <?php if (!empty($row['events_image'])) { ?>
                                        <img src="uploads/<?= $row['events_image']; ?>" alt="Event Image">
                                    <?php } else { ?>
                                        <img src="uploads/default-image.jpg" alt="Default Event Image">
                                        <!-- Placeholder if no image -->
                                    <?php } ?>
                                </a>
                                <div class="content-wrap">
                                    <h3><a href="events-single.php?id=<?= $row['id']; ?>"><?= $row['events_title']; ?></a>
                                    </h3>
                                    <div class="event-details">
                                        <div class="event-clock"><i data-feather="clock"></i>
                                            <span><?= date('h:i A', strtotime($row['event_date_and_time'])); ?></span>
                                        </div>
                                        <div class="event-loction"><i data-feather="map-pin"></i> <span>
                                                <?= $row['event_location']; ?></span></div>
                                    </div>
                                </div>
                            </div>
                            <!-- Event Wrap -->
                        </div>
                    </div>
                    <!-- Events Item -->
                    <?php
                }
            } else {
                // If no events are found, display a message
                echo "<p>No active events found.</p>";
            }
            ?>

        </div>

        <!-- Pagination: Only show if there are more than 6 events -->
        <?php if ($total_events > $events_per_page): ?>
        <div class="theme-pagination">
            <nav aria-label="Page navigation example">
                <ul class="pagination justify-content-center">

                    <!-- Previous Page -->
                    <li class="page-item <?= ($page == 1) ? 'disabled' : ''; ?>">
                        <a class="page-link" href="?page=<?= $page - 1; ?>" aria-label="Previous">
                            <span aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                    stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-left">
                                    <polyline points="15 18 9 12 15 6"></polyline>
                                </svg></span>
                        </a>
                    </li>

                    <!-- Page Numbers -->
                    <?php
                    // Calculate total pages
                    $total_pages = ceil($total_events / $events_per_page);

                    // Display page numbers
                    for ($i = 1; $i <= $total_pages; $i++) {
                        ?>
                        <li class="page-item <?= ($i == $page) ? 'active' : ''; ?>"><a class="page-link" href="?page=<?= $i; ?>"><?= $i; ?></a></li>
                    <?php } ?>

                    <!-- Next Page -->
                    <li class="page-item <?= ($page == $total_pages) ? 'disabled' : ''; ?>">
                        <a class="page-link" href="?page=<?= $page + 1; ?>" aria-label="Next">
                            <span aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                    stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right">
                                    <polyline points="9 18 15 12 9 6"></polyline>
                                </svg></span>
                        </a>
                    </li>

                </ul>
            </nav>
        </div>
        <?php endif; ?>

    </div>
</section>

    <!-- Event Alternate Style Start -->


</main>

<?php include('include/footer.php') ?>