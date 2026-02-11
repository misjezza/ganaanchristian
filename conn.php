<?php
$DATABASE_HOST = 'localhost';
$DATABASE_USER = 'root';
$DATABASE_PASS = '';
$DATABASE_NAME = 'rhemaportal';
$DATABASE_PORT = 3308; // change if needed

$conn = mysqli_connect(
    $DATABASE_HOST,
    $DATABASE_USER,
    $DATABASE_PASS,
    $DATABASE_NAME,
    $DATABASE_PORT
);

if (!$conn) {
    die('Database connection failed: ' . mysqli_connect_error());
}
