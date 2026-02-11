<?php 
	/*$DATABASE_HOST = '192.168.1.233:3306';
	$DATABASE_USER = 'CGSI';
	$DATABASE_PASS = 'sa123456';
	$DATABASE_NAME = 'imsdb';*/
	
	
	$DATABASE_HOST = 'localhost';
	$DATABASE_USER = 'root';
	$DATABASE_PASS = '';
	$DATABASE_NAME = 'rhemaportal';
 
 
 	$conn = mysqli_connect($DATABASE_HOST, $DATABASE_USER, $DATABASE_PASS, $DATABASE_NAME);

	//$conn = mysqli_connect($DATABASE_HOST, $DATABASE_USER, $DATABASE_PASS, $DATABASE_NAME, '3308');


	// Check connection
	if ($conn->connect_error) {
		die("Connection failed: " . $conn->connect_error);
	} 
	// We don't have the password or email info stored in sessions so instead we can get the results from the database.
	$stmt = $conn->prepare('SELECT userID,username,password,designation FROM `tbl_login` WHERE userID = ?');
	// In this case we can use the account ID to get the account info.
	$stmt->bind_param('i', $_SESSION['userID']);
	$stmt->execute();
	$stmt->bind_result($userID,$username,$password,$designation);
	$stmt->fetch();
	$stmt->close();


?>
