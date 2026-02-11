
<?php
session_start();
require 'conn.php';

/* CONNECTION CHECK */
if (!$conn) {
    exit('Failed to connect to MySQL: ' . mysqli_connect_error());
}

/* FORM CHECK */
if (!isset($_POST['username'], $_POST['password'])) {
    exit('Please fill both the username and password fields!');
}

/* PREPARED STATEMENT */
$stmt = $conn->prepare(
    'SELECT userID, username, password, designation 
     FROM tbl_login 
     WHERE username = ?'
);

if (!$stmt) {
    exit('Query error: ' . $conn->error);
}

$stmt->bind_param('s', $_POST['username']);
$stmt->execute();
$stmt->store_result();

/* USER EXISTS? */
if ($stmt->num_rows === 0) {
    echo '<script>alert("Incorrect username or password!"); window.location="index.html";</script>';
    exit;
}

$stmt->bind_result($userID, $username, $dbPassword, $designation);
$stmt->fetch();

/* PASSWORD CHECK */
if ($_POST['password'] !== $dbPassword) {
    echo '<script>alert("Incorrect password!"); window.location="index.html";</script>';
    exit;
}

/* LOGIN SUCCESS */
session_regenerate_id(true);
$_SESSION['loggedin']   = true;
$_SESSION['userID']     = $userID;
$_SESSION['name']       = $username;
$_SESSION['designation']= $designation;

/* ROLE REDIRECT */
if (in_array($designation, ['IT', 'RA', 'RS', 'RF'])) {
    header('Location: dashboard.php');
    exit;
}

/* DEFAULT FALLBACK */
header('Location: dashboard.php');
exit;
