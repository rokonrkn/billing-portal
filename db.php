<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "hospital_manual_billing";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}
?>