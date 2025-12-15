<?php
include('include/header.php');

// --- PHP PROCESSING (top of file) ---
$successMsg = '';
$errorMsg   = '';

// Ensure volunteer_leads table exists (harmless if already created)
$createVolunteerTable = "
    CREATE TABLE IF NOT EXISTS volunteer_leads (
        id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
        full_name VARCHAR(191) NOT NULL,
        email VARCHAR(191) NOT NULL,
        phone VARCHAR(50) NOT NULL,
        reference VARCHAR(191) NOT NULL,
        comment TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
mysqli_query($connection, $createVolunteerTable);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get values safely
    $full_name = mysqli_real_escape_string($connection, $_POST['fullname'] ?? '');
    $email     = mysqli_real_escape_string($connection, $_POST['email']     ?? '');
    $phone     = mysqli_real_escape_string($connection, $_POST['phone']     ?? '');
    $reference = mysqli_real_escape_string($connection, $_POST['reference'] ?? '');
    $comment   = mysqli_real_escape_string($connection, $_POST['comment']   ?? '');

    if ($full_name !== '' && $email !== '' && $phone !== '' && $reference !== '' && $comment !== '') {
        $sql = "INSERT INTO volunteer_leads (full_name, email, phone, reference, comment)
                VALUES ('$full_name', '$email', '$phone', '$reference', '$comment')";

        $query = mysqli_query($connection, $sql);

        if ($query) {
            $successMsg = "Thank you! Your volunteer request has been sent.";
        } else {
            $errorMsg = "Database error: " . mysqli_error($connection); // Remove in production
        }
    } else {
        $errorMsg = "Please fill in all fields before submitting.";
    }
}
?>

    <!-- Page Breadcrumbs Start -->
    <section class="breadcrumbs-page-wrap">
        <div class="bg-fixed pos-rel breadcrumbs-page">
            <div class="container">
                <h1>Join As Volunteer</h1>
                <nav aria-label="breadcrumb" class="breadcrumb-wrap">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Join As Volunteer</li>
                    </ol>
                </nav>  
            </div>
        </div>
    </section>
    <!-- Page Breadcrumbs End -->

    <!-- Main Body Content Start -->
    <main id="body-content">

        <!-- Joining Process Start -->
        <section class="wide-tb-100">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-7 col-md-12">
                        <div class="text-center">
                            <img src="assets/images/about_img.png" alt="">
                        </div>
                    </div>
                    <div class="col-lg-5 col-md-12">
                        <h1 class="heading-main">
                            <small>Joining Process</small>
                            Requirements For A Volunteer
                        </h1>

                        <p>The secret to happiness lies in helping others. Never underestimate the difference YOU can make in the lives of the poor, the abused and the helpless. Spread sunshine in their lives no matter what the weather may be.</p>

                        <div class="mb-5 mt-5">
                            <ul class="list-unstyled icons-listing theme-green">
                                <li>Third spirit you behold don’t grass lesser divide they are man.</li>
                                <li>Can not two very was above man abundantly also second.</li>
                                <li>Together herb shall were bearing fill grass made fill heaven.</li>
                            </ul>
                        </div>
                        
                        <div class="d-flex">
                            <a class="nav-link btn btn-default mr-3" href="volunteers.php">Join Now</a>
                            <div class="about-phone">
                                <i data-feather="phone-call"></i>
                                Conatct Us <br> +1234567899
                            </div>
                        </div>


                    </div>
                </div>
            </div>
        </section>
        <!-- Joining Process End -->

        <!-- Faq's Style Start -->
        <section class="wide-tb-100 map-bg bg-navy-blue pt-0">
            <div class="container">
                <div class="pos-rel become-volunteers bg-orange">
                    <div class="row no-gutters">
                        <div class="col-12 col-lg-6 col-md-12">
                            <div class="inner-form">
                                <h1 class="heading-main light-mode">
                                    <small>Become A Volunteer</small>
                                </h1>

                                <!-- Success / error messages -->
                                <div id="volunteer-messages">
                                    <?php if ($successMsg): ?>
                                        <div class="alert alert-success"><?= $successMsg; ?></div>
                                    <?php endif; ?>

                                    <?php if ($errorMsg): ?>
                                        <div class="alert alert-danger"><?= $errorMsg; ?></div>
                                    <?php endif; ?>
                                </div>

                                <div class="form">
                                    <form action="become-volunteers.php" method="post" id="volunteer_form_db">
                                        <div class="form-group">
                                            <label for="fullname"><strong>Full Name</strong></label>
                                            <input type="text" name="fullname" class="form-control form-light" id="fullname" placeholder="Your Name">
                                        </div>
                                        <div class="form-group">
                                            <label for="email"><strong>Email Address</strong></label>
                                            <input type="email" name="email" class="form-control form-light" id="email" placeholder="Your Email">
                                        </div>
                                        <div class="form-group">
                                            <label for="phone"><strong>Phone Number</strong></label>
                                            <input type="tel" name="phone" class="form-control form-light" id="phone" placeholder="Phone Number">
                                        </div>
                                        <div class="form-group">
                                            <label for="reference"><strong>Reference Contact</strong></label>
                                            <input type="tel" name="reference" class="form-control form-light" id="reference" placeholder="Reference Contact">
                                        </div>
                                        <div class="form-group">
                                            <label for="comment"><strong>Your Comments</strong></label>
                                            <textarea class="form-control form-light" rows="5" name="comment" id="comment" placeholder="Tell us about yourself"></textarea>
                                        </div>
                                        <button type="submit" class="btn btn-outline-light mt-3">Send Request</button>
                                    </form>
                                </div>
                                
                            </div>
                        </div>

                        <div class="col-12 col-lg-6 col-md-12 volunteers-img-bg">
                            
                        </div>
                    </div>
                </div>

                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-lg-7">
                            <h1 class="heading-main light-mode">
                                <small>Help Other People</small>
                                We Dream to Create A Bright Future Of The Underprivileged Children
                            </h1>
                        </div>
                        <div class="col-sm-12 text-md-end">
                            <a href="donation-page.php" class="btn btn-primary">Donate Now</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Faq's Style End -->

        <!-- Our Partners Start -->
        <section class="wide-tb-100">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-12">
                        <h1 class="heading-main">
                            <small>Global Providers</small>
                            Our World Wide Partner
                        </h1>
                    </div>
                    <div class="col-sm-12">
                        <div class="owl-carousel owl-theme" id="home-clients">

                            <!-- Client Logo -->
                            <div class="item">
                                <div class="clients-logo">
                                    <img src="assets/images/clients/client1.png" alt="">
                                </div>
                            </div>
                            <!-- Client Logo -->

                            <!-- Client Logo -->
                            <div class="item">
                                <div class="clients-logo">
                                    <img src="assets/images/clients/client2.png" alt="">
                                </div>
                            </div>
                            <!-- Client Logo -->

                            <!-- Client Logo -->
                            <div class="item">
                                <div class="clients-logo">
                                    <img src="assets/images/clients/client3.png" alt="">
                                </div>
                            </div>
                            <!-- Client Logo -->

                            <!-- Client Logo -->
                            <div class="item">
                                <div class="clients-logo">
                                    <img src="assets/images/clients/client4.png" alt="">
                                </div>
                            </div>
                            <!-- Client Logo -->

                            <!-- Client Logo -->
                            <div class="item">
                                <div class="clients-logo">
                                    <img src="assets/images/clients/client5.png" alt="">
                                </div>
                            </div>
                            <!-- Client Logo -->

                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Our Partners End -->
        
           
    </main>

       <?php include('include/footer.php') ?>
