<?php
// creating connection with db
$servername = "127.0.0.1";
$username = "root";
$password = ""; // Default password for root in XAMPP is empty
$dbname = "traindb"; // Match the database name you have in phpMyAdmin

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname, 3307);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} 
?>
