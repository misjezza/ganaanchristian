<?php

//print_r($_GET);

function fetch_data(){
  include 'conn.php';

$query ="SELECT CONCAT(am.firstname,' ', am.middleInitial,'. ',am.lastname) as Name,am.createdDate,am.status,am.region,am.ministersidno,am.fornewapp,am.POC,am.Gender,am.birthdate,am.birthplace,am.civilstatus,amd.street,amd.brgy,amd.zipcode,amd.cityMunicipality,amd.province,amd.contactno,amd.faxemail,amd.spouse,amd.birthdateofspouse,amd.educ1,amd.educYear1,amd.educ2,amd.educYear2,amd.educ3,amd.educYear3,amd.emphistory1,amd.emphistoryyear1,amd.emphistory2,amd.emphistoryyear2,amd.emphistory3,amd.emphistoryyear3,SUM(ci.NoofDependent) AS sumNoofDependent,ci.NoofDependent,ci.childinfo_1,ci.Age,me.wwybornagain,me.wwyfwtheHolySpirit,me.anotherorganization,me.withwhom_anotherorg,me.anotherorgdate,me.ordainedthruanotherorg,me.withwhom_ordained,me.ordaineddate_anoorg,pm.ministryname,me.presentministry,me.descrbelow,me.activity,cd.churchname,cd.churchpastorsname,cd.churchstreet,cd.churchbrgy,cd.churchzipcode,cd.churchcitymunicipality,cd.churchprovince,cd.churchcontactno,cd.dateestablished,cd.annivdate,cd.approxmembers,cd.relationtoATWOC,cd.regionunder,cd.regiondirector,cd.licenseno,cd.remarks,cd.dateofrenewal,cd.nextrenewal,mc.whyChoseMKMI,mc.why,mc.committedtoLocalchurch,mc.level,mc.describecalling,mc.civilofcrime,mc.yesexplain,mc.currentlyjudments,mc.yesexplainjudge,pe.no, pe.prevminexperience,rg.regiondirectors
  FROM tbl_addmember am
  INNER JOIN tbl_addmemberdetails amd on am.ministersidno=amd.ministeridno
  INNER JOIN tbl_childinfo ci on amd.ministeridno=ci.ministeridno
  INNER JOIN tbl_ministerialexp me on am.ministersidno = me.ministeridno
  LEFT JOIN tbl_presentministry pm on me.presentministry = pm.ministryNo
  INNER JOIN tbl_churchdetails cd on am.ministersidno = cd.ministeridno
  INNER JOIN tbl_ministerscredentials mc on am.ministersidno = mc.ministeridno
  INNER JOIN tbl_prevminexperience pe on am.ministersidno=pe.ministeridno
  INNER JOIN tbl_region rg on cd.regiondirector = rg.rd_id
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
        $datadetails = array('ministersidno' => $_GET['ministersidno'],'Name' => $data['Name'],'createdDate' => $data['createdDate'], 'status' => $data['status'], 'region' => $data['region'], 'ministersidno' => $data['ministersidno'], 'fornewapp' => $data['fornewapp'], 'POC' => $data['POC'], 'Gender' => $data['Gender'], 'birthdate' => $data['birthdate'], 'birthplace' => $data['birthplace'], 'civilstatus' => $data['civilstatus'], 'street' => $data['street'], 'brgy' => $data['brgy'], 'zipcode' => $data['zipcode'], 'cityMunicipality' => $data['cityMunicipality'], 'province' => $data['province'], 'contactno' => $data['contactno'], 'faxemail' => $data['faxemail'], 'spouse' => $data['spouse'], 'birthdateofspouse' => $data['birthdateofspouse'], 'educ1' => $data['educ1'], 'educYear1' => $data['educYear1'], 'educ2' => $data['educ2'], 'educYear2' => $data['educYear2'],'educ3' => $data['educ3'], 'educYear3' => $data['educYear3'],'emphistory1' => $data['emphistory1'], 'emphistoryyear1' => $data['emphistoryyear1'],'emphistory2' => $data['emphistory2'], 'emphistoryyear2' => $data['emphistoryyear2'],'emphistory3' => $data['emphistory3'], 'emphistoryyear3' => $data['emphistoryyear3'],'sumNoofDependent' => $data['sumNoofDependent'],'NoofDependent' => $data['NoofDependent'], 'childinfo_1' => $data['childinfo_1'], 'Age' => $data['Age'], 'wwybornagain' => $data['wwybornagain'], 'wwyfwtheHolySpirit' => $data['wwyfwtheHolySpirit'], 'anotherorganization' => $data['anotherorganization'], 'withwhom_anotherorg' => $data['withwhom_anotherorg'], 'anotherorgdate' => $data['anotherorgdate'], 'ordainedthruanotherorg' => $data['ordainedthruanotherorg'], 'ordaineddate_anoorg' => $data['ordaineddate_anoorg'],'ministryname' => $data['ministryname'], 'presentministry' => $data['presentministry'], 'descrbelow' => $data['descrbelow'], 'churchname' => $data['churchname'], 'churchpastorsname' => $data['churchpastorsname'], 'churchstreet' => $data['churchstreet'], 'churchbrgy' => $data['churchbrgy'], 'churchzipcode' => $data['churchzipcode'], 'churchcitymunicipality' => $data['churchcitymunicipality'],'churchprovince' => $data['churchprovince'],'churchcontactno' => $data['churchcontactno'], 'dateestablished' => $data['dateestablished'], 'annivdate' => $data['annivdate'], 'approxmembers' => $data['approxmembers'], 'relationtoATWOC' => $data['relationtoATWOC'], 'regionunder' => $data['regionunder'], 'regiondirector' => $data['regiondirector'], 'licenseno' => $data['licenseno'], 'remarks' => $data['remarks'], 'dateofrenewal' => $data['dateofrenewal'], 'nextrenewal' => $data['nextrenewal'],'regiondirectors' => $data['regiondirectors']);

           echo "<table style='width:100%'>

         <tr>
             <th colspan='3' style='text-align: center;'>
                <b>MINISTER'S CREDENTIAL APPLICATION FORM </b> 
              </th>
              <th style='text-align: right;'>
                <b> Minister's Id No:</b> <span style='margin-right:2%;color: red;'> ".$data['ministersidno']." </span>
                <br>
                <b> FOR: </b><span style='margin-right:5%; color: red;'> ".$data['fornewapp']." </span>
              </th>
          </tr>
          <tr>
             <td> </td>
              <td> </td>
               <td> </td>
             <td rowspan='1' style='text-align: right;width: 260px;'> 
               <img src='ministersig/".$data['ministersidno']."/".str_replace('%20',' ',$data['Name']).".jpg' style='width:50%;height:85%;padding-left: 6%;padding-top: 6%;'>
             </td>
          </tr>
  <tr>
    <th colspan='4'> PERSONAL INFORMATION</th>
  </tr>
  <tr>
    <td style='text-align: left;width: 260px;'> NAME </td>
    <td colspan='3' style='color:blue;' > ".$data['Name']." </td>
  </tr>
  <tr>
    <td > BIRTHDATE </td>
    <td style='color:blue;'>".$data['birthdate']."  </td>
    <td style='text-align: right;'> GENDER </td>
    <td style='color:blue;padding-left:2%;'> ".$data['Gender']."  </td>
  </tr>
  <tr>
    <td > PLACE OF BIRTH </td>
    <td colspan='3' style='color:blue;'> ".$data['birthplace']." </td>
  </tr>
  <tr>
    <td > MAILING ADDRESS </td>
    <td style='text-align: center;color:blue;'> ".$data['street']." </td>
    <td >  </td>
    <td style='text-align: center;color:blue;'> ".$data['brgy']." </td>
  </tr>
  <tr>
    <td style='text-align: center;'> </td>
    <td style='text-align: center;'> STREET </td>
    <td style='text-align: center;'> </td>
    <td style='text-align: center;'> BARANGAY </td>
  </tr>
   <tr>
    <td > </td>
    <td style='text-align: center;color:blue;'> ".$data['cityMunicipality']." </td>
    <td style='text-align: center;color:blue;'> ".$data['province']." </td>
    <td style='text-align: center;color:blue;'> ".$data['zipcode']." </td>
  </tr>
   <tr>
    <td > </td>
    <td style='text-align: center;'> CITY OR TOWN </td>
    <td style='text-align: center;'> PROVINCE </td>
    <td style='text-align: center;'> ZIP CODE </td>
  </tr>
  <tr>
    <td > CONTACT NUMBER </td>
    <td style='color:blue;'> ".$data['contactno']." </td>
    <td >  </td>
    <td >  </td>
  </tr>
  <tr>
    <td > FAX/EMAIL </td>
    <td style='color:blue;'> ".$data['faxemail']." </td>
    <td >  </td>
    <td >  </td>
  </tr>
  <tr>
    <td > CIVIL STATUS </td>
    <td style='color:blue;'> ".$data['civilstatus']." </td>
    <td >  </td>
    <td >  </td>
  </tr>

   <tr>
    <td > NAME OF SPOUSE  </td>
    <td style='color:blue;'> ".$data['spouse']."  </td>
    <td style='text-align:right;'> DATE OF BIRTH </td>
    <td style='color:blue;padding-left:2%'>  ".$data['birthdateofspouse']."  </td>
  </tr>

   <tr>
    <td colspan='4'> NO OF DEPENDENTS</td>
  </tr>
<tr>
    <td style='color:blue;'>  ".$data['NoofDependent']."  </td>
    <td colspan='2' style='color:blue;'> ".$data['childinfo_1']." </td>
    <td style='color:blue;'> ".$data['Age']." </td>
  </tr>

  <tr>
    <th colspan='4'> EDUCATION (Includes: Bible School,trade school or correspondence schools) </th>
  </tr>
   <tr>
    <td colspan='2' style='color:blue;'> ".$data['educ1']."  </td>
     <td style='text-align: right;'> year   </td>
    <td colspan='2' style='color:blue;padding-left:2%;'> ".$data['educYear1']."</td>

  </tr>
  <tr>
    <td colspan='2'  style='color:blue;'> ".$data['educ2']."  </td>
     <td style='text-align: right;'> year   </td>
    <td colspan='2' style='color:blue;padding-left:2%;'> ".$data['educYear2']." </td>
  </tr>
  <tr>
    <td colspan='2'  style='color:blue;'> ".$data['educ3']."  </td>
     <td style='text-align: right;'> year   </td>
    <td colspan='2' style='color:blue;padding-left:2%;'> ".$data['educYear3']." </td>
  </tr>

   <tr>
    <th colspan='4'> EMPLOYMENT HISTORY</th>
  </tr>
   <tr>
    <td colspan='2' style='color:blue;'> ".$data['emphistory1']."  </td>
     <td style='text-align: right;'> year   </td>
    <td colspan='2' style='color:blue;padding-left:2%;'> ".$data['emphistoryyear1']." </td>

  </tr>
  <tr>
    <td colspan='2' style='color:blue;'> ".$data['emphistory2']."  </td>
     <td style='text-align: right;'> year   </td>
    <td colspan='2' style='color:blue;padding-left:2%;'> ".$data['emphistoryyear2']." </td>
  </tr>
  <tr>
    <td colspan='2' style='color:blue;padding-left:2%;'> ".$data['emphistory3']."  </td>
     <td style='text-align: right;'> year   </td>
    <td colspan='2' style='color:blue;padding-left:2%;'> ".$data['emphistoryyear3']." </td>
  </tr>

<tr>
    <td> WHEN WERE YOU BORN AGAIN  </td>
     <td colspan='3' style='color:blue;'>  ".$data['wwybornagain']."  </td>

  </tr>

  <tr>
    <td > WHEN WERE YOU FILLED WITH THE HOLY SPIRIT (ACTS 2:4)  </td>
     <td colspan='3' style='color:blue;'> ".$data['wwyfwtheHolySpirit']."  </td>

  </tr>

  <tr>
    <th colspan='4'> CHURCH INFORMATION</th>
  </tr>
<tr>
    <td> REGIONAL DIRECTOR </td>
     <td colspan='3' style='color:blue;'> ".$data['regiondirectors']."   </td>
  </tr>
  <tr>
    <td> PASTOR'S NAME </td>
     <td style='color:blue;'>  ".$data['churchpastorsname']."  </td>
      <td style='text-align:right;'> CONTACT NO </td>
     <td style='color:blue;padding-left:2%;'>  ".$data['churchcontactno']."  </td>
  </tr>
   <tr>
    <td> CHURCH NAME </td>
     <td colspan='3' style='color:blue;'>  ".$data['churchpastorsname']."  </td>
  </tr>
  <tr>
    <td> APPROX NUMBER OF MEMBERS </td>
     <td colspan='3' style='color:blue;'> ".$data['approxmembers']."   </td>
  </tr>
  <tr>
    <td > CHURCH ADDRESS </td>
    <td style='text-align: center;color:blue;'>  ".$data['churchstreet']."  </td>
    <td >  </td>
    <td style='text-align: center;color:blue;'>  ".$data['churchbrgy']."  </td>
  </tr>
  <tr>
    <td > </td>
    <td style='text-align: center;'> STREET </td>
    <td > </td>
    <td style='text-align: center;'> BARANGAY </td>
  </tr>
   <tr>
    <td > </td>
    <td style='text-align: center;color:blue;'> ".$data['churchstreet']."  </td>
    <td style='text-align: center;color:blue;'> ".$data['churchcitymunicipality']."  </td>
    <td style='text-align: center;color:blue;'>  ".$data['churchprovince']."  </td>
  </tr>
   <tr>
    <td > </td>
    <td style='text-align: center;'> CITY OR TOWN </td>
    <td style='text-align: center;'> PROVINCE </td>
    <td style='text-align: center;'> ZIP CODE </td>
  </tr>
  <tr>
    <td> CHURCH STATUS WITH ATWOC </td>
     <td colspan='3' style='text-align:left ;color:blue;'>  ".$data['relationtoATWOC']."    </td>
  </tr>
  <tr>
    <td> DATE OF RENEWAL </td>
     <td style='color:blue;'> ".$data['dateofrenewal']."   </td>
      <td style='text-align: right;'> NEXT RENEWAL DATE </td>
     <td style='color:blue;padding-left:2%;'>".$data['nextrenewal']."   </td>
  </tr>

  <tr>
    <th colspan='4'> FIELD OF MINISTRY </th>
  </tr>
  <tr>
    <td>PRESENT FIELD OF MINISTRY </td>
    <td colspan='2' style='color:blue;'>  ".$data['ministryname']."  </td>
    <td>  DESCRIBE  </td>
    <td colspan='3' style='color:blue;'>  ".$data['descrbelow']."  </td>
  </tr>
  <tr>
    <td> ACTIVITY </td>
     <td colspan='3' style='color:blue;'> ".$data['activity']."    </td>
  </tr>
   <tr>
    <td> ARE YOU COMMITTED TO LOCAL CHURCH? </td>
    <td style='color:blue;'> ".$data['committedtoLocalchurch']." </td>
    <td style='text-align:right;'>  TO WHAT LEVEL?   </td>
    <td style='color:blue;padding-left:2%;'>  ".$data['level']."  </td>
  </tr>
  <tr>
    <td> PLEASE DESCRIBE THE CALL OF GOD IN YOUR LIFE </td>
     <td colspan='3' style='color:blue;'>   ".$data['describecalling']."  </td>
  </tr>

   <tr>
    <th colspan='4'> MINISTERIAL EXPERIENCE </th>
  </tr>
 <tr>
    <td> PREVIOUS MINISTERIAL EXPERIENCE </td>
     <td colspan='3' style='color:blue;'> 
     ".$data['no']." - ".$data['prevminexperience']."</td>

  </tr>
  <tr>
    <td> HAVE YOU BEEN LICENSED THROUGH ANOTHER ORGANIZATION? </td>
     <td colspan='3' style='color:blue;'> ".$data['anotherorganization']." </td>
  </tr>

  <tr>
    <td style='text-align:right;'> WITH WHOM  </td>
    <td style='text-align:right;color:blue;padding-left:2%;'> ".$data['withwhom_anotherorg']." </td>
    <td>DATE  </td>
    <td  style='color:blue;padding-left:2%;'>  ".$data['anotherorgdate']."  </td>
  </tr>

   <tr>
    <td> HAVE YOU BEEN ORDAINED THROUGH ANOTHER ORGANIZATION?</td>
     <td colspan='3' style='text-align:right;color:blue;'>  ".$data['ordainedthruanotherorg']."  </td>
  </tr>
 <tr>
    <td style='text-align:right;'> WITH WHOM  </td>
    <td style='text-align:right;color:blue;padding-left:2%;'> ".$data['withwhom_ordained']." </td>
    <td>DATE  </td>
    <td  style='color:blue;padding-left:2%;'>  ".$data['ordaineddate_anoorg']."  </td>
  </tr>
  <tr>
    <td > WHY HAVE YOU CHOSEN MKMI, INC. OR ATWOC FOR MINISTERIAL PAPER? </td>
     <td colspan='3' style='color:blue;'>  ".$data['whyChoseMKMI']." - ".$data['why']." </td>
  </tr>

   <tr>
    <td> HAVE YOU EVER HAD ANY CIVIL OF CRIMINAL PROCEEDING AGAINST YOU? </td>
     <td colspan='3' style='color:blue;'>  ".$data['civilofcrime']."  </td>
  </tr>
  <tr>
    <td> IF YES, EXPLAIN </td>
     <td colspan='3' style='color:blue;'>  ".$data['yesexplain']."  </td>
  </tr>
  <tr>
    <td> ARE THERE CURRENTLY ANY JUDGEMENTS AGAINST YOU? </td>
     <td colspan='3' style='color:blue;'> ".$data['currentlyjudments']."   </td>
  </tr>
  <tr>
    <td> IF YES, EXPLAIN </td>
     <td colspan='3' style='color:blue;'>  ".$data['yesexplainjudge']."  </td>
  </tr>
  <tr>
    <td> REMARKS </td>
     <td colspan='3' style='color:blue;'>  ".$data['remarks']."  </td>
  </tr>
 <tr style='margin-top:2%;'>
    <td style='padding-left:2% '>  <img src='ministersig/".$data['ministersidno']."/".str_replace('%20',' ',$data['Name']).".png' style='width:25%;margin-bottom: -6%;margin-left: 45%;'></td>
    <td>  </td>
    <td style='color:blue;text-align:center'> ".$data['createdDate']."  </td>
    <td>  </td>
  </tr>
   <tr>
    <td style='text-align:right'> APPLICANTS SIGNATURE</td>
    <td>  </td>
    <td style='text-align:center'> DATE </td>
    <td>  </td>
  </tr>

</table>";
    }
      
  }
  else{
       
    echo "<div class='row'>
      <div class='col-sm'> No Data Found </div> </div>"; 
  }
}
?>