<?php include('include/header.php') ?>


<!-- Page Breadcrumbs Start -->
<section class="breadcrumbs-page-wrap">
    <div class="bg-fixed pos-rel breadcrumbs-page">
        <div class="container">
            <h1>All Gallery</h1>
            <nav aria-label="breadcrumb" class="breadcrumb-wrap">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">All Gallery</li>
                </ol>
            </nav>
        </div>
    </div>
</section>
<!-- Page Breadcrumbs End -->

<!-- Main Body Content Start -->
<main id="body-content">

    <!-- Gallery Grid Start -->
    <section class="wide-tb-100">
        <div class="container">
            <h1 class="heading-main">
                <small>Help Us Now</small>
                All Gallery
            </h1>
            <div class="row">

            <?php
                $gallery = read_where(
                    "gallery",
                    "*",
                    "status='active'"
                );
                ?>


                <?php while ($row = mysqli_fetch_assoc($gallery)) { ?>


                    <div class="col-lg-4 col-md-6">
                        <!-- Gallery Item -->
                        <div class="img-gallery-item">
                            <a href="uploads/<?= $row['gallery_image']; ?>" title="<?= $row['gallery_cat']; ?>">
                                <div class="gallery-content">
                                    <div class="tag"><span><?= $row['gallery_cat']; ?></span></div>
                                    <h3><?= $row['gallery_title']; ?></h3>
                                    <div class="img-open">
                                        <i data-feather="plus-circle"></i>
                                    </div>
                                </div>
                                <img src="uploads/<?= $row['gallery_image']; ?>" alt="">
                            </a>
                        </div>
                        <!-- Gallery Item -->
                    </div>
                <?php } ?>
                
            </div>
        </div>
    </section>
    <!-- Gallery Grid Start -->
</main>

<?php include('include/footer.php') ?>