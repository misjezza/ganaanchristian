<?php
// We need to use sessions, so you should always start sessions using the below code.
session_start();
// If the user is not logged in redirect to the login page...
if (!isset($_SESSION['loggedin'])) {
header('Location: registration.php');
exit;
}
include 'conn.php';
 //print_r($_POST);


//$newtrienrolled = $conn->real_escape_string(trim($_POST['newtrienrolled']));

//$newstudentID = 'RS'.$newtrienrolled.$temporaryID.+1;



$query ="SELECT * FROM `tbl_student` WHERE sID='".$_POST['temporary']."'";



$query_run = mysqli_query($conn,$query) or die (mysqli_error($conn));
if($query_run)
	{
		$temp = [];
	 foreach($query_run as $row)
	 	{
	 		 print_r($row);
	 		array_push($temp,substr($row['sID'], 2));
	 		//print_r(substr($row['ministersidno'], 3));
	 		// $selectpositions .= "<option value=".utf8_encode($rowpositions['positionID'])."> " .($rowpositions['positionname']). " </option>";



                            //  }
                               // echo $selectpositions;
      }
      if(count($temp) == 0) {
      	echo json_encode($temp);

      } else {
      	echo json_encode(max($temp)+1);
      }
     
}
?>