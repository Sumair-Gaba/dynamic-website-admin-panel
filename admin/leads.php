<?php
include('../include/db.php');
include('../include/function.php');

// Delete a lead if requested
if (isset($_GET['delete'])) {
    $deleteId = intval($_GET['delete']);
    if ($deleteId > 0) {
        delete_where('contact_leads', "id=$deleteId");
    }
    header('Location: leads.php');
    exit;
}

// Fetch all leads
$leads = read_orderby('contact_leads', '*', 'id DESC');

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
                                    <li class="breadcrumb-item active">Contact Leads</li>
                                </ol>
                            </div>
                            <h4 class="page-title">Contact Leads</h4>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-12">
                        <div class="card m-b-30">
                            <div class="card-body">
                                <table class="table table-striped">
                                    <thead class="thead-default">
                                        <tr>
                                            <th>#</th>
                                            <th>First Name</th>
                                            <th>Last Name</th>
                                            <th>Email</th>
                                            <th>Phone</th>
                                            <th>Message</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($row = mysqli_fetch_assoc($leads)) { ?>
                                            <tr>
                                                <th scope="row"><?= $row['id']; ?></th>
                                                <td><?= htmlspecialchars($row['first_name']); ?></td>
                                                <td><?= htmlspecialchars($row['last_name']); ?></td>
                                                <td><?= htmlspecialchars($row['email']); ?></td>
                                                <td><?= htmlspecialchars($row['phone_number']); ?></td>
                                                <td><?= nl2br(htmlspecialchars($row['message'])); ?></td>
                                                <td>
                                                    <a href="leads.php?delete=<?= $row['id']; ?>"
                                                           onclick="return confirm('Delete this lead?');">
                                                            <button type="button"
                                                                class="tabledit-delete-button btn btn-sm btn-danger"
                                                                style="float: none; margin: 5px;">
                                                                <span class="ti-trash"></span>
                                                            </button>
                                                        </a>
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


