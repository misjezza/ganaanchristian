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


<main id="main" class="main">

    <div class="pagetitle">
      <h1> Requests </h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
          <li class="breadcrumb-item active"> Requests </li>
        </ol>
      </nav>
    </div><!-- End Page Title -->
    <div class="card">
            <div class="card-body">
              <h5 class="card-title"> Submit Request</h5>

              <!-- Floating Labels Form -->
              <form class="row g-3" method="POST" action="addrequest.php">
                <div class="col-md-6">
                  <div class="form-floating mb-3">
                    <select class="form-select" id="floatingRequests" name="requesttitle" aria-label="Requests" required>
                      <option selected> </option>
                      <option value="Certificate of ordination"> 
                        Certificate of ordination 
                      </option>
                      <option value="Letter of Appointment"> Letter of Appointment </option>
                      <option value="Endorsement Letter"> Endorsement Letter </option>
                      <option value="Membership Certificate"> Membership Certificate </option>
                      
                    </select>
                    <label for="floatingRequests">Requests</label>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-floating">
                    <input type="hidden" class="form-control" id="floatingName" name="adminno" value="<?=$_SESSION['userID']?>" readonly> 
                    <?php
                    $sql="SELECT (CASE WHEN MAX(requestno) is null THEN '100001' 
                      ELSE MAX(`requestno`) + 00001 END )as rn FROM `tbl_requests`";

                    $query_run = mysqli_query($conn,$sql) or die (mysqli_error($conn));
                    ?>
                    <?php
                  if($query_run)
                  {
                    foreach($query_run as $rn)
                    {
                      $request_no = ($rn['rn']);

                      echo ' <input type="hidden" class="form-control" id="floatingName" name="requestno" value="'.$request_no.'" readonly> ';
                    }
                    ?>
                   
                  </div>
                    <?php
                }
                
                 ?>
                  <div class="form-floating">
                    <input type="text" class="form-control" id="floatingReason" name="reason" placeholder="Reason" required>
                    <label for="floatingReason"> Reason for Request</label>
                  </div>
                </div>
                <div class="text-center">
                  <button type="submit" name="requesting" class="btn btn-primary">Submit</button>
                  <button type="reset" class="btn btn-secondary">Reset</button>
                </div>
              </form><!-- End floating Labels Form -->

            </div>
          </div>

          <div class="card">
            <div class="card-body">
              <h5 class="card-title"> My Requests</h5>
              <p>  <code> </code> </p>

              <!-- Table with stripped rows -->
            <div class="table-responsive"> 
              <table class="display" id="myRequests" style="width:100%!important;">
                <thead>
                  <tr>
                    <th scope="col">#</th>
                    <th scope="col"> Date </th>
                    <th scope="col"> Request No </th>
                    <th scope="col"> Request Title </th>
                    <th scope="col"> Reasons </th>
                    <th scope="col"> Status</th>
                    <th scope="col"> </th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $user =$_SESSION['userID'];
                    $requesting ="SELECT * FROM `tbl_requests` where adminno='$user'";
                    $query_run = mysqli_query($conn,$requesting) or 
                      die (mysqli_error($conn));
                    while($row=$query_run->fetch_assoc())
                    {
                  ?>
                  <tr>
                    <td><?= $row['id'];?></td>
                    <td><?= $row['createdDate'];?></td>
                    <td><?= $row['requestno'];?></td>
                    <td><?= $row['requesttitle'];?></td>
                    <td><?= $row['reasons'];?></td>
                    <td><?= $row['status'];?></td>
                    <td> 
                     <form action="viewfile.php" method="POST">
                        <input type="hidden" name="requestno" value="<?php echo $row['requestno'];?>" class="form-control">
                        <button type="submit" name="viewfile" class="btn btn-primary"><i class="bi bi-eye-fill"></i> 
                        </button>
                      </form>
                    </td>
                  </tr>
                  <?php
                }     
                ?>
                </tbody>
              </table>
            </div>
              <!-- End Table with stripped rows -->

            </div>
          </div>

          <div class="card">
            <div class="card-body">
              <h5 class="card-title"> Pending Requests</h5>
              <p>  <code> </code> </p>
              <div class="table-responsive"> 
              <!-- Table with stripped rows -->
              <table class="table table" id="PendingRequest" style="width:100%!important;">
                <thead>
                  <tr>
                    <th scope="col">#</th>
                    <th scope="col"> Date </th>
                    <th scope="col"> RN </th>
                    <th scope="col"> Requester </th>
                    <th scope="col"> Title </th>
                    <th scope="col"> Reason </th>
                    <th scope="col"> Status</th>
                    <th scope="col"> </th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $user =$_SESSION['userID'];
                    $pendingrequest ="SELECT rq.*,rq.*,concat(u.firstname,' ',u.mInitial,'. ', u.lastname,' ', u.suffix) as requester,
                    (CASE 
                      WHEN rq.statustag ='0' and rq.status = 'Submitted' THEN 'Pending' END)as statuspending
                    FROM `tbl_requests` rq
                    INNER JOIN users u ON rq.adminno=u.adminno
                    where rq.statustag='0' and rq.adminno='$user'";
                    $query_run1 = mysqli_query($conn,$pendingrequest) or 
                      die (mysqli_error($conn));
                    while($row1=$query_run1->fetch_assoc())
                    {
                  ?>
                  <tr>
                    <th scope="row"><?= $row1['id'];?></th>
                    <td><?= $row1['createdDate'];?></td>
                    <td><?= $row1['requestno'];?></td>
                    <td><?= utf8_encode($row1['requester']);?></td>
                    <td><?= $row1['requesttitle'];?></td>
                    <td><?= $row1['reasons'];?></td>
                    <td><?= $row1['statuspending'];?></td>
                    <td> 
                      <button type="button" id="uploadfilebtn" class="btn btn-primary uploadfilebtn" data-bs-toggle="modal" data-bs-target="#uploadfile"> <i class="bi bi-eye-fill"></i></button>
                    </td>
                  </tr>
                 <?php
                }     
                ?>
                </tbody>
              </table>
              <!-- End Table with stripped rows -->
            </div>
            </div>
          </div>

<div class="modal fade" id="uploadfile" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title"> Files </h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                   <form method='POST' action='uploadfilerequest.php' enctype='multipart/form-data'>
                      <div class="modal-body">
                         <input type="hidden" class="form-control" value="<?=$_SESSION['userID']?>" name="adminno">
                         <input type="hidden" class="form-control" id="reasons" name="rhreasons">
                         <input type="hidden" class="form-control" id="requestno" name="rhrequestno">
                       <input type="file" name="file[]" id="file" multiple required>

                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="Submit" name="fileupload" class="btn btn-primary">Upload</button>
                      </div>
                    </form>
                  </div>
                </div>
              </div><!-- End Vertically centered Modal-->

              <?php 
            if($_SESSION['designation'] == 'IT' || $_SESSION['designation'] == 'Admin')
            {
            ?>
          <div class="card">
            <div class="card-body">
              <h5 class="card-title"> History</h5>
              <p>  <code> </code> </p>

              <!-- Table with stripped rows -->
            <div class="table-responsive"> 
              <table class="display" id="AllRequests" style="width:100%!important;">
                <thead>
                  <tr>
                    <th scope="col">#</th>
                    <th scope="col"> Date </th>
                    <th scope="col"> RN </th>
                    <th scope="col"> Requester </th>
                    <th scope="col"> Title </th>
                    <th scope="col"> Reason </th>
                    <th scope="col"> Status</th>
                    <th scope="col"> </th>
                  </tr>
                </thead>
                <tbody>
                  <?php

                   $user =$_SESSION['userID'];
                    $allrequest ="SELECT rh.*,rh.status as historystatus,rq.*,concat(u.firstname,' ',u.mInitial,'. ', u.lastname,' ', u.suffix) as requester FROM `tbl_requesthistory` rh
                    INNER JOIN tbl_requests rq ON rh.requestno=rq.requestno
                    INNER JOIN users u ON rh.adminno=u.adminno
                    INNER join (SELECT MAX(createdDate) as cDate,requestno FROM `tbl_requesthistory`  WHERE status IS NOT NULL GROUP by requestno) tple
                      on rh.requestno = tple.requestno and rh.createdDate = tple.cDate
                    where rh.status!='Pending'";
                    $query_run1 = mysqli_query($conn,$allrequest) or 
                      die (mysqli_error($conn));
                    while($row2=$query_run1->fetch_assoc())
                    {
                  ?>
                  <tr>
                    <th scope="row"><?= $row2['id'];?></th>
                    <td><?= $row2['createdDate'];?></td>
                    <td><?= $row2['requestno'];?></td>
                    <td><?= utf8_encode($row2['requester']);?></td>
                    <td><?= $row2['requesttitle'];?></td>
                    <td><?= $row2['reasons'];?></td>
                    <td><?= $row2['historystatus'];?></td>
                    <td> 
                      <form action="viewfile.php" method="POST">
                        <input type="hidden" name="requestno" value="<?php echo $row2['requestno'];?>" class="form-control">
                        <button type="submit" name="viewfile" class="btn btn-primary"><i class="bi bi-eye-fill"></i> 
                        </button>
                      </form>
                    </td>
                  </tr>
                 <?php
                }     
                ?>
                </tbody>
              </table>
            </div>
              <!-- End Table with stripped rows -->

            </div>
          </div>
          <?php
        }
          ?>
  </main><!-- End #main -->

<?php include 'template/footer.php' ?>
