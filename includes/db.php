<?php
// Database connection
$host = 'localhost';
$user = 'root'; // Change this to your MySQL username
$pass = 'synoize'; // Change this to your MySQL password
$dbname = 'db';

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Start session
session_start();
?>
