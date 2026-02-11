<?php

//print_r($_GET);

function fetch_data(){
  include 'conn.php';

$query ="SELECT am.firstname, am.middleInitial,am.lastname,am.extension,am.createdDate,am.status,am.region,am.ministersidno,am.fornewapp,am.POC,am.Gender,am.birthdate,am.birthplace,am.civilstatus,amd.street,amd.brgy,amd.zipcode,amd.cityMunicipality,amd.province,amd.contactno,amd.faxemail,amd.spouse,amd.birthdateofspouse,amd.educ1,amd.educYear1,amd.educ2,amd.educYear2,amd.educ3,amd.educYear3,amd.emphistory1,amd.emphistoryyear1,amd.emphistory2,amd.emphistoryyear2,amd.emphistory3,amd.emphistoryyear3,SUM(ci.NoofDependent) AS sumNoofDependent,ci.NoofDependent,ci.childinfo_1,ci.Age,me.wwybornagain,me.wwyfwtheHolySpirit,me.anotherorganization,me.withwhom_anotherorg,me.anotherorgdate,me.ordainedthruanotherorg,me.withwhom_ordained,me.ordaineddate_anoorg,pm.ministryname,pm.ministryname,me.presentministry,me.descrbelow,me.activity,cd.churchname,cd.churchpastorsname,cd.churchstreet,cd.churchbrgy,cd.churchzipcode,cd.churchcitymunicipality,cd.churchprovince,cd.churchcontactno,cd.dateestablished,cd.annivdate,cd.approxmembers,cd.relationtoATWOC,cd.regionunder,cd.regiondirector,cd.licenseno,cd.remarks,cd.dateofrenewal,cd.nextrenewal,mc.whyChoseMKMI,mc.why,mc.committedtoLocalchurch,mc.level,mc.describecalling,mc.civilofcrime,mc.yesexplain,mc.currentlyjudments,mc.yesexplainjudge,pe.no, pe.prevminexperience,rg.regiondirectors,ps.positionname
  FROM tbl_addmember am
  INNER JOIN tbl_addmemberdetails amd on am.ministersidno=amd.ministeridno
  INNER JOIN tbl_childinfo ci on amd.ministeridno=ci.ministeridno
  INNER JOIN tbl_ministerialexp me on am.ministersidno = me.ministeridno
  LEFT JOIN tbl_presentministry pm on me.presentministry = pm.ministryNo
  INNER JOIN tbl_churchdetails cd on am.ministersidno = cd.ministeridno
  INNER JOIN tbl_ministerscredentials mc on am.ministersidno = mc.ministeridno
  INNER JOIN tbl_prevminexperience pe on am.ministersidno=pe.ministeridno
  INNER JOIN tbl_region rg on cd.regiondirector = rg.rd_id
  LEFT JOIN tbl_positions ps on am.POC = ps.positionID
  WHERE am.ministersidno='".$_GET['ministersidno']."'";

  $exec=mysqli_query($conn, $query);
  if(mysqli_num_rows($exec)>0){
    $row= mysqli_fetch_all($exec, MYSQLI_ASSOC);
    return $row;  
        
  }else{
    return $row=[];
  }
}

$fetchData= fetch_data();
// print_r($fetchData);

show_data($fetchData);
function show_data($fetchData){
 


 if(count($fetchData)>0){

      // $sn=1;
  foreach($fetchData as $data){ 
    // print_r($data);
         // $datadetails = array('ministersidno' => $_POST['ministersidno'],'Name' => $data['Name'],'createdDate' => $data['createdDate'], 'status' => $data['status'], 'region' => $data['region'], 'ministersidno' => $data['ministersidno'], 'fornewapp' => $data['fornewapp'], 'POC' => $data['POC'], 'Gender' => $data['Gender'], 'birthdate' => $data['birthdate'], 'birthplace' => $data['birthplace'], 'civilstatus' => $data['civilstatus'], 'street' => $data['street'], 'brgy' => $data['brgy'], 'zipcode' => $data['zipcode'], 'cityMunicipality' => $data['cityMunicipality'], 'province' => $data['province'], 'contactno' => $data['contactno'], 'faxemail' => $data['faxemail'], 'spouse' => $data['spouse'], 'birthdateofspouse' => $data['birthdateofspouse'], 'educ1' => $data['educ1'], 'educYear1' => $data['educYear1'], 'educ2' => $data['educ2'], 'educYear2' => $data['educYear2'],'educ3' => $data['educ3'], 'educYear3' => $data['educYear3'],'emphistory1' => $data['emphistory1'], 'emphistoryyear1' => $data['emphistoryyear1'],'emphistory2' => $data['emphistory2'], 'emphistoryyear2' => $data['emphistoryyear2'],'emphistory3' => $data['emphistory3'], 'emphistoryyear3' => $data['emphistoryyear3'],'sumNoofDependent' => $data['sumNoofDependent'],'NoofDependent' => $data['NoofDependent'], 'childinfo_1' => $data['childinfo_1'], 'Age' => $data['Age'], 'wwybornagain' => $data['wwybornagain'], 'wwyfwtheHolySpirit' => $data['wwyfwtheHolySpirit'], 'anotherorganization' => $data['anotherorganization'], 'withwhom_anotherorg' => $data['withwhom_anotherorg'], 'anotherorgdate' => $data['anotherorgdate'], 'ordainedthruanotherorg' => $data['ordainedthruanotherorg'], 'ordaineddate_anoorg' => $data['ordaineddate_anoorg'],'ministryname' => $data['ministryname'], 'presentministry' => $data['presentministry'], 'descrbelow' => $data['descrbelow'], 'churchname' => $data['churchname'], 'churchpastorsname' => $data['churchpastorsname'], 'churchstreet' => $data['churchstreet'], 'churchbrgy' => $data['churchbrgy'], 'churchzipcode' => $data['churchzipcode'], 'churchcitymunicipality' => $data['churchcitymunicipality'],'churchprovince' => $data['churchprovince'],'churchcontactno' => $data['churchcontactno'], 'dateestablished' => $data['dateestablished'], 'annivdate' => $data['annivdate'], 'approxmembers' => $data['approxmembers'], 'relationtoATWOC' => $data['relationtoATWOC'], 'regionunder' => $data['regionunder'], 'regiondirector' => $data['regiondirector'], 'licenseno' => $data['licenseno'], 'remarks' => $data['remarks'], 'dateofrenewal' => $data['dateofrenewal'], 'nextrenewal' => $data['nextrenewal'],'regiondirectors' => $data['regiondirectors']);

    $status = array("Single","Married","Widower","Separated");
    $civilstatus = "<select id='civilstatus' name='civilstatus' class='form-select' required>";
    foreach ($status as $st) {
      // print_r($st);
      if ($data['civilstatus'] == $st) {
        $civilstatus .='<option value="'.$st.'" selected>'.$st.'</option>';
      } else {
        $civilstatus .='<option value="'.$st.'">'.$st.'</option>';
      }
    }
    $civilstatus .= "</select>";

//
    $statusnewapp = array("Pending","Approved");
    $status = "<select id='statusnewapp' name='statusnewapp' class='form-select' required>";
    foreach ($statusnewapp as $fo) {
      // print_r($st);
      if ($data['status'] == $fo) {
        $status .='<option value="'.$fo.'" selected>'.$fo.'</option>';
      } else {
        $status .='<option value="'.$fo.'">'.$fo.'</option>';
      }
    }
    $status .= "</select>";

    $region = array("R01","R02","R03","R04","R05","R06","R07","R08");
    $names = array("Balatero Region","Batislaon Region","Bonite Region","Esic Region","Illurimo Region","Lumasag Region","Navas Region","Tutor Region");
    
    $regionname = "<select id='region' name='region' class='form-select' required>";
    foreach (array_combine($region, $names) as $rg => $ns) {
     // print_r($st);
        if ($data['region'] == $region) {
          $regionname .='<option value="'.$rg.'" selected>'.$ns.'</option>';
        } 
        else {
          $regionname .='<option value="'.$rg.'">'.$ns.'</option>';
        }
      }

    $regionname .= "</select>";

    $for = array("Ordained","License","Exhorter");
    $fornewapp = "<select id='fornewapp' name='fornewapp' class='form-select' required>";
    foreach ($for as $fna) {
     // print_r($st);
        if ($data['fornewapp'] == $fna) {
          $fornewapp .='<option value="'.$fna.'" selected>'.$fna.'</option>';
        } 
        else {
          $fornewapp .='<option value="'.$fna.'">'.$fna.'</option>';
        }
      }

    $fornewapp .= "</select>";

     $positioninchurch = array("SENIOR PASTOR","ASSISTANT PASTOR","ASSOCIATE PASTOR","YOUTH PASTOR","SUNDAY SCHOOL TEACHER","BIBLE STUDY TEACHER","CHURCH LEADER/OFFICER","YOUTH LEADER/OFFICER","MEN'S MINISTER LEADER/OFFICER","WOMEN'S MINISTRY LEADER/OFFICER","CELL GROUP LEADER/OFFICER","CHILDREN'S MINISTRY PASTOR","CHILDREN'S MINISTRY TEACHER","WORSHIP PASTOR","WORSHIP LEADER","WORSHIP TEAM MEMBER","EVANGELIST","MINISTRY OF HELPS");

    $poc = "<select id='positioninchurch' name='positioninchurch' class='form-select' required>";
    foreach ($positioninchurch as $pos) {
     // print_r($st);
        if ($data['positionname'] == $pos) {
          $poc .='<option value="'.$pos.'" selected>'.$pos.'</option>';
        } 
        else {
          $poc .='<option value="'.$pos.'">'.$pos.'</option>';
        }
      }

    $poc .= "</select>";

    $gender = array("MALE","FEMALE");

    $gen = "<select id='gender' name='gender' class='form-select' required>";
    foreach ($gender as $g) {
     // print_r($st);
        if ($data['Gender'] == $g) {
          $gen .='<option value="'.$g.'" selected>'.$g.'</option>';
        } 
        else {
          $gen .='<option value="'.$g.'">'.$g.'</option>';
        }
      }

    $gen .= "</select>";


    $regiondirector= array("Rev. Ronnie Balatero","Rev. George Batislaon","Rev. Ariel Bonite","Rev. Rodrigo Esic","Rev. Sabas Inot","Rev. Jesusa & Jewel Lumasag","Rev. Dennis Navas","Rev. Ramon Tutor");

    $regdir = "<select id='regiondirector' name='regiondirector' class='form-select' required>";
    foreach ($regiondirector as $rd) {
     // print_r($st);
        if ($data['regiondirectors'] == $rd) {
          $regdir .='<option value="'.$rd.'" selected>'.$rd.'</option>';
        } 
        else {
          $regdir .='<option value="'.$rd.'">'.$rd.'</option>';
        }
      }

    $regdir .= "</select>";


    $churchstatus = array("Associate","Affiliate","None");

    $churchstats = "<select id='relatedtoatwoc' name='relatedtoatwoc' class='form-select' required>";
    foreach ($churchstatus as $cs) {
     // print_r($st);
        if ($data['relationtoATWOC'] == $cs) {
          $churchstats .='<option value="'.$cs.'" selected>'.$cs.'</option>';
        } 
        else {
          $churchstats .='<option value="'.$cs.'">'.$cs.'</option>';
        }
      }

    $churchstats .= "</select>";

    $ministry = array("M01","M02","M03","M04","M05","M06","M07","M08","M09");
    $present = array("PASTOR","ASSISTANT PASTOR","YOUTH PASTOR","EVANGELIST","MISSIONARY","HELPS (DESCRIBE)","TEACHER","CHAPLAIN","OTHERS (DESCRIBE)");

    $fieldofministry = "<select id='presentfieldofministry' name='presentfieldofministry' class='form-select' required>";
    foreach (array_combine($ministry, $present) as $m => $pm) {
     // print_r($st);
        if ($data['presentministry'] == $ministry) {
          $fieldofministry .='<option value="'.$m.'" selected>'.$pm.'</option>';
        } 
        else {
          $fieldofministry .='<option value="'.$m.'">'.$pm.'</option>';
        }
      }

    $fieldofministry .= "</select>";
    

$acts = array("Full","Part time","Ianctive","Retired");
    $act = "<select id='activity' name='activity' class='form-select' required>";
    foreach ($acts as $ac) {
      // print_r($st);
      if ($data['activity'] == $ac) {
        $act .='<option value="'.$ac.'" selected>'.$ac.'</option>';
      } else {
        $act .='<option value="'.$ac.'">'.$ac.'</option>';
      }
    }
    $act .= "</select>";


    $commit = array("","YES","NO");

    $committedtoLocalchurch = "<select id='committedtoLocalchurch' name='committedtoLocalchurch' class='form-select'>";
    foreach ($commit as $clc) {
     // print_r($st);
        if ($data['committedtoLocalchurch'] == $clc) {
          $committedtoLocalchurch .='<option value="'.$clc.'" selected>'.$clc.'</option>';
        } 
        else {
          $committedtoLocalchurch .='<option value="'.$clc.'">'.$clc.'</option>';
        }
      }

    $committedtoLocalchurch .= "</select>";

    $lvl = array("","MODERATELY","LITTLE");

    $level = "<select id='level' name='level' class='form-select'>";
    foreach ($lvl as $ll) {
     // print_r($st);
        if ($data['level'] == $ll) {
          $level .='<option value="'.$ll.'" selected>'.$ll.'</option>';
        } 
        else {
          $level .='<option value="'.$ll.'">'.$ll.'</option>';
        }
      }

    $level .= "</select>";



    $license = array("","YES","NO");
    $licensedanotherorg = "<select id='licensedanotherorg' name='licensedanotherorg' class='form-select'>";
    foreach ($license as $lao) {
     // print_r($st);
        if ($data['anotherorganization'] == $lao) {
          $licensedanotherorg .='<option value="'.$lao.'" selected>'.$lao.'</option>';
        } 
        else {
          $licensedanotherorg .='<option value="'.$lao.'">'.$lao.'</option>';
        }
      }

    $licensedanotherorg .= "</select>";




           echo "
                   <div class='row' style='margin-top:3%;'>
                    <div class='col'>
                    </div>
                    <div class='col'>
                     <img src='assets/img/atwoclogo.jpg' width='400px'>
                    </div>
                    
                     <div class='col'>
                      
                    </div>
                  </div>

                  <div class='row' style='margin-top:3%'>
                    <div class='col'>
                    </div>
                    <div class='col' style='text-align:center;'>
                    
                    </div>
                     <div class='col'>
                      
                    </div>
                  </div>
                  <div class='row'>
                    <div class='col'>
                    </div>
                    <div class='col'>
                     
                    </div>
                    
                     <div class='col'>
                       <label class='col col-form-label'  style='padding: 5px 7px;margin: 8px 0;text-align-last: right;'>Status</label>
                    </div>
                    <div class='col'>
                        ".$status."
                    </div>
                  </div>
                  <div class='row' style='margin-top: 1%;'>
                    <div class='col'>
                    </div>
                    
                    <div class='col'>
                     
                    </div>
                     <div class='col' style='text-align-last:right;'>
                      <span> Region </span>
                    </div>
                    
                    <div class='col'>
                      ".$regionname." 
                  </div>
                </div>
                <div class='row' style='margin-top: 1%;'>
                  <div class='col'>
                  </div>
                
                  <div class='col'>
                   
                  </div>
                  <div class='col' style='text-align-last:right;'>
                    <span> Minister Id No. </span>
                  </div>
                  <div class='col'>
                    <input type='text' class='form-control' placeholder='' aria-label='' 
                        name='ministeridno' value='".$data['ministersidno']."' readonly>
                  </div>
                </div>

                <div class='row' style='margin-top:15px ;'>
                  <div class='col'>
                  </div>
                  <div class='col'>
                  </div>
                  <div class='col' style='text-align-last: right;'>
                    <span> For </span>
                  </div>
                  <div class='col'>
                  ".$fornewapp."
                  </div>
                </div>
                <div class='row' style='margin-top:15px ;'>
                  <div class='col'>
                  </div>
                  
                  <div class='col'>
                     
                  </div>
                  <div class='col' style='text-align-last: right;'>
                    <span> Position in Church </span>
                  </div>
                    <div class='col'>
                     ".$poc."
                  </div>
                </div>
                <div class='row' style='margin-top:15px ;'>
                  <div class='col'>
                  </div>
                  <div class='col'>   
                  </div>
                 
                  <div class='col' style='text-align-last: right;'>
                    <span> Gender </span>
                  </div>
                  <div class='col'>
                  ".$gen."
                  </div>
                </div>                  
                <section class='section'>
                 <h4 style='text-align: center;margin-top: 5%;margin-bottom: 5%;'> <b><u>PERSONAL INFORMATION </u></b></h4>
                    <div class='row' style='margin-top:3% ;'>
                      <div class='col-4'>
                        <label>Lastname</label>
                        <input type='text' class='form-control' placeholder='' aria-label='Lastname' 
                        name='Lastname' value='".$data['lastname']."' required>
                      </div>
                      <div class='col-4'>
                        <label>Firstname</label>
                        <input type='text' name='Firstname' class='form-control' placeholder='' aria-label='Firstname' value='".$data['firstname']."' required>
                      </div>
                      <div class='col'>
                        <label>Middle Initial</label>
                        <input type='text' name='mi' value='".$data['middleInitial']."' class='form-control' placeholder='' aria-label='M I' required>
                      </div>
                      <div class='col'>
                        <label>Extension </label>
                        <input type='text' name='ext' value='".$data['extension']."' class='form-control' placeholder='' aria-label='Extension' >
                      </div>
                    </div>
                    <div class='row' style='margin-top:15px ;'>
                      <div class='col-4'>
                        <label>Birthdate</label>
                        <input type='date' class='form-control' placeholder='' aria-label='Birthday' 
                        name='birthdate' value='".$data['birthdate']."' style='padding: 7px 7px;margin: 8px 0;' required>
                      </div>
                      <div class='col'>
                        <label>Birthplace</label>
                        <input type='text' class='form-control' placeholder='' aria-label='Birthplace' name='Birthplace' value='".$data['birthplace']."'  required>
                      </div>
                    </div>

                    <div class='row' style='margin-top:15px ;'>
                      <div class='col-md-6'>
                        <label>Street Address</label>
                        <input type='text' class='form-control' placeholder='' aria-label='Street Address' name='pi_StreetAddress' value='".$data['street']."' required>
                      </div>
                      <div class='col-md-4'>
                        <label>Barangay</label>
                        <input type='text' class='form-control' placeholder='' aria-label='Barangay' name='pi_Barangay' value='".$data['brgy']."' required>
                      </div>
                      <div class='col'>
                        <label>Zip Code</label>
                        <input type='text' class='form-control' placeholder='' aria-label='Zip Code' name='pi_ZipCode' value='".$data['zipcode']."' required>
                      </div>
                    </div>
                      <div class='row' style='margin-top:15px ;'>
                      <div class='col'>
                        <label>City/Municipality</label>
                        <input type='text' class='form-control' placeholder='' aria-label='City/Municipality' name='pi_CityMunicipality' value='".$data['cityMunicipality']."' required>
                      </div>
                      <div class='col'>
                        <label>Province</label>
                        <input type='text' class='form-control' placeholder='' aria-label='Province' name='pi_Province' value='".$data['province']."'  required>
                      </div>  
                    </div>
                    <div class='row' style='margin-top:15px ;'>
                      <div class='col'>
                        <label>Contact Number</label>
                        <input type='text' class='form-control' value='".$data['contactno']."' placeholder='' aria-label='Contact Number' name='Contactno' required>
                      </div>
                      <div class='col'>
                        <label>Fax/Email</label>
                        <input type='text' class='form-control' placeholder='' aria-label='Fax/Email' name='FaxEmail'  value='".$data['faxemail']."' required>
                      </div>  
                       <div class='col'>
                        <label>Civil Status</label>
                        ".$civilstatus."
                      </div>  
                    </div>
                    <div class='row' style='margin-top:15px ;'>
                      <div class='col-md-6'>
                        <label>Name of Spouse (If married)</label>
                        <input type='text' class='form-control' placeholder='' aria-label='Name of Spouse' name='NameofSpouse' value='".$data['spouse']."'>
                      </div>
                      <div class='col-md-6'>
                        <label>Birthdate of Spouse</label>
                        <input type='date' class='form-control' placeholder='' aria-label='Birthday' name='birthdateofspouse' value='".$data['birthdateofspouse']."' style='padding: 7px 7px;margin: 8px 0;' >
                      </div>  
                        
                    </div>
                      <div class='row' style='margin-top:15px ;'>
                      <div class='col'>
                          <table class='table table-borderless' id='childinfoadd'>
                            <thead style='border:0px none;'>
                              <tr>
                                <td>
                                  <input type='text' class='form-control' placeholder='No. of Dependent' aria-label='No. of Dependent' name='NoofDependent[]'>
                                </td>
                                
                                <td>
                                  <input type='text' name='add_addchildinfo[]' placeholder='Children Informations' class='form-control'>
                                </td>
                                 <td>
                                  <input type='text' name='add_addage[]' placeholder='Age' class='form-control'>
                                </td>
                                <td>
                                  <button class='btn btn-info' type='button' name='addchildinfo' id='addchildinfo' value='add'> 
                                    <i class='bi bi-plus' style='width:20px;'></i> 
                                  </button>
                                </td>
                              </tr>
                              <tr>

                                <th style='border:0px none;'> </th>
                                <th style='border:0px none;'> </th>
                              </tr>
                            </thead>
                          </table>
                        </div>
                    
                    </div>

                    <h5 style='margin-top: 3%;'> <b>EDUCATION </b></h5>

                    <div class='row' style='margin-top:15px ;'>
                      <div class='col'>
                        <input type='text' class='form-control' placeholder='1.)' aria-label='Education' name='educ1' value='".$data['educ1']."'>
                      </div>
                      <div class='col-2'>
                        <input type='text' name='educYear1' class='form-control' placeholder='Year' aria-label='Year' value='".$data['educYear1']."'>
                      </div>
                    </div>
                    <div class='row' style='margin-top:15px ;'>
                      <div class='col'>
                        <input type='text' class='form-control' placeholder='2.)' aria-label='' name='educ2' value='".$data['educ2']."' >
                      </div>
                      <div class='col-2'>
                        <input type='text' name='educYear2' class='form-control' placeholder='Year' aria-label='Year' value='".$data['educYear2']."'>
                      </div>
                    </div>
                    <div class='row' style='margin-top:15px ;'>
                      <div class='col'>
                        <input type='text' class='form-control' placeholder='3.)' aria-label='' name='educ3' value='".$data['educ3']."'>
                      </div>
                      <div class='col-2'>
                        <input type='text' name='educYear3' class='form-control' placeholder='Year' aria-label='Year' value='".$data['educYear3']."' >
                      </div>
                    </div>

                    <h5 style='margin-top: 5%;'> <b>EMPLOYMENT HISTORY </b></h5>

                    <div class='row' style='margin-top:15px ;'>
                      <div class='col'>
                        <input type='text' class='form-control' placeholder='1.)' aria-label='Employement History' name='emphistory1' value='".$data['emphistory1']."' >
                      </div>
                      <div class='col-2'>
                        <input type='text' name='emphistoryyear1' class='form-control' placeholder='Year' aria-label='Year' value='".$data['emphistoryyear1']."'>
                      </div>
                    </div>
                    <div class='row' style='margin-top:15px ;'>
                      <div class='col'>
                        <input type='text' class='form-control' placeholder='2.)' aria-label='Employment History' name='emphistory2' value='".$data['emphistoryyear1']."'>
                      </div>
                      <div class='col-2'>
                        <input type='text' name='emphistoryyear2' class='form-control' placeholder='Year' aria-label='Year' value='".$data['emphistoryyear2']."'>
                      </div>
                    </div>
                    <div class='row' style='margin-top:15px ;'>
                      <div class='col'>
                        <input type='text' class='form-control' placeholder='3.)' aria-label='Employment History' name='emphistory3' value='".$data['emphistory3']."'>
                      </div>
                      <div class='col-2'>
                        <input type='text' name='emphistoryyear3' class='form-control' placeholder='Year' aria-label='Year' value='".$data['emphistoryyear3']."'>
                      </div>
                    </div>
                    

                    <div class='row mb-3' style='padding: 7px 7px;margin: 8px 0;'>
                  <label class='col-4 col-form-label'>When were you born again?</label>
                  <div class='col'>
                    <input type='date' class='form-control' placeholder='' aria-label='' name='whenbornagain' style='padding: 7px 7px;margin: 8px 0;' value='".$data['wwybornagain']."'>
                      </div>
                  </div>

                   <div class='row mb-3' style='padding: 7px 7px;margin: 8px 0;'>
                    <label class='col-4 col-form-label'>When were you filled with the holy spirit? (Acts 2:4)</label>
                  <div class='col'>
                    <input type='date' class='form-control' placeholder='' aria-label='' name='whenfilledwHolySpirit' style='padding: 7px 7px;margin: 8px 0;' value='".$data['wwyfwtheHolySpirit']."'>
                      </div>
                  </div>


                  <h5 style='text-align: center;margin-top: 5%;margin-bottom: 5%;'> <b><u>CHURCH INFORMATION </u></b></h5>

                  <div class='row' style='margin-top:15px ;'>
                      <div class='col'>
                        <input type='text' class='form-control' placeholder='Church Pastor Name' aria-label='ChurchPastorName' name='ChurchPastorName' 
                        value='".$data['churchpastorsname']."' required>
                      </div>
                      <div class='col'>
                        <input type='text' class='form-control' placeholder='Church Name' aria-label='Church Name' name='ChurchName' value='".$data['churchname']."' required>
                      </div>
                      
                    </div>
                    <div class='row' style='margin-top:15px ;'>
                      <div class='col'>
                        <input type='text' class='form-control' placeholder='Street Address' aria-label='Street Address' name='churchStreetAddress' value='".$data['churchstreet']."' required>
                      </div>
                      <div class='col'>
                        <input type='text' class='form-control' placeholder='Barangay' aria-label='Barangay' name='churchBarangay' value='".$data['churchbrgy']."' required>
                      </div>
                      <div class='col'>
                        <input type='text' class='form-control' placeholder='Zip Code' aria-label='Zip Code' name='churchZipCode' value='".$data['churchzipcode']."' required>
                      </div>
                    </div>
                    <div class='row' style='margin-top:15px ;'>
                      <div class='col'>
                        <input type='text' class='form-control' placeholder='City/Municipality' aria-label='City/Municipality' name='churchCityMunicipality' value='".$data['churchcitymunicipality']."' required>
                      </div>
                      <div class='col'>
                        <input type='text' class='form-control' placeholder='Province' aria-label='Province' name='churchProvince' value='".$data['churchprovince']."' required>
                      </div>  
                    </div>
                    <div class='row mb-3' style='padding: 7px 7px;margin: 8px 0;'>
                    <label class='col-2 col-form-label' value='".$data['churchcontactno']."' style='padding: 15px 7px;margin: 8px 0;'>Contact No </label>
                    <div class='col-4' style='padding: 7px 7px;margin: 8px 0;' >
                      <input type='text' class='form-control' placeholder='' aria-label='Contact No' name='churchcontactno' value='".$data['contactno']."' required>
                    </div>
                    <div class='col-6'>
                      <label> REGIONAL DIRECTOR </label>
                        <div class='col'>
                          ".$regdir."
                        </div>
                    </div>

                 <div class='row mb-3' style='padding: 7px 7px;margin: 8px 0;'>
                   <label class='col-4 col-form-label' style='padding: 15px 7px;margin: 8px 0;'> Church status with ATWOC </label>
                  <div class='col' style='padding: 7px 7px;margin: 8px 0;'>
                    ".$churchstats."
                  </div>

                  <label class='col-2 col-form-label'  style='padding: 15px 7px;margin: 8px 0;'>Date Established</label>
                    <div class='col' style='padding: 7px 7px;margin: 8px 0;' >
                      <input type='input' name='dateestablished' value='".$data['dateestablished']."' class='form-control' placeholder='' aria-label='On what date?' required>
                    </div>


                </div>

                <div class='row mb-3' style='padding: 7px 7px;margin: 8px 0;'>
                    
                   <label class='col-2 col-form-label' style='padding: 15px 7px;margin: 8px 0;'>Anniversary Date</label>
                  <div class='col' style='padding: 7px 7px;margin: 8px 0;'>
                    <Input type='text'  name='anniversarydate' class='form-control' placeholder='' aria-label='On what date?' value='".$data['annivdate']."' required>
                  </div>

                   <label class='col-2 col-form-label'  style='padding: 5px 7px;margin: 8px 0;'>Approx Number of Members</label>
                  <div class='col' style='padding: 7px 7px;margin: 8px 0;' >
                    <input type='text' name='approxmember' value='".$data['approxmembers']."' class='form-control' placeholder='' aria-label='' required>
                  </div>
                </div>

                
                <h5 style='text-align: center;margin-top: 5%;margin-bottom: 5%;'> <b><u> FIELD OF MINISTRY </u></b></h5>

                 <div class='row' style='margin-top:15px ;'>
                    <div class='col-4'>
                      <label> PRESENT FIELD OF MINISTRY </label>
                        <div class='col'>
                          ".$fieldofministry."
                        </div>
                    </div>
                    <div class='col'>
                     <label>Describe </label>
                        <input type='text' class='form-control' placeholder='Describe below' aria-label='Describe below?' value='".$data['descrbelow']."' name='others_describe' >
                    </div>
                    <div class='col-2'>
                      <label> ACTIVITY </label>
                        <div class='col'>
                          ".$act."
                        </div>
                    </div>
                  </div>

                   <div class='row mb-3' style='padding: 7px 7px;margin: 8px 0;'>
                    <label class='col-4 col-form-label'  style='padding: 15px 7px;margin: 8px 0;'> Are you committed to local Church? </label>
                    <div class='col' style='padding: 7px 7px;margin: 8px 0;' >
                        
                          ".$committedtoLocalchurch."
                        
                    </div>
                    <label class='col-2 col-form-label'  style='padding: 15px 7px;margin: 8px 0;'>    To what level? </label>
                    <div class='col' style='padding: 7px 7px;margin: 8px 0;' >
                        ".$level."
                    </div>
                </div>
                    
                <div class='row mb-3' style='padding: 7px 7px;margin: 8px 0;'>
                    <label class='col-4 col-form-label'  style='padding: 15px 7px;margin: 8px 0;'> Please describe the call of God in your life: </label>
                    <div class='col' style='padding: 7px 7px;margin: 8px 0;' >
                      <input type='text' class='form-control' placeholder='' aria-label='Contact No' name='describecalling' value='".$data['describecalling']."'>
                    </div>
                </div>


                  <h5 style='text-align: center;margin-top: 5%;margin-bottom: 5%;'> <b><u> MINISTERIAL EXPERIENCE </u></b></h5>

                  <div class='row' style='margin-top:15px ;'>
                      <div class='col'>
                          <table class='table table-borderless' id='prevminisexp'>
                            <thead style='border:0px none;'>
                              <tr>
                                <td style='width:10%;'>
                                  <input type='text' class='form-control' placeholder='' aria-label='' name='no[]'>
                                </td>
                                <td>
                                  <input type='text' class='form-control' placeholder='Previous Ministerial Experience' aria-label='Previous Miniserial Experience' name='add_prevminexperience[]'>
                                </td>
                                <td>
                                  <button class='btn btn-info' type='button' name='add_prevexp' id='add_prevexp' value='add'> 
                                    <i class='bi bi-plus' style='width:20px;'></i> 
                                  </button>
                                </td>
                              </tr>
                              <tr>
                                <th style='border:0px none;'> </th>
                              </tr>
                            </thead>
                          </table>
                        </div>
                    </div>


                <div class='row mb-3' style='padding: 7px 7px;margin: 8px 0;'>
                  <label class='col-4 col-form-label'>Have you been licensed through another organization?</label>
                  <div class='col' style='padding: 7px 7px;margin: 8px 0;'>
                     ".$licensedanotherorg ."
                  </div>
                </div>
                <div class='row'>
                  <div class='col-2' style='text-align-last:right;'>
                    <label>With whom?</label>
                  </div>
                  <div class='col-4'>
                    <input type='text' name='withwhom_licensedanotherorg' class='form-control' placeholder='' aria-label='' value='".$data['withwhom_anotherorg']."' >
                  </div>
                  <div class='col'>
                    <label>On what date?</label>
                  </div>
                  <div class='col-4'>
                    <input type='date' name='date_licensedanotherorg'  value='".$data['ordaineddate_anoorg']."' class='form-control' placeholder='' aria-label='On what date?'  
                  </div>
                </div>
                <div class='row mb-3' style='padding: 7px 7px;margin: 8px 0;'>
                  <label class='col-4 col-form-label'>Have you been ordained through another organization?</label>
                  <div class='col' style='padding: 7px 7px;margin: 8px 0;'>
                    <select id='ordainedanotherorg' name='ordainedanotherorg' class='form-select'>
                        <option selected> </option>
                        <option value='Yes'> Yes </option>
                        <option value='No'> No </option>
                      </select>
                  </div>
                </div>
                <div class='row'>
                  <div class='col-2' style='text-align-last:right;'>
                    <label>With whom?</label>
                  </div>
                  <div class='col-4'>
                    <input type='text' name='withwhom_ordainedanotherorg' class='form-control' placeholder='' aria-label='' >
                  </div>
                  <div class='col'>
                    <label>On what date?</label>
                  </div>
                  <div class='col-4'>
                    <input type='date' name='date_ordainedanotherorg' class='form-control' placeholder='' aria-label='On what date?' >
                  </div>
                </div>
                  <div class='row mb-3' style='padding: 7px 7px;margin: 8px 0;'>
                    <label class='col-4 col-form-label'  style='padding: 15px 7px;margin: 8px 0;'> 1. Why have you chosen MKMI, Inc. Or ATWOC for ministerial paper?</label>
                    <div class='col' style='padding: 7px 7px;margin: 8px 0;' >

                        <select id='whyChoseMKMI' onchange='changeoption(this)' name='whyChoseMKMI' class='form-select' style='padding: 7px 7px;margin: 8px 0;'>
                          <option selected> </option>
                          <option value='Disaffiliation'> Disaffiliation from another organization. Why? </option>
                          <option value='Convenience'> Convenience </option>
                          <option value='Legal Reasons'> Legal Reasons  </option>
                          <option value='Agreement'> Agreement with the vision </option>
                        </select>
                    </div>
                    <input name='why' placeholder='Why?' class='form-control' type='text' style='display: none' id='Disaffiliation'>
                    <input name='why' placeholder='Why?' class='form-control' type='text' style='display: none' id='LegalReasons'>
                </div>
               
                <div class='row mb-3' style='padding: 7px 7px;margin: 8px 0;'>
                    <label class='col-4 col-form-label'  style='padding: 15px 7px;margin: 8px 0;'> 2. Have you ever had  any civil of criminal proceeding against you?  </label>
                    <div class='col' style='padding: 7px 7px;margin: 8px 0;' >
                        <select id='civilofcrime' name='civilofcrime' class='form-select' style='padding: 7px 7px;margin: 8px 0;'>
                          <option selected> </option>
                          <option value='Yes'> Yes </option>
                          <option value='No'> No </option>
                        </select>
                    </div>
                    <label class='col-2 col-form-label' style='padding: 15px 7px;margin: 8px 0;'> If YES, explain </label>
                    <div class='col' style='padding: 7px 7px;margin: 8px 0;' >
                       <input type='text' value='".$data['yesexplain']."' name='yesexplain' class='form-control' placeholder='' aria-label='' >
                    </div>
                </div>
                 <div class='row mb-3' style='padding: 7px 7px;margin: 8px 0;'>
                    <label class='col-4 col-form-label'  style='padding: 15px 7px;margin: 8px 0;'> 3. Are there currently any judgments against you?   </label>
                    <div class='col' style='padding: 7px 7px;margin: 8px 0;' >
                        <select id='currentlyjudments' name='currentlyjudments' class='form-select' style='padding: 7px 7px;margin: 8px 0;'>
                          <option selected> </option>
                          <option value='Yes'> Yes </option>
                          <option value='No'> No </option>
                        </select>
                    </div>
                    <label class='col-2 col-form-label'  style='padding: 15px 7px;margin: 8px 0;'> If YES, explain </label>
                    <div class='col' style='padding: 7px 7px;margin: 8px 0;' >
                       <input type='text' name='yesexplainjudge' class='form-control' placeholder='' aria-label='' value='".$data['yesexplainjudge']."'>
                    </div>
                </div>
                
                <div class='row mb-3' style='padding: 7px 7px;margin: 8px 0;'>
                   <label class='col-2 col-form-label' style='padding: 15px 7px;margin: 8px 0;'> Remarks</label>
                  <div class='col' style='padding: 7px 7px;margin: 8px 0;'>
                    <textarea class='form-control' name='remarks' placeholder='' id='floatingTextarea' style='height: 100px;'></textarea>
                  </div>
                </div>
                
                <div class='row mb-3' style='padding: 7px 7px;margin: 8px 0;'>
                  <label class='col-2 col-form-label'  style='padding: 5px 7px;margin: 8px 0;'> Date of Renewal</label>
                  <div class='col' style='padding: 7px 7px;margin: 8px 0;align-content: right;' >
                    <input type='date' name='daterenewalnewapp'  class='form-control' placeholder='' aria-label='' required>
                  </div>
                  <label class='col-2 col-form-label'  style='padding: 7px 7px;margin: 8px 0;'> Next Renewal</label>
                  <div class='col' style='padding: 7px 7px;margin: 8px 0;align-content: right;' >
                    <input type='date' name='nextnewapp' class='form-control' placeholder='' aria-label='' required>
                  </div>
                </div>
                <div class='row mb-3' style='padding: 7px 7px;margin: 8px 0;'>
                  <label class='col-2 col-form-label'  style='padding: 5px 7px;margin: 8px 0;'> Applicants Signature </label>
                  <div class='col' style='padding: 7px 7px;margin: 8px 0;align-content: right;' >
                    <input type='file' name='file[]' id='file'  class='form-control' placeholder='' aria-label='' >
                  </div>

                  <label class='col-2 col-form-label'  style='padding: 5px 7px;margin: 8px 0;'> Applicants ID Picture </label>
                  <div class='col' style='padding: 7px 7px;margin: 8px 0;align-content: right;' >
                    <input type='file' name='file[]' id='file'  class='form-control' placeholder='' aria-label='' >
                  </div>
                  
                </div>

                  <div class='row'>
                    <div class='col'>
                    </div>
                    <div class='col'>
                       <button type='submit' name='addingnewapp' class='btn btn-primary btn-lg btn-block'> SAVE</button>
                    </div>
                    <div class='col'>
                    </div>
                  </div>
                 </section>
      </form>";
    }
      
  }
  else{
       
    echo "<div class='row'>
      <div class='col-sm'> No Data Found </div> </div>"; 
  }
}

?>