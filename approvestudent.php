<?php  
include 'conn.php';


if(isset($_POST['approvestudent']))
{

	$sID = $conn->real_escape_string(trim($_POST['sID']));
	$createdDate = $conn->real_escape_string(trim($_POST['createdDate']));
	//$status = $conn->real_escape_string(trim($_POST['status']));
	

	$inserthistory ="INSERT INTO `tbl_studenthistory`(EntryDate, `sID`, `student_status`,statustag, `remarks`) VALUES ('$createdDate','$sID','Enrolled','1','Enrolled')";

	$query_history = mysqli_query($conn,$inserthistory) or die (mysqli_error($conn));

	if($query_history==1)
	{
		$updatehistory ="UPDATE `tbl_student` SET student_status='Enrolled', `statustag`='1',`remarks`='Enrolled'
		WHERE sID='$sID'";

		$executehistory=mysqli_query($conn,$updatehistory) or die (mysqli_error($conn));	
			if($executehistory==1)
			{
				echo '<script> alert("Updated Successfully! ");
				window.location.href = "dashboard.php";</script>';
			}
			else{
					echo '<script> alert("Update Unsuccessful! ");
				window.location.href = "dashboard.php";</script>';
			}

	}else{
	 echo '<script> alert("Insert Unsuccessfully! ");
				window.location.href = "dashboard.php";</script>';
	}
	

}

if(isset($_POST['deletestudent']))
{
	$id = $conn->real_escape_string(trim($_POST['id']));
	$sID = $conn->real_escape_string(trim($_POST['sID']));
	$createdDate = $conn->real_escape_string(trim($_POST['createdDate']));
	//$status = $conn->real_escape_string(trim($_POST['status']));
	

	$deldata ="DELETE FROM `tbl_student` WHERE `id`='$id'";

		$executedel=mysqli_query($conn,$deldata) or die (mysqli_error($conn));	
			if($executedel==1)
			{
				$deletedetails="DELETE FROM `tbl_studentdetails` WHERE `id`='$id'";

				echo '<script> alert("Rejected Successfully! ");
				window.location.href = "dashboard.php";</script>';
			}
			else{
					echo '<script> alert("Rejected Unsuccessful! ");
				window.location.href = "dashboard.php";</script>';
			}

}else{
	 echo '<script> alert("System Error! Please contact your IT for assistance.");
        window.location.href = "dashboard.php";</script>';
}




?>