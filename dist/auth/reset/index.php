<?php 
session_start();

if(isset($_SESSION['user_id']) && isset($_SESSION['user_code']))
    header('Location: ../../dashboard/');

    if(isset($_GET['id']) && isset($_GET['code'])){
        require '../../server/functions.php';
        $functions = new functions();
        $id = $_GET['id'];
        $code = $_GET['code'];
        if($resets = $functions->getValue(USER_RESETS, "id = '$id' AND code ", $code)){
            $email = $resets->email;

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset</title>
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
    color:white;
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
            <form action="../../server/misc.php" method="POST" id="onboard-form">
                <div class="form-group mb-2">
                    <label class="form-control-label _0label">Email</label>
                    <input type="email" class="form-control" value="<?=$email?>" readonly>
                </div>
                <div class="form-group mb-2">
                    <label class="form-control-label _0label">Password</label>
                    <div class="pass-group position-relative" id="passwordInput">
                        <input type="password" class="form-control pass-input" placeholder="Create a new password" name="password" required>
                        <span class="toggle-password feather-eye"></span>
                    </div>
                </div>
                <div class="d-grid">
                    <input type="hidden" name="email" value="<?=$email?>">
                    <input type="hidden" name="user" value="<?=$resets->user_id?>">
                    <input type="hidden" name="id" value="<?=$resets->id?>">
                    <button name="reset_submit" class="btn btn-primary btn-start" type="submit">Complete Reset</button>
                </div>
            </form>
            </div>
          
        </div>
        <footer class="footer _fixed text-white mt-4" id="footer">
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
    </script>
</body>
</html>

<?php

    }else{
        header('Location: ../../error/?t=500');
    }
}else{
    header('Location: ../../error/?t=404');
}

?>
