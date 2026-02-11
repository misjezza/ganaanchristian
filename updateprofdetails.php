<?php
include 'conn.php';

if(isset($_POST['updateprof']))
{
	$id = $conn->real_escape_string(trim($_POST['id']));
	$instructorID = $conn->real_escape_string(trim($_POST['instructorID']));
	$Firstname = $conn->real_escape_string(trim($_POST['Firstname']));
	$Lastname = $conn->real_escape_string(trim($_POST['Lastname']));

	


	$query ="UPDATE `tbl_instructors` SET `Firstname`='$Firstname',`Lastname`='$Lastname' 
			WHERE id='$id'";

	$query_run=mysqli_query($conn,$query) or die (mysqli_error($conn));

	if($query_run==1)
	{

			echo '<script> alert("Update Successfully! ");
			 window.location.href = "adminlist.php";</script>';
		}
	
}else{
	echo '<script> alert("System Error! Try again later. Contact your IT if this continue.");
	window.location.href = "adminlist.php";</script>';
}

?>