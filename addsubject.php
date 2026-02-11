<?php
include 'conn.php';

if(isset($_POST['addsubject']))
{
	// $subject = $conn->real_escape_string(trim($_POST['subject']));
	// $trimester = $conn->real_escape_string(trim($_POST['trimester']));
	$daterange = $conn->real_escape_string(trim($_POST['daterange']));
	$instructorsID = $conn->real_escape_string(trim($_POST['instructorID']));
	$title = $conn->real_escape_string(trim($_POST['id']));
	$subjectID = $conn->real_escape_string(trim($_POST['subject']));
	

	
	
	$query ="UPDATE `tbl_subjects` SET `instructors`='$instructorsID', `triperiod`='$daterange',`subjectid`='$subjectID' WHERE `title`='$title'"; 

		$query_run=mysqli_query($conn,$query) or die (mysqli_error($conn));

		if($query_run==1)
		{
			// echo '<script> alert("Added Successfully! ");
			// window.location.href = "adminlist.php";</script>';
		}
		else{
			echo '<script> alert("Unsuccessfully Added! ");
			 window.location.href = "adminlist.php";</script>';	
		}
}else{
	echo '<script> alert("System Error! Try again later. Contact your IT if this continue.");
	window.location.href = "adminlist.php";</script>';
}

?>