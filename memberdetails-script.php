<?php

//print_r($_GET);

function fetch_data(){
  include 'conn.php';

$query ="SELECT lg.username,s.*,sd.*,r.regiondirectors FROM `tbl_student` s
left JOIN tbl_studentdetails sd on s.sID=sd.sID
left JOIN tbl_region r on sd.RDirector =r.rd_id
left JOIN tbl_login lg on s.sID = lg.userID
WHERE s.sID='".$_GET['sID']."'";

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
         $datadetails = array('sID' => $_GET['sID'],'id' => $data['id'],'Firstname' => $data['Firstname'],'MI' => $data['MI'],'lastname' => $data['lastname'],'birthdate' => $data['birthdate'],'yearenrolled' => $data['yearenrolled'],'trimester' => $data['trimester'],'address' => $data['address'],'churchname' => $data['churchname'],'seniorpastor' => $data['seniorpastor'],'regiondirectors' => $data['regiondirectors'],'createdDate' => $data['createdDate']);

           echo "<form action='approvestudent.php' method='POST'>

           <div class='row'>
            <div class='col-lg-3 col-md-4 label '> ID </div>
            <div class='col-lg-9 col-md-8'> 
              <input type='text' class='form-control' placeholder='' aria-label='' name='id' id='id' value='".$data['id']."' readonly> 
            </div>
          </div>
           <div class='row'>
            <div class='col-lg-3 col-md-4 label '>Date Enrolled</div>
            <div class='col-lg-9 col-md-8'> 
              <input type='text' class='form-control' placeholder='' aria-label='' name='createdDate' id='createdDate' value='".$data['createdDate']."' readonly> 
            </div>
          </div>
           <div class='row'>
            <div class='col-lg-3 col-md-4 label '> Status</div>
            <div class='col-lg-9 col-md-8'> 
              <input type='text' class='form-control' placeholder='' aria-label='' name='status' id='status' value='".$data['status']."' required> 
            </div>
          </div>
           <div class='row'>
            <div class='col-lg-3 col-md-4 label '>Student ID</div>
            <div class='col-lg-9 col-md-8'> 
              <input type='text' class='form-control' placeholder='' aria-label='' name='username' id='username' value='".$data['username']."' required> 
               <input type='hidden' class='form-control' placeholder='' aria-label='' name='sID' id='sID' value='".$data['sID']."' required> 
            </div>
          </div>
          <div class='row'>
            <div class='col-lg-3 col-md-4 label '>Firstname</div>
            <div class='col-lg-9 col-md-8'> 
              <input type='text' class='form-control' placeholder='' aria-label='' name='Firstname' id='Firstname' value='".$data['Firstname']."' required>
            </div>
          </div>
          <div class='row'>
            <div class='col-lg-3 col-md-4 label '>Middle Initial</div>
            <div class='col-lg-9 col-md-8'> 
              <input type='text' class='form-control' placeholder='' aria-label='' name='MI' id='MI' value='".$data['MI']."'  required>
            </div>
          </div>
          <div class='row'>
            <div class='col-lg-3 col-md-4 label '>Lastname</div>
            <div class='col-lg-9 col-md-8'> 
              <input type='text' class='form-control' placeholder='' aria-label='' name='lastname' id='lastname' value='".$data['lastname']."' required>
            </div>
          </div>
          <div class='row'>
            <div class='col-lg-3 col-md-4 label '>Birthdate</div>
            <div class='col-lg-9 col-md-8'> 
              <input type='text' class='form-control' placeholder='' aria-label='' name='birthdate' id='birthdate' value='".$data['birthdate']."' required>
            </div>
          </div>
          <div class='row'>
            <div class='col-lg-3 col-md-4 label '>Year Enrolled</div>
            <div class='col-lg-9 col-md-8'> 
              <input type='text' class='form-control' placeholder='' aria-label='' name='birthdate' id='birthdate' value='".$data['yearenrolled']."' required>
            </div>
          </div>
          <div class='row'>
            <div class='col-lg-3 col-md-4 label '> Trimester</div>
            <div class='col-lg-9 col-md-8'> 
              <input type='text' class='form-control' placeholder='' aria-label='' name='birthdate' id='birthdate' value='".$data['trimester']."' required>
            </div>
          </div>
          <div class='row'>
            <div class='col-lg-3 col-md-4 label '> Home Address</div>
            <div class='col-lg-9 col-md-8'> 
              <input type='text' class='form-control' placeholder='' aria-label='' name='birthdate' id='birthdate' value='".$data['address']."' required>
            </div>
          </div>
          <div class='row'>
            <div class='col-lg-3 col-md-4 label '> Church Name</div>
            <div class='col-lg-9 col-md-8'> 
              <input type='text' class='form-control' placeholder='' aria-label='' name='birthdate' id='birthdate' value='".$data['churchname']."' required>
            </div>
          </div>
          <div class='row'>
            <div class='col-lg-3 col-md-4 label '> Church Address</div>
            <div class='col-lg-9 col-md-8'> 
              <input type='text' class='form-control' placeholder='' aria-label='' name='churchname' id='churchname' value='".$data['churchaddress']."' required>
            </div>
          </div>
          <div class='row'>
            <div class='col-lg-3 col-md-4 label '> Senior Pastor</div>
            <div class='col-lg-9 col-md-8'> 
              <input type='text' class='form-control' placeholder='' aria-label='' name='birthdate' id='birthdate' value='".$data['seniorpastor']."' required>
            </div>
          </div>
          <div class='row'>
            <div class='col-lg-3 col-md-4 label '> Regional Director</div>
            <div class='col-lg-9 col-md-8'> 
              <input type='text' class='form-control' placeholder='' aria-label='' name='birthdate' id='birthdate' value='".$data['regiondirectors']."'>
            </div>
          </div>

      </div>
      <div class='modal-footer'>
        <button type='button' class='btn btn-secondary' data-dismiss='modal'>Close</button>
        <button type='submit' name='approvestudent' class='btn btn-primary'> APPROVE </button>
        <button type='submit' name='deletestudent' class='btn btn-danger'> REJECT </button>
      </div>
    </form>";
    }
      
  }
  else{
       
    echo "<div class='row'>
      <div class='col-sm'> No Data Found </div> </div>"; 
  }
}

?>