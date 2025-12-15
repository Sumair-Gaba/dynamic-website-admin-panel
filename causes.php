<?php include('include/header.php') ?>


<!-- Page Breadcrumbs Start -->
<section class="breadcrumbs-page-wrap">
    <div class="bg-fixed pos-rel breadcrumbs-page">
        <div class="container">
            <h1>All Causes</h1>
            <nav aria-label="breadcrumb" class="breadcrumb-wrap">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">All Causes</li>
                </ol>
            </nav>
        </div>
    </div>
</section>
<!-- Page Breadcrumbs End -->

<!-- Main Body Content Start -->
<main id="body-content">

    <!-- Causes Grid Start -->
    <section class="wide-tb-100">
        <div class="container">
            <h1 class="heading-main">
                <small>Help Us Now</small>
                All Causes
            </h1>
            <div class="row">

                <?php
                $causes = read_where(
                    "recent_causes",
                    "*",
                    "status='active'"
                );
                ?>


                <?php while ($row = mysqli_fetch_assoc($causes)) { ?>

                    <div class="col-sm-12 col-md-6 col-lg-4">
                        <!-- Causes Wrap -->
                        <div class="causes-wrap">
                            <div class="img-wrap">
                                <a href="causes-single.php?id=<?= $row['id']; ?>">
                                    <img src="uploads/<?= $row['thumnnail_img']; ?>" alt="">
                                </a>
                            </div>

                            <div class="content-wrap">
                                <span class="tag"><?= $row['cat_label']; ?></span>

                                <h3>
                                    <a href="causes-single.php?id=<?= $row['id']; ?>">
                                        <?= $row['title']; ?>
                                    </a>
                                </h3>

                                <p><?= substr(strip_tags($row['content']), 0, 120); ?>...</p>

                                <div class="btn-wrap">
                                    <a class="btn-primary btn" href="causes-single.php?id=<?= $row['id']; ?>">
                                        Donate Now
                                    </a>
                                </div>
                            </div>

                        </div>
                        <!-- Causes Wrap -->
                    </div>

                <?php } ?>
                
            </div>
        </div>
    </section>
    <!-- Causes Grid Start -->
</main>

<?php include('include/footer.php') ?>