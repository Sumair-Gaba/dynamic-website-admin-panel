<?php include('include/header.php') ?>

    <!-- Page Breadcrumbs Start -->
    <section class="breadcrumbs-page-wrap">
        <div class="bg-fixed pos-rel breadcrumbs-page">
            <div class="container">
                <h1>Blog Grid</h1>
                <nav aria-label="breadcrumb" class="breadcrumb-wrap">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Blog Grid</li>
                    </ol>
                </nav>  
            </div>
        </div>
    </section>
    <!-- Page Breadcrumbs End -->

    <!-- Main Body Content Start -->
    <main id="body-content">

        <!-- Blog Post Start -->
        <section class="wide-tb-100">
            <div class="container">
                <div class="row">
                    <!-- Blog Wrap -->

                    <?php
    $blogs = read_where("recent_blogs", "*", "status='active'");
    while ($row = mysqli_fetch_assoc($blogs)) {
        $displayDate = $row['blog_date'] ? date('Y-m-d', strtotime($row['blog_date'])) : date('Y-m-d');
        $preview = trim(strip_tags($row['blog_content']));
        if (strlen($preview) > 120) {
            $preview = substr($preview, 0, 120) . '…';
        }
    ?>
        <div class="col-md-6 col-lg-4 col-sm-12 mb-0">
            <div class="post-wrap">
                <div class="post-img">
                    <a href="blog-single.php?id=<?= $row['id']; ?>">
                        <img src="uploads/<?= $row['blog_image']; ?>" alt="">
                    </a>
                </div>
                <div class="post-content">
                    <div class="post-date"><?= $displayDate; ?></div>
                    <h3 class="post-title">
                        <a href="blog-single.php?id=<?= $row['id']; ?>"><?= $row['blog_title']; ?></a>
                    </h3>
                    <div class="post-category"><?= $row['blog_category']; ?></div>
                    <div class="text-md-end">
                        <a href="blog-single.php?id=<?= $row['id']; ?>" class="read-more-line"><span>Read More</span></a>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>
                </div>
            </div>
        </section>
        <!-- Blog Post End -->
           
    </main>

      <?php include('include/footer.php') ?>
