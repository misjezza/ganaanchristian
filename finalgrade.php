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
      <h1>Final Grade</h1>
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
          <button type="button" class="btn btn-outline-primary" data-toggle="collapse" href="#collapseFinalGrade" role="button" aria-expanded="false" aria-controls="collapseFinalGrade">  <i class="bi bi-calendar-range-fill"></i> FINAL GRADES </button>
    </div>

    <div class="collapse" id="collapseFinalGrade">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title"> </h5>
            <form class="row g-3" method="POST" action="addfinalgradeRF.php">
              <div class="col-md-6">
                <div class="form-floating">
                  <input type="hidden" class="form-control" value="<?php echo $_SESSION['userID'];?>" name="instructorsIDRF">
                  <?php
                    $instructorsIDRF=$_SESSION['userID'];
                    $queryRFbj = "SELECT * FROM `tbl_subjects` WHERE instructors='$instructorsIDRF'";
                    $query_inssubj = mysqli_query($conn,$queryRFbj) or die (mysqli_error($conn));
                    ?>
                    <select id="floatingsubjtitle" name="subjtitleRF" class="form-select" id="subjtitleRF" placeholder="Subject" required>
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
                  <select class="form-select" id="trimesterRF" name="trimesterRF" placeholder="Trimester" aria-label="Floating label select example">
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
              <!-- LIST OF STUDENTS -->
              <table id="addfinalgradestudentRF" class="table" cellspacing="0" width="100%">
                <thead>
                  <tr>
                    <th>StudentID</th>
                    <th>NAME</th>
                    <th >GRADE</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                    $studIDRF ="SELECT s.id AS idRF,s.sID as sIDRF,CONCAT(s.lastname,', ',s.Firstname) as NAMERF,f.midterm ,f.finals as finalsRF,f.average
                            from tbl_student s
                            LEFT JOIN tbl_finals f on s.sID = f.studentID
                            WHERE s.student_status='Enrolled'
                            GROUP BY NAMERF
                            ORDER BY NAMERF ASC;";

                            $query_studRF = mysqli_query($conn,$studIDRF) or 
                              die (mysqli_error($conn));
                            while($studRF=$query_studRF->fetch_assoc())
                            {

                          ?>
                          <tr>
                            <td>  <input type="text" name="studentIDRF[]" value="<?=$studRF['sIDRF'];?>" class="form-control" readonly></td>
                            <td> <input type="text" value="<?=$studRF['NAMERF'];?>" class="form-control" readonly></td>
                            <td>  <input type="number" name="finalsRF[]" id="finalsRF" class="form-control">  </td>
                          </tr>
                          <?php
                        }     
                        ?>
                </tbody>
              </table>
              <div class="text-center">
                <button type="submit" name="finalgradeRF" class="btn btn-primary">Submit</button>
                <button type="reset" class="btn btn-secondary">Reset</button>
              </div>
            </form>
        </div>
      </div>
    </div>

    <Section class="section dashboard">
      <div class="row">
        <div class="col-xxl-4 col-md-6">
          <div class="card info-card sales-card btn-outline-primary" data-toggle="collapse" href="#collapse1stsem_RF" role="button" aria-expanded="false"
             aria-controls="collapse1stsem_RF">
              <div class="card-body">
                <h5 class="card-title"></h5>

                <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                    <i class="bi bi-clipboard-data"></i>
                  </div>
                  <div class="ps-3">
                    <h4>  1ST TRIMESTER </h4>
                  </div>
                </div>
              </div>
          </div>
        </div>

        <div class="collapse" id="collapse1stsem_RF">
          <section class="section">
            <div class="row">
              <div class="col-lg-12">
                <div class="card">
                  <div class="card-body">
                    <h5 class="card-title">
                      <?php
                        $instrRF = $_SESSION['userID'];

                        // Get subject for this instructor
                        $titlesubRF = "SELECT subjectid as subjectidRF, title AS titleRF
                                      FROM tbl_subjects 
                                      WHERE trimester='1' AND instructors='$instrRF' 
                                      LIMIT 1";

                        $querytitleRF = mysqli_query($conn, $titlesubRF) or die(mysqli_error($conn));
                        $subjIDRF = "";

                        // ✅ FIXED: use $querytitleRF instead of $querytitle
                        if ($querytitleRF && mysqli_num_rows($querytitleRF) > 0) {
                            $row = mysqli_fetch_assoc($querytitleRF);
                            $subjIDRF = $row['subjectidRF'];
                            echo $row['titleRF'];
                        }
                      ?>
                    </h5>
                    <div class="table-responsive">
                      <table class="table" id="studentfgradeforRF" width="100%">
                        <thead>
                          <tr>
                            <th scope="col">STUDENT ID</th>
                            <th scope="col">NAME</th>
                            <th scope="col" class="avg">GRADE</th>
                            <th scope="col">SUBJECT ID</th>
                            <th scope="col"></th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          if (!empty($subjIDRF)) {
                              $gradesRF = "
                                SELECT 
                                    f.id,
                                    s.sID AS sIDRF,
                                    CONCAT(s.lastname, ', ', s.firstname) AS NAMErf,
                                    COALESCE(f.finals, 'INC') AS GradeRF,
                                    f.instructorID,
                                    f.subjectID AS subjRF,
                                    f.trimester
                                FROM tbl_student s
                                LEFT JOIN tbl_finals f 
                                    ON s.sID = f.studentID
                                  AND f.trimester = '1'
                                  AND f.subjectID = '$subjIDRF'
                                  AND (f.instructorID = '$instrRF' OR f.instructorID = 'RA0003')
                                WHERE s.student_status = 'Enrolled'
                                ORDER BY NAMErf ASC
                              ";

                              $query_gradesRF = mysqli_query($conn, $gradesRF) or die(mysqli_error($conn));
                              if (mysqli_num_rows($query_gradesRF) > 0) {
                                  while ($rowgradesRF = $query_gradesRF->fetch_assoc()) {
                                      ?>
                                      <tr>
                                        <td><?= $rowgradesRF['sIDRF']; ?></td>
                                        <td><?= $rowgradesRF['NAMErf']; ?></td>
                                        <td><?= $rowgradesRF['GradeRF']; ?></td>
                                        <td><?= $rowgradesRF['subjRF']; ?></td>
                                        <td>
                                          <button type="button" id="editdeletebtnforRF" 
                                                  class="btn btn-primary editdeletebtnforRF" 
                                                  data-bs-toggle="modal" 
                                                  data-bs-target="#editdeletemodalforRF">
                                            <i class="ri-edit-2-fill"></i>
                                          </button>
                                        </td>
                                      </tr>
                                      <?php
                                  }
                              } else {
                                  // ✅ FIXED: always print 5 <td> cells so DataTables won't error
                                  echo "<tr>
                                          <td colspan='5' class='text-center text-muted'>
                                            No students found for this subject.
                                          </td>
                                        </tr>";
                              }
                          } else {
                              // ✅ FIXED: always print 5 <td> cells here too
                              echo "<tr>
                                      <td colspan='5' class='text-center text-muted'>
                                        No subject found for this instructor.
                                      </td>
                                    </tr>";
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
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </section>
        </div>
        <div class="col-xxl-4 col-md-6">
          <div class="card info-card revenue-card btn-outline-primary" data-toggle="collapse" href="#collapse2ndsem_RF" role="button" aria-expanded="false"
             aria-controls="collapse2ndsem_RF">
              <div class="card-body">
                <h5 class="card-title"></h5>

                <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                    <i class="bi bi-clipboard-data"></i>
                  </div>
                  <div class="ps-3">
                    <h4>  2ND TRIMESTER </h4>
                  </div>
                </div>
              </div>
          </div>
        </div>
        <div class="collapse" id="collapse2ndsem_RF">
          <section class="section">
            <div class="row">
              <div class="col-lg-12">
                <div class="card">
                  <div class="card-body">
                    <h5 class="card-title">
                      <?php
                        $instrRF_2nd = $_SESSION['userID'];

                        // Get subject for this instructor
                        $titlesubRF_2nd = "SELECT subjectid as subjectidRF_2nd, title AS titleRF_2nd
                                      FROM tbl_subjects 
                                      WHERE trimester='2' AND instructors='$instrRF_2nd' 
                                      LIMIT 1";

                        $querytitleRF_2nd = mysqli_query($conn, $titlesubRF_2nd) or die(mysqli_error($conn));
                        $subjIDRF_2nd = "";

                        // ✅ FIXED: use $querytitleRF instead of $querytitle
                        if ($querytitleRF_2nd && mysqli_num_rows($querytitleRF_2nd) > 0) {
                            $row = mysqli_fetch_assoc($querytitleRF_2nd);
                            $subjIDRF_2nd = $row['subjectidRF_2nd'];
                            echo $row['titleRF_2nd'];
                        }
                      ?>
                    </h5>
                    <div class="table-responsive">
                      <table class="table" id="studentfgradeforRF_2nd" width="100%">
                        <thead>
                          <tr>
                            <th scope="col">STUDENT ID</th>
                            <th scope="col">NAME</th>
                            <th scope="col" class="avg">GRADE</th>
                            <th scope="col">SUBJECT ID</th>
                            <th scope="col"></th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          if (!empty($subjIDRF_2nd)) {
                              $gradesRF_2nd = "
                                SELECT 
                                    f.id,
                                    s.sID AS sIDRF_2nd,
                                    CONCAT(s.lastname, ', ', s.firstname) AS NAMErf_2nd,
                                    COALESCE(f.finals, 'INC') AS GradeRF_2nd,
                                    f.instructorID,
                                    f.subjectID AS subjRF_2nd,
                                    f.trimester
                                FROM tbl_student s
                                LEFT JOIN tbl_finals f 
                                    ON s.sID = f.studentID
                                  AND f.trimester = '2'
                                  AND f.subjectID = '$subjIDRF_2nd'
                                  AND (f.instructorID = '$instrRF_2nd' OR f.instructorID = 'RA0003')
                                WHERE s.student_status = 'Enrolled'
                                ORDER BY NAMErf_2nd ASC
                              ";

                              $query_gradesRF_2nd = mysqli_query($conn, $gradesRF_2nd) or die(mysqli_error($conn));
                              if (mysqli_num_rows($query_gradesRF_2nd) > 0) {
                                  while ($rowgradesRF = $query_gradesRF_2nd->fetch_assoc()) {
                                      ?>
                                      <tr>
                                        <td><?= $rowgradesRF['sIDRF_2nd']; ?></td>
                                        <td><?= $rowgradesRF['NAMErf_2nd']; ?></td>
                                        <td><?= $rowgradesRF['GradeRF_2nd']; ?></td>
                                        <td><?= $rowgradesRF['subjRF_2nd']; ?></td>
                                        <td>
                                          <button type="button" id="editdeletebtnforRF_2nd" 
                                                  class="btn btn-primary editdeletebtnforRF_2nd" 
                                                  data-bs-toggle="modal" 
                                                  data-bs-target="#editdeletemodalforRF_2nd">
                                            <i class="ri-edit-2-fill"></i>
                                          </button>
                                        </td>
                                      </tr>
                                      <?php
                                  }
                              } else {
                                  // ✅ FIXED: always print 5 <td> cells so DataTables won't error
                                  echo "<tr>
                                          <td colspan='5' class='text-center text-muted'>
                                            No students found for this subject.
                                          </td>
                                        </tr>";
                              }
                          } else {
                              // ✅ FIXED: always print 5 <td> cells here too
                              echo "<tr>
                                      <td colspan='5' class='text-center text-muted'>
                                        No subject found for this instructor.
                                      </td>
                                    </tr>";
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
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </section>
        </div>
        <div class="col-xxl-4 col-md-6">
          <div class="card info-card sales-card btn-outline-primary" data-toggle="collapse" href="#collapse3rdsem_RF" role="button" aria-expanded="false"
             aria-controls="collapse3rdsem_RF">
              <div class="card-body">
                <h5 class="card-title"></h5>

                <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                    <i class="bi bi-clipboard-data"></i>
                  </div>
                  <div class="ps-3">
                    <h4>  3RD TRIMESTER </h4>
                  </div>
                </div>
              </div>
          </div>
        </div>
        <div class="collapse" id="collapse3rdsem_RF">
          <section class="section">
            <div class="row">
              <div class="col-lg-12">
                <div class="card">
                  <div class="card-body">
                    <h5 class="card-title">
                      <?php
                        $instrRF_3rd = $_SESSION['userID'];

                        // Get subject for this instructor
                        $titlesubRF_3rd = "SELECT subjectid as subjectidRF_3rd, title AS titleRF_3rd
                                      FROM tbl_subjects 
                                      WHERE trimester='3' AND instructors='$instrRF_3rd' 
                                      LIMIT 1";

                        $querytitleRF_3rd = mysqli_query($conn, $titlesubRF_3rd) or die(mysqli_error($conn));
                        $subjIDRF_3rd = "";

                        // ✅ FIXED: use $querytitleRF instead of $querytitle
                        if ($querytitleRF_3rd && mysqli_num_rows($querytitleRF_3rd) > 0) {
                            $row = mysqli_fetch_assoc($querytitleRF_3rd);
                            $subjIDRF_3rd = $row['subjectidRF_3rd'];
                            echo $row['titleRF_3rd'];
                        }
                      ?>
                    </h5>
                    <div class="table-responsive">
                      <table class="table" id="studentfgradeforRF_3rd" width="100%">
                        <thead>
                          <tr>
                            <th scope="col">STUDENT ID</th>
                            <th scope="col">NAME</th>
                            <th scope="col" class="avg">GRADE</th>
                            <th scope="col">SUBJECT ID</th>
                            <th scope="col"></th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          if (!empty($subjIDRF_3rd)) {
                              $gradesRF_3rd = "
                                SELECT 
                                    f.id,
                                    s.sID AS sIDRF_3rd,
                                    CONCAT(s.lastname, ', ', s.firstname) AS NAMErf_3rd,
                                    COALESCE(f.finals, 'INC') AS GradeRF_3rd,
                                    f.instructorID,
                                    f.subjectID AS subjRF_3rd,
                                    f.trimester
                                FROM tbl_student s
                                LEFT JOIN tbl_finals f 
                                    ON s.sID = f.studentID
                                  AND f.trimester = '3'
                                  AND f.subjectID = '$subjIDRF_3rd'
                                  AND (f.instructorID = '$instrRF_3rd' OR f.instructorID = 'RA0003')
                                WHERE s.student_status = 'Enrolled'
                                ORDER BY NAMErf_3rd ASC
                              ";

                              $query_gradesRF_3rd = mysqli_query($conn, $gradesRF_3rd) or die(mysqli_error($conn));
                              if (mysqli_num_rows($query_gradesRF_3rd) > 0) {
                                  while ($rowgradesRF = $query_gradesRF_3rd->fetch_assoc()) {
                                      ?>
                                      <tr>
                                        <td><?= $rowgradesRF['sIDRF_3rd']; ?></td>
                                        <td><?= $rowgradesRF['NAMErf_3rd']; ?></td>
                                        <td><?= $rowgradesRF['GradeRF_3rd']; ?></td>
                                        <td><?= $rowgradesRF['subjRF_3rd']; ?></td>
                                        <td>
                                          <button type="button" id="editdeletebtnforRF_3rd" 
                                                  class="btn btn-primary editdeletebtnforRF_3rd" 
                                                  data-bs-toggle="modal" 
                                                  data-bs-target="#editdeletemodalforRF_3rd">
                                            <i class="ri-edit-2-fill"></i>
                                          </button>
                                        </td>
                                      </tr>
                                      <?php
                                  }
                              } else {
                                  // ✅ FIXED: always print 5 <td> cells so DataTables won't error
                                  echo "<tr>
                                          <td colspan='5' class='text-center text-muted'>
                                            No students found for this subject.
                                          </td>
                                        </tr>";
                              }
                          } else {
                              // ✅ FIXED: always print 5 <td> cells here too
                              echo "<tr>
                                      <td colspan='5' class='text-center text-muted'>
                                        No subject found for this instructor.
                                      </td>
                                    </tr>";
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
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </section>
        </div>
        <div class="col-xxl-4 col-md-6">
          <div class="card info-card revenue-card btn-outline-primary" data-toggle="collapse" href="#collapse4thsem_RF" role="button" aria-expanded="false"
             aria-controls="collapse4thsem_RF">
              <div class="card-body">
                <h5 class="card-title"></h5>

                <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                    <i class="bi bi-clipboard-data"></i>
                  </div>
                  <div class="ps-3">
                    <h4>  4TH TRIMESTER </h4>
                  </div>
                </div>
              </div>
          </div>
        </div>
        <div class="collapse" id="collapse4thsem_RF">
          <section class="section">
            <div class="row">
              <div class="col-lg-12">
                <div class="card">
                  <div class="card-body">
                    <h5 class="card-title">
                      <?php
                        $instrRF_4th = $_SESSION['userID'];

                        // Get subject for this instructor
                        $titlesubRF_4th = "SELECT subjectid as subjectidRF_4th, title AS titleRF_4th
                                      FROM tbl_subjects 
                                      WHERE trimester='4' AND instructors='$instrRF_4th' 
                                      LIMIT 1";

                        $querytitleRF_4th = mysqli_query($conn, $titlesubRF_4th) or die(mysqli_error($conn));
                        $subjIDRF_4th = "";

                        // ✅ FIXED: use $querytitleRF instead of $querytitle
                        if ($querytitleRF_4th && mysqli_num_rows($querytitleRF_4th) > 0) {
                            $row = mysqli_fetch_assoc($querytitleRF_4th);
                            $subjIDRF_4th = $row['subjectidRF_4th'];
                            echo $row['titleRF_4th'];
                        }
                      ?>
                    </h5>
                    <div class="table-responsive">
                      <table id="studentfgradeforRF_4th" class="table" width="100%">
                        <thead>
                          <tr>
                            <th>STUDENT ID</th>
                            <th>NAME</th>
                            <th>GRADE</th>
                            <th>SUBJECT ID</th>
                            <th></th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          if (!empty($subjIDRF_4th)) {
                              $gradesRF_4th = "
                                  SELECT 
                                      s.sID AS sIDRF_4th,
                                      CONCAT(s.lastname, ', ', s.firstname) AS NAMErf_4th,
                                      COALESCE(f.finals, 'INC') AS GradeRF_4th,
                                      f.subjectID AS subjRF_4th
                                  FROM tbl_student s
                                  LEFT JOIN tbl_finals f 
                                      ON s.sID = f.studentID
                                    AND f.trimester = '4'
                                    AND f.subjectID = '$subjIDRF_4th'
                                    AND (f.instructorID = '$instrRF_4th' OR f.instructorID = 'RA0003')
                                  WHERE s.student_status = 'Enrolled'
                                  ORDER BY NAMErf_4th ASC";

                              $query_gradesRF_4th = mysqli_query($conn, $gradesRF_4th) or die(mysqli_error($conn));
                              while ($rowgradesRF = $query_gradesRF_4th->fetch_assoc()) {
                                  echo "<tr>
                                          <td>{$rowgradesRF['sIDRF_4th']}</td>
                                          <td>{$rowgradesRF['NAMErf_4th']}</td>
                                          <td>{$rowgradesRF['GradeRF_4th']}</td>
                                          <td>{$rowgradesRF['subjRF_4th']}</td>
                                          <td>
                                            <button type='button' id='editdeletebtnforRF_4th'
                                                    class='btn btn-primary editdeletebtnforRF_4th'
                                                    data-bs-toggle='modal'
                                                    data-bs-target='#editdeletemodalforRF_4th'>
                                              <i class='ri-edit-2-fill'></i>
                                            </button>
                                          </td>
                                        </tr>";
                              }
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
                          </tr>
                        </tfoot>
                      </table>

                    </div>
                  </div>
                </div>
              </div>
            </div>
          </section>
        </div>
        <div class="col-xxl-4 col-md-6">
          <div class="card info-card sales-card btn-outline-primary" data-toggle="collapse" href="#collapse5thsem_RF" role="button" aria-expanded="false"
             aria-controls="collapse5thsem_RF">
              <div class="card-body">
                <h5 class="card-title"></h5>

                <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                    <i class="bi bi-clipboard-data"></i>
                  </div>
                  <div class="ps-3">
                    <h4>  5TH TRIMESTER </h4>
                  </div>
                </div>
              </div>
          </div>
        </div>
        <div class="collapse" id="collapse5thsem_RF">
          <section class="section">
            <div class="row">
              <div class="col-lg-12">
                <div class="card">
                  <div class="card-body">
                    <h5 class="card-title">
                      <?php
                        $instrRF_5th = $_SESSION['userID'];

                        // Get subject for this instructor
                        $titlesubRF_5th = "SELECT subjectid as subjectidRF_5th, title AS titleRF_5th
                                      FROM tbl_subjects 
                                      WHERE trimester='5' AND instructors='$instrRF_5th' 
                                      LIMIT 1";

                        $querytitleRF_5th = mysqli_query($conn, $titlesubRF_5th) or die(mysqli_error($conn));
                        $subjIDRF_5th = "";

                        // ✅ FIXED: use $querytitleRF instead of $querytitle
                        if ($querytitleRF_5th && mysqli_num_rows($querytitleRF_5th) > 0) {
                            $row = mysqli_fetch_assoc($querytitleRF_5th);
                            $subjIDRF_5th = $row['subjectidRF_5th'];
                            echo $row['titleRF_5th'];
                        }
                      ?>
                    </h5>
                    <div class="table-responsive">
                      <table id="studentfgradeforRF_5th" width="100%" class="table">
                        <thead>
                          <tr>
                            <th>STUDENT ID</th>
                            <th>NAME</th>
                            <th>GRADE</th>
                            <th>SUBJECT ID</th>
                            <th></th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          if (!empty($subjIDRF_5th)) {
                              $gradesRF_5th = "
                                  SELECT 
                                      s.sID AS sIDRF_5th,
                                      CONCAT(s.lastname, ', ', s.firstname) AS NAMErf_5th,
                                      COALESCE(f.finals, 'INC') AS GradeRF_5th,
                                      f.subjectID AS subjRF_5th
                                  FROM tbl_student s
                                  LEFT JOIN tbl_finals f 
                                      ON s.sID = f.studentID
                                    AND f.trimester = '5'
                                    AND f.subjectID = '$subjIDRF_5th'
                                    AND (f.instructorID = '$instrRF_5th' OR f.instructorID = 'RA0003')
                                  WHERE s.student_status = 'Enrolled'
                                  ORDER BY NAMErf_5th ASC";

                              $query_gradesRF_5th = mysqli_query($conn, $gradesRF_5th) or die(mysqli_error($conn));
                              while ($rowgradesRF = $query_gradesRF_5th->fetch_assoc()) {
                                  echo "<tr>
                                          <td>{$rowgradesRF['sIDRF_5th']}</td>
                                          <td>{$rowgradesRF['NAMErf_5th']}</td>
                                          <td>{$rowgradesRF['GradeRF_5th']}</td>
                                          <td>{$rowgradesRF['subjRF_5th']}</td>
                                          <td>
                                            <button type='button' id='editdeletebtnforRF_5th'
                                                    class='btn btn-primary editdeletebtnforRF_5th'
                                                    data-bs-toggle='modal'
                                                    data-bs-target='#editdeletemodalforRF_5th'>
                                              <i class='ri-edit-2-fill'></i>
                                            </button>
                                          </td>
                                        </tr>";
                              }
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
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </section>
        </div>
        <div class="col-xxl-4 col-md-6">
          <div class="card info-card revenue-card btn-outline-primary" data-toggle="collapse" href="#collapse6thsem_RF" role="button" aria-expanded="false"
             aria-controls="collapse6thsem_RF">
              <div class="card-body">
                <h5 class="card-title"></h5>

                <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                    <i class="bi bi-clipboard-data"></i>
                  </div>
                  <div class="ps-3">
                    <h4>  6TH TRIMESTER </h4>
                  </div>
                </div>
              </div>
          </div>
        </div>
        <div class="collapse" id="collapse6thsem_RF">
          <section class="section">
            <div class="row">
              <div class="col-lg-12">
                <div class="card">
                  <div class="card-body">
                    <h5 class="card-title">
                      <?php
                        $instrRF_6th = $_SESSION['userID'];

                        // Get subject for this instructor
                        $titlesubRF_6th = "SELECT subjectid as subjectidRF_6th, title AS titleRF_6th
                                      FROM tbl_subjects 
                                      WHERE trimester='6' AND instructors='$instrRF_6th' 
                                      LIMIT 1";

                        $querytitleRF_6th = mysqli_query($conn, $titlesubRF_6th) or die(mysqli_error($conn));
                        $subjIDRF_6th = "";

                        // ✅ FIXED: use $querytitleRF instead of $querytitle
                        if ($querytitleRF_6th && mysqli_num_rows($querytitleRF_6th) > 0) {
                            $row = mysqli_fetch_assoc($querytitleRF_6th);
                            $subjIDRF_6th = $row['subjectidRF_6th'];
                            echo $row['titleRF_6th'];
                        }
                      ?>
                    </h5>
                    <div class="table-responsive">
                      <table id="studentfgradeforRF_6th" width="100%" class="table">
                        <thead>
                          <tr>
                            <th>STUDENT ID</th>
                            <th>NAME</th>
                            <th>GRADE</th>
                            <th>SUBJECT ID</th>
                            <th></th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          if (!empty($subjIDRF_6th)) {
                              $gradesRF_6th = "
                                  SELECT 
                                      s.sID AS sIDRF_6th,
                                      CONCAT(s.lastname, ', ', s.firstname) AS NAMErf_6th,
                                      COALESCE(f.finals, 'INC') AS GradeRF_6th,
                                      f.subjectID AS subjRF_6th
                                  FROM tbl_student s
                                  LEFT JOIN tbl_finals f 
                                      ON s.sID = f.studentID
                                    AND f.trimester = '6'
                                    AND f.subjectID = '$subjIDRF_6th'
                                    AND (f.instructorID = '$instrRF_6th' OR f.instructorID = 'RA0003')
                                  WHERE s.student_status = 'Enrolled'
                                  ORDER BY NAMErf_6th ASC";

                              $query_gradesRF_6th = mysqli_query($conn, $gradesRF_6th) or die(mysqli_error($conn));
                              while ($rowgradesRF = $query_gradesRF_6th->fetch_assoc()) {
                                  echo "<tr>
                                          <td>{$rowgradesRF['sIDRF_6th']}</td>
                                          <td>{$rowgradesRF['NAMErf_6th']}</td>
                                          <td>{$rowgradesRF['GradeRF_6th']}</td>
                                          <td>{$rowgradesRF['subjRF_6th']}</td>
                                          <td>
                                            <button type='button' id='editdeletebtnforRF_6th'
                                                    class='btn btn-primary editdeletebtnforRF_6th'
                                                    data-bs-toggle='modal'
                                                    data-bs-target='#editdeletemodalforRF_6th'>
                                              <i class='ri-edit-2-fill'></i>
                                            </button>
                                          </td>
                                        </tr>";
                              }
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
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </section>
        </div>
      </div>
    </Section>
  </div>
<?php }?>




<?php
if($_SESSION['designation']=='RA' || $_SESSION['designation']=='IT')
{
?>

    <div style="padding:15px;">
      <button type="button" class="btn btn-outline-primary" data-toggle="collapse" href="#collapseFinalGrade_admin" role="button" aria-expanded="false" aria-controls="collapseFinalGrade_admin">  
        <i class="bi bi-calendar-range-fill"></i> ADD FINAL GRADES </button>
    </div>


    <div class="collapse" id="collapseFinalGrade_admin">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title"> </h5>
            <!-- Floating Labels Form -->
            <form class="row g-3" method="POST" action="addfinalgrade.php">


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
              <!-- LISTS OF STUDENTS -->

              <table id="example" class="table" cellspacing="0" width="100%">
                <thead>
                  <tr>
                      <!-- <th></th> -->
                      <th>StudentID</th>
                      <th>NAME</th>
                    <!--  <th>MIDTERM</th>
                      <th>FINALS</th> -->
                      <th >GRADE</th>
                  </tr>
              </thead>
                <tbody>
                <?php
                $studID ="SELECT s.id,s.sID,CONCAT(s.lastname,', ',s.Firstname) as NAME,f.midterm,f.finals,f.average
                          from tbl_student s
                          LEFT JOIN tbl_finals f on s.sID = f.studentID
                          WHERE s.student_status='Enrolled'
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
                          <td>  <input type="text" name="finals[]" id="finals" class="form-control">  </td>
                        </tr>
                        <?php
                      }     
                      ?>
                      </tbody>
            

              </table>
                <div class="text-center">
                  <button type="submit" name="finalgrade" class="btn btn-primary">Submit</button>
                  <button type="reset" class="btn btn-secondary">Reset</button>
                </div>
            </form>
             <!-- End floating Labels Form -->
        </div>
      </div>
    </div>


<Section class="section dashboard">
      <div class="row">
        <!-- Sales Card -->
        

            <div class="col-xxl-4 col-md-6">
              <div class="card info-card sales-card btn-outline-primary" data-toggle="collapse" href="#collapse1STsem_adminIT" role="button" aria-expanded="false" aria-controls="collapse1STsem_adminIT">

                <div class="card-body">
                  <h5 class="card-title"></h5>

                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                      <i class="bi bi-clipboard-data"></i>
                    </div>
                    <div class="ps-3">
                      <h4>  1ST TRIMESTER </h4>
                    </div>
                  </div>
                </div>
              </div>
            </div><!-- End Sales Card -->

           
            <!-- ORDAINED Card -->
            <div class="col-xxl-4 col-md-6">
              <div class="card info-card revenue-card btn-outline-primary" data-toggle="collapse" href="#collapse2ndsem_adminIT" role="button" aria-expanded="false" aria-controls="collapse2ndsem_adminIT">

                <div class="card-body">
                  <h2 class="card-title" > </h2>

                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                      <i class="bi bi-clipboard-data"></i>
                    </div>
                    <div class="ps-3">
                      <h4>  2ND TRIMESTER </h4>
                    </div>
                  </div>
                </div>
              </div>
            </div><!-- End ORDAINED Card -->
          
            <!-- LICENSED Card -->
            <div class="col-xxl-4 col-md-6">
              <div class="card info-card sales-card btn-outline-primary" data-toggle="collapse" href="#collapse3rdsem_adminIT" role="button" aria-expanded="false" aria-controls="collapse3rdsem_adminIT">

                <div class="card-body">
                  <h5 class="card-title">  </h5>

                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                      <i class="bi bi-clipboard-data"></i>
                    </div>
                    <div class="ps-3">
                      <h4>  3RD TRIMESTER </h4>
                    </div>
                  </div>
                </div>
              </div>
            </div><!-- End Revenue Card -->
            
            <div class="col-xxl-4 col-md-6">
              <div class="card info-card revenue-card btn-outline-primary" data-toggle="collapse" href="#collapse4thsem_adminIT" role="button" aria-expanded="false" aria-controls="collapse4thsem_adminIT">

                
                <div class="card-body">
                  <h5 class="card-title">  </h5>

                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                     <i class="bi bi-clipboard-data"></i>
                    </div>
                    <div class="ps-3">
                      <h4>  4TH TRIMESTER </h4>
                    </div>
                  </div>
                </div>
              </div>
            </div><!-- End ORDAINED Card -->

            <div class="col-xxl-4 col-md-6">
              <div class="card info-card sales-card btn-outline-primary" data-toggle="collapse" href="#collapse5thsem_adminIT" role="button" aria-expanded="false" aria-controls="collapse5thsem_adminIT">

                
                <div class="card-body">
                  <h5 class="card-title"> </h5>

                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                      <i class="bi bi-clipboard-data"></i>
                    </div>
                    <div class="ps-3">
                      <h4>  5TH TRIMESTER </h4>
                    </div>
                  </div>
                </div>
              </div>
            </div><!-- End ORDAINED Card -->

            <div class="col-xxl-4 col-md-6">
              <div class="card info-card revenue-card btn-outline-primary" data-toggle="collapse" href="#collapse6thsem_adminIT" role="button" aria-expanded="false" aria-controls="collapse6thsem_adminIT">

                
                <div class="card-body">
                  <h5 class="card-title">  </h5>

                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                      <i class="bi bi-clipboard-data"></i>
                    </div>
                    <div class="ps-3">
                      <h4>  6TH TRIMESTER </h4>
                    </div>
                  </div>
                </div>
              </div>
            </div><!-- End ORDAINED Card -->
        </div>
    </section>

  <div class="collapse" id="collapse1STsem_adminIT">
    <section class="section">
      <div class="row">
        <div class="col-lg-12">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title">  OVERALL GRADES - 1ST TRIMESTER </h5>
                <ul class="nav nav-tabs justify-content-center" id="myTab" role="tablist" width="100%">
                  <li class="nav-item" role="presentation">
                    <button class="nav-link active btn-primary" id="raBI-tab" data-bs-toggle="tab" data-bs-target="#raBI" type="button" role="tab" aria-controls="raBI" aria-selected="true">Bible Interpretation</button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link btn-secondary" id="raCMF-tab" data-bs-toggle="tab" data-bs-target="#raCMF" type="button" role="tab" aria-controls="raCMF" aria-selected="false">Christian Marriage and Family</button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link btn-danger" id="raEPH-tab" data-bs-toggle="tab" data-bs-target="#raEPH" type="button" role="tab" aria-controls="raEPH" aria-selected="false">Ephesians</button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link btn-warning" id="raME-tab" data-bs-toggle="tab" data-bs-target="#raME" type="button" role="tab" aria-controls="raME" aria-selected="false">Ministerial Ethics</button>
                  </li>
                   <li class="nav-item" role="presentation">
                    <button class="nav-link btn-info" id="raPWS-tab" data-bs-toggle="tab" data-bs-target="#raPWS" type="button" role="tab" aria-controls="raPWS" aria-selected="false"> Practical Worship Skills</button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link btn-primary" id="raPS-tab" data-bs-toggle="tab" data-bs-target="#raPS" type="button" role="tab" aria-controls="raPS" aria-selected="false"> Public Speaking </button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link btn-secondary" id="raPULS-tab" data-bs-toggle="tab" data-bs-target="#raPULS" type="button" role="tab" aria-controls="raPULS" aria-selected="false"> Pulpit Speech </button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link btn-danger" id="raTGC-tab" data-bs-toggle="tab" data-bs-target="#raTGC" type="button" role="tab" aria-controls="raTGC" aria-selected="false"> The Great Commission </button>
                  </li>
                   <li class="nav-item" role="presentation">
                    <button class="nav-link btn-warning" id="raMC-tab" data-bs-toggle="tab" data-bs-target="#raMC" type="button" role="tab" aria-controls="raMC" aria-selected="false"> Music Class </button>
                  </li>
                </ul>
                <div class="tab-content" id="myTabContent">
                  <br>
                  <br>
                  <div class="tab-pane fade show active" id="raBI" role="tabpanel" aria-labelledby="raBI-tab">
                    <div class="table-responsive">
                      <table class="display" id="raBIBLE" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col"></th>
                             <th scope="col"></th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>


                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          // $studID=$_SESSION['userID'];
                          
                          $grades ="SELECT f.studentID as studRA,CONCAT(lg.username ,' - ',st.lastname,', ',st.firstname,'. ',st.MI) AS StudNameRA,F.finals AS finalsRA, f.subjectID as subjRA 
                            FROM `tbl_finals` f
                            INNER JOIN tbl_student as st on f.studentID=st.sID
                             INNER JOIN tbl_login as lg on st.sID = lg.userID
                             WHERE f.subjectID='1000' AND f.trimester='1'
                             ORDER by StudNameRA asc;";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td style="text-align:right;color: red;font-style: italic;"> GRADE : </td>
                              <td> <?=$rowgrades['StudNameRA'];?>  </td>
                            <td> <?=$rowgrades['finalsRA'];?> </td>
                            <td> <?=$rowgrades['studRA'];?>  </td>
                            <td> <?=$rowgrades['subjRA'];?>  </td>
                             <td> <button type="button" id="editdeletebtnforRA" class="btn btn-primary editdeletebtnforRA" data-bs-toggle="modal" data-bs-target="#editdeletemodalforRA"><i class="ri-edit-2-fill"></i></button> </td>
                            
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
                  <div class="tab-pane fade" id="raCMF" role="tabpanel" aria-labelledby="raCMF-tab">
                    <div class="table-responsive">
                      <table class="display" id="raChristianMF" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col"></th>
                             <th scope="col"></th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>


                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          // $studID=$_SESSION['userID'];
                          
                          $grades ="SELECT f.studentID as studRA,CONCAT(lg.username ,' - ',st.lastname,', ',st.firstname,'. ',st.MI) AS StudNameRA,F.finals AS finalsRA, f.subjectID as subjRA 
                            FROM `tbl_finals` f
                            INNER JOIN tbl_student as st on f.studentID=st.sID
                             INNER JOIN tbl_login as lg on st.sID = lg.userID
                             WHERE f.subjectID='1001'  AND f.trimester='1'
                             ORDER by StudNameRA asc;";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td style="text-align:right;color: red;font-style: italic;"> GRADE : </td>
                              <td> <?=$rowgrades['StudNameRA'];?>  </td>
                            <td> <?=$rowgrades['finalsRA'];?> </td>
                            <td> <?=$rowgrades['studRA'];?>  </td>
                            <td> <?=$rowgrades['subjRA'];?>  </td>
                             <td> <button type="button" id="editdeletebtnforRA" class="btn btn-primary editdeletebtnforRA" data-bs-toggle="modal" data-bs-target="#editdeletemodalforRA"><i class="ri-edit-2-fill"></i></button> </td>
                            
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
                  <div class="tab-pane fade" id="raEPH" role="tabpanel" aria-labelledby="raEPH-tab">
                    <div class="table-responsive">
                      <table class="display" id="raEphesians" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col"></th>
                             <th scope="col"></th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>


                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          // $studID=$_SESSION['userID'];
                          
                          $grades ="SELECT f.studentID as studRA,CONCAT(lg.username ,' - ',st.lastname,', ',st.firstname,'. ',st.MI) AS StudNameRA,F.finals AS finalsRA, f.subjectID as subjRA 
                            FROM `tbl_finals` f
                            INNER JOIN tbl_student as st on f.studentID=st.sID
                             INNER JOIN tbl_login as lg on st.sID = lg.userID
                             WHERE f.subjectID='1002'  AND f.trimester='1'
                             ORDER by StudNameRA asc;";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td style="text-align:right;color: red;font-style: italic;"> GRADE : </td>
                              <td> <?=$rowgrades['StudNameRA'];?>  </td>
                            <td> <?=$rowgrades['finalsRA'];?> </td>
                            <td> <?=$rowgrades['studRA'];?>  </td>
                            <td> <?=$rowgrades['subjRA'];?>  </td>
                             <td> <button type="button" id="editdeletebtnforRA" class="btn btn-primary editdeletebtnforRA" data-bs-toggle="modal" data-bs-target="#editdeletemodalforRA"><i class="ri-edit-2-fill"></i></button> </td>
                            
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
                  <div class="tab-pane fade" id="raME" role="tabpanel" aria-labelledby="raME-tab">
                    <div class="table-responsive">
                      <table class="display" id="raMEthics" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col"></th>
                             <th scope="col"></th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>


                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          // $studID=$_SESSION['userID'];
                          
                          $grades ="SELECT f.studentID as studRA,CONCAT(lg.username ,' - ',st.lastname,', ',st.firstname,'. ',st.MI) AS StudNameRA,F.finals AS finalsRA, f.subjectID as subjRA 
                            FROM `tbl_finals` f
                            INNER JOIN tbl_student as st on f.studentID=st.sID
                             INNER JOIN tbl_login as lg on st.sID = lg.userID
                             WHERE f.subjectID='1003'  AND f.trimester='1'
                             ORDER by StudNameRA asc;";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td style="text-align:right;color: red;font-style: italic;"> GRADE : </td>
                              <td> <?=$rowgrades['StudNameRA'];?>  </td>
                            <td> <?=$rowgrades['finalsRA'];?> </td>
                            <td> <?=$rowgrades['studRA'];?>  </td>
                            <td> <?=$rowgrades['subjRA'];?>  </td>
                             <td> <button type="button" id="editdeletebtnforRA" class="btn btn-primary editdeletebtnforRA" data-bs-toggle="modal" data-bs-target="#editdeletemodalforRA"><i class="ri-edit-2-fill"></i></button> </td>
                            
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
                    </div></div>
                  <div class="tab-pane fade" id="raPWS" role="tabpanel" aria-labelledby="raPWS-tab">
                    <div class="table-responsive">
                      <table class="display" id="raPractical" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col"></th>
                             <th scope="col"></th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>


                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          // $studID=$_SESSION['userID'];
                          
                          $grades ="SELECT f.studentID as studRA,CONCAT(lg.username ,' - ',st.lastname,', ',st.firstname,'. ',st.MI) AS StudNameRA,F.finals AS finalsRA, f.subjectID as subjRA 
                            FROM `tbl_finals` f
                            INNER JOIN tbl_student as st on f.studentID=st.sID
                             INNER JOIN tbl_login as lg on st.sID = lg.userID
                             WHERE f.subjectID='1004' AND f.trimester='1'
                             ORDER by StudNameRA asc;";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td style="text-align:right;color: red;font-style: italic;"> GRADE : </td>
                              <td> <?=$rowgrades['StudNameRA'];?>  </td>
                            <td> <?=$rowgrades['finalsRA'];?> </td>
                            <td> <?=$rowgrades['studRA'];?>  </td>
                            <td> <?=$rowgrades['subjRA'];?>  </td>
                             <td> <button type="button" id="editdeletebtnforRA" class="btn btn-primary editdeletebtnforRA" data-bs-toggle="modal" data-bs-target="#editdeletemodalforRA"><i class="ri-edit-2-fill"></i></button> </td>
                            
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
                  <div class="tab-pane fade" id="raPS" role="tabpanel" aria-labelledby="raPS-tab">
                    <div class="table-responsive">
                      <table class="display" id="raPubSpeaking" width="100%">
                       <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col"></th>
                             <th scope="col"></th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>


                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          // $studID=$_SESSION['userID'];
                          
                          $grades ="SELECT f.studentID as studRA,CONCAT(lg.username ,' - ',st.lastname,', ',st.firstname,'. ',st.MI) AS StudNameRA,F.finals AS finalsRA, f.subjectID as subjRA 
                            FROM `tbl_finals` f
                            INNER JOIN tbl_student as st on f.studentID=st.sID
                             INNER JOIN tbl_login as lg on st.sID = lg.userID
                             WHERE f.subjectID='1005'  AND f.trimester='1'
                             ORDER by StudNameRA asc;";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td style="text-align:right;color: red;font-style: italic;"> GRADE : </td>
                              <td> <?=$rowgrades['StudNameRA'];?>  </td>
                            <td> <?=$rowgrades['finalsRA'];?> </td>
                            <td> <?=$rowgrades['studRA'];?>  </td>
                            <td> <?=$rowgrades['subjRA'];?>  </td>
                             <td> <button type="button" id="editdeletebtnforRA" class="btn btn-primary editdeletebtnforRA" data-bs-toggle="modal" data-bs-target="#editdeletemodalforRA"><i class="ri-edit-2-fill"></i></button> </td>
                            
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
                  <div class="tab-pane fade" id="raPULS" role="tabpanel" aria-labelledby="raPULS-tab">
                    <div class="table-responsive">
                      <table class="display" id="raPULSPEECH" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col"></th>
                             <th scope="col"></th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>


                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          // $studID=$_SESSION['userID'];
                          
                          $grades ="SELECT f.studentID as studRA,CONCAT(lg.username ,' - ',st.lastname,', ',st.firstname,'. ',st.MI) AS StudNameRA,F.finals AS finalsRA, f.subjectID as subjRA 
                            FROM `tbl_finals` f
                            INNER JOIN tbl_student as st on f.studentID=st.sID
                             INNER JOIN tbl_login as lg on st.sID = lg.userID
                             WHERE f.subjectID='1006'  AND f.trimester='1'
                             ORDER by StudNameRA asc;";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td style="text-align:right;color: red;font-style: italic;"> GRADE : </td>
                              <td> <?=$rowgrades['StudNameRA'];?>  </td>
                            <td> <?=$rowgrades['finalsRA'];?> </td>
                            <td> <?=$rowgrades['studRA'];?>  </td>
                            <td> <?=$rowgrades['subjRA'];?>  </td>
                             <td> <button type="button" id="editdeletebtnforRA" class="btn btn-primary editdeletebtnforRA" data-bs-toggle="modal" data-bs-target="#editdeletemodalforRA"><i class="ri-edit-2-fill"></i></button> </td>
                            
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
                  <div class="tab-pane fade" id="raTGC" role="tabpanel" aria-labelledby="raTGC-tab">
                    <div class="table-responsive">
                      <table class="display" id="raTheGC" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col"></th>
                             <th scope="col"></th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>


                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          // $studID=$_SESSION['userID'];
                          
                          $grades ="SELECT f.studentID as studRA,CONCAT(lg.username ,' - ',st.lastname,', ',st.firstname,'. ',st.MI) AS StudNameRA,F.finals AS finalsRA, f.subjectID as subjRA 
                            FROM `tbl_finals` f
                            INNER JOIN tbl_student as st on f.studentID=st.sID
                             INNER JOIN tbl_login as lg on st.sID = lg.userID
                             WHERE f.subjectID='1007' AND f.trimester='1'
                             ORDER by StudNameRA asc;";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td style="text-align:right;color: red;font-style: italic;"> GRADE : </td>
                              <td> <?=$rowgrades['StudNameRA'];?>  </td>
                            <td> <?=$rowgrades['finalsRA'];?> </td>
                            <td> <?=$rowgrades['studRA'];?>  </td>
                            <td> <?=$rowgrades['subjRA'];?>  </td>
                             <td> <button type="button" id="editdeletebtnforRA" class="btn btn-primary editdeletebtnforRA" data-bs-toggle="modal" data-bs-target="#editdeletemodalforRA"><i class="ri-edit-2-fill"></i></button> </td>
                            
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
                  <div class="tab-pane fade" id="raMC" role="tabpanel" aria-labelledby="raMC-tab">
                    <div class="table-responsive">
                      <table class="display" id="raMusiC" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col"></th>
                             <th scope="col"></th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>


                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          // $studID=$_SESSION['userID'];
                          
                          $grades ="SELECT f.studentID as studRA,CONCAT(lg.username ,' - ',st.lastname,', ',st.firstname,'. ',st.MI) AS StudNameRA,F.finals AS finalsRA, f.subjectID as subjRA 
                            FROM `tbl_finals` f
                            INNER JOIN tbl_student as st on f.studentID=st.sID
                             INNER JOIN tbl_login as lg on st.sID = lg.userID
                             WHERE f.subjectID='1008' AND f.trimester='1'
                             ORDER by StudNameRA asc;";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td style="text-align:right;color: red;font-style: italic;"> GRADE : </td>
                              <td> <?=$rowgrades['StudNameRA'];?>  </td>
                            <td> <?=$rowgrades['finalsRA'];?> </td>
                            <td> <?=$rowgrades['studRA'];?>  </td>
                            <td> <?=$rowgrades['subjRA'];?>  </td>
                             <td> <button type="button" id="editdeletebtnforRA" class="btn btn-primary editdeletebtnforRA" data-bs-toggle="modal" data-bs-target="#editdeletemodalforRA"><i class="ri-edit-2-fill"></i></button> </td>
                            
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
                </div>
              </div>
            </div>
          </div>
        </div>
    </section>
  </div>



<!-- OVERALL 2ND SEMESTER -->
<div class="collapse" id="collapse2ndsem_adminIT">
  <section class="section">
    <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title">  OVERALL GRADES - 2ND TRIMESTER </h5>
                <ul class="nav nav-tabs justify-content-center" id="myTab" role="tablist" width="100%">
                  <li class="nav-item" role="presentation">
                    <button class="nav-link active btn-primary" id="raBRSM-tab" data-bs-toggle="tab" data-bs-target="#raBRSM" type="button" role="tab" aria-controls="raBRSM" aria-selected="true">BIBLE RESEARCH & STUDY METHODS</button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link btn-secondary" id="raCMinSC-tab" data-bs-toggle="tab" data-bs-target="#raCMinSC" type="button" role="tab" aria-controls="raCMinSC" aria-selected="false">CHILDREN'S MINISTRY IN SMALL CHURCHES </button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link btn-danger" id="raCAWR-tab" data-bs-toggle="tab" data-bs-target="#raCAWR" type="button" role="tab" aria-controls="raCAWR" aria-selected="false">CHRISTIANITY AND WORLD RELIGIONS</button>
                  </li>
                   <li class="nav-item" role="presentation">
                    <button class="nav-link btn-info" id="raFL2-tab" data-bs-toggle="tab" data-bs-target="#raFL2" type="button" role="tab" aria-controls="raFL2" aria-selected="false"> FAITH LIBRARY 2</button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link btn-primary" id="raGS&MD-tab" data-bs-toggle="tab" data-bs-target="#raGS&MD" type="button" role="tab" aria-controls="raGS&MD" aria-selected="false"> GOD'S SOVEREIGNTY & MAN'S DOMINION </button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link btn-secondary" id="raMMALS-tab" data-bs-toggle="tab" data-bs-target="#raMMALS" type="button" role="tab" aria-controls="raMMALS" aria-selected="false"> MAKING MARRIAGE A LOVE STORY</button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link btn-danger" id="raRR-tab" data-bs-toggle="tab" data-bs-target="#raRR" type="button" role="tab" aria-controls="raRR" aria-selected="false"> REDEMPTION REALITIES </button>
                  </li>
                   <li class="nav-item" role="presentation">
                    <button class="nav-link btn-warning" id="raSP-tab" data-bs-toggle="tab" data-bs-target="#raSP" type="button" role="tab" aria-controls="raSP" aria-selected="false"> SPIRITOLOGY </button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link btn-warning" id="raSF-tab" data-bs-toggle="tab" data-bs-target="#raSF" type="button" role="tab" aria-controls="raSF" aria-selected="false"> SUCCESS FOUNDATION </button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link btn-warning" id="raMC2nd-tab" data-bs-toggle="tab" data-bs-target="#raMC2nd" type="button" role="tab" aria-controls="raMC2nd" aria-selected="false"> MUSIC CLASS </button>
                  </li>
                </ul>
                <div class="tab-content" id="myTabContent">
                  <br>
                  <br>
                  <div class="tab-pane fade show active" id="raBRSM" role="tabpanel" aria-labelledby="raBRSM-tab">
                    <div class="table-responsive">
                      <table class="display" id="raBIBLERESEARCH" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col"></th>
                             <th scope="col"></th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>


                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          // $studID=$_SESSION['userID'];
                          
                          $grades ="SELECT f.studentID as studRA2nd,CONCAT(lg.username ,' - ',st.lastname,', ',st.firstname,'. ',st.MI) AS StudNameRA2nd,F.finals AS finalRA2nd, f.subjectID as subjRA2nd 
                            FROM `tbl_finals` f
                            INNER JOIN tbl_student as st on f.studentID=st.sID
                             INNER JOIN tbl_login as lg on st.sID = lg.userID
                             WHERE f.subjectID='1009'  AND f.trimester='2'
                             ORDER by StudNameRA2nd asc;";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td style="text-align:right;color: red;font-style: italic;"> GRADE : </td>
                              <td> <?=$rowgrades['StudNameRA2nd'];?>  </td>
                            <td> <?=$rowgrades['finalRA2nd'];?> </td>
                            <td> <?=$rowgrades['studRA2nd'];?>  </td>
                            <td> <?=$rowgrades['subjRA2nd'];?>  </td>
                             <td> <button type="button" id="editdeletebtnforRA2nd" class="btn btn-primary editdeletebtnforRA2nd" data-bs-toggle="modal" data-bs-target="#editdeletemodalforRA2nd"><i class="ri-edit-2-fill"></i></button> </td>
                            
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
                  <div class="tab-pane fade" id="raCMinSC" role="tabpanel" aria-labelledby="raCMinSC-tab">
                    <div class="table-responsive">
                      <table class="display" id="raCHILDRENS" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col"></th>
                             <th scope="col"></th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>


                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          // $studID=$_SESSION['userID'];
                          
                          $grades ="SELECT f.studentID as studRA2nd,CONCAT(lg.username ,' - ',st.lastname,', ',st.firstname,'. ',st.MI) AS StudNameRA2nd,F.finals AS finalsRA2nd, f.subjectID as subjRA2nd 
                            FROM `tbl_finals` f
                            INNER JOIN tbl_student as st on f.studentID=st.sID
                             INNER JOIN tbl_login as lg on st.sID = lg.userID
                             WHERE f.subjectID='1010' AND f.trimester='2'
                             ORDER by StudNameRA2nd asc;";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td style="text-align:right;color: red;font-style: italic;"> GRADE : </td>
                              <td> <?=$rowgrades['StudNameRA2nd'];?>  </td>
                            <td> <?=$rowgrades['finalsRA2nd'];?> </td>
                            <td> <?=$rowgrades['studRA2nd'];?>  </td>
                            <td> <?=$rowgrades['subjRA2nd'];?>  </td>
                             <td> <button type="button" id="editdeletebtnforRA2nd" class="btn btn-primary editdeletebtnforRA2nd" data-bs-toggle="modal" data-bs-target="#editdeletemodalforRA2nd"><i class="ri-edit-2-fill"></i></button> </td>
                            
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
                  <div class="tab-pane fade" id="raCAWR" role="tabpanel" aria-labelledby="raCAWR-tab">
                    <div class="table-responsive">
                      <table class="display" id="raChristianity" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col"></th>
                             <th scope="col"></th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>


                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          // $studID=$_SESSION['userID'];
                          
                          $grades ="SELECT f.studentID as studRA2nd,CONCAT(lg.username ,' - ',st.lastname,', ',st.firstname,'. ',st.MI) AS StudNameRA2nd,F.finals AS finalsRA2nd, f.subjectID as subjRA2nd 
                            FROM `tbl_finals` f
                            INNER JOIN tbl_student as st on f.studentID=st.sID
                             INNER JOIN tbl_login as lg on st.sID = lg.userID
                             WHERE f.subjectID='1011' AND f.trimester='2'
                             ORDER by StudNameRA2nd asc;";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td style="text-align:right;color: red;font-style: italic;"> GRADE : </td>
                              <td> <?=$rowgrades['StudNameRA2nd'];?>  </td>
                            <td> <?=$rowgrades['finalsRA2nd'];?> </td>
                            <td> <?=$rowgrades['studRA2nd'];?>  </td>
                            <td> <?=$rowgrades['subjRA2nd'];?>  </td>
                             <td> <button type="button" id="editdeletebtnforRA2nd" class="btn btn-primary editdeletebtnforRA2nd" data-bs-toggle="modal" data-bs-target="#editdeletemodalforRA2nd"><i class="ri-edit-2-fill"></i></button> </td>
                            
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
                  <div class="tab-pane fade" id="raFL2" role="tabpanel" aria-labelledby="raFL2-tab">
                    <div class="table-responsive">
                      <table class="display" id="raFaithLanguage2" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col"></th>
                             <th scope="col"></th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>


                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          // $studID=$_SESSION['userID'];
                          
                          $grades ="SELECT f.studentID as studRA2nd,CONCAT(lg.username ,' - ',st.lastname,', ',st.firstname,'. ',st.MI) AS StudNameRA2nd,F.finals AS finalsRA2nd, f.subjectID as subjRA2nd 
                            FROM `tbl_finals` f
                            INNER JOIN tbl_student as st on f.studentID=st.sID
                             INNER JOIN tbl_login as lg on st.sID = lg.userID
                             WHERE f.subjectID='1012' AND f.trimester='2'
                             ORDER by StudNameRA2ND asc;";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td style="text-align:right;color: red;font-style: italic;"> GRADE : </td>
                              <td> <?=$rowgrades['StudNameRA2nd'];?>  </td>
                            <td> <?=$rowgrades['finalsRA2nd'];?> </td>
                            <td> <?=$rowgrades['studRA2nd'];?>  </td>
                            <td> <?=$rowgrades['subjRA2nd'];?>  </td>
                             <td> <button type="button" id="editdeletebtnforRA2nd" class="btn btn-primary editdeletebtnforRA2nd" data-bs-toggle="modal" data-bs-target="#editdeletemodalforRA2nd"><i class="ri-edit-2-fill"></i></button> </td>
                            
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
                    </div></div>
                  <div class="tab-pane fade" id="raGS&MD" role="tabpanel" aria-labelledby="raGS&MD-tab">
                    <div class="table-responsive">
                      <table class="display" id="raGODS" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col"></th>
                             <th scope="col"></th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>


                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          // $studID=$_SESSION['userID'];
                          
                          $grades ="SELECT f.studentID as studRA2nd,CONCAT(lg.username ,' - ',st.lastname,', ',st.firstname,'. ',st.MI) AS StudNameRA2nd,F.finals AS finalsRA2nd, f.subjectID as subjRA2nd 
                            FROM `tbl_finals` f
                            INNER JOIN tbl_student as st on f.studentID=st.sID
                             INNER JOIN tbl_login as lg on st.sID = lg.userID
                             WHERE f.subjectID='1013' AND f.trimester='2'
                             ORDER by StudNameRA2nd asc;";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td style="text-align:right;color: red;font-style: italic;"> GRADE : </td>
                              <td> <?=$rowgrades['StudNameRA2nd'];?>  </td>
                            <td> <?=$rowgrades['finalsRA2nd'];?> </td>
                            <td> <?=$rowgrades['studRA2nd'];?>  </td>
                            <td> <?=$rowgrades['subjRA2nd'];?>  </td>
                             <td> <button type="button" id="editdeletebtnforRA2nd" class="btn btn-primary editdeletebtnforRA2nd" data-bs-toggle="modal" data-bs-target="#editdeletemodalforRA2nd"><i class="ri-edit-2-fill"></i></button> </td>
                            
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
                  <div class="tab-pane fade" id="raMMALS" role="tabpanel" aria-labelledby="raMMALS-tab">
                    <div class="table-responsive">
                      <table class="display" id="raMakingmarriage" width="100%">
                       <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col"></th>
                             <th scope="col"></th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>


                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          // $studID=$_SESSION['userID'];
                          
                          $grades ="SELECT f.studentID as studRA2nd,CONCAT(lg.username ,' - ',st.lastname,', ',st.firstname,'. ',st.MI) AS StudNameRA2nd,F.finals AS finalsRA2nd, f.subjectID as subjRA2nd 
                            FROM `tbl_finals` f
                            INNER JOIN tbl_student as st on f.studentID=st.sID
                             INNER JOIN tbl_login as lg on st.sID = lg.userID
                             WHERE f.subjectID='1014' AND f.trimester='2'
                             ORDER by StudNameRA2nd asc;";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td style="text-align:right;color: red;font-style: italic;"> GRADE : </td>
                              <td> <?=$rowgrades['StudNameRA2nd'];?>  </td>
                            <td> <?=$rowgrades['finalsRA2nd'];?> </td>
                            <td> <?=$rowgrades['studRA2nd'];?>  </td>
                            <td> <?=$rowgrades['subjRA2nd'];?>  </td>
                             <td> <button type="button" id="editdeletebtnforRA2nd" class="btn btn-primary editdeletebtnforRA2nd" data-bs-toggle="modal" data-bs-target="#editdeletemodalforRA2nd"><i class="ri-edit-2-fill"></i></button> </td>
                            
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
                  <div class="tab-pane fade" id="raRR" role="tabpanel" aria-labelledby="raRR-tab">
                    <div class="table-responsive">
                      <table class="display" id="raREDEMPTION" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col"></th>
                             <th scope="col"></th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>


                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          // $studID=$_SESSION['userID'];
                          
                          $grades ="SELECT f.studentID as studRA2nd,CONCAT(lg.username ,' - ',st.lastname,', ',st.firstname,'. ',st.MI) AS StudNameRA2nd,F.finals AS finalsRA2nd, f.subjectID as subjRA2nd 
                            FROM `tbl_finals` f
                            INNER JOIN tbl_student as st on f.studentID=st.sID
                             INNER JOIN tbl_login as lg on st.sID = lg.userID
                             WHERE f.subjectID='1015' AND f.trimester='2'
                             ORDER by StudNameRA2nd asc;";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td style="text-align:right;color: red;font-style: italic;"> GRADE : </td>
                              <td> <?=$rowgrades['StudNameRA2nd'];?>  </td>
                            <td> <?=$rowgrades['finalsRA2nd'];?> </td>
                            <td> <?=$rowgrades['studRA2nd'];?>  </td>
                            <td> <?=$rowgrades['subjRA2nd'];?>  </td>
                             <td> <button type="button" id="editdeletebtnforRA2nd" class="btn btn-primary editdeletebtnforRA2nd" data-bs-toggle="modal" data-bs-target="#editdeletemodalforRA2nd"><i class="ri-edit-2-fill"></i></button> </td>
                            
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
                  <div class="tab-pane fade" id="raSP" role="tabpanel" aria-labelledby="raSP-tab">
                    <div class="table-responsive">
                      <table class="display" id="raSPIRITOLOGY" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col"></th>
                             <th scope="col"></th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>


                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          // $studID=$_SESSION['userID'];
                          
                          $grades ="SELECT f.studentID as studRA2nd,CONCAT(lg.username ,' - ',st.lastname,', ',st.firstname,'. ',st.MI) AS StudNameRA2nd,F.finals AS finalsRA2nd, f.subjectID as subjRA2nd 
                            FROM `tbl_finals` f
                            INNER JOIN tbl_student as st on f.studentID=st.sID
                             INNER JOIN tbl_login as lg on st.sID = lg.userID
                             WHERE f.subjectID='1016' AND f.trimester='2'
                             ORDER by StudNameRA2nd asc;";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td style="text-align:right;color: red;font-style: italic;"> GRADE : </td>
                              <td> <?=$rowgrades['StudNameRA2nd'];?>  </td>
                            <td> <?=$rowgrades['finalsRA2nd'];?> </td>
                            <td> <?=$rowgrades['studRA2nd'];?>  </td>
                            <td> <?=$rowgrades['subjRA2nd'];?>  </td>
                             <td> <button type="button" id="editdeletebtnforRA2nd" class="btn btn-primary editdeletebtnforRA2nd" data-bs-toggle="modal" data-bs-target="#editdeletemodalforRA2nd"><i class="ri-edit-2-fill"></i></button> </td>
                            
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
                  <div class="tab-pane fade" id="raSF" role="tabpanel" aria-labelledby="raSF-tab">
                    <div class="table-responsive">
                      <table class="display" id="raSUCCESS" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col"></th>
                             <th scope="col"></th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>


                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          // $studID=$_SESSION['userID'];
                          
                          $grades ="SELECT f.studentID as studRA2nd,CONCAT(lg.username ,' - ',st.lastname,', ',st.firstname,'. ',st.MI) AS StudNameRA2nd,F.finals AS finalsRA2nd, f.subjectID as subjRA2nd 
                            FROM `tbl_finals` f
                            INNER JOIN tbl_student as st on f.studentID=st.sID
                             INNER JOIN tbl_login as lg on st.sID = lg.userID
                             WHERE f.subjectID='1017' AND f.trimester='2'
                             ORDER by StudNameRA2nd asc;";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td style="text-align:right;color: red;font-style: italic;"> GRADE : </td>
                              <td> <?=$rowgrades['StudNameRA2nd'];?>  </td>
                            <td> <?=$rowgrades['finalsRA2nd'];?> </td>
                            <td> <?=$rowgrades['studRA2nd'];?>  </td>
                            <td> <?=$rowgrades['subjRA2nd'];?>  </td>
                             <td> <button type="button" id="editdeletebtnforRA2nd" class="btn btn-primary editdeletebtnforRA2nd" data-bs-toggle="modal" data-bs-target="#editdeletemodalforRA2nd"><i class="ri-edit-2-fill"></i></button> </td>
                            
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
                  <div class="tab-pane fade" id="raMC2nd" role="tabpanel" aria-labelledby="raMC2nd-tab">
                    <div class="table-responsive">
                      <table class="display" id="raMusic2nd" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col"></th>
                             <th scope="col"></th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>


                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          // $studID=$_SESSION['userID'];
                          
                          $grades ="SELECT f.studentID as studRA2nd,CONCAT(lg.username ,' - ',st.lastname,', ',st.firstname,'. ',st.MI) AS StudNameRA2nd,F.finals AS finalsRA2nd, f.subjectID as subjRA2nd 
                            FROM `tbl_finals` f
                            INNER JOIN tbl_student as st on f.studentID=st.sID
                             INNER JOIN tbl_login as lg on st.sID = lg.userID
                             WHERE f.subjectID='1018' AND f.trimester='2'
                             ORDER by StudNameRA2nd asc;";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td style="text-align:right;color: red;font-style: italic;"> GRADE : </td>
                              <td> <?=$rowgrades['StudNameRA2nd'];?>  </td>
                            <td> <?=$rowgrades['finalsRA2nd'];?> </td>
                            <td> <?=$rowgrades['studRA2nd'];?>  </td>
                            <td> <?=$rowgrades['subjRA2nd'];?>  </td>
                             <td> <button type="button" id="editdeletebtnforRA" class="btn btn-primary editdeletebtnforRA" data-bs-toggle="modal" data-bs-target="#editdeletemodalforRA2nd"><i class="ri-edit-2-fill"></i></button> </td>
                            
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
                </div>
              </div>
            </div>
          </div>
        </div>
  </section>
</div>
<!-- OVERALL 3RD SEMESTER -->
<div class="collapse" id="collapse3rdsem_adminIT">
  <section class="section">
    <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title">  OVERALL GRADES - 3RD TRIMESTER </h5>
                <ul class="nav nav-tabs justify-content-center" id="myTab" role="tablist" width="100%">
                  <li class="nav-item" role="presentation">
                    <button class="nav-link active btn-primary" id="raAD-tab" data-bs-toggle="tab" data-bs-target="#raAD" type="button" role="tab" aria-controls="raAD" aria-selected="true">ANGELS AND DEMONS</button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link btn-secondary" id="raDM-tab" data-bs-toggle="tab" data-bs-target="#raDM" type="button" role="tab" aria-controls="raDM" aria-selected="false">DISCIPLESHIP AND MENTORING </button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link btn-danger" id="raFL1-tab" data-bs-toggle="tab" data-bs-target="#raFL1" type="button" role="tab" aria-controls="raFL1" aria-selected="false">FAITH LIBRARY 1</button>
                  </li>
                   <li class="nav-item" role="presentation">
                    <button class="nav-link btn-info" id="raFPT-tab" data-bs-toggle="tab" data-bs-target="#raFPT" type="button" role="tab" aria-controls="raFPT" aria-selected="false"> FOUNDATION OF PENTECOSTAL THEOLOGY</button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link btn-primary" id="raIWM-tab" data-bs-toggle="tab" data-bs-target="#raIWM" type="button" role="tab" aria-controls="raIWM" aria-selected="false"> INTRO TO WORLD MISSIONS </button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link btn-secondary" id="raLP-tab" data-bs-toggle="tab" data-bs-target="#raLP" type="button" role="tab" aria-controls="raLP" aria-selected="false"> LEADERSHIP PRINCIPLES </button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link btn-danger" id="raPNTP-tab" data-bs-toggle="tab" data-bs-target="#raPNTP" type="button" role="tab" aria-controls="raPNTP" aria-selected="false"> PRINCIPLES OF NEW TESTAMENT PRAYERS </button>
                  </li>
                   <li class="nav-item" role="presentation">
                    <button class="nav-link btn-warning" id="raSPrior-tab" data-bs-toggle="tab" data-bs-target="#raSPrior" type="button" role="tab" aria-controls="raSPrior" aria-selected="false"> SPIRITUAL PRIORITIES </button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link btn-warning" id="raSA-tab" data-bs-toggle="tab" data-bs-target="#raSA" type="button" role="tab" aria-controls="raSA" aria-selected="false"> SUBMISSION AND AUTHORITY </button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link btn-warning" id="raMC3rd-tab" data-bs-toggle="tab" data-bs-target="#raMC3rd" type="button" role="tab" aria-controls="raMC3rd" aria-selected="false"> MUSIC CLASS </button>
                  </li>

                </ul>
                <div class="tab-content" id="myTabContent">
                  <br>
                  <br>
                  <div class="tab-pane fade show active" id="raAD" role="tabpanel" aria-labelledby="raBRSM-tab">
                    <div class="table-responsive">
                      <table class="display" id="raangDe" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col"></th>
                             <th scope="col"></th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>


                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          // $studID=$_SESSION['userID'];
                          
                          $grades ="SELECT f.studentID as studRA3rd,CONCAT(lg.username ,' - ',st.lastname,', ',st.firstname,'. ',st.MI) AS StudNameRA3rd,F.finals AS finalsRA3rd, f.subjectID as subjRA3rd 
                            FROM `tbl_finals` f
                            INNER JOIN tbl_student as st on f.studentID=st.sID
                             INNER JOIN tbl_login as lg on st.sID = lg.userID
                             WHERE f.subjectID='1019' AND f.trimester='3'
                             ORDER by StudNameRA3rd asc;";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td style="text-align:right;color: red;font-style: italic;"> GRADE : </td>
                              <td> <?=$rowgrades['StudNameRA3rd'];?>  </td>
                            <td> <?=$rowgrades['finalsRA3rd'];?> </td>
                            <td> <?=$rowgrades['studRA3rd'];?>  </td>
                            <td> <?=$rowgrades['subjRA3rd'];?>  </td>
                             <td> <button type="button" id="editdeletebtnforRA3rd" class="btn btn-primary editdeletebtnforRA3rd" data-bs-toggle="modal" data-bs-target="#editdeletemodalforRA3rd"><i class="ri-edit-2-fill"></i></button> </td>
                            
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
                  <div class="tab-pane fade" id="raDM" role="tabpanel" aria-labelledby="raDM-tab">
                    <div class="table-responsive">
                      <table class="display" id="radisMen" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col"></th>
                             <th scope="col"></th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>


                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          // $studID=$_SESSION['userID'];

                            $grades ="SELECT f.studentID as studRA3rd,CONCAT(lg.username ,' - ',st.lastname,', ',st.firstname,'. ',st.MI) AS StudNameRA3rd,F.finals AS finalsRA3rd, f.subjectID as subjRA3rd 
                            FROM `tbl_finals` f
                            INNER JOIN tbl_student as st on f.studentID=st.sID
                             INNER JOIN tbl_login as lg on st.sID = lg.userID
                             WHERE f.subjectID='1020' AND f.trimester='3'
                             ORDER by StudNameRA3rd asc;";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td style="text-align:right;color: red;font-style: italic;"> GRADE : </td>
                              <td> <?=$rowgrades['StudNameRA3rd'];?>  </td>
                            <td> <?=$rowgrades['finalsRA3rd'];?> </td>
                            <td> <?=$rowgrades['studRA3rd'];?>  </td>
                            <td> <?=$rowgrades['subjRA3rd'];?>  </td>
                             <td> <button type="button" id="editdeletebtnforRA3rd" class="btn btn-primary editdeletebtnforRA3rd" data-bs-toggle="modal" data-bs-target="#editdeletemodalforRA3rd"><i class="ri-edit-2-fill"></i></button> </td>
                            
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
                  <div class="tab-pane fade" id="raFL1" role="tabpanel" aria-labelledby="raFL1-tab">
                    <div class="table-responsive">
                      <table class="display" id="raFaithLib1" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col"></th>
                             <th scope="col"></th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>


                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          // $studID=$_SESSION['userID'];
                          
                          $grades ="SELECT f.studentID as studRA3rd,CONCAT(lg.username ,' - ',st.lastname,', ',st.firstname,'. ',st.MI) AS StudNameRA3rd,F.finals AS finalsRA3rd, f.subjectID as subjRA3rd 
                            FROM `tbl_finals` f
                            INNER JOIN tbl_student as st on f.studentID=st.sID
                             INNER JOIN tbl_login as lg on st.sID = lg.userID
                             WHERE f.subjectID='1021' AND f.trimester='3'
                             ORDER by StudNameRA3rd asc;";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td style="text-align:right;color: red;font-style: italic;"> GRADE : </td>
                              <td> <?=$rowgrades['StudNameRA3rd'];?>  </td>
                            <td> <?=$rowgrades['finalsRA3rd'];?> </td>
                            <td> <?=$rowgrades['studRA3rd'];?>  </td>
                            <td> <?=$rowgrades['subjRA3rd'];?>  </td>
                             <td> <button type="button" id="editdeletebtnforRA3rd" class="btn btn-primary editdeletebtnforRA3rd" data-bs-toggle="modal" data-bs-target="#editdeletemodalforRA3rd"><i class="ri-edit-2-fill"></i></button> </td>
                            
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
                  <div class="tab-pane fade" id="raFPT" role="tabpanel" aria-labelledby="raFPT-tab">
                    <div class="table-responsive">
                      <table class="display" id="rafpentheo" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col"></th>
                             <th scope="col"></th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>


                          </tr>
                        </thead>
                        <tbody>
                           <?php
                          // $studID=$_SESSION['userID'];
                          
                          $grades ="SELECT f.studentID as studRA3rd,CONCAT(lg.username ,' - ',st.lastname,', ',st.firstname,'. ',st.MI) AS StudNameRA3rd,F.finals AS finalsRA3rd, f.subjectID as subjRA3rd 
                            FROM `tbl_finals` f
                            INNER JOIN tbl_student as st on f.studentID=st.sID
                             INNER JOIN tbl_login as lg on st.sID = lg.userID
                             WHERE f.subjectID='1022' AND f.trimester='3'
                             ORDER by StudNameRA3rd asc;";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td style="text-align:right;color: red;font-style: italic;"> GRADE : </td>
                              <td> <?=$rowgrades['StudNameRA3rd'];?>  </td>
                            <td> <?=$rowgrades['finalsRA3rd'];?> </td>
                            <td> <?=$rowgrades['studRA3rd'];?>  </td>
                            <td> <?=$rowgrades['subjRA3rd'];?>  </td>
                             <td> <button type="button" id="editdeletebtnforRA3rd" class="btn btn-primary editdeletebtnforRA3rd" data-bs-toggle="modal" data-bs-target="#editdeletemodalforRA3rd"><i class="ri-edit-2-fill"></i></button> </td>
                            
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
                    </div></div>
                  <div class="tab-pane fade" id="raIWM" role="tabpanel" aria-labelledby="raIWM-tab">
                    <div class="table-responsive">
                      <table class="display" id="raintworldmission" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col"></th>
                             <th scope="col"></th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>


                          </tr>
                        </thead>
                        <tbody>

                         <?php
                          // $studID=$_SESSION['userID'];
                          
                          $grades ="SELECT f.studentID as studRA3rd,CONCAT(lg.username ,' - ',st.lastname,', ',st.firstname,'. ',st.MI) AS StudNameRA3rd,F.finals AS finalsRA3rd, f.subjectID as subjRA3rd 
                            FROM `tbl_finals` f
                            INNER JOIN tbl_student as st on f.studentID=st.sID
                             INNER JOIN tbl_login as lg on st.sID = lg.userID
                             WHERE f.subjectID='1023' AND f.trimester='3'
                             ORDER by StudNameRA3rd asc;";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td style="text-align:right;color: red;font-style: italic;"> GRADE : </td>
                              <td> <?=$rowgrades['StudNameRA3rd'];?>  </td>
                            <td> <?=$rowgrades['finalsRA3rd'];?> </td>
                            <td> <?=$rowgrades['studRA3rd'];?>  </td>
                            <td> <?=$rowgrades['subjRA3rd'];?>  </td>
                             <td> <button type="button" id="editdeletebtnforRA3rd" class="btn btn-primary editdeletebtnforRA3rd" data-bs-toggle="modal" data-bs-target="#editdeletemodalforRA3rd"><i class="ri-edit-2-fill"></i></button> </td>
                            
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
                  <div class="tab-pane fade" id="raLP" role="tabpanel" aria-labelledby="raLP-tab">
                    <div class="table-responsive">
                      <table class="display" id="raLprinciple" width="100%">
                       <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col"></th>
                             <th scope="col"></th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>


                          </tr>
                        </thead>
                        <tbody>
                          
                         <?php
                          // $studID=$_SESSION['userID'];
                          
                          $grades ="SELECT f.studentID as studRA3rd,CONCAT(lg.username ,' - ',st.lastname,', ',st.firstname,'. ',st.MI) AS StudNameRA3rd,F.finals AS finalsRA3rd, f.subjectID as subjRA3rd 
                            FROM `tbl_finals` f
                            INNER JOIN tbl_student as st on f.studentID=st.sID
                             INNER JOIN tbl_login as lg on st.sID = lg.userID
                             WHERE f.subjectID='1024' AND f.trimester='3'
                             ORDER by StudNameRA3rd asc;";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td style="text-align:right;color: red;font-style: italic;"> GRADE : </td>
                              <td> <?=$rowgrades['StudNameRA3rd'];?>  </td>
                            <td> <?=$rowgrades['finalsRA3rd'];?> </td>
                            <td> <?=$rowgrades['studRA3rd'];?>  </td>
                            <td> <?=$rowgrades['subjRA3rd'];?>  </td>
                             <td> <button type="button" id="editdeletebtnforRA3rd" class="btn btn-primary editdeletebtnforRA3rd" data-bs-toggle="modal" data-bs-target="#editdeletemodalforRA3rd"><i class="ri-edit-2-fill"></i></button> </td>
                            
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
                  <div class="tab-pane fade" id="raPNTP" role="tabpanel" aria-labelledby="raPNTP-tab">
                    <div class="table-responsive">
                      <table class="display" id="rapNTPrayers" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col"></th>
                             <th scope="col"></th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>


                          </tr>
                        </thead>
                        <tbody>
                         <?php
                          // $studID=$_SESSION['userID'];
                          
                          $grades ="SELECT f.studentID as studRA3rd,CONCAT(lg.username ,' - ',st.lastname,', ',st.firstname,'. ',st.MI) AS StudNameRA3rd,F.finals AS finalsRA3rd, f.subjectID as subjRA3rd 
                            FROM `tbl_finals` f
                            INNER JOIN tbl_student as st on f.studentID=st.sID
                             INNER JOIN tbl_login as lg on st.sID = lg.userID
                             WHERE f.subjectID='1025' AND f.trimester='3'
                             ORDER by StudNameRA3rd asc;";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td style="text-align:right;color: red;font-style: italic;"> GRADE : </td>
                              <td> <?=$rowgrades['StudNameRA3rd'];?>  </td>
                            <td> <?=$rowgrades['finalsRA3rd'];?> </td>
                            <td> <?=$rowgrades['studRA3rd'];?>  </td>
                            <td> <?=$rowgrades['subjRA3rd'];?>  </td>
                             <td> <button type="button" id="editdeletebtnforRA3rd" class="btn btn-primary editdeletebtnforRA3rd" data-bs-toggle="modal" data-bs-target="#editdeletemodalforRA3rd"><i class="ri-edit-2-fill"></i></button> </td>
                            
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
                  <div class="tab-pane fade" id="raSPrior" role="tabpanel" aria-labelledby="raSPrior-tab">
                    <div class="table-responsive">
                      <table class="display" id="raspriorities" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col"></th>
                             <th scope="col"></th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>


                          </tr>
                        </thead>
                        <tbody>
                         <?php
                          // $studID=$_SESSION['userID'];
                          
                          $grades ="SELECT f.studentID as studRA3rd,CONCAT(lg.username ,' - ',st.lastname,', ',st.firstname,'. ',st.MI) AS StudNameRA3rd,F.finals AS finalsRA3rd, f.subjectID as subjRA3rd 
                            FROM `tbl_finals` f
                            INNER JOIN tbl_student as st on f.studentID=st.sID
                             INNER JOIN tbl_login as lg on st.sID = lg.userID
                             WHERE f.subjectID='1026' AND f.trimester='3'
                             ORDER by StudNameRA3rd asc;";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td style="text-align:right;color: red;font-style: italic;"> GRADE : </td>
                              <td> <?=$rowgrades['StudNameRA3rd'];?>  </td>
                            <td> <?=$rowgrades['finalsRA3rd'];?> </td>
                            <td> <?=$rowgrades['studRA3rd'];?>  </td>
                            <td> <?=$rowgrades['subjRA3rd'];?>  </td>
                             <td> <button type="button" id="editdeletebtnforRA3rd" class="btn btn-primary editdeletebtnforRA3rd" data-bs-toggle="modal" data-bs-target="#editdeletemodalforRA3rd"><i class="ri-edit-2-fill"></i></button> </td>
                            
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
                  <div class="tab-pane fade" id="raSA" role="tabpanel" aria-labelledby="raSA-tab">
                    <div class="table-responsive">
                      <table class="display" id="rasubandauth" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col"></th>
                             <th scope="col"></th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>


                          </tr>
                        </thead>
                        <tbody>
                         <?php
                          // $studID=$_SESSION['userID'];
                          
                          $grades ="SELECT f.studentID as studRA3rd,CONCAT(lg.username ,' - ',st.lastname,', ',st.firstname,'. ',st.MI) AS StudNameRA3rd,F.finals AS finalsRA3rd, f.subjectID as subjRA3rd 
                            FROM `tbl_finals` f
                            INNER JOIN tbl_student as st on f.studentID=st.sID
                             INNER JOIN tbl_login as lg on st.sID = lg.userID
                             WHERE f.subjectID='1027' AND f.trimester='3'
                             ORDER by StudNameRA3rd asc;";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td style="text-align:right;color: red;font-style: italic;"> GRADE : </td>
                              <td> <?=$rowgrades['StudNameRA3rd'];?>  </td>
                            <td> <?=$rowgrades['finalsRA3rd'];?> </td>
                            <td> <?=$rowgrades['studRA3rd'];?>  </td>
                            <td> <?=$rowgrades['subjRA3rd'];?>  </td>
                             <td> <button type="button" id="editdeletebtnforRA3rd" class="btn btn-primary editdeletebtnforRA3rd" data-bs-toggle="modal" data-bs-target="#editdeletemodalforRA3rd"><i class="ri-edit-2-fill"></i></button> </td>
                            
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
                  <div class="tab-pane fade" id="raMC3rd" role="tabpanel" aria-labelledby="raMC3rd-tab">
                    <div class="table-responsive">
                      <table class="display" id="ramusicclass3rd" width="100%">
                        <thead>
                          <tr>
                            <!-- <th scope="col">#</th> -->
                            <!-- <th scope="col">SUBJECT</th> -->
                            <th scope="col"></th>
                             <th scope="col"></th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>
                            <th scope="col">  </th>


                          </tr>
                        </thead>
                        <tbody>
                         <?php
                          // $studID=$_SESSION['userID'];
                          
                          $grades ="SELECT f.studentID as studRA3rd,CONCAT(lg.username ,' - ',st.lastname,', ',st.firstname,'. ',st.MI) AS StudNameRA3rd,F.finals AS finalsRA3rd, f.subjectID as subjRA3rd 
                            FROM `tbl_finals` f
                            INNER JOIN tbl_student as st on f.studentID=st.sID
                             INNER JOIN tbl_login as lg on st.sID = lg.userID
                             WHERE f.subjectID='1028' AND f.trimester='3'
                             ORDER by StudNameRA3rd asc;";

                            $query_grades = mysqli_query($conn,$grades) or 
                              die (mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc())
                            {
                          ?>
                          <tr>
                            <!-- <th scope="row"> <?=$rowgrades['ida'];?> </th> -->
                            <!-- <th scope="row"> <?=$rowgrades['subjtitle'];?> </th> -->
                            <td style="text-align:right;color: red;font-style: italic;"> GRADE : </td>
                              <td> <?=$rowgrades['StudNameRA3rd'];?>  </td>
                            <td> <?=$rowgrades['finalsRA3rd'];?> </td>
                            <td> <?=$rowgrades['studRA3rd'];?>  </td>
                            <td> <?=$rowgrades['subjRA3rd'];?>  </td>
                             <td> <button type="button" id="editdeletebtnforRA3rd" class="btn btn-primary editdeletebtnforRA3rd" data-bs-toggle="modal" data-bs-target="#editdeletemodalforRA3rd"><i class="ri-edit-2-fill"></i></button> </td>
                            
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
                </div>
              </div>
            </div>
          </div>
        </div>
  </section>
</div>


<!-- OVERALL 4TH SEMESTER -->
<div class="collapse" id="collapse4thsem_adminIT">
  <section class="section">
    <div class="row">
      <div class="col-lg-12">
        <div class="card">
          <div class="card-body">
            <h5 class="card-title">OVERALL GRADES - 4TH TRIMESTER</h5>

            <!-- NAV TABS -->
            <ul class="nav nav-tabs justify-content-center" id="myTab" role="tablist" width="100%">
              <li class="nav-item"><button class="nav-link active btn-primary" id="raES-tab" data-bs-toggle="tab" data-bs-target="#raES" type="button">ESCHATOLOGY</button></li>
              <li class="nav-item"><button class="nav-link btn-secondary" id="rachis-tab" data-bs-toggle="tab" data-bs-target="#rachis" type="button">CHURCH HISTORY</button></li>
              <li class="nav-item"><button class="nav-link btn-danger" id="raCMNG-tab" data-bs-toggle="tab" data-bs-target="#raCMNG" type="button">CHURCH MANAGEMENT</button></li>
              <li class="nav-item"><button class="nav-link btn-info" id="raBC-tab" data-bs-toggle="tab" data-bs-target="#raBC" type="button">BLOOD COVENANT</button></li>
              <li class="nav-item"><button class="nav-link btn-primary" id="raOTS-tab" data-bs-toggle="tab" data-bs-target="#raOTS" type="button">OLD TESTAMENT SURVEY</button></li>
              <li class="nav-item"><button class="nav-link btn-secondary" id="raDoR-tab" data-bs-toggle="tab" data-bs-target="#raDoR" type="button">DOCTRINE OF RIGHTEOUSNESS</button></li>
              <li class="nav-item"><button class="nav-link btn-danger" id="raSGPrin-tab" data-bs-toggle="tab" data-bs-target="#raSGPrin" type="button">SPIRITUAL GROWTH PRINCIPLES</button></li>
              <li class="nav-item"><button class="nav-link btn-warning" id="raGoJ-tab" data-bs-toggle="tab" data-bs-target="#raGoJ" type="button">GOSPEL OF JOHN</button></li>
              <li class="nav-item"><button class="nav-link btn-primary" id="raLeT-tab" data-bs-toggle="tab" data-bs-target="#raLeT" type="button">LEADERSHIP AND TEAMWORK</button></li>
              <li class="nav-item"><button class="nav-link btn-info" id="raMC4th-tab" data-bs-toggle="tab" data-bs-target="#raMC4th" type="button">MUSIC CLASS</button></li>
            </ul>

            <div class="tab-content" id="myTabContent">
              <br><br>

              <?php
                // [tabID, tableID, modalID, subjectID, subjectLabel]
                $subjects = [
                    ["raES", "raEsca", "editdeletemodalforRAEsca", "1029", "Eschatology"],
                    ["rachis", "rachurhist", "editdeletemodalforRAHist", "1030", "Church History"],
                    ["raCMNG", "raCManagement", "editdeletemodalforRACMNG", "1031", "Church Management"],
                    ["raOTS", "raOTSuvey", "editdeletemodalforRAOTS", "1032", "Old Testament Survey"],
                    ["raBC", "raBCov", "editdeletemodalforRABC", "1033", "Blood Covenant"],
                    ["raDoR", "raDoRight", "editdeletemodalforRADRIGHT", "1034", "Doctrine of Righteousness"],
                    ["raSGPrin", "raSpiGPrin", "editdeletemodalforRASPIRIT", "1035", "Spiritual Growth Principles"],
                    ["raGoJ", "raGosOJohn", "editdeletemodalforRAGOS", "1036", "Gospel of John"],
                    ["raLeT", "raLeadATeam", "editdeletemodalforRALEAD", "1037", "Leadership and Teamwork"],
                    ["raMC4th", "raMusicClass4th", "editdeletemodalforMC4TH", "1038", "Music Class"],
                ];

                foreach ($subjects as $index => $subj) {
                    [$tabID, $tableID, $modalID, $subjectID, $label] = $subj;

                    // Make the first tab (Eschatology) active + visible
                    $activeClass = ($index === 0) ? "show active" : "";
                ?>
                    <!-- TAB CONTENT -->
                    <div class="tab-pane fade <?=$activeClass?>" id="<?=$tabID?>" role="tabpanel" aria-labelledby="<?=$tabID?>-tab">
                      <div class="table-responsive">
                        <table class="table display" id="<?=$tableID?>" width="100%">
                          <thead>
                            <tr>
                              <th>Label</th>
                              <th>Student Name</th>
                              <th>Final Grade</th>
                              <th>Student ID</th>
                              <th>Subject ID</th>
                              <th>Action</th>
                            </tr>
                          </thead>
                          <tbody>
                            <?php
                            $grades = "
                              SELECT f.studentID as stud,
                                    CONCAT(lg.username ,' - ',st.lastname,', ',st.firstname,'. ',st.MI) AS StudName,
                                    f.finals AS finals,
                                    f.subjectID as subj
                              FROM `tbl_finals` f
                              INNER JOIN tbl_student as st ON f.studentID=st.sID
                              INNER JOIN tbl_login as lg ON st.sID = lg.userID
                              WHERE f.subjectID='$subjectID' AND f.trimester='4'
                              ORDER BY StudName ASC;
                            ";

                            $query_grades = mysqli_query($conn,$grades) or die(mysqli_error($conn));
                            while($rowgrades=$query_grades->fetch_assoc()) {
                            ?>
                            <tr>
                              <td style="text-align:right;color:red;font-style:italic;">GRADE :</td>
                              <td><?=$rowgrades['StudName'];?></td>
                              <td><?=$rowgrades['finals'];?></td>
                              <td><?=$rowgrades['stud'];?></td>
                              <td><?=$rowgrades['subj'];?></td>
                              <td>
                                <button class="btn btn-sm btn-primary editdeletebtn" 
                                  data-bs-toggle="modal" 
                                  data-bs-target="#gradeModalRA"> Edit 
                                </button>

                              </td>
                            </tr>
                            <?php } ?>
                          </tbody>
                          <tfoot>
                            <tr>
                              <th>Label</th>
                              <th>Student Name</th>
                              <th>Final Grade</th>
                              <th>Student ID</th>
                              <th>Subject ID</th>
                              <th>Action</th>
                            </tr>
                          </tfoot>
                        </table>
                      </div>
                    </div>
                <?php } ?>

            </div>
          </div>
        </div>

      </div>  
    </div>
  </section>
</div>


<!-- OVERALL 5TH SEMESTER -->
<div class="collapse" id="collapse5thsem_adminIT">
  <section class="section">
    <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title">OVERALL GRADES - 5TH TRIMESTER</h5>

              <!-- NAV TABS -->
              <ul class="nav nav-tabs justify-content-center" id="myTab5" role="tablist">
                <?php
                $subjects5 = [
                  ["raLHonor", "raLifeHonor", "editdeletemodalLHonor", "1039", "Life of Honor"],
                  ["raHoBible", "raHistBible", "editdeletemodalHoBible", "1040", "History of the Bible"],
                  ["raDoChr", "raDoctrineChr", "editdeletemodalDoChr", "1041", "Doctrine of Christ"],
                  ["raCAdmin", "raChurchAdmin", "editdeletemodalCAdmin", "1042", "Church Administration"],
                  ["raMotHSpirit", "raHolySpirit", "editdeletemodalMotHSpirit", "1043", "Ministry of the Holy Spirit"],
                  ["raTG", "raTheGospels", "editdeletemodalTG", "1044", "The Gospels"],
                  ["raAotB", "raAuthorityBeliever", "editdeletemodalAotB", "1045", "Authority of the Believer"],
                  ["raUG", "raUnderstandingGrace", "editdeletemodalUG", "1046", "Understanding Grace"],
                  ["raChildM", "raChildrenMinistry", "editdeletemodalChildM", "1047", "Children’s Ministry"],
                  ["raMC5th", "raMusicClass5th", "editdeletemodalMC5th", "1048", "Music Class"],
                ];

                $first = true;
                foreach ($subjects5 as $subj) {
                  [$tabID, $tableID, $modalID, $subjectID, $label] = $subj;
                ?>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link <?= $first ? 'active btn-primary' : 'btn-secondary' ?>"
                            id="<?=$tabID?>-tab"
                            data-bs-toggle="tab"
                            data-bs-target="#<?=$tabID?>"
                            type="button"
                            role="tab">
                      <?=$label?>
                    </button>
                  </li>
                <?php $first = false; } ?>
              </ul>

              <!-- TAB CONTENT -->
              <div class="tab-content" id="myTabContent5">
                <br>
                <?php
                $first = true;
                foreach ($subjects5 as $subj) {
                  [$tabID, $tableID, $modalID, $subjectID, $label] = $subj;
                ?>
                  <div class="tab-pane fade <?= $first ? 'show active' : '' ?>" id="<?=$tabID?>" role="tabpanel">
                    <div class="table-responsive">
                      <table class="table display" id="<?=$tableID?>" width="100%">
                        <thead>
                          <tr>
                            <th>Label</th>
                            <th>Student Name</th>
                            <th>Final Grade</th>
                            <th>Student ID</th>
                            <th>Subject ID</th>
                            <th>Action</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          $grades = "
                            SELECT f.studentID as stud,
                                   CONCAT(lg.username ,' - ',st.lastname,', ',st.firstname,'. ',st.MI) AS StudName,
                                   f.finals AS finals,
                                   f.subjectID as subj
                            FROM tbl_finals f
                            INNER JOIN tbl_student st ON f.studentID=st.sID
                            INNER JOIN tbl_login lg ON st.sID = lg.userID
                            WHERE f.subjectID='$subjectID' AND f.trimester='5'
                            ORDER BY StudName ASC;
                          ";
                          $query = mysqli_query($conn,$grades) or die(mysqli_error($conn));
                          while($row = $query->fetch_assoc()) {
                          ?>
                          <tr>
                            <td style="text-align:right;color:red;font-style:italic;">GRADE :</td>
                            <td><?=$row['StudName'];?></td>
                            <td><?=$row['finals'];?></td>
                            <td><?=$row['stud'];?></td>
                            <td><?=$row['subj'];?></td>
                            <td>
                              <button class="btn btn-sm btn-primary editdeletebtn" 
                                  data-bs-toggle="modal" 
                                  data-bs-target="#gradeModalRA"> Edit 
                                </button>
                            </td>
                          </tr>
                          <?php } ?>
                        </tbody>
                        <tfoot>
                          <tr>
                            <th>Label</th>
                            <th>Student Name</th>
                            <th>Final Grade</th>
                            <th>Student ID</th>
                            <th>Subject ID</th>
                            <th>Action</th>
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                <?php $first = false; } ?>
              </div>
            </div>
          </div>

          </div>
        </div>
  </section>
</div>



<!-- OVERALL 6TH SEMESTER -->
<div class="collapse" id="collapse6thsem_adminIT">
  <section class="section">
    <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title">OVERALL GRADES - 6TH TRIMESTER</h5>

              <!-- NAV TABS -->
              <ul class="nav nav-tabs justify-content-center" id="myTab6" role="tablist">
                <?php
                $subjects6 = [
                  ["raDheal", "raDivineHealing", "editdeletemodalDheal", "1049", "Divine Healing"],
                  ["raBPrspty", "raBibProsperity", "editdeletemodalBPrspty", "1050", "Biblical Prosperity"],
                  ["raNTS", "raNewTestament", "editdeletemodalNTS", "1051", "New Testament Survey"],
                  ["raOTPoF", "raOldTestamentPoF", "editdeletemodalOTPoF", "1052", "Old Testament People of Faith"],
                  ["raBiM", "raBusinessMinistry", "editdeletemodalBiM", "1053", "Business in Ministry"],
                  ["raMGifts", "raMinistryGifts", "editdeletemodalMGifts", "1054", "Ministry Gifts"],
                  ["raSM", "raSupportMinistry", "editdeletemodalSM", "1055", "Supportive Ministry"],
                  ["raCaYM", "raChildYouthMinistry", "editdeletemodalCaYM", "1056", "Children & Youth Ministry"],
                  ["raMC6th", "raMusicClass6th", "editdeletemodalMC6th", "1058", "Music Class"],
                ];

                $first = true;
                foreach ($subjects6 as $subj) {
                  [$tabID, $tableID, $modalID, $subjectID, $label] = $subj;
                ?>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link <?= $first ? 'active btn-primary' : 'btn-secondary' ?>"
                            id="<?=$tabID?>-tab"
                            data-bs-toggle="tab"
                            data-bs-target="#<?=$tabID?>"
                            type="button"
                            role="tab">
                      <?=$label?>
                    </button>
                  </li>
                <?php $first = false; } ?>
              </ul>

              <!-- TAB CONTENT -->
              <div class="tab-content" id="myTabContent6">
                <br>
                <?php
                $first = true;
                foreach ($subjects6 as $subj) {
                  [$tabID, $tableID, $modalID, $subjectID, $label] = $subj;
                ?>
                  <div class="tab-pane fade <?= $first ? 'show active' : '' ?>" id="<?=$tabID?>" role="tabpanel">
                    <div class="table-responsive">
                      <table class="table display" id="<?=$tableID?>" width="100%">
                        <thead>
                          <tr>
                            <th>Label</th>
                            <th>Student Name</th>
                            <th>Final Grade</th>
                            <th>Student ID</th>
                            <th>Subject ID</th>
                            <th>Action</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          $grades = "
                            SELECT f.studentID as stud,
                                   CONCAT(lg.username ,' - ',st.lastname,', ',st.firstname,'. ',st.MI) AS StudName,
                                   f.finals AS finals,
                                   f.subjectID as subj
                            FROM tbl_finals f
                            INNER JOIN tbl_student st ON f.studentID=st.sID
                            INNER JOIN tbl_login lg ON st.sID = lg.userID
                            WHERE f.subjectID='$subjectID' AND f.trimester='6'
                            ORDER BY StudName ASC;
                          ";
                          $query = mysqli_query($conn,$grades) or die(mysqli_error($conn));
                          while($row = $query->fetch_assoc()) {
                          ?>
                          <tr>
                            <td style="text-align:right;color:red;font-style:italic;">GRADE :</td>
                            <td><?=$row['StudName'];?></td>
                            <td><?=$row['finals'];?></td>
                            <td><?=$row['stud'];?></td>
                            <td><?=$row['subj'];?></td>
                            <td>
                              <button class="btn btn-sm btn-primary editdeletebtn" 
                                  data-bs-toggle="modal" 
                                  data-bs-target="#gradeModalRA"> Edit 
                                </button>
                            </td>
                          </tr>
                          <?php } ?>
                        </tbody>
                        <tfoot>
                          <tr>
                            <th>Label</th>
                            <th>Student Name</th>
                            <th>Final Grade</th>
                            <th>Student ID</th>
                            <th>Subject ID</th>
                            <th>Action</th>
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                <?php $first = false; } ?>
              </div>
            </div>
          </div>

          </div>
        </div>
  </section>
</div>




  <?php } ?>

<?php
if($_SESSION['designation']=='RS')
{
?>



<!-- <section class="section">
          <div class="row">
            <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title"> SCORES </h5>
             

              <div class="table-responsive">
              <table class="table" id="student">
                <thead>
                  <tr>
                    <th scope="col">#</th>
                    <th scope="col">SUBJECT</th>
                    <th scope="col"> TITLE </th>
                    <th scope="col"> TOTAL SCORE </th>
                    <th scope="col"> SCORE </th>
                     <th scope="col">  </th> --

                  </tr>
                </thead>
                <tbody>
                  <?php
                  $sd=$_SESSION['userID'];
                  
                  $studgrades ="SELECT gd.*,ass.totalscore,ass.title,sj.title as subject FROM `tbl_grades` gd
                      inner join tbl_assessment ass on gd.titleID = ass.titleID
                      INNER JOIN tbl_subjects sj on ass.subjectID = sj.subjectid
                      where gd.studentID='$sd'";

                    $query_sdgrades = mysqli_query($conn,$studgrades) or 
                      die (mysqli_error($conn));
                    while($rowstud=$query_sdgrades->fetch_assoc())
                    {
                  ?>
                  <tr>
                    <th scope="row"> <?=$rowstud['id'];?> </th>
                    <td> <?=$rowstud['subject'];?>  </td>
                    <td> <?=$rowstud['title'];?>  </td>
                    <td> <?=$rowstud['totalscore'];?>  </td>
                    <td> <?=$rowstud['score'];?>  </td>
                    td>  <button type="button" id="viewmemberbtn" class="btn btn-primary viewmemberbtn" data-bs-toggle="modal" data-bs-target="#viewmemberdetailsmodal"><i class="bi bi-eye-fill"></i></button>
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
                  </tr>
                </tfoot>
              </table>
            </div>
             
            </div>
          </div>

        </div>
      </div>
    </section> 
 -->

 <div class="card">
            <div class="card-body">
              <h5 class="card-title"> <i> NOTE: </i>  </h5>
              <!-- <p> <code>.title</code> </p> -->

              <h6 style="text-align: LEFT;color:RED;font-style: italic;"> For INC grade, contact your subject teacher.  </h6>

            </div>
          </div>

<section class="section">
          <div class="row">
            <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title"> GRADES </h5>

              <nav>
                <div class="nav nav-tabs" id="nav-tab" role="tablist">
                  <button class="nav-link btn btn-primary active" id="nav-home-tab" data-bs-toggle="tab" data-bs-target="#nav-1st" type="button" role="tab" aria-controls="nav-home" aria-selected="true"> 1st Trimester </button>
                  <button class="nav-link btn btn-secondary" id="nav-2nd-tab" data-bs-toggle="tab" data-bs-target="#nav-2nd" type="button" role="tab" aria-controls="nav-2nd" aria-selected="false">2nd Trimester </button>
                  <button class="nav-link btn btn-success" id="nav-3rd-tab" data-bs-toggle="tab" data-bs-target="#nav-3rd" type="button" role="tab" aria-controls="nav-3rd " aria-selected="false">3rd Trimester </button>
                  <button class="nav-link btn btn-danger" id="nav-4th-tab" data-bs-toggle="tab" data-bs-target="#nav-4th" type="button" role="tab" aria-controls="nav-4th" aria-selected="false">4th Trimester </button>
                  <button class="nav-link btn btn-warning" id="nav-5th-tab" data-bs-toggle="tab" data-bs-target="#nav-5th" type="button" role="tab" aria-controls="nav-5th" aria-selected="false">5th Trimester </button>
                   <button class="nav-link btn btn-info" id="nav-6th-tab" data-bs-toggle="tab" data-bs-target="#nav-6th" type="button" role="tab" aria-controls="nav-6th" aria-selected="false">6th Trimester </button>
                </div>
              </nav>
              <br>
              <div class="tab-content" id="nav-tabContent">
                <div class="tab-pane fade show active" id="nav-1st" role="tabpanel" aria-labelledby="nav-home-tab">
                  <div class="table-responsive">
                    <table class="table" id="studentgrade1st">
                      <thead>
                        <tr>
                          <!-- <th scope="col">#</th> -->
                          <!-- <th scope="col"> STUDENT ID </th> -->
                          <th scope="col">SUBJECT</th>
                          <th scope="col" class="avg"> GRADE </th>
                          <!-- <th scope="col">  </th> -->

                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        $sd=$_SESSION['userID'];
                        
                        $grades ="SELECT f.id,s.sID,concat(s.lastname,', ',s.Firstname) as NAME,f.finals as Grade,ss.title 
                        FROM `tbl_student` s
                                  LEFT JOIN tbl_finals f on s.sID=f.studentID
                                  INNER JOIN tbl_subjects ss on f.subjectID=ss.subjectid
                                  WHERE f.studentID ='$sd' and f.trimester='1'";

                          $query_grades = mysqli_query($conn,$grades) or 
                            die (mysqli_error($conn));
                          while($rowgrades=$query_grades->fetch_assoc())
                          {
                        ?>
                        <tr>
                          <!-- <th scope="row"> <?=$rowgrades['id'];?> </th> -->
                          <!-- <td> <?=$rowgrades['sID'];?>  </td> -->
                          <td> <?=$rowgrades['title'];?>  </td>
                            <?PHP
                          IF($rowgrades['Grade'] < 75)
                          {
                            ?>
                             <td> <span style="color:red;"> INC </span>  </td>
                             <?php
                          }ELSE{
                            ?>
                            <?php ?>
                               <td> <?=$rowgrades['Grade'];?>  </td>
                               <?php
                          }
                          ?>
                         <!--  <td>  <button type="button" id="editdeletebtn" class="btn btn-primary editdeletebtn" data-bs-toggle="modal" data-bs-target="#editdeletemodal"><i class="ri-edit-2-fill"></i></button>
                          </td> -->
                        </tr>
                        <?php
                      }     
                      ?>
                      </tbody>
                      <tfoot>
                        <tr>
                            <!-- <th ></th> -->
                            <!-- <th></th> -->
                            <!-- <th></th> -->
                            <th style="text-align:right">Average:</th>        
                            <th></th>                    
                        </tr>
                      </tfoot>
                    </table>
                  </div>
                </div>
                <div class="tab-pane fade" id="nav-2nd" role="tabpanel" aria-labelledby="nav-2nd-tab">
                  <br>
                  <div class="table-responsive">
                    <table class="table" id="studentgrade2ND">
                      <thead>
                        <tr>
                          <!-- <th scope="col">#</th> -->
                          <!-- <th scope="col"> STUDENT ID </th> -->
                          <th scope="col">SUBJECT</th>
                          <th scope="col" class="avg"> GRADE </th>
                          <!-- <th scope="col">  </th> -->

                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        $sd=$_SESSION['userID'];
                        
                        $grades ="SELECT f.id,s.sID,concat(s.lastname,', ',s.Firstname) as NAME,f.finals as Grade,ss.title 
                        FROM `tbl_student` s
                                  LEFT JOIN tbl_finals f on s.sID=f.studentID
                                  INNER JOIN tbl_subjects ss on f.subjectID=ss.subjectid
                                  WHERE f.studentID ='$sd' and f.trimester='2'";

                          $query_grades = mysqli_query($conn,$grades) or 
                            die (mysqli_error($conn));
                          while($rowgrades=$query_grades->fetch_assoc())
                          {
                        ?>
                        <tr>
                          <!-- <th scope="row"> <?=$rowgrades['id'];?> </th> -->
                          <!-- <td> <?=$rowgrades['sID'];?>  </td> -->
                          <td> <?=$rowgrades['title'];?>  </td>
                            <?PHP
                          IF($rowgrades['Grade'] < 75)
                          {
                            ?>
                             <td> <span style="color:red;"> INC </span>  </td>
                             <?php
                          }
                          ELSE{
                            ?>
                            <?php ?>
                               <td> <?=$rowgrades['Grade'];?>  </td>
                               <?php
                          }
                          ?>
                         <!--  <td>  <button type="button" id="editdeletebtn" class="btn btn-primary editdeletebtn" data-bs-toggle="modal" data-bs-target="#editdeletemodal"><i class="ri-edit-2-fill"></i></button>
                          </td> -->
                        </tr>
                        <?php
                      }     
                      ?>
                      </tbody>
                      <tfoot>
                        <tr>
                            <!-- <th ></th> -->
                            <!-- <th></th> -->
                            <!-- <th></th> -->
                            <!-- <th></th> -->
                            <th style="text-align:right">Average:</th>        
                            <th></th> 
                        </tr>
                      </tfoot>
                    </table>
                  </div>
                </div>
                <div class="tab-pane fade" id="nav-3rd" role="tabpanel" aria-labelledby="nav-3rd-tab">
                  <br>
                  <div class="table-responsive">
                    <table class="table" id="studentgrade3RD">
                      <thead>
                        <tr>
                          <!-- <th scope="col">#</th> -->
                          <!-- <th scope="col"> STUDENT ID </th> -->
                          <th scope="col">SUBJECT</th>
                          <th scope="col" class="avg"> GRADE </th>
                          <!-- <th scope="col">  </th> -->

                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        $sd=$_SESSION['userID'];
                        
                        $grades ="SELECT f.id,s.sID,concat(s.lastname,', ',s.Firstname) as NAME,f.finals as Grade,ss.title 
                        FROM `tbl_student` s
                                  LEFT JOIN tbl_finals f on s.sID=f.studentID
                                  INNER JOIN tbl_subjects ss on f.subjectID=ss.subjectid
                                  WHERE f.studentID ='$sd' and f.trimester='3'";

                          $query_grades = mysqli_query($conn,$grades) or 
                            die (mysqli_error($conn));
                          while($rowgrades=$query_grades->fetch_assoc())
                          {
                        ?>
                        <tr>
                          <!-- <th scope="row"> <?=$rowgrades['id'];?> </th> -->
                          <!-- <td> <?=$rowgrades['sID'];?>  </td> -->
                          <td> <?=$rowgrades['title'];?>  </td>
                            <?PHP
                          IF($rowgrades['Grade'] < 75)
                          {
                            ?>
                             <td> <span style="color:red;"> INC </span>  </td>
                             <?php
                          }ELSE{
                            ?>
                            <?php ?>
                               <td> <?=$rowgrades['Grade'];?>  </td>
                               <?php
                          }
                          ?>
                         <!--  <td>  <button type="button" id="editdeletebtn" class="btn btn-primary editdeletebtn" data-bs-toggle="modal" data-bs-target="#editdeletemodal"><i class="ri-edit-2-fill"></i></button>
                          </td> -->
                        </tr>
                        <?php
                      }     
                      ?>
                      </tbody>
                      <tfoot>
                        <tr>
                            <!-- <th ></th> -->
                            <!-- <th></th> -->
                            <!-- <th></th> -->
                            <th style="text-align:right">Average:</th>        
                            <th></th>                    
                        </tr>
                      </tfoot>
                    </table>
                  </div>
                </div>
                 <div class="tab-pane fade" id="nav-4th" role="tabpanel" aria-labelledby="nav-4th-tab">
                    <br>
                  <div class="table-responsive">
                    <table class="table" id="studentgrade4TH">
                      <thead>
                        <tr>
                          <!-- <th scope="col">#</th> -->
                          <!-- <th scope="col"> STUDENT ID </th> -->
                          <th scope="col">SUBJECT</th>
                          <th scope="col" class="avg"> GRADE </th>
                          <!-- <th scope="col">  </th> -->

                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        $sd=$_SESSION['userID'];
                        
                        $grades ="SELECT f.id,s.sID,concat(s.lastname,', ',s.Firstname) as NAME,f.finals as Grade,ss.title 
                        FROM `tbl_student` s
                                  LEFT JOIN tbl_finals f on s.sID=f.studentID
                                  INNER JOIN tbl_subjects ss on f.subjectID=ss.subjectid
                                  WHERE f.studentID ='$sd' and f.trimester='4'";

                          $query_grades = mysqli_query($conn,$grades) or 
                            die (mysqli_error($conn));
                          while($rowgrades=$query_grades->fetch_assoc())
                          {
                        ?>
                        <tr>
                          <!-- <th scope="row"> <?=$rowgrades['id'];?> </th> -->
                          <!-- <td> <?=$rowgrades['sID'];?>  </td> -->
                          <td> <?=$rowgrades['title'];?>  </td>
                            <?PHP
                          IF($rowgrades['Grade'] < 75)
                          {
                            ?>
                             <td> <span style="color:red;"> INC </span>  </td>
                             <?php
                          }ELSE{
                            ?>
                            <?php ?>
                               <td> <?=$rowgrades['Grade'];?>  </td>
                               <?php
                          }
                          ?>
                         <!--  <td>  <button type="button" id="editdeletebtn" class="btn btn-primary editdeletebtn" data-bs-toggle="modal" data-bs-target="#editdeletemodal"><i class="ri-edit-2-fill"></i></button>
                          </td> -->
                        </tr>
                        <?php
                      }     
                      ?>
                      </tbody>
                      <tfoot>
                        <tr>
                            <!-- <th ></th> -->
                            <!-- <th></th> -->
                            <!-- <th></th> -->
                            <th style="text-align:right">Average:</th>        
                            <th></th>                    
                        </tr>
                      </tfoot>
                    </table>
                  </div>

                 </div>
                <div class="tab-pane fade" id="nav-5th" role="tabpanel" aria-labelledby="nav-5th-tab">
                  <br>
                  <div class="table-responsive">
                    <table class="table" id="studentgrade5TH">
                      <thead>
                        <tr>
                          <!-- <th scope="col">#</th> -->
                          <!-- <th scope="col"> STUDENT ID </th> -->
                          <th scope="col">SUBJECT</th>
                          <th scope="col" class="avg"> GRADE </th>
                          <!-- <th scope="col">  </th> -->

                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        $sd=$_SESSION['userID'];
                        
                        $grades ="SELECT f.id,s.sID,concat(s.lastname,', ',s.Firstname) as NAME,f.finals as Grade,ss.title 
                        FROM `tbl_student` s
                                  LEFT JOIN tbl_finals f on s.sID=f.studentID
                                  INNER JOIN tbl_subjects ss on f.subjectID=ss.subjectid
                                  WHERE f.studentID ='$sd' and f.trimester='5'";

                          $query_grades = mysqli_query($conn,$grades) or 
                            die (mysqli_error($conn));
                          while($rowgrades=$query_grades->fetch_assoc())
                          {
                        ?>
                        <tr>
                          <!-- <th scope="row"> <?=$rowgrades['id'];?> </th> -->
                          <!-- <td> <?=$rowgrades['sID'];?>  </td> -->
                          <td> <?=$rowgrades['title'];?>  </td>
                            <?PHP
                          IF($rowgrades['Grade'] < 75)
                          {
                            ?>
                             <td> <span style="color:red;"> INC </span>  </td>
                             <?php
                          }ELSE{
                            ?>
                            <?php ?>
                               <td> <?=$rowgrades['Grade'];?>  </td>
                               <?php
                          }
                          ?>
                         <!--  <td>  <button type="button" id="editdeletebtn" class="btn btn-primary editdeletebtn" data-bs-toggle="modal" data-bs-target="#editdeletemodal"><i class="ri-edit-2-fill"></i></button>
                          </td> -->
                        </tr>
                        <?php
                      }     
                      ?>
                      </tbody>
                      <tfoot>
                        <tr>
                            <!-- <th ></th> -->
                            <!-- <th></th> -->
                            <!-- <th></th> -->
                            <th style="text-align:right">Average:</th>        
                            <th></th>                    
                        </tr>
                      </tfoot>
                    </table>
                  </div>
                </div>
                 <div class="tab-pane fade" id="nav-6th" role="tabpanel" aria-labelledby="nav-6th-tab">
                   <br>
                  <div class="table-responsive">
                    <table class="table" id="studentgrade6TH">
                      <thead>
                        <tr>
                          <!-- <th scope="col">#</th> -->
                          <!-- <th scope="col"> STUDENT ID </th> -->
                          <th scope="col">SUBJECT</th>
                          <th scope="col" class="avg"> GRADE </th>
                          <!-- <th scope="col">  </th> -->

                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        $sd=$_SESSION['userID'];
                        
                        $grades ="SELECT f.id,s.sID,concat(s.lastname,', ',s.Firstname) as NAME,f.finals as Grade,ss.title 
                        FROM `tbl_student` s
                                  LEFT JOIN tbl_finals f on s.sID=f.studentID
                                  INNER JOIN tbl_subjects ss on f.subjectID=ss.subjectid
                                  WHERE f.studentID ='$sd' and f.trimester='6'";

                          $query_grades = mysqli_query($conn,$grades) or 
                            die (mysqli_error($conn));
                          while($rowgrades=$query_grades->fetch_assoc())
                          {
                        ?>
                        <tr>
                          <!-- <th scope="row"> <?=$rowgrades['id'];?> </th> -->
                          <!-- <td> <?=$rowgrades['sID'];?>  </td> -->
                          <td> <?=$rowgrades['title'];?>  </td>
                            <?PHP
                          IF($rowgrades['Grade'] < 75)
                          {
                            ?>
                             <td> <span style="color:red;"> INC </span>  </td>
                             <?php
                          }ELSE{
                            ?>
                            <?php ?>
                               <td> <?=$rowgrades['Grade'];?>  </td>
                               <?php
                          }
                          ?>
                         <!--  <td>  <button type="button" id="editdeletebtn" class="btn btn-primary editdeletebtn" data-bs-toggle="modal" data-bs-target="#editdeletemodal"><i class="ri-edit-2-fill"></i></button>
                          </td> -->
                        </tr>
                        <?php
                      }     
                      ?>
                      </tbody>
                      <tfoot>
                        <tr>
                            <!-- <th ></th> -->
                            <!-- <th></th> -->
                            <!-- <th></th> -->
                            <th style="text-align:right">Average:</th>        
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


<!-- Modal  -->
<div class="modal fade " id="editdeletemodalfinal"  tabindex="-1" role="dialog" 
  aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalCenterTitle"> SCORE </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action='editdelete_finalgrade.php' method='POST'>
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
            <input type="text" name="idStud" id="idStud" class="form-control" readonly>
          </div>
        </div> 
          <div class="row mb-3">
          <label for="inputText" class="col-sm-4 col-form-label"> NAME </label>
          <div class="col-sm-8">
            <input type="text" name="Stname" id="Stname" class="form-control" readonly>
          </div>
        </div>  
         <!--  <div class="row mb-3">
            <label for="inputText" class="col-sm-4 col-form-label"> NAME </label>
            <div class="col-sm-8">
              <input type="text" name="StudName" id="StudName" class="form-control" readonly>
            </div>
          </div>  -->
        <div class="row mb-3">
          <label for="inputText" class="col-sm-4 col-form-label"> GRADE </label>
          <div class="col-sm-8">
            <input type="text" name="FinalGrade" id="FinalGrade" class="form-control" required>
          </div>
        </div> 
    </div>
      <div class='modal-footer'>
        <button type='button' class='btn btn-secondary' data-dismiss='modal'> CLOSE </button>
        <button type='submit' name='finalgrade' class='btn btn-primary'> UPDATE </button>
        <button type='submit' name='deletegrade' class='btn btn-danger'> DELETE </button>
      </div>
    </form>
  </div>
</div>
</div>



<!-- 1st trimester RF Modal  -->
<div class="modal fade " id="editdeletemodalforRF"  tabindex="-1" role="dialog" 
  aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalCenterTitle"> GRADE </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action='editdelete_finalgradeRF.php' method='POST'>
        <div class="modal-body">
        <div class="row mb-3">
          <label for="inputText" class="col-sm-4 col-form-label"> STUDENT ID </label>
          <div class="col-sm-8">
            <input type="text" name="sIDRF" id="sIDRF" class="form-control" readonly>
          </div>
        </div>  
         
        <div class="row mb-3">
          <label for="inputText" class="col-sm-4 col-form-label"> GRADE </label>
          <div class="col-sm-8">
            <input type="text" name="GradeRF" id="GradeRF" class="form-control" required>
          </div>
        </div> 
        <input type="hidden" name="subjRF" id="subjRF" class="form-control" required>

    </div>
      <div class='modal-footer'>
        <button type='button' class='btn btn-secondary' data-dismiss='modal'> CLOSE </button>
        <button type='submit' name='updategradeRF' class='btn btn-primary'> UPDATE </button>
        <!-- <button type='submit' name='deletegradeRF' class='btn btn-danger'> DELETE </button> -->
      </div>
    </form>
  </div>
</div>
</div>


<!-- 2nd trimester RF Modal  -->
<div class="modal fade " id="editdeletemodalforRF_2nd"  tabindex="-1" role="dialog" 
  aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalCenterTitle"> GRADE </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action='editdelete_finalgradeRF.php' method='POST'>
        <div class="modal-body">
        <div class="row mb-3">
          <label for="inputText" class="col-sm-4 col-form-label"> STUDENT ID </label>
          <div class="col-sm-8">
            <input type="text" name="sIDRF" id="sIDRF_2nd" class="form-control" readonly>
          </div>
        </div>  
         
        <div class="row mb-3">
          <label for="inputText" class="col-sm-4 col-form-label"> GRADE </label>
          <div class="col-sm-8">
            <input type="text" name="GradeRF" id="GradeRF_2nd" class="form-control" required>
          </div>
        </div> 
        <input type="hidden" name="subjRF" id="subjRF_2nd" class="form-control" required>

    </div>
      <div class='modal-footer'>
        <button type='button' class='btn btn-secondary' data-dismiss='modal'> CLOSE </button>
        <button type='submit' name='updategradeRF' class='btn btn-primary'> UPDATE </button>
        <!-- <button type='submit' name='deletegradeRF' class='btn btn-danger'> DELETE </button> -->
      </div>
    </form>
  </div>
</div>
</div>


<!-- 3rd trimester RF Modal  -->
<div class="modal fade " id="editdeletemodalforRF_3rd"  tabindex="-1" role="dialog" 
  aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalCenterTitle"> GRADE </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action='editdelete_finalgradeRF.php' method='POST'>
        <div class="modal-body">
        <div class="row mb-3">
          <label for="inputText" class="col-sm-4 col-form-label"> STUDENT ID </label>
          <div class="col-sm-8">
            <input type="text" name="sIDRF" id="sIDRF_3rd" class="form-control" readonly>
          </div>
        </div>  
         
        <div class="row mb-3">
          <label for="inputText" class="col-sm-4 col-form-label"> GRADE </label>
          <div class="col-sm-8">
            <input type="text" name="GradeRF" id="GradeRF_3rd" class="form-control" required>
          </div>
        </div> 
        <input type="hidden" name="subjRF" id="subjRF_3rd" class="form-control" required>

    </div>
      <div class='modal-footer'>
        <button type='button' class='btn btn-secondary' data-dismiss='modal'> CLOSE </button>
        <button type='submit' name='updategradeRF' class='btn btn-primary'> UPDATE </button>
        <!-- <button type='submit' name='deletegradeRF' class='btn btn-danger'> DELETE </button> -->
      </div>
    </form>
  </div>
</div>
</div>


<!-- 4th trimester RF Modal  -->
<div class="modal fade " id="editdeletemodalforRF_4th"  tabindex="-1" role="dialog" 
  aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalCenterTitle"> GRADE </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action='editdelete_finalgradeRF.php' method='POST'>
        <div class="modal-body">
        <div class="row mb-3">
          <label for="inputText" class="col-sm-4 col-form-label"> STUDENT ID </label>
          <div class="col-sm-8">
            <input type="text" name="sIDRF" id="sIDRF_4th" class="form-control" readonly>
          </div>
        </div>  
         
        <div class="row mb-3">
          <label for="inputText" class="col-sm-4 col-form-label"> GRADE </label>
          <div class="col-sm-8">
            <input type="text" name="GradeRF" id="GradeRF_4th" class="form-control" required>
          </div>
        </div> 
        <input type="hidden" name="subjRF" id="subjRF_4th" class="form-control" required>

    </div>
      <div class='modal-footer'>
        <button type='button' class='btn btn-secondary' data-dismiss='modal'> CLOSE </button>
        <button type='submit' name='updategradeRF' class='btn btn-primary'> UPDATE </button>
        <!-- <button type='submit' name='deletegradeRF' class='btn btn-danger'> DELETE </button> -->
      </div>
    </form>
  </div>
</div>
</div>


<!-- 5th trimester RF Modal  -->
<div class="modal fade " id="editdeletemodalforRF_5th"  tabindex="-1" role="dialog" 
  aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalCenterTitle"> GRADE </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action='editdelete_finalgradeRF.php' method='POST'>
        <div class="modal-body">
        <div class="row mb-3">
          <label for="inputText" class="col-sm-4 col-form-label"> STUDENT ID </label>
          <div class="col-sm-8">
            <input type="text" name="sIDRF" id="sIDRF_5th" class="form-control" readonly>
          </div>
        </div>  
         
        <div class="row mb-3">
          <label for="inputText" class="col-sm-4 col-form-label"> GRADE </label>
          <div class="col-sm-8">
            <input type="text" name="GradeRF" id="GradeRF_5th" class="form-control" required>
          </div>
        </div> 
        <input type="hidden" name="subjRF" id="subjRF_5th" class="form-control" required>

    </div>
      <div class='modal-footer'>
        <button type='button' class='btn btn-secondary' data-dismiss='modal'> CLOSE </button>
        <button type='submit' name='updategradeRF' class='btn btn-primary'> UPDATE </button>
        <!-- <button type='submit' name='deletegradeRF' class='btn btn-danger'> DELETE </button> -->
      </div>
    </form>
  </div>
</div>
</div>


<!-- 6th trimester RF Modal  -->
<div class="modal fade " id="editdeletebtnforRF_6th"  tabindex="-1" role="dialog" 
  aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalCenterTitle"> GRADE </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action='editdelete_finalgradeRF.php' method='POST'>
        <div class="modal-body">
        <div class="row mb-3">
          <label for="inputText" class="col-sm-4 col-form-label"> STUDENT ID </label>
          <div class="col-sm-8">
            <input type="text" name="sIDRF" id="sIDRF" class="form-control" readonly>
          </div>
        </div>  
         
        <div class="row mb-3">
          <label for="inputText" class="col-sm-4 col-form-label"> GRADE </label>
          <div class="col-sm-8">
            <input type="text" name="GradeRF" id="GradeRF" class="form-control" required>
          </div>
        </div> 
        <input type="hidden" name="subjRF" id="subjRF" class="form-control" required>

    </div>
      <div class='modal-footer'>
        <button type='button' class='btn btn-secondary' data-dismiss='modal'> CLOSE </button>
        <button type='submit' name='updategradeRF' class='btn btn-primary'> UPDATE </button>
        <!-- <button type='submit' name='deletegradeRF' class='btn btn-danger'> DELETE </button> -->
      </div>
    </form>
  </div>
</div>
</div>




<!-- Modal 1ST TRIMESTER -->
<div class="modal fade " id="editdeletemodalforRA"  tabindex="-1" role="dialog" 
  aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalCenterTitle"> GRADE </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action='editdelete_finalgrade.php' method='POST'>
        <div class="modal-body">
        <div class="row mb-3">
          <label for="inputText" class="col-sm-4 col-form-label"> STUDENT ID </label>
          <div class="col-sm-8">
            <input type="text" name="sIDRA" id="studRA" class="form-control" readonly>
          </div>
        </div>  
         
        <div class="row mb-3">
          <label for="inputText" class="col-sm-4 col-form-label"> GRADE </label>
          <div class="col-sm-8">
            <input type="text" name="finalGradeRA" id="finalsRA" class="form-control" required>
          </div>
        </div> 
        <input type="hidden" name="subjRA" id="subjRA" class="form-control" required>

    </div>
      <div class='modal-footer'>
        <button type='button' class='btn btn-secondary' data-dismiss='modal'> CLOSE </button>
        <button type='submit' name='updategradeRA' class='btn btn-primary'> UPDATE </button>
        <button type='submit' name='deletegradeRA' class='btn btn-danger'> DELETE </button>
      </div>
    </form>
  </div>
</div>
</div>


<!-- Modal 2ND TRIMESTER -->
<div class="modal fade " id="editdeletemodalforRA2nd"  tabindex="-1" role="dialog" 
  aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalCenterTitle"> GRADE </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action='editdelete_finalgrade.php' method='POST'>
        <div class="modal-body">
        <div class="row mb-3">
          <label for="inputText" class="col-sm-4 col-form-label"> STUDENT ID </label>
          <div class="col-sm-8">
            <input type="text" name="sIDRA" id="studRA2nd" class="form-control" readonly>
          </div>
        </div>  
         
        <div class="row mb-3">
          <label for="inputText" class="col-sm-4 col-form-label"> GRADE </label>
          <div class="col-sm-8">
            <input type="text" name="finalGradeRA" id="finalRA2nd" class="form-control" required>
          </div>
        </div> 
        <input type="hidden" name="subjRA" id="subjRA2nd" class="form-control" required>

    </div>
      <div class='modal-footer'>
        <button type='button' class='btn btn-secondary' data-dismiss='modal'> CLOSE </button>
        <button type='submit' name='updategradeRA' class='btn btn-primary'> UPDATE </button>
        <button type='submit' name='deletegradeRA' class='btn btn-danger'> DELETE </button>
      </div>
    </form>
  </div>
</div>
</div>


<!-- Modal 3RD TRIMESTER -->
<div class="modal fade " id="editdeletemodalforRA3rd"  tabindex="-1" role="dialog" 
  aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalCenterTitle"> GRADE </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action='editdelete_finalgrade.php' method='POST'>
        <div class="modal-body">
        <div class="row mb-3">
          <label for="inputText" class="col-sm-4 col-form-label"> STUDENT ID </label>
          <div class="col-sm-8">
            <input type="text" name="sIDRA" id="studRA3rd" class="form-control" readonly>
          </div>
        </div>  
         
        <div class="row mb-3">
          <label for="inputText" class="col-sm-4 col-form-label"> GRADE </label>
          <div class="col-sm-8">
            <input type="text" name="finalGradeRA" id="finalsRA3rd" class="form-control" required>
          </div>
        </div> 
        <input type="hidden" name="subjRA" id="subjRA3rd" class="form-control" required>

    </div>
      <div class='modal-footer'>
        <button type='button' class='btn btn-secondary' data-dismiss='modal'> CLOSE </button>
        <button type='submit' name='updategradeRA' class='btn btn-primary'> UPDATE </button>
        <button type='submit' name='deletegradeRA' class='btn btn-danger'> DELETE </button>
      </div>
    </form>
  </div>
</div>
</div>


<!-- Modal 4TH TRIMESTER -->
<div class="modal fade " id="editdeletemodalforRA4th"  tabindex="-1" role="dialog" 
  aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalCenterTitle"> GRADE </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action='editdelete_finalgrade.php' method='POST'>
        <div class="modal-body">
        <div class="row mb-3">
          <label for="inputText" class="col-sm-4 col-form-label"> STUDENT ID </label>
          <div class="col-sm-8">
            <input type="text" name="sIDRA" id="studRA4th" class="form-control" readonly>
          </div>
        </div>  
         
        <div class="row mb-3">
          <label for="inputText" class="col-sm-4 col-form-label"> GRADE </label>
          <div class="col-sm-8">
            <input type="text" name="finalGradeRA" id="finalsRA4th" class="form-control" required>
          </div>
        </div> 
        <input type="hidden" name="subjRA" id="subjRA4th" class="form-control" required>

    </div>
      <div class='modal-footer'>
        <button type='button' class='btn btn-secondary' data-dismiss='modal'> CLOSE </button>
        <button type='submit' name='updategradeRA' class='btn btn-primary'> UPDATE </button>
        <button type='submit' name='deletegradeRA' class='btn btn-danger'> DELETE </button>
      </div>
    </form>
  </div>
</div>
</div>


<!-- ✅ ONE REUSABLE MODAL -->
<div class="modal fade" id="gradeModalRA" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      
      <div class="modal-header">
        <h5 class="modal-title">Edit / Delete Grade</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <form>
          <div class="mb-3">
            <label class="form-label">Student Name</label>
            <input type="text" class="form-control StudNameRA" readonly>
          </div>
          <div class="mb-3">
            <label class="form-label">Final Grade</label>
            <input type="text" class="form-control finalsRA">
          </div>
          <input type="hidden" class="studRA">
          <input type="hidden" class="subjRA">
        </form>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-success save-grade">💾 Save</button>
        <button type="button" class="btn btn-danger delete-grade">🗑️ Delete</button>
      </div>
    </div>
  </div>
</div>





<!-- Modal 6TH TRIMESTER -->
<div class="modal fade " id="editdeletemodalforRA6th"  tabindex="-1" role="dialog" 
  aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalCenterTitle"> GRADE </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action='editdelete_finalgrade.php' method='POST'>
        <div class="modal-body">
        <div class="row mb-3">
          <label for="inputText" class="col-sm-4 col-form-label"> STUDENT ID </label>
          <div class="col-sm-8">
            <input type="text" name="sIDRA" id="studRA6th" class="form-control" readonly>
          </div>
        </div>  
         
        <div class="row mb-3">
          <label for="inputText" class="col-sm-4 col-form-label"> GRADE </label>
          <div class="col-sm-8">
            <input type="text" name="finalGradeRA" id="finalsRA6th" class="form-control" required>
          </div>
        </div> 
        <input type="hidden" name="subjRA" id="subjRA6th" class="form-control" required>

    </div>
      <div class='modal-footer'>
        <button type='button' class='btn btn-secondary' data-dismiss='modal'> CLOSE </button>
        <button type='submit' name='updategradeRA' class='btn btn-primary'> UPDATE </button>
        <button type='submit' name='deletegradeRA' class='btn btn-danger'> DELETE </button>
      </div>
    </form>
  </div>
</div>
</div>





<!-- Modal  -->
<div class="modal fade " id="computemodal"  tabindex="-1" role="dialog" 
  aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalCenterTitle">   </h5>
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
        <button type='submit' name='addscore' class='btn btn-primary'> UPDATE </button>
        <button type='submit' name='deletescore' class='btn btn-danger'> DELETE </button>
      </div>
    </form>
  </div>
</div>
</div>


<?php include 'template/footer.php' ?>