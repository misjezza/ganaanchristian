<?php
include 'conn.php';

if(isset($_POST['changepass']))
{

	$password = $conn->real_escape_string(trim($_POST['password']));
	$newpassword = $conn->real_escape_string(trim($_POST['newpassword']));
	$renewpassword = $conn->real_escape_string(trim($_POST['renewpassword']));
	$adminno = $conn->real_escape_string(trim($_POST['adminno']));
	

	if($newpassword == $renewpassword)
	{
		$query ="UPDATE `tbl_login` SET password='$newpassword' where adminno ='$adminno'"; 
		$query_run=mysqli_query($conn,$query) or die (mysqli_error($conn));

		if($query_run==1)
		{
			echo '<script> alert("Changing the password was successful! ");
				 window.location.href = "profile.php";</script>';
			
		}
		else{
			echo '<script> alert("Unsuccessfully changing the password! ");
			 window.location.href = "profile.php";</script>';	
		}
		
	} 
		else{
		echo '<script> alert("New Password do not match");
		window.location.href = "profile.php";</script>';
	}
}else{
	echo '<script> alert("System Error! Try again later. Contact your IT if this continue.");
	window.location.href = "adminlist.php";</script>';
}

?>