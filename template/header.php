<!DOCTYPE html>
<html lang="en">

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=ISO-8859-1">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title> RHEMA </title>
  <meta content="" name="description">
  <meta content="" name="keywords">

    <!-- Favicons -->
  <link href="assets/img/RBTCLOGO.png" rel="icon">
  <link href="assets/img/RBTCLOGO.png" rel="apple-touch-icon">

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.css" />

  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css" />
<link rel="stylesheet"href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.dataTables.min.css"/>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
<link href="simplelightbox-master/dist/simple-lightbox.min.css" rel="stylesheet" type="text/css">
  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/quill/quill.snow.css" rel="stylesheet">
  <link href="assets/vendor/quill/quill.bubble.css" rel="stylesheet">
  <link href="assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="assets/vendor/simple-datatables/style.css" rel="stylesheet">

   <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css">



  <!-- Template Main CSS File -->
  <link href="assets/css/style.css" rel="stylesheet">

  <!-- =======================================================
  * Template Name: NiceAdmin
  * Updated: May 30 2023 with Bootstrap v5.3.0
  * Template URL: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->

<style>
  .card .card-body .gallery a img 
  {
        margin-top: 5%; 
        width: 20%;
        height: auto;
        border: 2px solid #fff;
        -webkit-transition: -webkit-transform .15s ease;
        -moz-transition: -moz-transform .15s ease;
        -o-transition: -o-transform .15s ease;
        -ms-transition: -ms-transform .15s ease;
        transition: transform .15s ease;
        position: center;
        margin-right:1%;
      }

      .card .card-body .gallery a:hover img 
      {
        -webkit-transform: scale(1.05);
        -moz-transform: scale(1.05);
        -o-transform: scale(1.05);
        -ms-transform: scale(1.05);
        transform: scale(1.05);
        z-index: 5;
      }
      .clear 
      {
        clear: both;
        float: none;
        width: 100%;
      }
</style>
</head>
<body>

<?php 
if($_SESSION['designation'] == 'IT' || $_SESSION['designation'] == 'RA' || $_SESSION['designation'] == 'RF')
{
?>

  <!-- ======= Header ======= -->
  <header id="header" class="header fixed-top d-flex align-items-center">

    <div class="d-flex align-items-center justify-content-between">
      <a href="dashboard.php" class="logo d-flex align-items-center">
        <img src="assets/img/rbtcheader.png" alt="" width="100%">
        <!-- <span class="d-none d-lg-block"> RHEMA </span> -->
      </a>
      <i class="bi bi-list toggle-sidebar-btn"></i>
    </div><!-- End Logo -->

    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">

        <?php
        $userid = $_SESSION['userID'];
        $username ="SELECT userID,CONCAT(Firstname,' ',MI,' ',Lastname) AS fullname FROM `tbl_login` WHERE userID ='$userid'";

        $query_run = mysqli_query($conn,$username) or die (mysqli_error($conn));  
    ?>

    <?php
    if($query_run)
        {
          foreach($query_run as $row)
      {
          ?>

        <li class="nav-item dropdown pe-3">

          <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
           <img src="assets/img/noprofile.png" alt="Profile" class="rounded-circle">
            <span class="d-none d-md-block dropdown-toggle ps-2"> <?=$row['fullname'] ?>  </span>
          </a><!-- End Profile Iamge Icon -->

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
            <li class="dropdown-header">
              <h6> <?=$row['fullname'] ?> </h6>
              <span> <?=$row['userID'] ?>  </span>
            </li>
            <li>


              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="profile.php">
                <i class="bi bi-person"></i>
                <span>My Profile</span>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="#" data-toggle="modal" data-target="#logoutModal">
                <i class="bi bi-box-arrow-right"></i>
                <span>Sign Out</span>
              </a>
            </li>

          </ul><!-- End Profile Dropdown Items -->
        </li><!-- End Profile Nav -->
      <?php } } ?>
      </ul>
    </nav><!-- End Icons Navigation -->
  </header><!-- End Header -->

  <div class="modal" id="logoutModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">
          Log out
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="signout.php" method="POST">
        <div class="modal-body">
          <input type="hidden" name="update_userid_logout" id="update_userid_logout" class="form-control" value="<?php echo $_SESSION['userID']; ?>">   
          
          <div class="form-group">
            <input type="hidden" name="temp_reqid_logout" id="temp_reqid_logout" class="form-control">
          </div>
          
          <p> Are you sure you want to logout?</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">NO</button>
          <button type="submit" name="logoutdata" class="btn btn-primary">YES</button>
        </div>
      </form>
    </div>
  </div>
</div>

  <!-- ======= Sidebar ======= -->
  <aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

      <li class="nav-item">
        <a class="nav-link " href="dashboard.php">
          <i class="bi bi-grid"></i>
          <span>Dashboard</span>
        </a>
      </li>

     <!--  <li class="nav-item">
        <a class="nav-link collapsed" href="grades.php">
          <i class="bx bxs-receipt"></i>
          <span> Grades </span>
        </a>
      </li> -->
     <!--   <?php 
      if($_SESSION['designation'] == 'IT' || $_SESSION['designation'] == 'RA' || $_SESSION['designation'] == 'RS' )
      {
      ?>
       <li class="nav-item">
        <a class="nav-link collapsed" href="Requests.php">
          <i class="bi bi-inbox-fill"></i>
          <span> Requests  </span>
        </a>
      </li> 
       <?php } ?> -->
      <!-- End Requests Page Nav --> 

      <li class="nav-item">
        <a class="nav-link " data-bs-target="#grades-nav" data-bs-toggle="collapse" href="#">
          <i class="bx bxs-receipt"></i><span> Grades</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="grades-nav" class="nav-content collapse show" data-bs-parent="#sidebar-nav">
          <li>
            <a href="grades.php" class="active">
              <i class="bi bi-circle"></i><span> Add Scores</span>
            </a>
          </li>
          <li>
            <a href="finalgrade.php">
              <i class="bi bi-circle"></i><span> Final Grades</span>
            </a>
          </li>
        </ul>
      </li><!-- End Icons Nav -->
   

     

    <li class="nav-heading"> Categories </li>

     <li class="nav-item">
        <a class="nav-link collapsed" href="profile.php">
          <i class="bi bi-person"></i>
          <span> Profile </span>
        </a>
      </li><!-- End Profile Page Nav -->

      <?php 
      if($_SESSION['designation'] == 'IT' || $_SESSION['designation'] == 'RA' )
      {
      ?>
       
      <li class="nav-item">
        <a class="nav-link collapsed" href="registration.php">
          <i class="bi bi-plus-circle-fill"></i>
          <span> Student Registration </span>
        </a>
      </li><!-- End Profile Page Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" href="adminlist.php">
          <i class="bi bi-person-add"></i>
          <span> Admin</span>
        </a>
      </li><!-- End Contact Page Nav -->
  <?php } ?>

      <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="modal" data-target="#logoutModal">
          <i class="bi bi-box-arrow-in-right"></i>
          <span> Sign out</span>
        </a>
      </li><!-- End Login Page Nav -->
    </ul>

  </aside><!-- End Sidebar-->

  <?php } ?>

 
<?php 
if($_SESSION['designation'] == 'RS')
{
?>

  <!-- ======= Header ======= -->
  <header id="header" class="header fixed-top d-flex align-items-center">

    <div class="d-flex align-items-center justify-content-between">
      <a href="dashboard.php" class="logo d-flex align-items-center">
        <img src="assets/img/rbtcheader.png" alt="" width="100%">
        <!-- <span class="d-none d-lg-block"> RHEMA </span> -->
      </a>
      <i class="bi bi-list toggle-sidebar-btn"></i>
    </div><!-- End Logo -->

    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">

        <?php
        $userid = $_SESSION['userID'];
        $username ="SELECT l.userID,CONCAT(l.Firstname,' ',l.MI,' ',l.Lastname) AS fullname,username,sh.student_status,sh.remarks FROM `tbl_login` l
          inner join tbl_studenthistory sh on l.userID=sh.sID
           WHERE userID ='$userid'
           group BY sh.sID;";

        $query_run = mysqli_query($conn,$username) or die (mysqli_error($conn));  
    ?>

    <?php
    if($query_run)
        {
          foreach($query_run as $row)
      {
          ?>

        <li class="nav-item dropdown pe-3">

          <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
           <img src="assets/img/noprofile.png" alt="Profile" class="rounded-circle">
            <span class="d-none d-md-block dropdown-toggle ps-2"> <?=$row['fullname'] ?>  </span>
          </a><!-- End Profile Iamge Icon -->

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
            <li class="dropdown-header">
              <h6> <?=$row['fullname'] ?> </h6>
              <span> <?=$row['username'] ?>  </span>
            </li>
            <li>


              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="profile.php">
                <i class="bi bi-person"></i>
                <span>My Profile</span>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="#" data-toggle="modal" data-target="#logoutModal">
                <i class="bi bi-box-arrow-right"></i>
                <span>Sign Out</span>
              </a>
            </li>

          </ul><!-- End Profile Dropdown Items -->
        </li><!-- End Profile Nav -->
      <?php } } ?>
      </ul>
    </nav><!-- End Icons Navigation -->
  </header><!-- End Header -->

  <div class="modal" id="logoutModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">
          Log out
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="signout.php" method="POST">
        <div class="modal-body">
          <input type="hidden" name="update_userid_logout" id="update_userid_logout" class="form-control" value="<?php echo $_SESSION['userID']; ?>">   
          
          <div class="form-group">
            <input type="hidden" name="temp_reqid_logout" id="temp_reqid_logout" class="form-control">
          </div>
          
          <p> Are you sure you want to logout?</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">NO</button>
          <button type="submit" name="logoutdata" class="btn btn-primary">YES</button>
        </div>
      </form>
    </div>
  </div>
</div>
  <!-- ======= Sidebar ======= -->
  <aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

      <li class="nav-item">
        <a class="nav-link " href="dashboard.php">
          <i class="bi bi-grid"></i>
          <span>Dashboard</span>
        </a>
      </li><!-- End Dashboard Nav -->

     <!--  <li class="nav-item">
        <a class="nav-link collapsed" href="Requests.php">
          <i class="bi bi-inbox-fill"></i>
          <span> Requests  </span>
        </a>
      </li> --><!-- End Requests Page Nav -->

     <!--  <li class="nav-item">
        <a class="nav-link collapsed" href="grades.php">
          <i class="bx bxs-receipt"></i>
          <span> My Grades </span>
        </a>
      </li> -->

  <?php

  $sd=$_SESSION['userID'];
                  
  // $studgrades ="SELECT l.userID,CONCAT(l.Firstname,' ',l.MI,' ',l.Lastname) AS fullname,username,sh.status,sh.remarks FROM `tbl_login` l
  //         inner join tbl_studenthistory sh on l.userID=sh.sID
  //          WHERE l.userID ='$sd'
  //          group BY sh.sID;";

          $studgrades =   "SELECT 
                          sh.*, 
                          l.userID, 
                          CONCAT(l.Firstname, ' ', l.MI, ' ', l.Lastname) AS fullname, 
                          l.username
                      FROM 
                          tbl_studenthistory sh
                      INNER JOIN 
                          tbl_login l ON sh.sID = l.userID
                      WHERE 
                          sh.sID = '$sd'
                          AND sh.createdDate = (
                              SELECT 
                                  MAX(sub_sh.createdDate)
                              FROM 
                                  tbl_studenthistory sub_sh
                              WHERE 
                                  sub_sh.sID = sh.sID
                          )
                      ORDER BY 
                          sh.createdDate DESC
                      LIMIT 1;
                      ";

           $query_sdgrades = mysqli_query($conn,$studgrades) or 
                 die (mysqli_error($conn));
                 while($rowstud=$query_sdgrades->fetch_assoc())
                {
                  ?>

<?php if($rowstud['remarks'] == 'Enrolled') { ?>
      <li class="nav-item">
        <a class="nav-link " data-bs-target="#studentgrade-nav" data-bs-toggle="collapse" href="#">
          <i class="bx bxs-receipt"></i><span> Grades</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="studentgrade-nav" class="nav-content collapse show" data-bs-parent="#sidebar-nav">
          <li>
            <a href="grades.php">
              <i class="bi bi-circle"></i><span> Scores</span>
            </a>
          </li>
          <li>
            <a href="finalgrade.php">
              <i class="bi bi-circle"></i><span>Final Grade</span>
            </a>
          </li>
        </ul>
      </li><!-- End Icons Nav -->
    <?php }}?>

    <li class="nav-heading"> Categories </li>

  
     <li class="nav-item">
        <a class="nav-link collapsed" href="profile.php">
          <i class="bi bi-person"></i>
          <span> Profile </span>
        </a>
      </li>
      <!-- End Profile Page Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="modal" data-target="#logoutModal">
          <i class="bi bi-box-arrow-in-right"></i>
          <span> Sign out</span>
        </a>
      </li><!-- End Login Page Nav -->
    </ul>

  </aside><!-- End Sidebar-->
<?php } ?>