<?php
include('include/db.php');
include('include/header.php');

// Get cause ID from URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch cause data using your function
$causes_result = read_where("recent_causes", "*", "id='$id' AND status='active'");

// Check if cause exists
if (mysqli_num_rows($causes_result) > 0) {
    $cause = mysqli_fetch_assoc($causes_result);
} else {
    echo "<p>Cause not found.</p>";
    exit;
}
?>


<!-- Page Breadcrumbs Start -->
<section class="breadcrumbs-page-wrap">
    <div class="bg-fixed pos-rel breadcrumbs-page">
        <div class="container">
            <h1><?= htmlspecialchars($cause['banner_title']); ?></h1>
            <nav aria-label="breadcrumb" class="breadcrumb-wrap">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($cause['banner_title']); ?></li>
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
            <div class="row">
                <div class="col-lg-9 col-md-12">
                    <div class="sidebar-spacer">

                        <h1 class="heading-main">
                            <small>Help Us Now</small>
                            <?= htmlspecialchars($cause['title']); ?>
                        </h1>
                        <!-- Causes Single Wrap -->
                        <div class="causes-wrap single">
                            <div class="img-wrap">
                                <span class="tag-single"><?= htmlspecialchars($cause['cat_label']); ?></span>
                                <img src="uploads/<?= $cause['thumnnail_img']; ?>"
                                    alt="<?= htmlspecialchars($cause['title']); ?>">
                            </div>


                            <div class="content-wrap-single border-top">
                                <?= $cause['content']; ?>
                            </div>

                            <div class="share-this-wrap">
                                <div class="share-line">
                                    <div class="pe-4">
                                        <strong>Share This</strong>
                                    </div>
                                    <div class="ps-4">
                                        <ul class="list-unstyled list-inline mb-0">
                                            <li class="list-inline-item"><a href="#"><i
                                                        class="icofont-facebook"></i></a></li>
                                            <li class="list-inline-item"><a href="#"><i class="icofont-twitter"></i></a>
                                            </li>
                                            <li class="list-inline-item"><a href="#"><i
                                                        class="icofont-instagram"></i></a></li>
                                            <li class="list-inline-item"><a href="#"><i class="icofont-behance"></i></a>
                                            </li>
                                            <li class="list-inline-item"><a href="#"><i
                                                        class="icofont-youtube-play"></i></a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <!-- Causes Single Wrap -->
                    </div>

                </div>
                <div class="col-lg-3 col-md-12">
                    <aside class="row sidebar-widgets">
                        <!-- Sidebar Primary Start -->
                        <div class="sidebar-primary col-lg-12 col-md-6">
                            <!-- Widget Wrap -->
                            <div class="widget-wrap">
    <h3 class="widget-title">Recent Causes</h3>

    <?php
    $recentCauses = read_where_order(
        "recent_causes",
        "id, title, thumnnail_img, cat_label",
        "(id <> {$id}) AND (status IS NULL OR LOWER(status)='active')",
        "id DESC"
    );
    $i = 0;
    if ($recentCauses) {
        while ($i < 3 && ($row = mysqli_fetch_assoc($recentCauses))) {
            $i++;
            $thumb = $row['thumnnail_img']
                ? "uploads/{$row['thumnnail_img']}"
                : "assets/images/causes/causes_img_3.jpg";
            ?>
            <div class="causes-wrap">
                <div class="img-wrap">
                    <a href="causes-single.php?id=<?= $row['id']; ?>">
                        <img src="<?= $thumb; ?>" alt="">
                    </a>
                </div>

                <div class="content-wrap">
                    <span class="tag"><?= htmlspecialchars($row['cat_label']); ?></span>
                    <h3>
                        <a href="causes-single.php?id=<?= $row['id']; ?>">
                            <?= htmlspecialchars($row['title']); ?>
                        </a>
                    </h3>
                    <div class="text-md-end">
                        <a href="causes-single.php?id=<?= $row['id']; ?>" class="read-more-line"><span>Read More</span></a>
                    </div>
                </div>
            </div>
            <?php
        }
    } else {
        echo "<p>No recent causes found.</p>";
    }
    ?>
</div>
                            <!-- Widget Wrap -->
                        </div>
                        <!-- Sidebar Primary End -->

                    </aside>
                </div>
            </div>
        </div>
    </section>
    <!-- About Us Style Start -->

    <!-- Callout Style Start -->
    <section class="wide-tb-150 bg-scroll bg-img-6 pos-rel callout-style-1">
        <div class="bg-overlay blue opacity-80"></div>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <h1 class="heading-main light-mode">
                        <small>Help Other People</small>
                        We Dream to Create A Bright Future Of The Underprivileged Children
                    </h1>
                </div>
                <div class="col-sm-12 text-md-end">
                    <a href="#" class="btn btn-default">Donate Now</a>
                </div>
            </div>
        </div>
    </section>
    <!-- Callout Style End -->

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