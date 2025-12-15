<?php
include('../include/db.php');
include('../include/function.php');

// Counts (active or null status)
$causeRes = mysqli_query($connection, "SELECT COUNT(*) AS total FROM recent_causes WHERE status IS NULL OR LOWER(status)='active'");
$eventRes = mysqli_query($connection, "SELECT COUNT(*) AS total FROM recent_events WHERE events_status='active'");
$blogRes = mysqli_query($connection, "SELECT COUNT(*) AS total FROM recent_blogs WHERE status IS NULL OR LOWER(status)='active'");
$leadRes = mysqli_query($connection, "SELECT COUNT(*) AS total FROM contact_leads");
$volunteerLeadRes = mysqli_query($connection, "SELECT COUNT(*) AS total FROM volunteer_leads");

$causeCount = $causeRes ? (mysqli_fetch_assoc($causeRes)['total'] ?? 0) : 0;
$eventCount = $eventRes ? (mysqli_fetch_assoc($eventRes)['total'] ?? 0) : 0;
$blogCount = $blogRes ? (mysqli_fetch_assoc($blogRes)['total'] ?? 0) : 0;
$leadCount = $leadRes ? (mysqli_fetch_assoc($leadRes)['total'] ?? 0) : 0;
$volunteerLeadCount = $volunteerLeadRes ? (mysqli_fetch_assoc($volunteerLeadRes)['total'] ?? 0) : 0;

include('include/header.php');
?>

<!-- Start right Content here -->
<div class="content-page">
    <!-- Start content -->
    <div class="content">
        <?php include('include/topbar.php') ?>

        <div class="page-content-wrapper ">
            <div class="container-fluid">

                <div class="row">
                    <div class="col-sm-12">
                        <div class="page-title-box">

                            <h4 class="page-title">Dashboard</h4>
                        </div>
                    </div>
                </div>
                <!-- end page title -->

                <!-- Stats Cards -->
                <div class="row">

                    <div class="col-md-6 col-lg-6 col-xl-3">
                        <div class="card m-b-30">
                            <div class="card-body">
                                <div class="d-flex flex-row">
                                    <div class="col-3 align-self-center">
                                        <div class="round">
                                            <i class="mdi mdi-webcam"></i>
                                        </div>
                                    </div>
                                    <div class="col-9 align-self-center text-center">
                                        <div class="m-l-10">
                                            <h5 class="mt-0 round-inner"><?= $causeCount; ?></h5>
                                            <p class="mb-0 text-muted">Total active causes</p>
                                        </div>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="col-md-6 col-lg-6 col-xl-3">
                        <div class="card m-b-30">
                            <div class="card-body">
                                <div class="d-flex flex-row">
                                    <div class="col-3 align-self-center">
                                        <div class="round">
                                            <i class="mdi mdi-webcam"></i>
                                        </div>
                                    </div>
                                    <div class="col-9 align-self-center text-center">
                                        <div class="m-l-10">
                                            <h5 class="mt-0 round-inner"><?= $eventCount; ?></h5>
                                            <p class="mb-0 text-muted">Total active events</p>
                                        </div>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                    </div>



                    <div class="col-md-6 col-lg-6 col-xl-3">
                        <div class="card m-b-30">
                            <div class="card-body">
                                <div class="d-flex flex-row">
                                    <div class="col-3 align-self-center">
                                        <div class="round">
                                            <i class="mdi mdi-webcam"></i>
                                        </div>
                                    </div>
                                    <div class="col-9 align-self-center text-center">
                                        <div class="m-l-10">
                                            <h5 class="mt-0 round-inner"><?= $blogCount; ?></h5>
                                            <p class="mb-0 text-muted">Total active blogs</p>
                                        </div>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                    </div>



                    <div class="col-md-6 col-lg-6 col-xl-3">
                        <div class="card m-b-30">
                            <div class="card-body">
                                <div class="d-flex flex-row">
                                    <div class="col-3 align-self-center">
                                        <div class="round">
                                            <i class="mdi mdi-webcam"></i>
                                        </div>
                                    </div>
                                    <div class="col-9 align-self-center text-center">
                                        <div class="m-l-10">
                                            <h5 class="mt-0 round-inner"><?= $leadCount; ?></h5>
                                            <p class="mb-0 text-muted">Total Contact Leads</p>
                                        </div>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-6 col-xl-3">
                        <div class="card m-b-30">
                            <div class="card-body">
                                <div class="d-flex flex-row">
                                    <div class="col-3 align-self-center">
                                        <div class="round">
                                            <i class="mdi mdi-account-multiple-plus"></i>
                                        </div>
                                    </div>
                                    <div class="col-9 align-self-center text-center">
                                        <div class="m-l-10">
                                            <h5 class="mt-0 round-inner"><?= $volunteerLeadCount; ?></h5>
                                            <p class="mb-0 text-muted">Volunteer Leads</p>
                                        </div>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End Stats Cards -->

            </div><!-- container -->
        </div> <!-- Page content Wrapper -->

    </div> <!-- content -->

    <footer class="footer">
        © 2025 Non Profit Charity
    </footer>
</div>
<!-- End Right content here -->

<!-- jQuery  -->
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
<!-- App js -->
<script src="assets/js/app.js"></script>

</body>

</html>