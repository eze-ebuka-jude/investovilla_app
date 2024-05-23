<?php 
session_start();
if(isset($_SESSION['user_id']) && isset($_SESSION['user_code'])) {
    $user_id = $_SESSION['user_id'];
    $user_code = $_SESSION['user_code'];

    include '../../server/functions.php';

    $functions = new functions();

    $user = $functions->getUser("id = '$user_id' AND user", $user_code);

    if($user->role == 0 || $user->role == 1){
        $users = $functions->getByWhere(USERS, " NOT (role = '0' OR role = '1') ORDER BY id ");
    }else {
    }
//serialize($_POST['course_instructor']);
    $my_docs = $functions->getDocsForMe($user->id, $user->role);
    if($my_docs){
        $stmt = " id='".implode("' OR id='", $my_docs)."'";  
        $docs_for_me = $functions->getByWhere(DOCUMENTS, $stmt." ORDER BY id DESC ");
    }else { 
        $stmt = "";
        $docs_for_me = FALSE;
    }
    $wer = ($user->role>1)?"sender_id = '$user->id'":"recipient = 'tousers'"; 
    $docs_by_me = $functions->getByWhere(DOCUMENTS, " $wer ORDER BY id DESC");

    $user->profile_pic = (!$user->profile_pic || $user->profile_pic == '')?'thumb.jpg':$user->profile_pic;
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>InvestoVilla | Dashboard</title>
  <link rel="icon" href="../../assets/images/favinv.png" type="image/x-icon">
  <!-- plugins:css -->
  <link rel="stylesheet" href="../vendors/feather/feather.css">
  <link rel="stylesheet" href="../vendors/ti-icons/css/themify-icons.css">
  <link rel="stylesheet" href="../vendors/css/vendor.bundle.base.css">
  <!-- endinject -->
  <!-- Plugin css for this page -->
  <link rel="stylesheet" href="../vendors/datatables.net-bs4/dataTables.bootstrap4.css">
  <link rel="stylesheet" href="../vendors/ti-icons/css/themify-icons.css">
  <link rel="stylesheet" type="text/css" href="../js/select.dataTables.min.css">
  <!-- End plugin css for this page -->
  <!-- inject:css -->
  <link rel="stylesheet" href="../css/vertical-layout-light/style.css">
  <link href="../../assets/libs/bs-fileinput/fileinput.min.css" rel="stylesheet">
  <!-- endinject -->
  <link rel="stylesheet" href="../../assets/css/bootstrap.min.css">
  <!-- <link rel="shortcut icon" href="https://sandbox.amstevehouse.com/assets/images/pit.png" /> -->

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
    ._td1{
      font-weight: 700;
      color:rgb(65,187,126);
    }
    ._td2{
      font-weight: 700;
      color:rgb(0,173,239);
      background-color: rgba(163,225,249,0.5);
      padding:8px 13px 8px 13px;
      border-radius: 30px;
    }
    ._0btn{
      background-color: rgb(0,173,239) !important;
    }
  </style>
</head>
<body>
  <div class="container-scroller">
    <nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
      <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center">
      <a class="navbar-brand brand-logo ms-lg-4" href="./"><img src="../../assets/images/investolo.png" alt="logo"/></a>
        <a class="navbar-brand brand-logo-mini" href="../"><img src="../../assets/images/investolo.png" alt="logo"/></a>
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
              <img src="../../resources/profile/<?=$user->profile_pic?>" alt="profile"/>
            </a>
            <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="profileDropdown">
              <a class="dropdown-item">
                <i class="ti-settings text-primary"></i>
                Settings
              </a>
              <a class="dropdown-item" href="../logout.php">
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
                <div class="profile"><img src="../images/faces/face1.jpg" alt="image"><span class="online"></span></div>
                <div class="info">
                  <p>Thomas Douglas</p>
                  <p>Available</p>
                </div>
                <small class="text-muted my-auto">19 min</small>
              </li>
              <li class="list">
                <div class="profile"><img src="../images/faces/face2.jpg" alt="image"><span class="offline"></span></div>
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
                <div class="profile"><img src="../images/faces/face3.jpg" alt="image"><span class="online"></span></div>
                <div class="info">
                  <p>Daniel Russell</p>
                  <p>Available</p>
                </div>
                <small class="text-muted my-auto">14 min</small>
              </li>
              <li class="list">
                <div class="profile"><img src="../images/faces/face4.jpg" alt="image"><span class="offline"></span></div>
                <div class="info">
                  <p>James Richardson</p>
                  <p>Away</p>
                </div>
                <small class="text-muted my-auto">2 min</small>
              </li>
              <li class="list">
                <div class="profile"><img src="../images/faces/face5.jpg" alt="image"><span class="online"></span></div>
                <div class="info">
                  <p>Madeline Kennedy</p>
                  <p>Available</p>
                </div>
                <small class="text-muted my-auto">5 min</small>
              </li>
              <li class="list">
                <div class="profile"><img src="../images/faces/face6.jpg" alt="image"><span class="online"></span></div>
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
            <a class="nav-link" href="../">
              <i class="icon-grid menu-icon"></i>
              <span class="menu-title">Dashboard</span>
            </a>
          </li>
          <?php if($user->role != 3){ ?>
            <li class="nav-item mt-3">
            <a class="nav-link" href="../settings">
              <i class="icon-grid menu-icon"></i>
              <span class="menu-title">Settings</span>
            </a>
          </li>
          <?php } ?>
          <li class="nav-item mt-3">
            <a class="nav-link" href="../documents">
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
                      <h3 class="text-center">Received Documents</h3>
                      <div class="col-12">
                        <div class="table-responsive">
                          <table id="example" class="display expandable-table" style="width:100%">
                          <thead>
                            <tr>
                              <th class="text-center">Documents</th>
                              <th class="text-center">Uploaded By</th>
                              <th class="text-center">Date</th>
                              <th class="text-center">Action</th>
                            </tr>
                          </thead>
                          <tbody>
                            <?php
                                if(empty($docs_for_me) || !$docs_for_me){
                                    ?>
                                        <tr>
                                            <td colspan="4">
                                                <div class="sell-table-group d-flex align-items-center justify-content-center">
                                                    <div>
                                                        There are no documents yet
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php
                                }else{
                                    foreach($docs_for_me as $document){
                                        $item = (object) $document;
                                        if($item->recipient == 'toadmins' && ($user->role == 0 || $user->role == 1)){
                                          $sender = $functions->getUser("id", $item->sender_id);
                                          $s_email = $sender->email;
                                        }else{
                                          $sender = (object) ["f_name" => "From", "l_name" => "Admin"];
                                          $s_email = "Admin";
                                        }
                                        ?>
                                            <tr>
                                                <td class="_td1 text-center"><?=$item->title?></td>
                                                <td class="sell-table-group  text-center">
                                                  <h6 class="_td2 d-inline">
                                                  <?=$sender->f_name.' '.$sender->l_name?>
                                                  </h6>
                                                </td>
                                                <td class="text-center"><?=$functions->formatDate($item->date_published)?></td>
                                                <td class="text-center">
                                                    <?php 
                                                        if($item->attachment != 'None'){ ?>
                                                            <div class="sell-table-group">         
                                                                <?php
                                                                  if($user->role<2){ ?>
                                                                    <a href="javascript:void(0)" onclick="viewDoc(<?=$item->id?>)" class="btn _0btn text-white py-2">View Document</a>
                                                                  <?php }else{ ?>
                                                                    <a href="document/?d=<?=$item->id?>" class="btn _0btn text-white py-2">View Document</a>
                                                                  <?php }
                                                                ?>
                                                            </div>
                                                        <?php }else{ ?>
                                                            <div class="sell-table-group">Not Available</div>
                                                        <?php }
                                                    ?>    
                                                </td>
                                            </tr>

                                            <div class="modal fade" data-name-id="doc_modal" id="viewDoc<?=$item->id?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                              <div class="modal-dialog">
                                                <div class="modal-content">
                                                  <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel"><?=$item->title?></h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                  </div>
                                                  <div class="modal-body">
                                                    <div>
                                                      <div><b>From:</b> <?=$sender->f_name.' '.$sender->l_name?> (<?=$s_email?>) </div>
                                                      <div class="mt-3"><b>Description:</b> <?=$item->description?></div>
                                                      <div class="mt-3">Image Description<br><img width="100%" src="../../resources/<?=$item->thumbnail?>" alt="<?=$item->title.' Image'?>"/></div>
                                                    </div>
                                                    <div class="text-center mt-3"><a class=" btn btn-success w-100" href="../../resources/<?=$item->attachment?>" target="_blank">Download</a></div>
                                                  </div>
                                                  <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                  </div>
                                                </div>
                                              </div>
                                            </div>
                                        <?php
                                    }
                                }
                            ?>
                          </tbody>
                        </table>
                        </div>
                      </div>
                    </div>
                </div>
              </div>
            </div>
          </div>

            <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">                  
                  <h3 class="card-title mt-4 text-center">See All the Documents you have Uploaded</h3>
                  <div class="row">
                    <div class="col-12">
                      <div class="table-responsive mt-4">
                        <table id="example" class="display expandable-table" style="width:100%">
                          <thead>
                            <tr>
                              <th class="text-center">Document</th>
                              <th class="text-center">Date Uploaded</th>
                              <th class="text-center">Action</th>
                            </tr>
                          </thead>
                          <tbody>
                            <?php
                                if(empty($docs_by_me) || !$docs_by_me){
                                    ?>
                                        <tr>
                                            <td colspan="4">
                                                <div class="sell-table-group d-flex align-items-center justify-content-center">
                                                    <div>
                                                        You have no documents yet
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php
                                }else{
                                    foreach($docs_by_me as $document){
                                        $item = (object) $document;
                                        ?>
                                            <tr>
                                                <td class="text-center _td1"><?=$item->title?></td>
                                                <td class="text-center"><?=$functions->formatDate($item->date_published)?></td>
                                                <td class="text-center">
                                                    <?php 
                                                        if($item->attachment != 'None'){ ?>
                                                            <div class="sell-table-group">
                                                            <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#viewMyDoc<?=$item->id?>" class="btn btn-success text-white">Preview</a>
                                                            <?php if($user->role < 2){ ?>
                                                            <a href="analytics/?d=<?=$item->id?>" class="btn btn-secondary text-white">Viewers</a>
                                                            <a href="javascript:void(0)"  data-bs-toggle="modal" data-bs-target="#permitDoc<?=$item->id?>" class="btn btn-warning text-white">Permissions</a>
                                                            <?php 
                                                              $msg = "'WARNING','Are you sure want to delete this document? This action cannot be reversed','warning'";
                                                                  $tgt = "'documents'";
                                                                  $ext = "'$item->id', 'delete'";
                                                                  $_SESSION['confirm_det']['det'.$item->id] = ["id='$item->id'"];
                                                                  ?> 
                                                              <a href="javascript:void(0)" onclick="alertConfirm(<?=$msg.','.$tgt.','.$ext?>)" class="btn btn-danger">Delete</a> <?php } ?>
                                                            </div>
                                                        <?php }else{ ?>
                                                            <div class="sell-table-group">Not Available</div>
                                                        <?php }
                                                    ?>    
                                                </td>
                                            </tr>

                                            <div class="modal fade" id="viewMyDoc<?=$item->id?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                              <div class="modal-dialog">
                                                <div class="modal-content">
                                                  <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel"><?=$item->title?></h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                  </div>
                                                  <div class="modal-body">
                                                    <div>
                                                      <div><b>Description:</b> <?=$item->description?></div>
                                                      <div><b>Preview</b><br><img class="w-100 w-full" src="../../resources/<?=$item->thumbnail?>" alt="<?=$item->title.' Image'?>"/></div>
                                                    </div>
                                                    <!-- <div class="text-center"><a class=" btn btn-success" href="../../resources/<?=$item->attachment?>" target="_blank">Download</a></div> -->
                                                  </div>
                                                  <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                  </div>
                                                </div>
                                              </div>
                                            </div>
                                            <!-- Modal -->
                                            <div class="modal fade" id="permitDoc<?=$item->id?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                              <div class="modal-dialog" style="width:800px; max-width: 90%;">
                                                <div class="modal-content">
                                                  <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel">Access Rights for <?=$item->title?></h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                  </div>
                                                  <div class="modal-body">
                                                    <div class="d-flex justify-content-between border-bottom">
                                                      <div>Name</div>
                                                      <div>Email</div>
                                                      <div>Permission</div>
                                                    </div>
                                                    <?php
                                                      if(empty($users) || !$users){
                                                        ?>
                                                          <div class="d-flex align-items-center justify-content-center">
                                                            <div>There are no users</div>
                                                          </div>
                                                        <?php
                                                      }else{
                                                        $view_array = (!is_null($item->view_access)) ? unserialize($item->view_access) : [];
                                                        $share_array = (!is_null($item->share_access)) ? unserialize($item->share_access) : [];
                                                        $preview_array = (!is_null($item->preview_access)) ? unserialize($item->preview_access) : [];
                                                        $download_array = (!is_null($item->download_access)) ? unserialize($item->download_access) : [];
                                                        // $share_array = unserialize($item->share_access);
                                                        foreach($users as $user_profile){
                                                          $person = (object) $user_profile;
                                                          if($view_array != NULL){
                                                              if(in_array($person->id, $view_array)) $can_view = 'checked';
                                                              else $can_view = '';
                                                          }else $can_view = '';
                                                          if($share_array != NULL){
                                                              if(in_array($person->id, $share_array)) $can_share = 'checked';
                                                              else $can_share = '';
                                                          }else $can_share = '';
                                                          if($preview_array != NULL){
                                                              if(in_array($person->id, $preview_array)) $can_preview = 'checked';
                                                              else $can_preview = '';
                                                          }else $can_preview = '';
                                                          if($download_array != NULL){
                                                              if(in_array($person->id, $download_array)) $can_download = 'checked';
                                                              else $can_download = '';
                                                          }else $can_download = '';
                                                          ?>
                                                            <div class="d-flex justify-content-between mt-4">
                                                              <div><b><?=$person->f_name.' '.$person->l_name?></b></div>
                                                              <div><a href="mailto:<?=$person->email?>"><?=$person->email?></a></div>
                                                              <div>
                                                              <div class="d-flex">
                                                              <div>
                                                                  <label for="">View</label>
                                                                  <input onchange="updateAccess(this, 'can_view', '<?=$person->id?>', '<?=$item->id?>')" <?=$can_view?> type="checkbox">
                                                                </div>
                                                                <div class="ms-2">
                                                                  <label for="">Preview</label>
                                                                  <input onchange="updateAccess(this, 'can_preview', '<?=$person->id?>', '<?=$item->id?>')" <?=$can_preview?> type="checkbox">
                                                                </div>
                                                                <div class="ms-2">
                                                                  <label for="">Download</label>
                                                                  <input onchange="updateAccess(this, 'can_download', '<?=$person->id?>', '<?=$item->id?>')" <?=$can_download?> type="checkbox">
                                                                </div>
                                                                <div class="ms-2">
                                                                  <label for="">Sign</label>
                                                                  <input onchange="updateAccess(this, 'can_share', '<?=$person->id?>', '<?=$item->id?>')" <?=$can_share?> type="checkbox">
                                                                </div>
                                                                <!-- <div class="ms-2">
                                                                <label for="">Share</label>
                                                                  <input onchange="updateAccess(this, 'can_share', 'person->id', 'item->id?>')" can_share?> type="checkbox" >
                                                                </div> -->
                                                              </div>
                                                              </div>
                                                            </div>
                                                          <?php
                                                        }
                                                      }
                                                    ?>  
                                                  </div>
                                                  <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                    <!-- <button type="button" class="btn btn-primary">Save changes</button> -->
                                                  </div>
                                                </div>
                                              </div>
                                            </div>

                                            <div class="modal fade" id="docViewers<?=$item->id?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                              <div class="modal-dialog">
                                                <div class="modal-content">
                                                  <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel"><?=$item->title?></h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                  </div>
                                                  <div class="modal-body">
                                                    <div>
                                                      <div><b>List of Viewers</b></div>
                                                      <?php 
                                                        $doc_dets = $functions->getByWhere(DOCUMENT_DETAILS, "document_id = '$item->id'");
                                                        if(empty($doc_dets) || !$doc_dets){
                                                          ?>
                                                            <div class="d-flex align-items-center justify-content-center">
                                                              <div>There are no viewers yet</div>
                                                            </div>
                                                          <?php
                                                        }else{
                                                            echo "<ul>";
                                                          foreach($doc_dets as $doc_det){
                                                            $doc = (object) $doc_det;
                                                            $doc_usr = $functions->getUser('id', $doc->user_id);
                                                            $t_min = number_format($doc->time/60, 1);
                                                            $t_min = $t_min < 1 ? $doc->time.' seconds' : $t_min.' minutes';
                                                            echo "<li> <span class='wer'> $doc_usr->f_name </span> with email: <span class='weremail'> $doc_usr->email </span> viewed this document for <span class='wertime'> $t_min </span> </li>";
                                                          }
                                                          echo "</ul>";
                                                        }
                                                      ?>
                                                    </div>
                                                  </div>
                                                  <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                  </div>
                                                </div>
                                              </div>
                                            </div>
                                        <?php
                                    }
                                }
                            ?>
                          </tbody>
                      </table>
                      </div>
                    </div>
                  </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="d-flex align-items-center justify-content-between">
                        <div class="pt-3"><p class="card-title">Upload New Document -></p></div>
                        <div><a href="javascript:void(0)" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-doc">Upload Document</a></div>
                    </div>
        </div>
        <!-- content-wrapper ends -->
        <!-- partial:partials/_footer.html -->
        <?php 
            $swat = "../../assets/js/sweetalert2@9.js";
            $misc = "../../server/misc.php";
            include '../../dashboard/notify.php';
        ?>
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
                            <div class="form-group mb-0 <?=$user->role==2?'d-none':''?>">
                                <label class="mt-4 add-course-label">Document Thumbnail</label>
                                <div class="relative-form">
                                    <input id="multiFileT" type="file" accept=".jpg,.jpeg,.png" name="thumbnail">
                                </div>
                            </div>
                            <div class="form-group text-center">
                                <input type="hidden" name="doc_upload">
                                <input type="hidden" name="user_id" value="<?=$user->id?>">
                                <input type="hidden" name="recipient" value="<?=($user->role==2)?'toadmins':'tousers'?>">
                                <button type="submit" class="btn btn-primary mt-5 mb-3 ">Upload</button>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer clearfix">
                        <button type="button" class="btn btn-outline-danger btn-sm pull-right" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
        <footer class="footer">
          <div class="d-sm-flex justify-content-center justify-content-sm-between">
            <span class="text-muted text-center text-sm-left d-block d-sm-inline-block">© 2024, AM-Steve House, Inc. or its affiliates. All rights reserved.</span>
          </div>
        </footer>
        <!-- partial -->
      </div>
      <!-- main-panel ends -->
    </div>
    <!-- page-body-wrapper ends -->
  </div>
  <!-- container-scroller -->

  <!-- plugins:js -->
  <script src="../vendors/js/vendor.bundle.base.js"></script>
  <!-- endinject -->
  <!-- Plugin js for this page -->
  <script src="../vendors/chart.js/Chart.min.js"></script>
  <script src="../vendors/datatables.net/jquery.dataTables.js"></script>
  <script src="../vendors/datatables.net-bs4/dataTables.bootstrap4.js"></script>
  <script src="../js/dataTables.select.min.js"></script>

  <!-- End plugin js for this page -->
  <!-- inject:js -->
  <script src="../js/off-canvas.js"></script>
  <script src="../../assets/js/bootstrap.bundle.min.js"></script>
  <script src="../js/hoverable-collapse.js"></script>
  <script src="../js/template.js"></script>
  <script src="../js/settings.js"></script>
  <script src="../js/todolist.js"></script>
  <!-- endinject -->
  <!-- Custom js for this page-->
  <script src="../js/dashboard.js"></script>
  <script src="../js/Chart.roundedBarCharts.js"></script>
  <!-- End custom js for this page-->
  <script src="../../assets/libs/bs-fileinput/fileinput.min.js"></script>
    <script src="../../assets/libs/bs-fileinput/sortable.min.js"></script>
    <script src="../../assets/libs/bs-fileinput/theme.min.js"></script>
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
      //updateAccess(this, 'can_view', '<?=$person->id?>', '<?=$item->id?>')
      function updateAccess(el,col,usr,doc){
        let act = el.checked?'add':'sub';
        let fr = document.createElement('form');
        fr.method = "post";
        fr.action = "<?=$misc?>";

        let h_col = document.createElement('input'), h_usr = document.createElement('input'), h_act = document.createElement('input'), h_doc = document.createElement('input');
        h_col.type = h_usr.type = h_doc.type = h_act.type = "hidden";
        h_col.name = "col"; h_col.value = col;
        h_usr.name = "usr"; h_usr.value = usr;
        h_act.name = "act"; h_act.value = act;
        h_doc.name = "doc"; h_doc.value = doc;
        fr.appendChild(h_act);
        fr.appendChild(h_usr);
        fr.appendChild(h_col);
        fr.appendChild(h_doc);
        document.body.appendChild(fr);
        fr.submit();
      }
    </script>
    <script>
      function viewDoc(doc){
        let modL = document.querySelector('#viewDoc'+doc+'.modal.fade.show[data-name-id="doc_modal"]'), e_, a_='waiting', u_ = <?=$user->role?>;
        e_ = setInterval(() => {
          modL = document.querySelector('#viewDoc'+doc+'.modal.fade.show[data-name-id="doc_modal"]');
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
        $('#viewDoc'+doc).modal('show');
      }
    </script>
</body>

</html>

<?php

}else{
    header('Location: ../../auth/login/');    
}

?>