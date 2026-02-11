<?php

//print_r($_GET);

function fetch_data(){
  include 'conn.php';

$query ="SELECT lg.username,s.*,sd.*,r.regiondirectors,r.rd_id FROM `tbl_student` s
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
         $datadetails = array('sID' => $_GET['sID'],'id' => $data['id'],'Firstname' => $data['Firstname'],'MI' => $data['MI'],'lastname' => $data['lastname'],'birthdate' => $data['birthdate'],'yearenrolled' => $data['yearenrolled'],'trimester' => $data['trimester'],'address' => $data['address'],'churchname' => $data['churchname'],'seniorpastor' => $data['seniorpastor'],'regiondirectors' => $data['regiondirectors'],
          'rd_id' => $data['rd_id'],'createdDate' => $data['createdDate']);


     $rds = array("RD01","RD02","RD03","RD04","RD05","RD06","RD07","RD08");
   $regdir= array("Rev. Ronnie Balatero","Rev. George Batislaon","Rev. Ariel Bonite","Rev. Rodrigo Esic","Rev. Sabas Inot","Rev. Jesusa & Jewel Lumasag","Rev. Dennis Navas","Rev. Ramon Tutor");

    $regiondirectors = "<select id='regiondirectors' name='regiondirectors' class='form-select'>";
    foreach (array_combine($rds,$regdir) as $rd => $reg ) {
     // print_r($st);
        if ($data['rd_id'] == $rd) {
          $regiondirectors .='<option value="'.$rd.'" selected>'.$reg.'</option>';
        } 
        else {
          $regiondirectors .='<option value="'.$rd.'">'.$reg.'</option>';
        }
      }

    $regiondirectors .= "</select>";


           echo "
           <form action='updatestudent.php' method='POST'>
           <div class='row'>
            <div class='col-lg-3 col-md-4 label '>Date Enrolled</div>
            <div class='col-lg-9 col-md-8'> 
              <input type='hidden' class='form-control' placeholder='' aria-label='' name='id' id='id' value='".$data['id']."' readonly> 
              <input type='text' class='form-control' placeholder='' aria-label='' name='createdDate' id='createdDate' value='".$data['createdDate']."' required readonly> 
            </div>
          </div>
          <div class='row'>
            <div class='col-lg-3 col-md-4 label '>Student ID</div>
            <div class='col-lg-9 col-md-8'> 
            <input type='hidden' class='form-control' placeholder='' aria-label='' name='sID' id='sID' value='".$data['sID']."' required>
              <input type='text' class='form-control' placeholder='' aria-label='' name='sID_rs' id='sID_rs' value='".$data['username']."' required> 
            </div>
          </div>
           <div class='row'>
            <div class='col-lg-3 col-md-4 label '> Status</div>
            <div class='col-lg-9 col-md-8'> 
              <input type='text' class='form-control' placeholder='' aria-label='' name='status' id='status' value='".$data['status']."' required> 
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
              <input type='date' class='form-control' placeholder='' aria-label='' name='birthdate' id='birthdate' value='".$data['birthdate']."' required>
            </div>
          </div>
          <div class='row'>
            <div class='col-lg-3 col-md-4 label '>Year Enrolled</div>
            <div class='col-lg-9 col-md-8'> 
              <input type='text' class='form-control' placeholder='' aria-label='' name='yearenrolled' id='yearenrolled' value='".$data['yearenrolled']."' required>
            </div>
          </div>
          <div class='row'>
            <div class='col-lg-3 col-md-4 label '> Trimester</div>
            <div class='col-lg-9 col-md-8'> 
              <input type='text' class='form-control' placeholder='' aria-label='' name='tri' id='tri' value='".$data['trimester']."' required>
            </div>
          </div>
          <div class='row'>
            <div class='col-lg-3 col-md-4 label '> Home Address</div>
            <div class='col-lg-9 col-md-8'> 
              <input type='text' class='form-control' placeholder='' aria-label='' name='address' id='address' value='".$data['address']."' required>
            </div>
          </div>
          <div class='row'>
            <div class='col-lg-3 col-md-4 label '> Church Name</div>
            <div class='col-lg-9 col-md-8'> 
              <input type='text' class='form-control' placeholder='' aria-label='' name='churchname' id='churchname' value='".$data['churchname']."' required>
            </div>
          </div>
          <div class='row'>
            <div class='col-lg-3 col-md-4 label '> Church Address</div>
            <div class='col-lg-9 col-md-8'> 
              <input type='text' class='form-control' placeholder='' aria-label='' name='churchaddress' id='churchaddress' value='".$data['churchaddress']."' required>
            </div>
          </div>
          <div class='row'>
            <div class='col-lg-3 col-md-4 label '> Senior Pastor</div>
            <div class='col-lg-9 col-md-8'> 
              <input type='text' class='form-control' placeholder='' aria-label='' name='seniorpastor' id='seniorpastor' value='".$data['seniorpastor']."' required>
            </div>
          </div>
          <div class='row'>
            <div class='col-lg-3 col-md-4 label '> Regional Director</div>
            <div class='col-lg-9 col-md-8'> 
               ".$regiondirectors."
            </div>
          </div>

      </div>
      <br>
      <div class='modal-footer'>
      
       <button type='submit' name='updatestudentinfo' class='btn btn-primary'> UPDATE </button>
          <button type='submit' name='forclearance' class='btn btn-warning'> FOR CLEARANCE </button>
          <button type='submit' name='notenrolled' class='btn btn-danger'> NOT ENROLLED </button>
          <button type='button' class='btn btn-secondary' data-dismiss='modal'>CLOSE</button>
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

<!--  // <button type='button' class='btn btn-secondary' data-dismiss='modal'>Close</button>
       //  <button type='submit' name='updatestudentinfo' class='btn btn-primary'> Update </button> -->