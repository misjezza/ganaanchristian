<?php  
include 'conn.php';

if (isset($_POST['updategradeRF'])) {
  //  $id        = $conn->real_escape_string(trim($_POST['id']));
    $studentID = $conn->real_escape_string(trim($_POST['sIDRF']));
    $subjectID = $conn->real_escape_string(trim($_POST['subjRF']));
    $grade     = $conn->real_escape_string(trim($_POST['GradeRF']));

    $sql = "UPDATE `tbl_finals` 
            SET `finals` = '$grade' 
            WHERE `studentID` = '$studentID' AND `subjectID` = '$subjectID'";

    if (mysqli_query($conn, $sql)) {
        echo '<script>alert("UPDATED SUCCESSFULLY!"); window.location.href="finalgrade.php";</script>';
    } else {
        echo '<script>alert("UNSUCCESSFUL! PLEASE REVIEW"); window.location.href="finalgrade.php";</script>';
    }
}

if (isset($_POST['deletegradeRF'])) {
    // $id        = $conn->real_escape_string(trim($_POST['id']));
    $studentIDdel = $conn->real_escape_string(trim($_POST['sIDRF']));
	 $subjectIDdel = $conn->real_escape_string(trim($_POST['subjRF']));
	 $gradedel     = $conn->real_escape_string(trim($_POST['GradeRF']));

    $sql = "UPDATE `tbl_finals` SET `finals` = '' 
            WHERE `subjectID` = '$subjectIDdel' AND `studentID` = '$studentIDdel' and finals='$gradedel'";

    if (mysqli_query($conn, $sql)) {
        echo '<script>alert("DELETED SUCCESSFULLY!"); window.location.href="finalgrade.php";</script>';
    } else {
        echo '<script>alert("UNSUCCESSFULLY DELETED!"); window.location.href="finalgrade.php";</script>';
    }
}
?>
