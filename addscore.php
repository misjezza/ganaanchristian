<?php  
include 'conn.php';

if(isset($_POST['addscore']))
{

		
	
		$studentID =$_POST['studentID'];	
		$titleID =$_POST['titleID'];	
		$score = $_POST['score'];	

	foreach ($studentID as $index => $studentIDs) { 


	$f_studentID = $studentIDs;	
	$f_titleID = $titleID;
	$f_score = $score[$index];

	$insertgrades="INSERT INTO `tbl_grades`(`titleID`, `score`, `studentID`) VALUES 
	('$f_titleID','$f_score','$f_studentID')";

	$query_run = mysqli_query($conn,$insertgrades) or die (mysqli_error($conn));

}

	if($query_run == 1){

		$instructorsID = $conn->real_escape_string(trim($_POST['instructorsID']));
		$subjectid = $conn->real_escape_string(trim($_POST['subjtitle']));
		$trimester = $conn->real_escape_string(trim($_POST['trimester']));
		$titleID1 = $conn->real_escape_string(trim($_POST['titleID']));
		$title = $conn->real_escape_string(trim($_POST['title']));
		$totalscore1 = $conn->real_escape_string(trim($_POST['totalscore']));

		$asses ="INSERT INTO `tbl_assessment`(`trimester`, `subjectID`, `titleID`, `title`, `totalscore`, `instructor`) VALUES ('$trimester','$subjectid','$titleID1','$title','$totalscore1','$instructorsID')";

		$query_run2 = mysqli_query($conn,$asses) or die (mysqli_error($conn));
		
		if($query_run2)
		{
			echo ' 
		
				<script> alert("CREATED SUCCESSFULLY! ");
					 window.location.href = "grades.php";</script>

					 ';
		 // exit(0);
	}
	else{
		echo '<script> alert("System Error!Please contact Admin ");
			window.location.href = "grades.php";</script>';
		 // exit(0);
	}
}

}
?>