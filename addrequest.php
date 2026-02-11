<?php
include 'conn.php';

if(isset($_POST['requesting']))
{

	$requesttitle = $conn->real_escape_string(trim($_POST['requesttitle']));
	$adminno = $conn->real_escape_string(trim($_POST['adminno']));
	$reason=$conn->real_escape_string(trim($_POST['reason']));
	$requestno=$conn->real_escape_string(trim($_POST['requestno']));

	$query ="INSERT INTO `tbl_requests`(`requestno`,`adminno`, `requesttitle`, `reasons`, `status`,statustag) VALUES ('$requestno','$adminno','$requesttitle','$reason','Submitted','0')"; 

	$query_run=mysqli_query($conn,$query) or die (mysqli_error($conn));

	if($query_run==1)
	{
		
		$updatern ="INSERT INTO `tbl_requesthistory`(`requestno`, `adminno`, `reasons`, `status`, `statustag`) VALUES ('$requestno','$adminno','$reason','Pending','0')";

		$execute = mysqli_query($conn,$updatern) or die (mysqli_error($conn));
		if($execute)
		{

			echo '<script> alert("Submitted Successfully! ");
			 window.location.href = "Requests.php";</script>';
		}
	}
	else{
		echo '<script> alert("Unsuccessfully Submitted! ");
		 window.location.href = "Requests.php";</script>';	
	}
	
}else{
	echo '<script> alert("System Error! Try again later. Contact your IT if this continue.");
	window.location.href = "Requests.php";</script>';
}





?>