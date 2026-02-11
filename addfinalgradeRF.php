<?php  
include 'conn.php';

if (isset($_POST['finalgradeRF'])) {

    $studentID     = $_POST['studentIDRF'];   // array of students
    $finals        = $_POST['finalsRF'];      // array of grades
    $instructorsID = $_POST['instructorsIDRF'];
    $subjectid     = $_POST['subjtitleRF'];
    $trimester     = $_POST['trimesterRF'];

    foreach ($studentID as $index => $studID) {
        $f_studentID    = $conn->real_escape_string(trim($studID));
        $f_instructorsID= $conn->real_escape_string(trim($instructorsID));
        $f_subjectid    = $conn->real_escape_string(trim($subjectid));
        $f_trimester    = $conn->real_escape_string(trim($trimester));

        // If blank, put INC
        $f_finals = trim($finals[$index]) === "" ? "INC" : trim($finals[$index]);
        $f_finals = $conn->real_escape_string($f_finals);

        $insertgrades = "INSERT INTO `tbl_finals`
            (`studentID`, `trimester`, `finals`, `subjectID`, `instructorID`) 
            VALUES 
            ('$f_studentID','$f_trimester','$f_finals','$f_subjectid','$f_instructorsID')";

        $query_run = mysqli_query($conn, $insertgrades) or die(mysqli_error($conn));
    }

    if (!empty($query_run)) {
        // echo '<script>alert("CREATED SUCCESSFULLY!"); window.location.href="finalgrade.php";</script>';
    } else {
        // echo '<script>alert("System Error! Please contact Admin"); window.location.href="finalgrade.php";</script>';
    }
}
?>
