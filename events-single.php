<?php
include('include/header.php');

// Get event ID from URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch event data using your function
$events_result = read_where("recent_events", "*", "id='$id' AND events_status='active'");

// Check for query error
if ($events_result === false) {
    echo "Error in query: " . mysqli_error($connection);
    exit;
}

// Check if event exists
if (mysqli_num_rows($events_result) > 0) {
    $event = mysqli_fetch_assoc($events_result);
} else {
    echo "<p>Event not found.</p>";
    exit;
}
?>


<!-- Page Breadcrumbs Start -->
<section class="breadcrumbs-page-wrap">
    <div class="bg-fixed pos-rel breadcrumbs-page">
        <div class="container">
            <h1><?= htmlspecialchars($event['banner_title']); ?></h1>
            <nav aria-label="breadcrumb" class="breadcrumb-wrap">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">
                        <?= htmlspecialchars($event['banner_title']); ?>
                    </li>
                </ol>
            </nav>
        </div>
    </div>
</section>
<!-- Page Breadcrumbs End -->

<!-- Main Body Content Start -->
<main id="body-content">

    <!-- About Us Style Start -->
    <section class="wide-tb-100">
        <div class="container">
            <h1 class="heading-main">
                <small>Help Us Now</small>
                <?= htmlspecialchars($event['events_title']); ?>
            </h1>

            <div class="events-single-img">
                <img src="uploads/<?= $event['events_image']; ?>"
                    alt="<?= htmlspecialchars($event['events_title']); ?>">
            </div>
        </div>


        <div class="event-single-wrap">
            <div class="container pos-rel">
                <div class="row">
                    <div class="col-lg-3 order-lg-last">
                        <div class="event-single-listing pattern-green">
                            <h3>Event Info</h3>
                            <ul class="list-unstyled event-info">
                                <li>
                                    <div><i data-feather="calendar"></i></div>
                                    <div><?= date('d, M Y', strtotime(datetime: $event['event_date_and_time'])) . ' - ' . date('d, M Y', strtotime(datetime: $event['event_date_and_end_time'])); ?></div>
                                    <!-- Format: 17, Jun 2020 -->
                                </li>
                                <li>
                                    <div><i data-feather="clock"></i></div>
                                    <div>
                                        <?= date('g:i A', timestamp: strtotime($event['event_date_and_time'])) . ' - ' . date('g:i A', strtotime($event['event_date_and_end_time'])); ?>
                                    </div> <!-- Format: 10:00 AM - 5:00 PM -->
                                </li>
                                <li>
                                    <div><i data-feather="map-pin"></i></div>
                                    <div><?= htmlspecialchars($event['event_location']); ?></div>
                                </li>
                            </ul>


                        </div>

                        <div class="event-single-listing pattern-orange">
                            <h3>Organizer</h3>
                            <ul class="list-unstyled">
                                <li>
                                    <div><i data-feather="user"></i> </div>
                                    <div><?= htmlspecialchars($event['organizer_name']); ?></div>
                                </li>
                                <li>
                                    <div><i data-feather="phone"></i> </div>
                                    <div><a
                                            href="tel:<?= htmlspecialchars($event['organizer_contact']); ?>"><?= htmlspecialchars($event['organizer_contact']); ?></a>
                                    </div>
                                </li>
                                <li>
                                    <div><i data-feather="globe"></i> </div>
                                    <div><a href="<?= htmlspecialchars($event['organizer_website']); ?>"><?= htmlspecialchars($event['organizer_website']); ?></a></div>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-7 offset-lg-1">
                        <div class="event-single-info">
                            <div class="map-wrap">
                                <?php
                                $address = $event['event_map'];
                                $encoded_address = urlencode($address);
                                $google_map_url = "https://www.google.com/maps?q={$encoded_address}&output=embed";
                                ?>

                                <div class="map-wrap">
                                    <iframe width="100%" height="450" style="border:0" loading="lazy" allowfullscreen
                                        src="<?= $google_map_url; ?>">
                                    </iframe>
                                </div>

                            </div>

                            <p><?= $event['events_description']; ?></p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
    <!-- About Us Style Start -->


</main>

<?php include('include/footer.php') ?>