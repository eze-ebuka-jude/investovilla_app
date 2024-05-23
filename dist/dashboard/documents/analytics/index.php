<?php 
session_start();
if(isset($_SESSION['user_id']) && isset($_SESSION['user_code']) && isset($_GET['d'])) {
    $user_id = $_SESSION['user_id'];
    $user_code = $_SESSION['user_code'];

    include '../../../server/functions.php';

    $functions = new functions();

    $user = $functions->getUser("id = '$user_id' AND user", $user_code);
    $document = $functions->getValue(DOCUMENTS, 'id', $_GET['d']);
    if($document && $user->role < 2){
      $doc_dets = $functions->getByWhere(DOCUMENT_DETAILS, "document_id = '$document->id'");

        $user->profile_pic = (!$user->profile_pic || $user->profile_pic == '')?'thumb.jpg':$user->profile_pic;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Amstevehouse Analytics</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <style>
        body{
            background-color: darkslateblue;
        }
        ._0th{
            
        }
    </style>
</head>
<body>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
              <div class="d-flex align-items-center justify-content-center mb-5">
                  <div><h1 class="text-white">Analytics For Document (<span class="fst-italic"><?=$document->title?></span>)</h1></div>
                  <div class="d-none">icon</div>
              </div>
              <table class="table">
                <thead>
                  <tr>
                    <th scope="col" class="text-white text-center">Viewed By</th>
                    <th scope="col" class="text-white text-center">Email</th>
                    <th scope="col" class="text-white text-center">Total Time Spent</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                    if(empty($doc_dets) || !$doc_dets){
                      ?>
                        <tr>
                          <td colspan="3">
                            <div class="d-flex align-items-center justify-content-center text-white text-center">
                              <div>There are no viewers yet</div>
                            </div>
                          </td>
                        </tr>
                      <?php
                    }else{
                      foreach($doc_dets as $doc_det){
                        $doc = (object) $doc_det;
                        $doc_usr = $functions->getUser('id', $doc->user_id);
                        $t_min = (int)($doc->time/60); //number_format($doc->time/60, 1);
                        $t_sec = $doc->time%60;
                        $t_mins = $t_min>0?$t_min.' min':'';
                        $t_secs = $t_sec>0?$t_sec.' sec':'';
                        $t_div = $t_sec>0&&$t_min>0?' ':'';
                        // $t_min = $t_min < 1 ? $doc->time.' seconds' : $t_min.' minutes';
                        ?>
                          <tr>
                            <td class="text-white text-center"><?=$doc_usr->f_name.' '.$doc_usr->l_name?></td>
                            <td class="text-white text-center"><?=$doc_usr->email?></td>
                            <td class="text-white text-center"><?=$t_mins.$t_div.$t_secs?></td>
                          </tr>
                        <?php
                      }
                    }
                  ?>
                </tbody>
              </table>
            </div>
        </div>
    </div>
    






<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>

<?php

}else{
    header('Location: ../');    
}
}else{
    header('Location: ../../auth/login/');    
}

?>