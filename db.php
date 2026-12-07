<?php
$conn = new mysqli("localhost", "root", "", "db_cuti");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
