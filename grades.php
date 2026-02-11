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
      <h1>Grades</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
          <li class="breadcrumb-item active">My Grades</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

<?php
if($_SESSION['designation']=='RF')
{
?>

<div style="padding:15px;">
      <button type="button" class="btn btn-outline-primary" data-toggle="collapse" href="#collapseExample" role="button" aria-expanded="false" aria-controls="collapseExample"> <i class="bx bxs-receipt"></i> ADD SCORES </button>
</div>

    <div class="collapse" id="collapseExample">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title"> </h5>
      <!-- Floating Labels Form -->
      <form class="row g-3" method="POST" action="addscore.php">


         <div class="col-md-6">

          <div class="form-floating">
            <input type="hidden" class="form-control" value="<?php echo $_SESSION['userID'];?>" name="instructorsID">
             <!-- <input type="text" class="form-control" value="<?php echo $row['subjectid'];?>" name="subjectid"> -->
            <!-- <input type="text" class="form-control" value="<?php echo $row['title'];?>" name="subjtitle" id="floatinginstructorsID"> -->
             <?php
              $instr=$_SESSION['userID'];
             $queryinstructorsbj = "SELECT * FROM `tbl_subjects` WHERE instructors='$instr'";

                            $query_inssubj = mysqli_query($conn,$queryinstructorsbj) or die (mysqli_error($conn));
                          ?>
            <select id="floatingsubjtitle" name="subjtitle" class="form-select" id="floatingSelect" placeholder="Subject" required>
                              <option selected> </option>
                              <?php 
                                if($query_inssubj)
                                  {
                                    $selectsubs = "";
                                    foreach($query_inssubj as $rowsubs)
                                    {
                                      $selectsubs .= "<option value=".$rowsubs['subjectid']."> " .($rowsubs['title']). " </option>";
                                    }
                                      echo $selectsubs;
                                  }
                                  
                                ?>
                            </select>
                            <label for="floatingSelect"> Subject </label>
          </div>
        </div>
        <div class="col-md-6">
         <div class="form-floating">
            <select class="form-select" id="floatingSelect" name="trimester" placeholder="Trimester" aria-label="Floating label select example">
              <option selected> </option>
              <option value="1"> 1ST TRIMESTER </option>
              <option value="2"> 2ND TRIMESTER </option>
              <option value="3"> 3RD TRIMESTER </option>
              <option value="4"> 4TH TRIMESTER </option>
              <option value="5"> 5TH TRIMESTER </option>
              <option value="6"> 6TH TRIMESTER </option>
            </select>
            <label for="floatingSelect"> Trimester </label>
          </div>
        </div>
        <div class="col-md-6">

          <div class="form-floating">
              <?php
                    $sql="SELECT (CASE WHEN MAX(titleID) is null THEN '2000' 
                      ELSE MAX(`titleID`) + 001 END )as titleID FROM `tbl_assessment`";

                    $query_run = mysqli_query($conn,$sql) or die (mysqli_error($conn));
                    ?>
                    <?php
                  if($query_run)
                  {
                    foreach($query_run as $sub)
                    {
                      $titleID = ($sub['titleID']);

                      echo ' <input type="hidden" class="form-control" id="floatingName" name="titleID" 
                        value="'.$titleID.'" readonly> ';
                    }
                    ?>
                   
                  
                    <?php
                }
                
                 ?>
            <input type="text" class="form-control" name="title" id="floatingtitle" placeholder="Title">
            <label for="floatingtitle">Title</label>
          </div>
          </div> 
        <div class="col-md-6">
          <div class="form-floating">
            <input type="text" class="form-control" name="totalscore" id="floatingtotalscore" placeholder="totalscore" required>
            <label for="floatingtotalscore">Total</label>
          </div>
        </div>
        <!-- </div> -->

        <!-- LISTS OF STUDENTS -->

        <table id="example" class="table" cellspacing="0" width="100%">
        <thead>
            <tr>
                <!-- <th></th> -->
                <th>StudentID</th>
                <th>NAME</th>
               <!--  <th>MIDTERM</th>
                <th>FINALS</th> -->
                <th>GRADE</th>
            </tr>
        </thead>
          <tbody>
             <?php
           $studID ="SELECT s.id,s.sID,CONCAT(s.lastname,', ',s.Firstname) as NAME,f.midterm,f.finals,f.average
                    from tbl_student s
                    LEFT JOIN tbl_finals f on s.sID = f.studentID
                    WHERE s.status='Enrolled'
                    GROUP BY NAME
                    ORDER BY NAME ASC;";

                    $query_stud = mysqli_query($conn,$studID) or 
                      die (mysqli_error($conn));
                    while($stud=$query_stud->fetch_assoc())
                    {

                  ?>
                  <tr>
                    <!-- <td > <?=$stud['id'];?> </td> -->
                    <td >  <input type="text" name="studentID[]" value="<?=$stud['sID'];?>" class="form-control" readonly></td>
                    <td > <input type="text" value=" <?=$stud['NAME'];?>" class="form-control" readonly></td>
                   <!--  <td>   </td>
                    <td> <?=$stud['finals'];?>  </td> -->
                    <td>  <input type="text" name="score[]" id="score" class="form-control">  </td>
                  </tr>
                  <?php
                }     
                ?>
                </tbody>
       

    </table>




      
        <div class="text-center">
          <button type="submit" name="addscore" class="btn btn-primary">Submit</button>
          <button type="reset" class="btn btn-secondary">Reset</button>
        </div>
         </form>
     <!-- End floating Labels Form -->
    </div>
    
  </div>
</div>


 <section class="section">
          <div class="row">
            <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title"> ASSESSMENTS </h5>
              <!-- <p> <code>.title</code> </p> -->

               <!-- Table with stripped rows -->
              <div class="table-responsive">
              <table class="table" id="assessments">
                <thead>
                  <tr>
                    <!-- <th scope="col">#</th> -->
                    <th scope="col"> DATE </th>
                    <th scope="col">INSTRUCTOR</th>
                    <th scope="col">TITLE</th>
                    <th scope="col"> TOTAL SCORE </th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $instr=$_SESSION['userID'];
                    $assess ="SELECT ass.*,CONCAT(ins.Firstname,' ',ins.Lastname) as instr FROM tbl_assessment ass
                         INNER join tbl_instructors ins on ass.instructor = '$instr';";

                    $query_assess = mysqli_query($conn,$assess) or 
                      die (mysqli_error($conn));
                    while($rowassess=$query_assess->fetch_assoc())
                    {
                  ?>
                  <tr>
                    <!-- <th scope="row"> <?=$rowassess['id'];?> </th> -->
                    <td> <?=$rowassess['createddate'];?>  </td>
                    <td> <?=$rowassess['instr'];?>  </td>
                    <td> <?=$rowassess['title'];?>  </td>
                    <td> <?=$rowassess['totalscore'];?>  </td>
                  </tr>
                  <?php
                }     
                ?>
                </tbody>
                <tfoot>
                  <tr>
                      <!-- <th ></th> -->
                      <th ></th>
                      <th ></th>
                      <th></th>
                      <th></th>
                </tfoot>
              </table>
            </div>
              <!-- End Table with stripped rows -->
            </div>
          </div>

        </div>
      </div>
    </section>

<section class="section">
    <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title"> SCORES </h5>
              <!-- <p> <code>.title</code> </p>  -->

              <!-- Table with stripped rows -->
              <div class="table-responsive">
              <table class="display" id="studentgradesample" width="100%">
                <thead>
                  <tr>
                    <!-- <th scope="col">#</th> -->
                    <th scope="col"></th>
                    <th scope="col">TITLE</th>
                    <th scope="col"> STUDENT ID </th>
                    <th scope="col"> SCORE </th>
                    <th scope="col">  </th>
                    <!-- <th scope="col">  </th> -->

                  </tr>
                </thead>
                <tbody>
                  <?php
                  $instr=$_SESSION['userID'];
                  
                  $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName  FROM `tbl_grades` g
                    INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                    INNER JOIN tbl_student as st on g.studentID=st.sID
                   INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                   inner join tbl_instructors ins on sj.instructors=ins.instructorID
                    INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE ins.instructorID='$instr';";

                    $query_grades = mysqli_query($conn,$grades) or 
                      die (mysqli_error($conn));
                    while($rowgrades=$query_grades->fetch_assoc())
                    {
                  ?>
                  <tr>
                    <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                    <th scope="row"> <?=$rowgrades['studentID'];?> </th>
                    <td> <?=$rowgrades['title'];?>  </td>
                    <td style="font-style: Bold;"> 
                      <button type="button" id="computebtn" class="btn btn-success computebtn" data-bs-toggle="modal" 
                      data-bs-target="#computemodal"> <i class="bi bi-calculator"> </i>
                        <?=$rowgrades['StudName'];?> 
                    </td>
                      </button>
                    <td> <?=$rowgrades['scs'];?> </td>
                    <td>  <button type="button" id="editdeletebtn" class="btn btn-primary editdeletebtn" data-bs-toggle="modal" data-bs-target="#editdeletemodal"><i class="ri-edit-2-fill"></i></button>
                    </td>
                     <!-- <td>  <button type="button" id="editdeletebtn" class="btn btn-success editdeletebtn" data-bs-toggle="modal" data-bs-target="#editdeletemodal"> <i class="bi bi-calculator"></i></button> -->
                    <!-- </td> -->
                  </tr>
                  <?php
                }     
                ?>
                </tbody>
                <tfoot>
                  <tr>
                    <!-- <th ></th> -->
                      <!-- <th ></th> -->
                      <th ></th>
                      <th></th>
                      <th></th>
                      <th></th>  
                      <th></th>               
                  </tr>
                </tfoot>
              </table>
            </div>
              <!-- End Table with stripped rows  -->
            </div>
          </div>

        </div>
      </div>
    </section> 
<?php }?>




<?php
if($_SESSION['designation']=='RA' || $_SESSION['designation']=='IT')
{
?>

<div style="padding:15px;">
      <button type="button" class="btn btn-outline-primary" data-toggle="collapse" href="#collapseExample" role="button" aria-expanded="false" aria-controls="collapseExample"> <i class="bx bxs-receipt"></i> ADD SCORES </button>
</div>

    <div class="collapse" id="collapseExample">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title"> </h5>
      <!-- Floating Labels Form -->
      <form class="row g-3" method="POST" action="addscore.php">


         <div class="col-md-6">

          <div class="form-floating">
            <input type="hidden" class="form-control" value="<?php echo $_SESSION['userID'];?>" name="instructorsID">
             <!-- <input type="text" class="form-control" value="<?php echo $row['subjectid'];?>" name="subjectid"> -->
            <!-- <input type="text" class="form-control" value="<?php echo $row['title'];?>" name="subjtitle" id="floatinginstructorsID"> -->
             <?php
             $queryinstructorsbj = "SELECT * FROM `tbl_subjects` ";

                            $query_inssubj = mysqli_query($conn,$queryinstructorsbj) or die (mysqli_error($conn));
                          ?>
            <select id="floatingsubjtitle" name="subjtitle" class="form-select" id="floatingSelect" placeholder="Subject" required>
                              <option selected> </option>
                              <?php 
                                if($query_inssubj)
                                  {
                                    $selectsubs = "";
                                    foreach($query_inssubj as $rowsubs)
                                    {
                                      $selectsubs .= "<option value=".$rowsubs['subjectid']."> " .($rowsubs['title']). " </option>";
                                    }
                                      echo $selectsubs;
                                  }
                                  
                                ?>
                            </select>
                            <label for="floatingSelect"> Subject </label>
          </div>
        </div>
        <div class="col-md-6">
         <div class="form-floating">
            <select class="form-select" id="floatingSelect" name="trimester" placeholder="Trimester" aria-label="Floating label select example">
              <option selected> </option>
              <option value="1"> 1ST TRIMESTER </option>
              <option value="2"> 2ND TRIMESTER </option>
              <option value="3"> 3RD TRIMESTER </option>
              <option value="4"> 4TH TRIMESTER </option>
              <option value="5"> 5TH TRIMESTER </option>
              <option value="6"> 6TH TRIMESTER </option>
            </select>
            <label for="floatingSelect"> Trimester </label>
          </div>
        </div>
        <div class="col-md-6">

          <div class="form-floating">
              <?php
                    $sql="SELECT (CASE WHEN MAX(titleID) is null THEN '2000' 
                      ELSE MAX(`titleID`) + 001 END )as titleID FROM `tbl_assessment`";

                    $query_run = mysqli_query($conn,$sql) or die (mysqli_error($conn));
                    ?>
                    <?php
                  if($query_run)
                  {
                    foreach($query_run as $sub)
                    {
                      $titleID = ($sub['titleID']);

                      echo ' <input type="hidden" class="form-control" id="floatingName" name="titleID" 
                        value="'.$titleID.'" readonly> ';
                    }
                    ?>
                   
                  
                    <?php
                }
                
                 ?>
            <input type="text" class="form-control" name="title" id="floatingtitle" placeholder="Title">
            <label for="floatingtitle">Title</label>
          </div>
          </div> 
        <div class="col-md-6">
          <div class="form-floating">
            <input type="text" class="form-control" name="totalscore" id="floatingtotalscore" placeholder="totalscore" required>
            <label for="floatingtotalscore">Total</label>
          </div>
        </div>
        <!-- </div> -->

        <!-- LISTS OF STUDENTS -->

        <table id="example" class="table" cellspacing="0" width="100%">
        <thead>
            <tr>
                <!-- <th></th> -->
                <th>StudentID</th>
                <th>NAME</th>
               <!--  <th>MIDTERM</th>
                <th>FINALS</th> -->
                <th>GRADE</th>
            </tr>
        </thead>
          <tbody>
          <?php
           $studID ="SELECT s.id,s.sID,CONCAT(s.lastname,', ',s.Firstname) as NAME,f.midterm,f.finals,f.average
                    from tbl_student s
                    LEFT JOIN tbl_finals f on s.sID = f.studentID
                    WHERE s.remarks='Approved'
                    GROUP BY NAME
                    ORDER BY NAME ASC;";

                    $query_stud = mysqli_query($conn,$studID) or 
                      die (mysqli_error($conn));
                    while($stud=$query_stud->fetch_assoc())
                    {

                  ?>
                  <tr>
                    <!-- <td > <?=$stud['id'];?> </td> -->
                    <td >  <input type="text" name="studentID[]" value="<?=$stud['sID'];?>" class="form-control" readonly></td>
                    <td > <input type="text" value=" <?=$stud['NAME'];?>" class="form-control" readonly></td>
                   <!--  <td>   </td>
                    <td> <?=$stud['finals'];?>  </td> -->
                    <td>  <input type="text" name="score[]" id="score" class="form-control">  </td>
                  </tr>
                  <?php
                }     
                ?>
                </tbody>
       

    </table>




      
        <div class="text-center">
          <button type="submit" name="addscore" class="btn btn-primary">Submit</button>
          <button type="reset" class="btn btn-secondary">Reset</button>
        </div>
         </form>
     <!-- End floating Labels Form -->
    </div>
    
  </div>
</div>


 <section class="section">
          <div class="row">
            <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title"> ASSESSMENTS </h5>
              <!-- <p> <code>.title</code> </p> -->

               <!-- Table with stripped rows -->
              <div class="table-responsive">
              <table class="table" id="assessments">
                <thead>
                  <tr>
                    <th scope="col">#</th>
                    <th scope="col"> DATE </th>
                    <th scope="col">INSTRUCTOR</th>
                    <th scope="col">TITLE</th>
                    <th scope="col"> TOTAL SCORE </th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $instr=$_SESSION['userID'];

                    $assess ="SELECT ass.*,CONCAT(ins.Firstname,' ',ins.Lastname) as instr FROM tbl_assessment ass
                      LEFT join tbl_instructors ins on ass.instructor = '$instr';";

                    $query_assess = mysqli_query($conn,$assess) or 
                      die (mysqli_error($conn));
                    while($rowassess=$query_assess->fetch_assoc())
                    {
                  ?>
                  <tr>
                    <th scope="row"> <?=$rowassess['id'];?> </th>
                    <td> <?=$rowassess['createddate'];?>  </td>
                    <td> <?=$rowassess['instr'];?>  </td>
                    <td> <?=$rowassess['title'];?>  </td>
                    <td> <?=$rowassess['totalscore'];?>  </td>
                  </tr>
                  <?php
                }     
                ?>
                </tbody>
                <tfoot>
                  <tr>
                      <th ></th>
                      <th ></th>
                      <th ></th>
                      <th></th>
                      <th></th>
                </tfoot>
              </table>
            </div>
              <!-- End Table with stripped rows -->
            </div>
          </div>

        </div>
      </div>
    </section>

<section class="section">
    <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title"> SCORES </h5>
              <!-- <p> <code>.title</code> </p>  -->

              <!-- Table with stripped rows -->
              <div class="table-responsive">
              <table class="display" id="studentgradesample" width="100%">
                <thead>
                  <tr>
                    <th scope="col">#</th>
                    <th scope="col"></th>
                    <th scope="col">TITLE</th>
                    <th scope="col"> STUDENT ID </th>
                    <th scope="col"> SCORE </th>
                    <th scope="col">  </th>
                    <!-- <th scope="col">  </th> -->

                  </tr>
                </thead>
                <tbody>
                  <?php
                  $instr=$_SESSION['userID'];
                  
                  $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName  FROM `tbl_grades` g
                    INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                    INNER JOIN tbl_student as st on g.studentID=st.sID
                   INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                   inner join tbl_instructors ins on sj.instructors=ins.instructorID
                    INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE ins.instructorID='$instr';";

                    $query_grades = mysqli_query($conn,$grades) or 
                      die (mysqli_error($conn));
                    while($rowgrades=$query_grades->fetch_assoc())
                    {
                  ?>
                  <tr>
                    <th scope="row"> <?=$rowgrades['ida'];?> </th>
                    <th scope="row"> <?=$rowgrades['studentID'];?> </th>
                    <td> <?=$rowgrades['title'];?>  </td>
                    <td style="font-style: Bold;"> 
                      <button type="button" id="computebtn" class="btn btn-success computebtn" data-bs-toggle="modal" 
                      data-bs-target="#computemodal"> <i class="bi bi-calculator"> </i>
                        <?=$rowgrades['StudName'];?> 
                    </td>
                      </button>
                    <td> <?=$rowgrades['scs'];?> </td>
                    <td>  <button type="button" id="editdeletebtn" class="btn btn-primary editdeletebtn" data-bs-toggle="modal" data-bs-target="#editdeletemodal"><i class="ri-edit-2-fill"></i></button>
                    </td>
                     <!-- <td>  <button type="button" id="editdeletebtn" class="btn btn-success editdeletebtn" data-bs-toggle="modal" data-bs-target="#editdeletemodal"> <i class="bi bi-calculator"></i></button> -->
                    <!-- </td> -->
                  </tr>
                  <?php
                }     
                ?>
                </tbody>
                <tfoot>
                  <tr>
                    <!-- <th ></th> -->
                      <th ></th>
                      <th ></th>
                      <th></th>
                      <th></th>
                      <th></th>  
                      <th></th>               
                  </tr>
                </tfoot>
              </table>
            </div>
              <!-- End Table with stripped rows  -->
            </div>
          </div>

        </div>
      </div>
    </section> 

<!--  -->


<section class="section">
    <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title"> OVERALL SCORES - 1ST TRIMESTER </h5>
                <ul class="nav nav-tabs justify-content-center" id="myTab" role="tablist" width="100%">
                  <li class="nav-item" role="presentation">
                    <button class="nav-link active btn-primary" id="raBInterS-tab" data-bs-toggle="tab" data-bs-target="#raBInterS" type="button" role="tab" aria-controls="raBInterS" aria-selected="true">Bible Interpretation</button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link btn-secondary" id="raCMFS-tab" data-bs-toggle="tab" data-bs-target="#raCMFS" type="button" role="tab" aria-controls="raCMFS" aria-selected="false">Christian Marriage and Family</button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link btn-danger" id="raEPHS-tab" data-bs-toggle="tab" data-bs-target="#raEPHS" type="button" role="tab" aria-controls="raEPHS" aria-selected="false">Ephesians</button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link btn-warning" id="raMES-tab" data-bs-toggle="tab" data-bs-target="#raMES" type="button" role="tab" aria-controls="raMES" aria-selected="false">Ministerial Ethics</button>
                  </li>
                   <li class="nav-item" role="presentation">
                    <button class="nav-link btn-info" id="raPWSSS-tab" data-bs-toggle="tab" data-bs-target="#raPWSSS" type="button" role="tab" aria-controls="raPWSSS" aria-selected="false"> Practical Worship Skills</button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link btn-primary" id="raPSS-tab" data-bs-toggle="tab" data-bs-target="#raPSS" type="button" role="tab" aria-controls="raPSS" aria-selected="false"> Public Speaking </button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link btn-secondary" id="raPULSS-tab" data-bs-toggle="tab" data-bs-target="#raPULSS" type="button" role="tab" aria-controls="raPULSS" aria-selected="false"> Pulpit Speech </button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link btn-danger" id="raTGCS-tab" data-bs-toggle="tab" data-bs-target="#raTGCS" type="button" role="tab" aria-controls="raTGCS" aria-selected="false"> The Great Commission </button>
                  </li>
                   <li class="nav-item" role="presentation">
                    <button class="nav-link btn-warning" id="raMCS-tab" data-bs-toggle="tab" data-bs-target="#raMCS" type="button" role="tab" aria-controls="raMCS" aria-selected="false"> Music Class </button>
                  </li>
                </ul>
                <div class="tab-content" id="myTabContent">
                  <br>
                  <br>
                  <div class="tab-pane fade show active" id="raBInterS" role="tabpanel" aria-labelledby="raBInterS-tab">
                    <div class="table-responsive">
                      <table class="display" id="raBIBLEInterS" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col">TITLE</th>
                             <th scope="col"></th>
                            <th scope="col"> SCORE </th>

                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          // $studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE sj.subjectid='1000'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td> <?=$rowgrades['title'];?>  </td>
                              <td> <?=$rowgrades['StudName'];?>  </td>
                            <td> <?=$rowgrades['scs'];?> </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <!-- <th></th> -->
                              <th></th>
                              <th></th>  
                              <th></th>               
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="raCMFS" role="tabpanel" aria-labelledby="raCMFS-tab">
                    <div class="table-responsive">
                      <table class="display" id="raChristianMFS" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col">TITLE</th>
                             <th scope="col"></th>
                            <th scope="col"> SCORE </th>

                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          // $studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE sj.subjectid='1001'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td> <?=$rowgrades['title'];?>  </td>
                              <td> <?=$rowgrades['StudName'];?>  </td>
                            <td> <?=$rowgrades['scs'];?> </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <!-- <th></th> -->
                              <th></th>
                              <th></th>  
                              <th></th>               
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="raEPHS" role="tabpanel" aria-labelledby="raEPHS-tab">
                    <div class="table-responsive">
                      <table class="display" id="raEphesiansS" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col">TITLE</th>
                             <th scope="col"> </th>
                            <th scope="col"> SCORE </th>

                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          $studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE sj.subjectid='1002'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td> <?=$rowgrades['title'];?>  </td>
                             <td> <?=$rowgrades['StudName'];?>  </td>
                            <td> <?=$rowgrades['scs'];?> </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <th></th>
                              <!-- <th></th> -->
                              <th></th>  
                              <th></th>               
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="raMES" role="tabpanel" aria-labelledby="raMES-tab">
                    <div class="table-responsive">
                      <table class="display" id="raMEthicsS" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col">TITLE</th>
                            <th scope="col"></th>
                            <th scope="col"> SCORE </th>

                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          // $studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE sj.subjectid='1003'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td> <?=$rowgrades['title'];?>  </td>
                             <td> <?=$rowgrades['StudName'];?>  </td>
                            <td> <?=$rowgrades['scs'];?> </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <th></th>
                              <!-- <th></th> -->
                              <th></th>  
                              <th></th>               
                          </tr>
                        </tfoot>
                      </table>
                    </div></div>
                  <div class="tab-pane fade" id="raPWSSS" role="tabpanel" aria-labelledby="raPWSSS-tab">
                    <div class="table-responsive">
                      <table class="display" id="raPracticalSS" width="100%">
                        <thead>
                          <tr>
                            <th scope="col"></th>
                            <th scope="col"></th>
                            <th scope="col">TITLE</th>
                             <th scope="col"></th>
                            <th scope="col"> SCORE </th>
                            <th scope="col"> TOTAL GRADE</th>
                            <th scope="col"> </th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          //$studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE sj.subjectid='1004'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <th scope="row"> <?=$rowgrades['ida'];?> </th>
                            <td> <?=$rowgrades['studentID'];?>  </td>
                            <td> <?=$rowgrades['title'];?>  </td>
                              <td> <span  style="color: red"> <?=$rowgrades['StudName'];?> </span> <button type="button" id="editdeletebtnforRAgrades1st" class="btn btn-primary editdeletebtnforRAgrades1st" data-bs-toggle="modal" data-bs-target="#editdeletemodalforRAscores_1st"><i class="ri-edit-2-fill"></i></button>  </td>
                            <td> <?=$rowgrades['scs'];?> </td>
                            <td> </td>
                            <td> <button type="button" id="editdeletebtnforRAgrades1st" class="btn btn-primary editdeletebtnforRAgrades1st" data-bs-toggle="modal" data-bs-target="#editdeletemodalforRAscores_1st"><i class="ri-edit-2-fill"></i></button>   </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <th></th>
                              <th></th>
                              <th></th>
                              <th></th>  
                              <th></th>               
                               <th></th>
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="raPSS" role="tabpanel" aria-labelledby="raPSS-tab">
                    <div class="table-responsive">
                      <table class="display" id="raPubSpeakingS" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col">TITLE</th>
                             <th scope="col"></th>
                            <th scope="col"> SCORE </th>

                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          //$studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE sj.subjectid='1005'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td> <?=$rowgrades['title'];?>  </td>
                              <td> <?=$rowgrades['StudName'];?>  </td>
                            <td> <?=$rowgrades['scs'];?> </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <th></th>
                              <!-- <th></th> -->
                              <th></th>  
                              <th></th>               
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="raPULSS" role="tabpanel" aria-labelledby="raPULSS-tab">
                    <div class="table-responsive">
                      <table class="display" id="raPULSPEECHS" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col">TITLE</th>
                            <th scope="col"></th>
                            <th scope="col"> SCORE </th>

                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          //$studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE sj.subjectid='1006'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td> <?=$rowgrades['title'];?>  </td>
                              <td> <?=$rowgrades['StudName'];?>  </td>
                            <td> <?=$rowgrades['scs'];?> </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <th></th>
                              <!-- <th></th> -->
                              <th></th>  
                              <th></th>               
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="raTGCS" role="tabpanel" aria-labelledby="raTGCS-tab">
                    <div class="table-responsive">
                      <table class="display" id="raTheGCS" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col">TITLE</th>
                            <th scope="col"></th>
                            <th scope="col"> SCORE </th>

                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          //$studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE sj.subjectid='1007'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td> <?=$rowgrades['title'];?>  </td>
                             <td> <?=$rowgrades['StudName'];?>  </td>
                            <td> <?=$rowgrades['scs'];?> </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <th></th>
                              <!-- <th></th> -->
                              <th></th>  
                              <th></th>               
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="raMCS" role="tabpanel" aria-labelledby="raMCS-tab">
                    <div class="table-responsive">
                      <table class="display" id="raMusiCS" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col">TITLE</th>
                             <th scope="col"></th>
                            <th scope="col"> SCORE </th>

                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          //$studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE sj.subjectid='1008'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td> <?=$rowgrades['title'];?>  </td>
                            <td style="color: red;"> <?=$rowgrades['StudName'];?>  </td>
                            <td> <?=$rowgrades['scs'];?> </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <th></th>
                              <!-- <th></th> -->
                              <th></th>  
                              <th></th>               
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
</section>

<!-- SECOND SEM - GRADE TABLE -->

<section class="section">
    <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title"> OVERALL SCORES - 2ND TRIMESTER </h5>
                <ul class="nav nav-tabs justify-content-center" id="myTab" role="tablist" width="100%">
                  <li class="nav-item" role="presentation">
                    <button class="nav-link active btn-primary" id="raBRASTMS-tab" data-bs-toggle="tab" data-bs-target="#raBRASTMS" type="button" role="tab" aria-controls="raBRASTMS" aria-selected="true">Bible Research and Study Methods</button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link btn-secondary" id="raCMSCS-tab" data-bs-toggle="tab" data-bs-target="#raCMSCS" type="button" role="tab" aria-controls="raCMSCS" aria-selected="false"> Children’s Ministry in Small Churches</button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link btn-danger" id="raCWRS-tab" data-bs-toggle="tab" data-bs-target="#raCWRS" type="button" role="tab" aria-controls="raCWRS" aria-selected="false">Christianity and World Religions	</button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link btn-warning" id="raFLS-tab" data-bs-toggle="tab" data-bs-target="#raFLS" type="button" role="tab" aria-controls="raFLS" aria-selected="false"> Faith Library 2</button>
                  </li>
                   <li class="nav-item" role="presentation">
                    <button class="nav-link btn-info" id="raGSMDS-tab" data-bs-toggle="tab" data-bs-target="#raGSMDS" type="button" role="tab" aria-controls="raGSMDS" aria-selected="false"> God’s Sovereignty & Man’s Dominion</button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link btn-primary" id="raMMLSS-tab" data-bs-toggle="tab" data-bs-target="#raMMLSS" type="button" role="tab" aria-controls="raMMLSS" aria-selected="false"> Making Marriage A Love Story </button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link btn-secondary" id="raRRS-tab" data-bs-toggle="tab" data-bs-target="#raRRS" type="button" role="tab" aria-controls="raRRS" aria-selected="false"> Redemptive Realities </button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link btn-danger" id="raSS-tab" data-bs-toggle="tab" data-bs-target="#raSS" type="button" role="tab" aria-controls="raSS" aria-selected="false"> Spiritology </button>
                  </li>
                   <li class="nav-item" role="presentation">
                    <button class="nav-link btn-warning" id="raSFS-tab" data-bs-toggle="tab" data-bs-target="#raSFS" type="button" role="tab" aria-controls="raSFS" aria-selected="false"> Success Foundation </button>
                  </li>
                   <li class="nav-item" role="presentation">
                    <button class="nav-link btn-info" id="raMC2S-tab" data-bs-toggle="tab" data-bs-target="#raMC2S" type="button" role="tab" aria-controls="raMC2S" aria-selected="false"> Music Class </button>
                  </li>
                </ul>
                <div class="tab-content" id="myTabContent">
                  <br>
                  <br>
                  <div class="tab-pane fade show active" id="raBRASTMS" role="tabpanel" aria-labelledby="raBRASTMS-tab">
                    <div class="table-responsive">
                      <table class="display" id="raBibleRASTMS" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col">TITLE</th>
                             <th scope="col"></th>
                            <th scope="col"> SCORE </th>

                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          // $studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE sj.subjectid='1009'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td> <?=$rowgrades['title'];?>  </td>
                              <td> <?=$rowgrades['StudName'];?>  </td>
                            <td> <?=$rowgrades['scs'];?> </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <!-- <th></th> -->
                              <th></th>
                              <th></th>  
                              <th></th>               
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="raCMSCS" role="tabpanel" aria-labelledby="raCMSCS-tab">
                    <div class="table-responsive">
                      <table class="display" id="raChildrenMinistrySCS" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col">TITLE</th>
                             <th scope="col"></th>
                            <th scope="col"> SCORE </th>

                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          // $studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE sj.subjectid='1010'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td> <?=$rowgrades['title'];?>  </td>
                              <td> <?=$rowgrades['StudName'];?>  </td>
                            <td> <?=$rowgrades['scs'];?> </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <!-- <th></th> -->
                              <th></th>
                              <th></th>  
                              <th></th>               
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="raCWRS" role="tabpanel" aria-labelledby="raCWRS-tab">
                    <div class="table-responsive">
                      <table class="display" id="raChristianityWorldRS" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col">TITLE</th>
                             <th scope="col"> </th>
                            <th scope="col"> SCORE </th>

                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          $studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE sj.subjectid='1011'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td> <?=$rowgrades['title'];?>  </td>
                             <td> <?=$rowgrades['StudName'];?>  </td>
                            <td> <?=$rowgrades['scs'];?> </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <th></th>
                              <!-- <th></th> -->
                              <th></th>  
                              <th></th>               
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="raFLS" role="tabpanel" aria-labelledby="raFLS-tab">
                    <div class="table-responsive">
                      <table class="display" id="raFaithL2S" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col">TITLE</th>
                            <th scope="col"></th>
                            <th scope="col"> SCORE </th>

                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          // $studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE sj.subjectid='1012'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td> <?=$rowgrades['title'];?>  </td>
                             <td> <?=$rowgrades['StudName'];?>  </td>
                            <td> <?=$rowgrades['scs'];?> </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <th></th>
                              <!-- <th></th> -->
                              <th></th>  
                              <th></th>               
                          </tr>
                        </tfoot>
                      </table>
                    </div></div>
                  <div class="tab-pane fade" id="raGSMDS" role="tabpanel" aria-labelledby="raGSMDS-tab">
                    <div class="table-responsive">
                      <table class="display" id="raGodsSMDS" width="100%">
                        <thead>
                          <tr>
                            <th scope="col"></th>
                            <th scope="col"></th>
                            <th scope="col">TITLE</th>
                             <th scope="col"></th>
                            <th scope="col"> SCORE </th>
                            <th scope="col"> TOTAL GRADE</th>
                            <th scope="col"> </th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          //$studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE sj.subjectid='1013'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <th scope="row"> <?=$rowgrades['ida'];?> </th>
                            <td> <?=$rowgrades['studentID'];?>  </td>
                            <td> <?=$rowgrades['title'];?>  </td>
                              <td> <span  style="color: red"> <?=$rowgrades['StudName'];?> </span> <button type="button" id="editdeletebtnforRAgrades1st" class="btn btn-primary editdeletebtnforRAgrades1st" data-bs-toggle="modal" data-bs-target="#editdeletemodalforRAscores_1st"><i class="ri-edit-2-fill"></i></button>  </td>
                            <td> <?=$rowgrades['scs'];?> </td>
                            <td> </td>
                            <td> <button type="button" id="editdeletebtnforRAgrades1st" class="btn btn-primary editdeletebtnforRAgrades1st" data-bs-toggle="modal" data-bs-target="#editdeletemodalforRAscores_1st"><i class="ri-edit-2-fill"></i></button>   </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <th></th>
                              <th></th>
                              <th></th>
                              <th></th>  
                              <th></th>               
                               <th></th>
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="raMMLSS" role="tabpanel" aria-labelledby="raMMLSS-tab">
                    <div class="table-responsive">
                      <table class="display" id="raMakingMLSS" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col">TITLE</th>
                             <th scope="col"></th>
                            <th scope="col"> SCORE </th>

                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          //$studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE sj.subjectid='1014'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td> <?=$rowgrades['title'];?>  </td>
                              <td> <?=$rowgrades['StudName'];?>  </td>
                            <td> <?=$rowgrades['scs'];?> </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <th></th>
                              <!-- <th></th> -->
                              <th></th>  
                              <th></th>               
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="raRRS" role="tabpanel" aria-labelledby="raRRS-tab">
                    <div class="table-responsive">
                      <table class="display" id="raRedemptiveRS" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col">TITLE</th>
                            <th scope="col"></th>
                            <th scope="col"> SCORE </th>

                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          //$studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE sj.subjectid='1015'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td> <?=$rowgrades['title'];?>  </td>
                              <td> <?=$rowgrades['StudName'];?>  </td>
                            <td> <?=$rowgrades['scs'];?> </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <th></th>
                              <!-- <th></th> -->
                              <th></th>  
                              <th></th>               
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="raSS" role="tabpanel" aria-labelledby="raSS-tab">
                    <div class="table-responsive">
                      <table class="display" id="raSpiritologyS" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col">TITLE</th>
                            <th scope="col"></th>
                            <th scope="col"> SCORE </th>

                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          //$studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE sj.subjectid='1016'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td> <?=$rowgrades['title'];?>  </td>
                             <td> <?=$rowgrades['StudName'];?>  </td>
                            <td> <?=$rowgrades['scs'];?> </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <th></th>
                              <!-- <th></th> -->
                              <th></th>  
                              <th></th>               
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="raSFS" role="tabpanel" aria-labelledby="raSFS-tab">
                    <div class="table-responsive">
                      <table class="display" id="raSuccessFS" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col">TITLE</th>
                             <th scope="col"></th>
                            <th scope="col"> SCORE </th>

                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          //$studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE sj.subjectid='1017'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td> <?=$rowgrades['title'];?>  </td>
                            <td style="color: red;"> <?=$rowgrades['StudName'];?>  </td>
                            <td> <?=$rowgrades['scs'];?> </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <th></th>
                              <!-- <th></th> -->
                              <th></th>  
                              <th></th>               
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="raMC2S" role="tabpanel" aria-labelledby="raMC2S-tab">
                    <div class="table-responsive">
                      <table class="display" id="raMusicC2S" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col">TITLE</th>
                            <th scope="col"></th>
                            <th scope="col"> SCORE </th>

                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          //$studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE sj.subjectid='1018'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td> <?=$rowgrades['title'];?>  </td>
                             <td> <?=$rowgrades['StudName'];?>  </td>
                            <td> <?=$rowgrades['scs'];?> </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <th></th>
                              <!-- <th></th> -->
                              <th></th>  
                              <th></th>               
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
</section>


<!-- 3RD SEM - GRADE TABLE -->

<section class="section">
    <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title"> OVERALL SCORES - 3RD TRIMESTER </h5>
                <ul class="nav nav-tabs justify-content-center" id="myTab" role="tablist" width="100%">
                  <li class="nav-item" role="presentation">
                    <button class="nav-link active btn-primary" id="raADS-tab" data-bs-toggle="tab" data-bs-target="#raADS" type="button" role="tab" aria-controls="raADS" aria-selected="true">Angels and Demons</button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link btn-secondary" id="raDMS-tab" data-bs-toggle="tab" data-bs-target="#raDMS" type="button" role="tab" aria-controls="raDMS" aria-selected="false"> Discipleship and Mentoring</button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link btn-warning" id="raFL1S-tab" data-bs-toggle="tab" data-bs-target="#raFL1S" type="button" role="tab" aria-controls="raFL1S" aria-selected="false"> Faith Library 1</button>
                  </li>
                   <li class="nav-item" role="presentation">
                    <button class="nav-link btn-info" id="raFPTS-tab" data-bs-toggle="tab" data-bs-target="#raFPTS" type="button" role="tab" aria-controls="raFPTS" aria-selected="false"> Foundation of Pentecostal Theology</button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link btn-primary" id="raIWMS-tab" data-bs-toggle="tab" data-bs-target="#raIWMS" type="button" role="tab" aria-controls="raIWMS" aria-selected="false"> Intro to World Missions</button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link btn-secondary" id="raLPS-tab" data-bs-toggle="tab" data-bs-target="#raLPS" type="button" role="tab" aria-controls="raLPS" aria-selected="false"> Leadership Principles</button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link btn-danger" id="raPNTPS-tab" data-bs-toggle="tab" data-bs-target="#raPNTPS" type="button" role="tab" aria-controls="raPNTPS" aria-selected="false"> Principles of New Testament Prayers </button>
                  </li>
                   <li class="nav-item" role="presentation">
                    <button class="nav-link btn-warning" id="raSPS-tab" data-bs-toggle="tab" data-bs-target="#raSPS" type="button" role="tab" aria-controls="raSPS" aria-selected="false"> Spiritual Priorities </button>
                  </li>
                   <li class="nav-item" role="presentation">
                    <button class="nav-link btn-info" id="raSAS-tab" data-bs-toggle="tab" data-bs-target="#raSAS" type="button" role="tab" aria-controls="raSAS" aria-selected="false"> Submission and Authority </button>
                  </li>
                   <li class="nav-item" role="presentation">
                    <button class="nav-link btn-info" id="raMC3S-tab" data-bs-toggle="tab" data-bs-target="#raMC3S" type="button" role="tab" aria-controls="raMC3S" aria-selected="false"> Music Class </button>
                  </li>
                </ul>
                <div class="tab-content" id="myTabContent">
                  <br>
                  <br>
                  <div class="tab-pane fade show active" id="raADS" role="tabpanel" aria-labelledby="raADS-tab">
                    <div class="table-responsive">
                      <table class="display" id="raAnglesDS" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col">TITLE</th>
                             <th scope="col"></th>
                            <th scope="col"> SCORE </th>

                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          // $studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE sj.subjectid='1009'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td> <?=$rowgrades['title'];?>  </td>
                              <td> <?=$rowgrades['StudName'];?>  </td>
                            <td> <?=$rowgrades['scs'];?> </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <!-- <th></th> -->
                              <th></th>
                              <th></th>  
                              <th></th>               
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="raDMS" role="tabpanel" aria-labelledby="raDMS-tab">
                    <div class="table-responsive">
                      <table class="display" id="raDiscipleshipMS" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col">TITLE</th>
                             <th scope="col"></th>
                            <th scope="col"> SCORE </th>

                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          // $studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE sj.subjectid='1010'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td> <?=$rowgrades['title'];?>  </td>
                              <td> <?=$rowgrades['StudName'];?>  </td>
                            <td> <?=$rowgrades['scs'];?> </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <!-- <th></th> -->
                              <th></th>
                              <th></th>  
                              <th></th>               
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="raFL1S" role="tabpanel" aria-labelledby="raFL1S-tab">
                    <div class="table-responsive">
                      <table class="display" id="raFaithL1S" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col">TITLE</th>
                            <th scope="col"></th>
                            <th scope="col"> SCORE </th>

                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          // $studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE sj.subjectid='1012'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td> <?=$rowgrades['title'];?>  </td>
                             <td> <?=$rowgrades['StudName'];?>  </td>
                            <td> <?=$rowgrades['scs'];?> </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <th></th>
                              <!-- <th></th> -->
                              <th></th>  
                              <th></th>               
                          </tr>
                        </tfoot>
                      </table>
                    </div></div>
                  <div class="tab-pane fade" id="raFPTS" role="tabpanel" aria-labelledby="raFPTS-tab">
                    <div class="table-responsive">
                      <table class="display" id="raFoundPTS" width="100%">
                        <thead>
                          <tr>
                            <th scope="col"></th>
                            <th scope="col"></th>
                            <th scope="col">TITLE</th>
                             <th scope="col"></th>
                            <th scope="col"> SCORE </th>
                            <th scope="col"> TOTAL GRADE</th>
                            <th scope="col"> </th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          //$studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE sj.subjectid='1013'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <th scope="row"> <?=$rowgrades['ida'];?> </th>
                            <td> <?=$rowgrades['studentID'];?>  </td>
                            <td> <?=$rowgrades['title'];?>  </td>
                              <td> <span  style="color: red"> <?=$rowgrades['StudName'];?> </span> <button type="button" id="editdeletebtnforRAgrades1st" class="btn btn-primary editdeletebtnforRAgrades1st" data-bs-toggle="modal" data-bs-target="#editdeletemodalforRAscores_1st"><i class="ri-edit-2-fill"></i></button>  </td>
                            <td> <?=$rowgrades['scs'];?> </td>
                            <td> </td>
                            <td> <button type="button" id="editdeletebtnforRAgrades1st" class="btn btn-primary editdeletebtnforRAgrades1st" data-bs-toggle="modal" data-bs-target="#editdeletemodalforRAscores_1st"><i class="ri-edit-2-fill"></i></button>   </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <th></th>
                              <th></th>
                              <th></th>
                              <th></th>  
                              <th></th>               
                               <th></th>
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="raIWMS" role="tabpanel" aria-labelledby="raIWMS-tab">
                    <div class="table-responsive">
                      <table class="display" id="raIntroWMS" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col">TITLE</th>
                             <th scope="col"></th>
                            <th scope="col"> SCORE </th>

                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          //$studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE sj.subjectid='1014'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td> <?=$rowgrades['title'];?>  </td>
                              <td> <?=$rowgrades['StudName'];?>  </td>
                            <td> <?=$rowgrades['scs'];?> </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <th></th>
                              <!-- <th></th> -->
                              <th></th>  
                              <th></th>               
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="raLPS" role="tabpanel" aria-labelledby="raLPS-tab">
                    <div class="table-responsive">
                      <table class="display" id="raLeadershipPS" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col">TITLE</th>
                            <th scope="col"></th>
                            <th scope="col"> SCORE </th>

                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          //$studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE sj.subjectid='1015'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td> <?=$rowgrades['title'];?>  </td>
                              <td> <?=$rowgrades['StudName'];?>  </td>
                            <td> <?=$rowgrades['scs'];?> </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <th></th>
                              <!-- <th></th> -->
                              <th></th>  
                              <th></th>               
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="raPNTPS" role="tabpanel" aria-labelledby="raPNTPS-tab">
                    <div class="table-responsive">
                      <table class="display" id="raPrincipleNTPS" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col">TITLE</th>
                            <th scope="col"></th>
                            <th scope="col"> SCORE </th>

                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          //$studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE sj.subjectid='1016'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td> <?=$rowgrades['title'];?>  </td>
                             <td> <?=$rowgrades['StudName'];?>  </td>
                            <td> <?=$rowgrades['scs'];?> </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <th></th>
                              <!-- <th></th> -->
                              <th></th>  
                              <th></th>               
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="raSPS" role="tabpanel" aria-labelledby="raSPS-tab">
                    <div class="table-responsive">
                      <table class="display" id="raSpiritualPS" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col">TITLE</th>
                             <th scope="col"></th>
                            <th scope="col"> SCORE </th>

                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          //$studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE sj.subjectid='1017'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td> <?=$rowgrades['title'];?>  </td>
                            <td style="color: red;"> <?=$rowgrades['StudName'];?>  </td>
                            <td> <?=$rowgrades['scs'];?> </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <th></th>
                              <!-- <th></th> -->
                              <th></th>  
                              <th></th>               
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="raSAS" role="tabpanel" aria-labelledby="raSAS-tab">
                    <div class="table-responsive">
                      <table class="display" id="raSubmissionAS" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col">TITLE</th>
                            <th scope="col"></th>
                            <th scope="col"> SCORE </th>

                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          //$studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE sj.subjectid='1018'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td> <?=$rowgrades['title'];?>  </td>
                             <td> <?=$rowgrades['StudName'];?>  </td>
                            <td> <?=$rowgrades['scs'];?> </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <th></th>
                              <!-- <th></th> -->
                              <th></th>  
                              <th></th>               
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="raMC3S" role="tabpanel" aria-labelledby="raMC3S-tab">
                    <div class="table-responsive">
                      <table class="display" id="raMusicC3S" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col">TITLE</th>
                            <th scope="col"></th>
                            <th scope="col"> SCORE </th>

                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          //$studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE sj.subjectid='1018'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td> <?=$rowgrades['title'];?>  </td>
                             <td> <?=$rowgrades['StudName'];?>  </td>
                            <td> <?=$rowgrades['scs'];?> </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <th></th>
                              <!-- <th></th> -->
                              <th></th>  
                              <th></th>               
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
</section>



<!-- 4th SEM - GRADE TABLE -->

<section class="section">
    <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title"> OVERALL SCORES - 4th TRIMESTER </h5>
                <ul class="nav nav-tabs justify-content-center" id="myTab" role="tablist" width="100%">
                  <li class="nav-item" role="presentation">
                    <button class="nav-link active btn-primary" id="raES-tab" data-bs-toggle="tab" data-bs-target="#raES" type="button" role="tab" aria-controls="raES" aria-selected="true">Eschatology</button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link btn-secondary" id="raCHS-tab" data-bs-toggle="tab" data-bs-target="#raCHS" type="button" role="tab" aria-controls="raCHS" aria-selected="false">Church History</button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link btn-danger" id="raCMS-tab" data-bs-toggle="tab" data-bs-target="#raCMS" type="button" role="tab" aria-controls="raCMS" aria-selected="false">Church Management</button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link btn-warning" id="raBVS-tab" data-bs-toggle="tab" data-bs-target="#raBVS" type="button" role="tab" aria-controls="raBVS" aria-selected="false"> Blood Covenant</button>
                  </li>
                   <li class="nav-item" role="presentation">
                    <button class="nav-link btn-info" id="raOTSS-tab" data-bs-toggle="tab" data-bs-target="#raOTSS" type="button" role="tab" aria-controls="raOTSS" aria-selected="false"> Old Testament Survey</button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link btn-primary" id="raDRS-tab" data-bs-toggle="tab" data-bs-target="#raDRS" type="button" role="tab" aria-controls="raDRS" aria-selected="false"> Doctrine of Righteousness</button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link btn-secondary" id="raSGPS-tab" data-bs-toggle="tab" data-bs-target="#raSGPS" type="button" role="tab" aria-controls="raSGPS" aria-selected="false"> Spiritual Growth Principles </button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link btn-danger" id="raGJS-tab" data-bs-toggle="tab" data-bs-target="#raGJS" type="button" role="tab" aria-controls="raGJS" aria-selected="false"> Gospel of John </button>
                  </li>
                   <li class="nav-item" role="presentation">
                    <button class="nav-link btn-warning" id="raLTS-tab" data-bs-toggle="tab" data-bs-target="#raLTS" type="button" role="tab" aria-controls="raLTS" aria-selected="false"> Leadership and Teamwork </button>
                  </li>
                </ul>
                <div class="tab-content" id="myTabContent">
                  <br>
                  <br>
                  <div class="tab-pane fade show active" id="raES" role="tabpanel" aria-labelledby="raES-tab">
                    <div class="table-responsive">
                      <table class="display" id="raEschaS" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col">TITLE</th>
                             <th scope="col"></th>
                            <th scope="col"> SCORE </th>

                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          // $studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE sj.subjectid='1009'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td> <?=$rowgrades['title'];?>  </td>
                              <td> <?=$rowgrades['StudName'];?>  </td>
                            <td> <?=$rowgrades['scs'];?> </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <!-- <th></th> -->
                              <th></th>
                              <th></th>  
                              <th></th>               
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="raCHS" role="tabpanel" aria-labelledby="raCHS-tab">
                    <div class="table-responsive">
                      <table class="display" id="raCurchHS" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col">TITLE</th>
                             <th scope="col"></th>
                            <th scope="col"> SCORE </th>

                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          // $studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE sj.subjectid='1010'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td> <?=$rowgrades['title'];?>  </td>
                              <td> <?=$rowgrades['StudName'];?>  </td>
                            <td> <?=$rowgrades['scs'];?> </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <!-- <th></th> -->
                              <th></th>
                              <th></th>  
                              <th></th>               
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="raCMS" role="tabpanel" aria-labelledby="raCMS-tab">
                    <div class="table-responsive">
                      <table class="display" id="raChurchMngtS" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col">TITLE</th>
                             <th scope="col"> </th>
                            <th scope="col"> SCORE </th>

                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          $studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE sj.subjectid='1011'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td> <?=$rowgrades['title'];?>  </td>
                             <td> <?=$rowgrades['StudName'];?>  </td>
                            <td> <?=$rowgrades['scs'];?> </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <th></th>
                              <!-- <th></th> -->
                              <th></th>  
                              <th></th>               
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="raBVS" role="tabpanel" aria-labelledby="raBVS-tab">
                    <div class="table-responsive">
                      <table class="display" id="raBloodVS" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col">TITLE</th>
                            <th scope="col"></th>
                            <th scope="col"> SCORE </th>

                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          // $studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE sj.subjectid='1012'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td> <?=$rowgrades['title'];?>  </td>
                             <td> <?=$rowgrades['StudName'];?>  </td>
                            <td> <?=$rowgrades['scs'];?> </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <th></th>
                              <!-- <th></th> -->
                              <th></th>  
                              <th></th>               
                          </tr>
                        </tfoot>
                      </table>
                    </div></div>
                  <div class="tab-pane fade" id="raOTSS" role="tabpanel" aria-labelledby="raOTSS-tab">
                    <div class="table-responsive">
                      <table class="display" id="raOldTSS" width="100%">
                        <thead>
                          <tr>
                            <th scope="col"></th>
                            <th scope="col"></th>
                            <th scope="col">TITLE</th>
                             <th scope="col"></th>
                            <th scope="col"> SCORE </th>
                            <th scope="col"> TOTAL GRADE</th>
                            <th scope="col"> </th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          //$studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE sj.subjectid='1013'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <th scope="row"> <?=$rowgrades['ida'];?> </th>
                            <td> <?=$rowgrades['studentID'];?>  </td>
                            <td> <?=$rowgrades['title'];?>  </td>
                              <td> <span  style="color: red"> <?=$rowgrades['StudName'];?> </span> <button type="button" id="editdeletebtnforRAgrades1st" class="btn btn-primary editdeletebtnforRAgrades1st" data-bs-toggle="modal" data-bs-target="#editdeletemodalforRAscores_1st"><i class="ri-edit-2-fill"></i></button>  </td>
                            <td> <?=$rowgrades['scs'];?> </td>
                            <td> </td>
                            <td> <button type="button" id="editdeletebtnforRAgrades1st" class="btn btn-primary editdeletebtnforRAgrades1st" data-bs-toggle="modal" data-bs-target="#editdeletemodalforRAscores_1st"><i class="ri-edit-2-fill"></i></button>   </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <th></th>
                              <th></th>
                              <th></th>
                              <th></th>  
                              <th></th>               
                               <th></th>
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="raDRS" role="tabpanel" aria-labelledby="raDRS-tab">
                    <div class="table-responsive">
                      <table class="display" id="raDoctrineRS" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col">TITLE</th>
                             <th scope="col"></th>
                            <th scope="col"> SCORE </th>

                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          //$studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE sj.subjectid='1014'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td> <?=$rowgrades['title'];?>  </td>
                              <td> <?=$rowgrades['StudName'];?>  </td>
                            <td> <?=$rowgrades['scs'];?> </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <th></th>
                              <!-- <th></th> -->
                              <th></th>  
                              <th></th>               
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="raSGPS" role="tabpanel" aria-labelledby="raSGPS-tab">
                    <div class="table-responsive">
                      <table class="display" id="raSpiritualGPS" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col">TITLE</th>
                            <th scope="col"></th>
                            <th scope="col"> SCORE </th>

                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          //$studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE sj.subjectid='1015'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td> <?=$rowgrades['title'];?>  </td>
                              <td> <?=$rowgrades['StudName'];?>  </td>
                            <td> <?=$rowgrades['scs'];?> </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <th></th>
                              <!-- <th></th> -->
                              <th></th>  
                              <th></th>               
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="raGJS" role="tabpanel" aria-labelledby="raGJS-tab">
                    <div class="table-responsive">
                      <table class="display" id="raGospelJS" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col">TITLE</th>
                            <th scope="col"></th>
                            <th scope="col"> SCORE </th>

                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          //$studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE sj.subjectid='1016'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td> <?=$rowgrades['title'];?>  </td>
                             <td> <?=$rowgrades['StudName'];?>  </td>
                            <td> <?=$rowgrades['scs'];?> </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <th></th>
                              <!-- <th></th> -->
                              <th></th>  
                              <th></th>               
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="raLTS" role="tabpanel" aria-labelledby="raLTS-tab">
                    <div class="table-responsive">
                      <table class="display" id="raLeadershipTS" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col">TITLE</th>
                             <th scope="col"></th>
                            <th scope="col"> SCORE </th>

                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          //$studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE sj.subjectid='1017'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td> <?=$rowgrades['title'];?>  </td>
                            <td style="color: red;"> <?=$rowgrades['StudName'];?>  </td>
                            <td> <?=$rowgrades['scs'];?> </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <th></th>
                              <!-- <th></th> -->
                              <th></th>  
                              <th></th>               
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
</section>


<!-- 5TH SEM - GRADE TABLE -->

<section class="section">
    <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title"> OVERALL SCORES - 5TH TRIMESTER </h5>
                <ul class="nav nav-tabs justify-content-center" id="myTab" role="tablist" width="100%">
                  <li class="nav-item" role="presentation">
                    <button class="nav-link active btn-primary" id="raLHS-tab" data-bs-toggle="tab" data-bs-target="#raLHS" type="button" role="tab" aria-controls="raLHS" aria-selected="true">Life of Honor</button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link btn-secondary" id="raHBS-tab" data-bs-toggle="tab" data-bs-target="#raHBS" type="button" role="tab" aria-controls="raHBS" aria-selected="false"> History of the Bible</button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link btn-warning" id="raDCS-tab" data-bs-toggle="tab" data-bs-target="#raDCS" type="button" role="tab" aria-controls="raDCS" aria-selected="false"> Doctrine of Christ</button>
                  </li>
                   <li class="nav-item" role="presentation">
                    <button class="nav-link btn-info" id="raCAS-tab" data-bs-toggle="tab" data-bs-target="#raCAS" type="button" role="tab" aria-controls="raCAS" aria-selected="false"> Church Administration</button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link btn-primary" id="raMHSS-tab" data-bs-toggle="tab" data-bs-target="#raMHSS" type="button" role="tab" aria-controls="raMHSS" aria-selected="false"> Ministry of the Holy Spirit</button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link btn-secondary" id="raTGS-tab" data-bs-toggle="tab" data-bs-target="#raTGS" type="button" role="tab" aria-controls="raTGS" aria-selected="false"> The Gospels</button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link btn-danger" id="raABS-tab" data-bs-toggle="tab" data-bs-target="#raABS" type="button" role="tab" aria-controls="raABS" aria-selected="false"> Authority of the Believer</button>
                  </li>
                   <li class="nav-item" role="presentation">
                    <button class="nav-link btn-warning" id="raUGS-tab" data-bs-toggle="tab" data-bs-target="#raUGS" type="button" role="tab" aria-controls="raUGS" aria-selected="false"> Understanding Grace</button>
                  </li>
                   <li class="nav-item" role="presentation">
                    <button class="nav-link btn-info" id="raCsMS-tab" data-bs-toggle="tab" data-bs-target="#raCsMS" type="button" role="tab" aria-controls="raCsMS" aria-selected="false"> Children’s Ministry  </button>
                  </li>
                </ul>
                <div class="tab-content" id="myTabContent">
                  <br>
                  <br>
                  <div class="tab-pane fade show active" id="raLHS" role="tabpanel" aria-labelledby="raLHS-tab">
                    <div class="table-responsive">
                      <table class="display" id="raLifeHS" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col">TITLE</th>
                             <th scope="col"></th>
                            <th scope="col"> SCORE </th>

                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          // $studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE sj.subjectid='1009'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td> <?=$rowgrades['title'];?>  </td>
                              <td> <?=$rowgrades['StudName'];?>  </td>
                            <td> <?=$rowgrades['scs'];?> </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <!-- <th></th> -->
                              <th></th>
                              <th></th>  
                              <th></th>               
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="raHBS" role="tabpanel" aria-labelledby="raHBS-tab">
                    <div class="table-responsive">
                      <table class="display" id="raHistoryBS" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col">TITLE</th>
                             <th scope="col"></th>
                            <th scope="col"> SCORE </th>

                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          // $studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE sj.subjectid='1010'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td> <?=$rowgrades['title'];?>  </td>
                              <td> <?=$rowgrades['StudName'];?>  </td>
                            <td> <?=$rowgrades['scs'];?> </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <!-- <th></th> -->
                              <th></th>
                              <th></th>  
                              <th></th>               
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="raDCS" role="tabpanel" aria-labelledby="raDCS-tab">
                    <div class="table-responsive">
                      <table class="display" id="raDoctrineCS" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col">TITLE</th>
                            <th scope="col"></th>
                            <th scope="col"> SCORE </th>

                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          // $studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE sj.subjectid='1012'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td> <?=$rowgrades['title'];?>  </td>
                             <td> <?=$rowgrades['StudName'];?>  </td>
                            <td> <?=$rowgrades['scs'];?> </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <th></th>
                              <!-- <th></th> -->
                              <th></th>  
                              <th></th>               
                          </tr>
                        </tfoot>
                      </table>
                    </div></div>
                  <div class="tab-pane fade" id="raCAS" role="tabpanel" aria-labelledby="raCAS-tab">
                    <div class="table-responsive">
                      <table class="display" id="raChurchAdS" width="100%">
                        <thead>
                          <tr>
                            <th scope="col"></th>
                            <th scope="col"></th>
                            <th scope="col">TITLE</th>
                             <th scope="col"></th>
                            <th scope="col"> SCORE </th>
                            <th scope="col"> TOTAL GRADE</th>
                            <th scope="col"> </th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          //$studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE sj.subjectid='1013'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <th scope="row"> <?=$rowgrades['ida'];?> </th>
                            <td> <?=$rowgrades['studentID'];?>  </td>
                            <td> <?=$rowgrades['title'];?>  </td>
                              <td> <span  style="color: red"> <?=$rowgrades['StudName'];?> </span> <button type="button" id="editdeletebtnforRAgrades1st" class="btn btn-primary editdeletebtnforRAgrades1st" data-bs-toggle="modal" data-bs-target="#editdeletemodalforRAscores_1st"><i class="ri-edit-2-fill"></i></button>  </td>
                            <td> <?=$rowgrades['scs'];?> </td>
                            <td> </td>
                            <td> <button type="button" id="editdeletebtnforRAgrades1st" class="btn btn-primary editdeletebtnforRAgrades1st" data-bs-toggle="modal" data-bs-target="#editdeletemodalforRAscores_1st"><i class="ri-edit-2-fill"></i></button>   </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <th></th>
                              <th></th>
                              <th></th>
                              <th></th>  
                              <th></th>               
                               <th></th>
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="raMHSS" role="tabpanel" aria-labelledby="raMHSS-tab">
                    <div class="table-responsive">
                      <table class="display" id="raMinstryHSS" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col">TITLE</th>
                             <th scope="col"></th>
                            <th scope="col"> SCORE </th>

                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          //$studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE sj.subjectid='1014'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td> <?=$rowgrades['title'];?>  </td>
                              <td> <?=$rowgrades['StudName'];?>  </td>
                            <td> <?=$rowgrades['scs'];?> </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <th></th>
                              <!-- <th></th> -->
                              <th></th>  
                              <th></th>               
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="raTGS" role="tabpanel" aria-labelledby="raTGS-tab">
                    <div class="table-responsive">
                      <table class="display" id="raTheGospelS" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col">TITLE</th>
                            <th scope="col"></th>
                            <th scope="col"> SCORE </th>

                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          //$studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE sj.subjectid='1015'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td> <?=$rowgrades['title'];?>  </td>
                              <td> <?=$rowgrades['StudName'];?>  </td>
                            <td> <?=$rowgrades['scs'];?> </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <th></th>
                              <!-- <th></th> -->
                              <th></th>  
                              <th></th>               
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="raABS" role="tabpanel" aria-labelledby="raABS-tab">
                    <div class="table-responsive">
                      <table class="display" id="raAuthBS" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col">TITLE</th>
                            <th scope="col"></th>
                            <th scope="col"> SCORE </th>

                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          //$studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE sj.subjectid='1016'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td> <?=$rowgrades['title'];?>  </td>
                             <td> <?=$rowgrades['StudName'];?>  </td>
                            <td> <?=$rowgrades['scs'];?> </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <th></th>
                              <!-- <th></th> -->
                              <th></th>  
                              <th></th>               
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="raUGS" role="tabpanel" aria-labelledby="raUGS-tab">
                    <div class="table-responsive">
                      <table class="display" id="raUnderstandingGS" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col">TITLE</th>
                             <th scope="col"></th>
                            <th scope="col"> SCORE </th>

                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          //$studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE sj.subjectid='1017'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td> <?=$rowgrades['title'];?>  </td>
                            <td style="color: red;"> <?=$rowgrades['StudName'];?>  </td>
                            <td> <?=$rowgrades['scs'];?> </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <th></th>
                              <!-- <th></th> -->
                              <th></th>  
                              <th></th>               
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="raCsMS" role="tabpanel" aria-labelledby="raCsMS-tab">
                    <div class="table-responsive">
                      <table class="display" id="raChildrensMS" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col">TITLE</th>
                            <th scope="col"></th>
                            <th scope="col"> SCORE </th>

                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          //$studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE sj.subjectid='1018'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td> <?=$rowgrades['title'];?>  </td>
                             <td> <?=$rowgrades['StudName'];?>  </td>
                            <td> <?=$rowgrades['scs'];?> </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <th></th>
                              <!-- <th></th> -->
                              <th></th>  
                              <th></th>               
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
</section>



<!-- 6th SEM - GRADE TABLE -->

<section class="section">
    <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title"> OVERALL SCORES -  6TH TRIMESTER </h5>
                <ul class="nav nav-tabs justify-content-center" id="myTab" role="tablist" width="100%">
                  <li class="nav-item" role="presentation">
                    <button class="nav-link active btn-primary" id="raDHS-tab" data-bs-toggle="tab" data-bs-target="#raDHS" type="button" role="tab" aria-controls="raDHS" aria-selected="true">Divine Healing</button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link btn-secondary" id="raBPS-tab" data-bs-toggle="tab" data-bs-target="#raBPS" type="button" role="tab" aria-controls="raHBS" aria-selected="false"> Biblical Prosperity</button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link btn-warning" id="raNTSS-tab" data-bs-toggle="tab" data-bs-target="#raNTSS" type="button" role="tab" aria-controls="raNTSS" aria-selected="false"> New Testament Survey</button>
                  </li>
                   <li class="nav-item" role="presentation">
                    <button class="nav-link btn-info" id="raOPFS-tab" data-bs-toggle="tab" data-bs-target="#raOPFS" type="button" role="tab" aria-controls="raOPFS" aria-selected="false"> Old Testament People of Faith </button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link btn-primary" id="raBMS-tab" data-bs-toggle="tab" data-bs-target="#raBMS" type="button" role="tab" aria-controls="raBMS" aria-selected="false"> Business in Ministry</button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link btn-secondary" id="raMGS-tab" data-bs-toggle="tab" data-bs-target="#raMGS" type="button" role="tab" aria-controls="raMGS" aria-selected="false"> Ministry Gifts</button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link btn-danger" id="raSMS-tab" data-bs-toggle="tab" data-bs-target="#raSMS" type="button" role="tab" aria-controls="raSMS" aria-selected="false">Supportive Ministry</button>
                  </li>
                   <li class="nav-item" role="presentation">
                    <button class="nav-link btn-warning" id="raCYMS-tab" data-bs-toggle="tab" data-bs-target="#raCYMS" type="button" role="tab" aria-controls="raCYMS" aria-selected="false">Children and Youth Ministry </button>
                  </li>
                </ul>
                <div class="tab-content" id="myTabContent">
                  <br>
                  <br>
                  <div class="tab-pane fade show active" id="raDHS" role="tabpanel" aria-labelledby="raDHS-tab">
                    <div class="table-responsive">
                      <table class="display" id="raDivineHS" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col">TITLE</th>
                             <th scope="col"></th>
                            <th scope="col"> SCORE </th>

                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          // $studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE sj.subjectid='1009'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td> <?=$rowgrades['title'];?>  </td>
                              <td> <?=$rowgrades['StudName'];?>  </td>
                            <td> <?=$rowgrades['scs'];?> </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <!-- <th></th> -->
                              <th></th>
                              <th></th>  
                              <th></th>               
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="raBPS" role="tabpanel" aria-labelledby="raBPS-tab">
                    <div class="table-responsive">
                      <table class="display" id="raBibleProsPS" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col">TITLE</th>
                             <th scope="col"></th>
                            <th scope="col"> SCORE </th>

                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          // $studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE sj.subjectid='1010'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td> <?=$rowgrades['title'];?>  </td>
                              <td> <?=$rowgrades['StudName'];?>  </td>
                            <td> <?=$rowgrades['scs'];?> </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <!-- <th></th> -->
                              <th></th>
                              <th></th>  
                              <th></th>               
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="raNTSS" role="tabpanel" aria-labelledby="raNTSS-tab">
                    <div class="table-responsive">
                      <table class="display" id="raNewTSS" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col">TITLE</th>
                            <th scope="col"></th>
                            <th scope="col"> SCORE </th>

                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          // $studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE sj.subjectid='1012'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td> <?=$rowgrades['title'];?>  </td>
                             <td> <?=$rowgrades['StudName'];?>  </td>
                            <td> <?=$rowgrades['scs'];?> </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <th></th>
                              <!-- <th></th> -->
                              <th></th>  
                              <th></th>               
                          </tr>
                        </tfoot>
                      </table>
                    </div></div>
                  <div class="tab-pane fade" id="raOPFS" role="tabpanel" aria-labelledby="raOPFS-tab">
                    <div class="table-responsive">
                      <table class="display" id="raOldPepFS" width="100%">
                        <thead>
                          <tr>
                            <th scope="col"></th>
                            <th scope="col"></th>
                            <th scope="col">TITLE</th>
                             <th scope="col"></th>
                            <th scope="col"> SCORE </th>
                            <th scope="col"> TOTAL GRADE</th>
                            <th scope="col"> </th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          //$studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE sj.subjectid='1013'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <th scope="row"> <?=$rowgrades['ida'];?> </th>
                            <td> <?=$rowgrades['studentID'];?>  </td>
                            <td> <?=$rowgrades['title'];?>  </td>
                              <td> <span  style="color: red"> <?=$rowgrades['StudName'];?> </span> <button type="button" id="editdeletebtnforRAgrades1st" class="btn btn-primary editdeletebtnforRAgrades1st" data-bs-toggle="modal" data-bs-target="#editdeletemodalforRAscores_1st"><i class="ri-edit-2-fill"></i></button>  </td>
                            <td> <?=$rowgrades['scs'];?> </td>
                            <td> </td>
                            <td> <button type="button" id="editdeletebtnforRAgrades1st" class="btn btn-primary editdeletebtnforRAgrades1st" data-bs-toggle="modal" data-bs-target="#editdeletemodalforRAscores_1st"><i class="ri-edit-2-fill"></i></button>   </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <th></th>
                              <th></th>
                              <th></th>
                              <th></th>  
                              <th></th>               
                               <th></th>
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="raBMS" role="tabpanel" aria-labelledby="raBMS-tab">
                    <div class="table-responsive">
                      <table class="display" id="raBibleMinS" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col">TITLE</th>
                             <th scope="col"></th>
                            <th scope="col"> SCORE </th>

                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          //$studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE sj.subjectid='1014'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td> <?=$rowgrades['title'];?>  </td>
                              <td> <?=$rowgrades['StudName'];?>  </td>
                            <td> <?=$rowgrades['scs'];?> </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <th></th>
                              <!-- <th></th> -->
                              <th></th>  
                              <th></th>               
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="raMGS" role="tabpanel" aria-labelledby="raMGS-tab">
                    <div class="table-responsive">
                      <table class="display" id="raMinistryGS" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col">TITLE</th>
                            <th scope="col"></th>
                            <th scope="col"> SCORE </th>

                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          //$studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE sj.subjectid='1015'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td> <?=$rowgrades['title'];?>  </td>
                              <td> <?=$rowgrades['StudName'];?>  </td>
                            <td> <?=$rowgrades['scs'];?> </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <th></th>
                              <!-- <th></th> -->
                              <th></th>  
                              <th></th>               
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="raSMS" role="tabpanel" aria-labelledby="raSMS-tab">
                    <div class="table-responsive">
                      <table class="display" id="raSupportiveMS" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col">TITLE</th>
                            <th scope="col"></th>
                            <th scope="col"> SCORE </th>

                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          //$studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE sj.subjectid='1016'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td> <?=$rowgrades['title'];?>  </td>
                             <td> <?=$rowgrades['StudName'];?>  </td>
                            <td> <?=$rowgrades['scs'];?> </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <th></th>
                              <!-- <th></th> -->
                              <th></th>  
                              <th></th>               
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="raCYMS" role="tabpanel" aria-labelledby="raCYMS-tab">
                    <div class="table-responsive">
                      <table class="display" id="raChildrenYouthMS" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col">TITLE</th>
                             <th scope="col"></th>
                            <th scope="col"> SCORE </th>

                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          //$studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE sj.subjectid='1017'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td> <?=$rowgrades['title'];?>  </td>
                            <td style="color: red;"> <?=$rowgrades['StudName'];?>  </td>
                            <td> <?=$rowgrades['scs'];?> </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <th></th>
                              <!-- <th></th> -->
                              <th></th>  
                              <th></th>               
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
</section>

  <?php } ?>

<?php
if($_SESSION['designation']=='RS')
{
?>

<section class="section">
    <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title"> 1ST TRIMESTER </h5>
                <ul class="nav nav-tabs justify-content-center" id="myTab" role="tablist" width="100%">
                  <li class="nav-item" role="presentation">
                    <button class="nav-link active btn-primary" id="BI-tab" data-bs-toggle="tab" data-bs-target="#BI" type="button" role="tab" aria-controls="BI" aria-selected="true">Bible Interpretation</button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link btn-secondary" id="CMF-tab" data-bs-toggle="tab" data-bs-target="#CMF" type="button" role="tab" aria-controls="CMF" aria-selected="false">Christian Marriage and Family</button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link btn-danger" id="EPH-tab" data-bs-toggle="tab" data-bs-target="#EPH" type="button" role="tab" aria-controls="EPH" aria-selected="false">Ephesians</button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link btn-warning" id="ME-tab" data-bs-toggle="tab" data-bs-target="#ME" type="button" role="tab" aria-controls="ME" aria-selected="false">Ministerial Ethics</button>
                  </li>
                   <li class="nav-item" role="presentation">
                    <button class="nav-link btn-info" id="PWS-tab" data-bs-toggle="tab" data-bs-target="#PWS" type="button" role="tab" aria-controls="PWS" aria-selected="false"> Practical Worship Skills</button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link btn-primary" id="PWS-tab" data-bs-toggle="tab" data-bs-target="#PS" type="button" role="tab" aria-controls="PWS" aria-selected="false"> Public Speaking </button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link btn-secondary" id="PULS-tab" data-bs-toggle="tab" data-bs-target="#PULS" type="button" role="tab" aria-controls="PULS" aria-selected="false"> Pulpit Speech </button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link btn-danger" id="TGC-tab" data-bs-toggle="tab" data-bs-target="#TGC" type="button" role="tab" aria-controls="TGC" aria-selected="false"> The Great Commission </button>
                  </li>
                   <li class="nav-item" role="presentation">
                    <button class="nav-link btn-warning" id="MC-tab" data-bs-toggle="tab" data-bs-target="#MC" type="button" role="tab" aria-controls="MC" aria-selected="false"> Music Class </button>
                  </li>
                </ul>
                <div class="tab-content" id="myTabContent">
                  <br>
                  <br>
                  <div class="tab-pane fade show active" id="BI" role="tabpanel" aria-labelledby="BI-tab">
                    <div class="table-responsive">
                      <table class="display" id="BIBLE" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <th scope="col">SUBJECT</th>
                            <th scope="col">TITLE</th>
                            <th scope="col"> SCORE </th>

                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          $studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE g.studentID='$studID' and sj.subjectid='1000'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <th scope="row"> <?=$rowgrades['subjtitle'];?> </th>
                            <td> <?=$rowgrades['title'];?>  </td>
                             
                            <td> <?=$rowgrades['scs'];?> </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <th></th>
                              <!-- <th></th> -->
                              <th></th>  
                              <th></th>               
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="CMF" role="tabpanel" aria-labelledby="CMF-tab">
                    <div class="table-responsive">
                      <table class="display" id="ChristianMF" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <th scope="col">SUBJECT</th>
                            <th scope="col">TITLE</th>
                            <th scope="col"> SCORE </th>

                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          $studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE g.studentID='$studID' and sj.subjectid='1001'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <th scope="row"> <?=$rowgrades['subjtitle'];?> </th>
                            <td> <?=$rowgrades['title'];?>  </td>
                             
                            <td> <?=$rowgrades['scs'];?> </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <th></th>
                              <!-- <th></th> -->
                              <th></th>  
                              <th></th>               
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="EPH" role="tabpanel" aria-labelledby="EPH-tab">
                    <div class="table-responsive">
                      <table class="display" id="Ephesians" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <th scope="col">SUBJECT</th>
                            <th scope="col">TITLE</th>
                            <th scope="col"> SCORE </th>

                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          $studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE g.studentID='$studID' and sj.subjectid='1002'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <th scope="row"> <?=$rowgrades['subjtitle'];?> </th>
                            <td> <?=$rowgrades['title'];?>  </td>
                             
                            <td> <?=$rowgrades['scs'];?> </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <th></th>
                              <!-- <th></th> -->
                              <th></th>  
                              <th></th>               
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="ME" role="tabpanel" aria-labelledby="ME-tab">
                    <div class="table-responsive">
                      <table class="display" id="MEthics" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <th scope="col">SUBJECT</th>
                            <th scope="col">TITLE</th>
                            <th scope="col"> SCORE </th>

                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          $studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE g.studentID='$studID' and sj.subjectid='1003'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <th scope="row"> <?=$rowgrades['subjtitle'];?> </th>
                            <td> <?=$rowgrades['title'];?>  </td>
                             
                            <td> <?=$rowgrades['scs'];?> </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <th></th>
                              <!-- <th></th> -->
                              <th></th>  
                              <th></th>               
                          </tr>
                        </tfoot>
                      </table>
                    </div></div>
                  <div class="tab-pane fade" id="PWS" role="tabpanel" aria-labelledby="PWS-tab">
                    <div class="table-responsive">
                      <table class="display" id="Practical" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <th scope="col">SUBJECT</th>
                            <th scope="col">TITLE</th>
                            <th scope="col"> SCORE </th>

                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          $studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE g.studentID='$studID' and sj.subjectid='1004'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <th scope="row"> <?=$rowgrades['subjtitle'];?> </th>
                            <td> <?=$rowgrades['title'];?>  </td>
                             
                            <td> <?=$rowgrades['scs'];?> </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <th></th>
                              <!-- <th></th> -->
                              <th></th>  
                              <th></th>               
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="PS" role="tabpanel" aria-labelledby="PS-tab">
                    <div class="table-responsive">
                      <table class="display" id="PubSpeaking" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <th scope="col">SUBJECT</th>
                            <th scope="col">TITLE</th>
                            <th scope="col"> SCORE </th>

                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          $studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE g.studentID='$studID' and sj.subjectid='1005'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <th scope="row"> <?=$rowgrades['subjtitle'];?> </th>
                            <td> <?=$rowgrades['title'];?>  </td>
                             
                            <td> <?=$rowgrades['scs'];?> </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <th></th>
                              <!-- <th></th> -->
                              <th></th>  
                              <th></th>               
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="PULS" role="tabpanel" aria-labelledby="PULS-tab">
                    <div class="table-responsive">
                      <table class="display" id="PULSPEECH" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <th scope="col">SUBJECT</th>
                            <th scope="col">TITLE</th>
                            <th scope="col"> SCORE </th>

                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          $studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE g.studentID='$studID' and sj.subjectid='1006'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <th scope="row"> <?=$rowgrades['subjtitle'];?> </th>
                            <td> <?=$rowgrades['title'];?>  </td>
                             
                            <td> <?=$rowgrades['scs'];?> </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <th></th>
                              <!-- <th></th> -->
                              <th></th>  
                              <th></th>               
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="TGC" role="tabpanel" aria-labelledby="TGC-tab"><div class="table-responsive">
                      <table class="display" id="TheGC" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <th scope="col">SUBJECT</th>
                            <th scope="col">TITLE</th>
                            <th scope="col"> SCORE </th>

                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          $studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE g.studentID='$studID' and sj.subjectid='1007'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <th scope="row"> <?=$rowgrades['subjtitle'];?> </th>
                            <td> <?=$rowgrades['title'];?>  </td>
                             
                            <td> <?=$rowgrades['scs'];?> </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <th></th>
                              <!-- <th></th> -->
                              <th></th>  
                              <th></th>               
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="MC" role="tabpanel" aria-labelledby="MC-tab">
                    <div class="table-responsive">
                      <table class="display" id="MusiC" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <th scope="col">SUBJECT</th>
                            <th scope="col">TITLE</th>
                            <th scope="col"> SCORE </th>

                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          $studID=$_SESSION['userID'];
                          
                          $grades ="SELECT g.id as ida,g.studentID,g.score as scs,ass.title,CONCAT(lg.username ,' - ',st.Firstname,' ',st.MI,'. ',st.lastname) AS StudName,sj.title as subjtitle,sj.subjectid  FROM `tbl_grades` g
                            INNER JOIN tbl_assessment as ass on g.titleID=ass.titleID  
                            INNER JOIN tbl_student as st on g.studentID=st.sID
                            INNER JOIN tbl_subjects sj on ass.instructor=sj.instructors
                            INNER JOIN tbl_login as lg on st.sID = lg.userID
                            WHERE g.studentID='$studID' and sj.subjectid='1008'";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <th scope="row"> <?=$rowgrades['subjtitle'];?> </th>
                            <td> <?=$rowgrades['title'];?>  </td>
                             
                            <td> <?=$rowgrades['scs'];?> </td>
                            
                          </tr>
                          <?php
                        }     
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                              <th></th>
                              <!-- <th></th> -->
                              <th></th>  
                              <th></th>               
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
</section>




  <?php } ?>

</main><!-- End #main -->


<!-- Modal  -->
<div class="modal fade " id="grademodal"  tabindex="-1" role="dialog" 
  aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalCenterTitle"> SCORE </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action='addscore.php' method='POST'>
        <div class="modal-body">
          <div class="row mb-3">
            <label for="inputText" class="col-sm-4 col-form-label"> STUDENT ID </label>
            <div class="col-sm-8">
              <input type="text" name="sID" id="sID" class="form-control" readonly>
            </div>
          </div> 
          <div class="row mb-3">
            <label for="inputText" class="col-sm-4 col-form-label"> LASTNAME </label>
            <div class="col-sm-8">
              <input type="text" name="lastname" id="lastname" class="form-control" readonly>
            </div>
          </div> 

          
          <div class="row mb-3">
            <label for="inputText" class="col-sm-4 col-form-label"> TITLE </label>
              <?php
              $inst =$_SESSION['userID'];

              $title = "SELECT * FROM tbl_assessment WHERE instructor='$inst'";

              $query_title = mysqli_query($conn,$title) or die (mysqli_error($conn));
              ?>
                      <div class="col-sm-8">
                        <select id="titleID" name="titleID" class="form-select" onchange="selectregionID(this);" required>
                          <option selected> </option>
                          <?php 
                            if($query_title)
                              {
                                $selecttitle = "";
                                foreach($query_title as $tit)
                                {
                                  $selecttitle .= "<option value=".$tit['titleID']."> " .($tit['title']). " </option>";
                                }
                                  echo $selecttitle;
                              }
                              
                            ?>
                        </select>
                      </div>
            </div>
        <div class="row mb-3">
          <label for="inputText" class="col-sm-4 col-form-label"> SCORE </label>
          <div class="col-sm-8">
            <input type="text" name="score" id="score" class="form-control" required>
          </div>
        </div> 
    </div>
      <div class='modal-footer'>
        <button type='button' class='btn btn-secondary' data-dismiss='modal'> CLOSE </button>
        <button type='submit' name='addscore' class='btn btn-primary'> SUBMIT </button>
      </div>
    </form>
  </div>
</div>
</div>



<!-- RA Modal  -->
<div class="modal fade " id="editdeletemodalforRAscores_1st"  tabindex="-1" role="dialog" 
  aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalCenterTitle"> SCORE </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action='editdelete_grade.php' method='POST'>
        <div class="modal-body">
           <div class="row mb-3">
          <label for="inputText" class="col-sm-4 col-form-label"> ID </label>
          <div class="col-sm-8">
            <input type="text" name="id" id="ida" class="form-control" readonly>
          </div>
        </div> 
        <div class="row mb-3">
          <label for="inputText" class="col-sm-4 col-form-label"> STUDENT ID </label>
          <div class="col-sm-8">
            <input type="text" name="studID" id="studentID" class="form-control" readonly>
          </div>
        </div> 
          <div class="row mb-3">
          <label for="inputText" class="col-sm-4 col-form-label"> TITLE </label>
          <div class="col-sm-8">
            <input type="text" name="tit" id="title" class="form-control" readonly>
          </div>
        </div>  
         <!--  <div class="row mb-3">
            <label for="inputText" class="col-sm-4 col-form-label"> NAME </label>
            <div class="col-sm-8">
              <input type="text" name="StudName" id="StudName" class="form-control" readonly>
            </div>
          </div>  -->
        <div class="row mb-3">
          <label for="inputText" class="col-sm-4 col-form-label"> SCORE </label>
          <div class="col-sm-8">
            <input type="text" name="scs" id="scs" class="form-control" required>
          </div>
        </div> 
    </div>
      <div class='modal-footer'>
        <button type='button' class='btn btn-secondary' data-dismiss='modal'> CLOSE </button>
        <button type='submit' name='updatescore' class='btn btn-primary'> UPDATE </button>
        <button type='submit' name='deletescore' class='btn btn-danger'> DELETE </button>
      </div>
    </form>
  </div>
</div>
</div>


<!-- Modal  -->
<div class="modal fade " id="editdeletemodal"  tabindex="-1" role="dialog" 
  aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalCenterTitle"> SCORE </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action='editdelete_grade.php' method='POST'>
        <div class="modal-body">
           <div class="row mb-3">
          <label for="inputText" class="col-sm-4 col-form-label"> ID </label>
          <div class="col-sm-8">
            <input type="text" name="id" id="ida" class="form-control" readonly>
          </div>
        </div> 
        <div class="row mb-3">
          <label for="inputText" class="col-sm-4 col-form-label"> STUDENT ID </label>
          <div class="col-sm-8">
            <input type="text" name="studID" id="studentID" class="form-control" readonly>
          </div>
        </div> 
          <div class="row mb-3">
          <label for="inputText" class="col-sm-4 col-form-label"> TITLE </label>
          <div class="col-sm-8">
            <input type="text" name="tit" id="title" class="form-control" readonly>
          </div>
        </div>  
         <!--  <div class="row mb-3">
            <label for="inputText" class="col-sm-4 col-form-label"> NAME </label>
            <div class="col-sm-8">
              <input type="text" name="StudName" id="StudName" class="form-control" readonly>
            </div>
          </div>  -->
        <div class="row mb-3">
          <label for="inputText" class="col-sm-4 col-form-label"> SCORE </label>
          <div class="col-sm-8">
            <input type="text" name="scs" id="scs" class="form-control" required>
          </div>
        </div> 
    </div>
      <div class='modal-footer'>
        <button type='button' class='btn btn-secondary' data-dismiss='modal'> CLOSE </button>
        <button type='submit' name='updatescore' class='btn btn-primary'> UPDATE </button>
        <button type='submit' name='deletescore' class='btn btn-danger'> DELETE </button>
      </div>
    </form>
  </div>
</div>
</div>




<!-- Modal  -->
<div class="modal fade " id="computemodal"  tabindex="-1" role="dialog" 
  aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalCenterTitle"> Compute?  </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
        <div id="computegrade-container">
                          </div>

    </div>
  </div>
</div>


<?php include 'template/footer.php' ?>