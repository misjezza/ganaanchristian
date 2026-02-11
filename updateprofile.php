<?php
include 'conn.php';

if(isset($_POST['updateprof']))
{
	$instID = $conn->real_escape_string(trim($_POST['instID']));
	$Firstname = $conn->real_escape_string(trim($_POST['Firstname']));
	$Lastname = $conn->real_escape_string(trim($_POST['Lastname']));

	

	$query ="UPDATE `tbl_login` SET `Firstname`='$Firstname',`Lastname`='$Lastname'
	 WHERE userID ='$instID'";

	$query_run=mysqli_query($conn,$query) or die (mysqli_error($conn));

	if($query_run==1)
	{

		$updateinst ="UPDATE `tbl_instructors` SET `Firstname`='$Firstname',`Lastname`='$Lastname'
		 WHERE instructorID='$instID'";
		
			echo '<script> alert("Update Successfully! ");
			 window.location.href = "profile.php";</script>';
	}
	
}else{
	echo '<script> alert("System Error! Try again later. Contact your IT if this continue.");
	window.location.href = "profile.php";</script>';
}

?>