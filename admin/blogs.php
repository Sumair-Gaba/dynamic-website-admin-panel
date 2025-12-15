<?php
include('../include/db.php');
include('../include/function.php');

// SOFT DELETE: mark as deleted
if (isset($_GET['delete'])) {
    $deleteId = intval($_GET['delete']);
    if ($deleteId > 0) {
        // use your helper or direct query
        update("recent_blogs", "status='deleted'", "id=$deleteId");
        // or: mysqli_query($connection, "UPDATE recent_blogs SET status='deleted' WHERE id=$deleteId");
    }
    header("Location: blogs.php");
    exit;
}

// FETCH ALL blogs EXCEPT DELETED (handle NULL also)
$blogs = read_where(
    "recent_blogs",
    "*",
    "(status IS NULL OR status <> 'deleted')"
);

// AFTER all logic, include header (HTML starts)
include('include/header.php');
?>

<div class="content-page">
    <div class="content">
        <?php include('include/topbar.php'); ?>
        <div class="page-content-wrapper ">
            <div class="container-fluid">

                <div class="row">
                    <div class="col-sm-12">
                        <div class="page-title-box">
                            <div class="btn-group float-right">
                                <ol class="breadcrumb hide-phone p-0 m-0">
                                    <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                                    <li class="breadcrumb-item active">Recent blogs</li>
                                </ol>
                            </div>
                            <h4 class="page-title">Recent blogs</h4>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-12">
                        <div class="card m-b-30">
                            <div class="card-body">

                                <div class="mb-3 text-right">
                                    <a href="add-blogs.php" class="btn btn-primary btn-sm">+ Add New Blog</a>
                                </div>

                                <table class="table">
                                    <thead class="thead-default">
                                        <tr>
                                            <th>#</th>
                                            <th>Thumbnail Image</th>
                                            <th>Category</th>
                                            <th>Title</th>
                                            <th>Descriptions</th>
                                            <th>Time</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($row = mysqli_fetch_assoc($blogs)) { ?>
                                            <tr class="wrapper-items <?= $row['status'] == 'non-active' ? 'text-muted' : '' ?>">
                                                <th scope="row"><?= $row['id']; ?></th>
                                                <td class="thumb-image">
                                                    <img src="../uploads/<?= $row['blog_image']; ?>" alt="">
                                                </td>
                                                <td class="category-labl"><?= $row['blog_category']; ?></td>
                                                <td class="title-blogs"><?= $row['blog_title']; ?></td>
                                                <td class="content-causes">
    <?= substr(strip_tags($row['blog_content']), 0, 120); ?>
</td>                                                <td class="time-blogs"><?= $row['time']; ?></td>
                                                <td class="status-blogs"><?= $row['status']; ?></td>
                                                <td>
                                                    <div class="btn-group btn-group-sm" style="float: none;">
                                                        <a href="add-blogs.php?id=<?= $row['id']; ?>">
                                                            <button type="button"
                                                                class="tabledit-edit-button btn btn-sm btn-info"
                                                                style="float: none; margin: 5px;">
                                                                <span class="ti-pencil"></span>
                                                            </button>
                                                        </a>

                                                        <a href="blogs.php?delete=<?= $row['id']; ?>"
                                                           onclick="return confirm('Are you sure you want to delete this blog?');">
                                                            <button type="button"
                                                                class="tabledit-delete-button btn btn-sm btn-danger"
                                                                style="float: none; margin: 5px;">
                                                                <span class="ti-trash"></span>
                                                            </button>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>

                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <footer class="footer">
        © 2025
    </footer>
</div>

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
<script src="assets/js/app.js"></script>
</body>
</html>
