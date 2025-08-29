<?php
$host = "localhost";
$user = "root";  // XAMPP default
$pass = "";      // XAMPP default (empty password)
$dbname = "trackmate_db"; // your database name

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
