<?php
// --- PHP PROCESSING (top of file) ---
include('include/header.php');

$successMsg = '';
$errorMsg   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get values safely
    $first_name = mysqli_real_escape_string($connection, $_POST['name']      ?? '');
    $last_name  = mysqli_real_escape_string($connection, $_POST['lastname']  ?? '');
    $email      = mysqli_real_escape_string($connection, $_POST['email']     ?? '');
    $phone      = mysqli_real_escape_string($connection, $_POST['phone']     ?? '');
    $message    = mysqli_real_escape_string($connection, $_POST['comment']   ?? '');

    // Basic validation
    if ($first_name !== '' && $last_name !== '' && $email !== '' && $phone !== '' && $message !== '') {

        // Build SQL (you can also use your insert() helper, but this is easier to debug)
        $sql = "INSERT INTO contact_leads (first_name, last_name, email, phone_number, message)
                VALUES ('$first_name', '$last_name', '$email', '$phone', '$message')";

        $query = mysqli_query($connection, $sql);

        if ($query) {
            $successMsg = "Thank you! Your message has been sent.";
        } else {
            // Show MySQL error so we know what went wrong (remove in production)
            $errorMsg = "Database error: " . mysqli_error($connection);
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
            <h1>Contact Us</h1>
            <nav aria-label="breadcrumb" class="breadcrumb-wrap">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Contact Us</li>
                </ol>
            </nav>
        </div>
    </div>
</section>
<!-- Page Breadcrumbs End -->

<!-- Main Body Content Start -->
<main id="body-content">
    <!-- Contact Us Style Start -->
    <section class="wide-tb-100 pb-0">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8 col-md-12">
                    <h1 class="heading-main">
                        <small>Get In Touch</small>
                        Contact With Us
                    </h1>

                    <p>The secret to happiness lies in helping others. Never underestimate the difference YOU can make in the lives of the poor, the abused and the helpless. Spread sunshine in their lives no matter what the weather may be.</p>
                </div>
            </div>

            <div class="row mt-5">
                <div class="col-lg-8 col-md-12 order-lg-last">
                    <div class="contact-wrap">
                        <div class="contact-icon-xl">
                            <i class="charity-love_hearts"></i>
                        </div>

                        <!-- Success / error messages -->
                        <div id="sucessmessage">
                            <?php if ($successMsg): ?>
                                <div class="alert alert-success"><?= $successMsg; ?></div>
                            <?php endif; ?>

                            <?php if ($errorMsg): ?>
                                <div class="alert alert-danger"><?= $errorMsg; ?></div>
                            <?php endif; ?>
                        </div>

                        <!-- IMPORTANT: new ID so theme JS doesn't hijack it -->
                        <form action="contact-us.php" method="post" id="contact_form_db">

                            <div class="row">
                                <div class="col-md-6 mb-0">
                                    <div class="form-group">
                                        <input type="text" name="name" id="name" class="form-control" placeholder="First Name">
                                    </div>
                                </div>

                                <div class="col-md-6 mb-0">
                                    <div class="form-group">
                                        <input type="text" name="lastname" id="lastname" class="form-control" placeholder="Last Name">
                                    </div>
                                </div>

                                <div class="col-md-6 mb-0">
                                    <div class="form-group">
                                        <input type="text" name="email" id="email" class="form-control" placeholder="Your Email">
                                    </div>
                                </div>

                                <div class="col-md-6 mb-0">
                                    <div class="form-group">
                                        <input type="text" name="phone" id="phone" class="form-control" placeholder="Phone Number">
                                    </div>
                                </div>

                                <div class="col-md-12 mb-0">
                                    <div class="form-group">
                                        <textarea name="comment" id="comment" class="form-control" rows="6" placeholder="Message"></textarea>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <button type="submit" class="btn btn-primary text-nowrap">Send Message</button>
                                </div>
                            </div>

                        </form>
                    </div>
                </div>

                <div class="col-lg-4 col-md-12">
                    <!-- Icon Boxes Style -->
                    <div class="icon-box-4 bg-orange mb-4">
                        <i data-feather="map-pin"></i>
                        <h3>Our Address</h3>
                        <div>Envato Pty Ltd 13/2 Elizabeth St melbourne VLC 3000 Australia</div>
                    </div>

                    <div class="icon-box-4 bg-green mb-4">
                        <i data-feather="phone"></i>
                        <h3>Phone Number</h3>
                        <div>+1234567899<br>1-800-763-5400</div>
                    </div>

                    <div class="icon-box-4 bg-gray mb-4">
                        <i data-feather="mail"></i>
                        <h3>Email Address</h3>
                        <div><a href="#"><span>[email protected]</span></a></div>
                        <div><a href="#"><span>[email protected]</span></a></div>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- Contact Us Style End -->
</main>

<?php include('include/footer.php'); ?>
