<?php  
include 'conn.php';


if(isset($_POST['newregister']))
{
	$temporaryID = $conn->real_escape_string(trim($_POST['temporary']));
	$temporarypw = $conn->real_escape_string(trim($_POST['temporarypw']));
	$newlastname = $conn->real_escape_string(trim($_POST['newlastname']));
	$newfirstname = $conn->real_escape_string(trim($_POST['newfirstname']));
	$newmi = $conn->real_escape_string(trim($_POST['newmi']));
	$newbirthdate = $conn->real_escape_string(trim($_POST['newbirthdate']));
	$newyearenrolled = $conn->real_escape_string(trim($_POST['newyearenrolled']));
	$newtrienrolled = $conn->real_escape_string(trim($_POST['newtrienrolled']));
	$newaddress = $conn->real_escape_string(trim($_POST['newaddress']));
	$newchurchname = $conn->real_escape_string(trim($_POST['newchurchname']));
	$newchurchaddress = $conn->real_escape_string(trim($_POST['newchurchaddress']));
	$newseniorpastor = $conn->real_escape_string(trim($_POST['newseniorpastor']));
	$newregionaldirector = $conn->real_escape_string(trim($_POST['newregionaldirector']));


	$newstudentID = 'RS'.$newtrienrolled.$temporaryID;
	$password = $newlastname.$temporarypw;


	$insertstudent ="INSERT INTO `tbl_student`(`sID`, `lastname`, `Firstname`, `MI`, `birthdate`,status,statustag,remarks) VALUES ('$newyearenrolled.$temporaryID','$newlastname','$newfirstname','$newmi','$newbirthdate','New','0','Pending')";

	$query_run = mysqli_query($conn,$insertstudent) or die (mysqli_error($conn));

	if($query_run ==1){

		$insertdetails ="INSERT INTO `tbl_studentdetails`(`sID`, `yearenrolled`, `trimester`, `address`, `churchname`, `churchaddress`, `seniorpastor`, `RDirector`) VALUES ('$temporaryID','$newyearenrolled','$newtrienrolled','$newaddress','$newchurchname','$newchurchaddress','$newseniorpastor','$newregionaldirector')";

			$query_details=mysqli_query($conn,$insertdetails) or die (mysqli_error($conn));

	}if($query_details ==1){

		$insertlogin ="INSERT INTO `tbl_login`(`userID`, `username`, `password`, `Firstname`, `MI`, `Lastname`, `designation`) VALUES ('$temporaryID','$newstudentID','$password','$newfirstname','$newmi','$newlastname','RS')";

			$query_Login=mysqli_query($conn,$insertlogin) or die (mysqli_error($conn));

	}

	if($query_Login==1){
		echo ' 
		<script> alert("CREATED SUCCESSFULLY! ");
					 window.location.href = "index.html";</script>

					 ';
	}
	else{
		echo '<script> alert("System Error!Please contact Admin ");
			window.location.href = "registration.php";</script>';
	}
}


?>