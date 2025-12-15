<?php
ini_set('session.cookie_lifetime', 0);
ini_set('session.gc_maxlifetime', 0);
session_start();
include "../include/db.php";

if (isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

$login_error = "";

if (isset($_POST['loginBtn'])) {

    $username = trim($_POST['userName']);
    $password = trim($_POST['password']);

    $sql = "SELECT id FROM user WHERE username='$username' AND password='$password' LIMIT 1";
    $run = mysqli_query($connection, $sql);

    if (!$run) {
        die("Query Error: " . mysqli_error($connection));
    }

    if (mysqli_num_rows($run) === 1) {
        $_SESSION['admin'] = $username;
        $_SESSION['LAST_ACTIVITY'] = time();

        header("Location: index.php");
        exit();
    } else {
        $login_error = "Invalid Username or Password";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <title>Admin Login</title>
    <link rel="shortcut icon" href="assets/images/favicon.ico">
    <link href="assets/css/bootstrap.min.css" rel="stylesheet" type="text/css">
    <link href="assets/css/icons.css" rel="stylesheet" type="text/css">
    <link href="assets/css/style.css" rel="stylesheet" type="text/css">
    <style>
        body {
            background: linear-gradient(345deg, rgb(0 0 0 / 88%), rgb(214 156 47 / 97%)), url(../assets/images/slider_home_first_2.jpg);
    min-height: 100vh;
    background-size: cover;
    background-repeat: no-repeat;
    background-position: center;
        }
        .wrapper-page {
            max-width: 500px;
        }
        button.btn.btn-block.btn-login {
    background: #d7a038;
    color: white;
}
        .login-card {
            border: none;
            border-radius: 14px;
            background-color: white;
            box-shadow: 0 10px 35px rgba(0,0,0,0.18);
        }
        .brand-area img {
            height: 58px;
        }
        .brand-area h4 {
            margin-top: 12px;
            font-weight: 600;
        }
        .form-control {
            border-radius: 10px;
            padding: 12px;
        }
        .btn-login {
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            letter-spacing: 0.3px;
        }
        .text-muted a {
            color: #f1f1f1;
            text-decoration: underline;
        }
        .small-note {
            font-size: 12px;
        }
    </style>
</head>

<body class="fixed-left">

    <div class="d-flex align-items-center justify-content-center" style="min-height:100vh;">
        <div class="wrapper-page w-100 px-3">

            <div class="login-card">
                <div class="card-body p-5">
                    <div class="text-center \ mb-3">
                        <a href="index.php" class="logo logo-admin">
                            <img src="../assets/images/logo_white_main.png" alt="logo">
                        </a>
                    </div>

                    <?php if ($login_error != "") { ?>
                        <div class="alert alert-danger text-center py-2">
                            <?= htmlspecialchars($login_error); ?>
                        </div>
                    <?php } ?>

                    <form class="form-horizontal m-t-20" action="" method="POST">
                        <div class="form-group mb-3">
                            <label class="text-muted">Username</label>
                            <input class="form-control" type="text" name="userName" required placeholder="Enter your username">
                        </div>

                        <div class="form-group mb-3">
                            <label class="text-muted">Password</label>
                            <input class="form-control" type="password" name="password" required placeholder="Enter your password">
                        </div>

                        <div class="form-group text-center mt-4 mb-1">
                            <button class="btn btn-block btn-login" name="loginBtn" type="submit">Log In</button>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>

    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
</body>
</html>