<?php  
include 'conn.php';


if(isset($_POST['oldregister']))
{

	$oldstudentID = $conn->real_escape_string(trim($_POST['oldstudentID']));
	$oldlastname = $conn->real_escape_string(trim($_POST['oldlastname']));
	$oldfirstname = $conn->real_escape_string(trim($_POST['oldfirstname']));
	$oldmi = $conn->real_escape_string(trim($_POST['oldmi']));
	$oldbirthdate = $conn->real_escape_string(trim($_POST['oldbirthdate']));
	$oldyearenrolled = $conn->real_escape_string(trim($_POST['oldyearenrolled']));
	$oldtrimester = $conn->real_escape_string(trim($_POST['oldtrimester']));
	$oldaddress = $conn->real_escape_string(trim($_POST['oldaddress']));
	$oldchurchname = $conn->real_escape_string(trim($_POST['oldchurchname']));
	$oldchurchaddress = $conn->real_escape_string(trim($_POST['oldchurchaddress']));
	$oldseniorpastor = $conn->real_escape_string(trim($_POST['oldseniorpastor']));
	$oldregionaldirector = $conn->real_escape_string(trim($_POST['oldregionaldirector']));




	$insertstudent ="INSERT INTO `tbl_student`(`sID`, `lastname`, `Firstname`, `MI`, `birthdate`, `status`, `statustag`, `remarks`) VALUES ('$oldstudentID','$oldlastname','$oldfirstname','$oldmi','$oldbirthdate','Old','0','Pending')";

	$query_run = mysqli_query($conn,$insertstudent) or die (mysqli_error($conn));

	if($query_run ==1){

		$insertdetails ="INSERT INTO `tbl_studentdetails`(`sID`, `yearenrolled`, `trimester`, `address`, `churchname`, `churchaddress`, `seniorpastor`, `RDirector`) VALUES ('$oldstudentID','$oldyearenrolled','$oldtrimester','$oldaddress','$oldchurchname','$oldchurchaddress','$oldseniorpastor','$oldregionaldirector')";

			$query_details=mysqli_query($conn,$insertdetails) or die (mysqli_error($conn));

	}
	if($query_details==1){
		echo '<script> alert("CREATED SUCCESSFULLY! ");
					 window.location.href = "index.html";</script>';
		}
		else{
			echo '<script> alert("System Error! ");
        window.location.href = "registration.php";</script>';
    }

}

?>