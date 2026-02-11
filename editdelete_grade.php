<?php  
include 'conn.php';


	

if(isset($_POST['updatescore']))
{

	$id = $conn->real_escape_string(trim($_POST['id']));
	$studID = $conn->real_escape_string(trim($_POST['studID']));
	$scs = $conn->real_escape_string(trim($_POST['scs']));
	//$tit = $conn->real_escape_string(trim($_POST['tit']));


// print_r($insertscore);

	$insertscore ="UPDATE `tbl_grades` SET `score`='$scs'  WHERE `id`='$id' and `studentID`='$studID'";

	$query_run = mysqli_query($conn,$insertscore) or die (mysqli_error($conn));


	if($query_run ==1){

		echo ' 
		<script> alert("UPDATED SUCCESSFULLY! ");
					 window.location.href = "grades.php";</script>';
	}else{
		echo ' 
		<script> alert("UNSUCCESSFUL! PLEASE REVIEW ");
					 window.location.href = "grades.php";</script>';
	}
}



if(isset($_POST['deletescore']))
{
	$id = $conn->real_escape_string(trim($_POST['id']));
	$studID = $conn->real_escape_string(trim($_POST['studID']));
	// $scs = $conn->real_escape_string(trim($_POST['scs']));
	// $tit = $conn->real_escape_string(trim($_POST['tit']));



	$deletescore ="DELETE FROM `tbl_grades` WHERE `id`='$id' and studentID ='$studID'";

	$deletequery_run = mysqli_query($conn,$deletescore) or die (mysqli_error($conn));

	if($deletequery_run ==1){

		echo ' 
		<script> alert("DELETED SUCCESSFULLY! ");
					 window.location.href = "grades.php";</script>';
	}else{
		echo ' 
		<script> alert("UNSUCCESSFULLY! DELETED");
					 window.location.href = "grades.php";</script>';
	}
}



else{
		// echo '<script> alert("System Error!Please contact Admin ");
		// 	window.location.href = "grades.php";</script>';
	}



?>