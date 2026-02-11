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
<style type="text/css">
  input[type=text] {
  width: 100%;
  padding: 7px 7px;
  margin: 8px 0;
  box-sizing: border-box;
  border: none;
  border-bottom: 2px solid red;
}
</style>

<main id="main" class="main">

  <div class="pagetitle">
    <h1> Registration </h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
          <li class="breadcrumb-item active"> Registration </li>
        </ol>
      </nav>
  </div><!-- End Page Title -->

   <div style="padding:15px;">
    <p>
      <button type="button" class="btn btn-outline-primary" data-toggle="collapse" href="#collapsenewapp" role="button" aria-expanded="false" aria-controls="collapsenewapp"><i class="bi bi-person-add"></i> NEW APPLICATION </button> 



      <button type="button" class="btn btn-outline-primary" data-toggle="collapse" href="#collapserenewal" role="button" aria-expanded="false" aria-controls="collapserenewal"><i class="bi bi-person-check"></i> RENEWAL </button>
      <br>
    </p>
    </div>
    
    <div class="collapse" id="collapsenewapp">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title" style="text-align:center;margin-bottom: 3%;">  <u>MINISTER'S CREDENTIAL APPLICATION FORM </u> </h5>
      <!-- Floating Labels Form -->
      <form class="row g-3" method="POST" action="addnewapp.php">
        <br>
                   <div class="row">
                    <div class="col">
                    </div>
                    <div class="col">
                     <img src="assets/img/atwoclogo.jpg" width="400px">
                    </div>
                    
                     <div class="col">
                      
                    </div>
                  </div>
                  <!-- <div class="row" style="margin-top:5%;margin-bottom: 3%;">
                    <div class="col-2">
                    </div>
                    <div class="col">
                      <h5 style="text-align:center;"> <u> MINISTER'S CREDENTIAL APPLICATION FORM </u></h5>
                    </div>
                    
                     <div class="col-2">
                      
                    </div>
                  </div> -->
                  <div class="row">
                    <div class="col">
                    </div>
                    <div class="col">
                     
                    </div>
                    
                     <div class="col">
                       <label class="col col-form-label"  style="padding: 5px 7px;margin: 8px 0;text-align-last: right;">Status</label>
                    </div>
                    <div class="col" style="padding: 7px 7px;margin: 8px 0;align-content: right;" >
                      <select id="" name="statusnewapp" class="form-select" required>
                          <option selected> Select Options  </option>
                          <option value="Pending"> Pending </option>
                          <option value="Approved"> Approved </option>
                      </select>
                    </div>
                  </div>
                  <div class="row" style="margin-top: 1%;">
                    <div class="col">
                    </div>
                    
                    <div class="col">
                     
                    </div>
                     <div class="col" style="text-align-last:right;">
                      <span> Region </span>
                    </div>
                    <?php
                    $queryAdmin = "Select * from tbl_region";

                    $query_run = mysqli_query($conn,$queryAdmin) or die (mysqli_error($conn));
                    ?>
                    <div class="col">
                      <select  id="regionid" class="form-select" name="regionid" required>
                        <option selected> Select Region </option>
                             <!--  <?php 
                              if($query_run)
                              {

                                $select = "";

                                foreach($query_run as $row)
                                {
                                  $select .= "<option value=".substr($row['regionname'], 0, 3)."".date('Y')."> " .($row['regionname']). " </option>";
                                }

                                echo $select;
                              }

                              ?>
 -->
                              <?php 
                              if($query_run)
                              {

                                $select = "";

                                foreach($query_run as $row)
                                {
                                $select .= "<option value=".utf8_encode($row['regionid'])."> " .($row['regionname']). " </option>";
                                }

                                echo $select;
                              }

                              ?>
                      </select>
                      <!-- <input name='balatero' id='balatero' value="BAL2023001" type="text" style="display: none;" readonly> -->
                  </div>
                </div>
                <div class="row" style="margin-top: 1%;">
                  <div class="col">
                  </div>
                
                  <div class="col">
                   
                  </div>
                  <div class="col" style="text-align-last:right;">
                    <span> Minister Id No. </span>
                  </div>
                  <div class="col">


                  <input type="text" class="form-control" placeholder="" aria-label="" 
                        name="ministeridno" required>

                          <!--     <?php 
                              if($query_run)
                              {

                                $select = "";

                                foreach($query_run as $row)
                                {
                                  $select .= "<input type='text' name='ministeridno' class='minister' style='display:none' id=".substr($row['regionname'], 0, 3)."".date('Y')." value=".substr($row['regionname'], 0, 3)."".date('Y').">";
                                }

                                echo $select;
                              }

                              ?> -->

                  
                   <!-- <input name='balatero' id='balatero' value="'.$request_no.'" type="text" style="display: none;" readonly> -->

                  </div>
                </div>
                <div class="row" style="margin-top:15px ;">
                  <div class="col">
                  </div>
                  <div class="col">
                  </div>
                  <div class="col" style="text-align-last: right;">
                    <span> For </span>
                  </div>
                  <div class="col">
                    <select id="for" name="for" class="form-select" required>
                      <option selected> Select Options </option>
                      <option value="Ordained"> Ordained </option>
                      <option value="License"> License </option>
                      <option value="Exhorter"> Exhorter </option>
                    </select>
                  </div>
                </div>
                <div class="row" style="margin-top:15px ;">
                  <div class="col">
                  </div>
                  
                  <div class="col">
                     
                  </div>
                  <div class="col" style="text-align-last: right;">
                    <span> Position in Church </span>
                  </div>
                  <?php
                  $querypositions = "Select * from tbl_positions";

                    $query_positions = mysqli_query($conn,$querypositions) or die (mysqli_error($conn));
                    ?>
                    <div class="col">
                      <select id="positioninchurch" name="positioninchurch" class="form-select" required>
                        <option selected> Select Option </option>
                        <?php 
                          if($query_positions)
                            {
                              $selectpositions = "";


                              foreach($query_positions as $rowpositions)
                              {
                                $selectpositions .= "<option value=".utf8_encode($rowpositions['positionID'])."> " .($rowpositions['positionname']). " </option>";
                              }
                                echo $selectpositions;
                            }
                          ?>
                      </select>
                  </div>
                </div>
                <div class="row" style="margin-top:15px ;">
                  <div class="col">
                  </div>
                  <div class="col">   
                  </div>
                 
                  <div class="col" style="text-align-last: right;">
                    <span> Gender </span>
                  </div>
                  <div class="col">
                    <select id="gender" name="gender" class="form-select"  required>
                      <option selected> Select </option>
                      <option value="M"> Male </option>
                      <option value="F"> Female </option>
                    </select>
                  </div>
                </div>                  
                <section class="section">
                 <h4 style="text-align: center;margin-top: 5%;margin-bottom: 5%;"> <b><u>PERSONAL INFORMATION </u></b></h4>
                    <div class="row" style="margin-top:3% ;">
                      <div class="col-4">
                        <label>Lastname</label>
                        <input type="text" class="form-control" placeholder="" aria-label="Lastname" 
                        name="Lastname" required>
                      </div>
                      <div class="col-4">
                        <label>Firstname</label>
                        <input type="text" name="Firstname" class="form-control" placeholder="" aria-label="Firstname" required>
                      </div>
                      <div class="col">
                        <label>Middle Initial</label>
                        <input type="text" name="mi" class="form-control" placeholder="" aria-label="M I" required>
                      </div>
                      <div class="col">
                        <label>Extension </label>
                        <input type="text" name="ext" class="form-control" placeholder="" aria-label="Extension" >
                      </div>
                    </div>
                    <div class="row" style="margin-top:15px ;">
                      <div class="col-4">
                        <label>Birthdate</label>
                        <input type="date" class="form-control" placeholder="" aria-label="Birthday" 
                        name="birthdate" style="padding: 7px 7px;margin: 8px 0;" required>
                      </div>
                      <div class="col">
                        <label>Birthplace</label>
                        <input type="text" class="form-control" placeholder="" aria-label="Birthplace" name="Birthplace" required>
                      </div>
                    </div>

                    <div class="row" style="margin-top:15px ;">
                      <div class="col-md-6">
                        <label>Street Address</label>
                        <input type="text" class="form-control" placeholder="" aria-label="Street Address" name="pi_StreetAddress" required>
                      </div>
                      <div class="col-md-4">
                        <label>Barangay</label>
                        <input type="text" class="form-control" placeholder="" aria-label="Barangay" name="pi_Barangay" required>
                      </div>
                      <div class="col">
                        <label>Zip Code</label>
                        <input type="text" class="form-control" placeholder="" aria-label="Zip Code" name="pi_ZipCode" required>
                      </div>
                    </div>
                      <div class="row" style="margin-top:15px ;">
                      <div class="col">
                        <label>City/Municipality</label>
                        <input type="text" class="form-control" placeholder="" aria-label="City/Municipality" name="pi_CityMunicipality" required>
                      </div>
                      <div class="col">
                        <label>Province</label>
                        <input type="text" class="form-control" placeholder="" aria-label="Province" name="pi_Province" required>
                      </div>  
                    </div>
                    <div class="row" style="margin-top:15px ;">
                      <div class="col">
                        <label>Contact Number</label>
                        <input type="text" class="form-control" placeholder="" aria-label="Contact Number" name="Contactno" required>
                      </div>
                      <div class="col">
                        <label>Fax/Email</label>
                        <input type="text" class="form-control" placeholder="" aria-label="Fax/Email" name="FaxEmail" required>
                      </div>  
                       <div class="col">
                        <label>Civil Status</label>
                        <select id="civilstatus" name="civilstatus" class="form-select" required>
                          <option selected> </option>
                          <option value="Single"> Single </option>
                          <option value="Married"> Married </option>
                          <option value="Widower"> Widower </option>
                          <option value="Separated"> Separated </option>
                      </select>
                      </div>  
                    </div>
                    <div class="row" style="margin-top:15px ;">
                      <div class="col-md-6">
                        <label>Name of Spouse</label>
                        <input type="text" class="form-control" placeholder="" aria-label="Name of Spouse" name="NameofSpouse" required>
                      </div>
                      <div class="col-md-6">
                        <label>Birthdate of Spouse</label>
                        <input type="date" class="form-control" placeholder="" aria-label="Birthday" name="birthdateofspouse" style="padding: 7px 7px;margin: 8px 0;" >
                      </div>  
                        
                    </div>
                      <div class="row" style="margin-top:15px ;">
                      <div class="col">
                          <table class="table table-borderless" id="childinfoadd">
                            <thead style="border:0px none;">
                              <tr>

                                <th style="border:0px none;"> </th>
                                <th style="border:0px none;"> </th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td>
                                  <input type="text" class="form-control" placeholder="No. of Dependent" aria-label="No. of Dependent" name="NoofDependent[]">
                                </td>
                                
                                <td>
                                  <input type="text" name="add_addchildinfo[]" placeholder="Children Informations" class="form-control">
                                </td>
                                <td>
                                  <button class="btn btn-info" type="button" name="addchildinfo" id="addchildinfo" value="add"> 
                                    <i class="bi bi-plus" style="width:20px;"></i> 
                                  </button>
                                </td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                      <!-- <div class="col">
                        <label>Children Informations</label>
                        <input type="text" class="form-control" placeholder="" aria-label="Children Informations" name="ChildrenInformations">
                      </div> -->
                    </div>
                    <div class="row mb-3" style="padding: 7px 7px;margin: 8px 0;">
                  <label class="col-4 col-form-label">When were you born again?</label>
                  <div class="col">
                    <input type="date" class="form-control" placeholder="" aria-label="" name="whenbornagain" style="padding: 7px 7px;margin: 8px 0;" required>
                      </div>
                  </div>

                  <div class="row mb-3" style="padding: 7px 7px;margin: 8px 0;">
                    <label class="col-4 col-form-label">When were you filled with the holy spirit? (Acts 2:4)</label>
                  <div class="col">
                    <input type="date" class="form-control" placeholder="" aria-label="" name="whenfilledwHolySpirit" style="padding: 7px 7px;margin: 8px 0;" required>
                      </div>
                  </div>

                  
                  <h5 style="margin-top: 5%;"> <b><u>PREVIOUS MINISTERIAL EXPERIENCE </u></b></h5>

                  <div class="row mb-3" style="padding: 7px 7px;margin: 8px 0;">
                  <label class="col-4 col-form-label">Have you been licensed through another organization?</label>
                  <div class="col" style="padding: 7px 7px;margin: 8px 0;">
                    <select id="licensed" name="licensedanotherorg" class="form-select" required>
                        <option selected> </option>
                        <option value="Yes"> Yes </option>
                        <option value="No"> No </option>
                      </select>
                  </div>
                </div>
                <div class="row">
                  <div class="col-2" style="text-align-last:right;">
                    <label>With whom?</label>
                  </div>
                  <div class="col-4">
                    <input type="text" name="withwhom_licensedanotherorg" class="form-control" placeholder="" aria-label="" >
                  </div>
                  <div class="col">
                    <label>On what date?</label>
                  </div>
                  <div class="col-4">
                    <input type="date" name="date_licensedanotherorg" class="form-control" placeholder="" aria-label="On what date?" >
                  </div>
                </div>
                <div class="row mb-3" style="padding: 7px 7px;margin: 8px 0;">
                  <label class="col-4 col-form-label">Have you been ordained through another organization?</label>
                  <div class="col" style="padding: 7px 7px;margin: 8px 0;">
                    <select id="ordainedanotherorg" name="ordainedanotherorg" class="form-select" required>
                        <option selected> </option>
                        <option value="Yes"> Yes </option>
                        <option value="No"> No </option>
                      </select>
                  </div>
                </div>
                <div class="row">
                  <div class="col-2" style="text-align-last:right;">
                    <label>With whom?</label>
                  </div>
                  <div class="col-4">
                    <input type="text" name="withwhom_ordainedanotherorg" class="form-control" placeholder="" aria-label="" >
                  </div>
                  <div class="col">
                    <label>On what date?</label>
                  </div>
                  <div class="col-4">
                    <input type="date" name="date_ordainedanotherorg" class="form-control" placeholder="" aria-label="On what date?" >
                  </div>
                </div>
                    <div class="row" style="margin-top:15px ;">
                      <div class="col">
                        <input type="text" class="form-control" placeholder="Highschool Education" aria-label="Highschool Education" name="hseduc" required>
                      </div>
                      <div class="col-2">
                        <input type="text" name="hsYear" class="form-control" placeholder="Year" aria-label="Year" required>
                      </div>
                    </div>
                    <div class="row" style="margin-top:15px ;">
                      <div class="col">
                        <input type="text" class="form-control" placeholder="College Education" aria-label="College Education" name="ColEduc" required>
                      </div>
                      <div class="col-2">
                        <input type="text" name="colYear" class="form-control" placeholder="Year" aria-label="Year" required>
                      </div>
                    </div>
                    <div class="row" style="margin-top:15px ;">
                      <div class="col">
                        <input type="text" class="form-control" placeholder="Vocational Education" aria-label="Vocational Education" name="VocEduc" required>
                      </div>
                      <div class="col-2">
                        <input type="text" name="vocYear" class="form-control" placeholder="Year" aria-label="Year" required>
                      </div>
                    </div>
                    <div class="row" style="margin-top:15px ;">
                       <?php
                          $queryministry = "Select * from tbl_presentministry";
                          $query_ministry = mysqli_query($conn,$queryministry) or die (mysqli_error($conn));
                        ?>
                    <div class="col-4">
                      <select id="presentfieldofministry" class="form-select" name="presentfieldofministry" required>
                        <option selected> Present field of Ministry </option>
                              <?php 
                              if($query_ministry)
                              {

                                $selectministry = "";

                                foreach($query_ministry as $ministry)
                                {
                                  $selectministry .= "<option value=".utf8_encode($ministry['ministryNo'])."> " .($ministry['ministryname']). " </option>";
                                }

                                echo $selectministry;
                              }
                          ?>
                      </select>
                    </div>
                    <div class="col">
                        <input type="text" class="form-control" placeholder="Describe below" aria-label="Describe below?" name="others_describe" required>
                    </div>
                    <div class="col-2">
                        <select id="activity" name="activity" class="form-select" style="padding: 7px 7px;margin: 8px 0;" required>
                          <option selected> Activity </option>
                          <option value="Full"> Full </option>
                          <option value="Part time"> Part time </option>
                          <option value="Inactive">Inactive  </option>
                          <option value="Retired">Retired </option>
                        </select>
                    </div>
                  </div>

                  <h5 style="margin-top: 5%;"> <b><u> MINISTER'S CREDENTIAL </u></b></h5>
                  <div class="row mb-3" style="padding: 7px 7px;margin: 8px 0;">
                    <label class="col-4 col-form-label"  style="padding: 15px 7px;margin: 8px 0;"> 1. Why have you chosen MKMI, Inc. Or ATWOC for ministerial paper?</label>
                    <div class="col" style="padding: 7px 7px;margin: 8px 0;" >
                        <select id="activity" name="activity" class="form-select" style="padding: 7px 7px;margin: 8px 0;" required>
                          <option selected> Select </option>
                          <option value="Disaffiliation"> Disaffiliation from another organization. Why? </option>
                          <option value="Convenience"> Convenience </option>
                          <option value="Legal Reasons"> Legal Reasons  </option>
                          <option value="Agreement"> Agreement with the vision </option>
                        </select>
                    </div>
                </div>
                <div class="row mb-3" style="padding: 7px 7px;margin: 8px 0;">
                    <label class="col-4 col-form-label"  style="padding: 15px 7px;margin: 8px 0;"> 2. Are you committed to local Church? </label>
                    <div class="col" style="padding: 7px 7px;margin: 8px 0;" >
                        <select id="activity" name="activity" class="form-select" style="padding: 7px 7px;margin: 8px 0;" required>
                          <option selected> Select </option>
                          <option value="Yes"> Yes </option>
                          <option value="No"> No </option>
                        </select>
                    </div>
                    <label class="col-2 col-form-label"  style="padding: 15px 7px;margin: 8px 0;">    To what level? </label>
                    <div class="col" style="padding: 7px 7px;margin: 8px 0;" >
                        <select id="activity" name="activity" class="form-select" style="padding: 7px 7px;margin: 8px 0;" required>
                          <option selected> Select </option>
                          <option value="Moderately">  </option>
                          <option value="Little"> LITTLE </option>
                        </select>
                    </div>
                </div>
                    <div class="row" style="margin-top:15px ;">
                      <div class="col">
                        <input type="text" class="form-control" placeholder="Church Pastor Name" aria-label="ChurchPastorName" name="ChurchPastorName" required>
                      </div>
                      <div class="col">
                        <input type="text" class="form-control" placeholder="Church Name" aria-label="Church Name" name="ChurchName" required>
                      </div>
                      
                    </div>
                    <div class="row" style="margin-top:15px ;">
                      <div class="col">
                        <input type="text" class="form-control" placeholder="Street Address" aria-label="Street Address" name="churchStreetAddress" required>
                      </div>
                      <div class="col">
                        <input type="text" class="form-control" placeholder="Barangay" aria-label="Barangay" name="churchBarangay" required>
                      </div>
                      <div class="col">
                        <input type="text" class="form-control" placeholder="Zip Code" aria-label="Zip Code" name="churchZipCode" required>
                      </div>
                    </div>
                    <div class="row" style="margin-top:15px ;" required>
                      <div class="col">
                        <input type="text" class="form-control" placeholder="City/Municipality" aria-label="City/Municipality" name="churchCityMunicipality" required>
                      </div>
                      <div class="col">
                        <input type="text" class="form-control" placeholder="Province" aria-label="Province" name="churchProvince" required>
                      </div>  
                    </div>
                    <div class="row mb-3" style="padding: 7px 7px;margin: 8px 0;">
                    <label class="col-4 col-form-label"  style="padding: 15px 7px;margin: 8px 0;">Contact No </label>
                    <div class="col" style="padding: 7px 7px;margin: 8px 0;" >
                      <input type="text" class="form-control" placeholder="" aria-label="Contact No" name="churchcontactno" required>
                    </div>
                </div>
                <div class="row mb-3" style="padding: 7px 7px;margin: 8px 0;">
                    <label class="col-4 col-form-label"  style="padding: 15px 7px;margin: 8px 0;"> 4. Please describe the call of God in your life: </label>
                    <div class="col" style="padding: 7px 7px;margin: 8px 0;" >
                      <input type="text" class="form-control" placeholder="" aria-label="Contact No" name="churchcontactno" required>
                    </div>
                </div>
                <div class="row mb-3" style="padding: 7px 7px;margin: 8px 0;">
                    <label class="col-4 col-form-label"  style="padding: 15px 7px;margin: 8px 0;"> 5. Have you ever had  any civil of criminal proceeding against you?  </label>
                    <div class="col" style="padding: 7px 7px;margin: 8px 0;" >
                        <select id="activity" name="activity" class="form-select" style="padding: 7px 7px;margin: 8px 0;" required>
                          <option selected> Select </option>
                          <option value="Yes"> Yes </option>
                          <option value="No"> No </option>
                        </select>
                    </div>
                    <label class="col-2 col-form-label"  style="padding: 15px 7px;margin: 8px 0;"> If YES, explain </label>
                    <div class="col" style="padding: 7px 7px;margin: 8px 0;" >
                       <input type="text" name="criminalproceedings" class="form-control" placeholder="" aria-label="" required>
                    </div>
                </div>
                 <div class="row mb-3" style="padding: 7px 7px;margin: 8px 0;">
                    <label class="col-4 col-form-label"  style="padding: 15px 7px;margin: 8px 0;"> 6. Are there currently any judgments against you?   </label>
                    <div class="col" style="padding: 7px 7px;margin: 8px 0;" >
                        <select id="activity" name="activity" class="form-select" style="padding: 7px 7px;margin: 8px 0;" required>
                          <option selected> Select </option>
                          <option value="Yes"> Yes </option>
                          <option value="No"> No </option>
                        </select>
                    </div>
                    <label class="col-2 col-form-label"  style="padding: 15px 7px;margin: 8px 0;"> If YES, explain </label>
                    <div class="col" style="padding: 7px 7px;margin: 8px 0;" >
                       <input type="text" name="criminalproceedings" class="form-control" placeholder="" aria-label="" required>
                    </div>
                </div>
                  <div class="row mb-3" style="padding: 7px 7px;margin: 8px 0;">
                    <label class="col-2 col-form-label"  style="padding: 15px 7px;margin: 8px 0;">Date Established</label>
                    <div class="col" style="padding: 7px 7px;margin: 8px 0;" >
                      <input type="date" name="dateestablished" class="form-control" placeholder="" aria-label="On what date?" required>
                    </div>
                   <label class="col-2 col-form-label" style="padding: 15px 7px;margin: 8px 0;">Anniversary Date</label>
                  <div class="col" style="padding: 7px 7px;margin: 8px 0;">
                    <Input type="date"  name="anniversarydate" class="form-control" placeholder="" aria-label="On what date?" required>
                  </div>
                </div>

                <div class="row mb-3" style="padding: 7px 7px;margin: 8px 0;">
                  <label class="col-2 col-form-label"  style="padding: 5px 7px;margin: 8px 0;">Approx Number of Members</label>
                  <div class="col" style="padding: 7px 7px;margin: 8px 0;" >
                    <input type="text" name="approxmember" class="form-control" placeholder="" aria-label="" required>
                  </div>
                   <label class="col-2 col-form-label" style="padding: 15px 7px;margin: 8px 0;">Relation to ATWOC </label>
                  <div class="col" style="padding: 7px 7px;margin: 8px 0;">
                    <select id="relatedtoatwoc" name="relatedtoatwoc" class="form-select" required>
                        <option selected> Select option </option>
                        <option value="Associate"> Associate </option>
                        <option value="Affiliate"> Affiliate </option>
                      </select>
                  </div>
                </div>
                <div class="row mb-3" style="padding: 7px 7px;margin: 8px 0;">
                  <label class="col-2 col-form-label"  style="padding: 15px 7px;margin: 8px 0;"> Region Under</label>
                    <?php
                    $queryregion = "Select * from tbl_region";

                    $query_region = mysqli_query($conn,$queryregion) or die (mysqli_error($conn));
                    ?>
                    <div class="col" style="padding: 7px 7px;margin: 8px 0;" >
                      <select id="regionunder" class="form-select" name="regionunder" required>
                        <option selected> Select Region </option>
                              <?php 
                              if($query_region)
                              {

                                $selectregion = "";

                                foreach($query_region as $rowregion)
                                {
                                  $selectregion .= "<option value=".utf8_encode($rowregion['regionid'])."> " .($rowregion['regionname']). " </option>";
                                }

                                echo $selectregion;
                              }
                              ?>
                      </select>
                  </div>
                   <label class="col-2 col-form-label" style="padding: 15px 7px;margin: 8px 0;"> Regional Director </label>
                    <?php
                    $queryregionrd = "SELECT rd_id, regiondirectors FROM `tbl_region`;";

                    $query_regionrd = mysqli_query($conn,$queryregionrd) or die (mysqli_error($conn));
                    ?>
                   <div class="col"  style="padding: 7px 7px;margin: 8px 0;">
                   <select id="rd" class="form-select" name="rd" required>
                        <option selected> Select Region </option>
                              <?php 
                              if($query_regionrd)
                              {

                                $selectregionrd = "";

                                foreach($query_regionrd as $rowregionrd)
                                {
                                  $selectregionrd .= "<option value=".$rowregionrd['rd_id']."> " .($rowregionrd['regiondirectors']). " </option>";
                                }

                                echo $selectregionrd;
                              }
                              ?>
                      </select>
                </div>
                <div class="row mb-3" style="padding: 7px 7px;margin: 8px 0;">
                  <label class="col-2 col-form-label"  style="padding: 15px 7px;margin: 8px 0;"> License No: </label>
                    <div class="col" style="padding: 7px 7px;margin: 8px 0;">
                      <input type="text" name="licenseno" class="form-control" placeholder="" aria-label="License No:" required>
                  </div>
                   <label class="col-2 col-form-label" style="padding: 15px 7px;margin: 8px 0;"> Remarks</label>
                  <div class="col" style="padding: 7px 7px;margin: 8px 0;">
                    <textarea class="form-control" name="remarks" placeholder="" id="floatingTextarea" style="height: 100px;" required></textarea>
                  </div>
                </div>

                <!-- <div class="row mb-3" style="padding: 7px 7px;margin: 8px 0;">
                  <label class="col-2 col-form-label"  style="padding: 5px 7px;margin: 8px 0;">Status</label>
                  <div class="col" style="padding: 7px 7px;margin: 8px 0;align-content: right;" >
                    <select id="" name="statusnewapp" class="form-select" required>
                        <option selected> Select Options  </option>
                        <option value="Pending"> Pending </option>
                        <option value="Approved"> Approved </option>
                    </select>
                  </div>
                  <div class="col" style="padding: 7px 7px;margin: 8px 0;align-content: right;" >
                    
                  </div>
                </div> -->
                <div class="row mb-3" style="padding: 7px 7px;margin: 8px 0;">
                  <label class="col-2 col-form-label"  style="padding: 5px 7px;margin: 8px 0;"> Date of Renewal</label>
                  <div class="col" style="padding: 7px 7px;margin: 8px 0;align-content: right;" >
                    <input type="date" name="daterenewalnewapp"  class="form-control" placeholder="" aria-label="" required>
                  </div>
                  <label class="col-2 col-form-label"  style="padding: 7px 7px;margin: 8px 0;"> Next Renewal</label>
                  <div class="col" style="padding: 7px 7px;margin: 8px 0;align-content: right;" >
                    <input type="date" name="nextnewapp"  class="form-control" placeholder="" aria-label="" required>
                  </div>
                </div>
                
                  <div class="row">
                    <div class="col">
                    </div>
                    <div class="col">
                       <button type="submit" name="addingnewapp" class="btn btn-primary btn-lg btn-block"> SAVE</button>
                    </div>
                    <div class="col">
                    </div>
                  </div>
                 </section>
      </form><!-- End floating Labels Form -->
    </div>
  </div>
</div>
<!-- RENEWAL SIDE -->
<div class="collapse" id="collapserenewal">
  <div class="card">
    <div class="card-body">
    <h5 class="card-title" style="text-align:center;center;margin-bottom: 3%;"> 
        <u>MINISTER'S RENEWAL APPLICATION FORM </u>
      </h5>
      <form class="row g-3" method="POST" action="add.php">
        <br>
                   <div class="row">
                    <div class="col">
                    </div>
                    <div class="col">
                     <img src="assets/img/atwoclogo.jpg" width="400px">
                    </div>
                    
                     <div class="col">
                      
                    </div>
                  </div>
                  <!-- <div class="row" style="margin-top:5%;margin-bottom: 3%;">
                    <div class="col-2">
                    </div>
                    <div class="col">
                      <h5 style="text-align:center;"> <u> MINISTER'S CREDENTIAL APPLICATION FORM </u></h5>
                    </div>
                    
                     <div class="col-2">
                      
                    </div>
                  </div> -->
                  <div class="row">
                    <div class="col">
                    </div>
                    <div class="col">
                     
                    </div>
                    
                     <div class="col">
                       <label class="col col-form-label"  style="padding: 5px 7px;margin: 8px 0;text-align-last: right;">Status</label>
                    </div>
                    <div class="col" style="padding: 7px 7px;margin: 8px 0;align-content: right;" >
                      <select id="" name="renewal_status" class="form-select" required>
                          <option selected> Select Options  </option>
                          <option value="Approved"> Approved </option>
                          <option value="Disapproved"> Disapproved </option>
                      </select>
                    </div>
                  </div>
                  <div class="row" style="margin-top: 1%;">
                    <div class="col">
                    </div>
                    
                    <div class="col">
                     
                    </div>
                     <div class="col" style="text-align-last:right;">
                      <span> Region </span>
                    </div>
                    <?php
                    $queryAdmin = "Select * from tbl_region";

                    $query_run = mysqli_query($conn,$queryAdmin) or die (mysqli_error($conn));
                    ?>
                    <div class="col">
                      <select  id="renewal_regionid" class="form-select" name="renewal_regionid" required>
                        <option selected> Select Region </option>
                             <!--  <?php 
                              if($query_run)
                              {

                                $select = "";

                                foreach($query_run as $row)
                                {
                                  $select .= "<option value=".substr($row['regionname'], 0, 3)."".date('Y')."> " .($row['regionname']). " </option>";
                                }

                                echo $select;
                              }

                              ?>
 -->
                              <?php 
                              if($query_run)
                              {

                                $select = "";

                                foreach($query_run as $row)
                                {
                                $select .= "<option value=".utf8_encode($row['regionid'])."> " .($row['regionname']). " </option>";
                                }

                                echo $select;
                              }

                              ?>
                      </select>
                      <!-- <input name='balatero' id='balatero' value="BAL2023001" type="text" style="display: none;" readonly> -->
                  </div>
                </div>
                <div class="row" style="margin-top: 1%;">
                  <div class="col">
                  </div>
                
                  <div class="col">
                   
                  </div>
                  <div class="col-4" style="text-align-last:right;">
                    <span> Current ATWOC Minister's No. </span>
                  </div>
                  <div class="col">


                  <input type="text" class="form-control" placeholder="" aria-label="" 
                        name="renewal_ministeridno" required>

                          <!--     <?php 
                              if($query_run)
                              {

                                $select = "";

                                foreach($query_run as $row)
                                {
                                  $select .= "<input type='text' name='ministeridno' class='minister' style='display:none' id=".substr($row['regionname'], 0, 3)."".date('Y')." value=".substr($row['regionname'], 0, 3)."".date('Y').">";
                                }

                                echo $select;
                              }

                              ?> -->

                  
                   <!-- <input name='balatero' id='balatero' value="'.$request_no.'" type="text" style="display: none;" readonly> -->

                  </div>
                </div>
                <div class="row" style="margin-top:15px ;">
                  <div class="col">
                  </div>
                  
                  <div class="col">
                     
                  </div>
                  <div class="col" style="text-align-last: right;">
                    <span> Position in Church </span>
                  </div>
                  <?php
                  $querypositions = "Select * from tbl_positions";

                    $query_positions = mysqli_query($conn,$querypositions) or die (mysqli_error($conn));
                    ?>
                    <div class="col">
                      <select id="renewal_positioninchurch" name="renewal_positioninchurch" class="form-select" required>
                        <option selected> Select Option </option>
                        <?php 
                          if($query_positions)
                            {
                              $selectpositions = "";


                              foreach($query_positions as $rowpositions)
                              {
                                $selectpositions .= "<option value=".utf8_encode($rowpositions['positionID'])."> " .($rowpositions['positionname']). " </option>";
                              }
                                echo $selectpositions;
                            }
                          ?>
                      </select>
                  </div>
                </div>
                <div class="row" style="margin-top:15px ;">
                  <div class="col">
                  </div>
                  <div class="col">   
                  </div>
                 
                  <div class="col" style="text-align-last: right;">
                    <span> Gender </span>
                  </div>
                  <div class="col">
                    <select id="renewal_gender" name="renewal_gender" class="form-select"  required>
                      <option selected> Select </option>
                      <option value="M"> Male </option>
                      <option value="F"> Female </option>
                    </select>
                  </div>
                </div>                  
                <section class="section">
                 <h4 style="text-align: center;margin-top: 5%;margin-bottom: 5%;"> <b><u>PERSONAL INFORMATION </u></b></h4>
                    <div class="row" style="margin-top:3% ;">
                      <div class="col-4">
                        <label>Lastname</label>
                        <input type="text" class="form-control" placeholder="" aria-label="Lastname" 
                        name="renewal_Lastname" required>
                      </div>
                      <div class="col-4">
                        <label>Firstname</label>
                        <input type="text" name="renewal_Firstname" class="form-control" placeholder="" aria-label="Firstname" required>
                      </div>
                      <div class="col">
                        <label>Middle Initial</label>
                        <input type="text" name="renewal_mi" class="form-control" placeholder="" aria-label="M I" required>
                      </div>
                      <div class="col">
                        <label>Extension </label>
                        <input type="text" name="renewal_ext" class="form-control" placeholder="" aria-label="Extension" >
                      </div>
                    </div>
                    <div class="row" style="margin-top:15px ;">
                      <div class="col-4">
                        <label>Birthdate</label>
                        <input type="date" class="form-control" placeholder="" aria-label="Birthday" 
                        name="renewal_birthdate" style="padding: 7px 7px;margin: 8px 0;" required>
                      </div>
                      <div class="col">
                        <label>Birthplace</label>
                        <input type="text" class="form-control" placeholder="" aria-label="Birthplace" name="renewal_Birthplace" required>
                      </div>
                    </div>

                    <div class="row" style="margin-top:15px ;">
                      <div class="col-md-6">
                        <label>Street Address</label>
                        <input type="text" class="form-control" placeholder="" aria-label="Street Address" name="renewal_StreetAddress" required>
                      </div>
                      <div class="col-md-4">
                        <label>Barangay</label>
                        <input type="text" class="form-control" placeholder="" aria-label="Barangay" name="renewal_Barangay" required>
                      </div>
                      <div class="col">
                        <label>Zip Code</label>
                        <input type="text" class="form-control" placeholder="" aria-label="Zip Code" name="renewal_ZipCode" required>
                      </div>
                    </div>
                      <div class="row" style="margin-top:15px ;">
                      <div class="col">
                        <label>City/Municipality</label>
                        <input type="text" class="form-control" placeholder="" aria-label="City/Municipality" name="renewal_CityMunicipality" required>
                      </div>
                      <div class="col">
                        <label>Province</label>
                        <input type="text" class="form-control" placeholder="" aria-label="Province" name="renewal_Province" required>
                      </div>  
                    </div>
                    <div class="row" style="margin-top:15px ;">
                      <div class="col">
                        <label>Contact Number</label>
                        <input type="text" class="form-control" placeholder="" aria-label="Contact Number" name="renewal_Contactno" required>
                      </div>
                      <div class="col">
                        <label>Fax/Email</label>
                        <input type="text" class="form-control" placeholder="" aria-label="Fax/Email" name="renewal_FaxEmail" required>
                      </div>  
                       <div class="col">
                        <label>Civil Status</label>
                        <select id="renewal_civilstatus" name="renewal_civilstatus" class="form-select" required>
                          <option selected> </option>
                          <option value="Single"> Single </option>
                          <option value="Married"> Married </option>
                          <option value="Widower"> Widower </option>
                          <option value="Separated"> Separated </option>
                      </select>
                      </div>  
                    </div>
                    <div class="row" style="margin-top:15px ;">
                      <div class="col-md-6">
                        <label>Name of Spouse</label>
                        <input type="text" class="form-control" placeholder="" aria-label="Name of Spouse" name="renewal_NameofSpouse" required>
                      </div>
                      <div class="col-md-6">
                        <label>Birthdate of Spouse</label>
                        <input type="date" class="form-control" placeholder="" aria-label="Birthday" name="renewal_birthdateofspouse" style="padding: 7px 7px;margin: 8px 0;" >
                      </div>  
                        
                    </div>
                      <div class="row" style="margin-top:15px ;">
                      <div class="col">
                          <table class="table table-borderless" id="tbl_addchildren">
                            <thead style="border:0px none;">
                              <tr>

                                <th style="border:0px none;"> </th>
                                <th style="border:0px none;"> </th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td>
                                  <input type="text" class="form-control" placeholder="No. of Dependent" aria-label="No. of Dependent" name="NoofDependent_Renewal[]">
                                </td>
                                
                                <td>
                                  <input type="text" name="add_addchildinfo_Renewal[]" placeholder="Children Informations" class="form-control">
                                </td>
                                 <td>
                                  <input type="text" name="add_addage_Renewal[]" placeholder="Age" class="form-control">
                                </td>
                                <td>
                                  <button class="btn btn-info" type="button" name="addchildinfo_Renewal" id="addchildinfo_Renewal" value="add"> 
                                    <i class="bi bi-plus" style="width:20px;"></i> 
                                  </button>
                                </td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                      <!-- <div class="col">
                        <label>Children Informations</label>
                        <input type="text" class="form-control" placeholder="" aria-label="Children Informations" name="ChildrenInformations">
                      </div> -->
                    </div>

                  <h5 style="margin-top: 5%;"> <b><u>CHURCH INFORMATION </u></b></h5>
                    <div class="row" style="margin-top:15px ;">
                      <div class="col">
                        <input type="text" class="form-control" placeholder="Church Name" aria-label="Church Name" name="renewal_ChurchName" required>
                      </div>
                      <div class="col">
                        <input type="text" class="form-control" placeholder="Church Pastor Name" aria-label="ChurchPastorName" name="renewal_ChurchPastorName" required>
                      </div>
                    </div>
                    <div class="row" style="margin-top:15px ;">
                      <div class="col">
                        <input type="text" class="form-control" placeholder="Street Address" aria-label="Street Address" name="renewal_churchStreetAddress" required>
                      </div>
                      <div class="col">
                        <input type="text" class="form-control" placeholder="Barangay" aria-label="Barangay" name="renewal_churchBarangay" required>
                      </div>
                      <div class="col">
                        <input type="text" class="form-control" placeholder="Zip Code" aria-label="Zip Code" name="renewal_churchZipCode" required>
                      </div>
                    </div>
                    <div class="row" style="margin-top:15px ;" required>
                      <div class="col">
                        <input type="text" class="form-control" placeholder="City/Municipality" aria-label="City/Municipality" name="renewal_churchCityMunicipality" required>
                      </div>
                      <div class="col">
                        <input type="text" class="form-control" placeholder="Province" aria-label="Province" name="renewal_churchProvince" required>
                      </div>
                    </div>


                <div class="row mb-3" style="padding: 7px 7px;margin: 8px 0;">
                 

                   <label class="col-2 col-form-label" style="padding: 15px 7px;margin: 8px 0;"> Church status with ATWOC </label>
                  <div class="col" style="padding: 7px 7px;margin: 8px 0;">
                    <select id="renewal_relatedtoatwoc" name="renewal_relatedtoatwoc" class="form-select" required>
                        <option selected> Select option </option>
                        <option value="Associate"> Associate </option>
                        <option value="Affiliate"> Affiliate </option>
                        <option value="None"> None </option>
                      </select>
                  </div>
                </div>

                  <div class="row">
                    <div class="col">
                    </div>
                    <div class="col">
                       <button type="submit" name="addingrenewal" class="btn btn-primary btn-lg btn-block"> SAVE</button>
                    </div>
                    <div class="col">
                    </div>
                  </div>
                 </section>
      </form><!-- End floating Labels Form -->

      </div>
    </div>
</div>

  <div class="card">
    <div class="card-body">
      <h5 class="card-title"> </h5>
      <nav>
        <div class="nav nav-tabs" id="nav-tab" role="tablist">
          <button class="nav-link active" id="nav-newapp-tab" data-bs-toggle="tab" data-bs-target="#nav-newapp" type="button" role="tab" aria-controls="nav-newapp" aria-selected="true">NEW APP</button>

          <button class="nav-link" id="nav-renewal-tab" data-bs-toggle="tab" data-bs-target="#nav-renewal" type="button" role="tab" aria-controls="nav-renewal" aria-selected="false"> RENEWAL </button>
        </div>
      </nav>
      <div class="tab-content" id="nav-tabContent">
        <div class="tab-pane fade show active" id="nav-newapp" role="tabpanel" aria-labelledby="nav-newapp-tab" tabindex="0">
          <br>
          <div class="table-responsive">
          <table class="table table-sm" id="newapplist" style="width: 100%;">
                <thead>
                  <tr>
                    <th scope="col">#</th>
                     <th scope="col"> MinistersID </th>
                    <th scope="col"> NAME </th>
                    <th scope="col">ADDRESS</th>
                    <th scope="col">CLASS</th>
                    <th scope="col">Region</th>
                    <th scope="col">Status</th>
                    <th scope="col"></th>
                  </tr>
                </thead>
                <tbody>
                   <?php
                    $newapplists ="SELECT am.id,am.ministersidno,CONCAT(am.firstname,' ', am.middleInitial,'. ',am.lastname) as NAME,concat(amd.street,', ',amd.brgy,', ',amd.citymunicipality,', ' ,amd.province) as Address,am.fornewapp,rg.regionname,am.status
                    FROM `tbl_addmember` am 
                    INNER JOIN tbl_addmemberdetails amd on am.ministersidno = amd.ministeridno
                    INNER JOIN tbl_region rg on am.region = rg.regionid";

                    $query_newapp = mysqli_query($conn,$newapplists) or 
                      die (mysqli_error($conn));
                    while($rownew=$query_newapp->fetch_assoc())
                    {
                  ?>
                  <tr>

                     <td scope="col"><?=$rownew['id'];?></td>
                    <td scope="col"> <?=$rownew['ministersidno'];?> </td>
                    <td scope="col"><?=$rownew['NAME'];?></td>
                    <td scope="col"><?=$rownew['Address'];?></td>
                    <td scope="col"><?=$rownew['fornewapp'];?></td>
                    <td scope="col"><?=$rownew['regionname'];?></td>
                    <td scope="col"><?=$rownew['status'];?></td>
                    <td scope="col"> 
                      <button type="button" id="viewmemberbtn" class="btn btn-primary viewmemberbtn" data-bs-toggle="modal" data-bs-target="#viewmemberdetailsmodal"><i class="bi bi-eye-fill"></i>
                    </td>
                  </tr>
                  <?php
                }

                  ?>
                </tbody>
              </table>
              </div>
        </div>
        <div class="tab-pane fade" id="nav-renewal" role="tabpanel" aria-labelledby="nav-renewal-tab" tabindex="0">
          <br>
          <div class="table-responsive">
              <table class="table table-sm" id="renewallist">
                <thead>
                   <tr>
                    <th scope="col">#</th>
                    <th scope="col"> NAME </th>
                    <th scope="col">CHURCHNAME</th>
                    <th scope="col">ADDRESS</th>
                    <th scope="col">CLASS</th>
                    <th scope="col">PositionInChurch</th>
                    <th scope="col">Status</th>
                    <th scope="col"></th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                     <td scope="col">#</td>
                    <td scope="col"> NAME </td>
                    <td scope="col">CHURCHNAME</td>
                    <td scope="col">ADDRESS</td>
                    <td scope="col">CLASS</td>
                    <td scope="col">PIC</td>
                    <td scope="col">Status</td>
                    <td scope="col"></td>
                  </tr>
                </tbody>
              </table>
            </div>
        </div>
      </div>
              
    </div><!-- End Default Tabs -->
  </div>
</main><!-- End #main -->

<!-- Modal Dialog Scrollable -->
              
              <div class="modal fade" id="viewmemberdetailsmodal" tabindex="-1">
                <div class="modal-dialog modal-xl modal-dialog-scrollable">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title"> VIEW DETAILS </h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                      <div class="form-group">
                        <label> Minister's Id No. </label>
                        <input type="text" name="ministersidno" id="ministersidno" class="form-control" readonly>
                      </div>
                        <!-- <div id="memberdetails-container">
                        </div> -->

                          <div class="row">
                            <div class="col-sm">
                              
                            </div>
                            <div class="col-sm">
                              <img src="assets/img/fulllogo.jpg" width="400px"> 
                            </div>
                            <div class="col-sm">
                              
                            </div>
                          </div>
                          <div class="row">
                            <div class="col-sm" style="text-align:left;margin-top:3%;">
                               <span>  <b>MINISTER'S CREDENTIAL APPLICATION FORM </b></span>
                               <br><br>
                               <span> ( ) ORDAINED</span> 
                                <span style="margin-right: 7%;margin-left: 7%;"> ( ) LICENSE</span>
                                 <span> ( ) EXHORTER</span>
                            </div>
                            <div class="col-sm-2">
                              
                            </div>
                            <div class="col-sm-4" style="text-align:left;margin-top: 3%;border: 1px solid black;">
                              <span>
                                <b>FOR OFFICIAL USE ONLY:</b> <br>
                                <span> Date received: _____________________</span><br>
                                <span> Application fee: ____________________</span><br>
                                <span> Church Application: ________________</span><br>
                                <span> New Minister's No.: ________________</span>
                              </span>
                            </div>
                          </div>
                           <div class="row" style="margin-top:3%;">
                            <div class="col-sm">
                              <span> <b>PERSONAL INFORMATION</b></span>
                            </div>
                            <div class="col-sm">
                              
                            </div>
                          </div>
                           <div class="row">
                            <div class="col-sm-4">
                              <span> Name</span>
                            </div>
                            <div class="col-sm">
                              
                            </div>
                          </div>
                          <div class="row">
                            <div class="col-sm-2">
                              <span> Birthdate</span>
                            </div>
                            <div class="col-sm">
                              
                            </div>
                            <div class="col-sm-2">
                              <span> Gender </span>
                            </div>
                            <div class="col-sm">
                              
                            </div>
                          </div>
                          <div class="row">
                            <div class="col-sm-4">
                              <span> Place of Birth</span>
                            </div>
                            <div class="col-sm">
                              
                            </div>
                          </div>
                          <div class="row">
                            <div class="col-sm-2">
                              <span> Mailing Address</span>
                            </div>
                            <div class="col-sm-6">
                              
                            </div>
                            <div class="col-sm-4">
                              <span>  </span>
                            </div>
                          </div>
                          <div class="row">
                            <div class="col-sm-2">
                            </div>
                            <div class="col-sm-6" style="text-align:center;">
                              <span> Street  </span>
                            </div>
                            <div class="col-sm-4" style="text-align:center;">
                              <span> Barangay </span>
                            </div>
                          </div>
                           <div class="row">
                            <div class="col-sm-2">
                              <span>  </span>
                            </div>
                            <div class="col-sm"  style="text-align:center;">
                             <span> Street </span>
                            </div>
                            <div class="col-sm-2"  style="text-align:center;">
                              <span> Street </span>
                            </div>
                            <div class="col-sm-2" style="text-align:center;">
                              <span> Street </span>
                            </div>
                          </div>
                          <div class="row">
                            <div class="col-sm-2">
                              
                            </div>
                            <div class="col-sm" style="text-align:center;">
                              <span> City or Town </span>
                            </div>
                            <div class="col-sm-2" style="text-align:center;">
                              <span> Province </span>
                            </div>
                            <div class="col-sm-2" style="text-align:center;">
                              <span> Zip Code </span>
                            </div>
                          </div>
                          <div class="row">
                            <div class="col-sm-4">
                              <span> Contact Number</span>
                            </div>
                            <div class="col-sm">
                              
                            </div>
                          </div>
                          <div class="row">
                            <div class="col-sm-4">
                              <span> Fax/Email</span>
                            </div>
                            <div class="col-sm">
                              
                            </div>
                          </div>
                          <div class="row">
                            <div class="col-sm-4">
                              <span> Civil Status</span>
                            </div>
                            <div class="col-sm">
                              
                            </div>
                          </div>
                          <div class="row">
                            <div class="col-sm-4">
                              <span> Name of Spouse(<i>if married</i>)</span>
                            </div>
                            <div class="col-sm">
                              
                            </div>
                          </div>
                          <div class="row">
                            <div class="col-sm-4">
                              <span> Date of Birth</span>
                            </div>
                            <div class="col-sm">
                              
                            </div>
                            <div class="col-sm">
                              <span> No. of dependent</span>
                            </div>
                            <div class="col-sm-4">
                              
                            </div>
                          </div>
                          <div class="row">
                            <div class="col-sm-4">
                              <span> When were you born again?</span>
                            </div>
                            <div class="col-sm">
                              
                            </div>
                          </div>
                           <div class="row">
                            <div class="col-sm-4" style="font-size:15px;">
                              <span> When were you filled with the Holy Spirit? (Acts 2:4)</span>
                            </div>
                            <div class="col-sm">
                              
                            </div>
                          </div>
                           <div class="row" style="margin-top:3%;">
                            <div class="col-sm">
                              <span> <b>PPREVIOUS MINISTERIAL EXPERIENCE</b></span>
                            </div>
                            <div class="col-sm">
                              
                            </div>
                          </div>
                          <div class="row">
                            <div class="col-sm-4" style="font-size:15px;">
                              <span> Have you been licensed through another organization? </span>
                            </div>
                            <div class="col-sm">
                              
                            </div>
                          </div>
                          <div class="row">
                            <div class="col-sm-4">
                              <span>With whom</span>
                            </div>
                            <div class="col-sm-4">
                              
                            </div>
                            <div class="col-sm-2">
                              <span> Date</span>
                            </div>
                            <div class="col-sm-2">
                              
                            </div>
                          </div>
                          <div class="row">
                            <div class="col-sm-4" style="font-size:15px;">
                              <span> Have you been ordained through another organization? </span>
                            </div>
                            <div class="col-sm">
                              
                            </div>
                          </div>
                          <div class="row">
                            <div class="col-sm-4">
                              <span>With whom</span>
                            </div>
                            <div class="col-sm-4">
                              
                            </div>
                            <div class="col-sm-2">
                              <span> Date</span>
                            </div>
                            <div class="col-sm-2">
                              
                            </div>
                          </div>
                          <div class="row" style="margin-top:3%;">
                            <div class="col-sm">
                              <span> <b>Education</b> (Includes: Bible School,trade school or correspondence schools)</span>
                            </div>
                          </div>
                          <div class="row">
                            <div class="col-sm-4">
                              <span> Highschool </span>
                            </div>
                            <div class="col-sm-4">
                              
                            </div>
                            <div class="col-sm-2">
                              <span> Year</span>
                            </div>
                            <div class="col-sm-2">
                              
                            </div>
                          </div>
                          <div class="row">
                            <div class="col-sm-4">
                              <span> College </span>
                            </div>
                            <div class="col-sm-4">
                              
                            </div>
                            <div class="col-sm-2">
                              <span> Year</span>
                            </div>
                            <div class="col-sm-2">
                              
                            </div>
                          </div>
                          <div class="row">
                            <div class="col-sm-4">
                              <span> Vocational </span>
                            </div>
                            <div class="col-sm-4">
                              
                            </div>
                            <div class="col-sm-2">
                              <span> Year</span>
                            </div>
                            <div class="col-sm-2">
                              
                            </div>
                          </div>
                          <div class="row" style="margin-top:3%;">
                            <div class="col-sm">
                              <span> <b> EMPLOYMENT HISTORY</b></span>
                            </div>
                          </div>
                          <div class="row">
                            <div class="col-sm-4">
                              <span> Company Name </span>
                            </div>
                            <div class="col-sm-4">
                              
                            </div>
                            <div class="col-sm-2">
                              <span> Year </span>
                            </div>
                            <div class="col-sm-2">
                              
                            </div>
                          </div>
                          <div class="row">
                            <div class="col-sm-4">
                              <span> Company Name </span>
                            </div>
                            <div class="col-sm-4">
                              
                            </div>
                            <div class="col-sm-2">
                              <span> Year</span>
                            </div>
                            <div class="col-sm-2">
                              
                            </div>
                          </div>
                          <div class="row">
                            <div class="col-sm-4">
                              <span> Company Name </span>
                            </div>
                            <div class="col-sm-4">
                              
                            </div>
                            <div class="col-sm-2">
                              <span> Year</span>
                            </div>
                            <div class="col-sm-2">
                              
                            </div>
                          </div>
                          <div class="row" style="margin-top:3%;">
                            <div class="col-sm">
                              <span> <b> PRESENT FIELD OF MINISTRY</b></span>
                            </div>
                          </div>
                          <div class="row">
                            <div class="col-sm-4">
                              <span>  </span>
                            </div>
                            <div class="col-sm-4">
                              
                            </div>
                            <div class="col-sm-2">
                              <span> Describe </span>
                            </div>
                            <div class="col-sm-2">
                              
                            </div>
                          </div>
                          <div class="row" style="margin-top:3%;">
                            <div class="col-sm">
                              <span> <b> ACTIVITY </b></span>
                            </div>
                            <div class="col-sm-2">
                              
                            </div>
                          </div>
                          <div class="row" style="margin-top:3%;">
                            <div class="col-sm">
                              <span> <b> MINISTER'S CREDENTIAL </b></span>
                            </div>
                            <div class="col-sm-2">
                              
                            </div>
                          </div>
                          <div class="row">
                            <div class="col-sm">
                              <span> 1. Why have you chosen MKMI, Inc. Or ATWOC for ministerial paper?</span>
                            </div>
                            <div class="col-sm-2">
                              
                            </div>
                          </div>
                          <div class="row">
                            <div class="col-sm">
                              <span> 2. Are you committed to local Church? </span>
                            </div>
                            <div class="col-sm-2">
                              
                            </div>
                            <div class="col-sm">
                              <span> To what level? </span>
                            </div>
                            <div class="col-sm-2">
                              
                            </div>
                          </div>
                          <div class="row">
                            <div class="col-sm">
                              <span> 3. Pastor's Name </span>
                            </div>
                            <div class="col-sm-2">
                              
                            </div>
                          </div>
                           <div class="row">
                            <div class="col-sm">
                              <span> Church Name </span>
                            </div>
                            <div class="col-sm-2">
                              
                            </div>
                          </div>
                          <div class="row">
                            <div class="col-sm-2">
                              <span> Church Address </span>
                            </div>
                            <div class="col-sm-6">
                              
                            </div>
                            <div class="col-sm-4">
                              <span>  </span>
                            </div>
                          </div>
                          <div class="row">
                            <div class="col-sm-2">
                            </div>
                            <div class="col-sm-6" style="text-align:center;">
                              <span> Street  </span>
                            </div>
                            <div class="col-sm-4" style="text-align:center;">
                              <span> Barangay </span>
                            </div>
                          </div>
                           <div class="row">
                            <div class="col-sm-2">
                              <span>  </span>
                            </div>
                            <div class="col-sm"  style="text-align:center;">
                             <span> Street </span>
                            </div>
                            <div class="col-sm-2"  style="text-align:center;">
                              <span> Street </span>
                            </div>
                            <div class="col-sm-2" style="text-align:center;">
                              <span> Street </span>
                            </div>
                          </div>
                          <div class="row">
                            <div class="col-sm-2">
                              
                            </div>
                            <div class="col-sm" style="text-align:center;">
                              <span> City or Town </span>
                            </div>
                            <div class="col-sm-2" style="text-align:center;">
                              <span> Province </span>
                            </div>
                            <div class="col-sm-2" style="text-align:center;">
                              <span> Zip Code </span>
                            </div>
                          </div>
                           <div class="row">
                            <div class="col-sm">
                              <span> Contact No </span>
                            </div>
                            <div class="col-sm-2">
                              
                            </div>
                          </div>
                          <div class="row">
                            <div class="col-sm">
                              <span> 4. Please describe the call of God in your life </span>
                            </div>
                            <div class="col-sm">
                              
                            </div>
                          </div>
                          <div class="row">
                            <div class="col-sm">
                              <span> 5. Have you ever had  any civil of criminal proceeding against you? </span>
                            </div>
                            <div class="col-sm">
                              
                            </div>
                          </div>
                          <div class="row">
                            <div class="col-sm">
                              <span> If YES, explain </span>
                            </div>
                            <div class="col-sm">
                              
                            </div>
                          </div>
                          <div class="row">
                            <div class="col-sm">
                              <span> 6. Are there currently any judgments against you? </span>
                            </div>
                            <div class="col-sm">
                              
                            </div>
                          </div>
                          <div class="row">
                            <div class="col-sm">
                              <span> If YES, explain </span>
                            </div>
                            <div class="col-sm">
                              
                            </div>
                          </div>
                          <div class="row" style="margin-top:3%;">
                            <div class="col-sm">
                              <span><b> MINISTER'S STATEMENT </b></span>
                            </div>
                            
                          </div>
                          <div class="row">
                            <div class="col-sm">
                             <span> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;By my signature affixed to this statement, I set  myself in accord with all Tenets of Mike Keyes Ministries Int'l Inc. and All The World Outreach Churc, Inc. I will observe to always conduct myself in a manner becoming to Christ Jesus and His Kingdom. In word, in spirit and in converstation. I will see to it that there will never cause for  accusation to be made against me in the conduct  of my personal affairs of public ministry. I am willing to accept counsel and advice from MKMI/ATWOC, submitting myself in love, understanding that MKMI/ATWOC has the authority to revoke my ministerial papers if my conduct becomes reproachable.
                             </span>
                            </div>
                            
                          </div>
                          <div class="row" style="margin-top:5%;">
                            <div class="col-sm"  style="text-align:center;border-bottom: 1px solid black;">
                              
                            </div>
                            <div class="col-sm">
                              
                            </div>
                            <div class="col-sm"  style="text-align:center;border-bottom: 1px solid black;">
                              
                            </div>
                          </div>
                          <div class="row">
                            <div class="col-sm" style="text-align:center;">
                              <span>Applicants Signature</span>
                            </div>
                            <div class="col-sm">
                              
                            </div>
                            <div class="col-sm" style="text-align:center;">
                              <span>Date</span>
                            </div>
                          </div>











                    </div>
                    <div class="modal-footer">
                      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                      <button type="button" class="btn btn-primary">Save changes</button>
                    </div>
                  </div>
                </div>
              </div><!-- End Modal Dialog Scrollable-->

<?php include 'template/footer.php' ?>