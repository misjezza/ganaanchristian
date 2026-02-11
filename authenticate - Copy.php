<?php
//session_start();

//include 'conn.php';
// Try and connect using the info above.

//$conn = mysqli_connect($DATABASE_HOST, $DATABASE_USER, $DATABASE_PASS, $DATABASE_NAME);
//$conn = mysqli_connect($DATABASE_HOST, $DATABASE_USER, $DATABASE_PASS, $DATABASE_NAME, '3308');

//$conn = mysqli_connect($DATABASE_HOST, $DATABASE_USER, $DATABASE_PASS, $DATABASE_NAME);
//$conn = mysqli_connect($DATABASE_HOST, $DATABASE_USER, $DATABASE_PASS, $DATABASE_NAME, '3308');

//if ( mysqli_connect_errno() ) {
	// If there is an error with the connection, stop the script and display the error.
	//exit('Failed to connect to MySQL: ' . mysqli_connect_error());
//}

//if ( !isset($_POST['username'], $_POST['password']) ) {
	// Could not get the data that should have been sent.
	//exit('Please fill both the username and password fields!');
//}

//if ($stmt = $con->prepare('SELECT userID,fname,mInitial,lname,designation, password,region,tbl_designation.designationID,tbl_designation.designationname FROM tbl_userdetails inner join tbl_designation on tbl_userdetails.designation = tbl_designation.designationID WHERE username = ?')) {
//if ($stmt = $conn->prepare('SELECT userID,username,password,designation FROM `tbl_login` WHERE username = ?')) {
	// Bind parameters (s = string, i = int, b = blob, etc), in our case the username is a string so we use "s"
//	$stmt->bind_param('s', $_POST['username']);
//	$stmt->execute();
	// Store the result so we can check if the account exists in the database.
//	$stmt->store_result();

//	if ($stmt->num_rows > 0) {
//	$stmt->bind_result($userID,$username,$password,$designation);
//	$stmt->fetch();
	// Account exists, now we verify the password.
	// Note: remember to use password_hash in your registration file to store the hashed passwords.
//	if ($_POST['password'] === $password)  {
		// Verification success! User has loggedin!
		// Create sessions so we know the user is logged in, they basically act like cookies but remember the data on the server.
//		session_regenerate_id();
//		$_SESSION['loggedin'] = TRUE;
//		$_SESSION['name'] = $_POST['username'];
//		$_SESSION['userID'] = $userID;
//		$_SESSION['designation'] = $designation;
	
//		if ($designation == 'IT' || $designation == 'RA'|| $designation == 'RS' || $designation == 'RF')

//			{				
				
				// header('Location: home.php');
//				 header('Location: dashboard.php');
//			}

			// else if(  )
			// {
			// 	 header('Location: dashboard.php');
			// }
			// else if(  )
			// {
			// 	 header('Location: dashboard.php');
			// }
			
		
//	} else {
		// Incorrect password
//		echo '<script> alert("Incorrect password!");window.location.href = "index.html";</script>';
	
//	}
//} else {
	// Incorrect username
//	echo '<script> alert("Incorrect username and/or password!");window.location.href = "index.html";</script>';
//}
// OFF ANG WAMPSERVER OR COMPUTER ACCESSED MSSQL.

//	echo '<script> alert("System Error! Try again later. Contact your MIS if this continues.");window.location.href = "index.html";</script>'; 

//	$stmt->close();
//} 
?>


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
