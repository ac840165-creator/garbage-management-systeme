<?php
include 'db.php';

$id = $_POST['complaint_id'];

$sql = "SELECT * FROM complaints WHERE id='$id'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();

    echo "Location: " . $row['location'] . "<br>";
    echo "Description: " . $row['description'] . "<br>";
    echo "Status: " . $row['status'];
} else {
    echo "Complaint not found";
}
?>