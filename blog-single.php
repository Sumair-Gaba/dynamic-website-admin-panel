<?php
include('include/db.php');
include('include/header.php');

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch blog data
$blog_result = read_where("recent_blogs", "*", "id='$id' AND status='active'");
if (mysqli_num_rows($blog_result) > 0) {
    $blog = mysqli_fetch_assoc($blog_result);
} else {
    echo "<p>Blog not found.</p>";
    exit;
}

// Helpers
$blogDateDisplay = $blog['blog_date']
    ? date('d, M, Y', strtotime($blog['blog_date']))
    : date('d, M, Y');
$blogImage = $blog['blog_image'] ? "uploads/{$blog['blog_image']}" : "assets/images/blogs/blog_img_1.jpg";
?>
<!-- Page Breadcrumbs Start -->
<section class="breadcrumbs-page-wrap">
    <div class="bg-fixed pos-rel breadcrumbs-page">
        <div class="container">
            <h1><?= htmlspecialchars($blog['banner_title']); ?></h1>
            <nav aria-label="breadcrumb" class="breadcrumb-wrap">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($blog['banner_title']); ?></li>
                </ol>
            </nav>
        </div>
    </div>
</section>
<!-- Page Breadcrumbs End -->

<!-- Main Body Content Start -->
<main id="body-content">
    <!-- Blog Post Single Start -->
    <section class="wide-tb-100">
        <div class="container">
            <div class="row">
                <div class="col-lg-9 col-md-12">
                    <div class="sidebar-spacer">
                        <div class="d-flex">
                            <div class="post-date txt-blue"><?= $blogDateDisplay; ?></div>
                            <div class="mx-2">/</div>
                            <div class="post-category"><?= htmlspecialchars($blog['blog_category']); ?></div>
                        </div>
                        <h1 class="heading-main">
                            <?= htmlspecialchars($blog['blog_title']); ?>
                        </h1>

                        <!-- Blog Single Wrap -->
                        <div class="causes-wrap single">
                            <div class="img-wrap">
                                <img src="<?= $blogImage; ?>" alt="">
                            </div>

                            <div class="content-wrap-single">
                                <?= $blog['blog_content']; ?>
                            </div>

                            <div class="share-this-wrap">
                                <div class="share-line">
                                    <div class="pe-4">
                                        <strong>Share This</strong>
                                    </div>
                                    <div class="ps-4">
                                        <ul class="list-unstyled list-inline mb-0">
                                            <li class="list-inline-item"><a href="#"><i class="icofont-facebook"></i></a></li>
                                            <li class="list-inline-item"><a href="#"><i class="icofont-twitter"></i></a></li>
                                            <li class="list-inline-item"><a href="#"><i class="icofont-instagram"></i></a></li>
                                            <li class="list-inline-item"><a href="#"><i class="icofont-behance"></i></a></li>
                                            <li class="list-inline-item"><a href="#"><i class="icofont-youtube-play"></i></a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <!-- Blog Single Wrap -->
                    </div>
                </div>

                <div class="col-lg-3 col-md-12">
                    <aside class="row sidebar-widgets">
                        <!-- Sidebar Primary Start -->
                        <div class="sidebar-primary col-lg-12 col-md-6">
                            <!-- Widget Wrap -->
                            <div class="widget-wrap">
    <h3 class="widget-title">Recent Blogs</h3>

    <?php
    $recentBlogs = read_where_order(
        "recent_blogs",         
        "id, blog_title, blog_image, blog_category, blog_date",
        "(id <> {$id}) AND status='active'",
        "id DESC"
    );
    $i = 0;
    if ($recentBlogs) {
        while ($i < 3 && ($row = mysqli_fetch_assoc($recentBlogs))) {
            $i++;
            $thumb = $row['blog_image']
                ? "uploads/{$row['blog_image']}"
                : "assets/images/blogs/blog_img_1.jpg";
            $date = $row['blog_date'] ? date('d, M, Y', strtotime($row['blog_date'])) : '';
            ?>
            <div class="causes-wrap">
                <div class="img-wrap">
                    <a href="blog-single.php?id=<?= $row['id']; ?>">
                        <img src="<?= $thumb; ?>" alt="">
                    </a>
                </div>

                <div class="content-wrap">
                    <span class="tag"><?= htmlspecialchars($row['blog_category']); ?></span>
                    <h3>
                        <a href="blog-single.php?id=<?= $row['id']; ?>">
                            <?= htmlspecialchars($row['blog_title']); ?>
                        </a>
                    </h3>
                    <?php if ($date): ?>
                        <div class="post-date"><?= $date; ?></div>
                    <?php endif; ?>
                    <div class="text-md-end">
                        <a href="blog-single.php?id=<?= $row['id']; ?>" class="read-more-line"><span>Read More</span></a>
                    </div>
                </div>
            </div>
            <?php
        }
    }
    ?>
</div>
                        </div>
                        <!-- Sidebar Primary End -->
                    </aside>
                </div>
            </div>
        </div>
    </section>
    <!-- Blog Post Single End -->
</main>

<?php include('include/footer.php'); ?>