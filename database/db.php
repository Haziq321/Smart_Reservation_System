<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "smart_reservation_db";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
