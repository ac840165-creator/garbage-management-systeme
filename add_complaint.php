<?php
session_start();
include 'db.php';

$user_id = $_SESSION['user_id'];
$location = $_POST['location'];
$description = $_POST['description'];

$sql = "INSERT INTO complaints (user_id, location, description) 
        VALUES ('$user_id', '$location', '$description')";

if ($conn->query($sql) === TRUE) {
    echo "Complaint Submitted Successfully";
} else {
    echo "Error: " . $conn->error;
}
?>