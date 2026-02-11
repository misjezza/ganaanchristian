<?php  
include 'conn.php';


if(isset($_POST['addscore']))
{
	$instructorsID = $conn->real_escape_string(trim($_POST['instructorsID']));
	$subjectid = $conn->real_escape_string(trim($_POST['subjtitle']));
	$trimester = $conn->real_escape_string(trim($_POST['trimester']));
	$titleID = $conn->real_escape_string(trim($_POST['titleID']));
	$title = $conn->real_escape_string(trim($_POST['title']));
	$totalscore = $conn->real_escape_string(trim($_POST['totalscore']));



	$insertassess ="INSERT INTO `tbl_assessment`(`trimester`, `subjectID`, `titleID`, `title`, `totalscore`, `instructor`) VALUES ('$trimester','$subjectid','$titleID','$title','$totalscore','$instructorsID')";

	$query_run = mysqli_query($conn,$insertassess) or die (mysqli_error($conn));

	if($query_run==1){
		// 	echo ' 
		// <script> alert("CREATED SUCCESSFULLY! ");
		// 			 window.location.href = "grades.php";</script>

		// 			 ';
	}
	else{
		// echo '<script> alert("System Error!Please contact Admin ");
		// 	window.location.href = "grades.php";</script>';
	}
}


?>