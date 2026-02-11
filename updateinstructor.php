<?php  
include 'conn.php';


if(isset($_POST['updatesubjinstructor']))
{

	$subjectid = $conn->real_escape_string(trim($_POST['subjectid']));
	$subjinstructors = $conn->real_escape_string(trim($_POST['subjinstructors']));
	//$status = $conn->real_escape_string(trim($_POST['status']));
	

		$updatesubjinstr ="UPDATE `tbl_subjects` SET `instructors`='subjinstructors' WHERE subjectid='$subjectid'";

		$executeupdateinstr=mysqli_query($conn,$updatesubjinstr) or die (mysqli_error($conn));	
			if($executeupdateinstr==1)
			{
				echo '<script> alert("Updated Successfully! ");
				window.location.href = "adminlist.php";</script>';
			}
			else{
					echo '<script> alert("Update Unsuccessful! ");
				window.location.href = "adminlist.php";</script>';
			}

	}else{
	 echo '<script> alert("Insert Unsuccessfully! ");
				window.location.href = "adminlist.php";</script>';
	}
	

?>