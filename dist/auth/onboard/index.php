<?php 
session_start();

if(isset($_SESSION['user_id']) && isset($_SESSION['user_code']))
    header('Location: ../../dashboard/');

    if(isset($_GET['id']) && isset($_GET['code'])){
        require '../../server/functions.php';
        $functions = new functions();
        $id = $_GET['id'];
        $code = $_GET['code'];
        if($onboard = $functions->getValue(USER_INVITES, "id = '$id' AND code ", $code)){
            $email = $onboard->email;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Onboarding</title>
    <link rel="icon" href="../../assets/images/favinv.png" type="image/x-icon">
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

.file-upload {
  background-color: #ffffff;
  /* width: 600px; */
  margin: 0 auto;
  padding: 20px;
  
}

.file-upload-btn {
  width: 100%;
  margin: 0;
  color: #fff;
  background: #00ADEF;
  border: none;
  padding: 10px;
  border-radius: 4px;
  border-bottom: 4px solid #00ADEF;
  transition: all .2s ease;
  outline: none;
  text-transform: uppercase;
  font-weight: 700;
}

.file-upload-btn:hover {
  background: #00ADEF;
  color: #ffffff;
  transition: all .2s ease;
  cursor: pointer;
}

.file-upload-btn:active {
  border: 0;
  transition: all .2s ease;
}

.file-upload-content {
  display: none;
  text-align: center;
}

.file-upload-input {
  position: absolute;
  margin: 0;
  padding: 0;
  width: 100%;
  height: 100%;
  outline: none;
  opacity: 0;
  cursor: pointer;
}

.image-upload-wrap {
  margin-top: 20px;
  /* border: 4px dashed #1FB264; */
  position: relative;
}

.image-dropping,
.image-upload-wrap:hover {
  background-color: #00ADEF;
  /* border: 4px dashed #ffffff; */
}

.image-title-wrap {
  padding: 0 15px 15px 15px;
  color: #222;
}

.drag-text {
  text-align: center;
}

.drag-text h3 {
  font-weight: 100;
  text-transform: uppercase;
  color: #15824B;
  padding: 60px 0;
}

.file-upload-image {
  /* max-height: 200px; */
  /* max-width: 200px; */
  margin: auto;
  padding: 20px;
  width: 100%;
}

.remove-image {
  width: 200px;
  margin: 0;
  color: #fff;
  background: #cd4535;
  border: none;
  padding: 10px;
  border-radius: 4px;
  border-bottom: 4px solid #b02818;
  transition: all .2s ease;
  outline: none;
  text-transform: uppercase;
  font-weight: 700;
}

.remove-image:hover {
  background: #c13b2a;
  color: #ffffff;
  transition: all .2s ease;
  cursor: pointer;
}

.remove-image:active {
  border: 0;
  transition: all .2s ease;
}


    </style>
</head>
<body>
    <div class="main-wrapper log-wrap">
        <div class="row align-items-center">
        <div class="col-lg-6 col-md-6 d-md-block d-none">
                <div class="text-center">
                    <img src="../../assets/images/investolo.png" alt="" class="img-fluid" width="80%">
                    <p style="margin-top:30%;"><i>Powered By AmSteve House</i></p>
                </div>
            </div>
            <div class="col-lg-6 col-md-6 px-lg-5 pt-5 px-4" style="background-color: rgb(9, 90, 122);">
            <h2 class="text-white text-center">Your Profile</h2>
            <form action="../../server/misc.php" method="POST" id="onboard-form" enctype="multipart/form-data">
                <div class="form-group mb-2">
                    <label class="form-control-label _0label">Email</label>
                    <input type="email" class="form-control mt-2" value="<?=$email?>" readonly>
                </div>
                <div class="form-group mb-2">
                    <label class="form-control-label _0label">First Name</label>
                    <input type="text" class="form-control mt-2" placeholder="Enter First Name" name="f_name" required>
                </div>
                <div class="form-group mb-2">
                    <label class="form-control-label _0label">Last Name</label>
                    <input type="text" class="form-control mt-2" placeholder="Enter Last Name" name="l_name" required>
                </div>
                <div class="form-group mb-3">
                    <label class="form-control-label _0label">Password</label>
                    <div class="pass-group position-relative" id="passwordInput">
                        <input type="password" id="password0" onkeyup="validatePassword(this)" class="form-control pass-input mt-2 py-3" placeholder="Enter your password" name="password" required>
                        <span class="text-white" id="password-feedback"></span>
                        <span class="toggle-password">
                          <span class="feather-eye" onclick="togglePwd(this, 0)"></span>
                          <span class="valid-password feather-check d-none text-success"></span>
                        </span>
                    </div>
                </div>
                <div class="form-group mb-2">
                    <label class="form-control-label _0label">Confirm Password</label>
                    <div class="pass-group position-relative" id="passwordInput2">
                        <input type="password" id="password1" class="form-control pass-input mt-2 py-3" placeholder="ReEnter password" name="password_confirmation" required onchange="validateConfirm(this)" onkeyup="validateConfirm(this)">
                        <span class="toggle-password feather-eye" onclick="togglePwd(this, 1)"></span>
                    </div>
                </div>
                <div class="form-group mb-2">
                    
<label for="" class="_0label">Upload Profile Picture</label>
<script class="jsbin" src="https://ajax.googleapis.com/ajax/libs/jquery/1/jquery.min.js"></script>
<div class="file-upload mt-2 rounded-3">
  <button class="file-upload-btn" type="button" onclick="$('.file-upload-input').trigger( 'click' )">Upload Profile Picture</button>

  <div class="image-upload-wrap">
    <input class="file-upload-input" type='file' name="image" onchange="readURL(this);" accept="image/*" name="user_image" required />
    <div class="drag-text">
      <h3>Drag and drop a file or select add Image</h3>
    </div>
  </div>
  <div class="file-upload-content">
    <img class="file-upload-image" src="#" alt="your image" />
    <div class="image-title-wrap">
      <button type="button" onclick="removeUpload()" class="remove-image">Remove <span class="image-title">Uploaded Image</span></button>
    </div>
  </div>
</div>


                </div>
                
                <div class="d-grid">
                    <input type="hidden" name="email" value="<?=$email?>">
                    <input type="hidden" name="id" value="<?=$onboard->id?>">
                    <input type="hidden" name="role" value="<?=$onboard->role?>">
                    <button name="onboard_submit" class="btn btn-primary btn-start _0btn mt-3 rounded-pill" type="submit">Complete Registration</button>
                </div>
            </form>
            </div>
           
        </div>
        <footer class="footer _fixed" id="footer">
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
        function togglePwd(btn, typ){
            if(btn.classList.contains('feather-eye')){
                btn.className = 'toggle-password feather-eye-off';
                document.querySelectorAll('.pass-input')[typ].type = "text";
            }else{
                btn.className = 'toggle-password feather-eye';
                document.querySelectorAll('.pass-input')[typ].type = "password";
            }
        }
        function validateConfirm(confirm){
          let pwd = document.querySelectorAll('.pass-input')[0];
          if(confirm.value != pwd.value) confirm.setCustomValidity("Passwords Don't Match");
          else confirm.setCustomValidity('');
        }
    </script>
    <script>
        

function readURL(input) {
if (input.files && input.files[0]) {

var reader = new FileReader();

reader.onload = function(e) {
  $('.image-upload-wrap').hide();

  $('.file-upload-image').attr('src', e.target.result);
  $('.file-upload-content').show();

  $('.image-title').html(input.files[0].name);
};

reader.readAsDataURL(input.files[0]);

} else {
removeUpload();
}
}

function removeUpload() {
$('.file-upload-input').replaceWith($('.file-upload-input').clone());
$('.file-upload-content').hide();
$('.image-upload-wrap').show();
}
$('.image-upload-wrap').bind('dragover', function () {
$('.image-upload-wrap').addClass('image-dropping');
});
$('.image-upload-wrap').bind('dragleave', function () {
$('.image-upload-wrap').removeClass('image-dropping');
});


    </script>
    <script>
function validatePassword(pwd) {
    const password = pwd.value;
    // Define validation criteria
    const minLength = 12;
    const hasUppercase = /[A-Z]/.test(password);
    const hasLowercase = /[a-z]/.test(password);
    const hasNumber = /[0-9]/.test(password);
    const hasSpecialChar = /[!@#$%^&*()_+\-=[\]{};':"\\|,.<>/?]/.test(password);
    const noConsecutiveRepetition = !/(.)\1{2}/.test(password);
  
    // Check if password meets all criteria
    let feedback = "";
    let validator = document.querySelector('.valid-password');
    if(!validator.classList.contains('d-none')) validator.classList.add('d-none');
    if (password.length < minLength) {
      feedback = "Password must be at least 12 characters long.";
      pwd.setCustomValidity("Password must be at least 12 characters long");
    } else if (!hasUppercase) {
      feedback = "Password must contain at least one uppercase letter.";
      pwd.setCustomValidity("Password must contain at least one uppercase letter");
    } else if (!hasLowercase) {
      feedback = "Password must contain at least one lowercase letter.";
      pwd.setCustomValidity("Password must contain at least one lowercase letter");
    } else if (!hasNumber) {
      feedback = "Password must contain at least one number.";
      pwd.setCustomValidity("Password must contain at least one number");
    } else if (!hasSpecialChar) {
      feedback = "Password must contain at least one special character.";
      pwd.setCustomValidity("Password must contain at least one special character");
    } else if (!noConsecutiveRepetition) {
      feedback = "Password cannot contain consecutive repetitions.";
      pwd.setCustomValidity("Password cannot contain consecutive repetitions");
    } else {
      feedback = "Password is valid.";
      document.querySelector('.valid-password').classList.remove('d-none');
      pwd.setCustomValidity("");
    }
  
    // Display feedback below the input field
    const feedbackElement = document.getElementById("password-feedback");
    feedbackElement.textContent = feedback;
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
