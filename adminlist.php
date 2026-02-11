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
      <h1> Admin </h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
          <li class="breadcrumb-item active"> Admin </li>
        </ol>
      </nav>
    </div> 
    <!-- End Page Title  -->
    <div style="padding:15px;">
      <button type="button" class="btn btn-outline-primary" data-toggle="collapse" href="#collapseExample" role="button" aria-expanded="false" aria-controls="collapseExample"><i class="bi bi-person-add"></i> Add Instructor </button>

      <button type="button" class="btn btn-outline-secondary" data-toggle="collapse" href="#collapseSubject" role="button" aria-expanded="false" aria-controls="collapseSubject" style="margin-left:3%;"> <i class="ri-add-circle-fill"></i> Add Subject </button>

    </div>

    <div class="collapse" id="collapseExample">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title"> </h5>
      <!-- Floating Labels Form -->
      <form class="row g-3" method="POST" action="addadmin.php">
       <div class="col-md-6">
          <div class="form-floating">
            <input type="text" class="form-control" name="instructorsID" id="floatinginstructorsID" placeholder="" required>
            <label for="floatinginstructorsID" > Instructors ID </label>
          </div>
        </div>
         <div class="col-md-6">

          <div class="form-floating">
            <select class="form-select" id="floatingSelect" name="designation" placeholder="Designation" aria-label="Floating label select example" required>
              <option> </option>
              <option value="RA"> Admin </option>
              <option value="RF"> Faculty Member </option>
            </select>
            <label for="floatingSelect"> Designation </label>
          </div>
           <!--  <input type="text" class="form-control" name="designation" id="floatingDesignation" placeholder="Designation">
            <label for="floatingDesignation"> Designation</label> -->
        </div>
         <div class="col-md-6">
          <div class="form-floating">
            <input type="text" class="form-control" name="Firstname" id="floatingFirstname" placeholder="Firstname">
            <label for="floatingFirstname">Firstname</label>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-floating">
            <input type="text" class="form-control" name="Lastname" id="floatingLastname" placeholder="Lastname">
            <label for="floatingLastname">Lastname</label>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-floating">
            <input type="text" class="form-control" name="username" id="floatingUsername" placeholder="Username" required>
            <label for="floatingUsername">Username</label>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-floating">
            <input type="text" class="form-control" name="pw" id="floatingPassword" placeholder="Password" required>
            <label for="floatingPassword"> Password</label>
          </div>
        </div>
       
        <!-- </div> -->
      
        <div class="text-center">
          <button type="submit" name="addadmin" class="btn btn-primary">Submit</button>
          <button type="reset" class="btn btn-secondary">Reset</button>
        </div>
         </form>
     <!-- End floating Labels Form -->
    </div>
    
  </div>
</div>

   <div class="collapse" id="collapseSubject">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title"> </h5>
      <!-- Floating Labels Form -->
      <form class="row g-3" method="POST" action="addsubject.php">

         <div class="form-floating">
                    <?php
                    $sql="SELECT (CASE WHEN MAX(subjectid) is null THEN '1000' 
                      ELSE MAX(`subjectid`) + 001 END )as subjectid FROM `tbl_subjects`";

                    $query_run = mysqli_query($conn,$sql) or die (mysqli_error($conn));
                    ?>
                    <?php
                  if($query_run)
                  {
                    foreach($query_run as $sub)
                    {
                      $subject = ($sub['subjectid']);

                      echo ' <input type="hidden" class="form-control" id="floatingName" name="subject" 
                        value="'.$subject.'" readonly> ';
                    }
                    ?>
                   
                  
                    <?php
                }
                
                 ?>
          </div>
       <div class="col-md-6">
          <div class="form-floating">
            <select class="form-select" id="floatingSelect" name="trimester" placeholder="trimester" aria-label="Floating label select example">
              <option> </option>
              <option value="1"> 1ST TRIMESTER </option>
              <option value="2"> 2ND TRIMESTER  </option>
               <option value="3"> 3RD TRIMESTER  </option>
              <option value="4"> 4TH TRIMESTER  </option>
               <option value="5"> 5TH TRIMESTER  </option>
              <option value="6"> 6TH TRIMESTER  </option>
            </select>
            <label for="floatingSelect"> TRIMESTER </label>
          </div>
        </div>

         <div class="col-md-6">
          <div class="form-floating">
                <input type="text" class="form-control" id="daterange" name="daterange" placeholder="Select Date Range">
               <!--  <div class="input-group-append">
                  <span class="input-group-text">
                    <i class="ri-calendar-2-line"></i>
                  </span>
                </div> -->
                <label for="floatingSelect"> Date </label>
          </div>
        </div>


          <?php
          $querycourse = "SELECT * FROM `tbl_subjects`
                WHERE instructors =''";

          $query_course = mysqli_query($conn,$querycourse) or die (mysqli_error($conn));
        ?>
        <div class="col-md-12">
          <div class="form-floating">
             <select class="form-select" id="floatingSelect" name="title" placeholder="Assign Instructor" aria-label="Floating label select example">
              <option selected> </option>
              <?php 
                if($query_course)
                {
                  $selectcourse = "";
                    foreach($query_course as $co)
                    {
                      $selectcourse .= "<option value=".utf8_encode($co['id'])."> ".($co['title']). " </option>";
                      }
                        echo $selectcourse;
                        }
              ?>
            </select>
             <label for="floatingSelect"> Course </label>
          </div>
        </div>

        <?php
          $queryinstr = "SELECT *,concat(Firstname,' ',Lastname) as name 
          FROM `tbl_instructors`
          WHERE desig in ('RF','RA')";
          $query_ins = mysqli_query($conn,$queryinstr) or die (mysqli_error($conn));
        ?>
        <div class="col-md-12">
          <div class="form-floating">
             <select class="form-select" id="floatingSelect" name="instructorID" placeholder="Assign Instructor" aria-label="Floating label select example">
              <option selected> </option>
              <?php 
                if($query_ins)
                {
                  $selectins = "";
                    foreach($query_ins as $in)
                    {
                      $selectins .= "<option value=".utf8_encode($in['instructorID'])."> ".($in['name']). " </option>";
                      }
                        echo $selectins;
                        }
              ?>
            </select>
             <label for="floatingSelect"> ASSIGNED INSTRUCTOR </label>
          </div>
        </div>
        <!-- </div> -->
      
        
        <div class="text-center">
          <button type="submit" name="addsubject" class="btn btn-primary"> ADD </button>
          <button type="reset" class="btn btn-secondary">Reset</button>
        </div>
         </form>
     <!-- End floating Labels Form -->
    </div>
    
  </div>
</div>

  </main> 
  <!-- End #main -->

<main id="main" class="main">

    <section class="section">
      <div class="row">
        <div class="col-lg-6">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title"> INSTRUCTORS </h5>
               <div class="table-responsive">
                  <table class="display dataTable" id="adminexport">
                    <thead>
                      <tr>
                        <th scope="col">#</th>
                        <th scope="col">ID</th>
                        <th scope="col">Name</th>
                        <th scope="col"> </th>
                        <th scope="col"> </th>
                        <th scope="col"> </th>
                      </tr>
                    </thead>
                    <tbody>
                        <?php
                        $instructorlsit ="SELECT id,instructorID,CONCAT(Firstname,' ',Lastname) AS name,Lastname,Firstname FROM `tbl_instructors`  
                        WHERE desig in ('RF','RA')
                        ORDER BY `instructorID` ASC";

                        $query_lists = mysqli_query($conn,$instructorlsit) or 
                          die (mysqli_error($conn));
                        while($rowlist=$query_lists->fetch_assoc())
                        {
                      ?>
                      <tr>
                        <th scope="row"><?= $rowlist['id'];?></th>
                        <td><?= utf8_encode($rowlist['instructorID']);?></td>
                        <td><?= $rowlist['name'];?></td>
                        <td><?= $rowlist['Firstname'];?></td>
                        <td><?= $rowlist['Lastname'];?></td>
                        <td> <button type="button" id="editprofilebtn" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editinstructorprofilemodal"><i class="ri-drag-drop-fill"></i></button>
                        </td>
                      </tr>
                        <?php
                    }

                      ?>
                </tbody>
              </table>
            </div>

            </div>
          </div>

        </div>

        <div class="col-lg-6">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title"> SUBJECTS FOR THIS TRIMESTER </h5>
              <p></p>
              
              
              <!-- Table with stripped rows  -->
              <div class="table-responsive">
              <table class="display dataTable" id="subjectsinstructor">
                <thead>
                  <tr>
                    <th scope="col">#</th>
                     <th scope="col">Subject</th>
                    <th scope="col">Course</th>
                    <th scope="col">Instructor</th>
                    <th scope="col"> </th>
                  </tr>
                </thead>
                <tbody>
                    <?php
                    $subjlist ="SELECT sj.*,ins.Firstname
                    FROM `tbl_subjects` sj
                    INNER join tbl_instructors ins on sj.instructors = ins.instructorID
                    where desig in ('RF','RA')
                    ORDER BY `ID` ASC";

                    $query_subj = mysqli_query($conn,$subjlist) or 
                      die (mysqli_error($conn));
                    while($rowsub=$query_subj->fetch_assoc())
                    {
                  ?>
                  <tr>
                    <th scope="row"><?= $rowsub['id'];?></th>
                    <td><?= utf8_encode($rowsub['subjectid']);?></td>
                    <td><?= utf8_encode($rowsub['title']);?></td>
                    <td><?= utf8_encode($rowsub['Firstname']);?></td>
                    <td> <button type="button" id="updateinstructor" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addsubjectinstructorbtnmodal"><i class="ri-drag-drop-fill"></i></button> 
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

            </div>
          </div>
        </section>
        <?php
        if($_SESSION['designation']=='RA' || $_SESSION['designation']=='IT')
        {
        ?>
         <section class="section">
           <div class="card">
            <div class="card-body">
              <h5 class="card-title"> USER LOGINS </h5>
              <p></p>
              
              
              <!-- Table with stripped rows  -->
              <div class="table-responsive">
              <table class="display dataTable" id="userlogin">
                <thead>
                  <tr>
                    <th scope="col">ID</th>
                    <th scope="col"> NAME </th>
                    <th scope="col"> USERNAME </th>
                    <th scope="col"> PASSWORD </th>
                  </tr>
                </thead>
                <tbody>
                    <?php
                    $users ="SELECT id,CONCAT(Firstname,' ',MI,' ',Lastname) as Name,username,password FROM `tbl_login`";

                    $query_users = mysqli_query($conn,$users) or 
                      die (mysqli_error($conn));
                    while($rowusers=$query_users->fetch_assoc())
                    {
                  ?>
                  <tr>
                    <th scope="row"><?= $rowusers['id'];?></th>
                    <td><?= utf8_encode($rowusers['Name']);?></td>
                    <td><?= utf8_encode($rowusers['username']);?></td>
                    <td><?= utf8_encode($rowusers['password']);?></td>
                   <!--  <td> <button type="button" id="addsubject" class="btn btn-primary addsubjectbtn" data-bs-toggle="modal" data-bs-target="#addsubjectbtnmodal"><i class="ri-drag-drop-fill"></i></button>
                    </td> -->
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
         </section>
         <?php } ?>

      </main>
      <!-- 
        </div>
      </div> 
    </section>

  </main> End #main -->



<!-- Modal  -->
<div class="modal fade"  id="editinstructorprofilemodal"  tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalCenterTitle"> INSTRUCTOR DETAIL  </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
       <form action="updateprofdetails.php" method="POST">
        <div class="modal-body">
            
          <div class="row mb-3" style="padding: 4px 4px;margin: 8px 0;">
            <label class="col-4 col-form-label"> Instructor ID </label>
            <div class="col">
               <input type="hidden" class="form-control" placeholder="" aria-label="" name="id" id="id" readonly>
              <input type="text" class="form-control" placeholder="" aria-label=""  name="instructorID" id="instructorID" readonly>
            </div>
          </div>
          <div class="row mb-3" style="padding: 4px 4px;margin: 8px 0;">
            <label class="col-4 col-form-label"> Firstname </label>
            <div class="col">
              <input type="text" class="form-control" placeholder="" aria-label="" id="Firstname" name="Firstname">
            </div>
          </div>
           <div class="row mb-3" style="padding: 4px 4px;margin: 8px 0;">
            <label class="col-4 col-form-label"> Lastname </label>
            <div class="col">
              <input type="text" class="form-control" placeholder="" aria-label="" id="Lastname" name="Lastname">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          <button type="submit" name="updateprof" class="btn btn-primary"> UPDATE </button>
        </div>
      </form>
    </div>
  </div>
</div>


<!-- Modal  -->
<div class="modal fade"  id="addsubjectinstructorbtnmodal"  tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalCenterTitle"> ASSIGN INSTRUCTOR </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="updateinstructor.php" method="POST">
        <div class="modal-body">
          <div class="row" style="margin-top:15px ;">
            <?php
            $querysubjectinstr = "SELECT *, CONCAT(Firstname,' ',Lastname) AS FULLNAME FROM `tbl_instructors` WHERE desig IN('RA','RF');;";
            $query_subjinstr = mysqli_query($conn,$querysubjectinstr) or die (mysqli_error($conn));
            ?>
            <div class="col">
              <input type="hidden" class="form-control" placeholder="" aria-label="" id="subjectid" name="subjectid">
              <label> INSTRUCTOR </label>
              <select id="subjinstructors" class="form-select" name="subjinstructors" required>
                <option selected> </option>
                <?php 
                if($query_subjinstr)
                  {
                    $selectinstr = "";
                    foreach($query_subjinstr as $subjinstr)
                      {
                        $selectinstr .= "<option value=".utf8_encode($subjinstr['instructorID'])."> " .($subjinstr['FULLNAME']). " </option>";
                        }
                        echo $selectinstr;
                        }
                        ?>
              </select>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          <button type="submit" name="updatesubjinstructor" class="btn btn-primary"> UPDATE </button>
        </div>
      </form>
    </div>
  </div>
</div>


<?php include 'template/footer.php' ?>