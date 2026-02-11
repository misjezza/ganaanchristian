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
      <h1>Dashboard</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
          <li class="breadcrumb-item active">Dashboard</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

<?php 
if( $_SESSION['designation'] == 'RA' || $_SESSION['designation'] == 'IT' )
{
?>
    <section class="section dashboard">
      <div class="row">
        <!-- Sales Card -->
        <?php
        $totalinstructors ="SELECT COUNT(id) as totalinstructors  FROM `tbl_instructors` WHERE desig ='RF' ";
        $query_run =mysqli_query($conn,$totalinstructors) or die(mysqli_error($conn));
        ?>
        <?php
        if($query_run)
        {
          foreach($query_run as $row)
            {
              ?>
            <div class="col-xxl-4 col-md-6">
              <div class="card info-card sales-card btn-outline-primary">

                <div class="card-body">
                  <h5 class="card-title"> TOTAL INSTRUCTORS</h5>

                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                      <i class="bi bi-clipboard-data"></i>
                    </div>
                    <div class="ps-3">
                      <h6> <?=$row['totalinstructors'];?> </h6>
                    </div>
                  </div>
                </div>
              </div>
            </div><!-- End Sales Card -->
            <?php
          }
        }?>
        <?php
        $totalstudents="SELECT COUNT(sID) as totalpending FROM tbl_student WHERE remarks IN ('Pending', 'FOR CLEARANCE')";
        $query_allstudent=mysqli_query($conn,$totalstudents) or die(mysqli_error($conn));
        ?>
        <?php
        if($query_allstudent)
        {
          foreach($query_allstudent as $rowstudent)
            {
              ?>

            <!-- ORDAINED Card -->
            <div class="col-xxl-4 col-md-6">
              <div class="card info-card revenue-card bg-danger ">

                <div class="card-body">
                  <h2 class="card-title" > PENDING STUDENTS</h2>

                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                      <i class="bi bi-people-fill"></i>
                    </div>
                    <div class="ps-3">
                      <h6> <?=$rowstudent['totalpending']?> </h6>
                    </div>
                  </div>
                </div>
              </div>
            </div><!-- End ORDAINED Card -->
            <?php
          }
        }?>

        <?php 
        if($_SESSION['designation'] == 'RA' || $_SESSION['designation'] == 'IT')
        {
        ?>      

        <?php
        $current="SELECT COUNT(sID) as totalcurrent FROM tbl_student WHERE status in ('New', 'Old')";

        $query_current=mysqli_query($conn,$current) or die(mysqli_error($conn));
        ?>
        <?php
        if($query_current)
        {
          foreach($query_current as $rowcurrent)
            {
              ?>
            <!-- LICENSED Card -->
            <div class="col-xxl-4 col-md-6">
              <div class="card info-card revenue-card bg-warning " >

                <div class="card-body">
                  <h5 class="card-title"> CURRENT STUDENTS </h5>

                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                      <i class="bi bi-person-vcard-fill"></i>
                    </div>
                    <div class="ps-3">
                      <h6> <?=$rowcurrent['totalcurrent']?></h6>
                    </div>
                  </div>
                </div>
              </div>
            </div><!-- End Revenue Card -->
             <?php
          }
        } ?>
        <?php
        $overall="SELECT COUNT(sID) AS overallstudents FROM `tbl_student`;";

        $query_overall =mysqli_query($conn,$overall) or die(mysqli_error($conn));
        ?>
        <?php
        if($query_overall)
        {
          foreach($query_overall as $rowoverall)
            {
              ?>
            <div class="col-xxl-4 col-md-6">
              <div class="card info-card revenue-card bg-info ">

                
                <div class="card-body">
                  <h5 class="card-title"> OVERALL STUDENTS </h5>

                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                      <i class="bi bi-person-vcard"></i>
                    </div>
                    <div class="ps-3">
                      <h6> <?=$rowoverall['overallstudents']?> </h6>
                    </div>
                  </div>
                </div>
              </div>
            </div><!-- End ORDAINED Card -->
            <?php
          }
        }
        ?>

        </div>
    </section>
  <?php } ?>

  
        <section class="section">
          <div class="row">
            <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title"> PENDING STUDENTS </h5>
              <!-- <p> <code>.title</code> </p> -->

              <!-- Table with stripped rows -->
              <div class="table-responsive">
              <table class="table" id="pendingstudents">
                <thead>
                  <tr>
                    <!-- <th scope="col">#</th> -->
                    <th scope="col">sID</th>
                    <th scope="col"> LASTNAME </th>
                    <th scope="col"> FIRSTNAME </th>
                    <th scope="col"> MI </th>
                    <th scope="col"> BIRTHDATE </th>
                    <!-- <th scope="col"> STATUS </th> -->
                    <th scope="col"> REMARKS </th>
                    <th scope="col">  </th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                    $pending ="SELECT * FROM `tbl_student` WHERE remarks='Pending' or remarks='FOR CLEARANCE'";

                    $query_pending = mysqli_query($conn,$pending) or 
                      die (mysqli_error($conn));
                    while($rowpending=$query_pending->fetch_assoc())
                    {
                  ?>
                  <tr>
                    <!-- <th scope="row"> <?=$rowpending['id'];?> </th> -->
                    <td> <?=$rowpending['sID'];?>  </td>
                    <td> <?=$rowpending['lastname'];?>  </td>
                    <td> <?=$rowpending['Firstname'];?>  </td>
                    <td> <?=$rowpending['MI'];?>  </td>
                    <td> <?=$rowpending['birthdate'];?>  </td>
                    <!-- <td> <?=$rowpending['status'];?>  </td> -->
                    <td> <?=$rowpending['remarks'];?>  </td>
                    <td>  <button type="button" id="viewmemberbtn" class="btn btn-primary viewmemberbtn" data-bs-toggle="modal" data-bs-target="#viewmemberdetailsmodal"><i class="bi bi-eye-fill"></i></button>
                    </td>
                  </tr>
                  <?php
                }     
                ?>
                </tbody>
                <tfoot>
                  <tr>
                      <th ></th>
                      <th></th>
                      <th></th>
                      <th></th>
                      <th></th>
                      <th></th>
                      <!-- <th></th> -->
                       <th ></th>                      
                  </tr>
                </tfoot>
              </table>
            </div>
              <!-- End Table with stripped rows -->
            </div>
          </div>

        </div>
      </div>
    </section>

    <?php
    $today = date("Y-m-d");   
    //print_r( $today = date("Y-m-d" ));
    if($today >= '2024-06-03' && $today <= '2024-08-24')
    {
    ?>


    <section class="section">
          <div class="row">
            <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title"> MASTERLIST FOR THIS SEMESTER</h5>
              <!-- <p> <code>.title</code> </p> -->

               <!-- Table with stripped rows -->
              <div class="table-responsive">
              <table class="table" id="masterlistforthissem">
                <thead>
                  <tr>
                    <!-- <th scope="col">#</th> -->
                    <th scope="col">sID</th>
                    <th scope="col"> LASTNAME </th>
                    <th scope="col"> FIRSTNAME </th>
                    <th scope="col"> MI </th>
                    <th scope="col"> BIRTHDATE </th>
                    <th scope="col"> REMARKS </th>
                    <th scope="col">  </th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                 

                  $masterlist ="SELECT sh.*,s.* FROM tbl_studenthistory sh 
                  INNER JOIN tbl_student s on sh.sID=s.sID
                  inner join tbl_studentdetails sd on sh.sID=sd.sID
                  where sh.remarks='Enrolled' and sh.createdDate>='2024-06-03' && sh.createdDate <= '2024-08-24'";

                    $query_masterlist = mysqli_query($conn,$masterlist) or 
                      die (mysqli_error($conn));
                    while($rowmasterlist=$query_masterlist->fetch_assoc())
                    {
                  ?>
                  <tr>
                    <!-- <th scope="row"> <?=$rowmasterlist['id'];?> </th> -->
                    <td> <?=$rowmasterlist['sID'];?>  </td>
                    <td> <?=$rowmasterlist['lastname'];?>  </td>
                    <td> <?=$rowmasterlist['Firstname'];?>  </td>
                    <td> <?=$rowmasterlist['MI'];?>  </td>
                    <td> <?=$rowmasterlist['birthdate'];?>  </td>
                    <td> <?=$rowmasterlist['remarks'];?>  </td>
                    <td>  <button type="button" id="viewmasterlistforthissembtn" class="btn btn-primary viewmasterlistforthissembtn" data-bs-toggle="modal" data-bs-target="#viewmasterlistforthissemmodal"><i class="bi bi-eye-fill"></i></button>
                    </td>
                  </tr>
                  <?php
                }     
                ?>
                </tbody>
                <tfoot>
                  <tr>
                      <th ></th>
                      <th></th>
                      <th></th>
                      <th></th>
                      <th></th>
                      <th></th>
                      <th></th>
                       <!-- <th ></th>                       -->
                  </tr>
                </tfoot>
              </table>
            </div>
              <!-- End Table with stripped rows -->
            </div>
          </div>

        </div>
      </div>
    </section>
  <?php } 

   if($today >= '2024-09-09' && $today <= '2024-11-29')
    {
  ?>
  <section class="section">
          <div class="row">
            <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title"> MASTERLIST FOR THIS SEMESTER</h5>
              <!-- <p> <code>.title</code> </p> -->

               <!-- Table with stripped rows -->
              <div class="table-responsive">
              <table class="table" id="masterlistforthissem">
                <thead>
                  <tr>
                    <!-- <th scope="col">#</th> -->
                    <th scope="col">sID</th>
                    <th scope="col"> LASTNAME </th>
                    <th scope="col"> FIRSTNAME </th>
                    <th scope="col"> MI </th>
                    <th scope="col"> BIRTHDATE </th>
                    <th scope="col"> REMARKS </th>
                    <th scope="col">  </th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                 

                  $masterlist ="SELECT sh.*,s.* FROM tbl_studenthistory sh 
                  INNER JOIN tbl_student s on sh.sID=s.sID
                  inner join tbl_studentdetails sd on sh.sID=sd.sID
                  where sh.remarks='Enrolled' and sh.createdDate>='2024-09-09' && sh.createdDate <= '2024-11-29';";

                    $query_masterlist = mysqli_query($conn,$masterlist) or 
                      die (mysqli_error($conn));
                    while($rowmasterlist=$query_masterlist->fetch_assoc())
                    {
                  ?>
                  <tr>
                    <!-- <th scope="row"> <?=$rowmasterlist['id'];?> </th> -->
                    <td> <?=$rowmasterlist['sID'];?>  </td>
                    <td> <?=$rowmasterlist['lastname'];?>  </td>
                    <td> <?=$rowmasterlist['Firstname'];?>  </td>
                    <td> <?=$rowmasterlist['MI'];?>  </td>
                    <td> <?=$rowmasterlist['birthdate'];?>  </td>
                    <td> <?=$rowmasterlist['remarks'];?>  </td>
                    <td>  <button type="button" id="viewmasterlistforthissembtn" class="btn btn-primary viewmasterlistforthissembtn" data-bs-toggle="modal" data-bs-target="#viewmasterlistforthissemmodal"><i class="bi bi-eye-fill"></i></button>
                    </td>
                  </tr>
                  <?php
                }     
                ?>
                </tbody>
                <tfoot>
                  <tr>
                      <th ></th>
                      <th></th>
                      <th></th>
                      <th></th>
                      <th></th>
                      <th></th>
                      <th></th>
                       <!-- <th ></th>                       -->
                  </tr>
                </tfoot>
              </table>
            </div>
              <!-- End Table with stripped rows -->
            </div>
          </div>

        </div>
      </div>
    </section>

  <?php
  }
?>

     <section class="section">
          <div class="row">
            <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title"> OVERALL STUDENT OF RHEMA</h5>
              <!-- <p> <code>.title</code> </p> -->

               <!-- Table with stripped rows -->
              <div class="table-responsive">
              <table class="table" id="masterlistrecord">
                <thead>
                  <tr>
                    <!-- <th scope="col">#</th> -->
                    <th scope="col">sID</th>
                    <th scope="col"> LASTNAME </th>
                    <th scope="col"> FIRSTNAME </th>
                    <th scope="col"> MI </th>
                    <th scope="col"> BIRTHDATE </th>
                    <th scope="col"> REMARKS </th>
                    <th scope="col">  </th>
                  </tr>
                </thead>
                <tbody>   
                  <?php
                 

                  $masterlist ="SELECT s.*,sd.*,max(sh.createdDate) as newentry from tbl_student s
                    INNER join tbl_studentdetails sd on s.sID=sd.sID
                    inner join tbl_studenthistory sh on s.sID = sh.sID 
                    where sh.student_status !='Pending'
                    GROUP BY s.sID;
                    ;";

                    $query_masterlist = mysqli_query($conn,$masterlist) or 
                      die (mysqli_error($conn));
                    while($rowmasterlist=$query_masterlist->fetch_assoc())
                    {
                  ?>
                  <tr>
                    <!-- <th scope="row"> <?=$rowmasterlist['id'];?> </th> -->
                    <td> <?=$rowmasterlist['sID'];?>  </td>
                    <td> <?=$rowmasterlist['lastname'];?>  </td>
                    <td> <?=$rowmasterlist['Firstname'];?>  </td>
                    <td> <?=$rowmasterlist['MI'];?>  </td>
                    <td> <?=$rowmasterlist['birthdate'];?>  </td>
                    <td> <?=$rowmasterlist['remarks'];?>  </td>
                    <td>  <button type="button" id="viewmasterlistbtn" class="btn btn-primary viewmasterlistbtn" data-bs-toggle="modal" data-bs-target="#viewmasterlistmodal"><i class="bi bi-eye-fill"></i></button>
                    </td>
                  </tr>
                  <?php
                }     
                ?>
                </tbody>
                <tfoot>
                  <tr>
                      <!-- <th ></th> -->
                      <th></th>
                      <th></th>
                      <th></th>
                      <th></th>
                      <th></th>
                      <th></th>
                       <th ></th>                      
                  </tr>
                </tfoot>
              </table>
            </div>
              <!-- End Table with stripped rows -->
            </div>
          </div>

        </div>
      </div>
    </section>

 <?php }?>
 <?php 
if ($_SESSION['designation'] == 'RF') {
    $today = date("Y-m-d");

    // Define your semester date ranges
    $semesters = [
       [
            'start' => '2024-01-08',
            'end' => '2024-03-31',
            'show_view_button' => false
        ],
        [
            'start' => '2024-06-03',
            'end' => '2024-08-24',
            'show_view_button' => false
        ],
        [
            'start' => '2024-09-09',
            'end' => '2024-11-29',
            'show_view_button' => true
        ],
        [
          'start' => '2025-01-01',
          'end' => '2025-03-30',
          'show_view_button' => true
        ],
         [
          'start' => '2025-06-01',
          'end' => '2025-08-30',
          'show_view_button' => true
        ],
         [
          'start' => '2025-09-01',
          'end' => '2025-11-30',
          'show_view_button' => true
        ]
    ];

    foreach ($semesters as $semester) {
        if ($today >= $semester['start'] && $today <= $semester['end']) {
            ?>
            <section class="section">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">MASTERLIST FOR THIS SEMESTER</h5>

                                <div class="table-responsive">
                                    <table class="table" id="masterlistforthissem_RF">
                                        <thead>
                                            <tr>
                                                <th scope="col">sID</th>
                                                <th scope="col">LASTNAME</th>
                                                <th scope="col">FIRSTNAME</th>
                                                <th scope="col">MI</th>
                                                <th scope="col">BIRTHDATE</th>
                                                <th scope="col">REMARKS</th>
                                                <?php if ($semester['show_view_button']) { ?>
                                                    <th scope="col">Actions</th>
                                                <?php } ?>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $masterlist = "SELECT sh.*, s.* 
                                                FROM tbl_studenthistory sh
                                                INNER JOIN tbl_student s ON sh.sID = s.sID
                                                INNER JOIN tbl_studentdetails sd ON sh.sID = sd.sID
                                                WHERE sh.remarks = 'Enrolled' 
                                                    AND sh.createdDate >= '{$semester['start']}' 
                                                    AND sh.createdDate <= '{$semester['end']}'";

                                            $query_masterlist = mysqli_query($conn, $masterlist) or die(mysqli_error($conn));
                                            while ($rowmasterlist = $query_masterlist->fetch_assoc()) {
                                                ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($rowmasterlist['sID']); ?></td>
                                                    <td><?= htmlspecialchars($rowmasterlist['lastname']); ?></td>
                                                    <td><?= htmlspecialchars($rowmasterlist['Firstname']); ?></td>
                                                    <td><?= htmlspecialchars($rowmasterlist['MI']); ?></td>
                                                    <td><?= htmlspecialchars($rowmasterlist['birthdate']); ?></td>
                                                    <td><?= htmlspecialchars($rowmasterlist['remarks']); ?></td>
                                                    <?php if ($semester['show_view_button']) { ?>
                                                        <td>
                                                            <button type="button" id="viewmasterlistforthissembtnRF" 
                                                                class="btn btn-primary viewmasterlistforthissembtn" 
                                                                data-bs-toggle="modal" data-bs-target="#viewmasterlistforthissemmodal_RF">
                                                                <i class="bi bi-eye-fill"></i>
                                                            </button>
                                                        </td>
                                                    <?php } ?>
                                                </tr>
                                                <?php
                                            }
                                            ?>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th></th><th></th><th></th><th></th><th></th><th></th>
                                                <?php if ($semester['show_view_button']) { ?>
                                                    <th></th>
                                                <?php } ?>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <?php
        }
    }
}
?>


<?php 
if($_SESSION['designation'] == 'RS')
{
    $remarks ="SELECT sID,CONCAT(Firstname,' ',MI,' ',lastname) as studentname,Firstname,remarks
    FROM `tbl_student`
    WHERE sID='$userid'";

    $query_remarks = mysqli_query($conn,$remarks) or 
        die (mysqli_error($conn));
        ?>
   
        <?php
        if($query_remarks)
        {
          foreach($query_remarks as $rowremarks)
            {
              ?>

  <section class="section">
          <div class="row">
            <div class="col-lg-12">

          <?php if($rowremarks['remarks'] != 'Enrolled') 
          {
          ?>
           <div class="card">
            <div class="card-body">
              <h5 class="card-title"><i> Welcome! <?php echo $rowremarks['Firstname']; ?>  </i></h5>
              <!-- <p> <code>.title</code> </p> -->

              <h6 style="text-align: center;color:darkred;"> This is to notify you that your application has been submitted and will be evaluated by our registrar.</h6>

            </div>
          </div>
          <br>
          <br>
          <br>
          <br>
          <br>
          <br>
          <br>
          <br>
          <br>
          <br>
        <?php } else {
          ?>
         <div class="card">
            <div class="card-body">
              <h5 class="card-title"> <i> Welcome! <?php echo $rowremarks['Firstname']; ?> </i>  </h5>
              <!-- <p> <code>.title</code> </p> -->

              <h6 style="text-align: center;color:darkblue;"> This is to advise you that your application has been granted, and you are now officially registered for this trimester.</h6>

            </div>
          </div>


 <section class="section">
          <div class="row">
            <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title"> ACADEMIC INFORMATION </h5>

               <!-- <p style="margin-left: 5%;"><b><u> COURSES OF INSTRUCTION </u></b> </span> <br><br> -->
<p style="margin-left: 5%;">
      <span style="margin-left: 5%;">  </span> <br>
        <span style="margin-left:5%;"> a. For First- Year and Second-Year Program (Revolving Curriculum)</span> <br> <br>
         <span style="margin-left:5%;"> b. School Year is divided into three Trimesters</span> <br> <br>


      <span style="margin-left: 5%;"> c. Four 45 minute class are taught per day:</span><br>
          <span style="margin-left: 15%;"> &#9632; 08:00 – 08:45 AM </span>  <br>
          <span style="margin-left: 15%;"> &#9632; 09:00 – 09:45 AM</span>  <br>
          <span style="margin-left: 15%;"> &#9632; 10:00 – 10:45 AM</span>  <br>
          <span style="margin-left: 15%;"> &#9632; 11:00 – 11:45 AM</span>  <br> <br>

      <span style="margin-left: 5%;"> d. Classes are taught on weekdays: </span>  <br>
        <span style="margin-left: 15%;"> &#9632; Mondays thru Fridays</span> <br><br>
  <span style="margin-left: 5%;"> e. Proficiency in English for reading, writing, research and study is required. </span> <br>
        <span style="margin-left: 5%;"> f. Course Titles and content may be altered, updated, added, deleted or changed as 
  </span> <br> 
  <span style="margin-left: 5%;"> necessary, based upon the leading of the Lord, and the direction of Rev. Mike </span> <br><span style="margin-left: 5%;">  Keyes Sr.</span> <br><br>
    
  <span style="margin-left: 5%;"> g. Third Year supplemental programs may be implemented, as needed, necessary </span><br>
    <span style="margin-left: 5%;"> or as instructed by the Lord.</span>  <br>
    <span style="margin-left: 15%;"> &#9632; Field Internship (Domestic) </span>  <br>
    <span style="margin-left: 15%;"> &#9632; Field Internship (International)</span>  <br>
    <span style="margin-left: 15%;"> &#9632; Graduate Studies</span>  <br>


  <table class="table table-borderless center"  style="width:90%;margin: auto;">
  <thead>
    <tr>
      <th scope="col">First Trimester</th>
      <th scope="col">Second Trimester</th>
      <th scope="col">Third Trimester</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td>
        The Great Commission <br>
        Bible Interpretation <br>
        Ministerial Ethics <br>
        Practical Ministry <br>
        Practical Worship Skills <br>
        Prayers <br>
        Pulpit Speech <br>
        Christian Marriage and Family <br>
        Ephesians <br>
      </td>
      <td>Redemptive Realities <br>
        God’s Sovereignty & Man’s Dominion <br>
        Success Foundation <br>
        Faith Library 2 <br>
        Making Marriage a Love Story <br>
        Bible Research and Study Methods <br>        
        Ephesians <br>
        Spiritology <br>
        Christianity & World Religion <br>
        Children’s Ministry in Small Churches <br>
      </td>
      <td>
        Foundn.  of Pentecostal Theology <br>
        Leadership Principles <br>
        Submission & Authority <br>
        Spiritual Priorities <br> 
        Principles of New Testament <br>
        Angels & Demons <br>
        Intro to World Missions <br>
        Faith Library 1 <br>
        Discipleship & Mentoring <br>
      </td>
    </tr>
  </tbody>
</table>

<table class="table table-borderless" style="width:90%;margin: auto;">
  <thead>
    <tr>
      <th scope="col">Fourth Trimester</th>
      <th scope="col">Fifth Trimester</th>
      <th scope="col">Sixth Trimester</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td>
        Escathology <br>
        Church History <br>
        Church Management <br>
        Blood Covenant <br>
        Old Testament Survey<br>
        Doctrine of Righteousness <br>
        Spiritual Growth Principles <br>
        Gospel of John <br>
        Leadership and Teamwork <br>
      </td>
      <td>
        Life of Honor <br>
        History of the Bible <br>
        Doctrine of Christ <br>
        Church Administration <br>
        Ministry of the Holy Spirit <br>
        The Gospels <br>        
        Authority of the Believer  <br>
        Understanding Grace <br>
        Children’s Ministry <br>
      </td>
      <td>
        Divine Healing <br>
        Biblical Prosperity <br>
        New Testament Survey <br>
        Old Testam. People and Faith <br> 
        Business in Ministry <br>
        Ministry Gifts <br>
       Supportive Ministry <br>
        Children & Youth Ministry <br>
      </td>
    </tr>
  </tbody>
</table>


              
            </div>
          </div>

        </div>
      </div>
    </section>







        <?php } ?>

        </div>
      </div>
    </section>
    <?php
} } }
?>

</main>

<!-- Modal  -->
<div class="modal fade " id="viewmemberdetailsmodal"  tabindex="-1" role="dialog" 
  aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalCenterTitle"> STUDENT DETAILS </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div id="memberdetails-container"></div>
    </div>
  </div>
</div>
</div>


<!-- Modal  -->
<div class="modal fade " id="viewmasterlistforthissemmodal"  tabindex="-1" role="dialog" 
  aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalCenterTitle"> STUDENT DETAILS </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div id="masterlistforthissem-container"></div>
    </div>
  </div>
</div>
</div>


<!-- Modal  -->
<div class="modal fade " id="viewmasterlistforthissemmodal_RF"  tabindex="-1" role="dialog" 
  aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalCenterTitle"> STUDENT DETAILS </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div id="masterlistforthissemRF-container"></div>
    </div>
  </div>
</div>
</div>



<!-- Modal  -->
<div class="modal fade " id="viewmasterlistmodal"  tabindex="-1" role="dialog" 
  aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalCenterTitle"> STUDENT DETAILS </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div id="masterlist-container"></div>
    </div>
  </div>
</div>
</div>


<!-- Modal  -->
<div class="modal fade " id="viewrfmasterlistmodal"  tabindex="-1" role="dialog" 
  aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalCenterTitle"> STUDENT DETAILS </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div id="rfmasterlist-container"></div>
    </div>
  </div>
</div>
</div>



<?php include 'template/footer.php'; ?>