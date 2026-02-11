<?php
include 'conn.php';

if(isset($_POST['addrenew']))
{
	$ministersidno_renewal = $conn->real_escape_string(trim($_POST['ministersidno_renewal'])); 
	$status_renewal = $conn->real_escape_string(trim($_POST['status_renewal']));
	$renewalremarks = $conn->real_escape_string(trim($_POST['renewalremarks']));
	$nextrenewal = $conn->real_escape_string(trim($_POST['nextrenewal']));
	$createdDate_renewal = $conn->real_escape_string(trim($_POST['createdDate_renewal']));

	$insertrenewal = "INSERT INTO `tbl_renewal`( `ministersidno`, `status`, `renewalremarks`, `reneweddate`, `nextrenewal`) VALUES ('$ministersidno_renewal','$status_renewal','$renewalremarks',CURRENT_TIMESTAMP,'$nextrenewal')";

	$query_run=mysqli_query($conn,$insertrenewal) or die (mysqli_error($conn));

	if($query_run==1)
	{
		$updatestatus="UPDATE `tbl_addmember` SET status='$status_renewal'
		WHERE ministersidno='$ministersidno_renewal'";

		$status =mysqli_query($conn,$updatestatus) or die (mysqli_error($conn));
		if($status ==1)
		{
			$updatedate="UPDATE `tbl_churchdetails` SET `dateofrenewal`=CURRENT_TIMESTAMP,`nextrenewal`='$nextrenewal'
			WHERE ministeridno='$ministersidno_renewal'";

			$renewaldate =mysqli_query($conn,$updatedate) or die (mysqli_error($conn));
			if($renewaldate==1)
			{
				echo '<script> alert("Renewed Successfully! ");
		 	window.location.href = "registration.php";</script>';
			}
	}
	else{
		echo '<script> alert("Renewed Unsuccessful! ");
	 window.location.href = "registration.php";</script>';
	}


}else{
	echo '<script> alert("System Error! Try again later. Contact your IT if this continue.");
	 window.location.href = "registration.php";</script>';
}
}

?>