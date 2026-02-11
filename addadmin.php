<?php
include 'conn.php';

if(isset($_POST['addadmin']))
{

	$instructorsID = $conn->real_escape_string(trim($_POST['instructorsID']));
	$designation = $conn->real_escape_string(trim($_POST['designation']));
	$Firstname = $conn->real_escape_string(trim($_POST['Firstname']));
	$Lastname = $conn->real_escape_string(trim($_POST['Lastname']));
	$username = $conn->real_escape_string(trim($_POST['username']));
	$pw = $conn->real_escape_string(trim($_POST['pw']));
	

	$query ="INSERT INTO `tbl_instructors`(`instructorID`, `Firstname`, `Lastname`,desig) VALUES ('$instructorsID','$Firstname','$Lastname','$designation')"; 

	$query_run=mysqli_query($conn,$query) or die (mysqli_error($conn));

	if($query_run==1)
	{
		
		$updatern ="INSERT INTO `tbl_login`( `userID`, `username`, `password`, `Firstname`, `MI`, `Lastname`, `designation`) VALUES ('$instructorsID','$username','$pw','$Firstname','','$Lastname','$designation')";

		$execute = mysqli_query($conn,$updatern) or die (mysqli_error($conn));
		if($execute)
		{

			echo '<script> alert("Added Successfully! ");
			 window.location.href = "adminlist.php";</script>';
		}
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