<?php
$userserver = "localhost";
$username = "root";
$password = "";
$dbname = "inventory_db";

$conn = new mysqli($userserver, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>