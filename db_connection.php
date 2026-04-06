<?php
$servername = "localhost";
$username = "root";
$password = "2004"; // put your MySQL password here
$dbname = "psych";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "Connected successfully!";
?>