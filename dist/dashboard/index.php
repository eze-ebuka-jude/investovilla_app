<?php 
session_start();
if(isset($_SESSION['user_id']) && isset($_SESSION['user_code'])) {
    $user_id = $_SESSION['user_id'];
    $user_code = $_SESSION['user_code'];

    include '../server/functions.php';

    $functions = new functions();
    $settings =  (object) $functions->getByWhere(EMAIL_DETAILS, " id = '1'")[0];
    $notifiable = $functions->getValue(ADMIN_DETAILS, 'id', "1");
    $user = $functions->getUser("id = '$user_id' AND user", $user_code);
    $user->profile_pic = (!$user->profile_pic || $user->profile_pic == '')?'thumb.jpg':$user->profile_pic;
    if($user->role == 0 || $user->role == 1){
        $users = $functions->getByWhere(USERS, " NOT (role = '0') ORDER BY role ");
    }else {
    }
    unset($_SESSION['confirm_det']);
    unset($_SESSION['confirm_delta']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>InvestoVilla | Dashboard</title>
  <link rel="icon" href="../assets/images/favinv.png" type="image/x-icon">

  <!-- plugins:css -->
  <link rel="stylesheet" href="vendors/feather/feather.css">
  <link rel="stylesheet" href="vendors/ti-icons/css/themify-icons.css">
  <link rel="stylesheet" href="vendors/css/vendor.bundle.base.css">
  <!-- endinject -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <!-- Plugin css for this page -->
  <link rel="stylesheet" href="vendors/datatables.net-bs4/dataTables.bootstrap4.css">
  <link rel="stylesheet" href="vendors/ti-icons/css/themify-icons.css">
  <link rel="stylesheet" type="text/css" href="js/select.dataTables.min.css">
  <!-- End plugin css for this page -->
  <!-- inject:css -->
  <link rel="stylesheet" href="css/vertical-layout-light/style.css">
  <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
  <!-- endinject -->
  <!-- <link rel="shortcut icon" href="https://sandbox.amstevehouse.com/assets/images/pit.png" /> -->

  <style>
    ._0info{
      background-color: rgb(163,225,249);
      border: 5px solid white;
      padding: 30px;
      border-radius: 30px;
      box-shadow: 0px 0px 10px 0px rgba(0, 0, 0, 0.5);
    }
    ._0cl{
      color:black;
    }
    ._0card{
      border-radius: 30px;
      box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
      border: none;
    }
    ._0card:hover{
     background-color: rgb(0 173 239 / 16%);
    }
    ._0info2{
      border-radius: 30px;
      box-shadow: 0px 0px 10px 0px rgba(0, 0, 0, 0.5);
    }
    ._0user{
      background-color:rgb(163,225,249);
    }
    .nav-item{
      background-color: transparent !important;
    }
   
  </style>
</head>
<body>
  <div class="container-scroller">
    <!-- partial:partials/_navbar -->
    <nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
      <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center">
        <a class="navbar-brand brand-logo mr-5" href="./"><img src="../assets/images/investolo.png" class="ms-lg-4" alt="logo"/></a>
        <a class="navbar-brand brand-logo-mini" href="./"><img src="../assets/images/investolo.png" alt="logo"/></a>
      </div>
      <div class="navbar-menu-wrapper d-flex align-items-center justify-content-end">
        <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
          <span class="icon-menu"></span>
        </button>
        <ul class="navbar-nav mr-lg-2">
          <li class="nav-item nav-search d-none d-lg-block">
            <!-- <div class="input-group">
              <div class="input-group-prepend hover-cursor" id="navbar-search-icon">
                <span class="input-group-text" id="search">
                  <i class="icon-search"></i>
                </span>
              </div>
              <input type="text" class="form-control" id="navbar-search-input" placeholder="Search now" aria-label="search" aria-describedby="search">
            </div> -->
          </li>
        </ul>
        <ul class="navbar-nav navbar-nav-right">
          <!-- <li class="nav-item dropdown">
            <a class="nav-link count-indicator dropdown-toggle" id="notificationDropdown" href="#" data-toggle="dropdown">
              <i class="icon-bell mx-0"></i>
              <span class="count"></span>
            </a>
            <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list" aria-labelledby="notificationDropdown">
              <p class="mb-0 font-weight-normal float-left dropdown-header">Notifications</p>
              <a class="dropdown-item preview-item">
                <div class="preview-thumbnail">
                  <div class="preview-icon bg-success">
                    <i class="ti-info-alt mx-0"></i>
                  </div>
                </div>
                <div class="preview-item-content">
                  <h6 class="preview-subject font-weight-normal">Application Error</h6>
                  <p class="font-weight-light small-text mb-0 text-muted">
                    Just now
                  </p>
                </div>
              </a>
              <a class="dropdown-item preview-item">
                <div class="preview-thumbnail">
                  <div class="preview-icon bg-warning">
                    <i class="ti-settings mx-0"></i>
                  </div>
                </div>
                <div class="preview-item-content">
                  <h6 class="preview-subject font-weight-normal">Settings</h6>
                  <p class="font-weight-light small-text mb-0 text-muted">
                    Private message
                  </p>
                </div>
              </a>
              <a class="dropdown-item preview-item">
                <div class="preview-thumbnail">
                  <div class="preview-icon bg-info">
                    <i class="ti-user mx-0"></i>
                  </div>
                </div>
                <div class="preview-item-content">
                  <h6 class="preview-subject font-weight-normal">New user registration</h6>
                  <p class="font-weight-light small-text mb-0 text-muted">
                    2 days ago
                  </p>
                </div>
              </a>
            </div>
          </li> -->
          <li class="nav-item nav-profile dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" id="profileDropdown">
              <img src="../resources/profile/<?=$user->profile_pic?>" alt="profile"/>
            </a>
            <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="profileDropdown">
              <a class="dropdown-item">
                <i class="ti-settings text-primary"></i>
                Settings
              </a>
              <a class="dropdown-item" href="logout.php">
                <i class="ti-power-off text-primary"></i>
                Logout
              </a>
            </div>
          </li>
          <!-- <li class="nav-item nav-settings d-none d-lg-flex">
            <a class="nav-link" href="#">
              <i class="icon-ellipsis"></i>
            </a>
          </li> -->
        </ul>
        <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
          <span class="icon-menu"></span>
        </button>
      </div>
    </nav>
    <!-- partial -->
    <div class="container-fluid page-body-wrapper ps-0">
      <!-- partial:partials/_settings-panel -->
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
                <div class="profile"><img src="images/faces/face1.jpg" alt="image"><span class="online"></span></div>
                <div class="info">
                  <p>Thomas Douglas</p>
                  <p>Available</p>
                </div>
                <small class="text-muted my-auto">19 min</small>
              </li>
              <li class="list">
                <div class="profile"><img src="images/faces/face2.jpg" alt="image"><span class="offline"></span></div>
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
                <div class="profile"><img src="images/faces/face3.jpg" alt="image"><span class="online"></span></div>
                <div class="info">
                  <p>Daniel Russell</p>
                  <p>Available</p>
                </div>
                <small class="text-muted my-auto">14 min</small>
              </li>
              <li class="list">
                <div class="profile"><img src="images/faces/face4.jpg" alt="image"><span class="offline"></span></div>
                <div class="info">
                  <p>James Richardson</p>
                  <p>Away</p>
                </div>
                <small class="text-muted my-auto">2 min</small>
              </li>
              <li class="list">
                <div class="profile"><img src="images/faces/face5.jpg" alt="image"><span class="online"></span></div>
                <div class="info">
                  <p>Madeline Kennedy</p>
                  <p>Available</p>
                </div>
                <small class="text-muted my-auto">5 min</small>
              </li>
              <li class="list">
                <div class="profile"><img src="images/faces/face6.jpg" alt="image"><span class="online"></span></div>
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
      <!-- partial:partials/_sidebar -->
      <nav class="sidebar sidebar-offcanvas" id="sidebar">
        <ul class="nav">
          <li class="nav-item">
            <a class="nav-link" href="./">
              <i class="icon-grid menu-icon"></i>
              <span class="menu-title">Dashboard</span>
            </a>
          </li>
          <?php if($user->role != 3){ ?>
          <li class="nav-item mt-3">
            <a class="nav-link" href="./settings">
              <i class="icon-grid menu-icon"></i>
              <span class="menu-title">Settings</span>
            </a>
          </li>
          <?php } ?>
          <li class="nav-item mt-3">
            <a class="nav-link" href="./documents">
              <i class="icon-grid menu-icon"></i>
              <span class="menu-title">Documents</span>
            </a>
          </li>
        
          
        </ul>
      </nav>
      <!-- partial -->
      
        

        
      <?php 
            $swat = "../assets/js/sweetalert2@9.js";
            $misc = "../server/misc.php";
            include 'notify.php';
        ?>
      <div class="main-panel">
      <!-- <div class="container">
            <div class="row">
              <h1>This part is to show document that user has been granted right to see</h1>
            </div>
          </div> -->
        <!-- </div> -->
        <div class="content-wrapper">
          <div class="row">
            <div class="col-md-12 grid-margin">
              <div class="row">
                <div class="col-12 col-xl-12 mb-4 mb-xl-0">
                  <div class="">
                    <div><h3 class="font-weight-bold" style="color:rgb(0,173,239);"> <i> Welcome <?=$user->f_name.' '.$user->l_name?> (<?=$user->email?>) </i></h3>
                    </div>
                    <div class="ms-3"> <h5>(<?=$functions->getRole($user->role)?>)</h5></div>
                  </div>
                  <marquee behavior="" direction="" class="fw-bold mt-2"> <i> “Invest in High-Impact Ventures with Guaranteed 100x Return" !!! “Risk-Adjusted Multi-level Venture Financing into Global Hectocorns at its Finest” !!! “Re-Inventing Startup Venture Financing to Offer You Hassle-Free Investing Experience and Great ROI” !!! </i></marquee>

                  <hr>
                  
                 
                </div>
                <div class="col-12 col-xl-6">
                  <div class="">
                    <?php
                      if($user->role == 0 || $user->role == 1){ ?>
                        <div>
                          <p class="mt-3">Click the Button below to onboard a new User</p>
                        <a href="javascript:void(0)" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-user">Add New User</a>
                        
                        </div>  
                       <div class="row mt-3">
                        <div class="col-lg-12">
                          <form action="<?=$misc?>" method="post">
                          <label for=""> <h5> Upload Important Information </h5></label>
                          <textarea name="notification" id="" rows="5" class="w-100"><?=$notifiable->notification?></textarea>
                          <button class="btn btn-success w-100" name="send_notify">Submit</button>
                          </form>
                        </div>
                       </div>    
                      <?php }else{ ?>
                        <div class="dropdown flex-md-grow-1 flex-xl-grow-0 d-none">
                          <button class="btn btn-sm btn-light bg-white dropdown-toggle" type="button" id="dropdownMenuDate2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                          <i class="mdi mdi-calendar"></i> Today (10 Jan 2021)
                          </button>
                          <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuDate2">
                            <a class="dropdown-item" href="#">January - March</a>
                            <a class="dropdown-item" href="#">March - June</a>
                            <a class="dropdown-item" href="#">June - August</a>
                            <a class="dropdown-item" href="#">August - November</a>
                          </div>
                        </div>
                    <?php } ?>
                  </div>
                </div>
              </div>
            </div>
          </div>   
          <?php if($user->role==0 || $user->role == 1){ ?>
            <div class="row">
              <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <p class="card-title">See All Users</p>
                    <div class="row">
                      <div class="col-12">
                        <div class="table-responsive">
                          <table id="example" class="display expandable-table" style="width:100%">
                            <thead>
                              <tr>
                                <th class="text-center">Name</th>
                                <th class="text-center">Email</th>
                                <th class="text-center">Date Registered</th>
                                <th class="text-center">Action</th>
                              </tr>
                            </thead>
                            <tbody>
                              <?php
                                if(empty($users) || !$users){
                                  ?>
                                    <tr>
                                      <td colspan="3">
                                        <div class="d-flex align-items-center justify-content-center">
                                          <div>There are no users</div>
                                        </div>
                                      </td>
                                    </tr>
                                  <?php
                                }else{
                                  foreach($users as $user_profile){
                                    $person = (object) $user_profile;
                                    if($user->role == 1 && $person->role == 1) continue;
                                    $user_status = ($person->status==0)?'enable':'suspend';
                                    $user_btn = ($person->status==0)?'success':'warning';
                                    // $del_status = 'delete';
                                    $new_status = ($person->status==0)?1:0;
                                    $msg0 = "'INFO'";
                                    $msg1 = "'Are you sure you want to $user_status this user?'";
                                    $msg2 = "'info'";
                                    $det = ["status = '$new_status'", "id='$person->id' AND user='$person->user'"];
                                    $_SESSION['confirm_det']['det'.$person->id] = [$det[0], $det[1]];
                                    $tgt = "'users'";
                                    $col1 = "'status'";
                                    ?>
                                      <tr>
                                        <td>
                                          <b><?=$person->f_name.' '.$person->l_name?></b>
                                        </td>
                                        <td>
                                          <a href="<?=$person->role==3?'':'mailto:'.$person->email?>"><?=$person->email?></a>
                                        </td>
                                        <td><?=$person->date_created?></td>
                                        <td>
                                          <?php 
                                            $msg = "'WARNING','Are you sure want to delete this user? This action cannot be reversed','warning'";
                                            $tgt = "'users'";
                                            $col2 = "'delete'";
                                            $_SESSION['confirm_delta']['del'.$person->id] = ["id='$person->id'"];
                                          ?>
                                          <div class="<?=$person->role==3?'text-start':'text-center'?>" style="white-space:nowrap;">
                                            <a class='btn py-3 text-white fw-bold btn-<?=$user_btn?> ' href="javascript:void(0);" onclick="alertConfirm(<?=$msg0.','.$msg1.','.$msg2.','.$tgt.','.$person->id.','.$col1?>)"><?=ucfirst($user_status)?> User</a>
                                            <?php if($person->role != 3){ ?>
                                              <a href="javascript:void(0);" onclick="alertConfirm(<?=$msg.','.$tgt.','.$person->id.','.$col2?>)" class="btn btn-danger py-3 text-white fw-bold">Delete</a>
                                              <a href="./documents" class="btn btn-primary py-3 text-white fw-bold">Send Document</a>
                                            <?php } ?>
                                            
                                          </div>
                                        </td>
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
                  </div>
                </div>
              </div>
            </div>
          <?php } else if($user->role==1){ ?>
              <div class="row" id="user">
                  <div style="height: 80vh;">
                      <h3>Admin Dashboard</h3>
                  </div>
              </div>
          <?php } else {
              $notifiable = $functions->getValue(ADMIN_DETAILS, 'id', "1");
            ?>
              <div class="row" id="user">
                  <div class="d-flex align-items-center">
                  <div class=" _0user px-3 py-2 rounded-4 _0info">
                      <i class="fa-solid fa-user text-white"></i>
                      </div>
                    <div>
                      <h3 class="text-center pt-2 _0cl ms-3" style="color:rgb(0,173,239);">Dashboard</h3>
                      </div>
                      
                  </div>
                  <div class="row <?=($notifiable->notification && $notifiable->notification!='')?'':'d-none'?>">
                  <div class="col-lg-7">
                    <div class="mt-4 _0info h-100">
                      <div class="d-flex align-items-center justify-content-between">
                        <div><h3><i> Important Information</i></h3></div>
                        <div class="ms-2"><i class="fa-solid fa-bell text-white" style="font-size:30px;"></i></div>
                      </div>
                     
                      <p class="my-3" style="font-size: 20px;"><?=$notifiable->notification?></p>
                    </div>
                  </div>
                  <div class="col-lg-5">
                    <div class="card mt-4 p-3 _0info2 h-100">
                      <h3 class="text-center"> <i> Monitor your investment</i></h3>
                      <hr>
                      <div>
                        
                      </div>
                      <img src="./../assets/images/investment4.jpg" alt="" height="140px"  class="rounded-4">
                    </div>
                  </div>
                  </div>
                  
              </div>

              <div class="row my-5">
              <?php 
                $my_docs = $functions->getDocsForMe($user->id, $user->role);
                if($my_docs){
                    $stmt = " id='".implode("' OR id='", $my_docs)."'";  
                    $docs_for_me = $functions->getByWhere(DOCUMENTS, $stmt." ORDER BY id DESC ");
                }else { 
                    $stmt = "";
                    $docs_for_me = FALSE;
                }
                  if(empty($docs_for_me) || !$docs_for_me){
                      ?>
                          <h3 class="text-center">You currently have no documents to attend to</h3>
                      <?php
                    }else{
                      echo '<h3 class="text-center mt-5" style="color:rgb(0,173,239);">You have documents to attend to</h3>';
                        foreach($docs_for_me as $document){
                            $item = (object) $document;
                            ?>
                              <div class="col-lg-4 mt-3">
                                <div class="card _0card">
                                  <img src="../resources/<?=$item->thumbnail?>" alt="<?=$item->title.' Image'?>" class="card-img-top" height="200px">
                                  <div class="card-body">
                                    <h5 class="card-title fw-bold" style="color:rgb(0,173,239);"><?=$item->title?></h5>
                                    <p class="card-text"> <i> <?=$item->description?> </i></p>
                                    <a href="documents/document/?d=<?=$item->id?>" class="btn btn-primary w-100 rounded-pill border-0" style="background-color:rgb(0,173,239);">View</a>
                                  </div>
                                </div>
                              </div>
                            <?php
                        }
                    }
                ?>
              </div>
          <?php } ?>     

        <div class="modal text-left" id="add-user" tabindex="-1" role="dialog" aria-labelledby="myModalLabel2" aria-hidden="true" style="background-color: #000a;">
            <div class="modal-dialog" role="document" style="width:500px;max-width:80%;">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title"><b>Add New User</b></h5>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form action="<?=$misc?>" method="post" enctype="multipart/form-data">
                            <div class="form-group">
                              <label for="message" class="add-course-label">Custom Message</label>
                              <textarea class="form-control" name="message" id="message" cols="30" rows="5" width="100%"><?=($user->role<2)?$settings->message:''?></textarea>    
                            </div>
                          
                            <div class="form-group">
                                <label class="add-course-label">Enter Email</label>
                                <input type="email" class="form-control" placeholder="john.doe@mail.com" name="email" required>
                            </div>
                            <?php if($user->role == 0 || $user->role == 1) { ?>
                                <div class="form-group">
                                    <label class="add-course-label">Select Role</label>
                                    <select class="form-control" name="role" required>
                                        <option value="" selected disabled>Select One</option>
                                        <option value="2">User</option>
                                        <option value="3">Guest</option>
                                        <?=($user->role==0)?'<option value="1">Admin</option>':''?>
                                    </select>
                                </div>
                            <?php } ?>

                            <div class="form-group text-center">
                                <button name="add_member" type="submit" class="btn btn-primary mt-3 mb-3 ">Submit</button>
                            </div>
                        </form>
                        <!-- <div class="google-bg text-center">
                            <span>Or onboard multiple users</span>
                            <div class="">
                                <ul class="">
                                    <li><a href="../../error/?t=403">Upload from Excel Sheet</a></li>
                                    <li><a href="../../error/?t=403">Upload from CSV</a></li>
                                </ul>
                            </div>
                        </div> -->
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
  <script src="vendors/js/vendor.bundle.base.js"></script>
  <!-- endinject -->
  <!-- Plugin js for this page -->
  <script src="vendors/chart.js/Chart.min.js"></script>
  <script src="vendors/datatables.net/jquery.dataTables.js"></script>
  <script src="vendors/datatables.net-bs4/dataTables.bootstrap4.js"></script>
  <script src="js/dataTables.select.min.js"></script>

  <!-- End plugin js for this page -->
  <!-- inject:js -->
  <script src="js/off-canvas.js"></script>
  <script src="../assets/js/bootstrap.bundle.min.js"></script>
  <script src="js/hoverable-collapse.js"></script>
  <script src="js/template.js"></script>
  <script src="js/settings.js"></script>
  <script src="js/todolist.js"></script>
  <!-- endinject -->
  <!-- Custom js for this page-->
  <script src="js/dashboard.js"></script>
  <script src="js/Chart.roundedBarCharts.js"></script>
  <!-- End custom js for this page-->
</body>

</html>


<?php

}else{
    header('Location: ../auth/login/');    
}

?>