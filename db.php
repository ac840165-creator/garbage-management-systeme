<?php
$conn = new mysqli("localhost", "root", "Aj@y2252", "garbage_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>