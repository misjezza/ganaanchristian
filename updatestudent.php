<?php
include 'conn.php';

if (isset($_POST['updatestudentinfo'])) {
    $id = $conn->real_escape_string(trim($_POST['id']));
    $createdDate = $conn->real_escape_string(trim($_POST['createdDate']));
    $status = $conn->real_escape_string(trim($_POST['status']));
    $sID = $conn->real_escape_string(trim($_POST['sID']));
    $Firstname = $conn->real_escape_string(trim($_POST['Firstname']));
    $MI = $conn->real_escape_string(trim($_POST['MI']));
    $lastname = $conn->real_escape_string(trim($_POST['lastname']));
    $birthdate = $conn->real_escape_string(trim($_POST['birthdate']));
    $yearenrolled = $conn->real_escape_string(trim($_POST['yearenrolled']));
    $tri = $conn->real_escape_string(trim($_POST['tri']));
    $address = $conn->real_escape_string(trim($_POST['address']));
    $churchname = $conn->real_escape_string(trim($_POST['churchname']));
    $churchaddress = $conn->real_escape_string(trim($_POST['churchaddress']));
    $seniorpastor = $conn->real_escape_string(trim($_POST['seniorpastor']));
    $regiondirectors = $conn->real_escape_string(trim($_POST['regiondirectors']));

    $query = "UPDATE `tbl_student` SET 
                `sID`='$sID',
                `lastname`='$lastname',
                `Firstname`='$Firstname',
                `MI`='$MI',
                `birthdate`='$birthdate',
                `status`='$status' 
              WHERE `id`='$id'";

    $query_run = mysqli_query($conn, $query) or die(mysqli_error($conn));

    if ($query_run) {
        $updatedetails = "UPDATE `tbl_studentdetails` SET 
                            `sID`='$sID',
                            `yearenrolled`='$yearenrolled',
                            `trimester`='$tri',
                            `address`='$address',
                            `churchname`='$churchname',
                            `churchaddress`='$churchaddress',
                            `seniorpastor`='$seniorpastor',
                            `RDirector`='$regiondirectors' 
                          WHERE `id`='$id'";

        $query_run2 = mysqli_query($conn, $updatedetails) or die(mysqli_error($conn));

        if ($query_run2) {
            echo '<script>alert("Update Successfully!"); window.location.href = "dashboard.php";</script>';
        } else {
            echo '<script>alert("Student details update failed!"); window.location.href = "dashboard.php";</script>';
        }
    } else {
        echo '<script>alert("Student info update failed!"); window.location.href = "dashboard.php";</script>';
    }
}

if (isset($_POST['forclearance'])) {
    $id = $conn->real_escape_string(trim($_POST['id']));
    $sID = $conn->real_escape_string(trim($_POST['sID']));
    //$status = $conn->real_escape_string(trim($_POST['status']));

    $queryclearance = "INSERT INTO `tbl_studenthistory` (`sID`, `student_status`, `statustag`, `remarks`) 
                       VALUES ('$sID', '2', 'FOR CLEARANCE', 'FOR CLEARANCE')";

    $query_runclear = mysqli_query($conn, $queryclearance) or die(mysqli_error($conn));

    if ($query_runclear) {
        $updatestatusclr = "UPDATE `tbl_student` SET 
                                `status`='Pending', 
                                `statustag`='2', 
                                `remarks`='FOR CLEARANCE' 
                            WHERE `sID`='$sID'";

        $query_runclr = mysqli_query($conn, $updatestatusclr) or die(mysqli_error($conn));

        if ($query_runclr) {
            echo '<script>alert("Status: FOR CLEARANCE Updated!"); window.location.href = "dashboard.php";</script>';
        } else {
            echo '<script>alert("FOR CLEARANCE update failed!"); window.location.href = "dashboard.php";</script>';
        }
    } else {
        echo '<script>alert("Clearance history insert failed!"); window.location.href = "dashboard.php";</script>';
    }
}

if (isset($_POST['notenrolled'])) {
    $id = $conn->real_escape_string(trim($_POST['id']));
    $sID = $conn->real_escape_string(trim($_POST['sID']));
    //$status = $conn->real_escape_string(trim($_POST['status']));

    $querydrop = "INSERT INTO `tbl_studenthistory` (`sID`,`student_status`, `statustag`,  `remarks`) 
                  VALUES ('$sID','NOT ENROLLED', '4', 'NOT ENROLLED')";

    $query_rundrop = mysqli_query($conn, $querydrop) or die(mysqli_error($conn));

    if ($query_rundrop) {
        $updatestatusdrop = "UPDATE `tbl_student` SET 
								`status`='$status',
                                `student_status`='NOT ENROLLED', 
                                `statustag`='4', 
                                `remarks`='NOT ENROLLED' 
                             WHERE `sID`='$sID'";

        $query_rundrop2 = mysqli_query($conn, $updatestatusdrop) or die(mysqli_error($conn));

        if ($query_rundrop2) {
            echo '<script>alert("Status: NOT ENROLLED Updated!"); window.location.href = "dashboard.php";</script>';
        } else {
            echo '<script>alert("NOT ENROLLED update failed!"); window.location.href = "dashboard.php";</script>';
        }
    } else {
        echo '<script>alert("Dropout history insert failed!"); window.location.href = "dashboard.php";</script>';
    }
}
?>
