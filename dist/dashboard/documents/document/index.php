<?php 
session_start();
if(isset($_SESSION['user_id']) && isset($_SESSION['user_code']) && isset($_GET['d'])) {
    $user_id = $_SESSION['user_id'];
    $user_code = $_SESSION['user_code'];

    include '../../../server/functions.php';

    $functions = new functions();

    $user = $functions->getUser("id = '$user_id' AND user", $user_code);
    $document = $functions->getValue(DOCUMENTS, 'id', $_GET['d']);
    $view_array = (!is_null($document->view_access)) ? unserialize($document->view_access) : [];
    $share_array = (!is_null($document->share_access)) ? unserialize($document->share_access) : [];
    $preview_array = (!is_null($document->preview_access)) ? unserialize($document->preview_access) : [];
    $download_array = (!is_null($document->download_access)) ? unserialize($document->download_access) : [];
    if( $document){

        $user->profile_pic = (!$user->profile_pic || $user->profile_pic == '')?'thumb.jpg':$user->profile_pic;
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Amsteve Housing | Dashboard</title>
  <!-- plugins:css -->
  <link rel="stylesheet" href="../../vendors/feather/feather.css">
  <link rel="stylesheet" href="../../vendors/ti-icons/css/themify-icons.css">
  <link rel="stylesheet" href="../../vendors/css/vendor.bundle.base.css">
  <!-- endinject -->
  <!-- Plugin css for this page -->
  <link rel="stylesheet" href="../../vendors/datatables.net-bs4/dataTables.bootstrap4.css">
  <link rel="stylesheet" href="../../vendors/ti-icons/css/themify-icons.css">
  <link rel="stylesheet" type="text/css" href="../../js/select.dataTables.min.css">
  <!-- End plugin css for this page -->
  <!-- inject:css -->
  <link rel="stylesheet" href="../../css/vertical-layout-light/style.css">
  <link href="../../../assets/libs/bs-fileinput/fileinput.min.css" rel="stylesheet">
  <!-- endinject -->
  <link rel="stylesheet" href="../../../assets/css/bootstrap.min.css">
  <link rel="shortcut icon" href="https://sandbox.amstevehouse.com/assets/images/pit.png" />

  <style>
    .wer{
      text-transform: uppercase;
      font-weight: 900;
      color:rgb(25,135,84);
    }
    .weremail{
      color: blue;
      border-bottom: 2px solid blue;
    }
    .wertime{
      font-weight: bold;
    }
  </style>
</head>
<body>
  <div class="container-scroller">
    <nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
      <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center">
        <a class="navbar-brand brand-logo mr-5" href="../../"><img src="../../images/pit.png" class="mr-2" alt="logo"/></a>
        <a class="navbar-brand brand-logo-mini" href="../../"><img src="../../images/pit.png" alt="logo"/></a>
      </div>
      <div class="navbar-menu-wrapper d-flex align-items-center justify-content-end">
        <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
          <span class="icon-menu"></span>
        </button>
        <ul class="navbar-nav mr-lg-2">
          <li class="nav-item nav-search d-none d-lg-block">
          </li>
        </ul>
        <ul class="navbar-nav navbar-nav-right">
          <li class="nav-item nav-profile dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" id="profileDropdown">
              <img src="../../../resources/profile/<?=$user->profile_pic?>" alt="profile"/>
            </a>
            <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="profileDropdown">
              <a class="dropdown-item">
                <i class="ti-settings text-primary"></i>
                Settings
              </a>
              <a class="dropdown-item" href="../../logout.php">
                <i class="ti-power-off text-primary"></i>
                Logout
              </a>
            </div>
          </li>
        </ul>
        <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
          <span class="icon-menu"></span>
        </button>
      </div>
    </nav>
    <!-- partial -->
    <div class="container-fluid page-body-wrapper ps-0">
      <!-- partial:partials/_settings-panel.html -->
      <div class="theme-setting-wrapper">
        <div id="settings-trigger"><i class="ti-settings"></i></div>
        <div id="theme-settings" class="settings-panel">
          <i class="settings-close ti-close"></i>
          <p class="settings-heading">SIDEBAR SKINS</p>
          <div class="sidebar-bg-options selected" id="sidebar-light-theme"><div class="img-ss rounded-circle bg-light border mr-3"></div>Light</div>
          <div class="sidebar-bg-options" id="sidebar-dark-theme"><div class="img-ss rounded-circle bg-dark border mr-3"></div>Dark</div>
          <p class="settings-heading mt-2">HEADER SKINS</p>
          <div class="color-tiles mx-0 px-4">
            <div class="tiles success"></div>
            <div class="tiles warning"></div>
            <div class="tiles danger"></div>
            <div class="tiles info"></div>
            <div class="tiles dark"></div>
            <div class="tiles default"></div>
          </div>
        </div>
      </div>
      <div id="right-sidebar" class="settings-panel">
        <i class="settings-close ti-close"></i>
        <ul class="nav nav-tabs border-top" id="setting-panel" role="tablist">
          <li class="nav-item">
            <a class="nav-link active" id="todo-tab" data-toggle="tab" href="#todo-section" role="tab" aria-controls="todo-section" aria-expanded="true">TO DO LIST</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" id="chats-tab" data-toggle="tab" href="#chats-section" role="tab" aria-controls="chats-section">CHATS</a>
          </li>
        </ul>
        <div class="tab-content" id="setting-content">
          <div class="tab-pane fade show active scroll-wrapper" id="todo-section" role="tabpanel" aria-labelledby="todo-section">
            <div class="add-items d-flex px-3 mb-0">
              <form class="form w-100">
                <div class="form-group d-flex">
                  <input type="text" class="form-control todo-list-input" placeholder="Add To-do">
                  <button type="submit" class="add btn btn-primary todo-list-add-btn" id="add-task">Add</button>
                </div>
              </form>
            </div>
            <div class="list-wrapper px-3">
              <ul class="d-flex flex-column-reverse todo-list">
                <li>
                  <div class="form-check">
                    <label class="form-check-label">
                      <input class="checkbox" type="checkbox">
                      Team review meeting at 3.00 PM
                    </label>
                  </div>
                  <i class="remove ti-close"></i>
                </li>
                <li>
                  <div class="form-check">
                    <label class="form-check-label">
                      <input class="checkbox" type="checkbox">
                      Prepare for presentation
                    </label>
                  </div>
                  <i class="remove ti-close"></i>
                </li>
                <li>
                  <div class="form-check">
                    <label class="form-check-label">
                      <input class="checkbox" type="checkbox">
                      Resolve all the low priority tickets due today
                    </label>
                  </div>
                  <i class="remove ti-close"></i>
                </li>
                <li class="completed">
                  <div class="form-check">
                    <label class="form-check-label">
                      <input class="checkbox" type="checkbox" checked>
                      Schedule meeting for next week
                    </label>
                  </div>
                  <i class="remove ti-close"></i>
                </li>
                <li class="completed">
                  <div class="form-check">
                    <label class="form-check-label">
                      <input class="checkbox" type="checkbox" checked>
                      Project review
                    </label>
                  </div>
                  <i class="remove ti-close"></i>
                </li>
              </ul>
            </div>
            <h4 class="px-3 text-muted mt-5 font-weight-light mb-0">Events</h4>
            <div class="events pt-4 px-3">
              <div class="wrapper d-flex mb-2">
                <i class="ti-control-record text-primary mr-2"></i>
                <span>Feb 11 2018</span>
              </div>
              <p class="mb-0 font-weight-thin text-gray">Creating component page build a js</p>
              <p class="text-gray mb-0">The total number of sessions</p>
            </div>
            <div class="events pt-4 px-3">
              <div class="wrapper d-flex mb-2">
                <i class="ti-control-record text-primary mr-2"></i>
                <span>Feb 7 2018</span>
              </div>
              <p class="mb-0 font-weight-thin text-gray">Meeting with Alisa</p>
              <p class="text-gray mb-0 ">Call Sarah Graves</p>
            </div>
          </div>
          <!-- To do section tab ends -->
          <div class="tab-pane fade" id="chats-section" role="tabpanel" aria-labelledby="chats-section">
            <div class="d-flex align-items-center justify-content-between border-bottom">
              <p class="settings-heading border-top-0 mb-3 pl-3 pt-0 border-bottom-0 pb-0">Friends</p>
              <small class="settings-heading border-top-0 mb-3 pt-0 border-bottom-0 pb-0 pr-3 font-weight-normal">See All</small>
            </div>
            <ul class="chat-list">
              <li class="list active">
                <div class="profile"><img src="../../images/faces/face1.jpg" alt="image"><span class="online"></span></div>
                <div class="info">
                  <p>Thomas Douglas</p>
                  <p>Available</p>
                </div>
                <small class="text-muted my-auto">19 min</small>
              </li>
              <li class="list">
                <div class="profile"><img src="../../images/faces/face2.jpg" alt="image"><span class="offline"></span></div>
                <div class="info">
                  <div class="wrapper d-flex">
                    <p>Catherine</p>
                  </div>
                  <p>Away</p>
                </div>
                <div class="badge badge-success badge-pill my-auto mx-2">4</div>
                <small class="text-muted my-auto">23 min</small>
              </li>
              <li class="list">
                <div class="profile"><img src="../../images/faces/face3.jpg" alt="image"><span class="online"></span></div>
                <div class="info">
                  <p>Daniel Russell</p>
                  <p>Available</p>
                </div>
                <small class="text-muted my-auto">14 min</small>
              </li>
              <li class="list">
                <div class="profile"><img src="../../images/faces/face4.jpg" alt="image"><span class="offline"></span></div>
                <div class="info">
                  <p>James Richardson</p>
                  <p>Away</p>
                </div>
                <small class="text-muted my-auto">2 min</small>
              </li>
              <li class="list">
                <div class="profile"><img src="../../images/faces/face5.jpg" alt="image"><span class="online"></span></div>
                <div class="info">
                  <p>Madeline Kennedy</p>
                  <p>Available</p>
                </div>
                <small class="text-muted my-auto">5 min</small>
              </li>
              <li class="list">
                <div class="profile"><img src="../../images/faces/face6.jpg" alt="image"><span class="online"></span></div>
                <div class="info">
                  <p>Sarah Graves</p>
                  <p>Available</p>
                </div>
                <small class="text-muted my-auto">47 min</small>
              </li>
            </ul>
          </div>
          <!-- chat tab ends -->
        </div>
      </div>
      <!-- partial -->
      <!-- partial:partials/_sidebar.html -->
      <nav class="sidebar sidebar-offcanvas" id="sidebar">
        <ul class="nav">
          <li class="nav-item">
            <a class="nav-link" href="../../">
              <i class="icon-grid menu-icon"></i>
              <span class="menu-title">Dashboard</span>
            </a>
          </li>
          <?php if($user->role != 3){ ?>
            <li class="nav-item mt-3">
            <a class="nav-link" href="../../settings">
              <i class="icon-grid menu-icon"></i>
              <span class="menu-title">Settings</span>
            </a>
          </li>
          <?php } ?>
          <li class="nav-item mt-3">
            <a class="nav-link" href="../../documents">
              <i class="icon-grid menu-icon"></i>
              <span class="menu-title">Documents</span>
            </a>
          </li>
          
      
        </ul>
      </nav>
      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
   
          <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                 
                    <div class="row">
                      <div class="col-lg-7">
                      <img src="../../../resources/<?=$document->thumbnail?>" alt="" class="img-fluid">

                      <h1 class="text-center mt-5" style="color:rgb(0,173,239);">Document Title: </h1>
                      <h3 class="text-center">
                      <?=$document->title?>
                      </h3>

                      <div>
                        <h1 class="text-center" style="color:rgb(0,173,239);">Document Description:</h1>
                        <h3 class="text-center"><?=$document->description?></h3>
                      </div>

                      
                     
                      
                      </div>
                      
                      <div class="col-lg-5">
                        <div>
                          <?php
                            if(($preview_array != NULL || $user->role < 2) && (in_array($user->id, $preview_array) || $user->role < 2)){
                                if($document->attachment != 'None'){ ?>
                                  <!-- <a href="../../viewerjs-0.5.8/ViewerJS/#../../../resources/<?=$document->attachment?>" class="btn btn-primary w-100">Preview Document</a> -->
                                  <!-- data-bs-toggle="modal" data-bs-target="#preview-doc" -->
                                  <a href="#!" onclick="viewDoc('preview-doc')" class="btn btn-primary w-100 py-3">Preview Document</a>
                                  <!-- <br>NB: The above button will not work on localhost. Use the button below to see how the viewer performs on server<br> -->
                                  <a href="#!"  onclick="viewDoc('remote-doc')" class="btn btn-primary w-100 d-none">Test preview on Localhost</a>
                                  <!-- <div class="text-center mt-3"><a class=" btn btn-success w-100" href="../../resources/<?=$document->attachment?>" target="_blank">Download</a></div> -->
                                <?php }else{ ?>
                                  <div class="sell-table-group">Not Available</div>
                                <?php }
                              }else{ ?>
                                <a href="" class="btn btn-primary w-100 disabled" disabled>Preview Document</a>
                              <?php }
                          ?>
                        </div>
                        <div class="mt-2">
                          <?php
                            if(($download_array != NULL || $user->role < 2) && (in_array($user->id, $download_array) || $user->role < 2)){
                                if($document->attachment != 'None'){ ?>
                                  <a href="../../../resources/<?=$document->attachment?>" target="_blank" class="btn btn-success w-100 py-3">Download Document for Signing</a>
                                <?php }else{ ?>
                                  <div class="sell-table-group">Not Available</div>
                                <?php }
                              }else{ ?>
                                <a href="" class="btn btn-success w-100 disabled py-3" disabled>Download Document for Signing</a>
                              <?php }
                          ?> 
                        </div>
                        <div class="mt-2">
                          <div>
                            <?php
                              if(($share_array != NULL || $user->role < 2) && (in_array($user->id, $share_array) || $user->role < 2)){
                                  if($document->attachment != 'None'){ ?>
                                    <a href="javascript:void(0)" class="btn btn-primary w-100 py-3" data-bs-toggle="modal" data-bs-target="#add-doc">Upload Signed Document</a>
                                  <?php }else{ ?>
                                    <div class="sell-table-group">Not Available</div>
                                  <?php }
                                }else{ ?>
                                  <a href="" class="btn btn-primary w-100 disabled py-3" disabled>Upload Signed Document</a>
                                <?php }
                            ?> 
                          </div>
                        </div>       
                      </div>
                    </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- content-wrapper ends -->
        <!-- partial:partials/_footer.html -->
        <?php 
            $swat = "../../../assets/js/sweetalert2@9.js";
            $misc = "../../../server/misc.php";
            include '../../../dashboard/notify.php';
            $resource_loc = $functions->getCredential("domain_url");
            $doc_file = "http://ieee802.org/secmail/docIZSEwEqHFr.doc";
            $doc_fille = $resource_loc."/resources/2004.pdf";
        ?>
        <div class="modal fade text-left" id="preview-doc" tabindex="-1" role="dialog" aria-labelledby="myModalLabel2"
        aria-hidden="true">
            <div class="modal-dialog" role="document" style="width:800px;max-width:90%;">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title"><b>Preview Document</b></h5>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                      <iframe sandbox="allow-scripts allow-same-origin" style="width: 100%;height: 80vh" src='https://docs.google.com/gview?url=<?=$resource_loc."/resources/".$document->attachment?>&embedded=true' frameborder="0"></iframe>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade text-left" id="remote-doc" tabindex="-1" role="dialog" aria-labelledby="myModalLabel2"
        aria-hidden="true">
            <div class="modal-dialog" role="document" style="width:800px;max-width:90%;">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title"><b>Preview Document</b></h5>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                      <iframe sandbox="allow-scripts allow-same-origin" style="width: 100%;height: 80vh" src='https://docs.google.com/gview?url=<?=$doc_file?>&embedded=true' frameborder="0"></iframe>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade text-left" id="add-doc" tabindex="-1" role="dialog" aria-labelledby="myModalLabel2"
        aria-hidden="true">
            <div class="modal-dialog" role="document" style="width:600px;max-width:90%;">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title"><b>Upload Document</b></h5>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="task-form" action="<?=$misc?>" method="post" enctype="multipart/form-data">
                          <div class="form-group">
                                <label class="add-course-label">Document Title</label>
                                <input type="text" class="form-control" placeholder="Document title" name="title" required>
                            </div>
                            <div class="form-group">
                                <label class="add-course-label">Document Description</label>
                                <textarea class="form-control" placeholder="Document description" name="description" required></textarea>
                            </div>
                            <div class="form-group mb-0">
                                <label class="mt-4 add-course-label">Upload Document</label>
                                <div class="relative-form">
                                    <input id="multiFileA" type="file" accept=".jpg,.jpeg,.pdf,.png,.py,.html,.css,.js,.php,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.txt,.csv" name="attachment">
                                </div>
                            </div>
                            <div class="form-group mb-0 <?=$user->role>1?'d-none':''?>">
                                <label class="mt-4 add-course-label">Document Thumbnail</label>
                                <div class="relative-form">
                                    <input id="multiFileT" type="file" accept=".jpg,.jpeg,.png" name="thumbnail">
                                </div>
                            </div>
                            <div class="form-group text-center">
                                <input type="hidden" name="doc_upload">
                                <input type="hidden" name="user_id" value="<?=$user->id?>">
                                <input type="hidden" name="recipient" value="<?=($user->role>1)?'toadmins':'tousers'?>">

                                <p>
                                  <h3>--Declaration Statement--</h3>
                          
By clicking to upload this signed document, I hereby declare and confirm the following:
I have provided correct and true information to the best of my knowledge in this document.
I have read and understood the terms and conditions governing the use of this platform, as well as my participation in AM-Steve House investment opportunities.
I acknowledge and agree that any information provided by me which is found to be false or misleading may result in legal consequences.
I understand that I am indemnifying AM-Steve House, InvestoVilla, the Project Company, and any of their affiliate entities from any damages or losses that may occur due to incorrect information provided by me.
Furthermore, I consent to the processing of my personal data in accordance with the platform's privacy policy for the purposes of this transaction.

I agree that this declaration is a binding statement and that I am responsible for the accuracy and authenticity of the information provided.”</p>
                                <button type="submit" class="btn btn-primary mt-5 mb-3 w-100">Upload</button>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer clearfix">
                        <button type="button" class="btn btn-outline-danger btn-sm pull-right" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
        <!-- <footer class="footer">
          <div class="d-sm-flex justify-content-center justify-content-sm-between">
            <span class="text-muted text-center text-sm-left d-block d-sm-inline-block">Copyright &copy; <script>document.write(new Date().getFullYear());</script>.  Bootstrap admin template from BootstrapDash. All rights reserved.</span>
          </div>
        </footer> -->
        <!-- partial -->
      </div>
      <!-- main-panel ends -->
    </div>
    <!-- page-body-wrapper ends -->
  </div>
  <!-- container-scroller -->

  <!-- plugins:js -->
  <script src="../../vendors/js/vendor.bundle.base.js"></script>
  <!-- endinject -->
  <!-- Plugin js for this page -->
  <script src="../../vendors/chart.js/Chart.min.js"></script>
  <script src="../../vendors/datatables.net/jquery.dataTables.js"></script>
  <script src="../../vendors/datatables.net-bs4/dataTables.bootstrap4.js"></script>
  <script src="../../js/dataTables.select.min.js"></script>

  <!-- End plugin js for this page -->
  <!-- inject:js -->
  <script src="../../js/off-canvas.js"></script>
  <script src="../../../assets/js/bootstrap.bundle.min.js"></script>
  <script src="../../js/hoverable-collapse.js"></script>
  <script src="../../js/template.js"></script>
  <script src="../../js/settings.js"></script>
  <script src="../../js/todolist.js"></script>
  <!-- endinject -->
  <!-- Custom js for this page-->
  <script src="../../js/dashboard.js"></script>
  <script src="../../js/Chart.roundedBarCharts.js"></script>
  <!-- End custom js for this page-->
  <script src="../../../assets/libs/bs-fileinput/fileinput.min.js"></script>
    <script src="../../../assets/libs/bs-fileinput/sortable.min.js"></script>
    <script src="../../../assets/libs/bs-fileinput/theme.min.js"></script>
    <script>
      ["#multiFileA", "#multiFileT"].forEach(fileId=>{
        $(fileId).fileinput({
            'theme': 'fa',
            'uploadUrl': '#',
            showRemove: false,
            showUpload: false,
            showZoom: false,
            showCaption: false,
            browseClass: "btn btn-danger",
            browseLabel: " Click to Upload",
            browseIcon: "<i class='fa fa-plus'></i>",
            overwriteInitial: true,
            initialPreviewAsData: true,
            fileActionSettings :{
                showUpload: false,
                showZoom: false,
            removeIcon: "<i class='fa fa-times'></i>",
            }
        });
      });
        
    </script>
    <script>
      function viewDoc(tgt){
        let modL = document.querySelector('#'+tgt+'.modal.fade.show'), doc = <?=$document->id?>, e_, a_='waiting', u_ = <?=$user->role?>;
        e_ = setInterval(() => {
          modL = document.querySelector('#'+tgt+'.modal.fade.show');
          if(modL && u_ > 1){
            $.get("<?=$misc?>?usr=<?=$user->id?>&doc="+doc+"&update=stat", function(data, status){
              if(data == 0 || data == '0'){
                clearInterval(e_);
                a_ = 'waiting';
              }
            });
            a_ = 'started';
          }else{
            if(a_ == 'started') {
              clearInterval(e_);
              a_ = 'waiting';
            }
          }
        }, 5000);
        $('#'+tgt).modal('show');
      }
      $(document).ready(function () {
          $('.ndfHFb-c4YZDc-Wrql6b').remove();
          console.log($('.ndfHFb-c4YZDc-DARUcf-NGme3c-YPqjbf').width());
          //ndfHFb-c4YZDc-DARUcf-NGme3c-YPqjbf
      });

    </script>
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