<?php

//print_r($_GET);

function fetch_data(){
  include 'conn.php';

$query ="SELECT CONCAT(am.firstname,' ', am.middleInitial,'. ',am.lastname) as Name,am.createdDate,am.status,am.region,am.ministersidno,am.fornewapp,am.POC,am.Gender,am.birthdate,am.birthplace,am.civilstatus,amd.street,amd.brgy,amd.zipcode,amd.cityMunicipality,amd.province,amd.contactno,amd.faxemail,amd.spouse,amd.birthdateofspouse,amd.educ1,amd.educYear1,amd.educ2,amd.educYear2,amd.educ3,amd.educYear3,amd.emphistory1,amd.emphistoryyear1,amd.emphistory2,amd.emphistoryyear2,amd.emphistory3,amd.emphistoryyear3,SUM(ci.NoofDependent) AS sumNoofDependent,ci.NoofDependent,ci.childinfo_1,ci.Age,me.wwybornagain,me.wwyfwtheHolySpirit,me.anotherorganization,me.withwhom_anotherorg,me.anotherorgdate,me.ordainedthruanotherorg,me.withwhom_ordained,me.ordaineddate_anoorg,pm.ministryname,me.presentministry,me.descrbelow,me.activity,cd.churchname,cd.churchpastorsname,cd.churchstreet,cd.churchbrgy,cd.churchzipcode,cd.churchcitymunicipality,cd.churchprovince,cd.churchcontactno,cd.dateestablished,cd.annivdate,cd.approxmembers,cd.relationtoATWOC,cd.regionunder,cd.regiondirector,cd.licenseno,cd.remarks,cd.dateofrenewal,cd.nextrenewal,mc.whyChoseMKMI,mc.why,mc.committedtoLocalchurch,mc.level,mc.describecalling,mc.civilofcrime,mc.yesexplain,mc.currentlyjudments,mc.yesexplainjudge,pe.no, pe.prevminexperience
  FROM tbl_addmember am
  INNER JOIN tbl_addmemberdetails amd on am.ministersidno=amd.ministeridno
  INNER JOIN tbl_childinfo ci on amd.ministeridno=ci.ministeridno
  INNER JOIN tbl_ministerialexp me on am.ministersidno = me.ministeridno
  LEFT JOIN tbl_presentministry pm on me.presentministry = pm.ministryNo
  INNER JOIN tbl_churchdetails cd on am.ministersidno = cd.ministeridno
  INNER JOIN tbl_ministerscredentials mc on am.ministersidno = mc.ministeridno
  INNER JOIN tbl_prevminexperience pe on am.ministersidno=pe.ministeridno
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
         $datadetails = array('ministersidno' => $_GET['ministersidno'],'Name' => $data['Name'],'createdDate' => $data['createdDate'], 'status' => $data['status'], 'region' => $data['region'], 'ministersidno' => $data['ministersidno'], 'fornewapp' => $data['fornewapp'], 'POC' => $data['POC'], 'Gender' => $data['Gender'], 'birthdate' => $data['birthdate'], 'birthplace' => $data['birthplace'], 'civilstatus' => $data['civilstatus'], 'street' => $data['street'], 'brgy' => $data['brgy'], 'zipcode' => $data['zipcode'], 'cityMunicipality' => $data['cityMunicipality'], 'province' => $data['province'], 'contactno' => $data['contactno'], 'faxemail' => $data['faxemail'], 'spouse' => $data['spouse'], 'birthdateofspouse' => $data['birthdateofspouse'], 'educ1' => $data['educ1'], 'educYear1' => $data['educYear1'], 'educ2' => $data['educ2'], 'educYear2' => $data['educYear2'],'educ3' => $data['educ3'], 'educYear3' => $data['educYear3'],'emphistory1' => $data['emphistory1'], 'emphistoryyear1' => $data['emphistoryyear1'],'emphistory2' => $data['emphistory2'], 'emphistoryyear2' => $data['emphistoryyear2'],'emphistory3' => $data['emphistory3'], 'emphistoryyear3' => $data['emphistoryyear3'],'sumNoofDependent' => $data['sumNoofDependent'],'NoofDependent' => $data['NoofDependent'], 'childinfo_1' => $data['childinfo_1'], 'Age' => $data['Age'], 'wwybornagain' => $data['wwybornagain'], 'wwyfwtheHolySpirit' => $data['wwyfwtheHolySpirit'], 'anotherorganization' => $data['anotherorganization'], 'withwhom_anotherorg' => $data['withwhom_anotherorg'], 'anotherorgdate' => $data['anotherorgdate'], 'ordainedthruanotherorg' => $data['ordainedthruanotherorg'], 'ordaineddate_anoorg' => $data['ordaineddate_anoorg'],'ministryname' => $data['ministryname'], 'presentministry' => $data['presentministry'], 'descrbelow' => $data['descrbelow'], 'churchname' => $data['churchname'], 'churchpastorsname' => $data['churchpastorsname'], 'churchstreet' => $data['churchstreet'], 'churchbrgy' => $data['churchbrgy'], 'churchzipcode' => $data['churchzipcode'], 'churchcitymunicipality' => $data['churchcitymunicipality'],'churchprovince' => $data['churchprovince'],'churchcontactno' => $data['churchcontactno'], 'dateestablished' => $data['dateestablished'], 'annivdate' => $data['annivdate'], 'approxmembers' => $data['approxmembers'], 'relationtoATWOC' => $data['relationtoATWOC'], 'regionunder' => $data['regionunder'], 'regiondirector' => $data['regiondirector'], 'licenseno' => $data['licenseno'], 'remarks' => $data['remarks'], 'dateofrenewal' => $data['dateofrenewal'], 'nextrenewal' => $data['nextrenewal']);

          echo "<div class='row'>
            <div class='col-sm' style='text-align:left;margin-top:3%;'>
                               <span>  <b>MINISTER'S CREDENTIAL APPLICATION FORM </b></span>
                               <br><br>
                               <span> ( ) ORDAINED</span> 
                                <span style='margin-right: 7%;margin-left: 7%;'> ( ) LICENSE</span>
                                 <span> ( ) EXHORTER</span>
                            </div>
                            <div class='col-sm-2'>
                              
                            </div>
                           <div class='row' style='margin-top:3%;'>
                            <div class='col-sm'>
                              <span> <b> PERSONAL INFORMATION</b></span>
                            </div>
                            <div class='col-sm'>
                              
                            </div>
                          </div>
                           <div class='row'>
                            <div class='col-sm-2'>
                              <span> Name</span>
                            </div>
                            <div class='col-sm' style='text-align:left;color:blue'>
                              <p><b>".$data['Name']." </b></p>
                            </div>
                          </div>
                          <div class='row'>
                            <div class='col-sm-2'>
                              <span> Birthdate</span>
                            </div>
                            <div class='col-sm' style='color:blue'>
                               <p><b> ".$data['birthdate']." </b></p>
                            </div>
                            <div class='col-sm-2'>
                              <span> Gender </span>
                            </div>
                            <div class='col-sm' style='color:blue'>
                               <p><b> ".$data['Gender']."   </b></p>
                            </div>
                          </div>
                          <div class='row'>
                            <div class='col-sm-2' >
                              <span> Place of Birth</span>
                            </div>
                            <div class='col-sm' style='color:blue'>
                               <p><b> ".$data['birthplace']."   </b></p>
                            </div>
                          </div>
                          <div class='row'>
                            <div class='col-sm-2'>
                              <span> Mailing Address</span>
                            </div>
                            <div class='col-sm-6' style='text-align:center;color:blue'>
                               <p><b> ".$data['street']."  </b></p>
                            </div>
                            <div class='col-sm-4' style='text-align:center;color:blue'>
                               <p><b>  ".$data['brgy']."  </b></p>
                            </div>
                          </div>
                          <div class='row'>
                            <div class='col-sm-2'>
                            </div>
                            <div class='col-sm-6' style='text-align:center;'>
                              <span> Street  </span>
                            </div>
                            <div class='col-sm-4' style='text-align:center;'>
                              <span> Barangay </span>
                            </div>
                          </div>
                           <div class='row'>
                            <div class='col-sm-2'>
                              <span>  </span>
                            </div>
                            <div class='col-sm'  style='text-align:center;color:blue'>
                              <p><b> ".$data['cityMunicipality']."  </b></p>
                            </div>
                            <div class='col-sm-2'  style='text-align:center;color:blue'>
                               <p><b>  ".$data['province']."  </b></p>
                            </div>
                            <div class='col-sm-2' style='text-align:center;center;color:blue'>
                              <p><b>  ".$data['zipcode']." </b></p>
                            </div>
                          </div>
                          <div class='row'>
                            <div class='col-sm-2'>
                              
                            </div>
                            <div class='col-sm' style='text-align:center;'>
                              <span> City or Town </span>
                            </div>
                            <div class='col-sm-2' style='text-align:center;'>
                              <span> Province </span>
                            </div>
                            <div class='col-sm-2' style='text-align:center;'>
                              <span> Zip Code </span>
                            </div>
                          </div>
                          <div class='row'>
                            <div class='col-sm-4'>
                              <span> Contact Number</span>
                            </div>
                            <div class='col-sm' style='color:blue'>
                              <p><b> ".$data['contactno']." </b></p>
                            </div>
                          </div>
                          <div class='row'>
                            <div class='col-sm-4'>
                              <span> Fax/Email</span>
                            </div>
                            <div class='col-sm' style='color:blue'>
                              <p><b> ".$data['faxemail']." </b></p>
                            </div>
                          </div>
                          <div class='row'>
                            <div class='col-sm-4'>
                              <span> Civil Status</span>
                            </div>
                            <div class='col-sm' style='color:blue'>
                               <p><b>  ".$data['civilstatus']." </b></p>
                            </div>
                          </div>
                          <div class='row'>
                            <div class='col-sm-4'>
                              <span> Name of Spouse(<i>if married</i>)</span>
                            </div>
                            <div class='col-sm' style='color:blue'>
                              <p><b>  ".$data['spouse']." </b></p>
                            </div>
                          </div>
                          <div class='row'>
                            <div class='col-sm-4'>
                              <span> Date of Birth</span>
                            </div>
                            <div class='col-sm' style='color:blue'> 
                              <p><b> ".$data['birthdateofspouse']." </b></p>
                            </div>
                          </div>
                          <div class='row'>
                            <div class='col-sm-4'>
                              <span>  No. of dependent</span>
                            </div>
                            <div class='col-sm' style='color:blue'> 
                              <p><b> ".$data['NoofDependent']." </b></p>
                            </div>
                            <div class='col-sm' style='color:blue'> 
                              <p><b> ".$data['childinfo_1']." </b></p>
                            </div>
                            <div class='col-sm' style='color:blue'> 
                              <p><b> ".$data['Age']." </b></p>
                            </div>
                            <div class='col-sm'>
                              <span></span>
                            </div>
                          </div>
                           

                          <div class='row' style='margin-top:3%;'>
                            <div class='col-sm'>
                              <span> <b>Education</b> (Includes: Bible School,trade school or correspondence schools)</span>
                            </div>
                          </div>
                          <div class='row'  style='margin-top:2%;'>
                            <div class='col-sm-2'>
                              <span> 1. </span>
                            </div>
                            <div class='col-sm-4' style='color:blue'>
                              <p><b> ".$data['educ1']." </b></p>
                            </div>
                            <div class='col-sm-2'>
                              <span> Year</span>
                            </div>
                            <div class='col-sm-2' style='color:blue'>
                               <p><b>  ".$data['educYear1']." </b></p>
                            </div>
                          </div>
                          <div class='row'>
                            <div class='col-sm-2'>
                              <span> 2. </span>
                            </div>
                            <div class='col-sm-4' style='color:blue'>
                               <p><b>  ".$data['educ2']." </b></p>
                            </div>
                            <div class='col-sm-2'>
                              <span> Year</span>
                            </div>
                            <div class='col-sm-2' style='color:blue'>
                              <p><b> ".$data['educYear2']." </b></p>
                            </div>
                          </div>
                          <div class='row'>
                            <div class='col-sm-2'>
                              <span> 3. </span>
                            </div>
                            <div class='col-sm-4' style='color:blue'>
                              <p><b> ".$data['educ3']." </b></p>
                            </div>
                            <div class='col-sm-2'>
                              <span> Year</span>
                            </div>
                            <div class='col-sm-2' style='color:blue'>
                               <p><b> ".$data['educYear3']." </b></p>
                            </div>
                          </div>
                          <div class='row' style='margin-top:3%;'>
                            <div class='col-sm'>
                              <span> <b> EMPLOYMENT HISTORY</b></span>
                            </div>
                          </div>
                          <div class='row'>
                            <div class='col-sm-2'>
                              <span> Company Name </span>
                            </div>
                            <div class='col-sm-4' style='color:blue'>
                             <p><b> ".$data['emphistory1']." </b></p>
                            </div>
                            <div class='col-sm-2'>
                              <span> Year </span>
                            </div>
                            <div class='col-sm-2' style='color:blue'>
                              <p><b> ".$data['emphistoryyear1']." </b></p>
                            </div>
                          </div>
                          <div class='row'>
                            <div class='col-sm-2'>
                              <span> Company Name </span>
                            </div>
                            <div class='col-sm-4' style='color:blue'>
                              <p><b> ".$data['emphistory2']." </b></p>
                            </div>
                            <div class='col-sm-2'>
                              <span> Year</span>
                            </div>
                            <div class='col-sm-2' style='color:blue'>
                               <p><b> ".$data['emphistoryyear2']." </b></p>
                            </div>
                          </div>
                          <div class='row'>
                            <div class='col-sm-2'>
                              <span> Company Name </span>
                            </div>
                            <div class='col-sm-4' style='color:blue'>
                              <p><b> ".$data['emphistory3']."  </b></p>
                            </div>
                            <div class='col-sm-2'>
                              <span> Year</span>
                            </div>
                            <div class='col-sm-2' style='color:blue'>
                              <p><b> ".$data['emphistoryyear3']." </b></p>
                            </div>
                          </div>

                          <div class='row'>
                            <div class='col-sm-4'>
                              <span> When were you born again?</span>
                            </div>
                            <div class='col-sm' style='color:blue'>
                              <p><b> ".$data['wwybornagain']." </b></p>
                            </div>
                          </div>
                           <div class='row'>
                            <div class='col-sm-4' style='font-size:15px;'>
                              <span> When were you filled with the Holy Spirit? (Acts 2:4)</span>
                            </div>
                            <div class='col-sm' style='color:blue'>
                              <p><b> ".$data['wwyfwtheHolySpirit']." </b></p>
                            </div>
                          </div>

                          <!-- <h5 style='text-align: center;margin-top: 5%;margin-bottom: 5%;'> <b><u>CHURCH INFORMATION </u></b></h5> -->
                           <div class='row' style='margin-top:3%;'> 
                            <div class='col-sm'>
                              <span> <b> CHURCH INFORMATION </b></span>
                            </div>
                            <div class='col-sm'>
                              
                            </div>
                          </div>
                          <div class='row'>
                            <div class='col-sm-2'>
                              <span> Regional Director </span>
                            </div>
                            <div class='col-sm' style='color:blue'>
                              <p><b> ".$data['regiondirector']." </b></p>
                            </div>
                          </div>
                           <div class='row'>
                            <div class='col-sm-2'>
                              <span> Pastor's Name </span>
                            </div>
                            <div class='col-sm' style='color:blue'>
                              <p><b> ".$data['churchpastorsname']." </b></p>
                            </div>
                          </div>
                           <div class='row'>
                            <div class='col-sm-2'>
                              <span> Church Name </span>
                            </div>
                            <div class='col-sm' style='color:blue'>
                              <p><b> ".$data['churchname']." </b></p>
                            </div>
                            <div class='col-sm-4' style='text-align:right;'>
                              <span> Approx Number of Members </span>
                            </div>
                            <div class='col-sm' style='color:blue'>
                              <p><b> ".$data['approxmembers']." </b></p>
                            </div>
                          </div>
                          <div class='row'>
                            <div class='col-sm-4'>
                              <span> Church Address </span>
                            </div>
                            <div class='col-sm-4' style='text-align:center;color:blue'>
                              <p><b> ".$data['churchstreet']." </b></p>
                            </div>
                            <div class='col-sm-4' style='text-align:center;color:blue'>
                              <p><b>   ".$data['churchbrgy']." </b></p>
                            </div>
                          </div>
                          <div class='row'>
                            <div class='col-sm-2'>
                            </div>
                            <div class='col-sm-6' style='text-align:center;'>
                              <span> Street  </span>
                            </div>
                            <div class='col-sm-4' style='text-align:center;'>
                              <span> Barangay </span>
                            </div>
                          </div>
                           <div class='row'>
                            <div class='col-sm-2'>
                              <span>  </span>
                            </div>
                            <div class='col-sm-4'  style='text-align:center;color:blue'>
                             <p><b> ".$data['churchcitymunicipality']." </b></p>
                            </div>
                            <div class='col-sm-4'  style='text-align:center;color:blue'>
                             <p><b> ".$data['churchprovince']." </b></p>
                            </div>
                            <div class='col-sm-2' style='text-align:center;color:blue'>
                             <p><b> ".$data['churchzipcode']." </b></p>
                            </div>
                          </div>
                          <div class='row'>
                            <div class='col-sm-2'>
                              
                            </div>
                            <div class='col-sm' style='text-align:center;'>
                              <span> City or Town </span>
                            </div>
                            <div class='col-sm-2' style='text-align:center;'>
                              <span> Province </span>
                            </div>
                            <div class='col-sm-2' style='text-align:center;'>
                              <span> Zip Code </span>
                            </div>
                          </div>
                           <div class='row'>
                            <div class='col-sm-2'>
                              <span> Contact No </span>
                            </div>
                            <div class='col-sm' style='color:blue'>
                              <p><b> ".$data['churchcontactno']." </b></p>
                            </div>
                            <div class='col-sm-4' style='text-align:right;'>
                              <span> Church status with ATWOC </span>
                            </div>
                            <div class='col-sm' style='color:blue'>
                              <p><b> ".$data['relationtoATWOC']." </b></p>
                            </div>
                          </div>
                          <div class='row'>
                            <div class='col-sm-2'>
                              <span> Date of Renewal </span>
                            </div>
                            <div class='col-sm' style='color:blue'>
                              <p><b> ".$data['dateofrenewal']." </b></p>
                            </div>
                             <div class='col-sm-2'>
                              <span> Next Renewal Date </span>
                            </div>
                            <div class='col-sm' style='color:blue'>
                              <p><b> ".$data['nextrenewal']." </b></p>
                            </div>
                          </div>

                          <div class='row' style='margin-top:3%;'> 
                            <div class='col-sm'>
                              <span> <b> FIELD OF MINISTRY </b></span>
                            </div>
                            <div class='col-sm'>
                              
                            </div>
                          </div>
                           <!-- <h5 style='text-align: center;margin-top: 5%;margin-bottom: 5%;'> <b><u>FIELD OF MINISTRY </u></b></h5> -->

                            <div class='row'>
                              <div class='col-sm-4'>
                                 <span> Present field of ministry </span>
                              </div>
                              <div class='col-sm-2' style='color:blue'>
                                <p><b> ".$data['ministryname']." </b></p>
                              </div>
                            </div>
                             <div class='row'>
                              <div class='col-sm-2'>
                                <span> Describe </span>
                              </div>
                              <div class='col-sm' style='color:blue'>
                                 <p><b>".$data['descrbelow']." </b></p>
                              </div>
                            </div>
                            <div class='row'>
                            <div class='col-sm-2'>
                              <span> Activity </span>
                            </div>
                            <div class='col-sm' style='color:blue'>
                             <p><b> ".$data['activity']." </b></p>
                            </div>
                          </div>

                          <div class='row'>
                            <div class='col-sm'>
                              <span> Are you committed to local Church? </span>
                            </div>
                            <div class='col-sm' style='color:blue'>
                               <p><b> ".$data['committedtoLocalchurch']." </b></p>
                            </div>
                            <div class='col-sm-2'>
                              <span> To what level? </span>
                            </div>
                            <div class='col-sm' style='color:blue'>
                              <p><b> ".$data['level']." </b></p>
                            </div>
                          </div>

                          <div class='row'>
                            <div class='col-sm'>
                              <span> Please describe the call of God in your life </span>
                            </div>
                            <div class='col-sm' style='color:blue'>
                              <p><b> ".$data['describecalling']." </b></p>
                            </div>
                          </div>


                           <div class='row' style='margin-top:3%;'> 
                            <div class='col-sm'>
                              <span> <b>MINISTERIAL EXPERIENCE</b></span>
                            </div>
                            <div class='col-sm'>
                              
                            </div>
                          </div>
                          <div class='row' style='margin-top:3%;'> 
                            <div class='col-sm'>
                              <span> Previous Ministerial experience </span>
                            </div>
                            <div class='col-sm-2' style='color:blue'>
                              <p> <b>".$data['no']." </b></p>
                            </div>
                            <div class='col-sm' style='color:blue'>
                              <p> <b>".$data['prevminexperience']."</b> </p>
                            </div>
                          </div>
                          <div class='row'>
                            <div class='col-sm' style='font-size:15px;'>
                              <span> Have you been licensed through another organization? </span>
                            </div>
                            <div class='col-sm' style='color:blue'>
                              <p><b> ".$data['anotherorganization']." </b></p>
                            </div>
                          </div>
                          <div class='row'>
                            <div class='col-sm-4' style='text-align:right;'>
                              <span>With whom</span>
                            </div>
                            <div class='col-sm-4' style='color:blue'>
                              <p><b> ".$data['withwhom_anotherorg']." </b></p>
                            </div>
                            <div class='col-sm-2' style='text-align:right;'>
                              <span> Date</span>
                            </div>
                            <div class='col-sm-2' style='color:blue'>
                              <p><b> ".$data['anotherorgdate']." </b></p>
                            </div>
                          </div>
                          <div class='row'>
                            <div class='col-sm' style='font-size:15px;'>
                              <span> Have you been ordained through another organization? </span>
                            </div>
                            <div class='col-sm' style='color:blue;text-align:left;'>
                               <p><b> ".$data['ordainedthruanotherorg']." </b></p>
                            </div>
                          </div>
                          <div class='row'>
                            <div class='col-sm-4' style='text-align:right'>
                              <span>With whom</span>
                            </div>
                            <div class='col-sm-4' style='color:blue;text-align:left;'>
                              <p><b> ".$data['withwhom_ordained']." </b></p>
                            </div>
                            <div class='col-sm-2'  style='text-align:right;'>
                              <span> Date</span>
                            </div>
                            <div class='col-sm-2' style='text-align:left;color:blue'>
                              <p><b> ".$data['ordaineddate_anoorg']." </b></p>
                            </div>
                          </div>
                        
                          <div class='row'>
                            <div class='col-sm'>
                              <span> Why have you chosen MKMI, Inc. Or ATWOC for ministerial paper?</span>
                            </div>
                            <div class='col-sm-2' style='color:blue'>
                              <p><b> ".$data['whyChoseMKMI']." </b></p>
                            </div>
                             <div class='col-sm-4' style='color:blue'>
                              <p><b> ".$data['why']." </b></p>
                            </div>
                          </div>
                          
                          
                          <div class='row'>
                            <div class='col-sm'>
                              <span> Have you ever had  any civil of criminal proceeding against you? </span>
                            </div>
                            <div class='col-sm' style='color:blue'>
                              <p><b> ".$data['civilofcrime']." </b></p>
                            </div>
                          </div>
                          <div class='row'>
                            <div class='col-sm'>
                              <span> If YES, explain </span>
                            </div>
                            <div class='col-sm' style='color:blue'>
                              <p><b> ".$data['yesexplain']." </b></p>
                            </div>
                          </div>
                          <div class='row'>
                            <div class='col-sm'>
                              <span> Are there currently any judgments against you? </span>
                            </div>
                            <div class='col-sm' style='color:blue'>
                              <p><b> ".$data['currentlyjudments']." </b></p>
                            </div>
                          </div>
                          <div class='row'>
                            <div class='col-sm'>
                              <span> If YES, explain </span>
                            </div>
                            <div class='col-sm' style='color:blue'>
                              <p><b> ".$data['yesexplainjudge']." </b></p>
                            </div>
                          </div>
                          <div class='row' style='margin-top:5%;'>
                            <div class='col-sm'  style='text-align:center;border-bottom: 1px solid black;'>
                              <img src='ministersig/".$data['ministersidno']."/.jpg'>
                            </div>
                            <div class='col-sm'>
                              
                            </div>
                            <div class='col-sm'  style='text-align:center;border-bottom: 1px solid black;'>
                               <p><b> ".$data['createdDate']." </b></p>
                            </div>
                          </div>
                          <div class='row'>
                            <div class='col-sm' style='text-align:center;'>
                              <span>Applicants Signature</span>
                            </div>
                            <div class='col-sm'>
                              
                            </div>
                            <div class='col-sm' style='text-align:center;'>
                              <span>Date</span>
                            </div>
                          </div>

                        </div>";
    }
      
  }
  else{
       
    echo "<div class='row'>
      <div class='col-sm'> No Data Found </div> </div>"; 
  }
}

?>