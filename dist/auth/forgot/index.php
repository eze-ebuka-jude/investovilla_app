<?php 
session_start();

if(isset($_SESSION['user_id']) && isset($_SESSION['user_code']))
    header('Location: ../../dashboard/');

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link href="../../assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="../../assets/css/fontawesome/css/all.min.css" rel="stylesheet">
    <link href="../../assets/css/fontawesome/css/fontawesome.min.css" rel="stylesheet">
    <style>
              ._0log{
    font-size: 20px;
    font-weight: 700;
}
._0btn{
    font-weight: 700;
    background-color: rgb(0,173,239) !important;
}
._0label{
    font-weight: 700;
}
._0fgt{
    text-decoration: none;
    color: rgb(0,173,239);
}
    </style>
</head>
<body style="background-color: rgb(9, 90, 122);">
    <div class="main-wrapper log-wrap">
        <div class="row justify-content-center align-items-center mt-5">
            <div class="col-lg-6">
                <h1 class="text-center text-white mt-5">Recover Your Account</h1>
            <form action="../../server/misc.php" method="POST" id="login-form">
                <div class="form-group">
                    <label class="form-control-label _0label text-white">Email</label>
                    <input type="email" class="form-control rounded-pill mt-2" placeholder="Enter your email address" name="user" required>
                </div>
                <div class="d-grid">
                    <input type="hidden" name="forgot_submit">
                    <button class="btn btn-primary btn-start _0btn rounded-pill mt-4" type="submit">Proceed</button>
                </div> 
                <div class="forgot mt-3">
                    <span><a class="forgot-link _0fgt" href="../login/">Back to login</a></span>
                </div>
            </form>
            </div>
    
        </div>
        <footer class="footer text-center text-white mt-5" id="footer">
            &copy; <script>document.write(new Date().getFullYear());</script> {{ Ogbol }}. All rights reserved.
        </footer>
        <?php 
            $swat = "../../assets/js/sweetalert2@9.js";
            $misc = "../../server/misc.php";
            include '../../dashboard/notify.php';
        ?>
    </div>
    <script src="../../assets/js/jquery-3.1.1.min.js"></script>
    <script src="../../assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>

