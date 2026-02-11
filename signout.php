<?php
session_start();
session_destroy();
// Redirect to the login page:


if(isset($_POST['deletedata']))
{
$userid=$_POST['update_userid_delete'];
$reqid=$_POST['delete_id'];
$reqnum=$_POST['temporaryreqnum_delete'];


$deletereqno="Select * from tbl_requestnumber WHERE idvisayas='$reqid' and reqnum_visayas='$reqnum'";

$query = mysqli_query($conn,$deletereqno) or die (mysqli_error($conn));
if($query == 1){
	
	$deletedata = "DELETE from tbl_reqitemtemporary WHERE temp_reqid='$reqid' and temp_reqnum_visayas='$reqnum' and temp_userid='$userid'";
	$execute = mysqli_query($conn,$deletedata) or die (mysqli_error($conn));
		if($execute){
				echo 'script> alert("Data Saved"); </script';
				header('Location: index.html');
		}
	}else{
	 echo 'script> alert("Data Not Saved"); </script';
	
	}

}
 header('Location: index.html');
?>
