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
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link href="../../assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="../../assets/css/fontawesome/css/all.min.css" rel="stylesheet">
    <link href="../../assets/css/fontawesome/css/fontawesome.min.css" rel="stylesheet">
    <link href="../../assets/css/feather.css" rel="stylesheet">
    <style>
        .toggle-password {
            position: absolute;
            right: 17px;
            top: 50%;
            transform: translateY(-50%);
            color: #cccccc;
            cursor: pointer;
        }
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
<body>
    <div class="main-wrapper log-wrap">
        <div class="row">
            <div class="col-lg-6 col-md-6 d-md-block d-none">
                <div class="text-center mt-5 pt-5">
                    <div class="mt-lg-5 pt-lg-5">
                    <img src="../../assets/images/investolo.png" alt="" class="img-fluid" width="80%">
                    </div>
                    <p style="margin-top:40%;"> <i> Powered By Amsteve House </i></p>
                </div>
            </div>
            <div class="col-lg-6 col-md-6 vh-100 px-lg-5 pt-5 px-4" style="background-color: rgb(9, 90, 122);">
            <p class="mt-3 _0log text-white">LOGIN TO YOUR DASHBOARD TO ACCESS OUR SERVICES</p>
                <p class="text-white">Your dashboard is just a few clicks away! Please provide the necessary information below to access it.</p>
                <h1 class="text-center text-white">Sign-In</h1>
            <form action="../../server/misc.php" method="POST" id="login-form">
                <div class="form-group mb-4">
                    <label class="form-control-label _0label text-white">Email</label>
                    <input type="text" class="form-control rounded-pill mt-2" placeholder="Enter your email address" name="user" required>
                </div>
                <div class="form-group">
                    <label class="form-control-label _0label text-white">Password</label>
                    <div class="pass-group position-relative">
                        <input type="password" class="form-control pass-input rounded-pill mt-2" placeholder="Enter your password" name="password" required>
                        <span class="toggle-password feather-eye" onclick="togglePwd(this)"></span>
                    </div>
                </div>
                <div class="d-flex justify-content-between">
                    <div><div class="forgot">
                    <span><a class="forgot-link _0fgt" href="../forgot/">Forgot Password?</a></span>
                </div></div>
                    <div> <div class="remember-me">
                    <label class="custom_check mr-2 mb-0 d-inline-flex remember-me _0fgt"> Remember me
                        <input type="checkbox" name="radio" id="remember-me">
                        <span class="checkmark"></span>
                    </label>
                </div></div>
                </div>
                <div class="d-grid">
                    <input type="hidden" name="login_submit">
                    <button class="btn btn-primary btn-start _0btn rounded-pill mt-3 py-2" type="submit">Sign In</button>
                </div>
            </form>
            <!-- <hr class="border-2 border-white w-75 mx-auto my-3"/>
            <form class="text-center" action="../../server/misc.php" method="POST">
                <input type="hidden" name="login_auto">
                <button class="btn btn-primary btn-start w-100 _0btn rounded-pill py-2 px-5" type="submit">Or Sign In as Guest</button>
            </form> -->
        </div>
           
        </div>
        <footer class="footer" id="footer">
            <!-- &copy; <script>document.write(new Date().getFullYear());</script> {{ Ogbol }}. All rights reserved. -->
        </footer>
        <?php 
            $swat = "../../assets/js/sweetalert2@9.js";
            $misc = "../../server/misc.php";
            include '../../dashboard/notify.php';
        ?>
    </div>
    <script src="../../assets/js/jquery-3.1.1.min.js"></script>
    <script src="../../assets/js/bootstrap.bundle.min.js"></script>
    <script>
        function togglePwd(btn){
            if(btn.classList.contains('feather-eye')){
                btn.className = 'toggle-password feather-eye-off';
                document.querySelector('input[type="password"').type = "text";
            }else{
                btn.className = 'toggle-password feather-eye';
                document.querySelector('input[name="password"').type = "password";
            }
        }
        const domain = "ogbol";
        document.querySelector('#login-form').addEventListener('submit', function(event) {
            event.preventDefault();
            if (document.querySelector('#remember-me').checked) {
                const username = document.querySelector('input[name="user"]').value;
                const password = document.querySelector('input[name="password"]').value;
                document.cookie = `domain=${domain}; re_user=${username}; re_password=${password}; expires=${new Date(Date.now() + 30 * 24 * 3600 * 1000).toUTCString()}; path=/`;
            }
            this.submit();
        });

        window.addEventListener('load', function() {
            const user = getCookie('re_user');
            const password = getCookie('re_password');
            if (user && password && getCookie('domain') === domain) {
                document.querySelector('input[name="user"]').value = user;
                document.querySelector('input[name="password"]').value = password;
            }
        });

        function getCookie(name) {
            const value = `; ${document.cookie}`;
            const parts = value.split(`; ${name}=`);
            if (parts.length === 2) return parts.pop().split(';').shift();
        }

    </script>
</body>
</html>

