<?php
// We need to use sessions, so you should always start sessions using the below code.
session_start();
// If the user is not logged in redirect to the login page...
if (!isset($_SESSION['loggedin'])) {
header('Location: index.html');
exit;
}
include 'conn.php';
include 'template/header.php';
?>

<?php if ($_SESSION['designation'] == 'RA' || $_SESSION['designation'] == 'IT' || $_SESSION['designation'] == 'RF')
{
  ?>
<main id="main" class="main">

    <div class="pagetitle">
      <h1>Profile</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
          <li class="breadcrumb-item active">Profile</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->


<?php

$userID =$_SESSION['userID'];

        $sql = "SELECT ins.*,lg.*,CONCAT(lg.Firstname,' ',lg.MI,'.',' ',lg.Lastname) as name FROM `tbl_login` lg
        INNER JOIN tbl_instructors ins on lg.userID = ins.instructorID
        WHERE lg.userID='$userID'";

        $query_run = mysqli_query($conn,$sql) or die (mysqli_error($conn));  
      ?>

    <?php
    if($query_run)
        {
          foreach($query_run as $row)
      {
          ?>
    <section class="section profile">
      <div class="row">
        <div class="col-xl-4">

          <div class="card">
            <div class="card-body profile-card pt-4 d-flex flex-column align-items-center">
              <img src="assets/img/noprofile.png" alt="Profile" class="rounded-circle">
              <h2> <?=utf8_encode($row['name']);?>   </h2>
              <h3><?=$row['userID']?></h3>
             <!--  <div class="social-links mt-2">
                <a href="#" class="twitter"><i class="bi bi-twitter"></i></a>
                <a href="#" class="facebook"><i class="bi bi-facebook"></i></a>
                <a href="#" class="instagram"><i class="bi bi-instagram"></i></a>
                <a href="#" class="linkedin"><i class="bi bi-linkedin"></i></a>
              </div> -->
            </div>
          </div>
          <div class="alert border-dark alert-dismissible fade show" role="alert">
            <code><i class="bi bi-exclamation-octagon me-1"></i></code>
                <span style="font-size: 12px;">If you wish to update anything in your profile, please submit a <a href="Requests.php" target="_blank"> request </a>. Thank you! </span>
              </div>

        </div>

        <div class="col-xl-8">

          <div class="card">
            <div class="card-body pt-3">
              <!-- Bordered Tabs -->
              <ul class="nav nav-tabs nav-tabs-bordered">

                <li class="nav-item">
                  <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#profile-overview">Overview</button>
                </li>
                <?php if ($_SESSION['designation'] == 'RA' || $_SESSION['designation'] == 'IT')
                {
                  ?>

                <li class="nav-item">
                  <button class="nav-link" data-bs-toggle="tab" data-bs-target="#profile-edit">Edit Profile</button>
                </li>
                
                <!-- <li class="nav-item">
                  <button class="nav-link" data-bs-toggle="tab" data-bs-target="#profile-settings">Settings</button>
                </li> -->

                <li class="nav-item">
                  <button class="nav-link" data-bs-toggle="tab" data-bs-target="#profile-change-password">Change Password</button>
                </li>
              <?php }?>
              </ul>
              <div class="tab-content pt-2">

                <div class="tab-pane fade show active profile-overview" id="profile-overview">
                  <!-- <h5 class="card-title">About</h5>
                  <p class="small fst-italic">Sunt est soluta temporibus accusantium neque nam maiores cumque temporibus. Tempora libero non est unde veniam est qui dolor. Ut sunt iure rerum quae quisquam autem eveniet perspiciatis odit. Fuga sequi sed ea saepe at unde.</p> -->

                  <h5 class="card-title">Profile Details</h5>

                  <div class="row">
                    <div class="col-lg-3 col-md-4 label ">Instructors ID</div>
                    <div class="col-lg-9 col-md-8"> <?= utf8_encode($row['instructorID']); ?> </div>
                  </div>

                  <div class="row">
                    <div class="col-lg-3 col-md-4 label">Firstname</div>
                    <div class="col-lg-9 col-md-8"> <?= $row['Firstname']; ?> </div>
                  </div>

                  <div class="row">
                    <div class="col-lg-3 col-md-4 label">Lastname</div>
                    <div class="col-lg-9 col-md-8"><?= $row['Lastname']; ?> </div>
                  </div>

               <!--    <div class="row">
                    <div class="col-lg-3 col-md-4 label"> Birthdate </div>
                    <div class="col-lg-9 col-md-8"><?= $row['birthdate']; ?> </div>
                  </div>

                  <div class="row">
                    <div class="col-lg-3 col-md-4 label"> Church Name </div>
                    <div class="col-lg-9 col-md-8"> <?= $row['churchname']; ?> </div>
                  </div>

                  <div class="row">
                    <div class="col-lg-3 col-md-4 label"> Senior Pastor</div>
                    <div class="col-lg-9 col-md-8"><?= $row['seniorpastor']; ?></div>
                  </div>
                   <div class="row">
                    <div class="col-lg-3 col-md-4 label"> Regional Director</div>
                    <div class="col-lg-9 col-md-8"><?= $row['regiondirectors']; ?></div>
                  </div> -->
                </div>

                <div class="tab-pane fade profile-edit pt-3" id="profile-edit">

                  <!-- Profile Edit Form -->
                  <form action="updateprofile.php" method="POST">
                    <!-- <div class="row mb-3">
                      <label for="profileImage" class="col-md-4 col-lg-3 col-form-label">Profile Image</label>
                      <div class="col-md-8 col-lg-9">
                        <img src="assets/img/profile/profile-img.jpg" alt="Profile">
                        <div class="pt-2">
                          <a href="#" class="btn btn-primary btn-sm" title="Upload new profile image"><i class="bi bi-upload"></i></a>
                          <a href="#" class="btn btn-danger btn-sm" title="Remove my profile image"><i class="bi bi-trash"></i></a>
                        </div>
                      </div>
                    </div> -->

                     <h5 class="card-title">Profile Details</h5>

                      <div class="tab-pane fade show active profile-overview" id="profile-overview">
                  <!-- <h5 class="card-title">About</h5>
                  <p class="small fst-italic">Sunt est soluta temporibus accusantium neque nam maiores cumque temporibus. Tempora libero non est unde veniam est qui dolor. Ut sunt iure rerum quae quisquam autem eveniet perspiciatis odit. Fuga sequi sed ea saepe at unde.</p> -->


                  <div class="row">
                    <div class="col-lg-3 col-md-4 label ">Instructors ID</div>
                    <div class="col-lg-9 col-md-8">
                      <input class="form-control" name="instID" value=" <?= utf8_encode($row['instructorID']); ?>" readonly >
                    </div>
                  </div>

                   <div class="row">
                    <div class="col-lg-3 col-md-4 label">Firstname</div>
                    <div class="col-lg-9 col-md-8">
                     <input name="Firstname" class="form-control" value="<?= $row['Firstname']; ?>" > 
                   </div>
                  </div>

                  <div class="row">
                    <div class="col-lg-3 col-md-4 label">Lastname</div>
                    <div class="col-lg-9 col-md-8">
                       <input name="Lastname" class="form-control" value="<?= $row['Lastname']; ?>" > </div>
                  </div>
                </div>

                    <div class="text-center">
                      <button type="submit" name="updateprof" class="btn btn-primary">Save Changes</button>
                    </div>
                  </form><!-- End Profile Edit Form -->

                </div>

                </div>

                <div class="tab-pane fade pt-3" id="profile-change-password">
                  <!-- Change Password Form -->
                  <form action="changepass.php" method="POST">

                    <div class="row mb-3">
                      <label for="currentPassword" class="col-md-4 col-lg-3 col-form-label">Current Password</label>
                      <div class="col-md-8 col-lg-9">
                        <input name="adminno" type="hidden" value="<?php echo $_SESSION['userID'];?>" class="form-control" id="admino">
                        <input name="password" type="password" class="form-control" id="currentPassword" required>
                      </div>
                    </div>

                    <div class="row mb-3">
                      <label for="newPassword" class="col-md-4 col-lg-3 col-form-label">New Password</label>
                      <div class="col-md-8 col-lg-9">
                        <input name="newpassword" type="password" class="form-control" id="newPassword" required>
                      </div>
                    </div>

                    <div class="row mb-3">
                      <label for="renewPassword" class="col-md-4 col-lg-3 col-form-label">Re-enter New Password</label>
                      <div class="col-md-8 col-lg-9">
                        <input name="renewpassword" type="password" class="form-control" id="renewPassword" required>
                      </div>
                    </div>

                    <div class="text-center">
                      <button type="submit" name="changepass" class="btn btn-primary">Change Password</button>
                    </div>
                  </form><!-- End Change Password Form -->

                </div>

              </div><!-- End Bordered Tabs -->

            </div>
          </div>

        </div>
      </div>
    </section>
    <?php 
  } 
} 
?>
  </main><!-- End #main -->
<?php } ?>



<?php if ($_SESSION['designation'] == 'RS')
{
  ?>
<main id="main" class="main">

    <div class="pagetitle">
      <h1>Profile</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
          <li class="breadcrumb-item active">Profile</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

<?php
    $sql = "SELECT s.sID,concat(s.Firstname,' ',s.MI,' ',s.lastname) as name,birthdate, sd.*,r.regiondirectors
        FROM `tbl_student` s 
        inner join tbl_login lg on s.sID = lg.userID
        inner join tbl_studentdetails sd on s.sID = sd.sID
        INNER JOIN tbl_region r on sd.RDirector = r.rd_id
        where lg.userID= '$userID'";

        $query_run = mysqli_query($conn,$sql) or die (mysqli_error($conn)); 

      ?>

    <?php
    if($query_run)
        {
          foreach($query_run as $row)
      {
          ?>
    <section class="section profile">
      <div class="row">
        <div class="col-xl-4">

          <div class="card">
            <div class="card-body profile-card pt-4 d-flex flex-column align-items-center">
              <img src="assets/img/noprofile.png" alt="Profile" class="rounded-circle">
              <h2> <?=utf8_encode($row['name']);?>   </h2>
              <h3><?=$row['sID']?></h3>
             <!--  <div class="social-links mt-2">
                <a href="#" class="twitter"><i class="bi bi-twitter"></i></a>
                <a href="#" class="facebook"><i class="bi bi-facebook"></i></a>
                <a href="#" class="instagram"><i class="bi bi-instagram"></i></a>
                <a href="#" class="linkedin"><i class="bi bi-linkedin"></i></a>
              </div> -->
            </div>
          </div>
          <div class="alert border-dark alert-dismissible fade show" role="alert">
            <code><i class="bi bi-exclamation-octagon me-1"></i></code>
                <span style="font-size: 12px;">If you wish to update anything in your profile, please submit a <a href="Requests.php" target="_blank"> request </a>. Thank you! </span>
              </div>

        </div>

        <div class="col-xl-8">

          <div class="card">
            <div class="card-body pt-3">
              <!-- Bordered Tabs -->
              <ul class="nav nav-tabs nav-tabs-bordered">

                <li class="nav-item">
                  <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#profile-overview">Overview</button>
                </li>

                <?php 
                if($_SESSION['designation'] == 'IT' || $_SESSION['designation'] == 'RA')
                {
                ?>
                <li class="nav-item">
                  <button class="nav-link" data-bs-toggle="tab" data-bs-target="#profile-edit">Edit Profile</button>
                </li>
                
                <!-- <li class="nav-item">
                  <button class="nav-link" data-bs-toggle="tab" data-bs-target="#profile-settings">Settings</button>
                </li> -->

                <li class="nav-item">
                  <button class="nav-link" data-bs-toggle="tab" data-bs-target="#profile-change-password">Change Password</button>
                </li>
                <?php
              }
              ?>
              </ul>
              <div class="tab-content pt-2">

                <div class="tab-pane fade show active profile-overview" id="profile-overview">
                  <!-- <h5 class="card-title">About</h5>
                  <p class="small fst-italic">Sunt est soluta temporibus accusantium neque nam maiores cumque temporibus. Tempora libero non est unde veniam est qui dolor. Ut sunt iure rerum quae quisquam autem eveniet perspiciatis odit. Fuga sequi sed ea saepe at unde.</p> -->

                  <h5 class="card-title">Profile Details</h5>

                  <div class="row">
                    <div class="col-lg-3 col-md-4 label ">Full Name</div>
                    <div class="col-lg-9 col-md-8"> <?= utf8_encode($row['name']); ?> </div>
                  </div>

                  <div class="row">
                    <div class="col-lg-3 col-md-4 label">Address</div>
                    <div class="col-lg-9 col-md-8"> <?= $row['address']; ?> </div>
                  </div>

                  <div class="row">
                    <div class="col-lg-3 col-md-4 label">Year Enrolled</div>
                    <div class="col-lg-9 col-md-8"><?= $row['yearenrolled']; ?> </div>
                  </div>

                  <div class="row">
                    <div class="col-lg-3 col-md-4 label"> Birthdate </div>
                    <div class="col-lg-9 col-md-8"><?= $row['birthdate']; ?> </div>
                  </div>

                  <div class="row">
                    <div class="col-lg-3 col-md-4 label"> Church Name </div>
                    <div class="col-lg-9 col-md-8"> <?= $row['churchname']; ?> </div>
                  </div>

                  <div class="row">
                    <div class="col-lg-3 col-md-4 label"> Senior Pastor</div>
                    <div class="col-lg-9 col-md-8"><?= $row['seniorpastor']; ?></div>
                  </div>
                   <div class="row">
                    <div class="col-lg-3 col-md-4 label"> Regional Director</div>
                    <div class="col-lg-9 col-md-8"><?= $row['regiondirectors']; ?></div>
                  </div>
                </div>

                <div class="tab-pane fade profile-edit pt-3" id="profile-edit">

                  <!-- Profile Edit Form -->
                  <form action="updateprofile.php" method="POST">
                    <!-- <div class="row mb-3">
                      <label for="profileImage" class="col-md-4 col-lg-3 col-form-label">Profile Image</label>
                      <div class="col-md-8 col-lg-9">
                        <img src="assets/img/profile/profile-img.jpg" alt="Profile">
                        <div class="pt-2">
                          <a href="#" class="btn btn-primary btn-sm" title="Upload new profile image"><i class="bi bi-upload"></i></a>
                          <a href="#" class="btn btn-danger btn-sm" title="Remove my profile image"><i class="bi bi-trash"></i></a>
                        </div>
                      </div>
                    </div> -->

                     <h5 class="card-title">Profile Details</h5>

                      <div class="tab-pane fade show active profile-overview" id="profile-overview">
                  <!-- <h5 class="card-title">About</h5>
                  <p class="small fst-italic">Sunt est soluta temporibus accusantium neque nam maiores cumque temporibus. Tempora libero non est unde veniam est qui dolor. Ut sunt iure rerum quae quisquam autem eveniet perspiciatis odit. Fuga sequi sed ea saepe at unde.</p> -->

                  <h5 class="card-title">Profile Details</h5>

                  <div class="row">
                    <div class="col-lg-3 col-md-4 label ">Full Name</div>
                    <div class="col-lg-9 col-md-8"> <?= utf8_encode($row['name']); ?> </div>
                  </div>

                  <div class="row">
                    <div class="col-lg-3 col-md-4 label">Address</div>
                    <div class="col-lg-9 col-md-8"> <?= $row['address']; ?> </div>
                  </div>

                  <div class="row">
                    <div class="col-lg-3 col-md-4 label">Year Enrolled</div>
                    <div class="col-lg-9 col-md-8"><?= $row['yearenrolled']; ?> </div>
                  </div>

                  <div class="row">
                    <div class="col-lg-3 col-md-4 label"> Birthdate </div>
                    <div class="col-lg-9 col-md-8"><?= $row['birthdate']; ?> </div>
                  </div>

                  <div class="row">
                    <div class="col-lg-3 col-md-4 label"> Church Name </div>
                    <div class="col-lg-9 col-md-8"> <?= $row['churchname']; ?> </div>
                  </div>

                  <div class="row">
                    <div class="col-lg-3 col-md-4 label"> Senior Pastor</div>
                    <div class="col-lg-9 col-md-8"><?= $row['seniorpastor']; ?></div>
                  </div>
                   <div class="row">
                    <div class="col-lg-3 col-md-4 label"> Regional Director</div>
                    <div class="col-lg-9 col-md-8"><?= $row['regiondirectors']; ?></div>
                  </div>
                </div>

                    <div class="text-center">
                      <button type="submit" name="updateprof" class="btn btn-primary">Save Changes</button>
                    </div>
                  </form><!-- End Profile Edit Form -->

                </div>

                </div>

                <div class="tab-pane fade pt-3" id="profile-change-password">
                  <!-- Change Password Form -->
                  <form action="changepass.php" method="POST">

                    <div class="row mb-3">
                      <label for="currentPassword" class="col-md-4 col-lg-3 col-form-label">Current Password</label>
                      <div class="col-md-8 col-lg-9">
                        <input name="adminno" type="hidden" value="<?php echo $_SESSION['userID'];?>" class="form-control" id="admino">
                        <input name="password" type="password" class="form-control" id="currentPassword" required>
                      </div>
                    </div>

                    <div class="row mb-3">
                      <label for="newPassword" class="col-md-4 col-lg-3 col-form-label">New Password</label>
                      <div class="col-md-8 col-lg-9">
                        <input name="newpassword" type="password" class="form-control" id="newPassword" required>
                      </div>
                    </div>

                    <div class="row mb-3">
                      <label for="renewPassword" class="col-md-4 col-lg-3 col-form-label">Re-enter New Password</label>
                      <div class="col-md-8 col-lg-9">
                        <input name="renewpassword" type="password" class="form-control" id="renewPassword" required>
                      </div>
                    </div>

                    <div class="text-center">
                      <button type="submit" name="changepass" class="btn btn-primary">Change Password</button>
                    </div>
                  </form><!-- End Change Password Form -->

                </div>

              </div><!-- End Bordered Tabs -->

            </div>
          </div>

        </div>
      </div>
    </section>
    <?php 
  } 
} 
?>
  </main><!-- End #main -->
<?php } ?>

<?php include 'template/footer.php' ?>